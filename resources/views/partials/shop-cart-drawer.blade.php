<!-- Minimal Slide-Over Shopping Cart Drawer -->
<div id="cart-backdrop" class="hidden fixed inset-0 z-50 bg-black/55 backdrop-blur-[2px] flex justify-end" onclick="closeCart()">
    <div class="w-full max-w-[420px] bg-white h-full flex flex-col shadow-2xl" onclick="event.stopPropagation()">
        <div class="px-6 py-5 border-b border-[#e5e5e5] flex items-center justify-between">
            <h2 class="font-riot-brand text-lg font-bold uppercase tracking-tight text-[#111111]">
                Giỏ hàng (<span id="drawer-count">0</span>)
            </h2>
            <button type="button" onclick="closeCart()" aria-label="Đóng giỏ hàng" class="cursor-pointer w-8 h-8 flex items-center justify-center text-[#555555] hover:text-[#111111] text-lg">✕</button>
        </div>

        <div id="cart-items-list" class="flex-1 overflow-y-auto px-6 py-5 divide-y divide-[#efefef]"></div>

        <div class="px-6 py-5 border-t border-[#e5e5e5] bg-[#fafafa] space-y-4">
            <div class="flex items-center justify-between text-sm">
                <span class="text-[#555555]">Tạm tính</span>
                <span id="cart-subtotal" class="tabular-price text-lg font-bold text-[#111111]">0₫</span>
            </div>

            <button type="button" id="btn-go-checkout" onclick="goToCheckout()"
                    class="w-full cursor-pointer py-3.5 bg-[#e51937] hover:bg-[#c4142e] disabled:bg-[#cccccc] disabled:cursor-not-allowed text-white text-xs font-bold uppercase tracking-wider transition-colors">
                Tiến hành thanh toán →
            </button>
        </div>
    </div>
</div>

<!-- Riot-Style Chamfered Sign-In Required Modal (Guest clicks Heart) -->
<div id="signin-modal-backdrop" role="dialog" aria-modal="true" class="hidden fixed inset-0 z-50 bg-black/60 backdrop-blur-[1px] flex items-center justify-center p-4" onclick="closeSignInModal()">
    <div class="bg-white w-full max-w-[540px] px-8 sm:px-10 py-9 shadow-2xl space-y-6"
         style="clip-path: polygon(0 0, calc(100% - 26px) 0, 100% 26px, 100% 100%, 26px 100%, 0 calc(100% - 26px));"
         onclick="event.stopPropagation()">
        <div class="flex items-center justify-between gap-4">
            <h3 class="text-[24px] font-black uppercase tracking-[0.03em] text-[#111111]" style="font-family: 'Titillium Web', 'Exo 2', sans-serif;">
                Đăng nhập
            </h3>
            <button type="button" onclick="closeSignInModal()"
                    class="cursor-pointer inline-flex items-center gap-2 text-xs font-bold uppercase tracking-wider text-[#111111] hover:text-[#e51937] transition-colors">
                <span>Đóng</span>
                <span class="text-lg leading-none">×</span>
            </button>
        </div>

        <p class="text-[15px] text-[#222222] leading-relaxed">
            Bạn cần đăng nhập để sử dụng tính năng yêu thích sản phẩm.
        </p>

        <div class="pt-1">
            <a href="{{ route('login') }}"
               style="clip-path: polygon(0 0, calc(100% - 10px) 0, 100% 10px, 100% 100%, 10px 100%, 0 calc(100% - 10px));"
               class="inline-flex items-center justify-center min-w-[230px] h-12 px-10 bg-[#e51937] hover:bg-[#c4142e] text-white text-xs font-bold uppercase tracking-[0.1em] transition-colors">
                Đăng nhập
            </a>
        </div>
    </div>
</div>

<!-- Top-Right Riot-Style Add-to-Cart Product Notification Card -->
<div id="shop-toast"
     class="hidden fixed top-[68px] right-5 z-50 w-[340px] max-w-[calc(100vw-2rem)] bg-white border border-[#e5e5e5] shadow-[0_12px_32px_rgba(0,0,0,0.16)] p-4 flex items-start gap-3.5">
    <div id="shop-toast-thumb-wrap" class="w-16 h-16 bg-[#f5f5f5] shrink-0 overflow-hidden">
        <img id="shop-toast-img" src="" alt="" class="w-full h-full object-cover block">
    </div>
    <div class="font-product min-w-0 flex-1 pr-1">
        <div id="shop-toast-title" class="text-[15px] font-bold text-[#111111] leading-snug truncate">Sản phẩm</div>
        <div id="shop-toast-price" class="tabular-price text-[14.5px] font-normal text-[#1a1a1a] mt-0.5">0₫</div>
        <div id="shop-toast-msg" class="text-[13.5px] font-medium text-[#e51937] mt-1 leading-snug">Đã thêm vào giỏ hàng!</div>
    </div>
    <button type="button"
            onclick="hideToast()"
            aria-label="Đóng thông báo"
            class="cursor-pointer p-1 -mt-1 -mr-1 text-[#111111] hover:text-[#e51937] transition-colors shrink-0">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
        </svg>
    </button>
</div>

<script>
    const SHOP_PRODUCTS = @json($products);
    const SHOP_PRODUCT_MAP = Object.fromEntries(SHOP_PRODUCTS.map(p => [p.sku, p]));
    const CART_STORAGE_KEY = 'coa_merch_cart_v2';

    let shopCart = [];
    let shopToastTimer = null;

    try {
        shopCart = JSON.parse(localStorage.getItem(CART_STORAGE_KEY) || '[]');
        if (!Array.isArray(shopCart)) shopCart = [];
    } catch {
        shopCart = [];
    }

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function formatVnd(n) {
        return Number(n || 0).toLocaleString('vi-VN') + '₫';
    }

    function persistShopCart() {
        try { localStorage.setItem(CART_STORAGE_KEY, JSON.stringify(shopCart)); } catch {}
        renderCart();
    }

    function showToast(productOrMsg, statusText = 'Đã thêm vào giỏ hàng!') {
        const toast = document.getElementById('shop-toast');
        const thumbWrap = document.getElementById('shop-toast-thumb-wrap');
        const imgEl = document.getElementById('shop-toast-img');
        const titleEl = document.getElementById('shop-toast-title');
        const priceEl = document.getElementById('shop-toast-price');
        const msgEl = document.getElementById('shop-toast-msg');

        if (productOrMsg && typeof productOrMsg === 'object') {
            if (thumbWrap) thumbWrap.classList.remove('hidden');
            if (imgEl) {
                imgEl.src = productOrMsg.image || '';
                imgEl.alt = productOrMsg.name || '';
            }
            if (titleEl) titleEl.textContent = productOrMsg.name || '';
            if (priceEl) {
                priceEl.textContent = formatVnd(productOrMsg.price);
                priceEl.classList.remove('hidden');
            }
            if (msgEl) msgEl.textContent = statusText;
        } else {
            if (thumbWrap) thumbWrap.classList.add('hidden');
            if (titleEl) titleEl.textContent = String(productOrMsg || '');
            if (priceEl) priceEl.classList.add('hidden');
            if (msgEl) msgEl.textContent = statusText;
        }

        toast.classList.remove('hidden');
        if (shopToastTimer) clearTimeout(shopToastTimer);
        shopToastTimer = setTimeout(() => toast.classList.add('hidden'), 3500);
    }

    function hideToast() {
        document.getElementById('shop-toast')?.classList.add('hidden');
    }

    function addItemToCart(sku, variant, qty = 1, openDrawerAfter = false, silent = false) {
        const product = SHOP_PRODUCT_MAP[sku];
        if (!product) return;
        const chosen = variant || product.variants[0];
        const existing = shopCart.find(i => i.sku === sku && i.variant === chosen);
        if (existing) {
            existing.qty = Math.min(20, existing.qty + qty);
        } else {
            shopCart.push({ sku, variant: chosen, qty: Math.min(20, Math.max(1, qty)) });
        }
        persistShopCart();
        if (openDrawerAfter) {
            openCart();
        } else if (!silent) {
            showToast(product, 'Đã thêm vào giỏ hàng!');
        }
    }

    function updateCartQty(index, delta) {
        if (!shopCart[index]) return;
        shopCart[index].qty += delta;
        if (shopCart[index].qty <= 0) shopCart.splice(index, 1);
        persistShopCart();
    }

    function removeCartItem(index) {
        shopCart.splice(index, 1);
        persistShopCart();
    }

    function renderCart() {
        const totalQty = shopCart.reduce((sum, i) => sum + i.qty, 0);
        const badge = document.getElementById('cart-badge');
        if (badge) {
            badge.textContent = String(totalQty);
            badge.classList.toggle('hidden', totalQty <= 0);
        }
        const drawerCount = document.getElementById('drawer-count');
        if (drawerCount) drawerCount.textContent = String(totalQty);

        const listEl = document.getElementById('cart-items-list');
        const checkoutBtn = document.getElementById('btn-go-checkout');
        if (!listEl || !checkoutBtn) return;

        if (!shopCart.length) {
            listEl.innerHTML = `
                <div class="py-16 text-center space-y-2">
                    <div class="text-sm font-semibold text-[#111111]">Giỏ hàng đang trống</div>
                    <p class="text-xs text-[#666666]">Chọn sản phẩm bạn yêu thích để thêm vào giỏ.</p>
                </div>`;
            document.getElementById('cart-subtotal').textContent = '0₫';
            checkoutBtn.disabled = true;
            return;
        }

        let subtotal = 0;
        listEl.innerHTML = shopCart.map((item, idx) => {
            const p = SHOP_PRODUCT_MAP[item.sku];
            if (!p) return '';
            const lineTotal = p.price * item.qty;
            subtotal += lineTotal;
            return `
                <div class="py-4 flex gap-4">
                    <img src="${escapeHtml(p.image)}" alt="${escapeHtml(p.name)}" class="w-20 h-20 object-cover bg-[#f4f4f4] border border-[#e5e5e5] shrink-0">
                    <div class="flex-1 min-w-0 flex flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <div class="text-[13.5px] font-semibold text-[#111111] leading-snug">${escapeHtml(p.name)}</div>
                                <button type="button" onclick="removeCartItem(${idx})" class="cursor-pointer text-xs text-[#888888] hover:text-[#e51937] shrink-0">Xóa</button>
                            </div>
                            <div class="mt-0.5 text-xs text-[#666666]">${escapeHtml(item.variant)}</div>
                        </div>
                        <div class="mt-3 flex items-center justify-between">
                            <div class="inline-flex items-center border border-[#d4d4d4]">
                                <button type="button" onclick="updateCartQty(${idx}, -1)" class="cursor-pointer w-7 h-7 text-sm text-[#111111] hover:bg-[#f4f4f4]">−</button>
                                <span class="w-8 text-center text-xs font-semibold tabular-price">${item.qty}</span>
                                <button type="button" onclick="updateCartQty(${idx}, 1)" class="cursor-pointer w-7 h-7 text-sm text-[#111111] hover:bg-[#f4f4f4]">+</button>
                            </div>
                            <span class="tabular-price text-sm font-bold text-[#111111]">${formatVnd(lineTotal)}</span>
                        </div>
                    </div>
                </div>`;
        }).join('');

        document.getElementById('cart-subtotal').textContent = formatVnd(subtotal);
        checkoutBtn.disabled = false;
    }

    function openCart() {
        renderCart();
        document.getElementById('cart-backdrop')?.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeCart() {
        document.getElementById('cart-backdrop')?.classList.add('hidden');
        document.body.style.overflow = '';
    }

    function goToCheckout() {
        if (!shopCart.length) return;
        window.location.href = '{{ route('shop.checkout.page') }}';
    }

    function openSignInModal() {
        document.getElementById('signin-modal-backdrop')?.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
    }

    function closeSignInModal() {
        document.getElementById('signin-modal-backdrop')?.classList.add('hidden');
        document.body.style.overflow = '';
    }

    renderCart();
</script>
