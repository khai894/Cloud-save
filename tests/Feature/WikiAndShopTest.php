<?php

namespace Tests\Feature;

use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WikiAndShopTest extends TestCase
{
    use RefreshDatabase;

    public function test_player_wiki_and_merch_shop_pages_load(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Crown of Ash')
            ->assertSee('6 Công Trình, Chiến Lược Vô Tận')
            ->assertSee('Câu Hỏi Thường Gặp (FAQ)')
            ->assertSee('Vật Phẩm Lưu Niệm Chính Hãng');

        $this->get('/shop')
            ->assertOk()
            ->assertSee('COA-DECK-01')
            ->assertSee('COA-PINS-04');
    }

    public function test_shop_checkout_creates_pending_order_with_sepay_qr_and_rejects_invalid_sku(): void
    {
        config()->set('sepay.bank', 'MBBank');
        config()->set('sepay.account_number', '999888777');
        config()->set('sepay.order_prefix', 'COA');

        $res = $this->postJson('/shop/checkout', [
            'customer_name' => 'Khai Player',
            'email' => 'player@crownofash.test',
            'phone' => '0901234567',
            'address' => '123 Aurelia Street, Ha Noi',
            'items' => [
                ['sku' => 'COA-DECK-01', 'variant' => 'Bản Tiêu Chuẩn', 'qty' => 2],
                ['sku' => 'COA-PINS-04', 'variant' => 'Bộ 4 chiếc + Khay nhung', 'qty' => 1],
            ],
        ]);

        $expectedTotal = (490000 * 2) + 350000;
        $res->assertOk()
            ->assertJsonPath('status', 'pending')
            ->assertJsonPath('items_count', 3)
            ->assertJsonPath('total_vnd', $expectedTotal)
            ->assertJsonPath('payment.bank', 'MBBank')
            ->assertJsonPath('payment.account_number', '999888777');

        $orderCode = $res->json('order_code');
        $qrUrl = $res->json('payment.qr_url');
        $this->assertStringStartsWith('https://qr.sepay.vn/img?', $qrUrl);
        $this->assertStringContainsString("des={$orderCode}", $qrUrl);
        $this->assertStringContainsString("amount={$expectedTotal}", $qrUrl);

        $this->assertDatabaseHas('orders', [
            'order_code' => $orderCode,
            'total_vnd' => $expectedTotal,
            'status' => 'pending',
        ]);

        $this->postJson('/shop/checkout', [
            'customer_name' => 'Hacker',
            'email' => 'hacker@test.com',
            'phone' => '0900000000',
            'address' => 'Nowhere',
            'items' => [
                ['sku' => 'FAKE-SKU-999', 'variant' => 'Free', 'qty' => 1],
            ],
        ])->assertStatus(422);
    }

    public function test_sepay_webhook_authenticates_deduplicates_and_marks_order_paid(): void
    {
        config()->set('sepay.webhook_api_key', 'test-sepay-secret');
        config()->set('sepay.order_prefix', 'COA');

        $order = Order::create([
            'order_code' => 'COA261215TEST1',
            'customer_name' => 'Khai',
            'email' => 'khai@test.com',
            'phone' => '0901234567',
            'address' => 'Ha Noi',
            'items' => [['sku' => 'COA-PINS-04', 'qty' => 1]],
            'total_vnd' => 350000,
            'status' => 'pending',
        ]);

        $payload = [
            'id' => 92704,
            'gateway' => 'MBBank',
            'transactionDate' => '2026-12-15 16:10:00',
            'accountNumber' => '0123456789',
            'code' => null,
            'content' => 'NGUYEN VAN A CHUYEN TIEN COA261215TEST1',
            'transferType' => 'in',
            'transferAmount' => 350000,
            'referenceCode' => 'FT26121599999',
        ];

        // 1. Wrong API key -> 401
        $this->withHeader('Authorization', 'Apikey wrong-key')
            ->postJson('/api/webhooks/sepay', $payload)
            ->assertStatus(401);

        // 2. Outgoing transfer -> ignored, order stays pending
        $outPayload = array_merge($payload, ['id' => 92700, 'transferType' => 'out']);
        $this->withHeader('Authorization', 'Apikey test-sepay-secret')
            ->postJson('/api/webhooks/sepay', $outPayload)
            ->assertOk()
            ->assertJsonPath('success', true);
        $this->assertSame('pending', $order->fresh()->status);

        // 3. Valid incoming transfer -> marks order paid
        $this->withHeader('Authorization', 'Apikey test-sepay-secret')
            ->postJson('/api/webhooks/sepay', $payload)
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('status', 'paid');

        $order->refresh();
        $this->assertSame('paid', $order->status);
        $this->assertSame(350000, $order->paid_amount);
        $this->assertSame('FT26121599999', $order->sepay_reference_code);

        // 4. Duplicate webhook retry (same SePay tx id) -> idempotent 200, no double count
        $this->withHeader('Authorization', 'Apikey test-sepay-secret')
            ->postJson('/api/webhooks/sepay', $payload)
            ->assertOk()
            ->assertJsonPath('duplicate', true);
        $this->assertSame(350000, $order->fresh()->paid_amount);

        // 5. Status polling endpoint reflects paid
        $this->getJson('/shop/orders/COA261215TEST1/status')
            ->assertOk()
            ->assertJsonPath('status', 'paid')
            ->assertJsonPath('sepay_reference_code', 'FT26121599999');
    }
}
