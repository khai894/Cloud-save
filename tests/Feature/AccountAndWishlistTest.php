<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AccountAndWishlistTest extends TestCase
{
    use RefreshDatabase;

    public function test_player_registration_prevents_role_escalation_and_logs_in(): void
    {
        $res = $this->post('/register', [
            'name' => 'Aurelia Player',
            'email' => 'newplayer@example.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
            // Attempted privilege escalation must be ignored
            'is_admin' => true,
            'role' => 'admin',
        ]);

        $res->assertRedirect('/');
        $this->assertAuthenticated();

        $user = User::where('email', 'newplayer@example.com')->firstOrFail();
        $this->assertFalse($user->isAdmin());
        $this->assertSame('player', $user->role);

        // Regular player sees My Orders without Cloud Save or Admin links, and is blocked from /admin
        $this->get('/account/orders')
            ->assertOk()
            ->assertSee('Đơn hàng của tôi')
            ->assertSee('Chưa tìm thấy đơn hàng nào.')
            ->assertDontSee('Cloud Save')
            ->assertDontSee('Cổng Quản trị');

        $this->get('/admin')->assertStatus(403);
    }

    public function test_unified_login_supports_admin_and_shows_admin_shortcut_only_for_admin(): void
    {
        $admin = User::factory()->create([
            'name' => 'Studio Admin',
            'email' => 'studio-admin@example.com',
            'password' => Hash::make('adminpass123'),
        ]);
        $admin->is_admin = true;
        $admin->role = 'admin';
        $admin->save();

        // Visiting /login from /shop remembers /shop and redirects straight back to /shop after login
        $this->withHeader('Referer', url('/shop'))->get('/login')->assertOk();

        $this->post('/login', [
            'email' => 'studio-admin@example.com',
            'password' => 'adminpass123',
        ])->assertRedirect('/shop');

        $this->get('/account/orders')
            ->assertOk()
            ->assertSee('Cổng Quản trị')
            ->assertDontSee('Cloud Save');

        $this->get('/admin')->assertOk();

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_wishlist_toggle_requires_auth_validates_sku_and_persists(): void
    {
        $this->postJson('/account/wishlist/toggle', ['sku' => 'COA-HOOD-01'])
            ->assertStatus(401);

        $user = User::factory()->create();

        // Invalid SKU -> 422
        $this->actingAs($user)
            ->postJson('/account/wishlist/toggle', ['sku' => 'NON-EXISTENT'])
            ->assertStatus(422);

        // Add to wishlist
        $this->actingAs($user)
            ->postJson('/account/wishlist/toggle', ['sku' => 'COA-HOOD-01'])
            ->assertOk()
            ->assertJsonPath('wishlisted', true)
            ->assertJsonPath('count', 1);

        $this->assertDatabaseHas('wishlists', [
            'user_id' => $user->id,
            'product_sku' => 'COA-HOOD-01',
        ]);

        // Favorites page displays saved product in Riot Merch card grid
        $this->actingAs($user)
            ->get('/account/favorites')
            ->assertOk()
            ->assertSee('Sản phẩm yêu thích')
            ->assertSee('Áo Hoodie Crown of Ash — Obsidian Edition')
            ->assertDontSee('Cloud Save');

        // Toggle again removes it
        $this->actingAs($user)
            ->postJson('/account/wishlist/toggle', ['sku' => 'COA-HOOD-01'])
            ->assertOk()
            ->assertJsonPath('wishlisted', false)
            ->assertJsonPath('count', 0);
    }

    public function test_logged_in_checkout_links_order_prefills_form_and_blocks_out_of_stock(): void
    {
        $user = User::factory()->create([
            'name' => 'Nguyễn Khải',
            'email' => 'khai.buyer@example.com',
        ]);

        // Pre-filled checkout page
        $this->actingAs($user)
            ->get('/shop/checkout')
            ->assertOk()
            ->assertSee('khai.buyer@example.com');

        // Out-of-stock item rejected
        $this->actingAs($user)
            ->postJson('/shop/checkout', [
                'customer_name' => 'Nguyễn Khải',
                'email' => 'khai.buyer@example.com',
                'phone' => '0901234567',
                'address' => 'Phố Huế, Hà Nội',
                'shipping_country' => 'VN',
                'shipping_city' => 'Hà Nội',
                'items' => [
                    ['sku' => 'COA-MAT-01', 'variant' => '900 × 400 × 4 mm', 'qty' => 1],
                ],
            ])->assertStatus(422);

        // Valid order links user_id and appears on /account
        $orderRes = $this->actingAs($user)
            ->postJson('/shop/checkout', [
                'customer_name' => 'Nguyễn Khải',
                'email' => 'khai.buyer@example.com',
                'phone' => '0901234567',
                'address' => 'Phố Huế, Hà Nội',
                'shipping_country' => 'VN',
                'shipping_city' => 'Hà Nội',
                'items' => [
                    ['sku' => 'COA-ART-02', 'variant' => 'Khổ A2 (Không khung)', 'qty' => 1],
                ],
            ])->assertOk();

        $orderCode = $orderRes->json('order_code');
        $this->assertDatabaseHas('orders', [
            'order_code' => $orderCode,
            'user_id' => $user->id,
        ]);

        $this->actingAs($user)
            ->get('/account/orders')
            ->assertOk()
            ->assertSee($orderCode);
    }

    public function test_pending_order_can_be_resumed_or_deleted_by_owner_and_shows_vietnam_timezone(): void
    {
        $owner = User::factory()->create(['email' => 'owner@example.com']);
        $stranger = User::factory()->create(['email' => 'stranger@example.com']);

        // Create pending order at 08:39 UTC -> must display 15:39 (UTC+7)
        $pending = Order::create([
            'user_id' => $owner->id,
            'order_code' => 'COA261216PEND01',
            'customer_name' => 'Owner Player',
            'email' => 'owner@example.com',
            'phone' => '0901234567',
            'address' => 'Ba Đình, Hà Nội',
            'items' => [['sku' => 'COA-ART-02', 'name' => 'Tranh In Fine Art', 'variant' => 'Khổ A2', 'qty' => 1, 'unit_price' => 2000, 'subtotal' => 2000]],
            'total_vnd' => 2000,
            'status' => 'pending',
        ]);
        $pending->created_at = Carbon::create(2026, 12, 16, 8, 39, 0, 'UTC');
        $pending->save();

        // Create paid order -> must NOT be deletable
        $paid = Order::create([
            'user_id' => $owner->id,
            'order_code' => 'COA261216PAID01',
            'customer_name' => 'Owner Player',
            'email' => 'owner@example.com',
            'phone' => '0901234567',
            'address' => 'Ba Đình, Hà Nội',
            'items' => [['sku' => 'COA-ART-02', 'name' => 'Tranh In Fine Art', 'variant' => 'Khổ A2', 'qty' => 1, 'unit_price' => 2000, 'subtotal' => 2000]],
            'total_vnd' => 2000,
            'paid_amount' => 2000,
            'status' => 'paid',
        ]);

        // 1. My Orders shows Vietnam time (15:39 16/12/2026) and Thanh toán ngay / Xóa đơn actions
        $this->actingAs($owner)
            ->get('/account/orders')
            ->assertOk()
            ->assertSee('15:39 16/12/2026')
            ->assertSee('Thanh toán ngay')
            ->assertSee('Xóa đơn')
            ->assertSee(route('shop.checkout.page', ['order' => 'COA261216PEND01']), false);

        // 2. Owner can resume pending order at /shop/checkout?order=...
        $this->actingAs($owner)
            ->get('/shop/checkout?order=COA261216PEND01')
            ->assertOk()
            ->assertSee('COA261216PEND01')
            ->assertSee('"resumed":true', false);

        // 3. Stranger CANNOT snoop or resume owner's pending order
        $this->actingAs($stranger)
            ->get('/shop/checkout?order=COA261216PEND01')
            ->assertOk()
            ->assertDontSee('COA261216PEND01');

        // 4. Stranger CANNOT delete owner's pending order (404)
        $this->actingAs($stranger)
            ->deleteJson('/account/orders/COA261216PEND01')
            ->assertStatus(404);

        // 5. Owner CANNOT delete already paid order (422)
        $this->actingAs($owner)
            ->deleteJson('/account/orders/COA261216PAID01')
            ->assertStatus(422);
        $this->assertDatabaseHas('orders', ['order_code' => 'COA261216PAID01']);

        // 6. Owner CAN delete unpaid pending order
        $this->actingAs($owner)
            ->delete('/account/orders/COA261216PEND01')
            ->assertRedirect('/account/orders');
        $this->assertDatabaseMissing('orders', ['order_code' => 'COA261216PEND01']);
    }
}
