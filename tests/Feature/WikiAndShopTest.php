<?php

namespace Tests\Feature;

use App\Mail\OrderPaidMail;
use App\Mail\ShopFeedbackMail;
use App\Models\Order;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class WikiAndShopTest extends TestCase
{
    use RefreshDatabase;

    public function test_player_wiki_and_merch_shop_pages_load_without_duplicate_merch_or_live_demo(): void
    {
        // 1. Main Game Wiki Homepage (/) — no duplicate merch grid, no live demo, no header cart icon
        $this->get('/')
            ->assertOk()
            ->assertSee('Crown of Ash')
            ->assertSee('6 Công Trình, Chiến Lược Vô Tận')
            ->assertSee('Câu Hỏi Thường Gặp (FAQ)')
            ->assertSee('Titillium Web')
            ->assertSee('Rubik')
            ->assertDontSee('id="merch"', false)
            ->assertDontSee('id="cart-badge"', false)
            ->assertDontSee('Live Anti-Tamper Sandbox')
            ->assertDontSee('/admin/login');

        // 2. Dedicated Merch Store (/shop) — clean grid (variants inside PDP), minimal cart drawer, header cart icon visible
        $this->get('/shop')
            ->assertOk()
            ->assertSee('COA-DECK-01')
            ->assertSee('COA-PINS-04')
            ->assertSee('id="cart-badge"', false)
            ->assertSee('Inter')
            ->assertSee('Crown of Ash Merch')
            ->assertDontSee('Shop All')
            ->assertSee('refine-backdrop')
            ->assertDontSee('data-variant-group', false)
            ->assertDontSee('Tiếp tục mua sắm')
            ->assertDontSee('Miễn phí vận chuyển tại Hà Nội')
            ->assertDontSee('Game Studio');

        // 2b. Dedicated Product Detail Page (/shop/product/{sku}) with size/variant selector inside
        $this->get('/shop/product/COA-HOOD-01')
            ->assertOk()
            ->assertSee('Size M')
            ->assertSee('Size L')
            ->assertSee('Size XL')
            ->assertSee('Thêm vào giỏ hàng');
        $this->get('/shop/product/UNKNOWN-SKU')->assertStatus(404);

        // 3. Dedicated Split-Screen Checkout Page (/shop/checkout) — cleaned placeholders & UI
        $this->get('/shop/checkout')
            ->assertOk()
            ->assertSee('Chuyển khoản VietQR (SePay)')
            ->assertSee('Nhật Bản')
            ->assertSee('addr-suggestions')
            ->assertDontSee('VD: Nguyễn')
            ->assertDontSee('Thanh toán nhanh qua ngân hàng')
            ->assertDontSee('Chính sách đổi trả');

        // 4. Public demo sandbox endpoint is removed
        $this->postJson('/demo/simulate', ['action' => 'valid_save'])
            ->assertStatus(404);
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

        // Invalid phone numbers (not 10 digits or not starting with 0) -> 422
        foreach (['1901234567', '090123456', '09012345678', '09012abc67'] as $badPhone) {
            $this->postJson('/shop/checkout', [
                'customer_name' => 'Test Phone',
                'email' => 'phone@test.com',
                'phone' => $badPhone,
                'address' => 'Phố Huế, Hà Nội',
                'items' => [
                    ['sku' => 'COA-ART-02', 'variant' => 'Khổ A2 (Không khung)', 'qty' => 1],
                ],
            ])->assertStatus(422)
                ->assertJsonStructure(['error' => ['code', 'message', 'details' => ['errors' => ['phone']]]]);
        }
    }

    public function test_checkout_shipping_is_free_in_hanoi_and_distance_based_elsewhere(): void
    {
        $base = [
            'customer_name' => 'Test Buyer',
            'email' => 'buyer@test.com',
            'phone' => '0901234567',
            'items' => [
                ['sku' => 'COA-ART-02', 'variant' => 'Khổ A2 (Không khung)', 'qty' => 1],
            ],
        ];

        // 1. Hanoi -> Free shipping (0 VND)
        $this->postJson('/shop/checkout', array_merge($base, [
            'address' => 'Phố Huế, Hai Bà Trưng, Hà Nội',
            'shipping_country' => 'VN',
            'shipping_city' => 'Hà Nội',
        ]))->assertOk()
            ->assertJsonPath('subtotal_vnd', 2000)
            ->assertJsonPath('shipping_fee', 0)
            ->assertJsonPath('total_vnd', 2000);

        // 2. Hai Phong (~105 km) -> 20,000 VND
        $this->postJson('/shop/checkout', array_merge($base, [
            'address' => 'Lạch Tray, Ngô Quyền, Hải Phòng',
            'shipping_country' => 'VN',
            'shipping_city' => 'Hải Phòng',
        ]))->assertOk()
            ->assertJsonPath('shipping_fee', 20000)
            ->assertJsonPath('total_vnd', 22000);

        // 3. Ho Chi Minh City (>900 km) -> 45,000 VND
        $this->postJson('/shop/checkout', array_merge($base, [
            'address' => 'Lê Lợi, Quận 1, TP. Hồ Chí Minh',
            'shipping_country' => 'VN',
            'shipping_city' => 'TP. Hồ Chí Minh',
        ]))->assertOk()
            ->assertJsonPath('shipping_fee', 45000)
            ->assertJsonPath('total_vnd', 47000);

        // 4. International (Japan) -> 250,000 VND
        $this->postJson('/shop/checkout', array_merge($base, [
            'address' => 'Shibuya, Tokyo, Japan',
            'shipping_country' => 'JP',
            'shipping_city' => 'Tokyo',
        ]))->assertOk()
            ->assertJsonPath('shipping_fee', 250000)
            ->assertJsonPath('total_vnd', 252000);
    }

    public function test_sepay_webhook_authenticates_deduplicates_and_marks_order_paid(): void
    {
        Mail::fake();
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

        // 4. Duplicate webhook retry (same SePay tx id) -> idempotent 200, no double count or duplicate email
        $this->withHeader('Authorization', 'Apikey test-sepay-secret')
            ->postJson('/api/webhooks/sepay', $payload)
            ->assertOk()
            ->assertJsonPath('duplicate', true);
        $this->assertSame(350000, $order->fresh()->paid_amount);

        Mail::assertQueued(OrderPaidMail::class, 1);
        Mail::assertQueued(OrderPaidMail::class, fn (OrderPaidMail $mail) => $mail->hasTo('khai@test.com'));

        // 5. Status polling endpoint reflects paid
        $this->getJson('/shop/orders/COA261215TEST1/status')
            ->assertOk()
            ->assertJsonPath('status', 'paid')
            ->assertJsonPath('sepay_reference_code', 'FT26121599999');
    }

    public function test_shop_feedback_form_validates_and_queues_email(): void
    {
        Mail::fake();
        config()->set('mail.from.address', 'owner@crownofash.test');

        $this->postJson('/shop/feedback', [
            'name' => 'Khách hàng A',
            'email' => 'customer@example.com',
            'order_code' => 'COA261216TEST',
            'product' => 'Áo Hoodie Crown of Ash — Obsidian Edition',
            'subject' => 'Hỏi về bảng size áo',
            'message' => 'Áo size L phù hợp người cao 1m75 nặng 70kg không shop?',
        ])->assertOk()
            ->assertJsonPath('success', true);

        Mail::assertQueued(ShopFeedbackMail::class, 1);
    }
}
