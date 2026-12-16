<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Đơn hàng của tôi | Crown of Ash</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,500;12..96,600;12..96,700&family=Exo+2:wght@600;700;800&family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&family=Titillium+Web:wght@600;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-color: #ffffff;
            color: #111111;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 14px;
            -webkit-font-smoothing: antialiased;
        }
        .font-riot-brand {
            font-family: 'Space Grotesk', 'Inter', sans-serif;
            letter-spacing: -0.015em;
        }
        .font-product {
            font-family: 'Bricolage Grotesque', 'Space Grotesk', sans-serif;
        }
        .tabular-price {
            font-variant-numeric: tabular-nums;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    @include('partials.site-header', ['active' => 'account', 'showCartDrawer' => true])

    <!-- Clean Riot-style My Orders Canvas -->
    <main class="flex-1 max-w-[1400px] w-full mx-auto px-4 sm:px-6 lg:px-10 pt-12 pb-16 min-h-[380px]">
        <h1 class="font-riot-brand text-3xl sm:text-[36px] font-bold uppercase tracking-tight text-[#111111] mb-8">
            Đơn hàng của tôi
        </h1>

        @if (session('order_notice'))
            <div class="mb-6 max-w-5xl px-4 py-3 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium">
                {{ session('order_notice') }}
            </div>
        @endif
        @if (session('order_error'))
            <div class="mb-6 max-w-5xl px-4 py-3 bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium">
                {{ session('order_error') }}
            </div>
        @endif

        @forelse ($orders as $order)
            @php
                $statusMeta = match($order->status) {
                    'paid' => ['label' => 'Đã thanh toán', 'cls' => 'bg-emerald-50 text-emerald-700 border-emerald-200'],
                    'shipped' => ['label' => 'Đang giao hàng', 'cls' => 'bg-sky-50 text-sky-700 border-sky-200'],
                    'underpaid' => ['label' => 'Thanh toán thiếu', 'cls' => 'bg-rose-50 text-rose-700 border-rose-200'],
                    'cancelled' => ['label' => 'Đã hủy', 'cls' => 'bg-zinc-100 text-zinc-600 border-zinc-200'],
                    default => ['label' => 'Chờ chuyển khoản', 'cls' => 'bg-amber-50 text-amber-800 border-amber-200'],
                };
                $canPay = in_array($order->status, ['pending', 'underpaid'], true);
                $canDelete = $order->status === 'pending' && (int) $order->paid_amount === 0 && $order->sepay_transaction_id === null;
            @endphp
            <article class="mb-5 bg-[#fafafa] border border-[#e5e5e5] overflow-hidden max-w-5xl">
                <div class="px-5 py-3.5 bg-white border-b border-[#ececec] flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap items-center gap-3 text-xs">
                        <span class="font-mono font-bold text-[#111111]">#{{ $order->order_code }}</span>
                        <span class="text-[#737373]">{{ $order->created_at?->timezone('Asia/Ho_Chi_Minh')->format('H:i d/m/Y') }}</span>
                        @if ($order->sepay_reference_code)
                            <span class="font-mono text-[#047857]">Ref: {{ $order->sepay_reference_code }}</span>
                        @endif
                    </div>
                    <span class="px-2.5 py-0.5 text-[11.5px] font-semibold border rounded-[2px] {{ $statusMeta['cls'] }}">
                        {{ $statusMeta['label'] }}
                    </span>
                </div>

                <div class="p-5 grid md:grid-cols-12 gap-5 items-start">
                    <div class="md:col-span-8 space-y-2.5">
                        @foreach (($order->items ?? []) as $item)
                            @php
                                $lineSum = (int) ($item['subtotal'] ?? ((int) ($item['unit_price'] ?? 0) * (int) ($item['qty'] ?? 1)));
                            @endphp
                            <div class="flex items-center justify-between gap-3 text-xs pb-2.5 border-b border-[#ececec] last:border-b-0 last:pb-0">
                                <div>
                                    <div class="font-product font-semibold text-[14px] text-[#111111]">{{ $item['name'] ?? ($item['sku'] ?? 'Sản phẩm') }}</div>
                                    <div class="text-[#737373]">{{ $item['variant'] ?? '' }} · SL: {{ (int) ($item['qty'] ?? 1) }}</div>
                                </div>
                                <div class="tabular-price font-semibold text-[#111111] shrink-0">
                                    {{ number_format($lineSum, 0, ',', '.') }}₫
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="md:col-span-4 md:pl-5 md:border-l border-[#e5e5e5] space-y-1.5 text-xs">
                        <div class="text-[#737373]">Giao tới</div>
                        <div class="font-semibold text-[#111111]">{{ $order->customer_name }} · {{ $order->phone }}</div>
                        <div class="text-[#525252] leading-relaxed">{{ $order->address }}</div>
                        <div class="pt-3 mt-2 border-t border-[#e5e5e5] flex items-baseline justify-between">
                            <span class="text-[#525252]">Tổng đơn</span>
                            <span class="tabular-price text-base font-bold text-[#111111]">{{ number_format($order->total_vnd, 0, ',', '.') }}₫</span>
                        </div>

                        @if ($canPay || $canDelete)
                            <div class="pt-3 flex flex-wrap items-center gap-2">
                                @if ($canPay)
                                    <a href="{{ route('shop.checkout.page', ['order' => $order->order_code]) }}"
                                       class="flex-1 text-center px-3.5 py-2 bg-[#111111] hover:bg-[#e51937] text-white text-[11.5px] font-bold uppercase tracking-wider rounded-[2px] transition-colors">
                                        {{ $order->status === 'underpaid' ? 'Thanh toán phần thiếu' : 'Thanh toán ngay' }}
                                    </a>
                                @endif
                                @if ($canDelete)
                                    <form method="POST"
                                          action="{{ route('account.orders.destroy', ['orderCode' => $order->order_code]) }}"
                                          onsubmit="return confirm('Xóa đơn hàng chưa thanh toán #{{ $order->order_code }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="cursor-pointer px-3.5 py-2 bg-white border border-[#d4d4d4] hover:border-rose-600 hover:text-rose-600 text-[#444444] text-[11.5px] font-semibold rounded-[2px] transition-colors">
                                            Xóa đơn
                                        </button>
                                    </form>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </article>
        @empty
            <p class="text-sm text-[#333333]">Chưa tìm thấy đơn hàng nào.</p>
        @endforelse
    </main>

    @include('partials.shop-footer', ['products' => $products])
    @include('partials.shop-cart-drawer', ['products' => $products])
</body>
</html>
