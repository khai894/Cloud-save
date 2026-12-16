<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $product['name'] }} | Crown of Ash Merch</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400;12..96,500;12..96,600;12..96,700&family=Exo+2:wght@600;700;800&family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&family=Titillium+Web:wght@600;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --font-riot-brand: 'Space Grotesk', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            --font-riot-text: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        body {
            background-color: #ffffff;
            color: #111111;
            font-family: var(--font-riot-text);
            font-size: 14px;
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
        }
        .font-riot-brand {
            font-family: var(--font-riot-brand);
            letter-spacing: -0.015em;
        }
        .font-product {
            font-family: 'Bricolage Grotesque', 'Space Grotesk', sans-serif;
            letter-spacing: -0.015em;
        }
        .tabular-price {
            font-variant-numeric: tabular-nums;
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; }
        }
    </style>
</head>
<body>
    @include('partials.site-header', ['active' => 'shop', 'showCartDrawer' => true])

    <!-- Breadcrumb -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 pt-6 pb-4">
        <nav aria-label="Breadcrumb" class="font-product text-[15.5px] text-[#666666] flex flex-wrap items-center gap-2.5">
            <a href="{{ route('shop.index') }}" class="hover:text-[#111111] transition-colors">Shop</a>
            <span class="text-[#aaaaaa]">/</span>
            <span class="text-[#111111] font-semibold">{{ $product['name'] }}</span>
        </nav>
    </div>

    <!-- Riot Games Merch Product Detail Layout (Matches K/DA Kai'Sa PDP Reference) -->
    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-4 pb-16">
        <div class="grid lg:grid-cols-12 gap-10 lg:gap-14 items-start">
            <!-- Left: Large Clean Studio Product Showcase with Arrows & Thumbnails -->
            @php
                $pdpGallery = $product['images'] ?? [$product['image']];
            @endphp
            <div class="lg:col-span-7 space-y-3">
                <div class="relative group bg-[#f4f4f4] border border-[#ececec] overflow-hidden">
                    <img id="pdp-main-img"
                         src="{{ $pdpGallery[0] }}"
                         alt="{{ $product['name'] }}"
                         class="w-full aspect-[4/3] object-cover block">
                    <div class="absolute top-4 left-4 flex items-center gap-1.5">
                        @if (! empty($product['out_of_stock']))
                            <span class="font-product px-3 py-1 text-[12.5px] font-medium leading-none rounded-[2px] bg-[#737373] text-white">
                                Hết hàng
                            </span>
                        @endif
                        @if ($product['badge'])
                            @php
                                $pdpBadgeClass = match($product['badge']) {
                                    'Mới' => 'bg-[#8ad816] text-[#111111]',
                                    'Collector' => 'bg-[#5b21b6] text-white',
                                    'Giới hạn' => 'bg-[#f5c518] text-[#111111]',
                                    'Test 2K' => 'bg-[#e51937] text-white',
                                    default => 'bg-[#111111] text-white',
                                };
                            @endphp
                            <span class="font-product px-3 py-1 text-[12.5px] font-medium leading-none rounded-[2px] {{ $pdpBadgeClass }}">
                                {{ $product['badge'] }}
                            </span>
                        @endif
                    </div>

                    @if (count($pdpGallery) > 1)
                        <button type="button" onclick="cyclePdpImage(-1)" aria-label="Ảnh trước"
                                class="cursor-pointer absolute left-4 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/95 border border-[#d4d4d4] hover:border-[#111111] text-[#111111] shadow-md flex items-center justify-center opacity-0 group-hover:opacity-100 focus:opacity-100 transition-opacity">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                            </svg>
                        </button>
                        <button type="button" onclick="cyclePdpImage(1)" aria-label="Ảnh tiếp theo"
                                class="cursor-pointer absolute right-4 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/95 border border-[#d4d4d4] hover:border-[#111111] text-[#111111] shadow-md flex items-center justify-center opacity-0 group-hover:opacity-100 focus:opacity-100 transition-opacity">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </button>
                    @endif
                </div>

                @if (count($pdpGallery) > 1)
                    <div class="flex items-center gap-2.5">
                        @foreach ($pdpGallery as $idx => $imgUrl)
                            <button type="button" onclick="setPdpImage({{ $idx }})"
                                    data-pdp-thumb="{{ $idx }}"
                                    class="pdp-thumb cursor-pointer w-20 h-16 bg-[#f4f4f4] border-2 overflow-hidden transition-colors {{ $idx === 0 ? 'border-[#111111]' : 'border-transparent hover:border-[#aaaaaa]' }}">
                                <img src="{{ $imgUrl }}" alt="" class="w-full h-full object-cover block">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Right: Title, Price, Size/Variant Boxes, Gold Add to Cart + Red Buy Now, Description -->
            <div class="lg:col-span-5 space-y-6">
                <div class="space-y-2.5">
                    <div class="text-[11px] font-semibold uppercase tracking-[0.12em] text-[#777777]">
                        Crown of Ash &nbsp;|&nbsp; {{ $product['category_label'] }} &nbsp;|&nbsp; {{ $product['sku'] }}
                    </div>

                    <h1 class="font-product text-2xl sm:text-[32px] font-bold tracking-tight text-[#111111] leading-[1.18]">
                        {{ $product['name'] }}
                    </h1>

                    @php
                        $pdpWishlisted = in_array($product['sku'], $wishlistSkus ?? [], true);
                    @endphp
                    <div class="flex items-center justify-between gap-3 pt-1">
                        <div class="font-product tabular-price text-2xl font-medium text-[#111111]">
                            {{ number_format($product['price'], 0, ',', '.') }}₫
                        </div>
                        <button type="button" id="pdp-wishlist-btn"
                                onclick="togglePdpWishlist(this)"
                                aria-label="Lưu yêu thích"
                                class="cursor-pointer inline-flex items-center gap-1.5 px-3 py-1.5 border border-[#e0e0e0] hover:border-[#111111] rounded-[3px] text-xs font-medium transition-colors {{ $pdpWishlisted ? 'text-[#e51937] border-[#e51937]/40' : 'text-[#333333]' }}">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="{{ $pdpWishlisted ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.9">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
                            </svg>
                            <span id="pdp-wl-label">{{ $pdpWishlisted ? 'Đã yêu thích' : 'Yêu thích' }}</span>
                        </button>
                    </div>
                </div>

                <!-- Variant / Size Selector (Riot Gold Active Box like XS in reference) -->
                <div class="space-y-2.5">
                    <div class="text-xs text-[#444444]">
                        {{ $product['category'] === 'apparel' ? 'Size' : 'Phiên bản' }}:
                        <strong id="selected-variant-label" class="text-[#111111]">{{ $product['variants'][0] }}</strong>
                    </div>

                    <div class="flex flex-wrap gap-2" id="pdp-variant-list">
                        @foreach ($product['variants'] as $idx => $variant)
                            <button type="button"
                                    data-variant="{{ $variant }}"
                                    onclick="selectPdpVariant(this)"
                                    class="pdp-variant-btn cursor-pointer min-w-[52px] px-3.5 py-2.5 text-xs font-semibold border rounded-[3px] transition-colors {{ $idx === 0 ? 'bg-[#c89b3c] border-[#c89b3c] text-[#111111]' : 'bg-white border-[#111111] text-[#111111] hover:bg-[#f4f4f4]' }}">
                                {{ $variant }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <!-- Quantity Stepper -->
                <div class="space-y-2">
                    <div class="text-xs text-[#444444]">Số lượng</div>
                    <div class="inline-flex items-center border border-[#111111] rounded-[3px]">
                        <button type="button" onclick="adjustPdpQty(-1)" class="cursor-pointer w-10 h-10 text-base text-[#111111] hover:bg-[#f4f4f4]">−</button>
                        <span id="pdp-qty" class="w-11 text-center text-sm font-semibold tabular-price">1</span>
                        <button type="button" onclick="adjustPdpQty(1)" class="cursor-pointer w-10 h-10 text-base text-[#111111] hover:bg-[#f4f4f4]">+</button>
                    </div>
                </div>

                <!-- Action Buttons: Riot Gold ADD TO CART + Red Express Checkout Icon (or Out of Stock state) -->
                @if (! empty($product['out_of_stock']))
                    <div class="pt-1 space-y-2">
                        <button type="button" disabled
                                class="w-full h-12 rounded-[3px] bg-[#737373] text-white text-xs font-bold uppercase tracking-[0.08em] cursor-not-allowed">
                            Tạm hết hàng
                        </button>
                        <p class="text-xs text-[#666666]">Sản phẩm này hiện đã hết hàng. Bạn có thể gửi phản hồi ở cuối trang để nhận thông báo khi mở bán lại.</p>
                    </div>
                @else
                    <div class="flex items-stretch gap-2.5 pt-1">
                        <button type="button" onclick="addCurrentToCart(false)"
                                class="flex-1 cursor-pointer h-12 rounded-[3px] bg-[#c89b3c] hover:bg-[#b5892e] text-[#111111] text-xs font-bold uppercase tracking-[0.08em] transition-colors">
                            Thêm vào giỏ hàng
                        </button>
                        <button type="button" onclick="addCurrentToCart(true)"
                                title="Mua ngay & Thanh toán"
                                aria-label="Mua ngay và đi tới thanh toán"
                                class="cursor-pointer w-14 h-12 rounded-[3px] bg-[#e51937] hover:bg-[#c4142e] text-white flex items-center justify-center transition-colors shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 2.3a1 1 0 00.7 1.7H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                        </button>
                    </div>
                @endif

                <!-- Description & Specifications -->
                <div class="pt-5 border-t border-[#e5e5e5] space-y-5">
                    <div>
                        <h2 class="text-sm font-semibold text-[#111111] mb-2">Mô tả</h2>
                        <p class="text-sm text-[#444444] leading-relaxed">
                            {{ $product['subtitle'] }}
                        </p>
                    </div>

                    <div>
                        <h2 class="text-sm font-semibold text-[#111111] mb-2">Thông số chi tiết</h2>
                        <div class="divide-y divide-[#efefef] border-t border-b border-[#efefef]">
                            @foreach ($product['specs'] as $label => $value)
                                <div class="py-2.5 flex justify-between gap-4 text-xs">
                                    <span class="text-[#666666]">{{ $label }}</span>
                                    <span class="text-[#111111] font-medium text-right">{{ $value }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Related Products -->
        @if (count($related))
            <section class="mt-20 pt-10 border-t border-[#e5e5e5]">
                <div class="flex items-center justify-between mb-7">
                    <h2 class="font-riot-brand text-xl font-bold uppercase tracking-tight text-[#111111]">
                        Sản phẩm khác
                    </h2>
                    <a href="{{ route('shop.index') }}" class="text-xs font-semibold text-[#111111] hover:text-[#e51937]">
                        Xem tất cả →
                    </a>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-7">
                    @foreach ($related as $item)
                        <a href="{{ route('shop.product', ['sku' => $item['sku']]) }}" class="group block">
                            <div class="aspect-[4/3] bg-[#f4f4f4] border border-[#ececec] overflow-hidden">
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" loading="lazy" class="w-full h-full object-cover block group-hover:scale-[1.04] transition-transform duration-300">
                            </div>
                            <div class="font-product pt-3 space-y-1">
                                <div class="text-[15px] font-bold text-[#111111]">{{ $item['name'] }}</div>
                                <div class="tabular-price text-[14.5px] font-normal text-[#1a1a1a]">{{ number_format($item['price'], 0, ',', '.') }}₫</div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif
    </main>

    @include('partials.shop-footer', ['products' => $products, 'currentProductName' => $product['name']])

    @include('partials.shop-cart-drawer', ['products' => $products])

    <script>
        const IS_AUTHENTICATED = @json(auth()->check());
        const CURRENT_SKU = @json($product['sku']);
        const PDP_GALLERY = @json($product['images'] ?? [$product['image']]);
        let pdpImgIndex = 0;
        let selectedVariant = @json($product['variants'][0]);
        let selectedQty = 1;

        async function togglePdpWishlist(btn) {
            if (!IS_AUTHENTICATED) {
                openSignInModal();
                return;
            }
            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const res = await fetch('{{ route('account.wishlist.toggle') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({ sku: CURRENT_SKU }),
            });
            if (!res.ok) return;
            const data = await res.json();
            const svg = btn.querySelector('svg');
            const lbl = document.getElementById('pdp-wl-label');
            if (data.wishlisted) {
                btn.className = 'cursor-pointer inline-flex items-center gap-1.5 px-3 py-1.5 border border-[#e51937]/40 hover:border-[#111111] rounded-[3px] text-xs font-medium transition-colors text-[#e51937]';
                if (svg) svg.setAttribute('fill', 'currentColor');
                if (lbl) lbl.textContent = 'Đã yêu thích';
            } else {
                btn.className = 'cursor-pointer inline-flex items-center gap-1.5 px-3 py-1.5 border border-[#e0e0e0] hover:border-[#111111] rounded-[3px] text-xs font-medium transition-colors text-[#333333]';
                if (svg) svg.setAttribute('fill', 'none');
                if (lbl) lbl.textContent = 'Yêu thích';
            }
        }

        function setPdpImage(idx) {
            pdpImgIndex = (idx + PDP_GALLERY.length) % PDP_GALLERY.length;
            const main = document.getElementById('pdp-main-img');
            if (main) main.src = PDP_GALLERY[pdpImgIndex];
            document.querySelectorAll('.pdp-thumb').forEach((btn, i) => {
                btn.className = `pdp-thumb cursor-pointer w-20 h-16 bg-[#f4f4f4] border-2 overflow-hidden transition-colors ${i === pdpImgIndex ? 'border-[#111111]' : 'border-transparent hover:border-[#aaaaaa]'}`;
            });
        }

        function cyclePdpImage(step) {
            setPdpImage(pdpImgIndex + step);
        }

        function selectPdpVariant(btn) {
            selectedVariant = btn.dataset.variant;
            document.getElementById('selected-variant-label').textContent = selectedVariant;
            document.querySelectorAll('.pdp-variant-btn').forEach(b => {
                b.className = 'pdp-variant-btn cursor-pointer min-w-[52px] px-3.5 py-2.5 text-xs font-semibold border rounded-[3px] bg-white border-[#111111] text-[#111111] hover:bg-[#f4f4f4] transition-colors';
            });
            btn.className = 'pdp-variant-btn cursor-pointer min-w-[52px] px-3.5 py-2.5 text-xs font-semibold border rounded-[3px] bg-[#c89b3c] border-[#c89b3c] text-[#111111] transition-colors';
        }

        function adjustPdpQty(delta) {
            selectedQty = Math.min(20, Math.max(1, selectedQty + delta));
            document.getElementById('pdp-qty').textContent = String(selectedQty);
        }

        function addCurrentToCart(buyNow) {
            addItemToCart(CURRENT_SKU, selectedVariant, selectedQty, false, buyNow);
            if (buyNow) {
                window.location.href = '{{ route('shop.checkout.page') }}';
            }
        }

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                closeCart();
                closeSignInModal();
            }
        });
    </script>
</body>
</html>
