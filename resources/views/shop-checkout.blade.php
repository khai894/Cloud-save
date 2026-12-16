<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Thanh Toán | Crown of Ash Merch</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@700;800&family=Inter:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&family=Titillium+Web:wght@700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            font-size: 14px;
            line-height: 1.5;
            background-color: #ffffff;
            color: #111111;
            -webkit-font-smoothing: antialiased;
        }
        .font-brand {
            font-family: 'Space Grotesk', 'Inter', sans-serif;
        }
        .tabular-price {
            font-variant-numeric: tabular-nums;
        }
        .field-input {
            width: 100%;
            height: 46px;
            padding: 0 13px;
            font-size: 14px;
            color: #111111;
            background-color: #ffffff;
            border: 1px solid #d9d9d9;
            border-radius: 6px;
            transition: border-color 0.15s ease, box-shadow 0.15s ease;
        }
        .field-input:focus {
            outline: none;
            border-color: #1773b0;
            box-shadow: 0 0 0 1px #1773b0;
        }
        .field-input::placeholder {
            color: #707070;
        }
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col">
    <!-- Full-Width White Top Brand Header (Exact Riot Games Checkout Header Layout) -->
    <header class="w-full bg-white border-b border-[#e5e5e5] shrink-0">
        <div class="max-w-[1140px] mx-auto px-5 sm:px-8 h-[72px] grid grid-cols-3 items-center">
            <div>
                <a href="{{ route('shop.index') }}" class="text-xs font-medium text-[#1773b0] hover:underline">
                    ← Quay lại cửa hàng
                </a>
            </div>
            <div class="flex justify-center">
                <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2.5 group">
                    <span class="w-8 h-8 bg-[#111111] flex items-center justify-center rounded-[4px] group-hover:bg-[#f15a24] transition-colors">
                        <img src="/images/game/crest-demacia.png" alt="" class="w-5 h-5 object-contain" aria-hidden="true">
                    </span>
                    <span class="block font-black text-[17px] tracking-[0.05em] uppercase text-[#2c343b] group-hover:text-[#f15a24] transition-colors leading-none" style="font-family: 'Titillium Web', 'Exo 2', sans-serif;">
                        Crown of Ash
                    </span>
                </a>
            </div>
            <div></div>
        </div>
    </header>

    <!-- 2-Column Split Checkout Below Header (Pure White Left | Matte Charcoal #302e2f Right) -->
    <div class="flex-1 grid lg:grid-cols-12">

        <!-- LEFT COLUMN: Pure White Checkout Form / VietQR Payment View -->
        <main class="lg:col-span-7 bg-white flex justify-center lg:justify-end px-5 sm:px-8 lg:px-14 py-8 lg:py-10 order-2 lg:order-1">
            <div class="w-full max-w-[560px] space-y-7">

                <!-- STEP 1: CHECKOUT FORM -->
                <form id="checkout-form" onsubmit="submitCheckout(event)" class="space-y-7" autocomplete="on">
                    <!-- Contact Section -->
                    <section class="space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <h2 class="text-[17px] font-semibold text-[#111111]">Liên hệ</h2>
                            @guest
                                <a href="{{ route('login') }}" class="text-xs font-medium text-[#1773b0] hover:underline">Đăng nhập</a>
                            @endguest
                        </div>
                        <div>
                            <label for="f-email" class="sr-only">Email</label>
                            <input id="f-email" type="email" required value="{{ $prefill['email'] ?? '' }}" placeholder="Email" class="field-input">
                        </div>
                        <label class="inline-flex items-center gap-2.5 text-[13px] text-[#333333] cursor-pointer select-none">
                            <input id="f-news" type="checkbox" class="w-4 h-4 rounded border-[#cccccc] accent-[#1773b0]">
                            <span>Nhận thông báo khi có bộ sưu tập mới &amp; ưu đãi độc quyền</span>
                        </label>
                    </section>

                    <!-- Delivery Section -->
                    <section class="space-y-3.5">
                        <h2 class="text-[17px] font-semibold text-[#111111]">Giao hàng</h2>

                        <!-- Amber Address Warning Banner -->
                        <div class="flex items-start gap-3 px-4 py-3 rounded-[6px] bg-[#fff7ed] border border-[#f5d0a9] text-[13px] text-[#5c3d1e]">
                            <svg class="w-4 h-4 text-[#b45309] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v4m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                            </svg>
                            <span>Vui lòng kiểm tra kỹ địa chỉ nhận hàng để tránh giao nhầm hoặc chậm trễ.</span>
                        </div>

                        <!-- Country / Region (Multiple Countries) -->
                        <div class="relative">
                            <label for="f-country" class="block text-[11px] text-[#707070] absolute top-1.5 left-3.5 pointer-events-none">Quốc gia / Khu vực</label>
                            <select id="f-country" onchange="onCountryChange()" class="field-input pt-4 pb-1 h-[50px]">
                                <option value="VN" selected>Việt Nam</option>
                                <option value="JP">Nhật Bản (Japan)</option>
                                <option value="KR">Hàn Quốc (South Korea)</option>
                                <option value="SG">Singapore</option>
                                <option value="TH">Thái Lan (Thailand)</option>
                                <option value="MY">Malaysia</option>
                                <option value="TW">Đài Loan (Taiwan)</option>
                                <option value="ID">Indonesia</option>
                                <option value="PH">Philippines</option>
                                <option value="AU">Úc (Australia)</option>
                                <option value="NZ">New Zealand</option>
                                <option value="US">Hoa Kỳ (United States)</option>
                                <option value="CA">Canada</option>
                                <option value="GB">Vương Quốc Anh (United Kingdom)</option>
                                <option value="IE">Ireland</option>
                                <option value="DE">Đức (Germany)</option>
                                <option value="FR">Pháp (France)</option>
                                <option value="NL">Hà Lan (Netherlands)</option>
                            </select>
                        </div>

                        <!-- First name / Last name -->
                        <div class="grid sm:grid-cols-2 gap-3">
                            <div>
                                <label for="f-first-name" class="sr-only">Họ</label>
                                <input id="f-first-name" type="text" required value="{{ $prefill['first_name'] ?? '' }}" placeholder="Họ" class="field-input">
                            </div>
                            <div>
                                <label for="f-last-name" class="sr-only">Tên</label>
                                <input id="f-last-name" type="text" required value="{{ $prefill['last_name'] ?? '' }}" placeholder="Tên" class="field-input">
                            </div>
                        </div>

                        <!-- Street Address with Live Autocomplete Suggestions -->
                        <div class="relative">
                            <label for="f-address" class="sr-only">Địa chỉ</label>
                            <input id="f-address" type="text" required autocomplete="off"
                                   placeholder="Địa chỉ"
                                   oninput="onAddressInput(this.value)"
                                   onfocus="onAddressFocus()"
                                   class="field-input pr-9">
                            <svg id="addr-spinner" class="hidden animate-spin w-4 h-4 text-[#707070] absolute right-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                            </svg>
                            <svg id="addr-search-icon" class="w-4 h-4 text-[#888888] absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7"/><path d="M21 21l-4.35-4.35"/>
                            </svg>

                            <!-- Autocomplete Suggestions Dropdown -->
                            <div id="addr-suggestions" class="hidden absolute z-30 left-0 right-0 mt-1 bg-white border border-[#d4d4d4] rounded-[6px] shadow-xl max-h-64 overflow-y-auto divide-y divide-[#f0f0f0]"></div>
                        </div>

                        <!-- Apartment / Suite (Optional) -->
                        <div>
                            <label for="f-apartment" class="sr-only">Căn hộ, tòa nhà</label>
                            <input id="f-apartment" type="text" placeholder="Căn hộ, tòa nhà (không bắt buộc)" class="field-input">
                        </div>

                        <!-- City / District / Postal Code (Cascading VN Selects / Free-text Intl Inputs) -->
                        <div class="grid sm:grid-cols-3 gap-3">
                            <!-- Province / City -->
                            <div class="relative">
                                <div id="city-select-wrap" class="relative">
                                    <label for="f-city-select" class="block text-[11px] text-[#707070] absolute top-1.5 left-3.5 pointer-events-none">Tỉnh / Thành phố</label>
                                    <select id="f-city-select" required onchange="onProvinceSelectChange()" class="field-input pt-4 pb-1 h-[50px]">
                                        <option value="">Chọn Tỉnh / TP</option>
                                    </select>
                                </div>
                                <input id="f-city-text" type="text" placeholder="Tỉnh / Thành phố" oninput="onCityManualInput()" class="hidden field-input h-[50px]">
                            </div>

                            <!-- District (Auto-populated from selected Province) -->
                            <div class="relative">
                                <div id="district-select-wrap" class="relative">
                                    <label for="f-district-select" class="block text-[11px] text-[#707070] absolute top-1.5 left-3.5 pointer-events-none">Quận / Huyện</label>
                                    <select id="f-district-select" required disabled onchange="refreshShippingAndTotals()" class="field-input pt-4 pb-1 h-[50px] disabled:bg-[#f7f7f7] disabled:text-[#888888]">
                                        <option value="">Chọn Quận / Huyện</option>
                                    </select>
                                </div>
                                <input id="f-district-text" type="text" placeholder="Quận / Huyện" class="hidden field-input h-[50px]">
                            </div>

                            <!-- Postal Code -->
                            <div>
                                <label for="f-postal" class="sr-only">Mã bưu điện</label>
                                <input id="f-postal" type="text" placeholder="Mã bưu điện" class="field-input h-[50px]">
                            </div>
                        </div>

                        <!-- Phone (Exactly 10 digits starting with 0) -->
                        <div>
                            <label for="f-phone" class="sr-only">Số điện thoại</label>
                            <input id="f-phone" type="tel" required
                                   value="{{ $prefill['phone'] ?? '' }}"
                                   inputmode="numeric"
                                   maxlength="10"
                                   pattern="0[0-9]{9}"
                                   title="Số điện thoại phải gồm đúng 10 chữ số và bắt đầu bằng số 0"
                                   oninput="this.value = this.value.replace(/\D/g, '').slice(0, 10)"
                                   placeholder="Số điện thoại"
                                   class="field-input">
                        </div>
                    </section>

                    <!-- Shipping Method Section (Free in Hanoi, Distance-based elsewhere) -->
                    <section class="space-y-3">
                        <h2 class="text-[17px] font-semibold text-[#111111]">Phương thức vận chuyển</h2>
                        <div id="shipping-placeholder" class="px-4 py-3.5 rounded-[6px] bg-[#f5f5f5] border border-[#e6e6e6] text-[13px] text-[#707070]">
                            Nhập địa chỉ hoặc Tỉnh/Thành phố để tự động tính phí vận chuyển từ kho Hà Nội.
                        </div>
                        <div id="shipping-ready" class="hidden px-4 py-3.5 rounded-[6px] bg-[#f4f9fd] border border-[#1773b0] flex items-center justify-between gap-3">
                            <div>
                                <div id="shipping-ready-title" class="text-[13.5px] font-semibold text-[#111111]">-</div>
                                <div id="shipping-ready-sub" class="text-xs text-[#555555] mt-0.5">-</div>
                            </div>
                            <span id="shipping-ready-price" class="tabular-price text-[14px] font-bold text-[#111111] shrink-0">-</span>
                        </div>
                    </section>

                    <!-- Payment Section -->
                    <section class="space-y-3">
                        <div>
                            <h2 class="text-[17px] font-semibold text-[#111111]">Thanh toán</h2>
                            <p class="text-[12.5px] text-[#707070] mt-0.5">Mọi giao dịch đều được bảo mật và đối soát tự động qua SePay.</p>
                        </div>

                        <div class="rounded-[6px] border border-[#1773b0] overflow-hidden">
                            <div class="px-4 py-3.5 bg-[#f4f9fd] flex items-center justify-between gap-3 border-b border-[#d4e6f4]">
                                <div class="flex items-center gap-2.5">
                                    <span class="w-4 h-4 rounded-full border-[5px] border-[#1773b0] bg-white shrink-0"></span>
                                    <span class="text-[13.5px] font-semibold text-[#111111]">Chuyển khoản VietQR (SePay)</span>
                                </div>
                                <span class="text-[11px] font-bold uppercase tracking-wider px-2 py-0.5 rounded bg-[#111111] text-white">{{ $sepay['bank'] }}</span>
                            </div>
                            <div class="px-4 py-3.5 bg-[#fafafa] text-[12.5px] text-[#444444] space-y-1.5">
                                <p>Sau khi bấm <strong>Thanh toán ngay</strong>, hệ thống tạo mã QR chứa sẵn tổng tiền (gồm phí vận chuyển) và mã đơn hàng duy nhất.</p>
                                <p class="text-[#666666]">Quét bằng ứng dụng ngân hàng bất kỳ — đơn tự động xác nhận sau vài giây.</p>
                            </div>
                        </div>

                        <div id="checkout-error" class="hidden px-4 py-3 rounded-[6px] bg-rose-50 border border-rose-200 text-xs text-rose-700"></div>

                        <button type="submit" id="btn-submit-order"
                                class="w-full cursor-pointer h-12 rounded-[6px] bg-[#1773b0] hover:bg-[#125d8f] disabled:bg-[#b8c4cc] disabled:cursor-not-allowed text-white text-[15px] font-semibold transition-colors">
                            Thanh toán ngay · Tạo mã VietQR
                        </button>
                    </section>
                </form>

                <!-- STEP 2: SEPAY VIETQR PAYMENT & LIVE STATUS (Balanced, Zero Dead Space) -->
                <div id="payment-stage" class="hidden space-y-5">
                    <!-- Main QR + Transfer Card -->
                    <div id="pay-qr-panel" class="rounded-[8px] border border-[#e2e2e2] overflow-hidden bg-white">
                        <!-- Card Header -->
                        <div class="px-5 py-4 bg-[#fafafa] border-b border-[#e5e5e5] flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <div class="text-[11px] uppercase tracking-wider text-[#707070] font-medium">Mã đơn hàng</div>
                                <div id="pay-order-code" class="text-lg font-bold tracking-wide text-[#111111] tabular-price">-</div>
                            </div>
                            <span id="pay-status-badge" class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full text-xs font-semibold bg-amber-50 border border-amber-300 text-amber-800">
                                <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                                Đang chờ chuyển khoản...
                            </span>
                        </div>

                        <!-- Large Centered VietQR Showcase + Full-Width Bank Transfer Details -->
                        <div class="p-6 space-y-5">
                            <div class="bg-[#f7f7f7] border border-[#eaeaea] rounded-[8px] p-5 flex flex-col items-center text-center space-y-3">
                                <img id="pay-qr-img" src="" alt="Mã VietQR SePay" class="w-full max-w-[300px] sm:max-w-[320px] aspect-square object-contain mx-auto bg-white p-2.5 border border-[#e5e5e5] rounded-[6px] shadow-xs">
                                <p class="text-xs text-[#555555]">Quét mã VietQR bằng App Ngân hàng bất kỳ để tự động điền số tiền &amp; nội dung</p>
                            </div>

                            <div class="space-y-3.5 text-[13px]">
                                <div class="rounded-[6px] border border-[#e5e5e5] divide-y divide-[#efefef]">
                                    <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                                        <span class="text-[#707070]">Ngân hàng</span>
                                        <span id="pay-bank" class="font-semibold text-[#111111]">-</span>
                                    </div>
                                    <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                                        <span class="text-[#707070]">Số tài khoản</span>
                                        <div class="flex items-center gap-2.5">
                                            <span id="pay-acc" class="font-semibold text-[#111111] tabular-price">-</span>
                                            <button type="button" onclick="copyText('pay-acc', this)" class="cursor-pointer text-xs font-semibold text-[#1773b0] hover:underline">Copy</button>
                                        </div>
                                    </div>
                                    <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                                        <span class="text-[#707070]">Chủ tài khoản</span>
                                        <span id="pay-acc-name" class="font-semibold text-[#111111] text-right">-</span>
                                    </div>
                                    <div class="px-4 py-2.5 flex items-center justify-between gap-2">
                                        <span class="text-[#707070]">Tổng thanh toán</span>
                                        <div class="flex items-center gap-2.5">
                                            <span id="pay-amount" class="font-bold text-[15px] text-[#e51937] tabular-price">-</span>
                                            <button type="button" onclick="copyRawAmount(this)" class="cursor-pointer text-xs font-semibold text-[#1773b0] hover:underline">Copy</button>
                                        </div>
                                    </div>
                                    <div class="px-4 py-2.5 flex items-center justify-between gap-2 bg-[#fffbeb]">
                                        <span class="text-[#707070]">Nội dung CK</span>
                                        <div class="flex items-center gap-2.5">
                                            <span id="pay-content" class="font-bold text-[#b45309] tabular-price">-</span>
                                            <button type="button" onclick="copyText('pay-content', this)" class="cursor-pointer text-xs font-semibold text-[#1773b0] hover:underline">Copy</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-xs text-[#666666] leading-relaxed">
                                    Giữ nguyên chính xác <strong>Nội dung CK</strong> — hệ thống tự kiểm tra mỗi 3 giây.
                                </div>

                                <div class="grid grid-cols-2 gap-2.5 pt-0.5">
                                    <button type="button" onclick="checkOrderStatusNow()" class="cursor-pointer py-2.5 px-3 rounded-[6px] border border-[#d4d4d4] hover:border-[#111111] text-[#111111] font-semibold text-center text-xs">
                                        Kiểm tra ngay
                                    </button>
                                    @if ($sepay['allow_simulate'])
                                        <button type="button" id="btn-sim-sepay" onclick="simulateSepayPayment()" class="cursor-pointer py-2.5 px-3 rounded-[6px] bg-[#111111] hover:bg-[#333333] text-white font-semibold text-center text-xs">
                                            Giả lập SePay
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Paid Success Receipt -->
                    <div id="pay-success-box" class="hidden rounded-[8px] border border-emerald-200 bg-emerald-50/70 p-5 space-y-3">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2.5 text-emerald-800 font-bold text-base">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>Thanh toán thành công!</span>
                            </div>
                            <span id="pay-success-code" class="text-xs font-bold text-emerald-800 tabular-price">-</span>
                        </div>
                        <p class="text-xs text-emerald-900/80 leading-relaxed">
                            Hệ thống SePay đã xác nhận chuyển khoản của bạn và gửi biên lai chi tiết về email đăng ký.
                        </p>
                        <div class="grid sm:grid-cols-2 gap-2 text-xs text-emerald-900 pt-2 border-t border-emerald-200">
                            <div>Mã tham chiếu: <strong id="pay-ref" class="tabular-price">-</strong></div>
                            <div>Xác nhận lúc: <strong id="pay-time">-</strong></div>
                        </div>
                        <div class="pt-2">
                            <a href="{{ route('shop.index') }}" class="inline-block px-5 py-2.5 rounded-[6px] bg-[#111111] hover:bg-[#e51937] text-white text-xs font-bold uppercase tracking-wider transition-colors">
                                Quay lại cửa hàng
                            </a>
                        </div>
                    </div>

                    <!-- Customer Delivery & Receipt Summary Card -->
                    <div class="rounded-[8px] border border-[#e5e5e5] bg-[#fafafa] p-5 space-y-3">
                        <div class="text-xs font-bold uppercase tracking-wider text-[#555555]">Thông tin giao hàng &amp; nhận biên lai</div>
                        <div class="grid sm:grid-cols-2 gap-4 text-xs">
                            <div>
                                <div class="text-[#707070]">Người nhận</div>
                                <div id="pay-info-name" class="mt-0.5 font-semibold text-[#111111]">-</div>
                                <div id="pay-info-phone" class="text-[#555555] tabular-price">-</div>
                            </div>
                            <div>
                                <div class="text-[#707070]">Email nhận biên lai</div>
                                <div id="pay-info-email" class="mt-0.5 font-semibold text-[#111111] break-all">-</div>
                            </div>
                            <div class="sm:col-span-2 pt-2.5 border-t border-[#eaeaea]">
                                <div class="text-[#707070]">Địa chỉ nhận hàng</div>
                                <div id="pay-info-address" class="mt-0.5 font-medium text-[#111111]">-</div>
                                <div id="pay-info-shipping" class="mt-1 text-[#555555]">-</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <!-- RIGHT COLUMN: Matte Charcoal Order Summary (#302e2f) -->
        <aside class="lg:col-span-5 bg-[#302e2f] text-white px-5 sm:px-8 lg:px-11 py-8 lg:py-11 border-b lg:border-b-0 lg:border-l border-[#232122] order-1 lg:order-2">
            <div class="w-full max-w-[420px] mx-auto lg:mx-0 lg:sticky lg:top-10 space-y-6">

                <div class="flex items-center justify-between lg:hidden pb-3 border-b border-white/10">
                    <span class="text-sm font-semibold">Tóm tắt đơn hàng</span>
                    <span id="mobile-summary-total" class="tabular-price text-base font-bold">0₫</span>
                </div>

                <!-- Summary Items List -->
                <div id="summary-items" class="space-y-4"></div>

                <!-- Empty Cart Prompt -->
                <div id="empty-cart-box" class="hidden py-8 px-5 rounded-[6px] bg-white/5 border border-white/10 text-center space-y-3">
                    <div class="text-sm font-semibold text-white">Chưa có sản phẩm nào trong giỏ</div>
                    <p class="text-xs text-[#b8b5b6]">Quay lại cửa hàng để chọn sản phẩm hoặc thêm nhanh sản phẩm Test 2.000₫ để thử VietQR.</p>
                    <div class="flex flex-wrap items-center justify-center gap-2 pt-1">
                        <a href="{{ route('shop.index') }}" class="px-4 py-2 rounded-[6px] bg-white text-[#111111] text-xs font-semibold hover:bg-[#e5e5e5]">
                            ← Chọn sản phẩm
                        </a>
                        <button type="button" onclick="addTest2kItem()" class="cursor-pointer px-4 py-2 rounded-[6px] bg-[#e51937] hover:bg-[#c4142e] text-white text-xs font-semibold">
                            + Thêm Test 2K (2.000₫)
                        </button>
                    </div>
                </div>

                <!-- Discount Code Input -->
                <div id="discount-bar" class="space-y-2 pt-2 border-t border-white/10">
                    <div class="flex gap-2.5">
                        <input id="discount-input" type="text" placeholder="Mã giảm giá hoặc thẻ quà tặng"
                               class="flex-1 h-11 px-3.5 rounded-[6px] bg-white text-[#111111] text-[13.5px] placeholder-[#707070] focus:outline-none focus:ring-2 focus:ring-[#1773b0]">
                        <button type="button" onclick="applyDiscountCode()"
                                class="cursor-pointer px-4 h-11 rounded-[6px] bg-[#454344] hover:bg-[#575456] border border-white/15 text-white text-[13px] font-medium transition-colors">
                            Áp dụng
                        </button>
                    </div>
                    <div id="discount-msg" class="hidden text-xs text-[#d6d3d4]"></div>
                </div>

                <!-- Subtotal / Shipping / Total Breakdown -->
                <div class="space-y-2.5 pt-3 border-t border-white/10 text-[13.5px]">
                    <div class="flex items-center justify-between text-[#d4d2d3]">
                        <span>Tạm tính</span>
                        <span id="sum-subtotal" class="tabular-price font-medium text-white">0₫</span>
                    </div>
                    <div class="flex items-center justify-between text-[#d4d2d3]">
                        <span id="sum-shipping-caption">Vận chuyển</span>
                        <span id="sum-shipping" class="text-[#a8a5a6] text-xs tabular-price">Nhập địa chỉ giao hàng</span>
                    </div>

                    <div class="pt-3.5 mt-1 border-t border-white/15 flex items-baseline justify-between">
                        <div>
                            <div class="text-base font-semibold text-white">Tổng cộng</div>
                            <div class="text-[11.5px] text-[#a8a5a6]">Đã bao gồm thuế VAT</div>
                        </div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-xs text-[#a8a5a6] uppercase">VND</span>
                            <span id="sum-total" class="tabular-price text-[22px] font-bold text-white">0₫</span>
                        </div>
                    </div>
                </div>

                <!-- Live Payment Timeline (Shown in dark column once order is created) -->
                <div id="order-timeline" class="hidden pt-5 border-t border-white/10 space-y-3.5">
                    <div class="text-[11px] font-bold uppercase tracking-wider text-[#a8a5a6]">Tiến trình đơn hàng</div>
                    <div class="space-y-3 text-xs">
                        <div class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0 text-[11px] font-bold">✓</span>
                            <div>
                                <div class="font-semibold text-white">Đã khởi tạo đơn hàng</div>
                                <div id="tl-code" class="text-[#a8a5a6] tabular-price">-</div>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span id="tl-step2-dot" class="w-5 h-5 rounded-full bg-amber-500/20 text-amber-300 flex items-center justify-center shrink-0 text-[10px]">●</span>
                            <div>
                                <div id="tl-step2-title" class="font-semibold text-amber-300">Đang chờ chuyển khoản VietQR</div>
                                <div id="tl-step2-sub" class="text-[#a8a5a6]">Tự động đối soát qua SePay</div>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <span id="tl-step3-dot" class="w-5 h-5 rounded-full bg-white/10 text-[#a8a5a6] flex items-center justify-center shrink-0 text-[10px]">○</span>
                            <div>
                                <div id="tl-step3-title" class="font-medium text-[#a8a5a6]">Gửi biên lai xác nhận qua Email</div>
                                <div id="tl-step3-sub" class="text-[#8a8788] break-all">-</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </aside>
    </div>

    <script>
        const PRODUCTS = @json($products);
        const PROVINCE_DISTANCES = @json($provinces);
        const PRODUCT_MAP = Object.fromEntries(PRODUCTS.map(p => [p.sku, p]));
        const CART_KEY = 'coa_merch_cart_v2';
        const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Built-in fallback suggestions for instant response even if OSM Nominatim is unreachable
        const LOCAL_ADDRESS_PRESETS = [
            { display: 'Phố Huế, Quận Hai Bà Trưng, Hà Nội', street: 'Phố Huế', district: 'Quận Hai Bà Trưng', city: 'Hà Nội', postcode: '100000', lat: 21.0124, lon: 105.8516 },
            { display: 'Đường Cầu Giấy, Quận Cầu Giấy, Hà Nội', street: 'Đường Cầu Giấy', district: 'Quận Cầu Giấy', city: 'Hà Nội', postcode: '100000', lat: 21.0338, lon: 105.7995 },
            { display: 'Đường Nguyễn Trãi, Quận Thanh Xuân, Hà Nội', street: 'Đường Nguyễn Trãi', district: 'Quận Thanh Xuân', city: 'Hà Nội', postcode: '100000', lat: 20.9951, lon: 105.8091 },
            { display: 'Đường Láng, Quận Đống Đa, Hà Nội', street: 'Đường Láng', district: 'Quận Đống Đa', city: 'Hà Nội', postcode: '100000', lat: 21.0168, lon: 105.8124 },
            { display: 'Đường Lê Lợi, Quận 1, TP. Hồ Chí Minh', street: 'Đường Lê Lợi', district: 'Quận 1', city: 'TP. Hồ Chí Minh', postcode: '700000', lat: 10.7745, lon: 106.7010 },
            { display: 'Đường Nguyễn Huệ, Quận 1, TP. Hồ Chí Minh', street: 'Đường Nguyễn Huệ', district: 'Quận 1', city: 'TP. Hồ Chí Minh', postcode: '700000', lat: 10.7743, lon: 106.7038 },
            { display: 'Đường Võ Văn Ngân, TP. Thủ Đức, TP. Hồ Chí Minh', street: 'Đường Võ Văn Ngân', district: 'TP. Thủ Đức', city: 'TP. Hồ Chí Minh', postcode: '700000', lat: 10.8505, lon: 106.7628 },
            { display: 'Đường Bạch Đằng, Quận Hải Châu, Đà Nẵng', street: 'Đường Bạch Đằng', district: 'Quận Hải Châu', city: 'Đà Nẵng', postcode: '550000', lat: 16.0678, lon: 108.2248 },
            { display: 'Đường Lạch Tray, Quận Ngô Quyền, Hải Phòng', street: 'Đường Lạch Tray', district: 'Quận Ngô Quyền', city: 'Hải Phòng', postcode: '180000', lat: 20.8449, lon: 106.6881 },
            { display: 'Đường Trần Phú, TP. Nha Trang, Khánh Hòa', street: 'Đường Trần Phú', district: 'TP. Nha Trang', city: 'Khánh Hòa', postcode: '650000', lat: 12.2388, lon: 109.1967 },
            { display: 'Đường 30 Tháng 4, Quận Ninh Kiều, Cần Thơ', street: 'Đường 30 Tháng 4', district: 'Quận Ninh Kiều', city: 'Cần Thơ', postcode: '900000', lat: 10.0299, lon: 105.7706 },
        ];

        const RESUME_ORDER = @json($resumeOrder ?? null);
        let cart = [];
        let activeOrder = null;
        let pollTimer = null;
        let addrDebounce = null;
        let addrAbortController = null;
        let latestSuggestions = [];
        let selectedGeo = { lat: null, lon: null };
        let currentShipping = { ready: false, fee: 0, distanceKm: null, label: '' };
        let vnLocations = [];

        function getSelectedCityValue() {
            const country = document.getElementById('f-country')?.value || 'VN';
            if (country === 'VN') {
                return (document.getElementById('f-city-select')?.value || '').trim();
            }
            return (document.getElementById('f-city-text')?.value || '').trim();
        }

        function getSelectedDistrictValue() {
            const country = document.getElementById('f-country')?.value || 'VN';
            if (country === 'VN') {
                return (document.getElementById('f-district-select')?.value || '').trim();
            }
            return (document.getElementById('f-district-text')?.value || '').trim();
        }

        async function loadVnLocations() {
            try {
                const res = await fetch('/data/vn-locations.json');
                if (!res.ok) return;
                vnLocations = await res.json();
                populateProvinceSelect();
            } catch {}
        }

        function populateProvinceSelect() {
            const sel = document.getElementById('f-city-select');
            if (!sel) return;
            const prev = sel.value;
            sel.innerHTML = '<option value="">Chọn Tỉnh / TP</option>' + vnLocations.map(p =>
                `<option value="${escapeHtml(p.name)}">${escapeHtml(p.name)}</option>`
            ).join('');
            if (prev) sel.value = prev;
        }

        function populateDistrictSelect(provinceName, preselectDistrict = '') {
            const dSel = document.getElementById('f-district-select');
            if (!dSel) return;

            const prov = vnLocations.find(p => p.name === provinceName);
            if (!prov || !prov.districts?.length) {
                dSel.innerHTML = '<option value="">Chọn Quận / Huyện</option>';
                dSel.disabled = true;
                return;
            }

            dSel.innerHTML = '<option value="">Chọn Quận / Huyện</option>' + prov.districts.map(d =>
                `<option value="${escapeHtml(d)}">${escapeHtml(d)}</option>`
            ).join('');
            dSel.disabled = false;

            if (preselectDistrict) {
                const normTarget = normalizeVi(preselectDistrict);
                const strippedTarget = normTarget.replace(/^(quan|huyen|thi xa|thanh pho|tp)\s+/, '');
                const matched = prov.districts.find(d => {
                    const nd = normalizeVi(d);
                    const sd = nd.replace(/^(quan|huyen|thi xa|thanh pho|tp)\s+/, '');
                    return nd === normTarget || sd === strippedTarget || nd.includes(strippedTarget) || strippedTarget.includes(sd);
                });
                if (matched) dSel.value = matched;
            }
        }

        function matchAndSelectProvince(rawCity, rawDistrict = '') {
            const country = document.getElementById('f-country')?.value || 'VN';
            if (country !== 'VN') {
                if (rawCity) document.getElementById('f-city-text').value = rawCity;
                if (rawDistrict) document.getElementById('f-district-text').value = rawDistrict;
                return;
            }
            if (!rawCity || !vnLocations.length) return;
            const normCity = normalizeVi(rawCity).replace(/^(thanh pho|tinh|tp)\s+/, '');
            const prov = vnLocations.find(p => {
                const np = normalizeVi(p.name).replace(/^(thanh pho|tinh|tp)\s+/, '');
                return np === normCity || normCity.includes(np) || np.includes(normCity);
            });
            if (prov) {
                document.getElementById('f-city-select').value = prov.name;
                populateDistrictSelect(prov.name, rawDistrict);
            }
        }

        function syncLocationInputsForCountry() {
            const isVn = (document.getElementById('f-country')?.value || 'VN') === 'VN';
            const cityWrap = document.getElementById('city-select-wrap');
            const citySel = document.getElementById('f-city-select');
            const cityTxt = document.getElementById('f-city-text');
            const distWrap = document.getElementById('district-select-wrap');
            const distSel = document.getElementById('f-district-select');
            const distTxt = document.getElementById('f-district-text');

            cityWrap.classList.toggle('hidden', !isVn);
            distWrap.classList.toggle('hidden', !isVn);
            cityTxt.classList.toggle('hidden', isVn);
            distTxt.classList.toggle('hidden', isVn);

            citySel.required = isVn;
            distSel.required = isVn;
            cityTxt.required = !isVn;
            distTxt.required = !isVn;
        }

        function onProvinceSelectChange() {
            selectedGeo = { lat: null, lon: null };
            const provName = document.getElementById('f-city-select').value;
            populateDistrictSelect(provName);
            refreshShippingAndTotals();
        }

        try {
            cart = JSON.parse(localStorage.getItem(CART_KEY) || '[]');
            if (!Array.isArray(cart)) cart = [];
        } catch {
            cart = [];
        }

        function escapeHtml(str) {
            return String(str ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function normalizeVi(str) {
            return String(str || '')
                .normalize('NFD')
                .replace(/[\u0300-\u036f]/g, '')
                .replace(/đ/g, 'd')
                .replace(/Đ/g, 'D')
                .toLowerCase()
                .replace(/[.,\-_]+/g, ' ')
                .replace(/\s+/g, ' ')
                .trim();
        }

        function formatVnd(n) {
            return Number(n || 0).toLocaleString('vi-VN') + '₫';
        }

        function haversineFromHanoi(lat, lon) {
            const hLat = 21.0285, hLon = 105.8542, R = 6371;
            const dLat = (lat - hLat) * Math.PI / 180;
            const dLon = (lon - hLon) * Math.PI / 180;
            const a = Math.sin(dLat / 2) ** 2 + Math.cos(hLat * Math.PI / 180) * Math.cos(lat * Math.PI / 180) * Math.sin(dLon / 2) ** 2;
            return Math.round(R * 2 * Math.asin(Math.min(1, Math.sqrt(a))));
        }

        function computeShipping() {
            const country = document.getElementById('f-country')?.value || 'VN';
            const city = getSelectedCityValue();
            const address = (document.getElementById('f-address')?.value || '').trim();

            if (country !== 'VN') {
                const asia = ['JP', 'KR', 'SG', 'TH', 'MY', 'TW', 'ID', 'PH', 'CN', 'HK'];
                const isAsia = asia.includes(country);
                return {
                    ready: true,
                    fee: isAsia ? 250000 : 450000,
                    distanceKm: isAsia ? 2800 : 9500,
                    title: isAsia ? 'Giao hàng quốc tế — Châu Á' : 'Giao hàng quốc tế — Âu / Mỹ / Úc',
                    sub: isAsia ? 'Dự kiến 5–8 ngày làm việc từ kho Hà Nội' : 'Dự kiến 7–12 ngày làm việc từ kho Hà Nội',
                };
            }

            if (city.length < 2 && address.length < 4) {
                return { ready: false, fee: 0, distanceKm: null, title: '', sub: '' };
            }

            const haystack = normalizeVi(`${city} ${address}`);
            if (haystack.includes('ha noi') || haystack.includes('hanoi')) {
                return {
                    ready: true,
                    fee: 0,
                    distanceKm: 0,
                    title: 'Miễn phí vận chuyển nội thành Hà Nội',
                    sub: 'Kho xuất hàng tại Hà Nội · Dự kiến 1–2 ngày làm việc',
                };
            }

            let km = null;
            if (selectedGeo.lat !== null && selectedGeo.lon !== null) {
                km = haversineFromHanoi(selectedGeo.lat, selectedGeo.lon);
            } else {
                for (const [key, dist] of Object.entries(PROVINCE_DISTANCES)) {
                    if (haystack.includes(key)) {
                        km = dist;
                        break;
                    }
                }
            }

            if (km === null) {
                // Only compute default domestic if user typed city
                if (city.length < 2) {
                    return { ready: false, fee: 0, distanceKm: null, title: '', sub: '' };
                }
                km = 250;
            }

            if (km <= 25) {
                return {
                    ready: true,
                    fee: 0,
                    distanceKm: km,
                    title: 'Miễn phí vận chuyển nội thành Hà Nội',
                    sub: `Cách trung tâm Hà Nội ~${km} km · Dự kiến 1–2 ngày làm việc`,
                };
            }
            if (km <= 150) {
                return {
                    ready: true,
                    fee: 20000,
                    distanceKm: km,
                    title: 'Giao hàng liên tỉnh (Miền Bắc)',
                    sub: `Khoảng cách ~${km} km từ Hà Nội · Dự kiến 2–3 ngày làm việc`,
                };
            }
            if (km <= 450) {
                return {
                    ready: true,
                    fee: 30000,
                    distanceKm: km,
                    title: 'Giao hàng liên tỉnh',
                    sub: `Khoảng cách ~${km} km từ Hà Nội · Dự kiến 2–4 ngày làm việc`,
                };
            }
            if (km <= 900) {
                return {
                    ready: true,
                    fee: 35000,
                    distanceKm: km,
                    title: 'Giao hàng liên miền (Miền Trung)',
                    sub: `Khoảng cách ~${km} km từ Hà Nội · Dự kiến 3–5 ngày làm việc`,
                };
            }
            return {
                ready: true,
                fee: 45000,
                distanceKm: km,
                title: 'Giao hàng toàn quốc (Miền Nam / Tây Nguyên)',
                sub: `Khoảng cách ~${km} km từ Hà Nội · Dự kiến 3–5 ngày làm việc`,
            };
        }

        function refreshShippingAndTotals() {
            if (!activeOrder) {
                currentShipping = computeShipping();
            }

            const ph = document.getElementById('shipping-placeholder');
            const readyBox = document.getElementById('shipping-ready');
            if (currentShipping.ready) {
                ph.classList.add('hidden');
                readyBox.classList.remove('hidden');
                document.getElementById('shipping-ready-title').textContent = currentShipping.title;
                document.getElementById('shipping-ready-sub').textContent = currentShipping.sub;
                const priceEl = document.getElementById('shipping-ready-price');
                priceEl.textContent = currentShipping.fee === 0 ? 'Miễn phí' : formatVnd(currentShipping.fee);
                priceEl.className = currentShipping.fee === 0
                    ? 'tabular-price text-[14px] font-bold text-emerald-700 shrink-0'
                    : 'tabular-price text-[14px] font-bold text-[#111111] shrink-0';
            } else {
                ph.classList.remove('hidden');
                readyBox.classList.add('hidden');
            }

            renderSummary();
        }

        function onCountryChange() {
            selectedGeo = { lat: null, lon: null };
            syncLocationInputsForCountry();
            hideSuggestions();
            refreshShippingAndTotals();
        }

        function onCityManualInput() {
            selectedGeo = { lat: null, lon: null };
            refreshShippingAndTotals();
        }

        // Address Autocomplete (OpenStreetMap Nominatim + Instant Local Fallback)
        function onAddressFocus() {
            const val = document.getElementById('f-address').value.trim();
            if (val.length >= 2 && latestSuggestions.length) {
                document.getElementById('addr-suggestions').classList.remove('hidden');
            }
        }

        function onAddressInput(rawVal) {
            selectedGeo = { lat: null, lon: null };
            refreshShippingAndTotals();

            const query = rawVal.trim();
            if (addrDebounce) clearTimeout(addrDebounce);

            if (query.length < 2) {
                hideSuggestions();
                return;
            }

            // Show immediate local preset matches if Vietnam is selected
            const country = document.getElementById('f-country').value || 'VN';
            const normQ = normalizeVi(query);
            if (country === 'VN') {
                const localHits = LOCAL_ADDRESS_PRESETS.filter(p => normalizeVi(p.display).includes(normQ)).slice(0, 4);
                if (localHits.length) {
                    renderSuggestions(localHits, 'Gợi ý nhanh');
                }
            }

            if (query.length < 3) return;

            addrDebounce = setTimeout(() => fetchAddressSuggestions(query, country), 350);
        }

        async function fetchAddressSuggestions(query, countryCode) {
            const spinner = document.getElementById('addr-spinner');
            const icon = document.getElementById('addr-search-icon');
            spinner.classList.remove('hidden');
            icon.classList.add('hidden');

            if (addrAbortController) addrAbortController.abort();
            addrAbortController = new AbortController();

            try {
                const url = `https://nominatim.openstreetmap.org/search?format=json&addressdetails=1&accept-language=vi&limit=5&countrycodes=${encodeURIComponent(countryCode.toLowerCase())}&q=${encodeURIComponent(query)}`;
                const res = await fetch(url, {
                    signal: addrAbortController.signal,
                    headers: { 'Accept': 'application/json' },
                });
                if (!res.ok) throw new Error('nominatim_failed');
                const rows = await res.json();

                if (Array.isArray(rows) && rows.length > 0) {
                    const mapped = rows.map(r => {
                        const a = r.address || {};
                        const street = [a.house_number, a.road || a.pedestrian || a.neighbourhood || a.suburb].filter(Boolean).join(' ')
                            || (r.display_name || '').split(',')[0].trim();
                        const district = a.city_district || a.county || a.district || a.town || a.suburb || '';
                        const city = a.city || a.state || a.province || '';
                        return {
                            display: r.display_name,
                            street,
                            district,
                            city,
                            postcode: a.postcode || '',
                            lat: r.lat ? parseFloat(r.lat) : null,
                            lon: r.lon ? parseFloat(r.lon) : null,
                        };
                    });
                    renderSuggestions(mapped, 'OpenStreetMap');
                }
            } catch {
                // Silently keep local suggestions if offline/aborted
            } finally {
                spinner.classList.add('hidden');
                icon.classList.remove('hidden');
            }
        }

        function renderSuggestions(items, sourceLabel) {
            latestSuggestions = items;
            const box = document.getElementById('addr-suggestions');
            if (!items.length) {
                box.classList.add('hidden');
                return;
            }

            box.innerHTML = items.map((item, idx) => `
                <button type="button" onclick="pickAddressSuggestion(${idx})"
                        class="w-full cursor-pointer px-3.5 py-2.5 text-left hover:bg-[#f4f9fd] transition-colors flex items-start gap-2.5">
                    <svg class="w-4 h-4 text-[#1773b0] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21s-6-5.686-6-10a6 6 0 1112 0c0 4.314-6 10-6 10z"/>
                        <circle cx="12" cy="11" r="2"/>
                    </svg>
                    <div class="min-w-0">
                        <div class="text-[13px] font-medium text-[#111111] truncate">${escapeHtml(item.street || item.display)}</div>
                        <div class="text-[11.5px] text-[#666666] truncate">${escapeHtml(item.display)}</div>
                    </div>
                </button>`).join('') + `
                <div class="px-3.5 py-1.5 bg-[#fafafa] text-[10.5px] text-[#888888] flex justify-between">
                    <span>Chọn địa chỉ để tự điền Quận/Tỉnh &amp; tính phí ship</span>
                    <span>${escapeHtml(sourceLabel)}</span>
                </div>`;

            box.classList.remove('hidden');
        }

        function pickAddressSuggestion(index) {
            const item = latestSuggestions[index];
            if (!item) return;

            document.getElementById('f-address').value = item.street || item.display;
            matchAndSelectProvince(item.city, item.district);
            if (item.postcode) document.getElementById('f-postal').value = item.postcode;

            selectedGeo = {
                lat: typeof item.lat === 'number' && !Number.isNaN(item.lat) ? item.lat : null,
                lon: typeof item.lon === 'number' && !Number.isNaN(item.lon) ? item.lon : null,
            };

            hideSuggestions();
            refreshShippingAndTotals();
        }

        function hideSuggestions() {
            document.getElementById('addr-suggestions')?.classList.add('hidden');
        }

        document.addEventListener('click', (e) => {
            const addrInput = document.getElementById('f-address');
            const box = document.getElementById('addr-suggestions');
            if (box && !box.contains(e.target) && e.target !== addrInput) {
                hideSuggestions();
            }
        });

        function persistCart() {
            try { localStorage.setItem(CART_KEY, JSON.stringify(cart)); } catch {}
            renderSummary();
        }

        function addTest2kItem() {
            const p = PRODUCT_MAP['COA-ART-02'];
            if (!p) return;
            cart = [{ sku: p.sku, variant: p.variants[0], qty: 1 }];
            persistCart();
        }

        function adjustSummaryQty(index, delta) {
            if (activeOrder || !cart[index]) return;
            cart[index].qty += delta;
            if (cart[index].qty <= 0) cart.splice(index, 1);
            persistCart();
        }

        function applyDiscountCode() {
            const code = (document.getElementById('discount-input').value || '').trim();
            const msg = document.getElementById('discount-msg');
            msg.classList.remove('hidden');
            if (!code) {
                msg.textContent = 'Vui lòng nhập mã giảm giá.';
                return;
            }
            msg.textContent = `Mã "${code}" chưa áp dụng cho đợt mở bán hiện tại.`;
        }

        function renderSummary() {
            const itemsEl = document.getElementById('summary-items');
            const emptyBox = document.getElementById('empty-cart-box');
            const submitBtn = document.getElementById('btn-submit-order');

            const validCart = cart.filter(i => PRODUCT_MAP[i.sku]);
            if (validCart.length !== cart.length) {
                cart = validCart;
                try { localStorage.setItem(CART_KEY, JSON.stringify(cart)); } catch {}
            }

            if (!cart.length && !activeOrder) {
                itemsEl.innerHTML = '';
                emptyBox.classList.remove('hidden');
                document.getElementById('sum-subtotal').textContent = '0₫';
                document.getElementById('sum-total').textContent = '0₫';
                document.getElementById('mobile-summary-total').textContent = '0₫';
                if (submitBtn) submitBtn.disabled = true;
                return;
            }

            emptyBox.classList.add('hidden');
            if (submitBtn) submitBtn.disabled = false;

            const displayItems = activeOrder ? activeOrder.itemsSnapshot : cart;
            let subtotal = 0;

            itemsEl.innerHTML = displayItems.map((item, idx) => {
                const p = PRODUCT_MAP[item.sku];
                const itemName = item.name || (p ? p.name : item.sku);
                const itemImage = p ? p.image : '/images/game/crown-of-ash-cover.jpg';
                const unitPrice = Number(item.unit_price ?? (p ? p.price : 0));
                const lineTotal = Number(item.subtotal ?? (unitPrice * item.qty));
                subtotal += lineTotal;

                const qtyControls = activeOrder ? '' : `
                    <div class="mt-1.5 inline-flex items-center gap-1.5 text-[11px] text-[#b8b5b6]">
                        <button type="button" onclick="adjustSummaryQty(${idx}, -1)" class="cursor-pointer w-5 h-5 rounded bg-white/10 hover:bg-white/20 text-white">−</button>
                        <button type="button" onclick="adjustSummaryQty(${idx}, 1)" class="cursor-pointer w-5 h-5 rounded bg-white/10 hover:bg-white/20 text-white">+</button>
                    </div>`;

                return `
                    <div class="flex items-center gap-4">
                        <div class="relative w-16 h-16 rounded-[8px] bg-[#222021] border border-white/15 shrink-0">
                            <img src="${escapeHtml(itemImage)}" alt="${escapeHtml(itemName)}" class="w-full h-full object-cover rounded-[7px] block">
                            <span class="absolute -top-2 -right-2 min-w-[21px] h-[21px] px-1 rounded-full bg-[#6e6c6d] text-white text-[11px] font-semibold flex items-center justify-center tabular-price shadow">
                                ${item.qty}
                            </span>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-[13.5px] font-medium text-white leading-snug">${escapeHtml(itemName)}</div>
                            <div class="text-xs text-[#b8b5b6] mt-0.5">${escapeHtml(item.variant)}</div>
                            ${qtyControls}
                        </div>
                        <div class="tabular-price text-[13.5px] font-medium text-white shrink-0">
                            ${formatVnd(lineTotal)}
                        </div>
                    </div>`;
            }).join('');

            const shippingFee = activeOrder ? (activeOrder.shipping_fee || 0) : (currentShipping.ready ? currentShipping.fee : 0);
            const grandTotal = activeOrder ? activeOrder.total_vnd : (subtotal + shippingFee);

            document.getElementById('sum-subtotal').textContent = formatVnd(subtotal);
            const shipEl = document.getElementById('sum-shipping');
            const shipCap = document.getElementById('sum-shipping-caption');

            if (activeOrder) {
                shipCap.textContent = activeOrder.shipping_distance_km > 0
                    ? `Vận chuyển (~${activeOrder.shipping_distance_km} km)`
                    : 'Vận chuyển (Hà Nội)';
                shipEl.textContent = shippingFee === 0 ? 'Miễn phí' : formatVnd(shippingFee);
                shipEl.className = shippingFee === 0 ? 'text-emerald-400 font-medium text-xs' : 'text-white font-medium text-xs tabular-price';
            } else if (currentShipping.ready) {
                shipCap.textContent = currentShipping.distanceKm > 0
                    ? `Vận chuyển (~${currentShipping.distanceKm} km)`
                    : 'Vận chuyển (Hà Nội)';
                shipEl.textContent = shippingFee === 0 ? 'Miễn phí' : formatVnd(shippingFee);
                shipEl.className = shippingFee === 0 ? 'text-emerald-400 font-medium text-xs' : 'text-white font-medium text-xs tabular-price';
            } else {
                shipCap.textContent = 'Vận chuyển';
                shipEl.textContent = 'Nhập địa chỉ giao hàng';
                shipEl.className = 'text-[#a8a5a6] text-xs';
            }

            document.getElementById('sum-total').textContent = formatVnd(grandTotal);
            document.getElementById('mobile-summary-total').textContent = formatVnd(grandTotal);
        }

        async function submitCheckout(e) {
            e.preventDefault();
            if (!cart.length) return;

            const errEl = document.getElementById('checkout-error');
            errEl.classList.add('hidden');

            const countryEl = document.getElementById('f-country');
            const countryCode = countryEl.value;
            const countryLabel = countryEl.options[countryEl.selectedIndex]?.text || 'Việt Nam';
            const firstName = document.getElementById('f-first-name').value.trim();
            const lastName = document.getElementById('f-last-name').value.trim();
            const customerName = `${firstName} ${lastName}`.trim();
            const email = document.getElementById('f-email').value.trim();
            const phone = document.getElementById('f-phone').value.trim();
            if (!/^0\d{9}$/.test(phone)) {
                errEl.textContent = 'Số điện thoại phải gồm đúng 10 chữ số và bắt đầu bằng số 0.';
                errEl.classList.remove('hidden');
                document.getElementById('f-phone').focus();
                return;
            }
            const city = getSelectedCityValue();
            const district = getSelectedDistrictValue();
            const addrParts = [
                document.getElementById('f-address').value.trim(),
                document.getElementById('f-apartment').value.trim(),
                district,
                city,
                document.getElementById('f-postal').value.trim(),
                countryCode !== 'VN' ? countryLabel : '',
            ].filter(Boolean);
            const fullAddress = addrParts.join(', ');

            const btn = document.getElementById('btn-submit-order');
            btn.disabled = true;
            btn.textContent = 'Đang khởi tạo đơn hàng & mã VietQR...';

            try {
                const payload = {
                    customer_name: customerName,
                    email,
                    phone,
                    address: fullAddress,
                    shipping_country: countryCode,
                    shipping_city: city,
                    items: cart,
                };
                if (selectedGeo.lat !== null && selectedGeo.lon !== null) {
                    payload.shipping_lat = selectedGeo.lat;
                    payload.shipping_lon = selectedGeo.lon;
                }

                const res = await fetch('{{ route('shop.checkout') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                    },
                    body: JSON.stringify(payload),
                });
                const data = await res.json();
                if (!res.ok) {
                    throw new Error(data.error?.message || data.message || 'Không thể tạo đơn hàng. Vui lòng kiểm tra lại thông tin.');
                }

                enterPaymentStage({
                    ...data,
                    resumed: false,
                    amount_due: data.total_vnd,
                    customerName,
                    email,
                    phone,
                    fullAddress,
                    receiver: `${customerName} · ${phone} · ${fullAddress}`,
                    itemsSnapshot: cart.map(i => ({ ...i })),
                });
                window.scrollTo({ top: 0, behavior: 'smooth' });
            } catch (err) {
                errEl.textContent = err.message || 'Có lỗi xảy ra khi gửi đơn.';
                errEl.classList.remove('hidden');
                btn.disabled = false;
                btn.textContent = 'Thanh toán ngay · Tạo mã VietQR';
            }
        }

        function enterPaymentStage(orderData) {
            activeOrder = orderData;

            document.getElementById('checkout-form').classList.add('hidden');
            document.getElementById('payment-stage').classList.remove('hidden');
            document.getElementById('discount-bar').classList.add('hidden');
            document.getElementById('order-timeline').classList.remove('hidden');

            const amountToPay = Number(orderData.amount_due ?? orderData.total_vnd ?? 0);
            document.getElementById('pay-order-code').textContent = orderData.order_code;
            document.getElementById('pay-qr-img').src = orderData.payment.qr_url;
            document.getElementById('pay-bank').textContent = orderData.payment.bank;
            document.getElementById('pay-acc').textContent = orderData.payment.account_number;
            document.getElementById('pay-acc-name').textContent = orderData.payment.account_name;
            document.getElementById('pay-amount').textContent = formatVnd(amountToPay);
            document.getElementById('pay-content').textContent = orderData.payment.transfer_content;

            document.getElementById('pay-info-name').textContent = orderData.customerName || orderData.customer_name || '-';
            document.getElementById('pay-info-phone').textContent = orderData.phone || '-';
            document.getElementById('pay-info-email').textContent = orderData.email || '-';
            document.getElementById('pay-info-address').textContent = orderData.fullAddress || orderData.address || '-';
            document.getElementById('pay-info-shipping').textContent = orderData.shipping_label || '';

            document.getElementById('tl-code').textContent = `Mã đơn #${orderData.order_code}`;
            document.getElementById('tl-step3-sub').textContent = orderData.email || '-';

            if (orderData.status === 'underpaid' && Number(orderData.paid_amount || 0) > 0) {
                const badge = document.getElementById('pay-status-badge');
                badge.className = 'inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 border border-rose-300 text-rose-800';
                badge.textContent = `Cần chuyển thêm ${formatVnd(amountToPay)} (đã nhận ${formatVnd(orderData.paid_amount)})`;
            }

            renderSummary();
            startPolling(orderData.order_code);
        }

        function startPolling(orderCode) {
            if (pollTimer) clearInterval(pollTimer);
            pollTimer = setInterval(() => checkOrderStatus(orderCode), 3000);
        }

        async function checkOrderStatusNow() {
            if (!activeOrder) return;
            await checkOrderStatus(activeOrder.order_code);
        }

        async function checkOrderStatus(orderCode) {
            try {
                const res = await fetch(`/shop/orders/${encodeURIComponent(orderCode)}/status`, {
                    headers: { 'Accept': 'application/json' },
                });
                if (!res.ok) return;
                const data = await res.json();

                if (data.status === 'paid') {
                    if (pollTimer) clearInterval(pollTimer);
                    const badge = document.getElementById('pay-status-badge');
                    badge.className = 'inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 border border-emerald-300 text-emerald-800';
                    badge.innerHTML = '<span class="w-2 h-2 rounded-full bg-emerald-600"></span>Đã thanh toán thành công';

                    document.getElementById('pay-qr-panel').classList.add('hidden');
                    document.getElementById('pay-success-box').classList.remove('hidden');
                    document.getElementById('pay-success-code').textContent = `#${activeOrder?.order_code || ''}`;
                    document.getElementById('pay-ref').textContent = data.sepay_reference_code || 'SEPAY-OK';
                    document.getElementById('pay-time').textContent = data.paid_at || 'Vừa xong';

                    // Update dark-column live timeline to completed
                    const s2Dot = document.getElementById('tl-step2-dot');
                    const s2Title = document.getElementById('tl-step2-title');
                    const s2Sub = document.getElementById('tl-step2-sub');
                    if (s2Dot) { s2Dot.className = 'w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0 text-[11px] font-bold'; s2Dot.textContent = '✓'; }
                    if (s2Title) { s2Title.className = 'font-semibold text-white'; s2Title.textContent = 'Đã nhận thanh toán VietQR'; }
                    if (s2Sub) s2Sub.textContent = `Ref: ${data.sepay_reference_code || 'SEPAY-OK'}`;

                    const s3Dot = document.getElementById('tl-step3-dot');
                    const s3Title = document.getElementById('tl-step3-title');
                    if (s3Dot) { s3Dot.className = 'w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-400 flex items-center justify-center shrink-0 text-[11px] font-bold'; s3Dot.textContent = '✓'; }
                    if (s3Title) { s3Title.className = 'font-semibold text-emerald-400'; s3Title.textContent = 'Đã gửi biên lai về Email'; }

                    if (!activeOrder?.resumed) {
                        cart = [];
                        try { localStorage.setItem(CART_KEY, '[]'); } catch {}
                    }
                } else if (data.status === 'underpaid') {
                    const badge = document.getElementById('pay-status-badge');
                    badge.className = 'inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-rose-50 border border-rose-300 text-rose-800';
                    badge.textContent = `Thiếu tiền (đã nhận ${formatVnd(data.paid_amount)})`;
                }
            } catch {}
        }

        async function simulateSepayPayment() {
            if (!activeOrder) return;
            const btn = document.getElementById('btn-sim-sepay');
            if (btn) {
                btn.disabled = true;
                btn.textContent = 'Đang gửi webhook...';
            }
            try {
                await fetch(`/shop/orders/${encodeURIComponent(activeOrder.order_code)}/simulate-sepay`, {
                    method: 'POST',
                    headers: {
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': CSRF,
                    },
                });
                await checkOrderStatus(activeOrder.order_code);
            } finally {
                if (btn) {
                    btn.disabled = false;
                    btn.textContent = 'Giả lập SePay (Local)';
                }
            }
        }

        function copyText(elId, btn) {
            const text = document.getElementById(elId)?.textContent?.trim();
            if (!text) return;
            navigator.clipboard?.writeText(text);
            const orig = btn.textContent;
            btn.textContent = 'Đã chép';
            setTimeout(() => btn.textContent = orig, 1400);
        }

        function copyRawAmount(btn) {
            if (!activeOrder) return;
            const amountToPay = Number(activeOrder.amount_due ?? activeOrder.total_vnd ?? 0);
            navigator.clipboard?.writeText(String(amountToPay));
            const orig = btn.textContent;
            btn.textContent = 'Đã chép';
            setTimeout(() => btn.textContent = orig, 1400);
        }

        syncLocationInputsForCountry();
        loadVnLocations();

        if (RESUME_ORDER) {
            enterPaymentStage({
                ...RESUME_ORDER,
                customerName: RESUME_ORDER.customer_name,
                fullAddress: RESUME_ORDER.address,
                itemsSnapshot: RESUME_ORDER.line_items || [],
            });
        } else {
            renderSummary();
        }
    </script>
</body>
</html>
