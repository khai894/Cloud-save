<!-- Riot Merch Dark Slanted Footer + Monochrome Keyart Backdrop + Customer Product Feedback Form -->
<section id="shop-feedback" class="relative mt-20 bg-[#0b0b0c] text-white overflow-hidden" style="clip-path: polygon(0 32px, 100% 0, 100% 100%, 0 100%);">
    <!-- Visible Monochrome Game Keyart Backdrop (Riot Merch Aesthetic) -->
    <div class="absolute inset-0 bg-cover bg-left-top pointer-events-none"
         style="background-image: url('/images/game/demons-keyart.jpg'); filter: grayscale(100%) contrast(1.22) brightness(0.75); opacity: 0.34;"></div>
    <!-- Subtle Halftone Dot Texture -->
    <div class="absolute inset-0 pointer-events-none opacity-40"
         style="background-image: radial-gradient(rgba(255,255,255,0.09) 1px, transparent 1px); background-size: 5px 5px;"></div>
    <!-- Balanced Readability Scrim (keeps artwork visible on left/center, crisp dark behind right form) -->
    <div class="absolute inset-0 pointer-events-none"
         style="background: linear-gradient(90deg, rgba(10,10,11,0.48) 0%, rgba(10,10,11,0.58) 45%, rgba(10,10,11,0.86) 100%);"></div>

    <div class="relative max-w-[1400px] mx-auto px-6 sm:px-10 lg:px-14 pt-24 pb-20">
        <div class="grid lg:grid-cols-12 gap-12 lg:gap-12 xl:gap-16 items-start">
            <!-- Brand Lockup -->
            <div class="lg:col-span-2">
                <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-3 group">
                    <span class="w-9 h-9 bg-[#1f1a16] flex items-center justify-center rounded-[3px] shrink-0 group-hover:bg-[#f15a24] transition-colors">
                        <img src="/images/game/crest-demacia.png" alt="" class="w-5 h-5 object-contain" aria-hidden="true">
                    </span>
                    <span class="text-[20px] font-black uppercase tracking-[0.06em] text-white group-hover:text-[#f15a24] transition-colors leading-tight" style="font-family: 'Titillium Web', 'Exo 2', sans-serif;">
                        Crown<br>of Ash
                    </span>
                </a>
            </div>

            <!-- Shop Links -->
            <div class="sm:col-span-6 lg:col-span-2 space-y-6">
                <div class="text-[15px] font-medium text-[#a1a1aa]">Cửa hàng</div>
                <ul class="space-y-4 text-[15px] font-bold uppercase tracking-[0.05em] text-white">
                    <li><a href="{{ route('shop.index') }}" class="hover:text-[#f15a24] transition-colors">Tất cả sản phẩm</a></li>
                    <li><a href="{{ route('shop.index') }}#COA-HOOD-01" class="hover:text-[#f15a24] transition-colors">Trang phục</a></li>
                    <li><a href="{{ route('shop.index') }}#COA-PINS-04" class="hover:text-[#f15a24] transition-colors">Phụ kiện sưu tầm</a></li>
                    <li><a href="{{ route('shop.index') }}#COA-BOOK-01" class="hover:text-[#f15a24] transition-colors">Sách &amp; Tranh in</a></li>
                    <li><a href="{{ route('shop.index') }}#COA-DECK-01" class="hover:text-[#f15a24] transition-colors">Bộ bài &amp; Boardgame</a></li>
                </ul>
            </div>

            <!-- Support Links -->
            <div class="sm:col-span-6 lg:col-span-3 space-y-6">
                <div class="text-[15px] font-medium text-[#a1a1aa]">Hỗ trợ</div>
                <ul class="space-y-4 text-[15px] font-bold uppercase tracking-[0.05em] text-white">
                    <li><a href="{{ route('home') }}" class="hover:text-[#f15a24] transition-colors">Trang chủ Wiki</a></li>
                    <li><a href="{{ route('home') }}#faq" class="hover:text-[#f15a24] transition-colors">Câu hỏi thường gặp</a></li>
                    <li><a href="#shop-feedback" onclick="document.getElementById('fb-subject')?.focus()" class="hover:text-[#f15a24] transition-colors">Phản hồi sản phẩm</a></li>
                </ul>
            </div>

            <!-- Contact / Product Feedback Form -->
            <div class="lg:col-span-5 space-y-5">
                <div class="text-[15px] font-medium text-[#a1a1aa]">Phản hồi về sản phẩm &amp; Hỗ trợ</div>

                <form id="shop-feedback-form" onsubmit="submitShopFeedback(event)" class="space-y-4">
                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label for="fb-name" class="block text-[12px] text-[#b4b4bb] mb-1.5">Họ tên</label>
                            <input id="fb-name" type="text"
                                   class="w-full h-10 px-3 bg-[#242426]/95 border border-white/5 focus:border-[#c89b3c] focus:outline-none text-xs text-white rounded-[2px]">
                        </div>
                        <div>
                            <label for="fb-email" class="block text-[12px] text-[#b4b4bb] mb-1.5">Email *</label>
                            <input id="fb-email" type="email" required
                                   class="w-full h-10 px-3 bg-[#242426]/95 border border-white/5 focus:border-[#c89b3c] focus:outline-none text-xs text-white rounded-[2px]">
                        </div>
                    </div>

                    <div class="grid sm:grid-cols-2 gap-4">
                        <div>
                            <label for="fb-order" class="block text-[12px] text-[#b4b4bb] mb-1.5">Mã đơn hàng</label>
                            <input id="fb-order" type="text"
                                   class="w-full h-10 px-3 bg-[#242426]/95 border border-white/5 focus:border-[#c89b3c] focus:outline-none text-xs text-white rounded-[2px]">
                        </div>
                        <div>
                            <label for="fb-product" class="block text-[12px] text-[#b4b4bb] mb-1.5">Sản phẩm</label>
                            <select id="fb-product"
                                    class="w-full h-10 px-3 bg-[#242426]/95 border border-white/5 focus:border-[#c89b3c] focus:outline-none text-xs text-white rounded-[2px]">
                                <option value="">Chọn sản phẩm (tùy chọn)</option>
                                @foreach (($products ?? []) as $prod)
                                    <option value="{{ $prod['name'] }}" @selected(isset($currentProductName) && $currentProductName === $prod['name'])>{{ $prod['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div>
                        <label for="fb-subject" class="block text-[12px] text-[#b4b4bb] mb-1.5">Tiêu đề *</label>
                        <input id="fb-subject" type="text" required
                               class="w-full h-10 px-3 bg-[#242426]/95 border border-white/5 focus:border-[#c89b3c] focus:outline-none text-xs text-white rounded-[2px]">
                    </div>

                    <div>
                        <label for="fb-message" class="block text-[12px] text-[#b4b4bb] mb-1.5">Nội dung phản hồi / góp ý *</label>
                        <textarea id="fb-message" rows="3" required
                                  class="w-full p-3 bg-[#242426]/95 border border-white/5 focus:border-[#c89b3c] focus:outline-none text-xs text-white rounded-[2px] resize-y"></textarea>
                    </div>

                    <div id="fb-status" class="hidden text-xs px-3.5 py-2.5 rounded-[3px]"></div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" id="fb-submit-btn"
                                style="clip-path: polygon(0 0, calc(100% - 8px) 0, 100% 8px, 100% 100%, 8px 100%, 0 calc(100% - 8px));"
                                class="cursor-pointer min-w-[160px] h-11 px-8 bg-white hover:bg-[#c89b3c] text-[#111111] text-xs font-bold uppercase tracking-[0.1em] transition-colors disabled:opacity-60">
                            Gửi phản hồi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<script>
    async function submitShopFeedback(e) {
        e.preventDefault();
        const btn = document.getElementById('fb-submit-btn');
        const statusEl = document.getElementById('fb-status');
        const csrf = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

        btn.disabled = true;
        btn.textContent = 'Đang gửi...';
        statusEl.classList.add('hidden');

        try {
            const res = await fetch('{{ route('shop.feedback') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: JSON.stringify({
                    name: document.getElementById('fb-name').value.trim(),
                    email: document.getElementById('fb-email').value.trim(),
                    order_code: document.getElementById('fb-order').value.trim(),
                    product: document.getElementById('fb-product').value.trim(),
                    subject: document.getElementById('fb-subject').value.trim(),
                    message: document.getElementById('fb-message').value.trim(),
                }),
            });
            const data = await res.json();
            if (!res.ok) throw new Error(data.message || 'Không thể gửi phản hồi lúc này.');

            statusEl.textContent = data.message || 'Đã gửi phản hồi thành công!';
            statusEl.className = 'text-xs px-3.5 py-2.5 rounded-[3px] bg-emerald-950/80 border border-emerald-700 text-emerald-200';
            document.getElementById('shop-feedback-form').reset();
        } catch (err) {
            statusEl.textContent = err.message || 'Có lỗi xảy ra, vui lòng thử lại.';
            statusEl.className = 'text-xs px-3.5 py-2.5 rounded-[3px] bg-rose-950/80 border border-rose-700 text-rose-200';
        } finally {
            btn.disabled = false;
            btn.textContent = 'Gửi phản hồi';
        }
    }
</script>
