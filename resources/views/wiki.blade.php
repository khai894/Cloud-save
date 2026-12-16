<!DOCTYPE html>
<html lang="vi" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crown of Ash — Vương Miện Tro Tàn</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Exo+2:wght@600;700;800&family=IBM+Plex+Sans:ital,wght@0,400;0,500;0,600;0,700;1,400&family=JetBrains+Mono:wght@400;500;600&family=Rubik:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Titillium+Web:wght@600;700;900&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --wiki-outer: #05090e;
            --wiki-bg: #0a1626;
            --wiki-inset: #07101c;
            --wiki-elevated: #0e1e33;
            --wiki-hover: #122640;
            --wiki-border: #1c3550;
            --wiki-gold: #c89b3c;
            --wiki-gold-soft: #e3c072;
            --wiki-gold-border: #785a28;
            --wiki-text: #d6dfe9;
            --wiki-heading: #f0e6d2;
            --wiki-muted: #8a9bb0;
        }
        body {
            background-color: var(--wiki-outer);
            color: var(--wiki-text);
            font-family: 'Rubik', 'IBM Plex Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 15px;
            line-height: 1.72;
            -webkit-font-smoothing: antialiased;
        }
        /* Đầu mục từng phần dùng font Titillium Web (Ironhide Games) */
        .font-display, h1, h2 {
            font-family: 'Titillium Web', 'Exo 2', sans-serif;
            letter-spacing: 0.02em;
            text-wrap: balance;
        }
        h2.font-display {
            text-transform: uppercase;
            font-weight: 700;
        }
        .font-mono-num {
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-variant-numeric: tabular-nums;
        }
        p { text-wrap: pretty; }

        .hero-cover {
            background-image:
                linear-gradient(to top, #05090e 0%, rgba(5, 9, 14, 0.72) 38%, rgba(5, 9, 14, 0.28) 75%, rgba(5, 9, 14, 0.45) 100%),
                linear-gradient(to right, rgba(5, 9, 14, 0.85) 0%, rgba(5, 9, 14, 0.32) 55%, rgba(5, 9, 14, 0.16) 100%),
                url('/images/game/crown-of-ash-hero.jpg');
            background-size: cover;
            background-position: center 35%;
        }

        .bldg-tab {
            cursor: pointer;
            border: 1px solid #1c3550;
            background: #07101c;
            transition: border-color 150ms ease, background-color 150ms ease;
        }
        .bldg-tab:hover {
            border-color: #785a28;
            background: #0e1e33;
        }
        .bldg-tab.active {
            border-color: #c89b3c;
            background: #11243c;
        }

        .hand-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13.5px;
            font-variant-numeric: tabular-nums;
        }
        .hand-table th {
            text-align: left;
            padding: 11px 14px;
            border-bottom: 1px solid #785a28;
            color: #e3c072;
            font-weight: 600;
            font-size: 12.5px;
            background: #07101c;
        }
        .hand-table td {
            padding: 11px 14px;
            border-bottom: 1px solid #162b42;
        }
        .hand-table tbody tr:hover { background: #0e1f36; }

        details.faq-row summary { list-style: none; cursor: pointer; }
        details.faq-row summary::-webkit-details-marker { display: none; }
        details.faq-row[open] .faq-plus { transform: rotate(45deg); }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; scroll-behavior: auto !important; }
        }
    </style>
</head>
<body>
    @include('partials.site-header', ['active' => 'home', 'theme' => 'dark', 'containerClass' => 'max-w-6xl mx-auto px-4 sm:px-6'])

    <!-- 1. HERO COVER -->
    <section class="hero-cover border-b border-[#16273b]">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 pt-32 pb-16 md:pt-44 md:pb-20">
            <div class="max-w-2xl">
                <p class="text-xs font-medium text-[#e3c072] tracking-wide mb-3">
                    Chiến thuật xây thành theo lượt &amp; Đấu bài Roguelike trên PC / WebGL
                </p>
                <h1 class="font-display text-4xl sm:text-6xl font-extrabold text-[#f0e6d2] leading-[1.1] tracking-[-0.015em]">
                    Crown of Ash
                </h1>
                <p class="font-display italic text-xl text-[#c89b3c] mt-1.5">
                    Vương Miện Tro Tàn
                </p>
                <p class="mt-5 text-[15.5px] text-[#d6dfe9] leading-relaxed max-w-xl">
                    Ban ngày quy hoạch 6 công trình khôi phục kinh đô Aurelia. Ban đêm ngồi trước mặt bàn gỗ nứt, ghép 8 lá bài cổ ngữ đánh bại Kẻ Gác Đền để giành Linh Ấn Bạc.
                </p>

                <div class="mt-7 flex flex-wrap items-center gap-3">
                    <a href="#buildings" class="cursor-pointer px-5 py-2.5 bg-[#c89b3c] hover:bg-[#e3c072] text-[#07101c] font-semibold text-sm transition-colors">
                        Đọc cẩm nang chơi
                    </a>
                    <a href="#card-hands" class="cursor-pointer px-5 py-2.5 bg-[#07101c]/85 hover:bg-[#11243c] border border-[#785a28] text-[#f0e6d2] font-medium text-sm transition-colors">
                        Tra cứu 10 tổ hợp bài
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- FRAMED HEX-NAVY WIKI CONTENT SHELL ON DEEP BLACK OUTER BACKDROP (Matches LoL Wiki) -->
    <div class="bg-[#05090e] py-6 sm:py-8 px-0 sm:px-6">
        <div class="max-w-6xl mx-auto bg-[#0a1626] border-y sm:border border-[#1c3550] shadow-[0_0_60px_rgba(0,0,0,0.75)]">

    <!-- 2. LORE SECTION (Framed Hextech Navy Canvas) -->
    <section id="lore" class="py-14 md:py-16 px-5 sm:px-8 lg:px-10 border-b border-[#1a3048]">
        <div class="grid md:grid-cols-12 gap-10 items-center">
            <div class="md:col-span-6 space-y-5">
                <div class="text-xs font-semibold text-[#c89b3c] tracking-wide">Biên niên sử Aurelia</div>
                <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#f0e6d2] leading-[1.2]">
                    Một tay dựng thành, một tay lật bài sinh tử
                </h2>
                <p class="text-[#cbd5e1]">
                    Sau khi Màn Sương Hư Không nhấn chìm Aurelia, người thừa kế cuối cùng phải dẫn dắt vùng đất vượt qua hai nhịp chiến thuật nối tiếp nhau: xây dựng và tiến quân ban ngày theo tinh thần <strong class="text-[#f0e6d2]">Demacia Rising</strong>, rồi bước vào những ván bài gỗ đầy tính toán ban đêm theo luật <strong class="text-[#f0e6d2]">The Demon's Hand</strong>.
                </p>
                <blockquote class="pl-4 border-l-2 border-[#c89b3c] font-display italic text-[17px] text-[#e3c072] leading-relaxed">
                    "Tường đá giúp ta sống qua mùa đông, nhưng tám lá bài đêm nay mới quyết định ai còn đứng vững lúc bình minh."
                </blockquote>
                <div class="grid grid-cols-3 gap-6 pt-4 border-t border-[#1c3550] font-mono-num">
                    <div>
                        <div class="text-2xl font-bold text-[#f0e6d2]">6</div>
                        <div class="text-xs text-[#8a9bb0] font-sans">Công trình Lv.1–3</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-[#e3c072]">10</div>
                        <div class="text-xs text-[#8a9bb0] font-sans">Thế bài cổ ngữ</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-[#7fb8e5]">4</div>
                        <div class="text-xs text-[#8a9bb0] font-sans">Cổ Ấn bị động</div>
                    </div>
                </div>
            </div>

            <div class="md:col-span-6">
                <figure class="bg-[#07101c] border border-[#785a28] p-2 shadow-[0_14px_36px_rgba(0,0,0,0.45)]">
                    <img src="/images/game/crown-of-ash-cover.jpg" alt="Vương quốc Aurelia ban ngày và Bàn Tiệc Bóng Tối ban đêm" class="w-full aspect-[16/9] object-cover block cursor-pointer" onclick="openLightbox(this.src, this.alt)">
                    <figcaption class="px-2 pt-2.5 pb-1 text-xs text-[#8a9bb0] flex items-center justify-between">
                        <span>Khu định cư Aurelia (trái) và Kẻ Gác Đền giữa cánh đồng tro (phải)</span>
                        <span class="text-[#7fb8e5]">Phóng to</span>
                    </figcaption>
                </figure>
            </div>
        </div>
    </section>

    <!-- 3. 6 BUILDINGS INTERACTIVE SHOWCASE -->
    <section id="buildings" class="py-14 md:py-16 px-5 sm:px-8 lg:px-10 border-b border-[#1a3048]">
        <div>
            <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-9">
                <div class="max-w-xl">
                    <div class="text-xs font-semibold text-[#c89b3c] mb-1.5">Ban Ngày — Quản trị vương quốc</div>
                    <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#f0e6d2] leading-tight">
                        6 Công Trình, Chiến Lược Vô Tận
                    </h2>
                </div>
                <p class="text-sm text-[#8a9bb0] max-w-sm">
                    Bấm chọn từng công trình để tra cứu sản lượng nâng cấp từ Lv.1 đến Lv.3 và thời điểm xây dựng hiệu quả nhất.
                </p>
            </div>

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

            <div class="grid grid-cols-3 sm:grid-cols-6 gap-2.5 mb-5" role="tablist" aria-label="6 công trình">
                @foreach ($buildings as $idx => $b)
                    <button type="button" role="tab" aria-selected="{{ $idx === 0 ? 'true' : 'false' }}" onclick="selectBuilding({{ $idx }}, this)" class="bldg-tab {{ $idx === 0 ? 'active' : '' }} p-3 flex flex-col items-center text-center gap-1.5">
                        <img src="{{ $b['img'] }}" alt="{{ $b['vi'] }}" class="w-12 h-12 object-contain">
                        <span class="text-xs font-semibold text-[#f0e6d2] leading-tight">{{ $b['vi'] }}</span>
                        <span class="text-[11px] text-[#8a9bb0]">{{ $b['tag'] }}</span>
                    </button>
                @endforeach
            </div>

            <div class="bg-[#07101c] border border-[#785a28] grid md:grid-cols-12 items-center">
                <div class="md:col-span-4 p-8 bg-[#050c15] border-b md:border-b-0 md:border-r border-[#1c3550] flex flex-col items-center justify-center text-center">
                    <img id="bs-img" src="{{ $buildings[0]['img'] }}" alt="{{ $buildings[0]['vi'] }}" class="w-32 h-32 object-contain mb-3">
                    <div id="bs-id" class="font-mono-num text-xs text-[#c89b3c]">{{ $buildings[0]['id'] }}</div>
                    <h3 id="bs-name" class="font-display text-2xl font-bold text-[#f0e6d2] mt-0.5">{{ $buildings[0]['vi'] }}</h3>
                </div>
                <div class="md:col-span-8 p-6 sm:p-8 space-y-5">
                    <p id="bs-desc" class="text-[#d6dfe9]">{{ $buildings[0]['desc'] }}</p>

                    <div class="grid sm:grid-cols-3 gap-3 font-mono-num text-xs">
                        <div class="bg-[#0a1626] border border-[#1c3550] p-3">
                            <div class="text-[#8a9bb0] mb-1">Cấp 1</div>
                            <div id="bs-lv1" class="text-emerald-300 font-semibold text-sm">{{ $buildings[0]['lv1'] }}</div>
                        </div>
                        <div class="bg-[#0a1626] border border-[#1c3550] p-3">
                            <div class="text-[#8a9bb0] mb-1">Cấp 2</div>
                            <div id="bs-lv2" class="text-emerald-300 font-semibold text-sm">{{ $buildings[0]['lv2'] }}</div>
                        </div>
                        <div class="bg-[#0a1626] border border-[#785a28] p-3">
                            <div class="text-[#e3c072] mb-1">Cấp 3 (Tối đa)</div>
                            <div id="bs-lv3" class="text-[#f0e6d2] font-semibold text-sm">{{ $buildings[0]['lv3'] }}</div>
                        </div>
                    </div>

                    <div class="text-xs text-[#cbd5e1] bg-[#0a1626] border-l-2 border-[#c89b3c] px-4 py-2.5">
                        <strong class="text-[#f0e6d2]">Kinh nghiệm chơi:</strong> <span id="bs-tip">{{ $buildings[0]['tip'] }}</span>
                    </div>
                </div>
            </div>

            <!-- 4 Resources Bar -->
            <div class="mt-5 grid grid-cols-2 lg:grid-cols-4 gap-3">
                <div class="bg-[#07101c] border border-[#1c3550] px-4 py-3 flex items-center gap-3">
                    <img src="/images/game/res-wood.png" alt="Gỗ" class="w-8 h-8 object-contain shrink-0">
                    <div>
                        <div class="text-xs font-semibold text-[#f0e6d2]">Gỗ (Wood)</div>
                        <div class="text-xs text-[#8a9bb0] font-mono-num">+5 nền / lượt</div>
                    </div>
                </div>
                <div class="bg-[#07101c] border border-[#1c3550] px-4 py-3 flex items-center gap-3">
                    <img src="/images/game/res-stone.png" alt="Đá" class="w-8 h-8 object-contain shrink-0">
                    <div>
                        <div class="text-xs font-semibold text-[#f0e6d2]">Đá (Stone)</div>
                        <div class="text-xs text-[#8a9bb0] font-mono-num">+3 nền / lượt</div>
                    </div>
                </div>
                <div class="bg-[#07101c] border border-[#1c3550] px-4 py-3 flex items-center gap-3">
                    <img src="/images/game/res-food.png" alt="Lương thực" class="w-8 h-8 object-contain shrink-0">
                    <div>
                        <div class="text-xs font-semibold text-[#f0e6d2]">Lương thực (Food)</div>
                        <div class="text-xs text-[#8a9bb0] font-mono-num">+8 nền / lượt</div>
                    </div>
                </div>
                <div class="bg-[#07101c] border border-[#785a28] px-4 py-3 flex items-center gap-3">
                    <img src="/images/game/res-sigil.png?v=2" alt="Linh Ấn Bạc" class="w-7 h-7 object-contain shrink-0 drop-shadow-[0_0_4px_rgba(255,255,255,0.3)]">
                    <div>
                        <div class="text-xs font-semibold text-[#e3c072]">Linh Ấn Bạc</div>
                        <div class="text-xs text-[#8a9bb0]">Thưởng ải đêm &amp; BXH</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 4. CARD HANDS & SIGILS -->
    <section id="card-hands" class="py-14 md:py-16 px-5 sm:px-8 lg:px-10 border-b border-[#1a3048]">
        <div class="space-y-14">
            <div>
                <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-9">
                    <div class="max-w-xl">
                        <div class="text-xs font-semibold text-[#7fb8e5] mb-1.5">Ban Đêm — Bàn Tiệc Bóng Tối</div>
                        <h2 class="font-display text-3xl sm:text-4xl font-bold text-[#f0e6d2] leading-tight">
                            Bộ Bài 52 Lá &amp; 10 Tổ Hợp Quyết Định
                        </h2>
                    </div>
                    <p class="text-sm text-[#8a9bb0] max-w-sm">
                        Cầm 8 lá trên tay, tối đa 3 lượt đổi bài mỗi vòng để ghép các thế bài mạnh nhất hạ gục Kẻ Gác Đền.
                    </p>
                </div>

                <div class="grid lg:grid-cols-12 gap-7 items-start">
                    <div class="lg:col-span-5 space-y-4">
                        <figure class="bg-[#07101c] border border-[#1c3550]">
                            <img src="/images/game/demons-battle.jpg" alt="Màn hình đấu bài 8 lá" class="w-full aspect-[16/10] object-cover block cursor-pointer" onclick="openLightbox(this.src, this.alt)">
                            <figcaption class="px-3.5 py-2 text-xs text-[#8a9bb0] border-t border-[#162b42]">
                                Bàn đấu 8 lá gỗ khắc cổ ngữ — bấm vào ảnh để phóng to.
                            </figcaption>
                        </figure>

                        <div class="grid grid-cols-4 gap-2.5">
                            <div class="bg-[#07101c] border border-[#1c3550] p-3 text-center">
                                <img src="/images/game/suit-sun.png" alt="Mặt Trời" class="w-8 h-8 mx-auto object-contain mb-1.5">
                                <div class="text-xs font-semibold text-[#f0e6d2]">Mặt Trời</div>
                            </div>
                            <div class="bg-[#07101c] border border-[#1c3550] p-3 text-center">
                                <img src="/images/game/suit-stone.png" alt="Đá Cổ" class="w-8 h-8 mx-auto object-contain mb-1.5">
                                <div class="text-xs font-semibold text-[#f0e6d2]">Đá Cổ</div>
                            </div>
                            <div class="bg-[#07101c] border border-[#1c3550] p-3 text-center">
                                <img src="/images/game/suit-moon.png" alt="Mặt Trăng" class="w-8 h-8 mx-auto object-contain mb-1.5">
                                <div class="text-xs font-semibold text-[#f0e6d2]">Mặt Trăng</div>
                            </div>
                            <div class="bg-[#07101c] border border-[#1c3550] p-3 text-center">
                                <img src="/images/game/suit-fire.png" alt="Ngọn Lửa" class="w-8 h-8 mx-auto object-contain mb-1.5">
                                <div class="text-xs font-semibold text-[#f0e6d2]">Ngọn Lửa</div>
                            </div>
                        </div>
                    </div>

                    <div class="lg:col-span-7 bg-[#07101c] border border-[#1c3550] overflow-x-auto">
                        <table class="hand-table">
                            <thead>
                                <tr>
                                    <th style="width: 36px;">#</th>
                                    <th>Tổ hợp bài</th>
                                    <th>Điều kiện ghép</th>
                                    <th style="text-align: right;">Sát thương gốc</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr><td class="font-mono-num text-[#7c90a8]">1</td><td class="font-semibold text-[#f0e6d2]">Solo</td><td>1 lá cao nhất</td><td class="text-right font-mono-num">10 + lá</td></tr>
                                <tr><td class="font-mono-num text-[#7c90a8]">2</td><td class="font-semibold text-[#f0e6d2]">Dyad</td><td>2 lá cùng số (Đôi)</td><td class="text-right font-mono-num">25 + lá</td></tr>
                                <tr><td class="font-mono-num text-[#7c90a8]">3</td><td class="font-semibold text-[#f0e6d2]">Dyad Set</td><td>2 bộ Đôi khác nhau</td><td class="text-right font-mono-num">45 + lá</td></tr>
                                <tr><td class="font-mono-num text-[#7c90a8]">4</td><td class="font-semibold text-[#f0e6d2]">Triad</td><td>3 lá cùng số (Sám)</td><td class="text-right font-mono-num">70 + lá</td></tr>
                                <tr><td class="font-mono-num text-[#7c90a8]">5</td><td class="font-semibold text-[#f0e6d2]">March</td><td>5 lá liên tiếp (Sảnh)</td><td class="text-right font-mono-num text-[#7fb8e5]">110 + lá</td></tr>
                                <tr><td class="font-mono-num text-[#7c90a8]">6</td><td class="font-semibold text-[#f0e6d2]">Horde</td><td>5 lá cùng 1 chất (Thùng)</td><td class="text-right font-mono-num text-[#7fb8e5]">130 + lá</td></tr>
                                <tr><td class="font-mono-num text-[#7c90a8]">7</td><td class="font-semibold text-[#f0e6d2]">Grand Warhost</td><td>3 lá + 2 lá (Cù Lũ)</td><td class="text-right font-mono-num text-[#e3c072]">175 + lá</td></tr>
                                <tr><td class="font-mono-num text-[#7c90a8]">8</td><td class="font-semibold text-[#f0e6d2]">Tetrad</td><td>4 lá cùng số (Tứ Quý)</td><td class="text-right font-mono-num text-[#e3c072]">240 + lá</td></tr>
                                <tr><td class="font-mono-num text-[#7c90a8]">9</td><td class="font-semibold text-[#f0e6d2]">Marching Horde</td><td>5 lá liên tiếp cùng chất</td><td class="text-right font-mono-num text-rose-300 font-semibold">360 + lá</td></tr>
                                <tr><td class="font-mono-num text-[#e3c072]">10</td><td class="font-semibold text-[#e3c072]">Crown of Ash</td><td>Thùng Phá Sảnh Hoàng Gia</td><td class="text-right font-mono-num text-rose-300 font-bold">600 + lá</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Sigils -->
            <div id="sigils" class="pt-10 border-t border-[#1c3550]">
                <div class="grid lg:grid-cols-12 gap-8 items-center">
                    <div class="lg:col-span-5 space-y-3">
                        <div class="text-xs font-semibold text-[#c89b3c]">Cổ Ấn Bị Động (Sigils)</div>
                        <h2 class="font-display text-3xl font-bold text-[#f0e6d2]">Thay Đổi Luật Chơi Mỗi Đêm</h2>
                        <p class="text-sm text-[#8a9bb0]">
                            Nâng cấp Tháp Cổ Ngữ ban ngày để mang tối đa 4 Cổ Ấn đồng thời trong khay, tạo thành những combo cộng dồn sát thương mạnh mẽ.
                        </p>
                        <figure class="bg-[#07101c] border border-[#785a28] p-1.5 mt-4">
                            <img src="/images/game/demons-sigil-shop.jpg" alt="Khay gắn Cổ Ấn" class="w-full aspect-[16/10] object-cover block cursor-pointer" onclick="openLightbox(this.src, this.alt)">
                        </figure>
                    </div>
                    <div class="lg:col-span-7 grid sm:grid-cols-2 gap-4">
                        <div class="bg-[#07101c] border border-[#1c3550] p-5">
                            <h3 class="font-display text-lg font-bold text-[#e3c072]">Ember Sigil</h3>
                            <p class="text-sm text-[#cbd5e1] mt-2">Tăng <strong class="text-[#f0e6d2]">+35% sát thương</strong> cho các thế bài thuộc chất Lửa và thưởng thêm Gỗ khi kết thúc đêm.</p>
                        </div>
                        <div class="bg-[#07101c] border border-[#1c3550] p-5">
                            <h3 class="font-display text-lg font-bold text-rose-300">Blood Pact</h3>
                            <p class="text-sm text-[#cbd5e1] mt-2">Hy sinh 5 máu để nhận thêm <strong class="text-[#f0e6d2]">+1 lượt đổi bài</strong> mỗi vòng — rất mạnh khi săn sảnh đồng chất.</p>
                        </div>
                        <div class="bg-[#07101c] border border-[#1c3550] p-5">
                            <h3 class="font-display text-lg font-bold text-[#f0e6d2]">Ash Crown</h3>
                            <p class="text-sm text-[#cbd5e1] mt-2">Mỗi trận thắng liên tiếp tăng <strong class="text-[#f0e6d2]">+15% sức đánh</strong> cho toàn bộ quân đội chinh phạt ban ngày.</p>
                        </div>
                        <div class="bg-[#07101c] border border-[#1c3550] p-5">
                            <h3 class="font-display text-lg font-bold text-[#7fb8e5]">Void Ward</h3>
                            <p class="text-sm text-[#cbd5e1] mt-2">Giảm <strong class="text-[#f0e6d2]">25% sát thương</strong> nhận vào và bảo vệ công trình khỏi các sự kiện xấu ngẫu nhiên.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- 5. MODES & GALLERY -->
    <section id="modes" class="py-14 md:py-16 px-5 sm:px-8 lg:px-10 border-b border-[#1a3048]">
        <div class="space-y-12">
            <div>
                <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-6">
                    <div>
                        <div class="text-xs font-semibold text-[#c89b3c] mb-1">Nhịp độ chiến dịch</div>
                        <h2 class="font-display text-3xl font-bold text-[#f0e6d2]">Ba Giai Đoạn Chinh Phục</h2>
                    </div>
                    <div class="flex flex-wrap gap-2" role="tablist">
                        <button type="button" onclick="selectMode('day', this)" class="mode-btn cursor-pointer px-4 py-2 text-xs font-semibold bg-[#11243c] text-[#f0e6d2] border border-[#c89b3c]">1. Ban Ngày</button>
                        <button type="button" onclick="selectMode('night', this)" class="mode-btn cursor-pointer px-4 py-2 text-xs font-semibold bg-[#07101c] text-[#8a9bb0] border border-[#1c3550] hover:text-white">2. Ban Đêm</button>
                        <button type="button" onclick="selectMode('battle', this)" class="mode-btn cursor-pointer px-4 py-2 text-xs font-semibold bg-[#07101c] text-[#8a9bb0] border border-[#1c3550] hover:text-white">3. Autobattle</button>
                    </div>
                </div>

                <div class="bg-[#07101c] border border-[#1c3550] grid md:grid-cols-12 items-center">
                    <div class="md:col-span-7">
                        <img id="mode-img" src="/images/game/demacia-map.jpg" alt="Giai đoạn Ban Ngày" class="w-full h-72 sm:h-80 object-cover block cursor-pointer" onclick="openLightbox(this.src, this.alt)">
                    </div>
                    <div class="md:col-span-5 p-6 sm:p-8 space-y-4">
                        <div id="mode-tag" class="text-xs font-semibold text-[#c89b3c]">Pha 1 • Xây dựng &amp; Sản xuất</div>
                        <h3 id="mode-title" class="font-display text-2xl font-bold text-[#f0e6d2]">Quản Trị Thành Trì Aurelia</h3>
                        <p id="mode-desc" class="text-sm text-[#cbd5e1] leading-relaxed">
                            Mở rộng bản đồ từng vùng đất, đặt 6 công trình vào ô chiến lược và bấm vòng xoay mặt trời để thu hoạch tài nguyên, đẩy tiến độ và tự động lưu đám mây.
                        </p>
                        <div class="flex items-center gap-3 pt-3 border-t border-[#1c3550]">
                            <img src="/images/game/demacia-ui.png" alt="Vòng xoay lượt" class="w-10 h-10 object-contain">
                            <span id="mode-note" class="text-xs text-[#8a9bb0]">Tự động lưu tiến độ chiến dịch qua mỗi lượt chơi.</span>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <div class="flex items-baseline justify-between mb-4">
                    <h3 class="font-display text-xl font-bold text-[#f0e6d2]">Thư viện hình ảnh trong game</h3>
                    <span class="text-xs text-[#7fb8e5]">Bấm ảnh để phóng to</span>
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
                        <figure class="bg-[#07101c] border border-[#1c3550] hover:border-[#785a28] transition-colors">
                            <img src="{{ $src }}" alt="{{ $caption }}" loading="lazy" class="w-full h-40 object-cover block cursor-pointer" onclick="openLightbox('{{ $src }}', '{{ addslashes($caption) }}')">
                            <figcaption class="px-3 py-2 text-xs text-[#7fb8e5]">{{ $caption }}</figcaption>
                        </figure>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <!-- 6. LEADERBOARD -->
    <section id="leaderboard" class="py-14 md:py-16 px-5 sm:px-8 lg:px-10 border-b border-[#1a3048]">
        <div>
            <div>
                <div class="flex flex-wrap items-end justify-between gap-3 mb-5">
                    <div>
                        <div class="text-xs font-semibold text-[#c89b3c] mb-1">Xếp hạng cộng đồng</div>
                        <h2 class="font-display text-3xl font-bold text-[#f0e6d2]">Bảng Xếp Hạng</h2>
                    </div>
                    <span class="text-xs text-[#8a9bb0]">Cập nhật trực tiếp theo Linh Ấn Bạc &amp; Lượt sinh tồn</span>
                </div>
                <div class="bg-[#07101c] border border-[#785a28] overflow-x-auto">
                    <table class="hand-table">
                        <thead>
                            <tr>
                                <th style="width: 84px;">Hạng</th>
                                <th>Người chơi</th>
                                <th>Linh Ấn Bạc</th>
                                <th style="text-align: right;">Lượt cao nhất</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($leaderboard as $row)
                                @php
                                    $rankCls = match($row['rank']) {
                                        1 => 'text-[#f5c542]',
                                        2 => 'text-[#e4e4e7]',
                                        3 => 'text-[#d99b66]',
                                        default => 'text-[#7c90a8]',
                                    };
                                @endphp
                                <tr>
                                    <td class="font-mono-num font-bold {{ $rankCls }}">#{{ $row['rank'] }}</td>
                                    <td class="font-semibold text-[#f0e6d2]">{{ $row['player_name'] }}</td>
                                    <td class="font-mono-num font-semibold text-[#e3c072]">
                                        <span class="inline-flex items-center gap-2">
                                            <img src="/images/game/res-sigil.png?v=2" alt="" class="w-5 h-5 object-contain drop-shadow-[0_0_4px_rgba(255,255,255,0.4)]" aria-hidden="true">
                                            <span>{{ $row['silver_sigil'] }}</span>
                                        </span>
                                    </td>
                                    <td class="text-right font-mono-num text-[#cbd5e1]">Lượt {{ $row['turn_number'] }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center text-[#8a9bb0] py-8">
                                        Chưa có người chơi nào ghi danh lên Bảng Xếp Hạng mùa này.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- 7. FAQ -->
    <section id="faq" class="py-14 md:py-16 px-5 sm:px-8 lg:px-10">
        <div class="max-w-4xl">
            <div class="mb-8">
                <div class="text-xs font-semibold text-[#c89b3c] mb-1">Giải đáp nhanh</div>
                <h2 class="font-display text-3xl font-bold text-[#f0e6d2]">Câu Hỏi Thường Gặp (FAQ)</h2>
            </div>

            <div class="border-t border-[#1c3550] divide-y divide-[#1c3550]">
                <details class="faq-row py-5" open>
                    <summary class="flex items-center justify-between gap-4 font-semibold text-[#f0e6d2] text-[15.5px]">
                        <span>Crown of Ash chơi trên nền tảng nào?</span>
                        <span class="faq-plus font-mono-num text-lg text-[#c89b3c] transition-transform">+</span>
                    </summary>
                    <p class="mt-3 text-sm text-[#cbd5e1] max-w-2xl leading-relaxed">
                        Game được phát triển bằng Unity 6 (2D URP), phát hành cho PC (Windows) và bản chơi trực tiếp trên trình duyệt (WebGL) qua itch.io.
                    </p>
                </details>
                <details class="faq-row py-5">
                    <summary class="flex items-center justify-between gap-4 font-semibold text-[#f0e6d2] text-[15.5px]">
                        <span>Đổi máy tính có bị mất tiến độ lưu game không?</span>
                        <span class="faq-plus font-mono-num text-lg text-[#c89b3c] transition-transform">+</span>
                    </summary>
                    <p class="mt-3 text-sm text-[#cbd5e1] max-w-2xl leading-relaxed">
                        Không. Tiến độ chiến dịch được đồng bộ tự động theo tài khoản chơi game, hỗ trợ nhiều ô lưu và tự sao lưu trước mỗi trận Boss.
                    </p>
                </details>
                <details class="faq-row py-5">
                    <summary class="flex items-center justify-between gap-4 font-semibold text-[#f0e6d2] text-[15.5px]">
                        <span>Đặt mua Merch thanh toán bằng cách nào?</span>
                        <span class="faq-plus font-mono-num text-lg text-[#c89b3c] transition-transform">+</span>
                    </summary>
                    <p class="mt-3 text-sm text-[#cbd5e1] max-w-2xl leading-relaxed">
                        Hỗ trợ quét mã chuyển khoản VietQR tự động xác nhận qua SePay trong vài giây. Xem toàn bộ sản phẩm tại <a href="{{ route('shop.index') }}" class="text-[#7fb8e5] hover:text-[#e3c072] underline">Cửa hàng Merch</a>.
                    </p>
                </details>
            </div>
        </div>
    </section>

        </div>
    </div>

    <!-- Footer (Deep Abyssal Wiki Strip) -->
    <footer class="bg-[#05090e] border-t border-[#16273b] py-8">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-[#8a9bb0]">
            <div class="flex items-center gap-2.5">
                <img src="/images/game/crest-demacia.png" alt="" class="w-4 h-4 object-contain opacity-85" aria-hidden="true">
                <span class="text-[#e3c072] font-semibold">Crown of Ash</span>
                <span>•</span>
                <span>Lấy cảm hứng từ Demacia Rising &amp; The Demon's Hand</span>
            </div>
            <div class="flex items-center gap-5">
                <a href="{{ route('shop.index') }}" class="hover:text-[#e3c072] transition-colors">Shop</a>
                <a href="#faq" class="hover:text-[#f0e6d2] transition-colors">FAQ</a>
            </div>
        </div>
    </footer>

    <!-- Lightbox Modal -->
    <div id="lightbox" role="dialog" aria-modal="true" class="hidden fixed inset-0 z-50 bg-black/85 flex items-center justify-center p-4" onclick="closeLightbox()">
        <div class="max-w-5xl w-full bg-[#07101c] border border-[#785a28]" onclick="event.stopPropagation()">
            <div class="flex items-center justify-between px-4 py-2.5 bg-[#0a1626] border-b border-[#1c3550]">
                <span id="lightbox-caption" class="text-xs text-[#f0e6d2] font-medium"></span>
                <button type="button" onclick="closeLightbox()" class="cursor-pointer text-xs text-[#8a9bb0] hover:text-white px-2.5 py-0.5 border border-[#1c3550]">Đóng (ESC)</button>
            </div>
            <img id="lightbox-img" src="" alt="" class="w-full max-h-[80vh] object-contain bg-[#040a12] block">
        </div>
    </div>

    <script>
        const BUILDINGS = @json($buildings);
        function selectBuilding(idx, btn) {
            const b = BUILDINGS[idx];
            if (!b) return;
            document.querySelectorAll('.bldg-tab').forEach(el => {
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
                note: 'Tự động lưu tiến độ chiến dịch qua mỗi lượt chơi.',
            },
            night: {
                img: '/images/game/demons-battle.jpg',
                tag: 'Pha 2 • Đấu bài Roguelike',
                title: 'Bàn Tiệc Bóng Tối',
                desc: 'Ngồi đối diện Kẻ Gác Đền, rút 8 lá bài gỗ 4 chất và dùng 3 lượt đổi bài để ghép tổ hợp Poker uy lực nhất, giành lấy Linh Ấn Bạc và mở khóa Cổ Ấn.',
                note: 'Hỗ trợ 10 tổ hợp bài từ Solo đến Crown of Ash.',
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
                el.className = 'mode-btn cursor-pointer px-4 py-2 text-xs font-semibold bg-[#07101c] text-[#8a9bb0] border border-[#1c3550] hover:text-white';
            });
            btn.className = 'mode-btn cursor-pointer px-4 py-2 text-xs font-semibold bg-[#11243c] text-[#f0e6d2] border border-[#c89b3c]';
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
        document.addEventListener('keydown', e => { if (e.key === 'Escape') closeLightbox(); });
    </script>
</body>
</html>
