<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crown of Ash — Game Wiki &amp; Cloud Save</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0e1015] text-[#d4d7dd] font-sans antialiased">
    <!-- Top Wiki Bar -->
    <header class="border-b border-[#252a34] bg-[#14171f]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-14 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <a href="{{ route('home') }}" class="font-bold text-white tracking-tight text-base">
                    CROWN OF ASH <span class="text-[#c8aa6e] font-normal text-xs ml-1">WIKI</span>
                </a>
                <nav class="hidden md:flex items-center gap-5 text-xs text-[#9aa0aa]">
                    <a href="#overview" class="hover:text-white">Tổng quan</a>
                    <a href="#gameplay" class="hover:text-white">Vòng lặp</a>
                    <a href="#buildings" class="hover:text-white">Công trình</a>
                    <a href="#cloud-save" class="hover:text-white">Cloud Save API</a>
                </nav>
            </div>
            <a href="{{ route('dashboard') }}" class="px-3.5 py-1.5 rounded bg-[#c8aa6e] hover:bg-[#d8bc82] text-[#0e1015] font-semibold text-xs transition">
                Cloud Save Dashboard
            </a>
        </div>
    </header>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 grid grid-cols-1 lg:grid-cols-12 gap-8">
        <!-- Left TOC (Wiki Sidebar) -->
        <aside class="hidden lg:block lg:col-span-2">
            <div class="sticky top-6 border border-[#252a34] bg-[#14171f] rounded p-4 text-xs space-y-2">
                <div class="font-semibold text-white uppercase tracking-wider text-[11px] pb-2 border-b border-[#252a34]">
                    Mục lục
                </div>
                <ol class="space-y-1.5 text-[#9aa0aa] list-decimal list-inside">
                    <li><a href="#overview" class="hover:text-[#c8aa6e]">Tổng quan</a></li>
                    <li><a href="#gameplay" class="hover:text-[#c8aa6e]">Vòng lặp Gameplay</a></li>
                    <li><a href="#resources" class="hover:text-[#c8aa6e]">Tài nguyên</a></li>
                    <li><a href="#buildings" class="hover:text-[#c8aa6e]">6 Công trình</a></li>
                    <li><a href="#cloud-save" class="hover:text-[#c8aa6e]">Hệ thống Cloud Save</a></li>
                </ol>
            </div>
        </aside>

        <!-- Main Wiki Article -->
        <main class="lg:col-span-7 space-y-8">
            <div class="border-b border-[#252a34] pb-4">
                <h1 class="text-3xl font-bold text-white">Crown of Ash (Vương Miện Tro Tàn)</h1>
                <p class="text-xs text-[#8b929e] mt-1">Từ Wiki chính thức của dự án • Tài liệu thiết kế &amp; Cloud Save Backend</p>
            </div>

            <section id="overview" class="space-y-3 text-sm leading-relaxed">
                <p>
                    <strong class="text-white">Crown of Ash</strong> là tựa game chiến thuật 2D kết hợp xây dựng vương quốc,
                    chiến đấu tự động (<em>Autobattle</em>) và đánh bài Roguelike (<em>The Demon's Hand</em>).
                    Vương quốc <strong class="text-white">Aurelia</strong> bị nuốt chửng bởi <em>Màn Sương Hư Không</em>;
                    người chơi vào vai người thừa kế cuối cùng mang trọng trách gầy dựng lại thành trì và thanh tẩy vùng đất.
                </p>
            </section>

            <section id="gameplay" class="space-y-3">
                <h2 class="text-xl font-semibold text-white border-b border-[#252a34] pb-1.5">Vòng lặp Gameplay</h2>
                <div class="border border-[#252a34] bg-[#14171f] rounded p-4 text-sm space-y-2.5">
                    <div>
                        <span class="text-[#c8aa6e] font-semibold">1. Ban đêm — Đánh bài (Bàn Tiệc Bóng Tối):</span>
                        Đối đầu Kẻ Gác Đền bằng bộ bài cổ ngữ để thu thập <strong>Linh Ấn Bạc (SilverSigil)</strong>.
                    </div>
                    <div>
                        <span class="text-[#c8aa6e] font-semibold">2. Ban ngày — Vương quốc:</span>
                        Khai thác tài nguyên, nâng cấp 6 công trình và chiêu mộ quân đội.
                    </div>
                    <div>
                        <span class="text-[#c8aa6e] font-semibold">3. Chinh phục — Autobattle:</span>
                        Sắp xếp đội hình Bộ Binh, Cung Thủ, Pháp Sư và Tướng để giải phóng lãnh thổ.
                    </div>
                </div>
            </section>

            <section id="resources" class="space-y-3">
                <h2 class="text-xl font-semibold text-white border-b border-[#252a34] pb-1.5">Tài nguyên</h2>
                <div class="overflow-x-auto border border-[#252a34] rounded">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-[#181c26] text-[#c8aa6e] border-b border-[#252a34]">
                            <tr>
                                <th class="px-4 py-2.5">Tài nguyên</th>
                                <th class="px-4 py-2.5">Vai trò</th>
                                <th class="px-4 py-2.5">Nguồn chính</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#252a34] bg-[#14171f]">
                            <tr>
                                <td class="px-4 py-2.5 font-medium text-white">Gỗ (Wood)</td>
                                <td class="px-4 py-2.5">Xây dựng công trình cơ bản</td>
                                <td class="px-4 py-2.5">Trại đốn gỗ</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-2.5 font-medium text-white">Đá (Stone)</td>
                                <td class="px-4 py-2.5">Nâng cấp thành trì cấp cao</td>
                                <td class="px-4 py-2.5">Mỏ đá</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-2.5 font-medium text-white">Lương thực (Food)</td>
                                <td class="px-4 py-2.5">Chiêu mộ và duy trì quân đội</td>
                                <td class="px-4 py-2.5">Nông trại</td>
                            </tr>
                            <tr>
                                <td class="px-4 py-2.5 font-medium text-[#c8aa6e]">Linh Ấn Bạc (SilverSigil)</td>
                                <td class="px-4 py-2.5">Mở khóa Tướng, nâng cấp Sigil</td>
                                <td class="px-4 py-2.5">Đánh bài &amp; Thưởng ải</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section id="buildings" class="space-y-3">
                <h2 class="text-xl font-semibold text-white border-b border-[#252a34] pb-1.5">Danh sách 6 Công trình</h2>
                <div class="overflow-x-auto border border-[#252a34] rounded">
                    <table class="w-full text-xs text-left">
                        <thead class="bg-[#181c26] text-[#c8aa6e] border-b border-[#252a34]">
                            <tr>
                                <th class="px-4 py-2.5">Công trình</th>
                                <th class="px-4 py-2.5">Cấp tối đa</th>
                                <th class="px-4 py-2.5">Chức năng</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#252a34] bg-[#14171f]">
                            <tr><td class="px-4 py-2 text-white">Nông Trại (Farm)</td><td class="px-4 py-2">3</td><td class="px-4 py-2">Sản xuất Food mỗi lượt</td></tr>
                            <tr><td class="px-4 py-2 text-white">Trại Đốn Gỗ (Lumberyard)</td><td class="px-4 py-2">3</td><td class="px-4 py-2">Sản xuất Wood mỗi lượt</td></tr>
                            <tr><td class="px-4 py-2 text-white">Mỏ Đá (Quarry)</td><td class="px-4 py-2">3</td><td class="px-4 py-2">Sản xuất Stone mỗi lượt</td></tr>
                            <tr><td class="px-4 py-2 text-white">Lò Rèn (Forge)</td><td class="px-4 py-2">3</td><td class="px-4 py-2">Tăng sát thương Lính &amp; Bài</td></tr>
                            <tr><td class="px-4 py-2 text-white">Tháp Cổ Ngữ (Rune Tower)</td><td class="px-4 py-2">3</td><td class="px-4 py-2">Mở khóa Sigil mới</td></tr>
                            <tr><td class="px-4 py-2 text-white">Doanh Trại (Barracks)</td><td class="px-4 py-2">3</td><td class="px-4 py-2">Mở khóa lính &amp; tăng đội hình</td></tr>
                        </tbody>
                    </table>
                </div>
            </section>

            <section id="cloud-save" class="space-y-3">
                <h2 class="text-xl font-semibold text-white border-b border-[#252a34] pb-1.5">Hệ thống Cloud Save (itch.io)</h2>
                <p class="text-sm text-[#b4b9c2]">
                    Do nền tảng <strong>itch.io</strong> không hỗ trợ sẵn Cloud Save như Steam, game sử dụng dịch vụ Backend Laravel riêng để đồng bộ tiến độ:
                    nén <code>.json.gz</code> lưu bất biến trên <strong>Cloudflare R2</strong>, ký <code>HMAC-SHA256</code> chống sửa gói tin,
                    <strong>Sanity Validator</strong> chống hack tài nguyên, <strong>Optimistic Locking (409)</strong> chống ghi đè, và <strong>Queue Snapshot</strong> để Rollback.
                </p>
                <div>
                    <a href="{{ route('dashboard') }}" class="inline-block px-4 py-2 rounded bg-[#c8aa6e] hover:bg-[#d8bc82] text-[#0e1015] font-semibold text-xs transition">
                        Mở Demo Simulator &amp; Cloud Save Inspector →
                    </a>
                </div>
            </section>
        </main>

        <!-- Right Infobox (Wiki Style) -->
        <aside class="lg:col-span-3">
            <div class="border border-[#252a34] bg-[#14171f] rounded overflow-hidden text-xs">
                <div class="bg-[#181c26] px-4 py-3 border-b border-[#252a34] text-center">
                    <div class="font-bold text-white text-sm">Crown of Ash</div>
                    <div class="text-[#c8aa6e] text-[11px]">Vương Miện Tro Tàn</div>
                </div>
                <div class="p-4 space-y-2.5 divide-y divide-[#252a34]">
                    <div class="flex justify-between pt-1">
                        <span class="text-[#8b929e]">Thể loại</span>
                        <span class="text-white text-right">Chiến thuật / Roguelike</span>
                    </div>
                    <div class="flex justify-between pt-2.5">
                        <span class="text-[#8b929e]">Engine</span>
                        <span class="text-white">Unity 6 (2D URP)</span>
                    </div>
                    <div class="flex justify-between pt-2.5">
                        <span class="text-[#8b929e]">Nền tảng</span>
                        <span class="text-white">PC / WebGL (itch.io)</span>
                    </div>
                    <div class="flex justify-between pt-2.5">
                        <span class="text-[#8b929e]">Cloud Backend</span>
                        <span class="text-white">Laravel 13 + R2</span>
                    </div>
                    <div class="flex justify-between pt-2.5">
                        <span class="text-[#8b929e]">Trạng thái</span>
                        <span class="text-emerald-400 font-medium">Đang phát triển</span>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</body>
</html>
