<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Api\SepayWebhookController;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ShopController extends Controller
{
    public static function catalog(): array
    {
        return [
            [
                'sku' => 'COA-DECK-01',
                'name' => 'Bộ Bài Cổ Ngữ — Bàn Tiệc Bóng Tối',
                'subtitle' => '52 lá giấy linen khắc nổi 4 chất (Sun • Stone • Moon • Fire) + Hộp gỗ sồi',
                'category' => 'boardgame',
                'category_label' => 'Bộ bài & Boardgame',
                'price' => 490000,
                'badge' => 'Bán chạy',
                'image' => '/images/merch/deck-box.jpg',
                'variants' => ['Bản Tiêu Chuẩn', 'Bản Sưu Tầm Cạnh Vàng'],
                'specs' => [
                    'Chất liệu' => 'Giấy Black-Core 330gsm phủ Linen chống trượt',
                    'Bộ sản phẩm' => '52 lá bài + 4 lá Command Card + Hộp gỗ khắc laser',
                    'Kích thước lá' => '63 × 88 mm (chuẩn bài sưu tầm)',
                ],
            ],
            [
                'sku' => 'COA-PINS-04',
                'name' => 'Bộ 4 Pin Kim Loại — Tứ Đại Cổ Ấn',
                'subtitle' => 'Ember, Blood Pact, Ash Crown & Void Ward đúc hợp kim mạ đồng cổ',
                'category' => 'collectible',
                'category_label' => 'Phụ kiện sưu tầm',
                'price' => 350000,
                'badge' => 'Giới hạn',
                'image' => '/images/merch/sigil-pins.jpg',
                'variants' => ['Bộ 4 chiếc + Khay nhung', 'Kèm hộp trưng bày mica'],
                'specs' => [
                    'Chất liệu' => 'Hợp kim kẽm đúc nổi, tráng men cứng (Hard Enamel)',
                    'Kích thước' => '32–38 mm mỗi huy hiệu, chốt bướm kép',
                    'Phiên bản' => 'Đánh số series giới hạn mùa 1',
                ],
            ],
            [
                'sku' => 'COA-BOOK-01',
                'name' => 'Artbook Bìa Cứng — Biên Niên Sử Aurelia',
                'subtitle' => '160 trang concept thành trì, bản đồ chiến dịch & thiết kế quái thú',
                'category' => 'books',
                'category_label' => 'Sách & Tranh in',
                'price' => 790000,
                'badge' => 'Collector',
                'image' => '/images/merch/artbook-bundle.jpg',
                'variants' => ['Combo Artbook + Deskmat 90×40cm', 'Chỉ Artbook Bìa Cứng'],
                'specs' => [
                    'Số trang' => '160 trang in màu giấy couche mờ 170gsm',
                    'Bìa sách' => 'Bìa vải dập kim vương miện vàng cổ, gáy khâu chỉ',
                    'Quà tặng kèm' => 'Bookmark lá bài The Stranger in nổi',
                ],
            ],
            [
                'sku' => 'COA-HOOD-01',
                'name' => 'Áo Hoodie Crown of Ash — Obsidian Edition',
                'subtitle' => 'Cotton nỉ 420gsm đen tuyền, thêu chỉ vàng cổ Vương Miện & Cổ Ngữ tay áo',
                'category' => 'apparel',
                'category_label' => 'Trang phục',
                'price' => 850000,
                'badge' => 'Mới',
                'image' => '/images/merch/hoodie.jpg',
                'variants' => ['Size M', 'Size L', 'Size XL'],
                'specs' => [
                    'Chất liệu' => '100% Cotton French Terry 420gsm dày dặn',
                    'Gia công' => 'Thêu vi tính mật độ cao chỉ vàng ánh kim & đỏ thẫm',
                    'Phom dáng' => 'Boxy Relaxed Fit, mũ 2 lớp đứng form',
                ],
            ],
            [
                'sku' => 'COA-MAT-01',
                'name' => 'Deskmat Cỡ Lớn — Bản Đồ Chiến Dịch Aurelia',
                'subtitle' => 'In sắc nét bản đồ 6 vùng đất từ Demacia Rising, viền may chống bong',
                'category' => 'collectible',
                'category_label' => 'Phụ kiện sưu tầm',
                'price' => 320000,
                'badge' => null,
                'image' => '/images/game/demacia-map.jpg',
                'variants' => ['900 × 400 × 4 mm'],
                'specs' => [
                    'Bề mặt' => 'Vải speed-control mịn, chống thấm nhẹ',
                    'Đế' => 'Cao su thiên nhiên vân chống trượt dày 4mm',
                    'In ấn' => 'Chuyển nhiệt độ phân giải cao, không phai khi giặt',
                ],
            ],
            [
                'sku' => 'COA-ART-02',
                'name' => 'Tranh In Fine Art — Bàn Tiệc Giữa Cánh Đồng',
                'subtitle' => 'Ấn phẩm in Giclée khung gỗ sồi tối lấy cảm hứng từ The Demon\'s Hand',
                'category' => 'books',
                'category_label' => 'Sách & Tranh in',
                'price' => 2000,
                'badge' => 'Test 2K',
                'image' => '/images/game/demons-keyart.jpg',
                'variants' => ['Khổ A2 (Không khung)', 'Khổ A2 (Kèm khung gỗ sồi)'],
                'specs' => [
                    'Giấy in' => 'Giấy mỹ thuật Hahnemühle 310gsm chống lóa',
                    'Kích thước' => '420 × 594 mm (chuẩn A2)',
                    'Đóng gói' => 'Ống giấy cứng bảo vệ vận chuyển toàn quốc',
                ],
            ],
        ];
    }

    public function index(): View
    {
        $products = self::catalog();
        $sepay = [
            'bank' => config('sepay.bank'),
            'account_number' => config('sepay.account_number'),
            'account_name' => config('sepay.account_name'),
            'allow_simulate' => (bool) config('sepay.allow_simulate'),
        ];

        return view('shop', compact('products', 'sepay'));
    }

    public function checkout(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:300'],
            'items' => ['required', 'array', 'min:1', 'max:20'],
            'items.*.sku' => ['required', 'string'],
            'items.*.variant' => ['required', 'string', 'max:120'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:20'],
        ]);

        $catalogBySku = collect(self::catalog())->keyBy('sku');
        $total = 0;
        $totalQty = 0;
        $lineItems = [];

        foreach ($validated['items'] as $item) {
            $product = $catalogBySku->get($item['sku']);
            if (! $product) {
                return response()->json([
                    'message' => "Sản phẩm {$item['sku']} không tồn tại.",
                ], 422);
            }

            $unitPrice = (int) $product['price'];
            $subtotal = $unitPrice * (int) $item['qty'];
            $total += $subtotal;
            $totalQty += (int) $item['qty'];

            $lineItems[] = [
                'sku' => $product['sku'],
                'name' => $product['name'],
                'variant' => $item['variant'],
                'qty' => (int) $item['qty'],
                'unit_price' => $unitPrice,
                'subtotal' => $subtotal,
            ];
        }

        // Alphanumeric-only order code (no dashes) so every Vietnamese bank preserves it in transfer memo
        $prefix = strtoupper((string) config('sepay.order_prefix', 'COA'));
        $orderCode = $prefix . now()->format('ymd') . strtoupper(Str::random(5));

        $order = Order::create([
            'order_code' => $orderCode,
            'customer_name' => $validated['customer_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'items' => $lineItems,
            'total_vnd' => $total,
            'status' => 'pending',
        ]);

        return response()->json([
            'status' => $order->status,
            'order_code' => $order->order_code,
            'customer_name' => $order->customer_name,
            'items_count' => $totalQty,
            'total_vnd' => $order->total_vnd,
            'line_items' => $lineItems,
            'payment' => [
                'provider' => 'SePay VietQR',
                'bank' => config('sepay.bank'),
                'account_number' => config('sepay.account_number'),
                'account_name' => config('sepay.account_name'),
                'transfer_content' => $order->order_code,
                'qr_url' => $order->sepayQrUrl(),
                'status_url' => route('shop.order.status', ['orderCode' => $order->order_code]),
                'allow_simulate' => (bool) config('sepay.allow_simulate'),
            ],
        ]);
    }

    public function orderStatus(string $orderCode): JsonResponse
    {
        $order = Order::where('order_code', strtoupper($orderCode))->firstOrFail();

        return response()->json([
            'order_code' => $order->order_code,
            'status' => $order->status,
            'total_vnd' => $order->total_vnd,
            'paid_amount' => $order->paid_amount,
            'sepay_gateway' => $order->sepay_gateway,
            'sepay_reference_code' => $order->sepay_reference_code,
            'paid_at' => $order->paid_at?->format('H:i:s d/m/Y'),
        ]);
    }

    public function simulateSepayPayment(string $orderCode, SepayWebhookController $webhook): JsonResponse
    {
        if (! config('sepay.allow_simulate', false)) {
            abort(403, 'SePay webhook simulation is disabled in production.');
        }

        $order = Order::where('order_code', strtoupper($orderCode))->firstOrFail();
        $fakeTxId = random_int(100000, 99999999);

        $simulatedPayload = [
            'id' => $fakeTxId,
            'gateway' => (string) config('sepay.bank', 'MBBank'),
            'transactionDate' => now()->format('Y-m-d H:i:s'),
            'accountNumber' => (string) config('sepay.account_number'),
            'subAccount' => '',
            'code' => $order->order_code,
            'content' => "THANH TOAN DON {$order->order_code}",
            'transferType' => 'in',
            'description' => "BankAPINotify {$order->customer_name} {$order->order_code}",
            'transferAmount' => max(0, $order->total_vnd - $order->paid_amount),
            'accumulated' => $order->total_vnd,
            'referenceCode' => 'FT' . now()->format('ymd') . random_int(10000, 99999),
        ];

        return $webhook->processIncomingTransfer($simulatedPayload, $fakeTxId, (int) $simulatedPayload['transferAmount']);
    }
}
