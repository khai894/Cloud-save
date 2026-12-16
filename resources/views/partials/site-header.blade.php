@php
    $active = $active ?? 'home';
    $showCartDrawer = $showCartDrawer ?? false;
    $containerClass = $containerClass ?? 'max-w-7xl mx-auto px-4 sm:px-6';
    $isDark = ($theme ?? 'light') === 'dark';
    $authUser = auth()->user();
    $isAdmin = $authUser && $authUser->isAdmin();

    $navIdle = $isDark ? 'text-[#cbd5e1] hover:text-[#e3c072]' : 'text-[#39424a] hover:text-[#f15a24]';
    $navActive = $isDark ? 'text-[#e3c072]' : 'text-[#f15a24]';
@endphp

<!-- Studio Navigation Bar (Titillium Web — Dark Hextech on Homepage, Crisp White on Shop/Account) -->
<div class="h-1 {{ $isDark ? 'bg-[#785a28]' : 'bg-[#2b2633]' }}"></div>
<header class="sticky top-0 z-40 backdrop-blur-sm border-b {{ $isDark ? 'bg-[#07101c]/95 border-[#1c3550]' : 'bg-white/95 border-[#e5e3de]' }}" style="font-family: 'Titillium Web', 'Exo 2', sans-serif;">
    <div class="{{ $containerClass }} h-16 flex items-center justify-between gap-6">
        <!-- Left: Brand + Primary Navigation -->
        <div class="flex items-center gap-7 lg:gap-10">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 group shrink-0">
                <span class="w-9 h-9 {{ $isDark ? 'bg-[#0c1a2c] border border-[#785a28] group-hover:border-[#f15a24]' : 'bg-[#1f1a16]' }} flex items-center justify-center rounded-[3px] shrink-0 group-hover:bg-[#f15a24] transition-colors">
                    <img src="/images/game/crest-demacia.png" alt="" class="w-5 h-5 object-contain" aria-hidden="true">
                </span>
                <span class="block font-black text-[17px] tracking-[0.05em] uppercase {{ $isDark ? 'text-[#f0e6d2]' : 'text-[#2c343b]' }} group-hover:text-[#f15a24] transition-colors leading-none">
                    Crown of Ash
                </span>
            </a>

            <nav aria-label="Điều hướng chính" class="hidden lg:flex items-center gap-6 text-[13.5px] font-bold tracking-[0.04em] uppercase">
                <a href="{{ route('home') }}"
                   class="transition-colors {{ $active === 'home' ? $navActive : $navIdle }}">
                    Trang chủ
                </a>
                <a href="{{ route('home') }}#lore"
                   class="{{ $navIdle }} transition-colors">
                    Cốt truyện
                </a>
                <a href="{{ route('home') }}#buildings"
                   class="{{ $navIdle }} transition-colors">
                    Công trình
                </a>
                <a href="{{ route('home') }}#card-hands"
                   class="{{ $navIdle }} transition-colors">
                    Tổ hợp bài
                </a>
                <a href="{{ route('home') }}#leaderboard"
                   class="{{ $navIdle }} transition-colors">
                    Xếp hạng
                </a>
                <a href="{{ route('home') }}#faq"
                   class="{{ $navIdle }} transition-colors">
                    FAQ
                </a>
            </nav>
        </div>

        <!-- Right: SHOP Link (Always goes to /shop) | Account Pill | Separate Cart Icon (Shop Only) -->
        <div class="flex items-center gap-5 sm:gap-6 text-[13.5px] font-bold tracking-[0.04em] uppercase">
            <!-- Always navigates to /shop -->
            <a href="{{ route('shop.index') }}"
               class="transition-colors {{ $active === 'shop' ? $navActive : $navIdle }}">
                Shop
            </a>

            @if ($authUser)
                <!-- Riot-style Dark Pill Account Trigger + Hover Dropdown -->
                <div class="relative hidden sm:block group" id="header-account-wrap" style="font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;">
                    <button type="button"
                            onclick="document.getElementById('header-account-menu').classList.toggle('hidden')"
                            class="cursor-pointer inline-flex items-center gap-2.5 px-3.5 py-2 rounded-[6px] {{ $isDark ? 'bg-[#11243c] hover:bg-[#193354] border border-[#2a4a6e] text-[#f0e6d2]' : 'bg-[#222224] hover:bg-[#141416] text-white' }} text-[13px] font-semibold normal-case tracking-normal transition-colors">
                        <span class="max-w-[120px] truncate">{{ $authUser->name }}</span>
                        <svg class="w-2.5 h-2.5 text-[#a1a1aa] transition-transform duration-150 group-hover:rotate-180" viewBox="0 0 12 8" fill="currentColor" aria-hidden="true">
                            <path d="M6 8L0 0h12L6 8z"/>
                        </svg>
                    </button>

                    <!-- Hover Bridge + Dark Riot Dropdown with Top Red Bar -->
                    <div id="header-account-menu" class="hidden group-hover:block absolute right-0 top-full pt-2 z-50 w-56">
                        <div class="bg-[#1e1e20] border-t-[3px] border-[#e51937] shadow-2xl text-left normal-case tracking-normal">
                            <div class="px-5 py-4 border-b border-white/10">
                                <div class="text-[15px] font-semibold text-white truncate">{{ $authUser->name }}</div>
                            </div>
                            <div class="py-2 text-[13.5px] font-normal text-[#d4d4d8]">
                                <a href="{{ route('account.orders') }}" class="block px-5 py-2.5 hover:bg-white/5 hover:text-white transition-colors">Đơn hàng của tôi</a>
                                <a href="{{ route('account.favorites') }}" class="block px-5 py-2.5 hover:bg-white/5 hover:text-white transition-colors">Sản phẩm yêu thích</a>
                                @if ($isAdmin)
                                    <div class="my-1.5 border-t border-white/10"></div>
                                    <a href="{{ route('admin.index') }}" class="flex items-center gap-2 px-5 py-2.5 text-emerald-400 hover:bg-white/5 hover:text-emerald-300 font-medium transition-colors">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-400"></span>
                                        <span>Cổng Quản trị</span>
                                    </a>
                                @endif
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full cursor-pointer text-left px-5 py-2.5 hover:bg-white/5 hover:text-white transition-colors">
                                        Đăng xuất
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}"
                   class="hidden sm:inline-block transition-colors {{ $active === 'login' ? $navActive : $navIdle }}">
                    Đăng nhập
                </a>
            @endif

            <!-- Separate Cart Icon Button with Red Circle Counter (Only shown inside Shop & Account Merch pages) -->
            @if ($showCartDrawer)
                <button type="button"
                        onclick="openCart()"
                        aria-label="Mở giỏ hàng"
                        title="Giỏ hàng"
                        class="relative cursor-pointer p-1.5 text-[#2c343b] hover:text-[#f15a24] transition-colors">
                    <svg class="w-[22px] h-[22px]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.3 2.3a1 1 0 00.7 1.7H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                    <span id="cart-badge"
                          style="font-family: 'Inter', sans-serif;"
                          class="hidden absolute -top-1 -right-1.5 min-w-[20px] h-[20px] px-1 rounded-full bg-[#e51937] text-white text-[11px] font-bold flex items-center justify-center leading-none shadow">0</span>
                </button>
            @endif

            <!-- Mobile menu toggle -->
            <button type="button"
                    onclick="document.getElementById('mobile-site-nav').classList.toggle('hidden')"
                    aria-label="Mở menu điều hướng"
                    class="lg:hidden cursor-pointer p-1.5 {{ $navIdle }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div id="mobile-site-nav" class="hidden lg:hidden border-t {{ $isDark ? 'border-[#1c3550] bg-[#07101c]' : 'border-[#e5e3de] bg-white' }} px-4 py-3 space-y-2 text-[13px] font-bold tracking-[0.04em] uppercase">
        <a href="{{ route('home') }}" class="block py-1.5 {{ $active === 'home' ? $navActive : $navIdle }}">Trang chủ</a>
        <a href="{{ route('home') }}#lore" class="block py-1.5 {{ $navIdle }}">Cốt truyện</a>
        <a href="{{ route('home') }}#buildings" class="block py-1.5 {{ $navIdle }}">Công trình</a>
        <a href="{{ route('home') }}#card-hands" class="block py-1.5 {{ $navIdle }}">Tổ hợp bài</a>
        <a href="{{ route('home') }}#leaderboard" class="block py-1.5 {{ $navIdle }}">Xếp hạng</a>
        <a href="{{ route('home') }}#faq" class="block py-1.5 {{ $navIdle }}">FAQ</a>
        <a href="{{ route('shop.index') }}" class="block py-1.5 {{ $active === 'shop' ? $navActive : $navIdle }}">Shop</a>
        @if ($authUser)
            <a href="{{ route('account.orders') }}" class="block py-1.5 {{ $navIdle }}">Đơn hàng của tôi</a>
            <a href="{{ route('account.favorites') }}" class="block py-1.5 {{ $navIdle }}">Sản phẩm yêu thích</a>
            @if ($isAdmin)
                <a href="{{ route('admin.index') }}" class="block py-1.5 {{ $navActive }}">Cổng Quản trị</a>
            @endif
        @else
            <a href="{{ route('login') }}" class="block py-1.5 {{ $navIdle }}">Đăng nhập</a>
        @endif
    </div>
</header>
<script>
    (function () {
        document.addEventListener('click', function (e) {
            const wrap = document.getElementById('header-account-wrap');
            const menu = document.getElementById('header-account-menu');
            if (wrap && menu && !wrap.contains(e.target)) {
                menu.classList.add('hidden');
            }
        });

        // Sync red cart counter badge across ALL pages (including Homepage / Wiki)
        try {
            const raw = JSON.parse(localStorage.getItem('coa_merch_cart_v2') || '[]');
            const totalQty = Array.isArray(raw) ? raw.reduce((s, i) => s + Number(i.qty || 0), 0) : 0;
            const badge = document.getElementById('cart-badge');
            if (badge) {
                badge.textContent = String(totalQty);
                badge.classList.toggle('hidden', totalQty <= 0);
            }
        } catch {}
    })();
</script>
