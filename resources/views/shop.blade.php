<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Merch Store | Crown of Ash</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --bg-canvas: #090d12;
            --bg-panel: #10161f;
            --border-line: #243041;
            --border-gold: #785a28;
            --gold: #c8aa6e;
            --gold-bright: #f0e6d2;
            --text-main: #d8e0ea;
            --text-muted: #93a1b3;
        }
        body {
            background-color: var(--bg-canvas);
            color: var(--text-main);
            font-family: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 14.5px;
            line-height: 1.65;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }
        .font-serif-wiki {
            font-family: 'Playfair Display', Georgia, serif;
            text-wrap: balance;
        }
        .font-mono-shop {
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-variant-numeric: tabular-nums;
        }

        .shop-hero {
            background-image:
                linear-gradient(to right, rgba(9, 13, 18, 0.94) 0%, rgba(9, 13, 18, 0.72) 55%, rgba(9, 13, 18, 0.90) 100%),
                url('/images/game/crown-of-ash-hero.jpg');
            background-size: cover;
            background-position: center 40%;
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; }
        }
    </style>
</head>
<body>
    <!-- Shared Player Top Navigation -->
    <header class="sticky top-0 z-40 bg-[#0b0f15]/95 border-b border-[#232d3c] backdrop-blur-sm">
        <div class="max-w-[1320px] mx-auto px-4 h-12 flex items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-[#f0e6d2] hover:text-[#c8aa6e] transition-colors">
                    <img src="/images/game/crest-demacia.png" alt="" class="w-5 h-5 object-contain" aria-hidden="true">
                    <span class="font-serif-wiki font-bold text-sm tracking-wider uppercase">Crown of Ash</span>
                    <img src="/images/game/crest-noxus.png" alt="" class="w-5 h-5 object-contain opacity-85" aria-hidden="true">
                </a>
                <nav aria-label="Điều hướng cửa hàng" class="hidden md:flex items-center gap-5 text-xs text-[#9aa8ba]">
                    <a href="{{ route('home') }}" class="hover:text-white">Wiki &amp; Hướng dẫn</a>
                    <a href="{{ route('home') }}#demons-hand" class="hover:text-white">Tổ hợp bài</a>
                    <a href="{{ route('home') }}#leaderboard" class="hover:text-white">Bảng xếp hạng</a>
                    <span class="text-[#c8aa6e] font-semibold">Cửa hàng Merch</span>
                </nav>
            </div>

            <button type="button" onclick="openCart()" class="cursor-pointer inline-flex items-center gap-2 px-3.5 py-1.5 bg-[#151e2b] hover:bg-[#1e2a3c] border border-[#785a28] text-[#f0e6d2] text-xs font-medium transition-colors">
                <svg class="w-4 h-4 text-[#c8aa6e]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4zM3 6h18M16 10a4 4 0 01-8 0"/>
                </svg>
                <span>Giỏ hàng</span>
                <span id="cart-badge" class="font-mono-shop px-1.5 py-0.5 bg-[#c8aa6e] text-[#090d12] font-bold text-[11px] leading-none">0</span>
            </button>
        </div>
    </header>

    <!-- Storefront Editorial Banner -->
    <div class="shop-hero border-b border-[#243041]">
        <div class="max-w-[1320px] mx-auto px-4 py-10 md:py-14 flex flex-col md:flex-row md:items-end justify-between gap-6">
            <div class="max-w-2xl">
                <div class="text-xs font-mono-shop tracking-[0.08em] text-[#c8aa6e] mb-2">
                    Official Collector Merch • Season 1 Drop
                </div>
                <h1 class="font-serif-wiki text-3xl sm:text-4xl font-bold text-[#f0e6d2] leading-[1.18] tracking-[-0.01em]">
                    Cửa Hàng Vật Phẩm Crown of Ash
                </h1>
                <p class="mt-2.5 text-[14.5px] leading-relaxed text-[#d3dce6]">
                    Bộ bài gỗ Bàn Tiệc Bóng Tối, Tứ Đại Cổ Ấn đúc kim loại, Artbook bìa cứng và trang phục giới hạn — dành riêng cho cộng đồng người chơi Aurelia.
                </p>
            </div>
            <div class="text-xs text-[#9aa8ba] bg-[#0c1017]/90 border border-[#273242] px-4 py-3 font-mono-shop space-y-1">
                <div class="text-[#f0e6d2]">Miễn phí vận chuyển toàn quốc đơn từ 700.000₫</div>
                <div>Kiểm hàng trước khi thanh toán • Hỗ trợ đổi size 14 ngày</div>
            </div>
        </div>
    </div>

    <main class="max-w-[1320px] mx-auto px-4 py-7 space-y-6">
        <!-- Category Filter Bar -->
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#243041] pb-4">
            <div class="flex flex-wrap items-center gap-1.5 text-xs">
                <button type="button" onclick="filterCat('all', this)" class="cat-btn cursor-pointer px-3.5 py-1.5 bg-[#1b2535] text-[#f0e6d2] border border-[#785a28] font-medium">Tất cả ({{ count($products) }})</button>
                <button type="button" onclick="filterCat('boardgame', this)" class="cat-btn cursor-pointer px-3.5 py-1.5 bg-[#0f141c] text-[#9aa8ba] border border-[#243041] hover:text-white">Bộ bài &amp; Boardgame</button>
                <button type="button" onclick="filterCat('collectible', this)" class="cat-btn cursor-pointer px-3.5 py-1.5 bg-[#0f141c] text-[#9aa8ba] border border-[#243041] hover:text-white">Phụ kiện sưu tầm</button>
                <button type="button" onclick="filterCat('books', this)" class="cat-btn cursor-pointer px-3.5 py-1.5 bg-[#0f141c] text-[#9aa8ba] border border-[#243041] hover:text-white">Sách &amp; Tranh in</button>
                <button type="button" onclick="filterCat('apparel', this)" class="cat-btn cursor-pointer px-3.5 py-1.5 bg-[#0f141c] text-[#9aa8ba] border border-[#243041] hover:text-white">Trang phục</button>
            </div>
            <a href="{{ route('home') }}" class="text-xs text-[#7db4e8] hover:underline">← Quay lại Wiki hướng dẫn game</a>
        </div>

        <!-- Product Grid (Riot Merch Crisp Sharp Frames) -->
        <section id="product-grid" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($products as $p)
                <article id="{{ $p['sku'] }}" data-category="{{ $p['category'] }}" class="product-card bg-[#10161f] border border-[#243041] hover:border-[#785a28] transition-colors flex flex-col">
                    <div class="relative bg-[#090d12] overflow-hidden border-b border-[#1f2938]">
                        <img src="{{ $p['image'] }}" alt="{{ $p['name'] }}" loading="lazy" class="w-full aspect-[4/3] object-cover block cursor-pointer hover:scale-[1.03] transition-transform duration-300" onclick="openProductDetail('{{ $p['sku'] }}')">
                        @if ($p['badge'])
                            <span class="absolute top-2.5 left-2.5 px-2 py-0.5 text-[10.5px] font-mono-shop uppercase tracking-wider bg-[#090d12]/90 text-[#c8aa6e] border border-[#785a28]">
                                {{ $p['badge'] }}
                            </span>
                        @endif
                        <span class="absolute bottom-2.5 right-2.5 px-2 py-0.5 text-[10px] font-mono-shop bg-[#090d12]/85 text-[#9aa8ba] border border-[#243041]">
                            {{ $p['sku'] }}
                        </span>
                    </div>

                    <div class="p-4 flex-1 flex flex-col justify-between gap-4">
                        <div>
                            <div class="text-xs font-medium text-[#93a1b3]">{{ $p['category_label'] }}</div>
                            <h2 class="mt-1 text-[16px] font-semibold text-[#f0e6d2] leading-snug">
                                <button type="button" onclick="openProductDetail('{{ $p['sku'] }}')" class="cursor-pointer text-left hover:text-[#c8aa6e] transition-colors">
                                    {{ $p['name'] }}
                                </button>
                            </h2>
                            <p class="mt-1.5 text-[13px] text-[#9aa8ba] leading-relaxed">{{ $p['subtitle'] }}</p>
                        </div>

                        <div class="space-y-3 pt-3 border-t border-[#1c2533]">
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-mono-shop text-lg font-semibold text-[#c8aa6e]">{{ number_format($p['price'], 0, ',', '.') }}₫</span>
                                <select id="variant-{{ $p['sku'] }}" aria-label="Chọn phiên bản {{ $p['name'] }}" class="bg-[#0b0f15] border border-[#2a374b] text-xs text-[#d4dce6] px-2 py-1 max-w-[185px] focus:outline-none focus:border-[#c8aa6e]">
                                    @foreach ($p['variants'] as $variant)
                                        <option value="{{ $variant }}">{{ $variant }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="grid grid-cols-5 gap-2">
                                <button type="button" onclick="openProductDetail('{{ $p['sku'] }}')" class="col-span-2 cursor-pointer py-2 bg-[#141c28] hover:bg-[#1c2738] border border-[#2a374b] text-[#d4dce6] text-xs font-medium transition-colors">
                                    Thông số
                                </button>
                                <button type="button" onclick="addToCart('{{ $p['sku'] }}')" class="col-span-3 cursor-pointer py-2 bg-[#c8aa6e] hover:bg-[#d8bc82] text-[#090d12] text-xs font-semibold transition-colors">
                                    + Thêm vào giỏ
                                </button>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </section>

        <!-- Discreet Footer -->
        <footer class="pt-6 border-t border-[#1c2432] flex flex-wrap items-center justify-between gap-3 text-[11.5px] text-[#6d7c90]">
            <div>Crown of Ash Official Merch Store • Sản phẩm minh họa cho hệ sinh thái game Crown of Ash.</div>
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="hover:text-[#c8aa6e]">Wiki Game</a>
                <a href="{{ route('dashboard') }}" class="hover:text-[#9aa8ba]">Admin / Dev Console</a>
            </div>
        </footer>
    </main>

    <!-- Product Detail Modal -->
    <div id="product-modal" role="dialog" aria-modal="true" class="hidden fixed inset-0 z-50 bg-black/80 flex items-center justify-center p-4" onclick="closeProductDetail()">
        <div class="bg-[#10161f] border border-[#785a28] max-w-3xl w-full max-h-[90vh] overflow-y-auto" onclick="event.stopPropagation()">
            <div class="px-5 py-3 bg-[#141c28] border-b border-[#243041] flex items-center justify-between">
                <span id="pm-sku" class="font-mono-shop text-xs text-[#c8aa6e]"></span>
                <button type="button" onclick="closeProductDetail()" class="cursor-pointer px-2.5 py-0.5 text-xs font-mono-shop bg-[#0b0f15] border border-[#2a374b] text-[#9aa8ba] hover:text-white">ESC</button>
            </div>
            <div class="grid md:grid-cols-12">
                <div class="md:col-span-6 bg-[#090d12] border-b md:border-b-0 md:border-r border-[#243041]">
                    <img id="pm-img" src="" alt="" class="w-full h-full object-cover min-h-[260px] block">
                </div>
                <div class="md:col-span-6 p-5 flex flex-col justify-between gap-4">
                    <div class="space-y-3">
                        <div id="pm-cat" class="text-[11px] uppercase tracking-wider text-[#8c99aa]"></div>
                        <h3 id="pm-name" class="font-serif-wiki text-xl font-bold text-[#f0e6d2]"></h3>
                        <p id="pm-sub" class="text-xs text-[#9aa8ba]"></p>
                        <div id="pm-price" class="font-mono-shop text-xl font-bold text-[#c8aa6e]"></div>

                        <div class="border-t border-[#243041] pt-3">
                            <div class="text-[11px] font-mono-shop uppercase tracking-wider text-[#8c99aa] mb-2">Thông số chi tiết</div>
                            <dl id="pm-specs" class="space-y-1.5 text-xs"></dl>
                        </div>
                    </div>

                    <div class="space-y-2.5 pt-3 border-t border-[#243041]">
                        <label for="pm-variant" class="block text-xs text-[#9aa8ba]">Phiên bản / Kích cỡ:</label>
                        <select id="pm-variant" class="w-full bg-[#0b0f15] border border-[#2a374b] text-xs text-white px-3 py-2 focus:outline-none focus:border-[#c8aa6e]"></select>
                        <button type="button" id="pm-add-btn" class="w-full cursor-pointer py-2.5 bg-[#c8aa6e] hover:bg-[#d8bc82] text-[#090d12] text-xs font-semibold transition-colors">
                            + Thêm vào giỏ hàng
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Slide-Over Cart & Checkout Drawer -->
    <div id="cart-drawer" role="dialog" aria-modal="true" class="hidden fixed inset-0 z-50 bg-black/75 flex justify-end" onclick="closeCart()">
        <div class="w-full max-w-md bg-[#10161f] border-l border-[#785a28] h-full flex flex-col" onclick="event.stopPropagation()">
            <div class="px-5 py-3.5 bg-[#141c28] border-b border-[#243041] flex items-center justify-between">
                <span class="font-serif-wiki font-bold text-[#f0e6d2] text-base">Giỏ Hàng Của Bạn</span>
                <button type="button" onclick="closeCart()" class="cursor-pointer px-2.5 py-0.5 text-xs font-mono-shop bg-[#0b0f15] border border-[#2a374b] text-[#9aa8ba] hover:text-white">Đóng</button>
            </div>

            <div id="cart-items" class="flex-1 overflow-y-auto divide-y divide-[#1e2736] px-5"></div>

            <!-- Checkout Box -->
            <div class="border-t border-[#243041] bg-[#0d1219] p-5 space-y-3">
                <div class="flex items-center justify-between text-sm">
                    <span class="text-[#9aa8ba]">Tạm tính</span>
                    <span id="cart-total" class="font-mono-shop text-lg font-bold text-[#c8aa6e]">0₫</span>
                </div>

                <form id="checkout-form" onsubmit="submitCheckout(event)" class="space-y-2 pt-2 border-t border-[#1e2736]">
                    <div class="text-xs font-medium text-[#93a1b3]">Thông tin nhận hàng &amp; Thanh toán SePay VietQR</div>
                    <input name="customer_name" required placeholder="Họ và tên" class="w-full bg-[#090d12] border border-[#243041] px-3 py-1.5 text-xs text-white focus:outline-none focus:border-[#c8aa6e]">
                    <div class="grid grid-cols-2 gap-2">
                        <input name="email" type="email" required placeholder="Email" class="w-full bg-[#090d12] border border-[#243041] px-3 py-1.5 text-xs text-white focus:outline-none focus:border-[#c8aa6e]">
                        <input name="phone" required placeholder="Số điện thoại" class="w-full bg-[#090d12] border border-[#243041] px-3 py-1.5 text-xs text-white focus:outline-none focus:border-[#c8aa6e]">
                    </div>
                    <input name="address" required placeholder="Địa chỉ giao hàng" class="w-full bg-[#090d12] border border-[#243041] px-3 py-1.5 text-xs text-white focus:outline-none focus:border-[#c8aa6e]">
                    <button type="submit" id="checkout-btn" class="w-full cursor-pointer py-2.5 bg-[#c8aa6e] hover:bg-[#d8bc82] text-[#090d12] text-xs font-semibold transition-colors">
                        Tạo mã QR thanh toán SePay
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- SePay VietQR Live Payment Modal -->
    <div id="sepay-modal" role="dialog" aria-modal="true" class="hidden fixed inset-0 z-50 bg-black/85 flex items-center justify-center p-4">
        <div class="bg-[#10161f] border border-[#785a28] max-w-2xl w-full max-h-[92vh] overflow-y-auto">
            <div class="px-5 py-3 bg-[#141c28] border-b border-[#243041] flex items-center justify-between">
                <div class="flex items-center gap-2.5">
                    <span class="font-serif-wiki font-bold text-[#f0e6d2] text-base">Thanh Toán Chuyển Khoản SePay</span>
                    <span id="sp-order-code" class="font-mono-shop text-xs text-[#c8aa6e]"></span>
                </div>
                <button type="button" onclick="closeSepayModal()" class="cursor-pointer px-2.5 py-0.5 text-xs font-mono-shop bg-[#0b0f15] border border-[#2a374b] text-[#9aa8ba] hover:text-white">Đóng</button>
            </div>

            <!-- Pending View (VietQR + Bank Details) -->
            <div id="sp-pending-view" class="p-5 grid md:grid-cols-12 gap-5 items-center">
                <div class="md:col-span-5 flex flex-col items-center gap-3">
                    <div class="bg-white p-2.5 border border-[#785a28] w-full max-w-[230px]">
                        <img id="sp-qr-img" src="" alt="Mã VietQR SePay" class="w-full aspect-square object-contain block">
                    </div>
                    <div id="sp-poll-status" class="flex items-center gap-2 text-xs text-[#c8aa6e] text-center">
                        <span class="w-2 h-2 bg-[#c8aa6e] animate-pulse inline-block"></span>
                        <span>Đang chờ xác nhận từ SePay...</span>
                    </div>
                </div>

                <div class="md:col-span-7 space-y-3 text-xs">
                    <p class="text-[#9aa8ba]">Mở App Ngân hàng bất kỳ để quét mã VietQR hoặc chuyển khoản thủ công theo đúng thông tin dưới đây:</p>

                    <div class="bg-[#090d12] border border-[#243041] divide-y divide-[#1b2432]">
                        <div class="px-3.5 py-2.5 flex items-center justify-between gap-2">
                            <span class="text-[#8c99aa]">Ngân hàng</span>
                            <strong id="sp-bank" class="text-white"></strong>
                        </div>
                        <div class="px-3.5 py-2.5 flex items-center justify-between gap-2">
                            <span class="text-[#8c99aa]">Chủ tài khoản</span>
                            <strong id="sp-acc-name" class="text-white"></strong>
                        </div>
                        <div class="px-3.5 py-2.5 flex items-center justify-between gap-2">
                            <span class="text-[#8c99aa]">Số tài khoản</span>
                            <div class="flex items-center gap-2">
                                <strong id="sp-acc-num" class="font-mono-shop text-white"></strong>
                                <button type="button" onclick="copyText(document.getElementById('sp-acc-num').textContent)" class="cursor-pointer px-2 py-0.5 bg-[#151e2b] border border-[#2a374b] text-[11px] text-[#7db4e8] hover:text-white">Copy</button>
                            </div>
                        </div>
                        <div class="px-3.5 py-2.5 flex items-center justify-between gap-2">
                            <span class="text-[#8c99aa]">Số tiền</span>
                            <div class="flex items-center gap-2">
                                <strong id="sp-amount" class="font-mono-shop text-sm text-[#c8aa6e]"></strong>
                                <button type="button" onclick="copyText(String(activeOrderTotal))" class="cursor-pointer px-2 py-0.5 bg-[#151e2b] border border-[#2a374b] text-[11px] text-[#7db4e8] hover:text-white">Copy</button>
                            </div>
                        </div>
                        <div class="px-3.5 py-2.5 flex items-center justify-between gap-2 bg-[#16120b]">
                            <span class="text-[#c8aa6e] font-medium">Nội dung CK</span>
                            <div class="flex items-center gap-2">
                                <strong id="sp-memo" class="font-mono-shop text-sm text-[#f0e6d2]"></strong>
                                <button type="button" onclick="copyText(document.getElementById('sp-memo').textContent)" class="cursor-pointer px-2 py-0.5 bg-[#2a2214] border border-[#785a28] text-[11px] text-[#f0e6d2] hover:bg-[#3a2f1c]">Copy</button>
                            </div>
                        </div>
                    </div>

                    <div class="text-[11.5px] text-[#8c99aa]">
                        Giữ nguyên <strong class="text-[#f0e6d2]">Nội dung CK</strong> để hệ thống SePay Webhook tự động xác nhận đơn hàng trong vài giây.
                    </div>

                    <div id="sp-sim-wrap" class="hidden pt-2 border-t border-[#243041] flex flex-wrap items-center justify-between gap-2">
                        <span class="text-[11px] text-[#8c99aa] font-mono-shop">Local Dev Mode:</span>
                        <button type="button" id="sp-sim-btn" onclick="simulateSepay()" class="cursor-pointer px-3.5 py-1.5 bg-emerald-900/60 hover:bg-emerald-800/70 border border-emerald-600/60 text-emerald-200 text-xs font-medium transition-colors">
                            Giả lập SePay gửi Webhook (Test thanh toán)
                        </button>
                    </div>
                </div>
            </div>

            <!-- Paid Success View -->
            <div id="sp-paid-view" class="hidden p-7 text-center space-y-4">
                <div class="w-12 h-12 mx-auto bg-emerald-950 border border-emerald-600 flex items-center justify-center text-emerald-300">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <div>
                    <h3 class="font-serif-wiki text-2xl font-bold text-[#f0e6d2]">Thanh Toán Thành Công!</h3>
                    <p class="text-xs text-[#9aa8ba] mt-1">SePay Webhook đã xác nhận giao dịch chuyển khoản cho đơn hàng của bạn.</p>
                </div>
                <div id="sp-receipt" class="max-w-md mx-auto bg-[#090d12] border border-[#243041] divide-y divide-[#1b2432] text-xs text-left font-mono-shop"></div>
                <div class="pt-2">
                    <button type="button" onclick="closeSepayModal()" class="cursor-pointer px-6 py-2 bg-[#c8aa6e] hover:bg-[#d8bc82] text-[#090d12] text-xs font-semibold">
                        Tiếp tục xem cửa hàng
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Subtle Toast Notification -->
    <div id="toast" class="hidden fixed bottom-5 right-5 z-50 px-4 py-2.5 bg-[#151e2b] border border-[#c8aa6e] text-xs text-[#f0e6d2] shadow-lg"></div>

    <script>
        const PRODUCTS = @json($products);
        const PRODUCT_MAP = Object.fromEntries(PRODUCTS.map(p => [p.sku, p]));
        let cart = JSON.parse(localStorage.getItem('coa_merch_cart') || '[]');

        function formatVnd(n) {
            return new Intl.NumberFormat('vi-VN').format(n) + '₫';
        }

        function saveCart() {
            localStorage.setItem('coa_merch_cart', JSON.stringify(cart));
            renderCart();
        }

        function showToast(msg) {
            const el = document.getElementById('toast');
            el.textContent = msg;
            el.classList.remove('hidden');
            clearTimeout(window._toastTimer);
            window._toastTimer = setTimeout(() => el.classList.add('hidden'), 2400);
        }

        function filterCat(cat, btn) {
            document.querySelectorAll('.cat-btn').forEach(b => {
                b.className = 'cat-btn cursor-pointer px-3.5 py-1.5 bg-[#0f141c] text-[#9aa8ba] border border-[#243041] hover:text-white';
            });
            btn.className = 'cat-btn cursor-pointer px-3.5 py-1.5 bg-[#1b2535] text-[#f0e6d2] border border-[#785a28] font-medium';
            document.querySelectorAll('.product-card').forEach(card => {
                card.classList.toggle('hidden', cat !== 'all' && card.dataset.category !== cat);
            });
        }

        function addToCart(sku, overrideVariant = null) {
            const p = PRODUCT_MAP[sku];
            if (!p) return;
            const variant = overrideVariant || document.getElementById('variant-' + sku)?.value || p.variants[0];
            const existing = cart.find(i => i.sku === sku && i.variant === variant);
            if (existing) {
                existing.qty = Math.min(20, existing.qty + 1);
            } else {
                cart.push({ sku, variant, qty: 1 });
            }
            saveCart();
            showToast(`Đã thêm "${p.name}" vào giỏ hàng`);
        }

        function updateQty(idx, delta) {
            if (!cart[idx]) return;
            cart[idx].qty += delta;
            if (cart[idx].qty <= 0) cart.splice(idx, 1);
            saveCart();
        }

        function renderCart() {
            const count = cart.reduce((sum, i) => sum + i.qty, 0);
            document.getElementById('cart-badge').textContent = count;

            const listEl = document.getElementById('cart-items');
            let total = 0;

            if (!cart.length) {
                listEl.innerHTML = '<div class="py-10 text-center text-xs text-[#8c99aa]">Giỏ hàng trống. Hãy chọn một vật phẩm sưu tầm Crown of Ash!</div>';
                document.getElementById('cart-total').textContent = '0₫';
                return;
            }

            listEl.innerHTML = cart.map((item, idx) => {
                const p = PRODUCT_MAP[item.sku];
                if (!p) return '';
                total += p.price * item.qty;
                return `
                    <div class="py-3.5 flex gap-3 items-start">
                        <img src="${p.image}" alt="" class="w-16 h-12 object-cover border border-[#243041] shrink-0">
                        <div class="flex-1 min-w-0">
                            <div class="text-xs font-semibold text-[#f0e6d2] truncate">${p.name}</div>
                            <div class="text-[11px] text-[#8c99aa]">${item.variant}</div>
                            <div class="mt-2 flex items-center justify-between">
                                <span class="font-mono-shop text-xs text-[#c8aa6e]">${formatVnd(p.price * item.qty)}</span>
                                <div class="flex items-center border border-[#243041] bg-[#0b0f15] font-mono-shop text-xs">
                                    <button type="button" onclick="updateQty(${idx}, -1)" class="cursor-pointer px-2 py-0.5 hover:bg-[#1a2331]">-</button>
                                    <span class="px-2">${item.qty}</span>
                                    <button type="button" onclick="updateQty(${idx}, 1)" class="cursor-pointer px-2 py-0.5 hover:bg-[#1a2331]">+</button>
                                </div>
                            </div>
                        </div>
                    </div>`;
            }).join('');

            document.getElementById('cart-total').textContent = formatVnd(total);
        }

        function openProductDetail(sku) {
            const p = PRODUCT_MAP[sku];
            if (!p) return;
            document.getElementById('pm-sku').textContent = p.sku;
            document.getElementById('pm-img').src = p.image;
            document.getElementById('pm-img').alt = p.name;
            document.getElementById('pm-cat').textContent = p.category_label;
            document.getElementById('pm-name').textContent = p.name;
            document.getElementById('pm-sub').textContent = p.subtitle;
            document.getElementById('pm-price').textContent = formatVnd(p.price);

            const specsEl = document.getElementById('pm-specs');
            specsEl.innerHTML = Object.entries(p.specs).map(([k, v]) => `
                <div class="flex justify-between gap-3 border-b border-[#1b2432] pb-1.5">
                    <dt class="text-[#8c99aa] shrink-0">${k}</dt>
                    <dd class="text-[#d4dce6] text-right">${v}</dd>
                </div>`).join('');

            const varEl = document.getElementById('pm-variant');
            varEl.innerHTML = p.variants.map(v => `<option value="${v}">${v}</option>`).join('');

            document.getElementById('pm-add-btn').onclick = () => {
                addToCart(sku, varEl.value);
                closeProductDetail();
                openCart();
            };

            document.getElementById('product-modal').classList.remove('hidden');
        }

        function closeProductDetail() {
            document.getElementById('product-modal').classList.add('hidden');
        }

        let activeOrderCode = null;
        let activeOrderTotal = 0;
        let pollTimer = null;

        function copyText(text) {
            navigator.clipboard?.writeText(text).then(() => showToast('Đã sao chép: ' + text));
        }

        function openCart() {
            renderCart();
            document.getElementById('cart-drawer').classList.remove('hidden');
        }

        function closeCart() {
            document.getElementById('cart-drawer').classList.add('hidden');
        }

        function closeSepayModal() {
            document.getElementById('sepay-modal').classList.add('hidden');
            if (pollTimer) {
                clearInterval(pollTimer);
                pollTimer = null;
            }
        }

        function openSepayModal(orderData) {
            activeOrderCode = orderData.order_code;
            activeOrderTotal = orderData.total_vnd;
            const pay = orderData.payment;

            document.getElementById('sp-order-code').textContent = orderData.order_code;
            document.getElementById('sp-qr-img').src = pay.qr_url;
            document.getElementById('sp-bank').textContent = pay.bank;
            document.getElementById('sp-acc-name').textContent = pay.account_name;
            document.getElementById('sp-acc-num').textContent = pay.account_number;
            document.getElementById('sp-amount').textContent = formatVnd(orderData.total_vnd);
            document.getElementById('sp-memo').textContent = pay.transfer_content;

            document.getElementById('sp-pending-view').classList.remove('hidden');
            document.getElementById('sp-paid-view').classList.add('hidden');
            document.getElementById('sp-sim-wrap').classList.toggle('hidden', !pay.allow_simulate);
            document.getElementById('sepay-modal').classList.remove('hidden');

            if (pollTimer) clearInterval(pollTimer);
            pollTimer = setInterval(() => checkOrderStatus(orderData.order_code), 3000);
        }

        async function checkOrderStatus(orderCode) {
            try {
                const res = await fetch(`/shop/orders/${orderCode}/status`, { headers: { 'Accept': 'application/json' } });
                if (!res.ok) return;
                const data = await res.json();
                if (data.status === 'paid') {
                    if (pollTimer) {
                        clearInterval(pollTimer);
                        pollTimer = null;
                    }
                    document.getElementById('sp-pending-view').classList.add('hidden');
                    document.getElementById('sp-paid-view').classList.remove('hidden');
                    document.getElementById('sp-receipt').innerHTML = `
                        <div class="px-4 py-2 flex justify-between"><span class="text-[#8c99aa]">Mã đơn hàng</span><span class="text-[#c8aa6e]">${data.order_code}</span></div>
                        <div class="px-4 py-2 flex justify-between"><span class="text-[#8c99aa]">Số tiền đã nhận</span><span class="text-emerald-300">${formatVnd(data.paid_amount)}</span></div>
                        <div class="px-4 py-2 flex justify-between"><span class="text-[#8c99aa]">Ngân hàng</span><span class="text-white">${data.sepay_gateway || '-'}</span></div>
                        <div class="px-4 py-2 flex justify-between"><span class="text-[#8c99aa]">Mã tham chiếu</span><span class="text-white">${data.sepay_reference_code || '-'}</span></div>
                        <div class="px-4 py-2 flex justify-between"><span class="text-[#8c99aa]">Thời gian</span><span class="text-white">${data.paid_at || '-'}</span></div>
                    `;
                } else if (data.status === 'underpaid') {
                    document.getElementById('sp-poll-status').innerHTML = `<span class="text-amber-300">Đã nhận ${formatVnd(data.paid_amount)} / ${formatVnd(data.total_vnd)} — thiếu ${formatVnd(data.total_vnd - data.paid_amount)}</span>`;
                }
            } catch (_) {}
        }

        async function simulateSepay() {
            if (!activeOrderCode) return;
            const btn = document.getElementById('sp-sim-btn');
            btn.disabled = true;
            btn.textContent = 'Đang gửi Webhook SePay...';
            try {
                const res = await fetch(`/shop/orders/${activeOrderCode}/simulate-sepay`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                });
                if (res.ok) {
                    await checkOrderStatus(activeOrderCode);
                } else {
                    showToast('Không thể giả lập Webhook SePay.');
                }
            } finally {
                btn.disabled = false;
                btn.textContent = 'Giả lập SePay gửi Webhook (Test thanh toán)';
            }
        }

        async function submitCheckout(e) {
            e.preventDefault();
            if (!cart.length) {
                showToast('Giỏ hàng đang trống!');
                return;
            }
            const form = e.target;
            const btn = document.getElementById('checkout-btn');
            btn.disabled = true;
            btn.textContent = 'Đang tạo mã QR SePay...';

            try {
                const res = await fetch('{{ route("shop.checkout") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        customer_name: form.customer_name.value,
                        email: form.email.value,
                        phone: form.phone.value,
                        address: form.address.value,
                        items: cart,
                    }),
                });
                const data = await res.json();
                if (!res.ok) {
                    showToast(data.message || 'Vui lòng kiểm tra lại thông tin đặt hàng.');
                    return;
                }
                cart = [];
                saveCart();
                form.reset();
                closeCart();
                openSepayModal(data);
            } finally {
                btn.disabled = false;
                btn.textContent = 'Tạo mã QR thanh toán SePay';
            }
        }

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                closeProductDetail();
                closeCart();
                closeSepayModal();
            }
        });

        renderCart();
    </script>
</body>
</html>
