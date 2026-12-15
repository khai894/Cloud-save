<!DOCTYPE html>
<html lang="vi" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crown of Ash — Vương Miện Tro Tàn | Trang Chủ &amp; Wiki</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:ital,wght@0,400;0,500;0,600;0,700;1,400&family=JetBrains+Mono:wght@400;500;600&family=Playfair+Display:ital,wght@0,600;0,700;0,800;1,500&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --bg-dark: #090d13;
            --bg-band: #0e141d;
            --bg-surface: #131b27;
            --border-line: #232f40;
            --border-gold: #7c5e2c;
            --gold: #c8aa6e;
            --gold-bright: #f2e8d5;
            --crimson: #e11d48;
            --text-main: #d9e1eb;
            --text-muted: #93a2b5;
        }
        body {
            background-color: var(--bg-dark);
            color: var(--text-main);
            font-family: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 15px;
            line-height: 1.7;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }
        .font-display {
            font-family: 'Playfair Display', Georgia, serif;
            text-wrap: balance;
        }
        .font-mono-num {
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-variant-numeric: tabular-nums;
        }
        p { text-wrap: pretty; }

        /* Full-bleed Hero like Kingdom Rush Genesis */
        .kr-hero {
            background-image:
                linear-gradient(to bottom, rgba(9, 13, 19, 0.35) 0%, rgba(9, 13, 19, 0.52) 55%, #090d13 100%),
                radial-gradient(ellipse at center, rgba(9, 13, 19, 0.15) 0%, rgba(9, 13, 19, 0.78) 100%),
                url('/images/game/crown-of-ash-hero.jpg');
            background-size: cover;
            background-position: center 35%;
        }

        /* Subtle ornamental section divider */
        .section-divider {
            height: 1px;
            background: linear-gradient(to right, transparent, rgba(124, 94, 44, 0.65), transparent);
        }

        /* Building selector button */
        .bldg-btn {
            cursor: pointer;
            border: 1px solid #232f40;
            background: #0c1118;
            transition: border-color 160ms ease, background-color 160ms ease, transform 160ms ease;
        }
        .bldg-btn:hover {
            border-color: #7c5e2c;
            background: #141d29;
        }
        .bldg-btn.active {
            border-color: #c8aa6e;
            background: #182231;
            box-shadow: inset 0 0 0 1px rgba(200, 170, 110, 0.35);
        }

        /* Clean dense game table */
        .game-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
            font-variant-numeric: tabular-nums;
        }
        .game-table th {
            background: #151e2c;
            color: var(--gold-bright);
            border-bottom: 1px solid var(--border-gold);
            padding: 10px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 12.5px;
        }
        .game-table td {
            border-bottom: 1px solid #1b2534;
            padding: 10px 12px;
            vertical-align: middle;
        }
        .game-table tbody tr:hover {
            background: #141d2a;
        }

        /* FAQ details styling */
        details.faq-item summary {
            list-style: none;
            cursor: pointer;
        }
        details.faq-item summary::-webkit-details-marker { display: none; }
        details.faq-item[open] .faq-chevron { transform: rotate(180deg); }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; scroll-behavior: auto !important; }
        }
    </style>
</head>
<body>
    <!-- STICKY TOP NAVIGATION (Kingdom Rush Genesis Style) -->
    <header class="sticky top-0 z-40 bg-[#090d13]/92 border-b border-[#202b3b] backdrop-blur-md">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 h-14 flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-[#f2e8d5] hover:text-[#c8aa6e] transition-colors">
                <img src="/images/game/crest-demacia.png" alt="" class="w-5 h-5 object-contain" aria-hidden="true">
                <span class="font-display font-bold text-base tracking-wide">Crown of Ash</span>
                <img src="/images/game/crest-noxus.png" alt="" class="w-5 h-5 object-contain opacity-85" aria-hidden="true">
            </a>

            <nav aria-label="Điều hướng chính" class="hidden lg:flex items-center gap-6 text-xs font-medium text-[#a3b1c2]">
                <a href="#lore" class="hover:text-[#f2e8d5] transition-colors">Cốt truyện</a>
                <a href="#buildings" class="hover:text-[#f2e8d5] transition-colors">6 Công trình</a>
                <a href="#card-hands" class="hover:text-[#f2e8d5] transition-colors">10 Tổ hợp bài</a>
                <a href="#sigils" class="hover:text-[#f2e8d5] transition-colors">Cổ Ấn</a>
                <a href="#modes" class="hover:text-[#f2e8d5] transition-colors">Chế độ chơi</a>
                <a href="#leaderboard" class="hover:text-[#f2e8d5] transition-colors">Bảng xếp hạng</a>
                <a href="#faq" class="hover:text-[#f2e8d5] transition-colors">FAQ</a>
            </nav>

            <div class="flex items-center gap-2.5">
                <a href="{{ route('shop.index') }}" class="cursor-pointer inline-flex items-center gap-2 px-4 py-1.5 bg-[#c8aa6e] hover:bg-[#dac089] text-[#090d13] text-xs font-semibold transition-colors">
                    <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 2L3 6v14a2 2 0 002 2h14a2 2 0 002-2V6l-3-4zM3 6h18M16 10a4 4 0 01-8 0"/>
                    </svg>
                    Merch Store
                </a>
            </div>
        </div>
    </header>

    <!-- SECTION 1: HERO BANNER (Full-Bleed Key Art + Centered Title & Platform CTAs) -->
    <section class="kr-hero relative">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 pt-24 pb-20 md:pt-36 md:pb-28 text-center">
            <div class="inline-flex items-center gap-2.5 px-3.5 py-1 bg-[#090d13]/80 border border-[#7c5e2c] text-xs font-medium text-[#c8aa6e] mb-5">
                <span>Demacia Rising × The Demon's Hand</span>
                <span class="text-[#4a5a70]">•</span>
                <span>PC &amp; WebGL (itch.io)</span>
            </div>

            <h1 class="font-display text-4xl sm:text-6xl md:text-[64px] font-extrabold text-[#f2e8d5] leading-[1.12] tracking-[-0.01em] drop-shadow-[0_4px_20px_rgba(0,0,0,0.9)]">
                Crown of Ash
            </h1>
            <p class="font-display italic text-lg sm:text-xl text-[#c8aa6e] mt-2 drop-shadow-[0_2px_10px_rgba(0,0,0,0.9)]">
                Vương Miện Tro Tàn
            </p>
            <p class="mt-5 text-[15.5px] sm:text-base text-[#e6edf5] max-w-2xl mx-auto leading-relaxed drop-shadow-[0_2px_8px_rgba(0,0,0,0.95)]">
                Ban ngày gầy dựng lại thành trì Aurelia qua 6 công trình chiến lược. Ban đêm ngồi vào Bàn Tiệc Bóng Tối, ghép 8 lá bài cổ ngữ để đoạt Linh Ấn Bạc từ Kẻ Gác Đền.
            </p>

            <div class="mt-8 flex flex-wrap items-center justify-center gap-3.5">
                <a href="#buildings" class="cursor-pointer px-6 py-3 bg-[#c8aa6e] hover:bg-[#dac089] text-[#090d13] font-semibold text-sm transition-colors">
                    Khám phá Cẩm nang Game
                </a>
                <a href="{{ route('shop.index') }}" class="cursor-pointer px-6 py-3 bg-[#0e141d]/90 hover:bg-[#172130] border border-[#c8aa6e]/70 text-[#f2e8d5] font-semibold text-sm transition-colors">
                    Ghé Cửa hàng Merch →
                </a>
            </div>
        </div>
    </section>

    <div class="section-divider"></div>

    <!-- SECTION 2: LORE / STORY ("RETURN TO WHERE IT ALL BEGAN") -->
    <section id="lore" class="bg-[#0e141d] py-16 md:py-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="text-center max-w-2xl mx-auto mb-12">
                <div class="text-xs font-semibold text-[#c8aa6e] tracking-wide mb-2">Cốt truyện • Biên niên sử Aurelia</div>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#f2e8d5] leading-tight">
                    Tái Dựng Vương Quốc Từ Đống Tro Tàn
                </h2>
                <p class="mt-3 text-[#a7b4c4]">
                    Màn Sương Hư Không đã nuốt chửng kinh đô Aurelia. Là người thừa kế cuối cùng, bạn phải cân bằng giữa quản trị thành trì ban ngày và những ván bài sinh tử ban đêm.
                </p>
            </div>

            <div class="grid md:grid-cols-12 gap-8 items-center">
                <div class="md:col-span-6">
                    <figure class="bg-[#090d13] border border-[#7c5e2c]/70 p-1.5">
                        <img src="/images/game/crown-of-ash-cover.jpg" alt="Vương quốc Aurelia ban ngày và Bàn Tiệc Bóng Tối ban đêm" class="w-full aspect-[16/9] object-cover block cursor-pointer" onclick="openLightbox(this.src, this.alt)">
                    </figure>
                </div>
                <div class="md:col-span-6 space-y-4">
                    <blockquote class="pl-4 border-l-2 border-[#c8aa6e] font-display italic text-lg text-[#efe6d4] leading-relaxed">
                        "Một tay cầm bản đồ dựng lại tường thành, một tay lật tám lá bài khắc cổ ngữ — chỉ kẻ làm chủ cả ngày lẫn đêm mới đội được Vương Miện Tro Tàn."
                    </blockquote>
                    <p class="text-[#c8d2de]">
                        <strong>Crown of Ash</strong> kết hợp trực tiếp hai trải nghiệm chiến thuật đối lập nhưng bổ trợ nhau hoàn hảo: nhịp xây dựng, thu hoạch và đẩy quân theo lượt từ <em>Demacia Rising</em> hòa quyện với nhịp đấu bài Poker Roguelike đầy tính toán từ <em>The Demon's Hand</em>.
                    </p>
                    <div class="grid grid-cols-3 gap-3 pt-2 border-t border-[#222e3f] font-mono-num">
                        <div>
                            <div class="text-xl font-bold text-[#f2e8d5]">6</div>
                            <div class="text-xs text-[#93a2b5] font-sans">Công trình Lv.1–3</div>
                        </div>
                        <div>
                            <div class="text-xl font-bold text-[#c8aa6e]">10</div>
                            <div class="text-xs text-[#93a2b5] font-sans">Tổ hợp bài cổ ngữ</div>
                        </div>
                        <div>
                            <div class="text-xl font-bold text-rose-400">4</div>
                            <div class="text-xs text-[#93a2b5] font-sans">Cổ Ấn đổi luật chơi</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="section-divider"></div>

    <!-- SECTION 3: 6 BUILDINGS INTERACTIVE SHOWCASE ("17 TOWERS, ENDLESS STRATEGIES" Style) -->
    <section id="buildings" class="bg-[#090d13] py-16 md:py-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <div class="text-xs font-semibold text-[#c8aa6e] tracking-wide mb-2">Ban Ngày • Quản trị Vương quốc</div>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#f2e8d5] leading-tight">
                    6 Công Trình, Chiến Lược Vô Tận
                </h2>
                <p class="mt-3 text-[#a7b4c4]">
                    Chọn từng công trình bên dưới để xem chỉ số nâng cấp từ Lv.1 đến Lv.3 và vai trò trong chuỗi sản xuất của vương quốc.
                </p>
            </div>

            <!-- Interactive 6-Building Selector Strip -->
            <div class="grid grid-cols-3 sm:grid-cols-6 gap-2.5 mb-6" role="tablist" aria-label="Danh sách 6 công trình">
                @php
                    $buildings = [
                        ['id' => 'Farm', 'vi' => 'Nông Trại', 'img' => '/images/game/building-farm.png', 'tag' => 'Lương thực', 'lv1' => '+10 Food / lượt', 'lv2' => '+20 Food / lượt', 'lv3' => '+30 Food / lượt', 'desc' => 'Nguồn cung Lương thực cốt lõi để chiêu mộ và duy trì quy mô quân đội qua các chiến dịch dài ngày.', 'tip' => 'Ưu tiên xây sớm ở lượt 1–2 và nâng lên Lv.2 trước khi mở rộng Doanh Trại.'],
                        ['id' => 'Lumberyard', 'vi' => 'Trại Đốn Gỗ', 'img' => '/images/game/building-lumberyard.png', 'tag' => 'Gỗ xây dựng', 'lv1' => '+8 Wood / lượt', 'lv2' => '+16 Wood / lượt', 'lv3' => '+24 Wood / lượt', 'desc' => 'Khai thác gỗ đều đặn từ các cánh rừng ngoại ô để xây mới công trình và mở rộng khu định cư.', 'tip' => 'Rất quan trọng ở giai đoạn đầu game để giữ nhịp nâng 2 cấp công trình mỗi lượt.'],
                        ['id' => 'Quarry', 'vi' => 'Mỏ Đá', 'img' => '/images/game/building-quarry.png', 'tag' => 'Đá thành trì', 'lv1' => '+6 Stone / lượt', 'lv2' => '+12 Stone / lượt', 'lv3' => '+18 Stone / lượt', 'desc' => 'Cung cấp đá tảng chất lượng cao để nâng cấp công trình bậc 2–3 và gia cố thành lũy biên giới.', 'tip' => 'Kết hợp cùng Lò Rèn để đẩy nhanh tiến độ lên cấp tối đa vào giữa chiến dịch.'],
                        ['id' => 'Forge', 'vi' => 'Lò Rèn', 'img' => '/images/game/building-forge.png', 'tag' => 'Sát thương & Đá', 'lv1' => '+4 Stone • +10% ATK', 'lv2' => '+8 Stone • +20% ATK', 'lv3' => '+12 Stone • +35% ATK', 'desc' => 'Vừa sản xuất thêm Đá vừa trực tiếp rèn vũ khí cường hóa sát thương cho quân đội ban ngày lẫn thế bài ban đêm.', 'tip' => 'Công trình lai giá trị cao nhất về cuối game — nâng sớm nếu bạn đi lối đánh dồn sát thương.'],
                        ['id' => 'RuneTower', 'vi' => 'Tháp Cổ Ngữ', 'img' => '/images/game/building-runetower.png', 'tag' => 'Mở ô Cổ Ấn', 'lv1' => '2 ô Cổ Ấn', 'lv2' => '3 ô Cổ Ấn', 'lv3' => '4 ô Cổ Ấn (Max)', 'desc' => 'Giải phong ấn và mở rộng số lượng Cổ Ấn (Sigils) có thể trang bị cùng lúc trong Bàn Tiệc Bóng Tối.', 'tip' => 'Chìa khóa để kích hoạt combo 2–4 Cổ Ấn giúp lật kèo các bàn Boss khó.'],
                        ['id' => 'Barracks', 'vi' => 'Doanh Trại', 'img' => '/images/game/building-barracks.png', 'tag' => 'Mở binh chủng', 'lv1' => 'Bộ Binh tuyến đầu', 'lv2' => '+ Cung Thủ tầm xa', 'lv3' => '+ Pháp Sư diện rộng', 'desc' => 'Huấn luyện binh chủng mới và mở rộng giới hạn đội hình ra trận trong các trận chinh phục Autobattle.', 'tip' => 'Luôn đảm bảo đủ Lương thực từ Nông Trại trước khi nâng Doanh Trại lên Lv.3.'],
                    ];
                @endphp
                @foreach ($buildings as $idx => $b)
                    <button type="button" role="tab" aria-selected="{{ $idx === 0 ? 'true' : 'false' }}" onclick="selectBuilding({{ $idx }}, this)" class="bldg-btn {{ $idx === 0 ? 'active' : '' }} p-3 flex flex-col items-center text-center gap-1.5">
                        <img src="{{ $b['img'] }}" alt="{{ $b['vi'] }}" class="w-12 h-12 object-contain">
                        <span class="text-xs font-semibold text-[#f2e8d5] leading-tight">{{ $b['vi'] }}</span>
                        <span class="text-[11px] text-[#8f9eb2]">{{ $b['tag'] }}</span>
                    </button>
                @endforeach
            </div>

            <!-- Building Detail Spotlight Panel -->
            <div id="bldg-spotlight" class="bg-[#0e141d] border border-[#7c5e2c]/60 grid md:grid-cols-12 items-center">
                <div class="md:col-span-4 p-8 bg-[#0b1017] border-b md:border-b-0 md:border-r border-[#232f40] flex flex-col items-center justify-center text-center">
                    <img id="bs-img" src="{{ $buildings[0]['img'] }}" alt="{{ $buildings[0]['vi'] }}" class="w-32 h-32 object-contain mb-3">
                    <div id="bs-id" class="font-mono-num text-xs text-[#c8aa6e]">{{ $buildings[0]['id'] }}</div>
                    <h3 id="bs-name" class="font-display text-2xl font-bold text-[#f2e8d5] mt-1">{{ $buildings[0]['vi'] }}</h3>
                </div>
                <div class="md:col-span-8 p-6 sm:p-8 space-y-5">
                    <p id="bs-desc" class="text-[#d4dde8]">{{ $buildings[0]['desc'] }}</p>

                    <div class="grid sm:grid-cols-3 gap-3 font-mono-num text-xs">
                        <div class="bg-[#090d13] border border-[#232f40] p-3">
                            <div class="text-[#8f9eb2] mb-1">Cấp 1 (Lv.1)</div>
                            <div id="bs-lv1" class="text-emerald-300 font-semibold text-sm">{{ $buildings[0]['lv1'] }}</div>
                        </div>
                        <div class="bg-[#090d13] border border-[#232f40] p-3">
                            <div class="text-[#8f9eb2] mb-1">Cấp 2 (Lv.2)</div>
                            <div id="bs-lv2" class="text-emerald-300 font-semibold text-sm">{{ $buildings[0]['lv2'] }}</div>
                        </div>
                        <div class="bg-[#090d13] border border-[#7c5e2c] p-3">
                            <div class="text-[#c8aa6e] mb-1">Cấp tối đa (Lv.3)</div>
                            <div id="bs-lv3" class="text-[#f2e8d5] font-semibold text-sm">{{ $buildings[0]['lv3'] }}</div>
                        </div>
                    </div>

                    <div class="text-xs text-[#a7b4c4] bg-[#131b27] border-l-2 border-[#c8aa6e] px-4 py-2.5">
                        <strong class="text-[#f2e8d5]">Mẹo chiến thuật:</strong> <span id="bs-tip">{{ $buildings[0]['tip'] }}</span>
                    </div>
                </div>
            </div>

            <!-- Compact 4-Resource Strip -->
            <div class="mt-6 grid grid-cols-2 lg:grid-cols-4 gap-3">
                <div class="bg-[#0e141d] border border-[#232f40] px-4 py-3 flex items-center gap-3">
                    <img src="/images/game/res-wood.png" alt="Gỗ" class="w-9 h-9 object-contain shrink-0">
                    <div>
                        <div class="text-xs font-semibold text-white">Gỗ (Wood)</div>
                        <div class="text-xs text-[#93a2b5] font-mono-num">+5 nền / lượt • Xây dựng</div>
                    </div>
                </div>
                <div class="bg-[#0e141d] border border-[#232f40] px-4 py-3 flex items-center gap-3">
                    <img src="/images/game/res-stone.png" alt="Đá" class="w-9 h-9 object-contain shrink-0">
                    <div>
                        <div class="text-xs font-semibold text-white">Đá (Stone)</div>
                        <div class="text-xs text-[#93a2b5] font-mono-num">+3 nền / lượt • Nâng bậc</div>
                    </div>
                </div>
                <div class="bg-[#0e141d] border border-[#232f40] px-4 py-3 flex items-center gap-3">
                    <img src="/images/game/res-food.png" alt="Lương thực" class="w-9 h-9 object-contain shrink-0">
                    <div>
                        <div class="text-xs font-semibold text-white">Lương thực (Food)</div>
                        <div class="text-xs text-[#93a2b5] font-mono-num">+8 nền / lượt • Nuôi quân</div>
                    </div>
                </div>
                <div class="bg-[#0e141d] border border-[#7c5e2c]/70 px-4 py-3 flex items-center gap-3">
                    <img src="/images/game/res-sigil.png" alt="Linh Ấn Bạc" class="w-8 h-8 object-contain shrink-0">
                    <div>
                        <div class="text-xs font-semibold text-[#c8aa6e]">Linh Ấn Bạc (Sigil)</div>
                        <div class="text-xs text-[#93a2b5]">Thưởng ải đêm • Xếp hạng</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="section-divider"></div>

    <!-- SECTION 4: THE DEMON'S HAND — 4 SUITS & 10 CARD HANDS ("HEROES" Style Band) -->
    <section id="card-hands" class="bg-[#0e141d] py-16 md:py-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <div class="text-xs font-semibold text-rose-400 tracking-wide mb-2">Ban Đêm • Bàn Tiệc Bóng Tối</div>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#f2e8d5] leading-tight">
                    Bộ Bài 52 Lá &amp; 10 Tổ Hợp Quyết Định
                </h2>
                <p class="mt-3 text-[#a7b4c4]">
                    Mỗi vòng rút 8 lá bài, được đổi tối đa 3 lần để ghép nên thế bài mạnh nhất hạ gục Kẻ Gác Đền.
                </p>
            </div>

            <div class="grid lg:grid-cols-12 gap-7 items-start">
                <!-- Left: Battle visual + 4 Suits -->
                <div class="lg:col-span-5 space-y-4">
                    <figure class="bg-[#090d13] border border-[#232f40]">
                        <img src="/images/game/demons-battle.jpg" alt="Màn hình đấu bài 8 lá Bàn Tiệc Bóng Tối" class="w-full aspect-[16/10] object-cover block cursor-pointer" onclick="openLightbox(this.src, this.alt)">
                        <figcaption class="px-3.5 py-2 text-xs text-[#93a2b5] border-t border-[#1e2838]">
                            Rút 8 lá bài gỗ, ghép 1–5 lá tấn công quái thú phía trên. (Bấm để phóng to)
                        </figcaption>
                    </figure>

                    <div class="grid grid-cols-4 gap-2.5">
                        <div class="bg-[#090d13] border border-[#232f40] p-3 text-center">
                            <img src="/images/game/suit-sun.png" alt="Mặt Trời" class="w-8 h-8 mx-auto object-contain mb-1.5">
                            <div class="text-xs font-semibold text-[#f2e8d5]">Mặt Trời</div>
                            <div class="text-[11px] text-[#8f9eb2]">Sun</div>
                        </div>
                        <div class="bg-[#090d13] border border-[#232f40] p-3 text-center">
                            <img src="/images/game/suit-stone.png" alt="Đá Cổ" class="w-8 h-8 mx-auto object-contain mb-1.5">
                            <div class="text-xs font-semibold text-[#f2e8d5]">Đá Cổ</div>
                            <div class="text-[11px] text-[#8f9eb2]">Stone</div>
                        </div>
                        <div class="bg-[#090d13] border border-[#232f40] p-3 text-center">
                            <img src="/images/game/suit-moon.png" alt="Mặt Trăng" class="w-8 h-8 mx-auto object-contain mb-1.5">
                            <div class="text-xs font-semibold text-[#f2e8d5]">Mặt Trăng</div>
                            <div class="text-[11px] text-[#8f9eb2]">Moon</div>
                        </div>
                        <div class="bg-[#090d13] border border-[#232f40] p-3 text-center">
                            <img src="/images/game/suit-fire.png" alt="Ngọn Lửa" class="w-8 h-8 mx-auto object-contain mb-1.5">
                            <div class="text-xs font-semibold text-[#f2e8d5]">Ngọn Lửa</div>
                            <div class="text-[11px] text-[#8f9eb2]">Fire</div>
                        </div>
                    </div>
                </div>

                <!-- Right: 10 Card Hands Table -->
                <div class="lg:col-span-7 bg-[#090d13] border border-[#232f40] overflow-x-auto">
                    <table class="game-table">
                        <thead>
                            <tr>
                                <th style="width: 36px;">#</th>
                                <th>Tên tổ hợp</th>
                                <th>Điều kiện ghép bài</th>
                                <th class="text-right">Sát thương gốc</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr><td class="font-mono-num text-[#8f9eb2]">1</td><td class="font-semibold text-white">Solo</td><td>1 lá giá trị cao nhất</td><td class="text-right font-mono-num">10 + lá</td></tr>
                            <tr><td class="font-mono-num text-[#8f9eb2]">2</td><td class="font-semibold text-white">Dyad</td><td>2 lá cùng số (Đôi)</td><td class="text-right font-mono-num">25 + lá</td></tr>
                            <tr><td class="font-mono-num text-[#8f9eb2]">3</td><td class="font-semibold text-white">Dyad Set</td><td>2 bộ Đôi khác nhau</td><td class="text-right font-mono-num">45 + lá</td></tr>
                            <tr><td class="font-mono-num text-[#8f9eb2]">4</td><td class="font-semibold text-white">Triad</td><td>3 lá cùng số (Sám)</td><td class="text-right font-mono-num">70 + lá</td></tr>
                            <tr><td class="font-mono-num text-[#8f9eb2]">5</td><td class="font-semibold text-white">March</td><td>5 lá liên tiếp (Sảnh)</td><td class="text-right font-mono-num text-sky-300">110 + lá</td></tr>
                            <tr><td class="font-mono-num text-[#8f9eb2]">6</td><td class="font-semibold text-white">Horde</td><td>5 lá cùng 1 chất (Thùng)</td><td class="text-right font-mono-num text-sky-300">130 + lá</td></tr>
                            <tr><td class="font-mono-num text-[#8f9eb2]">7</td><td class="font-semibold text-white">Grand Warhost</td><td>3 lá + 2 lá (Cù Lũ)</td><td class="text-right font-mono-num text-amber-300">175 + lá</td></tr>
                            <tr><td class="font-mono-num text-[#8f9eb2]">8</td><td class="font-semibold text-white">Tetrad</td><td>4 lá cùng số (Tứ Quý)</td><td class="text-right font-mono-num text-amber-300">240 + lá</td></tr>
                            <tr><td class="font-mono-num text-[#8f9eb2]">9</td><td class="font-semibold text-white">Marching Horde</td><td>5 lá liên tiếp cùng chất</td><td class="text-right font-mono-num text-rose-300 font-semibold">360 + lá</td></tr>
                            <tr><td class="font-mono-num text-[#c8aa6e]">10</td><td class="font-semibold text-[#f2e8d5]">Crown of Ash</td><td>Thùng Phá Sảnh Hoàng Gia</td><td class="text-right font-mono-num text-rose-300 font-bold">600 + lá</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <div class="section-divider"></div>

    <!-- SECTION 5: SIGILS ("TIMING MATTERS / SPELLS" Style Band) -->
    <section id="sigils" class="bg-[#090d13] py-16 md:py-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <div class="text-xs font-semibold text-[#c8aa6e] tracking-wide mb-2">Cổ Ấn Bị Động • Nội tại Roguelike</div>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#f2e8d5] leading-tight">
                    Cổ Ấn Thay Đổi Cục Diện Trận Đấu
                </h2>
                <p class="mt-3 text-[#a7b4c4]">
                    Mở khóa bằng Tháp Cổ Ngữ và mua tại Cửa hàng giữa các ải đêm để cộng dồn sức mạnh cho cả thế bài lẫn quân đội ban ngày.
                </p>
            </div>

            <div class="grid lg:grid-cols-12 gap-7 items-center">
                <div class="lg:col-span-5">
                    <figure class="bg-[#0e141d] border border-[#7c5e2c]/60 p-1.5">
                        <img src="/images/game/demons-sigil-shop.jpg" alt="Khay gắn Cổ Ấn trong Bàn Tiệc Bóng Tối" class="w-full aspect-[16/10] object-cover block cursor-pointer" onclick="openLightbox(this.src, this.alt)">
                        <figcaption class="px-3 py-2 text-xs text-[#93a2b5]">
                            Khay Cổ Ấn (Sigil Holder) — nâng cấp Tháp Cổ Ngữ để mang tối đa 4 Cổ Ấn cùng lúc.
                        </figcaption>
                    </figure>
                </div>

                <div class="lg:col-span-7 grid sm:grid-cols-2 gap-3.5">
                    <div class="bg-[#0e141d] border border-[#232f40] hover:border-[#7c5e2c] transition-colors p-5">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-display text-lg font-bold text-amber-300">Ember Sigil</h3>
                            <span class="font-mono-num text-xs text-[#8f9eb2]">Lửa</span>
                        </div>
                        <p class="text-sm text-[#c8d2de]">Tăng <strong>+35% sát thương</strong> cho mọi thế bài thuộc chất Lửa và thưởng thêm Gỗ khi kết thúc đêm.</p>
                    </div>
                    <div class="bg-[#0e141d] border border-[#232f40] hover:border-rose-500/60 transition-colors p-5">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-display text-lg font-bold text-rose-300">Blood Pact</h3>
                            <span class="font-mono-num text-xs text-[#8f9eb2]">Đổi bài</span>
                        </div>
                        <p class="text-sm text-[#c8d2de]">Hy sinh 5 máu để nhận thêm <strong>+1 lượt đổi bài</strong> mỗi vòng — cực mạnh khi săn sảnh đồng chất.</p>
                    </div>
                    <div class="bg-[#0e141d] border border-[#232f40] hover:border-[#7c5e2c] transition-colors p-5">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-display text-lg font-bold text-[#f2e8d5]">Ash Crown</h3>
                            <span class="font-mono-num text-xs text-[#8f9eb2]">Chuỗi thắng</span>
                        </div>
                        <p class="text-sm text-[#c8d2de]">Mỗi chiến thắng liên tiếp tăng <strong>+15% sức đánh</strong> cho toàn bộ quân đội chinh phạt vào ban ngày.</p>
                    </div>
                    <div class="bg-[#0e141d] border border-[#232f40] hover:border-sky-500/60 transition-colors p-5">
                        <div class="flex items-center justify-between mb-2">
                            <h3 class="font-display text-lg font-bold text-sky-300">Void Ward</h3>
                            <span class="font-mono-num text-xs text-[#8f9eb2]">Phòng thủ</span>
                        </div>
                        <p class="text-sm text-[#c8d2de]">Giảm <strong>25% sát thương</strong> từ Màn Sương Hư Không và bảo vệ công trình trước sự kiện bất lợi.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="section-divider"></div>

    <!-- SECTION 6: GAME MODES & MEDIA GALLERY ("TEST YOUR MIGHT" Style Band) -->
    <section id="modes" class="bg-[#0e141d] py-16 md:py-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 space-y-12">
            <div>
                <div class="text-center max-w-2xl mx-auto mb-8">
                    <div class="text-xs font-semibold text-[#c8aa6e] tracking-wide mb-2">Trải nghiệm chiến dịch</div>
                    <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#f2e8d5] leading-tight">
                        Ba Giai Đoạn Chinh Phục
                    </h2>
                </div>

                <!-- 3 Phase Tabs -->
                <div class="flex flex-wrap justify-center gap-2 mb-6" role="tablist">
                    <button type="button" onclick="selectMode('day', this)" class="mode-btn cursor-pointer px-5 py-2.5 text-xs font-semibold bg-[#182231] text-[#f2e8d5] border border-[#c8aa6e]">1. Ban Ngày — Vương Quốc</button>
                    <button type="button" onclick="selectMode('night', this)" class="mode-btn cursor-pointer px-5 py-2.5 text-xs font-semibold bg-[#0a0f16] text-[#93a2b5] border border-[#232f40] hover:text-white">2. Ban Đêm — Bàn Tiệc Bóng Tối</button>
                    <button type="button" onclick="selectMode('battle', this)" class="mode-btn cursor-pointer px-5 py-2.5 text-xs font-semibold bg-[#0a0f16] text-[#93a2b5] border border-[#232f40] hover:text-white">3. Chinh Phục — Autobattle</button>
                </div>

                <div class="bg-[#090d13] border border-[#232f40] grid md:grid-cols-12 items-center">
                    <div class="md:col-span-7">
                        <img id="mode-img" src="/images/game/demacia-map.jpg" alt="Giai đoạn Ban Ngày" class="w-full h-72 sm:h-80 object-cover block cursor-pointer" onclick="openLightbox(this.src, this.alt)">
                    </div>
                    <div class="md:col-span-5 p-6 sm:p-8 space-y-4">
                        <div id="mode-tag" class="text-xs font-semibold text-[#c8aa6e]">Pha 1 • Xây dựng &amp; Sản xuất</div>
                        <h3 id="mode-title" class="font-display text-2xl font-bold text-[#f2e8d5]">Quản Trị Thành Trì Aurelia</h3>
                        <p id="mode-desc" class="text-sm text-[#c8d2de] leading-relaxed">
                            Mở rộng bản đồ từng vùng đất, đặt 6 công trình vào ô chiến lược và bấm vòng xoay mặt trời để thu hoạch tài nguyên, đẩy tiến độ và tự động lưu đám mây.
                        </p>
                        <div class="flex items-center gap-3 pt-2 border-t border-[#1e2838]">
                            <img src="/images/game/demacia-ui.png" alt="Vòng xoay lượt" class="w-11 h-11 object-contain">
                            <span id="mode-note" class="text-xs text-[#93a2b5]">Tự động lưu 3 slot Cloud Save qua mỗi lượt chơi.</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Screenshot Media Grid -->
            <div>
                <div class="flex items-baseline justify-between mb-4">
                    <h3 class="font-display text-xl font-bold text-[#f2e8d5]">Thư viện hình ảnh trong game</h3>
                    <span class="text-xs text-[#93a2b5]">Bấm ảnh để phóng to</span>
                </div>
                <div class="grid grid-cols-2 md:grid-cols-3 gap-3.5">
                    @php
                        $gallery = [
                            ['/images/game/demacia-keyart.jpg', 'Khu định cư & Nông trại Aurelia ban ngày'],
                            ['/images/game/demacia-map.jpg', 'Bản đồ chiến dịch các vùng lãnh thổ'],
                            ['/images/game/demons-keyart.jpg', 'Kẻ Gác Đền giữa cánh đồng tro tàn'],
                            ['/images/game/demons-battle.jpg', 'Đấu 8 lá bài cổ ngữ trước Quái thú'],
                            ['/images/game/demons-sigil-shop.jpg', 'Cửa hàng chọn Cổ Ấn giữa các ải'],
                            ['/images/game/demons-table.jpg', 'Mặt bàn gỗ Bàn Tiệc Bóng Tối'],
                        ];
                    @endphp
                    @foreach ($gallery as [$src, $caption])
                        <figure class="bg-[#090d13] border border-[#232f40] hover:border-[#7c5e2c] transition-colors">
                            <img src="{{ $src }}" alt="{{ $caption }}" loading="lazy" class="w-full h-40 object-cover block cursor-pointer" onclick="openLightbox('{{ $src }}', '{{ addslashes($caption) }}')">
                            <figcaption class="px-3 py-2 text-xs text-[#9aa8ba] border-t border-[#1c2533]">{{ $caption }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <div class="section-divider"></div>

    <!-- SECTION 7: LEADERBOARD & OFFICIAL MERCH DROP -->
    <section id="leaderboard" class="bg-[#090d13] py-16 md:py-20">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 space-y-16">
            <!-- Top 10 Leaderboard -->
            <div>
                <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
                    <div>
                        <div class="text-xs font-semibold text-[#c8aa6e] tracking-wide mb-1">Xếp hạng cộng đồng</div>
                        <h2 class="font-display text-3xl font-bold text-[#f2e8d5]">Bảng Xếp Hạng Mùa 1</h2>
                    </div>
                    <span class="text-xs text-[#93a2b5]">Xếp hạng theo Linh Ấn Bạc &amp; Lượt sinh tồn cao nhất</span>
                </div>
                <div class="bg-[#0e141d] border border-[#232f40] overflow-x-auto">
                    <table class="game-table">
                        <thead>
                            <tr>
                                <th style="width: 72px;">Hạng</th>
                                <th>Người chơi</th>
                                <th>Linh Ấn Bạc</th>
                                <th class="text-right">Lượt cao nhất</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($leaderboard as $row)
                                <tr>
                                    <td class="font-mono-num font-bold {{ $row['rank'] === 1 ? 'text-[#c8aa6e]' : ($row['rank'] <= 3 ? 'text-sky-300' : 'text-[#8f9eb2]') }}">#{{ $row['rank'] }}</td>
                                    <td class="font-medium text-white">{{ $row['player_name'] }}</td>
                                    <td class="font-mono-num text-[#c8aa6e]">
                                        <span class="inline-flex items-center gap-1.5">
                                            <img src="/images/game/res-sigil.png" alt="" class="w-4 h-4 object-contain" aria-hidden="true">
                                            {{ $row['silver_sigil'] }}
                                        </span>
                                    </td>
                                    <td class="text-right font-mono-num">Lượt {{ $row['turn_number'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-[#93a2b5] py-6">
                                        Chưa có người chơi nào ghi danh lên Bảng Xếp Hạng mùa này.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Merch Drop Spotlight -->
            <div id="merch">
                <div class="flex flex-wrap items-end justify-between gap-3 mb-6">
                    <div>
                        <div class="text-xs font-semibold text-[#c8aa6e] tracking-wide mb-1">Official Collector Store</div>
                        <h2 class="font-display text-3xl font-bold text-[#f2e8d5]">Vật Phẩm Lưu Niệm Chính Hãng</h2>
                    </div>
                    <a href="{{ route('shop.index') }}" class="text-sm font-medium text-[#c8aa6e] hover:text-[#f2e8d5] transition-colors">
                        Xem toàn bộ 6 sản phẩm →
                    </a>
                </div>

                <div class="grid sm:grid-cols-3 gap-5">
                    @foreach ($featuredMerch as $item)
                        <a href="{{ route('shop.index') }}#{{ $item['sku'] }}" class="group bg-[#0e141d] border border-[#232f40] hover:border-[#7c5e2c] transition-colors flex flex-col">
                            <div class="relative overflow-hidden bg-[#090d13]">
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}" loading="lazy" class="w-full aspect-[4/3] object-cover block group-hover:scale-[1.03] transition-transform duration-300">
                                @if ($item['badge'])
                                    <span class="absolute top-2.5 left-2.5 px-2.5 py-0.5 text-[11px] font-medium bg-[#090d13]/90 text-[#c8aa6e] border border-[#7c5e2c]">
                                        {{ $item['badge'] }}
                                    </span>
                                @endif
                            </div>
                            <div class="p-4 flex-1 flex flex-col justify-between gap-3">
                                <div>
                                    <div class="text-xs text-[#93a2b5]">{{ $item['category_label'] }}</div>
                                    <h3 class="mt-1 text-[15.5px] font-semibold text-[#f2e8d5] group-hover:text-[#c8aa6e] transition-colors leading-snug">
                                        {{ $item['name'] }}
                                    </h3>
                                </div>
                                <div class="flex items-center justify-between pt-3 border-t border-[#1e2838]">
                                    <span class="font-mono-num text-base font-semibold text-[#c8aa6e]">{{ number_format($item['price'], 0, ',', '.') }}₫</span>
                                    <span class="text-xs text-[#7db4e8] group-hover:underline">Mua ngay →</span>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <div class="section-divider"></div>

    <!-- SECTION 8: FAQ ("FREQUENTLY ASKED QUESTIONS" Accordion like Kingdom Rush Genesis) -->
    <section id="faq" class="bg-[#0e141d] py-16 md:py-20">
        <div class="max-w-4xl mx-auto px-4 sm:px-6">
            <div class="text-center mb-10">
                <div class="text-xs font-semibold text-[#c8aa6e] tracking-wide mb-2">Giải đáp cho người chơi</div>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#f2e8d5]">
                    Câu Hỏi Thường Gặp (FAQ)
                </h2>
            </div>

            <div class="border border-[#232f40] divide-y divide-[#232f40] bg-[#090d13]">
                <details class="faq-item p-5" open>
                    <summary class="flex items-center justify-between gap-4 font-semibold text-[#f2e8d5] text-[15px]">
                        <span>Crown of Ash chơi trên nền tảng nào?</span>
                        <svg class="faq-chevron w-4 h-4 text-[#c8aa6e] shrink-0 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </summary>
                    <p class="mt-3 text-sm text-[#a7b4c4] leading-relaxed">
                        Game được phát triển bằng Unity 6 (2D URP) và phát hành cho PC (Windows) cùng phiên bản chơi trực tiếp trên trình duyệt (WebGL) thông qua nền tảng itch.io.
                    </p>
                </details>

                <details class="faq-item p-5">
                    <summary class="flex items-center justify-between gap-4 font-semibold text-[#f2e8d5] text-[15px]">
                        <span>Chơi trên nhiều máy khác nhau có bị mất file save không?</span>
                        <svg class="faq-chevron w-4 h-4 text-[#c8aa6e] shrink-0 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </summary>
                    <p class="mt-3 text-sm text-[#a7b4c4] leading-relaxed">
                        Không. Dù phát hành trên itch.io, game có hệ thống Cloud Save riêng tự động đồng bộ 3 slot lưu (<code>auto_save</code>, <code>slot_1</code>, <code>slot_2</code>) kèm mốc sao lưu an toàn trước mỗi trận Boss để khôi phục khi cần.
                    </p>
                </details>

                <details class="faq-item p-5">
                    <summary class="flex items-center justify-between gap-4 font-semibold text-[#f2e8d5] text-[15px]">
                        <span>Làm sao để đạt sát thương cao trong Bàn Tiệc Bóng Tối?</span>
                        <svg class="faq-chevron w-4 h-4 text-[#c8aa6e] shrink-0 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </summary>
                    <p class="mt-3 text-sm text-[#a7b4c4] leading-relaxed">
                        Tận dụng đủ 3 lượt đổi bài (Discard) để săn các thế bài 5 lá như <strong>March</strong>, <strong>Horde</strong> hoặc <strong>Marching Horde</strong>. Kết hợp nâng <strong>Tháp Cổ Ngữ</strong> ban ngày để mang nhiều Cổ Ấn như <em>Ember Sigil</em> và <em>Blood Pact</em> cùng lúc.
                    </p>
                </details>

                <details class="faq-item p-5">
                    <summary class="flex items-center justify-between gap-4 font-semibold text-[#f2e8d5] text-[15px]">
                        <span>Các vật phẩm trong Merch Store có giao hàng toàn quốc không?</span>
                        <svg class="faq-chevron w-4 h-4 text-[#c8aa6e] shrink-0 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/></svg>
                    </summary>
                    <p class="mt-3 text-sm text-[#a7b4c4] leading-relaxed">
                        Có. Bạn có thể chọn phiên bản/size trực tiếp tại <a href="{{ route('shop.index') }}" class="text-[#c8aa6e] underline">Cửa hàng Merch</a>, thêm vào giỏ hàng và đặt thử ngay trên trang. Đơn từ 700.000₫ được miễn phí vận chuyển toàn quốc.
                    </p>
                </details>
            </div>
        </div>
    </section>

    <!-- SECTION 9: FOOTER (Final CTA + Credits + Discreet Dev/Admin Link) -->
    <footer class="bg-[#070a0f] border-t border-[#1e2838] py-10">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#79889c]">
            <div class="flex items-center gap-2.5">
                <img src="/images/game/crest-demacia.png" alt="" class="w-4 h-4 object-contain opacity-80" aria-hidden="true">
                <span class="text-[#c8aa6e] font-semibold">Crown of Ash</span>
                <span>•</span>
                <span>Lấy cảm hứng từ Demacia Rising &amp; The Demon's Hand</span>
            </div>
            <div class="flex items-center gap-5">
                <a href="{{ route('shop.index') }}" class="hover:text-[#c8aa6e] transition-colors">Merch Store</a>
                <a href="#faq" class="hover:text-[#f2e8d5] transition-colors">FAQ</a>
                <a href="{{ route('dashboard') }}" class="hover:text-[#a3b1c2] transition-colors">Admin / Dev Console</a>
            </div>
        </div>
    </footer>

    <!-- Image Lightbox Modal -->
    <div id="lightbox" role="dialog" aria-modal="true" class="hidden fixed inset-0 z-50 bg-black/85 flex items-center justify-center p-4" onclick="closeLightbox()">
        <div class="max-w-5xl w-full bg-[#0e141d] border border-[#7c5e2c]" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between px-4 py-2.5 bg-[#141d29] border-b border-[#232f40]">
                <span id="lightbox-caption" class="text-xs text-[#f2e8d5] font-medium"></span>
                <button type="button" aria-label="Đóng ảnh" onclick="closeLightbox()" class="cursor-pointer text-xs text-[#9aa8ba] hover:text-white px-2.5 py-0.5 border border-[#232f40]">Đóng (ESC)</button>
            </div>
            <img id="lightbox-img" src="" alt="" class="w-full max-h-[80vh] object-contain bg-black block">
        </div>
    </div>

    <script>
        const BUILDINGS = @json($buildings);

        function selectBuilding(idx, btn) {
            const b = BUILDINGS[idx];
            if (!b) return;
            document.querySelectorAll('.bldg-btn').forEach(el => {
                el.classList.remove('active');
                el.setAttribute('aria-selected', 'false');
            });
            btn.classList.add('active');
            btn.setAttribute('aria-selected', 'true');

            document.getElementById('bs-img').src = b.img;
            document.getElementById('bs-img').alt = b.vi;
            document.getElementById('bs-id').textContent = b.id;
            document.getElementById('bs-name').textContent = b.vi;
            document.getElementById('bs-desc').textContent = b.desc;
            document.getElementById('bs-lv1').textContent = b.lv1;
            document.getElementById('bs-lv2').textContent = b.lv2;
            document.getElementById('bs-lv3').textContent = b.lv3;
            document.getElementById('bs-tip').textContent = b.tip;
        }

        const MODES = {
            day: {
                img: '/images/game/demacia-map.jpg',
                tag: 'Pha 1 • Xây dựng & Sản xuất',
                title: 'Quản Trị Thành Trì Aurelia',
                desc: 'Mở rộng bản đồ từng vùng đất, đặt 6 công trình vào ô chiến lược và bấm vòng xoay mặt trời để thu hoạch tài nguyên, đẩy tiến độ và tự động lưu đám mây.',
                note: 'Tự động lưu 3 slot Cloud Save qua mỗi lượt chơi.',
            },
            night: {
                img: '/images/game/demons-battle.jpg',
                tag: 'Pha 2 • Đấu bài Roguelike',
                title: 'Bàn Tiệc Bóng Tối',
                desc: 'Ngồi đối diện Kẻ Gác Đền, rút 8 lá bài gỗ 4 chất và dùng 3 lượt đổi bài để ghép tổ hợp Poker uy lực nhất, giành lấy Linh Ấn Bạc và mở khóa Cổ Ấn.',
                note: 'Hỗ trợ 10 tổ hợp bài từ Solo đến Crown of Ash (Royal Flush).',
            },
            battle: {
                img: '/images/game/demacia-keyart.jpg',
                tag: 'Pha 3 • Giao tranh tự động',
                title: 'Chinh Phục Lãnh Thổ (Autobattle)',
                desc: 'Triển khai đội hình Bộ Binh, Cung Thủ và Pháp Sư được cường hóa từ Lò Rèn, Doanh Trại và Cổ Ấn Ash Crown để thanh tẩy các thành trì bị Màn Sương chiếm giữ.',
                note: 'Hệ thống tự tạo Snapshot mốc trước mỗi trận Boss lớn.',
            },
        };

        function selectMode(key, btn) {
            const m = MODES[key];
            if (!m) return;
            document.querySelectorAll('.mode-btn').forEach(el => {
                el.className = 'mode-btn cursor-pointer px-5 py-2.5 text-xs font-semibold bg-[#0a0f16] text-[#93a2b5] border border-[#232f40] hover:text-white';
            });
            btn.className = 'mode-btn cursor-pointer px-5 py-2.5 text-xs font-semibold bg-[#182231] text-[#f2e8d5] border border-[#c8aa6e]';

            document.getElementById('mode-img').src = m.img;
            document.getElementById('mode-img').alt = m.title;
            document.getElementById('mode-tag').textContent = m.tag;
            document.getElementById('mode-title').textContent = m.title;
            document.getElementById('mode-desc').textContent = m.desc;
            document.getElementById('mode-note').textContent = m.note;
        }

        function openLightbox(src, caption) {
            document.getElementById('lightbox-img').src = src;
            document.getElementById('lightbox-img').alt = caption;
            document.getElementById('lightbox-caption').textContent = caption;
            document.getElementById('lightbox').classList.remove('hidden');
        }
        function closeLightbox() {
            document.getElementById('lightbox').classList.add('hidden');
        }
        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') closeLightbox();
        });
    </script>
</body>
</html>
