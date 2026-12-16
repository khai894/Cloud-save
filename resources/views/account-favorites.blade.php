<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sản phẩm yêu thích | Crown of Ash</title>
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
            letter-spacing: -0.015em;
        }
        .tabular-price {
            font-variant-numeric: tabular-nums;
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    @include('partials.site-header', ['active' => 'account', 'showCartDrawer' => true])

    <!-- Clean Riot-style Favorites Canvas -->
    <main class="flex-1 max-w-[1400px] w-full mx-auto px-4 sm:px-6 lg:px-10 pt-12 pb-16 min-h-[380px]">
        <h1 class="font-riot-brand text-3xl sm:text-[36px] font-bold uppercase tracking-tight text-[#111111] mb-8">
            Sản phẩm yêu thích
        </h1>

        <div id="favorites-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-[3px] bg-white {{ count($favoriteProducts) ? '' : 'hidden' }}">
            @foreach ($favoriteProducts as $p)
                @php
                    $badgeClass = match($p['badge']) {
                        'Mới' => 'bg-[#8ad816] text-[#111111]',
                        'Collector' => 'bg-[#5b21b6] text-white',
                        'Giới hạn' => 'bg-[#f5c518] text-[#111111]',
                        'Test 2K' => 'bg-[#e51937] text-white',
                        default => 'bg-[#111111] text-white',
                    };
                @endphp
                <article data-fav-card="{{ $p['sku'] }}" class="group bg-[#f5f5f5] hover:bg-[#efefef] p-5 flex flex-col justify-between transition-colors">
                    <!-- Top Strip: Brand Left | Badges + Filled Red Heart Right -->
                    <div class="flex items-center justify-between gap-2 min-h-[28px] mb-3">
                        <span class="text-[11.5px] font-black uppercase tracking-[0.05em] text-[#2c343b]" style="font-family: 'Titillium Web', 'Exo 2', sans-serif;">
                            Crown of Ash
                        </span>
                        <div class="flex items-center gap-1.5">
                            @if (! empty($p['out_of_stock']))
                                <span class="font-product px-2.5 py-1 text-[12px] font-medium leading-none rounded-[2px] bg-[#737373] text-white">
                                    Hết hàng
                                </span>
                            @endif
                            @if ($p['badge'])
                                <span class="font-product px-2.5 py-1 text-[12px] font-medium leading-none rounded-[2px] {{ $badgeClass }}">
                                    {{ $p['badge'] }}
                                </span>
                            @endif
                            <button type="button"
                                    onclick="removeFavorite('{{ $p['sku'] }}')"
                                    aria-label="Bỏ yêu thích {{ $p['name'] }}"
                                    title="Bỏ yêu thích"
                                    class="cursor-pointer ml-0.5 p-1 text-[#e51937] hover:scale-110 transition-transform">
                                <svg class="w-[18px] h-[18px]" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Product Image -->
                    <a href="{{ route('shop.product', ['sku' => $p['sku']]) }}" class="block aspect-[4/3] overflow-hidden bg-[#161514]">
                        <img src="{{ $p['image'] }}" alt="{{ $p['name'] }}" loading="lazy" class="w-full h-full object-cover block group-hover:scale-[1.03] transition-transform duration-300">
                    </a>

                    <!-- Bottom: Title & Price -->
                    <a href="{{ route('shop.product', ['sku' => $p['sku']]) }}" class="font-product pt-4 space-y-1 block">
                        <h2 class="text-[15px] font-bold text-[#111111] leading-snug">{{ $p['name'] }}</h2>
                        <div class="tabular-price text-[14.5px] font-normal text-[#1a1a1a]">{{ number_format($p['price'], 0, ',', '.') }}₫</div>
                    </a>
                </article>
            @endforeach
        </div>

        <p id="favorites-empty" class="text-sm text-[#333333] {{ count($favoriteProducts) ? 'hidden' : '' }}">
            Chưa có sản phẩm yêu thích nào.
        </p>
    </main>

    @include('partials.shop-footer', ['products' => $products])
    @include('partials.shop-cart-drawer', ['products' => $products])

    <script>
        async function removeFavorite(sku) {
            const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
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
            document.querySelector(`[data-fav-card="${sku}"]`)?.remove();
            if (data.count === 0) {
                document.getElementById('favorites-grid').classList.add('hidden');
                document.getElementById('favorites-empty').classList.remove('hidden');
            }
        }
    </script>
</body>
</html>
