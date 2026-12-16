<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Crown of Ash Merch</title>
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
            line-height: 1.55;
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
        details.refine-group > summary {
            list-style: none;
        }
        details.refine-group > summary::-webkit-details-marker {
            display: none;
        }
        details.refine-group[open] .refine-caret {
            transform: rotate(90deg);
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; }
        }
    </style>
</head>
<body>
    @include('partials.site-header', ['active' => 'shop', 'showCartDrawer' => true])

    <!-- Riot Merch Page Title & Toolbar -->
    <div class="border-b border-[#e5e5e5] bg-white">
        <div class="max-w-[1640px] mx-auto px-4 sm:px-6 lg:px-8 py-8 md:py-10">
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
                <div>
                    <h1 class="font-riot-brand text-3xl sm:text-4xl font-bold uppercase tracking-tight text-[#111111]">
                        Crown of Ash Merch
                    </h1>
                    <p class="mt-2 text-sm text-[#555555] max-w-2xl">
                        Ấn phẩm sưu tầm chính hãng mùa 1. Chọn sản phẩm để xem chi tiết, chọn kích cỡ/phiên bản và thêm vào giỏ hàng.
                    </p>
                </div>

                <!-- Search + Hidden REFINE Filter Trigger -->
                <div class="flex flex-wrap items-center gap-2.5">
                    <div class="relative">
                        <input id="shop-search" type="search" placeholder="Tìm sản phẩm..."
                               oninput="applyFilters()"
                               class="w-48 sm:w-60 pl-8 pr-3 py-2.5 text-xs bg-[#f5f5f5] border border-[#e0e0e0] focus:bg-white focus:border-[#111111] focus:outline-none transition-colors">
                        <svg class="w-3.5 h-3.5 text-[#777777] absolute left-2.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7"/><path d="M21 21l-4.35-4.35"/>
                        </svg>
                    </div>

                    <button type="button" onclick="openRefineDrawer()"
                            class="cursor-pointer inline-flex items-center gap-2 px-4 py-2.5 bg-white border-[1.5px] border-[#111111] hover:bg-[#111111] hover:text-white text-[#111111] text-xs font-bold uppercase tracking-wider transition-colors">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 6h18M6 12h12M10 18h4"/>
                        </svg>
                        <span>Bộ lọc &amp; Sắp xếp</span>
                        <span id="refine-active-badge" class="hidden px-1.5 py-0.5 text-[10px] rounded-sm bg-[#e51937] text-white leading-none">0</span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Seamless Riot Merch Tile Grid (Variants/Sizes Inside PDP, Cart Icon & Arrows Appear on Hover) -->
    <main class="max-w-[1640px] mx-auto px-4 sm:px-6 lg:px-8 pt-7 pb-6">
        <div id="active-filter-chips" class="empty:hidden flex flex-wrap items-center gap-1.5 mb-5"></div>

        <div id="product-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-[4px] bg-white">
            @foreach ($products as $index => $p)
                @php
                    $gallery = $p['images'] ?? [$p['image']];
                    $badgeClass = match($p['badge']) {
                        'Mới' => 'bg-[#8ad816] text-[#111111]',
                        'Collector' => 'bg-[#5b21b6] text-white',
                        'Giới hạn' => 'bg-[#f5c518] text-[#111111]',
                        'Test 2K' => 'bg-[#e51937] text-white',
                        'Bán chạy' => 'bg-[#111111] text-white',
                        default => 'bg-[#111111] text-white',
                    };
                @endphp
                <article id="{{ $p['sku'] }}"
                         data-sku="{{ $p['sku'] }}"
                         data-category="{{ $p['category'] }}"
                         data-badge="{{ $p['badge'] ?? '' }}"
                         data-price="{{ $p['price'] }}"
                         data-name="{{ mb_strtolower($p['name']) }}"
                         data-order="{{ $index }}"
                         class="product-card relative overflow-hidden group bg-[#f5f5f5] p-6 sm:p-8 flex flex-col justify-between transition-colors hover:bg-[#efefef]">
                    <!-- Tile Top Strip (Brand Mark Left | Riot Badges + Heart Right) -->
                    @php
                        $isWishlisted = in_array($p['sku'], $wishlistSkus ?? [], true);
                    @endphp
                    <div class="flex items-center justify-between gap-2 min-h-[32px] mb-4">
                        <span class="text-[13px] font-black uppercase tracking-[0.05em] text-[#2c343b]" style="font-family: 'Titillium Web', 'Exo 2', sans-serif;">
                            Crown of Ash
                        </span>
                        <div class="flex items-center gap-2">
                            @if (! empty($p['out_of_stock']))
                                <span class="font-product px-3.5 py-1.5 text-[13px] font-medium leading-none rounded-[2px] bg-[#737373] text-white">
                                    Hết hàng
                                </span>
                            @endif
                            @if ($p['badge'])
                                <span class="font-product px-3.5 py-1.5 text-[13px] font-medium leading-none rounded-[2px] {{ $badgeClass }}">
                                    {{ $p['badge'] }}
                                </span>
                            @endif
                            <button type="button"
                                    onclick="toggleWishlist(event, '{{ $p['sku'] }}', this)"
                                    data-wishlisted="{{ $isWishlisted ? '1' : '0' }}"
                                    aria-label="Yêu thích {{ $p['name'] }}"
                                    title="{{ $isWishlisted ? 'Bỏ yêu thích' : 'Lưu yêu thích' }}"
                                    class="cursor-pointer ml-1 p-1 transition-colors {{ $isWishlisted ? 'text-[#e51937]' : 'text-[#111111] hover:text-[#e51937]' }}">
                                <svg class="w-[21px] h-[21px]" viewBox="0 0 24 24" fill="{{ $isWishlisted ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Center Image with Hover Left/Right Arrows -->
                    <div class="relative aspect-[4/3] overflow-hidden bg-[#161514]">
                        <a href="{{ route('shop.product', ['sku' => $p['sku']]) }}" class="block w-full h-full">
                            <img id="card-img-{{ $p['sku'] }}"
                                 src="{{ $gallery[0] }}"
                                 alt="{{ $p['name'] }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover block transition-transform duration-300 group-hover:scale-[1.03]">
                        </a>

                        @if (count($gallery) > 1)
                            <button type="button"
                                    onclick="cycleCardImage(event, '{{ $p['sku'] }}', -1)"
                                    aria-label="Ảnh trước"
                                    class="cursor-pointer absolute left-3.5 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/95 border border-[#d4d4d4] hover:border-[#111111] text-[#111111] shadow-md flex items-center justify-center opacity-0 group-hover:opacity-100 focus:opacity-100 transition-opacity duration-150">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
                                </svg>
                            </button>

                            <button type="button"
                                    onclick="cycleCardImage(event, '{{ $p['sku'] }}', 1)"
                                    aria-label="Ảnh tiếp theo"
                                    class="cursor-pointer absolute right-3.5 top-1/2 -translate-y-1/2 w-12 h-12 rounded-full bg-white/95 border border-[#d4d4d4] hover:border-[#111111] text-[#111111] shadow-md flex items-center justify-center opacity-0 group-hover:opacity-100 focus:opacity-100 transition-opacity duration-150">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                </svg>
                            </button>

                            <div id="card-dots-{{ $p['sku'] }}" class="absolute bottom-3 inset-x-0 flex items-center justify-center gap-1.5 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none">
                                @foreach ($gallery as $gIdx => $imgUrl)
                                    <span class="h-1.5 rounded-full transition-all {{ $gIdx === 0 ? 'w-5 bg-white' : 'w-1.5 bg-white/55' }}"></span>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Tile Bottom Row: Title & Price Left | Hover-Only Cart Icon Right -->
                    <div class="pt-5 flex items-end justify-between gap-3">
                        <a href="{{ route('shop.product', ['sku' => $p['sku']]) }}" class="font-product min-w-0 flex-1 space-y-1">
                            <h2 class="text-[18px] font-bold text-[#111111] leading-snug">
                                {{ $p['name'] }}
                            </h2>
                            <div class="tabular-price text-[16.5px] font-normal text-[#1a1a1a]">
                                {{ number_format($p['price'], 0, ',', '.') }}₫
                            </div>
                        </a>

                        @if (empty($p['out_of_stock']))
                            <button type="button"
                                    onclick="openInlineQuickAdd('{{ $p['sku'] }}')"
                                    aria-label="Thêm {{ $p['name'] }} vào giỏ hàng"
                                    title="Thêm vào giỏ hàng"
                                    class="cursor-pointer w-12 h-12 shrink-0 bg-white border border-[#d4d4d4] hover:border-[#111111] hover:bg-[#111111] hover:text-white text-[#111111] flex items-center justify-center opacity-0 group-hover:opacity-100 focus:opacity-100 transition-all duration-150">
                                <svg class="w-[22px] h-[22px]" fill="none" stroke="currentColor" stroke-width="1.9" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 2.3a1 1 0 00.7 1.7H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                            </button>
                        @endif
                    </div>

                    @if (empty($p['out_of_stock']))
                        <!-- Riot-Style In-Card White Slide-Up Quick-Add Panel (Matches Reference) -->
                        <div id="inline-qa-{{ $p['sku'] }}"
                             data-inline-qa-panel
                             class="hidden absolute inset-x-0 bottom-0 z-20 bg-white border-t border-[#e5e5e5] p-6 sm:p-8 shadow-[0_-12px_30px_rgba(0,0,0,0.08)] flex flex-col justify-between gap-4">
                            <!-- Top Row: Title + Price Left | Square × Close Button Right -->
                            <div class="flex items-start justify-between gap-3">
                                <a href="{{ route('shop.product', ['sku' => $p['sku']]) }}" class="font-product min-w-0 flex-1 space-y-1">
                                    <div class="text-[18px] font-bold text-[#111111] leading-snug">
                                        {{ $p['name'] }}
                                    </div>
                                    <div class="tabular-price text-[16.5px] font-normal text-[#1a1a1a]">
                                        {{ number_format($p['price'], 0, ',', '.') }}₫
                                    </div>
                                </a>
                                <button type="button"
                                        onclick="closeAllInlineQuickAdd()"
                                        aria-label="Đóng"
                                        class="cursor-pointer w-12 h-12 shrink-0 bg-white border border-[#d4d4d4] hover:border-[#111111] text-[#111111] flex items-center justify-center transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>
                            </div>

                            <!-- Divider + Variant Selector -->
                            <div class="pt-3.5 border-t border-[#e5e5e5]">
                                @if (count($p['variants']) > 1)
                                    <div class="flex flex-wrap gap-1.5" data-inline-variants="{{ $p['sku'] }}">
                                        @foreach ($p['variants'] as $vIdx => $variant)
                                            <button type="button"
                                                    data-variant-val="{{ $variant }}"
                                                    onclick="selectInlineVariant('{{ $p['sku'] }}', this)"
                                                    class="inline-v-btn cursor-pointer px-2.5 py-1.5 text-[11.5px] font-semibold border rounded-[2px] transition-colors {{ $vIdx === 0 ? 'bg-[#111111] border-[#111111] text-white' : 'bg-white border-[#d4d4d4] text-[#222222] hover:border-[#111111]' }}">
                                                {{ $variant }}
                                            </button>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <!-- Chamfered Solid Black ADD TO CART Button -->
                            <button type="button"
                                    onclick="submitInlineQuickAdd('{{ $p['sku'] }}')"
                                    style="clip-path: polygon(0 0, calc(100% - 10px) 0, 100% 10px, 100% 100%, 10px 100%, 0 calc(100% - 10px));"
                                    class="w-full cursor-pointer h-12 bg-[#0a0a0a] hover:bg-[#e51937] text-white text-xs font-bold uppercase tracking-[0.1em] transition-colors">
                                Thêm vào giỏ hàng
                            </button>
                        </div>
                    @endif
                </article>
            @endforeach
        </div>

        <!-- Empty Filter State -->
        <div id="empty-filter-state" class="hidden py-16 text-center border border-dashed border-[#dcdcdc]">
            <p class="text-sm font-semibold text-[#111111]">Không tìm thấy sản phẩm phù hợp.</p>
            <button type="button" onclick="resetFilters()" class="mt-3 cursor-pointer px-4 py-2 bg-[#111111] text-white text-xs font-bold uppercase tracking-wider">
                Hiển thị lại tất cả
            </button>
        </div>
    </main>

    @include('partials.shop-footer', ['products' => $products])

    <!-- RIOT-STYLE HIDDEN "REFINE" SLIDE-OVER FILTER DRAWER -->
    <div id="refine-backdrop" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-[1px] flex justify-end" onclick="closeRefineDrawer()">
        <div class="w-full max-w-[390px] bg-white h-full flex flex-col shadow-2xl" onclick="event.stopPropagation()">
            <div class="px-7 py-6 border-b border-[#e5e5e5] flex items-center justify-between">
                <h2 class="font-riot-brand text-[22px] font-bold uppercase tracking-tight text-[#111111]">
                    Refine
                </h2>
                <button type="button" onclick="closeRefineDrawer()"
                        class="cursor-pointer inline-flex items-center gap-2 px-4 py-1.5 border-[1.5px] border-[#111111] rounded-[3px] text-[11.5px] font-bold uppercase tracking-wider text-[#111111] hover:bg-[#111111] hover:text-white transition-colors">
                    <span>Close</span>
                    <span class="text-sm leading-none">×</span>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto px-7 divide-y divide-[#e5e5e5]">
                <details class="refine-group py-5" open>
                    <summary class="cursor-pointer flex items-center justify-between text-[15px] font-medium text-[#111111] select-none">
                        <span>Sắp xếp theo</span>
                        <span class="refine-caret text-[11px] text-[#666666] transition-transform">▶</span>
                    </summary>
                    <div id="refine-sort-list" class="mt-4 space-y-3 text-[14px]"></div>
                </details>

                <details class="refine-group py-5">
                    <summary class="cursor-pointer flex items-center justify-between text-[15px] font-medium text-[#111111] select-none">
                        <span>Danh mục</span>
                        <span class="refine-caret text-[11px] text-[#666666] transition-transform">▶</span>
                    </summary>
                    <div id="refine-cat-list" class="mt-4 space-y-3 text-[14px]"></div>
                </details>

                <details class="refine-group py-5">
                    <summary class="cursor-pointer flex items-center justify-between text-[15px] font-medium text-[#111111] select-none">
                        <span>Khoảng giá</span>
                        <span class="refine-caret text-[11px] text-[#666666] transition-transform">▶</span>
                    </summary>
                    <div id="refine-price-list" class="mt-4 space-y-3 text-[14px]"></div>
                </details>

                <details class="refine-group py-5">
                    <summary class="cursor-pointer flex items-center justify-between text-[15px] font-medium text-[#111111] select-none">
                        <span>Bộ sưu tập &amp; Nhãn</span>
                        <span class="refine-caret text-[11px] text-[#666666] transition-transform">▶</span>
                    </summary>
                    <div id="refine-badge-list" class="mt-4 space-y-3 text-[14px]"></div>
                </details>
            </div>

            <div class="px-7 py-5 border-t border-[#e5e5e5] bg-[#fafafa] flex items-center gap-3">
                <button type="button" onclick="resetFilters()"
                        class="cursor-pointer px-4 py-3 border border-[#cccccc] hover:border-[#111111] text-xs font-bold uppercase tracking-wider text-[#333333] bg-white transition-colors">
                    Xóa lọc
                </button>
                <button type="button" onclick="closeRefineDrawer()"
                        class="flex-1 cursor-pointer py-3 bg-[#111111] hover:bg-[#e51937] text-white text-xs font-bold uppercase tracking-wider transition-colors">
                    Xem <span id="refine-result-count">{{ count($products) }}</span> sản phẩm
                </button>
            </div>
        </div>
    </div>

    @include('partials.shop-cart-drawer', ['products' => $products])

    <script>
        const IS_AUTHENTICATED = @json(auth()->check());
        const cardImageIndex = {};
        const inlineSelectedVariants = Object.fromEntries(SHOP_PRODUCTS.map(p => [p.sku, p.variants[0]]));

        function openInlineQuickAdd(sku) {
            closeAllInlineQuickAdd();
            const panel = document.getElementById(`inline-qa-${sku}`);
            if (panel) panel.classList.remove('hidden');
        }

        function closeAllInlineQuickAdd() {
            document.querySelectorAll('[data-inline-qa-panel]').forEach(el => el.classList.add('hidden'));
        }

        function selectInlineVariant(sku, btn) {
            inlineSelectedVariants[sku] = btn.dataset.variantVal;
            const wrap = document.querySelector(`[data-inline-variants="${sku}"]`);
            if (!wrap) return;
            wrap.querySelectorAll('.inline-v-btn').forEach(b => {
                b.className = 'inline-v-btn cursor-pointer px-2.5 py-1.5 text-[11.5px] font-semibold border rounded-[2px] bg-white border-[#d4d4d4] text-[#222222] hover:border-[#111111] transition-colors';
            });
            btn.className = 'inline-v-btn cursor-pointer px-2.5 py-1.5 text-[11.5px] font-semibold border rounded-[2px] bg-[#111111] border-[#111111] text-white transition-colors';
        }

        function submitInlineQuickAdd(sku) {
            const p = SHOP_PRODUCT_MAP[sku];
            if (!p) return;
            const variant = inlineSelectedVariants[sku] || p.variants[0];
            addItemToCart(sku, variant, 1, false);
            closeAllInlineQuickAdd();
        }

        async function toggleWishlist(event, sku, btn) {
            event.preventDefault();
            event.stopPropagation();

            if (!IS_AUTHENTICATED) {
                openSignInModal();
                return;
            }

            const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            try {
                const res = await fetch('{{ route('account.wishlist.toggle') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrf,
                    },
                    body: JSON.stringify({ sku }),
                });
                if (!res.ok) return;
                const data = await res.json();
                const svg = btn.querySelector('svg');
                if (data.wishlisted) {
                    btn.dataset.wishlisted = '1';
                    btn.className = 'cursor-pointer ml-1 p-1 transition-colors text-[#e51937]';
                    if (svg) svg.setAttribute('fill', 'currentColor');
                } else {
                    btn.dataset.wishlisted = '0';
                    btn.className = 'cursor-pointer ml-1 p-1 transition-colors text-[#111111] hover:text-[#e51937]';
                    if (svg) svg.setAttribute('fill', 'none');
                }
            } catch {}
        }

        function cycleCardImage(event, sku, step) {
            event.preventDefault();
            event.stopPropagation();

            const product = SHOP_PRODUCT_MAP[sku];
            if (!product) return;
            const gallery = Array.isArray(product.images) && product.images.length ? product.images : [product.image];
            if (gallery.length < 2) return;

            const current = cardImageIndex[sku] ?? 0;
            const next = (current + step + gallery.length) % gallery.length;
            cardImageIndex[sku] = next;

            const imgEl = document.getElementById(`card-img-${sku}`);
            if (imgEl) imgEl.src = gallery[next];

            const dotsEl = document.getElementById(`card-dots-${sku}`);
            if (dotsEl) {
                dotsEl.innerHTML = gallery.map((_, idx) =>
                    `<span class="h-1.5 rounded-full transition-all ${idx === next ? 'w-5 bg-white' : 'w-1.5 bg-white/55'}"></span>`
                ).join('');
            }
        }

        const SORT_OPTIONS = [
            { value: 'dateDesc', label: 'Mới nhất' },
            { value: 'priceDesc', label: 'Giá: Cao đến Thấp' },
            { value: 'priceAsc', label: 'Giá: Thấp đến Cao' },
            { value: 'nameAsc', label: 'Tên: A → Z' },
        ];
        const CAT_OPTIONS = [
            { value: 'all', label: 'Tất cả danh mục' },
            { value: 'boardgame', label: 'Bộ bài & Boardgame' },
            { value: 'collectible', label: 'Phụ kiện sưu tầm' },
            { value: 'books', label: 'Sách & Tranh in' },
            { value: 'apparel', label: 'Trang phục' },
        ];
        const PRICE_OPTIONS = [
            { value: 'all', label: 'Tất cả mức giá' },
            { value: 'under400', label: 'Dưới 400.000₫' },
            { value: '400to700', label: '400.000₫ – 700.000₫' },
            { value: 'over700', label: 'Trên 700.000₫' },
        ];
        const BADGE_OPTIONS = [
            { value: 'all', label: 'Tất cả bộ sưu tập' },
            { value: 'Bán chạy', label: 'Bán chạy' },
            { value: 'Giới hạn', label: 'Giới hạn' },
            { value: 'Collector', label: 'Collector' },
            { value: 'Mới', label: 'Mới ra mắt' },
            { value: 'Test 2K', label: 'Test 2K (2.000₫)' },
        ];

        const filterState = { sort: 'dateDesc', cat: 'all', price: 'all', badge: 'all' };

        function renderRefineOptionList(containerId, options, stateKey) {
            const el = document.getElementById(containerId);
            if (!el) return;
            el.innerHTML = options.map(opt => {
                const active = filterState[stateKey] === opt.value;
                return `
                    <button type="button" onclick="setFilter('${stateKey}', '${escapeHtml(opt.value)}')"
                            class="w-full cursor-pointer flex items-center gap-3 text-left group">
                        <span class="w-5 h-5 rounded-[3px] flex items-center justify-center shrink-0 transition-colors ${active ? 'bg-[#e51937] text-white' : 'border border-[#d1d5db] bg-white group-hover:border-[#111111]'}">
                            ${active ? '<span class="text-sm font-bold leading-none">+</span>' : ''}
                        </span>
                        <span class="${active ? 'text-[#e51937] font-medium' : 'text-[#222222] group-hover:text-[#111111]'}">${escapeHtml(opt.label)}</span>
                    </button>`;
            }).join('');
        }

        function renderAllRefineLists() {
            renderRefineOptionList('refine-sort-list', SORT_OPTIONS, 'sort');
            renderRefineOptionList('refine-cat-list', CAT_OPTIONS, 'cat');
            renderRefineOptionList('refine-price-list', PRICE_OPTIONS, 'price');
            renderRefineOptionList('refine-badge-list', BADGE_OPTIONS, 'badge');
        }

        function setFilter(key, value) {
            filterState[key] = value;
            renderAllRefineLists();
            applyFilters();
        }

        function openRefineDrawer() {
            renderAllRefineLists();
            document.getElementById('refine-backdrop').classList.remove('hidden');
            document.body.style.overflow = 'hidden';
        }

        function closeRefineDrawer() {
            document.getElementById('refine-backdrop').classList.add('hidden');
            document.body.style.overflow = '';
        }

        function applyFilters() {
            const query = (document.getElementById('shop-search').value || '').trim().toLowerCase();
            const grid = document.getElementById('product-grid');
            const cards = Array.from(grid.querySelectorAll('.product-card'));

            cards.sort((a, b) => {
                const pA = Number(a.dataset.price);
                const pB = Number(b.dataset.price);
                if (filterState.sort === 'priceAsc') return pA - pB;
                if (filterState.sort === 'priceDesc') return pB - pA;
                if (filterState.sort === 'nameAsc') return a.dataset.name.localeCompare(b.dataset.name, 'vi');
                return Number(a.dataset.order) - Number(b.dataset.order);
            });
            cards.forEach(c => grid.appendChild(c));

            let visible = 0;
            cards.forEach(card => {
                const cCat = card.dataset.category;
                const cBadge = card.dataset.badge;
                const cPrice = Number(card.dataset.price);
                const cName = card.dataset.name;

                let ok = true;
                if (filterState.cat !== 'all' && cCat !== filterState.cat) ok = false;
                if (filterState.badge !== 'all' && cBadge !== filterState.badge) ok = false;
                if (filterState.price === 'under400' && cPrice >= 400000) ok = false;
                if (filterState.price === '400to700' && (cPrice < 400000 || cPrice > 700000)) ok = false;
                if (filterState.price === 'over700' && cPrice <= 700000) ok = false;
                if (query && !cName.includes(query) && !card.dataset.sku.toLowerCase().includes(query)) ok = false;

                card.style.display = ok ? '' : 'none';
                if (ok) visible++;
            });

            const visibleEl = document.getElementById('visible-count');
            if (visibleEl) visibleEl.textContent = String(visible);
            document.getElementById('refine-result-count').textContent = String(visible);
            document.getElementById('empty-filter-state').classList.toggle('hidden', visible > 0);

            const activeChips = [];
            if (filterState.cat !== 'all') {
                const label = CAT_OPTIONS.find(o => o.value === filterState.cat)?.label || filterState.cat;
                activeChips.push({ key: 'cat', label });
            }
            if (filterState.price !== 'all') {
                const label = PRICE_OPTIONS.find(o => o.value === filterState.price)?.label || filterState.price;
                activeChips.push({ key: 'price', label });
            }
            if (filterState.badge !== 'all') {
                const label = BADGE_OPTIONS.find(o => o.value === filterState.badge)?.label || filterState.badge;
                activeChips.push({ key: 'badge', label });
            }

            const badgeEl = document.getElementById('refine-active-badge');
            badgeEl.textContent = String(activeChips.length);
            badgeEl.classList.toggle('hidden', activeChips.length === 0);

            const chipsEl = document.getElementById('active-filter-chips');
            chipsEl.innerHTML = activeChips.map(c => `
                <button type="button" onclick="setFilter('${c.key}', 'all')"
                        class="cursor-pointer inline-flex items-center gap-1 px-2 py-0.5 bg-[#f4f4f4] hover:bg-[#e51937] hover:text-white text-[#111111] text-[11px] font-medium transition-colors">
                    <span>${escapeHtml(c.label)}</span>
                    <span>×</span>
                </button>`).join('');
        }

        function resetFilters() {
            filterState.sort = 'dateDesc';
            filterState.cat = 'all';
            filterState.price = 'all';
            filterState.badge = 'all';
            document.getElementById('shop-search').value = '';
            renderAllRefineLists();
            applyFilters();
        }

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') {
                closeCart();
                closeRefineDrawer();
                closeAllInlineQuickAdd();
                closeSignInModal();
            }
        });

        renderAllRefineLists();
    </script>
</body>
</html>
