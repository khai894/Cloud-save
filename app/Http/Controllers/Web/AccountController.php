<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Wishlist;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function orders(Request $request): View
    {
        $user = $request->user();
        $emailLower = strtolower($user->email);

        $orders = Order::where(function ($q) use ($user, $emailLower) {
            $q->where('user_id', $user->id)
                ->orWhereRaw('LOWER(email) = ?', [$emailLower]);
        })
            ->orderByDesc('created_at')
            ->limit(30)
            ->get();

        $products = ShopController::catalog();

        return view('account-orders', compact('user', 'orders', 'products'));
    }

    public function destroyOrder(Request $request, string $orderCode): RedirectResponse|JsonResponse
    {
        $user = $request->user();
        $emailLower = strtolower($user->email);

        $order = Order::where('order_code', strtoupper($orderCode))
            ->where(function ($q) use ($user, $emailLower) {
                $q->where('user_id', $user->id)
                    ->orWhereRaw('LOWER(email) = ?', [$emailLower]);
            })
            ->firstOrFail();

        if ($order->status !== 'pending' || (int) $order->paid_amount > 0 || $order->sepay_transaction_id !== null) {
            $msg = 'Chỉ có thể xóa đơn hàng đang chờ chuyển khoản và chưa phát sinh thanh toán.';
            if ($request->expectsJson()) {
                return response()->json(['message' => $msg], 422);
            }

            return back()->with('order_error', $msg);
        }

        $deletedCode = $order->order_code;
        $order->delete();

        if ($request->expectsJson()) {
            return response()->json([
                'deleted' => true,
                'order_code' => $deletedCode,
            ]);
        }

        return redirect()->route('account.orders')
            ->with('order_notice', "Đã xóa đơn hàng chưa thanh toán #{$deletedCode}.");
    }

    public function favorites(Request $request): View
    {
        $user = $request->user();
        $products = ShopController::catalog();
        $catalog = collect($products)->keyBy('sku');

        $wishlistSkus = $user->wishlists()->orderByDesc('created_at')->pluck('product_sku')->all();
        $favoriteProducts = collect($wishlistSkus)
            ->map(fn (string $sku) => $catalog->get($sku))
            ->filter()
            ->values()
            ->all();

        return view('account-favorites', compact('user', 'favoriteProducts', 'products'));
    }

    public function toggleWishlist(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'sku' => ['required', 'string', 'max:40'],
        ]);

        $catalog = collect(ShopController::catalog())->keyBy('sku');
        if (! $catalog->has($validated['sku'])) {
            return response()->json([
                'message' => 'Sản phẩm không tồn tại.',
            ], 422);
        }

        $user = $request->user();
        $existing = Wishlist::where('user_id', $user->id)
            ->where('product_sku', $validated['sku'])
            ->first();

        if ($existing) {
            $existing->delete();
            $wishlisted = false;
        } else {
            Wishlist::create([
                'user_id' => $user->id,
                'product_sku' => $validated['sku'],
            ]);
            $wishlisted = true;
        }

        return response()->json([
            'sku' => $validated['sku'],
            'wishlisted' => $wishlisted,
            'count' => Wishlist::where('user_id', $user->id)->count(),
        ]);
    }
}
