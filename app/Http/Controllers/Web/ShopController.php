<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Api\SepayWebhookController;
use App\Http\Controllers\Controller;
use App\Mail\ShopFeedbackMail;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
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
                'images' => [
                    '/images/merch/deck-box.jpg',
                    '/images/game/demons-table.jpg',
                    '/images/game/demons-battle.jpg',
                ],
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
                'images' => [
                    '/images/merch/sigil-pins.jpg',
                    '/images/game/demons-sigil-shop.jpg',
                    '/images/game/crown-of-ash-cover.jpg',
                ],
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
                'images' => [
                    '/images/merch/artbook-bundle.jpg',
                    '/images/game/demacia-keyart.jpg',
                    '/images/game/crown-of-ash-hero.jpg',
                ],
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
                'images' => [
                    '/images/merch/hoodie.jpg',
                    '/images/game/crown-of-ash-cover.jpg',
                    '/images/game/demacia-keyart.jpg',
                ],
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
                'badge' => 'Giới hạn',
                'out_of_stock' => true,
                'image' => '/images/game/demacia-map.jpg',
                'images' => [
                    '/images/game/demacia-map.jpg',
                    '/images/game/demacia-ui.png',
                    '/images/game/crown-of-ash-hero.jpg',
                ],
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
                'images' => [
                    '/images/game/demons-keyart.jpg',
                    '/images/game/demons-table.jpg',
                    '/images/game/demons-battle.jpg',
                ],
                'variants' => ['Khổ A2 (Không khung)', 'Khổ A2 (Kèm khung gỗ sồi)'],
                'specs' => [
                    'Giấy in' => 'Giấy mỹ thuật Hahnemühle 310gsm chống lóa',
                    'Kích thước' => '420 × 594 mm (chuẩn A2)',
                    'Đóng gói' => 'Ống giấy cứng bảo vệ vận chuyển toàn quốc',
                ],
            ],
        ];
    }

    public function index(Request $request): View
    {
        $products = self::catalog();
        $wishlistSkus = $request->user()
            ? $request->user()->wishlists()->pluck('product_sku')->all()
            : [];
        $sepay = [
            'bank' => config('sepay.bank'),
            'account_number' => config('sepay.account_number'),
            'account_name' => config('sepay.account_name'),
            'allow_simulate' => (bool) config('sepay.allow_simulate'),
        ];

        return view('shop', compact('products', 'sepay', 'wishlistSkus'));
    }

    public function show(Request $request, string $sku): View
    {
        $products = self::catalog();
        $product = collect($products)->firstWhere('sku', $sku);
        abort_unless($product, 404);

        $wishlistSkus = $request->user()
            ? $request->user()->wishlists()->pluck('product_sku')->all()
            : [];

        $related = collect($products)
            ->reject(fn (array $item) => $item['sku'] === $sku)
            ->take(3)
            ->values()
            ->all();

        return view('shop-product', compact('product', 'products', 'related', 'wishlistSkus'));
    }

    public static function vietnamProvinceDistances(): array
    {
        // Approximate road/great-circle distance (km) from Hanoi center (21.0285, 105.8542)
        return [
            'ha noi' => 0, 'hanoi' => 0,
            'bac ninh' => 35, 'hung yen' => 55, 'vinh phuc' => 55, 'ha nam' => 60,
            'hai duong' => 65, 'hoa binh' => 75, 'thai nguyen' => 80, 'phu tho' => 85,
            'bac giang' => 60, 'nam dinh' => 90, 'ninh binh' => 95, 'hai phong' => 105,
            'thai binh' => 110, 'tuyen quang' => 135, 'quang ninh' => 150, 'lang son' => 155,
            'yen bai' => 160, 'thanh hoa' => 160, 'bac kan' => 165, 'son la' => 280,
            'lao cai' => 290, 'cao bang' => 285, 'ha giang' => 300, 'nghe an' => 300,
            'vinh' => 300, 'ha tinh' => 340, 'lai chau' => 420, 'dien bien' => 450,
            'quang binh' => 490, 'quang tri' => 590, 'thua thien hue' => 660, 'hue' => 660,
            'da nang' => 760, 'quang nam' => 820, 'quang ngai' => 890, 'kon tum' => 1050,
            'binh dinh' => 1060, 'quy nhon' => 1060, 'gia lai' => 1100, 'phu yen' => 1160,
            'dak lak' => 1220, 'khanh hoa' => 1280, 'nha trang' => 1280, 'dak nong' => 1330,
            'ninh thuan' => 1380, 'lam dong' => 1410, 'da lat' => 1410, 'binh thuan' => 1510,
            'binh phuoc' => 1560, 'tay ninh' => 1630, 'dong nai' => 1650, 'binh duong' => 1660,
            'ba ria vung tau' => 1680, 'vung tau' => 1680, 'ho chi minh' => 1680, 'tp hcm' => 1680,
            'tphcm' => 1680, 'sai gon' => 1680, 'saigon' => 1680, 'long an' => 1720,
            'tien giang' => 1750, 'ben tre' => 1770, 'dong thap' => 1810, 'vinh long' => 1810,
            'tra vinh' => 1820, 'can tho' => 1840, 'hau giang' => 1860, 'an giang' => 1870,
            'soc trang' => 1900, 'kien giang' => 1920, 'phu quoc' => 1980, 'bac lieu' => 1950,
            'ca mau' => 2010,
        ];
    }

    public static function calculateShipping(
        string $countryCode,
        string $city,
        string $address,
        ?float $lat = null,
        ?float $lon = null
    ): array {
        $country = strtoupper(trim($countryCode ?: 'VN'));

        if ($country !== 'VN') {
            $asiaCodes = ['JP', 'KR', 'SG', 'TH', 'MY', 'TW', 'ID', 'PH', 'CN', 'HK'];
            if (in_array($country, $asiaCodes, true)) {
                return [
                    'fee' => 250000,
                    'distance_km' => 2800,
                    'label' => 'Giao hàng quốc tế — Khu vực Châu Á (5–8 ngày)',
                ];
            }

            return [
                'fee' => 450000,
                'distance_km' => 9500,
                'label' => 'Giao hàng quốc tế — Âu / Mỹ / Úc (7–12 ngày)',
            ];
        }

        $haystack = Str::of($city . ' ' . $address)
            ->ascii()
            ->lower()
            ->replace(['.', ',', '-', '_'], ' ')
            ->squish()
            ->toString();

        // Free shipping in Hanoi
        if (str_contains($haystack, 'ha noi') || str_contains($haystack, 'hanoi')) {
            return [
                'fee' => 0,
                'distance_km' => 0,
                'label' => 'Miễn phí vận chuyển nội thành Hà Nội (1–2 ngày)',
            ];
        }

        $distanceKm = null;

        // If exact coordinates from address autocomplete were provided, compute Haversine distance from Hanoi
        if ($lat !== null && $lon !== null && $lat >= -90 && $lat <= 90 && $lon >= -180 && $lon <= 180) {
            $hanoiLat = 21.0285;
            $hanoiLon = 105.8542;
            $earthRadius = 6371.0;
            $dLat = deg2rad($lat - $hanoiLat);
            $dLon = deg2rad($lon - $hanoiLon);
            $a = sin($dLat / 2) ** 2 + cos(deg2rad($hanoiLat)) * cos(deg2rad($lat)) * sin($dLon / 2) ** 2;
            $distanceKm = (int) round($earthRadius * 2 * asin(min(1.0, sqrt($a))));
        }

        // Fallback to Vietnam province distance lookup
        if ($distanceKm === null) {
            foreach (self::vietnamProvinceDistances() as $key => $km) {
                if (str_contains($haystack, $key)) {
                    $distanceKm = $km;
                    break;
                }
            }
        }

        // Default domestic distance if city isn't matched
        $distanceKm ??= 250;

        if ($distanceKm <= 25) {
            return [
                'fee' => 0,
                'distance_km' => $distanceKm,
                'label' => 'Miễn phí vận chuyển nội thành Hà Nội (1–2 ngày)',
            ];
        }

        if ($distanceKm <= 150) {
            return [
                'fee' => 20000,
                'distance_km' => $distanceKm,
                'label' => "Giao hàng liên tỉnh (~{$distanceKm} km từ Hà Nội · 2–3 ngày)",
            ];
        }

        if ($distanceKm <= 450) {
            return [
                'fee' => 30000,
                'distance_km' => $distanceKm,
                'label' => "Giao hàng liên tỉnh (~{$distanceKm} km từ Hà Nội · 2–4 ngày)",
            ];
        }

        if ($distanceKm <= 900) {
            return [
                'fee' => 35000,
                'distance_km' => $distanceKm,
                'label' => "Giao hàng liên miền (~{$distanceKm} km từ Hà Nội · 3–5 ngày)",
            ];
        }

        return [
            'fee' => 45000,
            'distance_km' => $distanceKm,
            'label' => "Giao hàng toàn quốc (~{$distanceKm} km từ Hà Nội · 3–5 ngày)",
        ];
    }

    public function checkoutPage(Request $request): View
    {
        $products = self::catalog();
        $provinces = self::vietnamProvinceDistances();
        $sepay = [
            'bank' => config('sepay.bank'),
            'account_number' => config('sepay.account_number'),
            'account_name' => config('sepay.account_name'),
            'allow_simulate' => (bool) config('sepay.allow_simulate'),
        ];

        $prefill = ['email' => '', 'first_name' => '', 'last_name' => '', 'phone' => ''];
        $resumeOrder = null;

        if ($user = $request->user()) {
            $nameParts = preg_split('/\s+/', trim($user->name), 2);
            $lastOrder = Order::where('user_id', $user->id)
                ->orWhereRaw('LOWER(email) = ?', [strtolower($user->email)])
                ->latest()
                ->first();

            $prefill = [
                'email' => $user->email,
                'first_name' => $nameParts[0] ?? '',
                'last_name' => $nameParts[1] ?? '',
                'phone' => $lastOrder?->phone ?? '',
            ];

            $requestedOrderCode = strtoupper(trim((string) $request->query('order', '')));
            if ($requestedOrderCode !== '') {
                $emailLower = strtolower($user->email);
                $existingOrder = Order::where('order_code', $requestedOrderCode)
                    ->when(! $user->isAdmin(), function ($q) use ($user, $emailLower) {
                        $q->where(function ($sub) use ($user, $emailLower) {
                            $sub->where('user_id', $user->id)
                                ->orWhereRaw('LOWER(email) = ?', [$emailLower]);
                        });
                    })
                    ->whereIn('status', ['pending', 'underpaid'])
                    ->first();

                if ($existingOrder) {
                    $lineItems = is_array($existingOrder->items) ? $existingOrder->items : [];
                    $subtotalVnd = collect($lineItems)->sum(function (array $item) {
                        return (int) ($item['subtotal'] ?? ((int) ($item['unit_price'] ?? 0) * (int) ($item['qty'] ?? 1)));
                    });
                    $shippingFee = max(0, (int) $existingOrder->total_vnd - $subtotalVnd);
                    $amountDue = $existingOrder->paid_amount > 0 && $existingOrder->paid_amount < $existingOrder->total_vnd
                        ? $existingOrder->total_vnd - $existingOrder->paid_amount
                        : $existingOrder->total_vnd;

                    $resumeOrder = [
                        'resumed' => true,
                        'status' => $existingOrder->status,
                        'order_code' => $existingOrder->order_code,
                        'customer_name' => $existingOrder->customer_name,
                        'email' => $existingOrder->email,
                        'phone' => $existingOrder->phone,
                        'address' => $existingOrder->address,
                        'subtotal_vnd' => $subtotalVnd,
                        'shipping_fee' => $shippingFee,
                        'shipping_distance_km' => 0,
                        'shipping_label' => $shippingFee === 0 ? 'Miễn phí vận chuyển' : 'Phí vận chuyển theo khu vực',
                        'total_vnd' => $existingOrder->total_vnd,
                        'paid_amount' => (int) $existingOrder->paid_amount,
                        'amount_due' => $amountDue,
                        'line_items' => $lineItems,
                        'payment' => [
                            'provider' => 'SePay VietQR',
                            'bank' => config('sepay.bank'),
                            'account_number' => config('sepay.account_number'),
                            'account_name' => config('sepay.account_name'),
                            'transfer_content' => $existingOrder->order_code,
                            'qr_url' => $existingOrder->sepayQrUrl(),
                            'status_url' => route('shop.order.status', ['orderCode' => $existingOrder->order_code]),
                            'allow_simulate' => (bool) config('sepay.allow_simulate'),
                        ],
                    ];
                }
            }
        }

        return view('shop-checkout', compact('products', 'provinces', 'sepay', 'prefill', 'resumeOrder'));
    }

    public function checkout(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['required', 'string', 'regex:/^0\d{9}$/'],
            'address' => ['required', 'string', 'max:300'],
            'shipping_country' => ['nullable', 'string', 'max:10'],
            'shipping_city' => ['nullable', 'string', 'max:120'],
            'shipping_lat' => ['nullable', 'numeric', 'between:-90,90'],
            'shipping_lon' => ['nullable', 'numeric', 'between:-180,180'],
            'items' => ['required', 'array', 'min:1', 'max:20'],
            'items.*.sku' => ['required', 'string'],
            'items.*.variant' => ['required', 'string', 'max:120'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:20'],
        ], [
            'phone.regex' => 'Số điện thoại phải gồm đúng 10 chữ số và bắt đầu bằng số 0.',
        ]);

        $catalogBySku = collect(self::catalog())->keyBy('sku');
        $subtotalAll = 0;
        $totalQty = 0;
        $lineItems = [];

        foreach ($validated['items'] as $item) {
            $product = $catalogBySku->get($item['sku']);
            if (! $product) {
                return response()->json([
                    'message' => "Sản phẩm {$item['sku']} không tồn tại.",
                ], 422);
            }

            if (! empty($product['out_of_stock'])) {
                return response()->json([
                    'message' => "Sản phẩm {$product['name']} hiện đã hết hàng.",
                ], 422);
            }

            $unitPrice = (int) $product['price'];
            $subtotal = $unitPrice * (int) $item['qty'];
            $subtotalAll += $subtotal;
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

        $shipping = self::calculateShipping(
            (string) ($validated['shipping_country'] ?? 'VN'),
            (string) ($validated['shipping_city'] ?? ''),
            (string) $validated['address'],
            isset($validated['shipping_lat']) ? (float) $validated['shipping_lat'] : null,
            isset($validated['shipping_lon']) ? (float) $validated['shipping_lon'] : null,
        );

        $grandTotal = $subtotalAll + $shipping['fee'];

        // Alphanumeric-only order code (no dashes) with 8 random chars to prevent enumeration
        $prefix = strtoupper((string) config('sepay.order_prefix', 'COA'));
        $orderCode = $prefix . now('Asia/Ho_Chi_Minh')->format('ymd') . strtoupper(Str::random(8));

        $order = Order::create([
            'user_id' => $request->user()?->id,
            'order_code' => $orderCode,
            'customer_name' => $validated['customer_name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'address' => $validated['address'],
            'items' => $lineItems,
            'total_vnd' => $grandTotal,
            'status' => 'pending',
        ]);

        return response()->json([
            'status' => $order->status,
            'order_code' => $order->order_code,
            'customer_name' => $order->customer_name,
            'items_count' => $totalQty,
            'subtotal_vnd' => $subtotalAll,
            'shipping_fee' => $shipping['fee'],
            'shipping_distance_km' => $shipping['distance_km'],
            'shipping_label' => $shipping['label'],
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
            'paid_at' => $order->paid_at?->timezone('Asia/Ho_Chi_Minh')->format('H:i:s d/m/Y'),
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

    public function submitFeedback(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'order_code' => ['nullable', 'string', 'max:40'],
            'product' => ['nullable', 'string', 'max:160'],
            'subject' => ['required', 'string', 'max:160'],
            'message' => ['required', 'string', 'max:2000'],
        ]);

        $recipient = (string) config('mail.from.address', 'orders@crownofash.local');
        if ($recipient !== '') {
            try {
                Mail::to($recipient)->queue(new ShopFeedbackMail($validated));
            } catch (\Throwable $e) {
                Log::warning('Failed to queue ShopFeedbackMail', ['error' => $e->getMessage()]);
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Cảm ơn bạn đã gửi phản hồi! Chúng tôi sẽ phản hồi qua email trong thời gian sớm nhất.',
        ]);
    }
}
