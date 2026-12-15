<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Cloud Save Console | Crown of Ash</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root {
            --bg-canvas: #090d12;
            --bg-panel: #10161f;
            --bg-elevated: #151d29;
            --border-line: #243041;
            --border-gold: #785a28;
            --gold: #c8aa6e;
            --gold-bright: #f0e6d2;
            --text-main: #d8e0ea;
            --text-muted: #93a1b3;
        }
        body {
            background-color: var(--bg-canvas);
            color: var(--text-main);
            font-family: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 14px;
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
            text-rendering: optimizeLegibility;
        }
        .font-serif-wiki {
            font-family: 'Playfair Display', Georgia, serif;
            text-wrap: balance;
        }
        .font-mono-ops {
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-variant-numeric: tabular-nums;
        }

        .ops-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            font-variant-numeric: tabular-nums;
        }
        .ops-table th {
            background: #141c28;
            color: #9aa8ba;
            font-family: 'JetBrains Mono', monospace;
            font-size: 11.5px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid var(--border-line);
            padding: 9px 12px;
            text-align: left;
        }
        .ops-table td {
            border-bottom: 1px solid #1a2331;
            padding: 9px 12px;
            vertical-align: middle;
        }
        .ops-table tbody tr:hover {
            background: #151e2b;
        }

        .console-banner {
            background-image:
                linear-gradient(to right, rgba(9, 13, 18, 0.94) 0%, rgba(9, 13, 18, 0.78) 55%, rgba(9, 13, 18, 0.92) 100%),
                url('/images/game/crown-of-ash-hero.jpg');
            background-size: cover;
            background-position: center 40%;
        }

        .sim-row {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 7px 10px;
            border-bottom: 1px solid #1a2331;
            background: transparent;
            text-align: left;
            cursor: pointer;
            transition: background-color 140ms ease, border-color 140ms ease;
        }
        .sim-row:hover {
            background: #17202e;
        }
        .sim-row.active-sim {
            background: #1a2434;
            border-left: 2px solid #c8aa6e;
            padding-left: 8px;
        }
        .sim-row:focus-visible {
            outline: 2px solid #c8aa6e;
            outline-offset: -2px;
        }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; }
        }
    </style>
</head>
<body>
    <!-- Top Global Bar (Matches Wiki) -->
    <header class="sticky top-0 z-40 bg-[#0b0f15]/95 border-b border-[#232d3c] backdrop-blur-sm">
        <div class="max-w-[1360px] mx-auto px-4 h-12 flex items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <a href="{{ route('home') }}" class="flex items-center gap-2 text-[#f0e6d2] hover:text-[#c8aa6e] transition-colors">
                    <img src="/images/game/crest-demacia.png" alt="" class="w-5 h-5 object-contain" aria-hidden="true">
                    <span class="font-serif-wiki font-bold text-sm tracking-wider uppercase">Crown of Ash</span>
                    <img src="/images/game/crest-noxus.png" alt="" class="w-5 h-5 object-contain opacity-85" aria-hidden="true">
                </a>
                <span class="text-[#39485e]">/</span>
                <span class="font-mono-ops text-xs text-[#c8aa6e]">cloud-save-console</span>
            </div>

            <div class="flex items-center gap-2.5">
                <button type="button" onclick="refreshState()" class="cursor-pointer px-3 py-1 bg-[#141c28] hover:bg-[#1c2738] border border-[#2a374b] text-[#d4dce6] text-xs font-mono-ops transition-colors">
                    Refresh
                </button>
                <a href="{{ route('home') }}" class="px-3 py-1 bg-[#141c28] hover:bg-[#1c2738] border border-[#785a28] text-[#f0e6d2] text-xs transition-colors">
                    ← Về Wiki Game
                </a>
            </div>
        </div>
    </header>

    <!-- Compact Atmospheric Console Header + KPI Strip -->
    <div class="console-banner border-b border-[#243041]">
        <div class="max-w-[1360px] mx-auto px-4 py-5 flex flex-col lg:flex-row lg:items-end justify-between gap-4">
            <div>
                <div class="flex items-center gap-2 text-[11px] font-mono-ops text-[#c8aa6e] uppercase tracking-wider mb-1">
                    <span class="w-2 h-2 bg-emerald-400 inline-block"></span>
                    Live Operations Workbench • Laravel + MySQL + Redis + R2/Local
                </div>
                <h1 class="font-serif-wiki text-2xl sm:text-3xl font-bold text-[#f0e6d2] tracking-wide">
                    Cloud Save &amp; Anti-Tamper Console
                </h1>
            </div>

            <!-- Horizontal Divided KPI Strip (No bubbly cards) -->
            <div class="grid grid-cols-2 sm:grid-cols-4 bg-[#0d1219]/90 border border-[#2b3749] divide-y sm:divide-y-0 sm:divide-x divide-[#243041] text-xs">
                <div class="px-4 py-2.5">
                    <div class="text-[10.5px] uppercase tracking-wider text-[#8c99aa]">Save Slots</div>
                    <div class="mt-0.5 font-mono-ops text-lg font-semibold text-white">
                        <span id="stat-saves">{{ $stats['total_saves'] }}</span>
                        <span id="stat-size" class="text-[11px] font-normal text-[#c8aa6e] ml-1">{{ $stats['total_size_kb'] }} KB</span>
                    </div>
                </div>
                <div class="px-4 py-2.5">
                    <div class="text-[10.5px] uppercase tracking-wider text-[#8c99aa]">Snapshots</div>
                    <div id="stat-snapshots" class="mt-0.5 font-mono-ops text-lg font-semibold text-sky-300">{{ $stats['total_snapshots'] }}</div>
                </div>
                <div class="px-4 py-2.5">
                    <div class="text-[10.5px] uppercase tracking-wider text-[#8c99aa]">Hack Blocked</div>
                    <div id="stat-tamper" class="mt-0.5 font-mono-ops text-lg font-semibold text-rose-400">{{ $stats['total_tamper'] }}</div>
                </div>
                <div class="px-4 py-2.5">
                    <div class="text-[10.5px] uppercase tracking-wider text-[#8c99aa]">409 / Force</div>
                    <div class="mt-0.5 font-mono-ops text-lg font-semibold text-amber-300">
                        <span id="stat-conflicts">{{ $stats['total_conflicts'] }}</span>
                        <span class="text-xs font-normal text-[#8c99aa]">/ <span id="stat-force" class="text-[#d4dce6]">{{ $stats['total_force_overwrites'] }}</span></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <main class="max-w-[1360px] mx-auto px-4 py-6 space-y-6">
        <!-- WORKBENCH 1: Split-Pane API Simulator (10 Scenarios) -->
        <section class="bg-[#10161f] border border-[#243041]">
            <div class="px-4 py-2.5 bg-[#141c28] border-b border-[#243041] flex flex-wrap items-center justify-between gap-2">
                <div class="flex items-center gap-2.5">
                    <span class="font-semibold text-[#f0e6d2] text-sm">API Simulator Workbench</span>
                    <span class="font-mono-ops text-[11px] text-[#8c99aa]">POST /api/saves/auto_save</span>
                </div>
                <span class="font-mono-ops text-[11px] text-[#c8aa6e]">HMAC-SHA256 Signed • Demo User: player@test.com</span>
            </div>

            <div class="grid lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-[#243041]">
                <!-- Left: Grouped Scenario List (Clean DevTools Style) -->
                <div class="lg:col-span-5 bg-[#0e131b]">
                    <div class="px-3 py-2 bg-[#121924] border-b border-[#1f2938] text-xs font-semibold text-[#c8aa6e]">
                        Lưu &amp; Idempotency
                    </div>
                    <button type="button" onclick="runSim('valid_save', this)" class="sim-row">
                        <span class="text-[#e6ecf2]">1. Gửi Save hợp lệ (Turn +1, Wood +10)</span>
                        <span class="font-mono-ops text-[11px] text-emerald-400">200</span>
                    </button>
                    <button type="button" onclick="runSim('replay_recent', this)" class="sim-row">
                        <span class="text-[#e6ecf2]">2. Replay trong 60s (cùng Idempotency-Key)</span>
                        <span class="font-mono-ops text-[11px] text-sky-400">200 Replay</span>
                    </button>

                    <div class="px-3 py-2 bg-[#121924] border-y border-[#1f2938] text-xs font-semibold text-rose-300">
                        Chống Gian Lận (HMAC &amp; Sanity)
                    </div>
                    <button type="button" onclick="runSim('invalid_hmac', this)" class="sim-row">
                        <span class="text-[#e6ecf2]">3. Sửa 1 byte raw body sau khi ký HMAC</span>
                        <span class="font-mono-ops text-[11px] text-rose-400">403 HMAC</span>
                    </button>
                    <button type="button" onclick="runSim('replay_old', this)" class="sim-row">
                        <span class="text-[#e6ecf2]">4. Replay Attack với timestamp cũ 5 phút</span>
                        <span class="font-mono-ops text-[11px] text-rose-400">403 Replay</span>
                    </button>
                    <button type="button" onclick="runSim('hack_resource', this)" class="sim-row">
                        <span class="text-[#e6ecf2]">5. Ký hợp lệ nhưng hack wood = 99,999</span>
                        <span class="font-mono-ops text-[11px] text-rose-400">403 Sanity</span>
                    </button>
                    <button type="button" onclick="runSim('turn_regression', this)" class="sim-row">
                        <span class="text-[#e6ecf2]">6. Lùi lượt (turn_number nhỏ hơn server)</span>
                        <span class="font-mono-ops text-[11px] text-rose-400">403 R1</span>
                    </button>

                    <div class="px-3 py-2 bg-[#121924] border-y border-[#1f2938] text-xs font-semibold text-amber-300">
                        Xung Đột, Giới Hạn &amp; Khôi Phục
                    </div>
                    <button type="button" onclick="runSim('parallel_conflict', this)" class="sim-row">
                        <span class="text-[#e6ecf2]">7. 2 máy lưu song song cùng base_version</span>
                        <span class="font-mono-ops text-[11px] text-amber-300">200 + 409</span>
                    </button>
                    <button type="button" onclick="runSim('force_overwrite', this)" class="sim-row">
                        <span class="text-[#e6ecf2]">8. Force Overwrite (tự tạo Snapshot bản cũ)</span>
                        <span class="font-mono-ops text-[11px] text-amber-300">200 Audit</span>
                    </button>
                    <button type="button" onclick="runSim('spam_429', this)" class="sim-row">
                        <span class="text-[#e6ecf2]">9. Bắn liên tiếp 12 request (Rate Limiter)</span>
                        <span class="font-mono-ops text-[11px] text-purple-300">429</span>
                    </button>
                    <button type="button" onclick="runSim('rollback', this)" class="sim-row border-b-0">
                        <span class="text-[#e6ecf2]">10. Rollback về Snapshot (tạo version mới)</span>
                        <span class="font-mono-ops text-[11px] text-sky-400">200 Ver+1</span>
                    </button>
                </div>

                <!-- Right: Live HTTP Telemetry Pane -->
                <div class="lg:col-span-7 bg-[#0b0f15] flex flex-col">
                    <div class="px-4 py-2 bg-[#111722] border-b border-[#1f2938] flex flex-wrap items-center justify-between gap-2 text-xs font-mono-ops">
                        <div class="flex items-center gap-3">
                            <span id="sim-status" class="px-2 py-0.5 bg-[#1a2331] text-[#9aa8ba]">IDLE</span>
                            <span id="sim-duration" class="text-[#8c99aa]"></span>
                            <span id="sim-replay-badge" class="hidden px-2 py-0.5 bg-sky-950 text-sky-300 border border-sky-800">Idempotent-Replay: true</span>
                        </div>
                        <span id="sim-action-name" class="text-[#7c8a9d]">Chọn một kịch bản ở cột trái</span>
                    </div>

                    <div id="sim-req-box" class="hidden px-4 py-2.5 bg-[#0e131b] border-b border-[#1f2938] font-mono-ops text-[11.5px] text-[#9aa8ba] overflow-x-auto"></div>

                    <pre id="sim-output" class="p-4 font-mono-ops text-xs text-[#d4dce6] overflow-auto flex-1 min-h-[290px] max-h-[380px] leading-relaxed">// Kết quả JSON trực tiếp từ Laravel API sẽ hiển thị tại đây.
// Bấm kịch bản #1 trước để tạo bản save mẫu, sau đó thử #2 → #10.</pre>

                    <div id="sim-tamper-note" class="hidden px-4 py-2 bg-[#1e1217] border-t border-rose-900/60 font-mono-ops text-[11.5px] text-rose-200"></div>
                </div>
            </div>
        </section>

        <!-- WORKBENCH 2: Cloud Save Inspector & Redis Leaderboard -->
        <section class="grid lg:grid-cols-12 gap-6 items-start">
            <!-- Cloud Save Inspector (8 cols) -->
            <div class="lg:col-span-8 bg-[#10161f] border border-[#243041]">
                <div class="px-4 py-2.5 bg-[#141c28] border-b border-[#243041] flex items-center justify-between">
                    <span class="font-semibold text-[#f0e6d2] text-sm">Cloud Save Inspector</span>
                    <span class="text-xs text-[#8c99aa]">Giải nén `.json.gz`, xem vật phẩm game &amp; Rollback Snapshot</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="ops-table">
                        <thead>
                            <tr>
                                <th>Player</th>
                                <th>Slot</th>
                                <th>Ver</th>
                                <th>Turn</th>
                                <th>Size</th>
                                <th>SHA-256</th>
                                <th>Updated</th>
                                <th class="text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody id="saves-tbody">
                            @forelse ($saves as $save)
                                <tr>
                                    <td class="text-white font-medium">{{ $save->user->name ?? 'User #' . $save->user_id }}</td>
                                    <td class="font-mono-ops text-[#c8aa6e]">{{ $save->slot_name }}</td>
                                    <td class="font-mono-ops">v{{ $save->version }}</td>
                                    <td class="font-mono-ops">{{ $save->turn_number }}</td>
                                    <td class="font-mono-ops text-[#9aa8ba]">{{ $save->file_size }} B</td>
                                    <td class="font-mono-ops text-[#7c8a9d]">{{ substr($save->checksum, 0, 10) }}…</td>
                                    <td class="font-mono-ops text-[#7c8a9d]">{{ $save->updated_at?->format('H:i:s d/m') }}</td>
                                    <td class="text-right">
                                        <button type="button" onclick="inspectSave({{ $save->id }})" class="cursor-pointer px-2.5 py-1 bg-[#182231] hover:bg-[#233247] border border-[#2f3e54] text-sky-300 text-xs font-mono-ops transition-colors">
                                            Inspect ({{ $save->snapshots_count }})
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="py-6 text-center text-[#8c99aa]">Chưa có bản save nào. Chạy kịch bản #1 ở trên để tạo save đầu tiên.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Redis Leaderboard (4 cols) -->
            <div class="lg:col-span-4 bg-[#10161f] border border-[#243041]">
                <div class="px-4 py-2.5 bg-[#141c28] border-b border-[#243041] flex items-center justify-between">
                    <span class="font-semibold text-[#f0e6d2] text-sm">Bảng Xếp Hạng (Redis ZSET)</span>
                    <img src="/images/game/res-sigil.png" alt="Silver Sigil" class="w-4 h-4 object-contain">
                </div>
                <div id="leaderboard-list" class="divide-y divide-[#1a2331]">
                    @forelse ($leaderboard as $row)
                        <div class="px-4 py-2.5 flex items-center justify-between text-xs hover:bg-[#151e2b]">
                            <div class="flex items-center gap-2.5">
                                <span class="font-mono-ops w-6 {{ $row['rank'] === 1 ? 'text-[#c8aa6e] font-bold' : 'text-[#8c99aa]' }}">#{{ $row['rank'] }}</span>
                                <span class="text-white font-medium">{{ $row['player_name'] }}</span>
                            </div>
                            <div class="flex items-center gap-1.5 font-mono-ops text-[#d4dce6]">
                                <img src="/images/game/res-sigil.png" alt="" class="w-3.5 h-3.5 object-contain" aria-hidden="true">
                                <span>{{ $row['silver_sigil'] }}</span>
                                <span class="text-[#64748b]">•</span>
                                <span class="text-[#9aa8ba]">T{{ $row['turn_number'] }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="px-4 py-6 text-center text-xs text-[#8c99aa]">Chưa có dữ liệu xếp hạng trong Redis.</div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- WORKBENCH 3: Tamper & Audit Logs -->
        <section class="bg-[#10161f] border border-[#243041]">
            <div class="px-4 py-2.5 bg-[#141c28] border-b border-[#243041] flex flex-wrap items-center justify-between gap-2">
                <span class="font-semibold text-[#f0e6d2] text-sm">Tamper &amp; Audit Logs (<code class="font-mono-ops text-xs text-[#c8aa6e]">tamper_logs</code>)</span>
                <div class="flex items-center gap-1 text-xs font-mono-ops">
                    <button type="button" onclick="setLogFilter('all')" id="filter-all" class="cursor-pointer px-2.5 py-1 bg-[#1e2a3b] text-[#f0e6d2] border border-[#785a28]">All</button>
                    <button type="button" onclick="setLogFilter('high')" id="filter-high" class="cursor-pointer px-2.5 py-1 bg-[#0e131b] text-[#9aa8ba] border border-[#243041] hover:text-white">High</button>
                    <button type="button" onclick="setLogFilter('low')" id="filter-low" class="cursor-pointer px-2.5 py-1 bg-[#0e131b] text-[#9aa8ba] border border-[#243041] hover:text-white">Low / Audit</button>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="ops-table">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Player</th>
                            <th>Reason</th>
                            <th>Rule Code</th>
                            <th>Severity</th>
                            <th>Request ID</th>
                        </tr>
                    </thead>
                    <tbody id="tamper-tbody">
                        @forelse ($tamperLogs as $log)
                            <tr data-severity="{{ $log->severity }}">
                                <td class="font-mono-ops text-[#8c99aa]">{{ $log->created_at?->format('H:i:s d/m') }}</td>
                                <td class="text-[#d4dce6]">{{ $log->user->name ?? 'Guest' }}</td>
                                <td class="text-white font-medium">{{ $log->reason }}</td>
                                <td class="font-mono-ops text-[#c8aa6e]">{{ $log->rule_code ?? '-' }}</td>
                                <td>
                                    <span class="font-mono-ops text-[11px] px-1.5 py-0.5 {{ $log->severity === 'high' ? 'bg-rose-950/80 text-rose-300 border border-rose-800/70' : 'bg-amber-950/60 text-amber-300 border border-amber-800/60' }}">
                                        {{ $log->severity }}
                                    </span>
                                </td>
                                <td class="font-mono-ops text-[#7c8a9d]">{{ $log->request_id ? substr($log->request_id, 0, 8) : '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="py-6 text-center text-[#8c99aa]">Chưa có nhật ký nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <!-- Game-Aware Inspector & Rollback Modal -->
    <div id="json-modal" role="dialog" aria-modal="true" aria-labelledby="modal-title" class="hidden fixed inset-0 bg-black/80 z-50 flex items-center justify-center p-4" onclick="closeInspectModal()">
        <div class="bg-[#10161f] border border-[#785a28] max-w-3xl w-full max-h-[90vh] flex flex-col" onclick="event.stopPropagation()">
            <div class="px-5 py-3 bg-[#141c28] border-b border-[#243041] flex items-center justify-between">
                <div>
                    <h3 id="modal-title" class="font-serif-wiki font-bold text-[#f0e6d2] text-base">Cloud Save Inspector</h3>
                    <p id="modal-meta" class="font-mono-ops text-[11px] text-[#8c99aa] mt-0.5"></p>
                </div>
                <button type="button" aria-label="Đóng" onclick="closeInspectModal()" class="cursor-pointer px-2.5 py-1 text-xs font-mono-ops bg-[#0e131b] border border-[#2b3749] text-[#9aa8ba] hover:text-white">ESC</button>
            </div>

            <div class="p-5 space-y-5 overflow-y-auto">
                <!-- Visual Game State Summary (Real Resource Icons + Building Sprites) -->
                <div id="modal-visual-summary" class="grid sm:grid-cols-2 gap-3"></div>

                <!-- Raw Decompressed JSON -->
                <div>
                    <div class="text-[11px] font-mono-ops uppercase tracking-wider text-[#8c99aa] mb-1.5">Decompressed Payload (.json.gz)</div>
                    <pre id="modal-json-content" class="bg-[#090d12] border border-[#243041] p-3.5 text-xs text-emerald-300 overflow-auto max-h-52 font-mono-ops"></pre>
                </div>

                <!-- Snapshots & 1-Click Rollback -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-[11px] font-mono-ops uppercase tracking-wider text-[#c8aa6e]">Snapshots &amp; Rollback</span>
                        <span id="modal-rollback-msg" class="text-xs font-mono-ops text-emerald-300"></span>
                    </div>
                    <div id="modal-snapshots" class="border border-[#243041] divide-y divide-[#1a2331] bg-[#0c1017] text-xs"></div>
                </div>
            </div>
        </div>
    </div>

    <script>
        let currentLogFilter = 'all';

        const BUILDING_SPRITES = {
            Farm: '/images/game/building-farm.png',
            Lumberyard: '/images/game/building-lumberyard.png',
            Quarry: '/images/game/building-quarry.png',
            Forge: '/images/game/building-forge.png',
            RuneTower: '/images/game/building-runetower.png',
            Barracks: '/images/game/building-barracks.png',
        };

        function setLogFilter(sev) {
            currentLogFilter = sev;
            ['all', 'high', 'low'].forEach(k => {
                const btn = document.getElementById('filter-' + k);
                btn.className = k === sev
                    ? 'cursor-pointer px-2.5 py-1 bg-[#1e2a3b] text-[#f0e6d2] border border-[#785a28]'
                    : 'cursor-pointer px-2.5 py-1 bg-[#0e131b] text-[#9aa8ba] border border-[#243041] hover:text-white';
            });
            document.querySelectorAll('#tamper-tbody tr[data-severity]').forEach(tr => {
                tr.classList.toggle('hidden', sev !== 'all' && tr.dataset.severity !== sev);
            });
        }

        async function runSim(action, btnEl) {
            document.querySelectorAll('.sim-row').forEach(b => b.classList.remove('active-sim'));
            if (btnEl) btnEl.classList.add('active-sim');

            const statusEl = document.getElementById('sim-status');
            const durationEl = document.getElementById('sim-duration');
            const replayBadge = document.getElementById('sim-replay-badge');
            const actionName = document.getElementById('sim-action-name');
            const reqBox = document.getElementById('sim-req-box');
            const outputEl = document.getElementById('sim-output');
            const tamperNote = document.getElementById('sim-tamper-note');

            statusEl.textContent = 'RUNNING';
            statusEl.className = 'px-2 py-0.5 bg-[#1c2635] text-[#c8aa6e]';
            durationEl.textContent = '';
            actionName.textContent = action;
            replayBadge.classList.add('hidden');
            reqBox.classList.add('hidden');
            tamperNote.classList.add('hidden');
            outputEl.textContent = '// Sending HMAC-SHA256 signed request...';

            try {
                const res = await fetch('{{ route("dashboard.simulate") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ action })
                });

                const data = await res.json();
                statusEl.textContent = 'HTTP ' + data.status;
                statusEl.className = 'px-2 py-0.5 font-semibold ' + (
                    data.status === 200 ? 'bg-emerald-950 text-emerald-300 border border-emerald-800' :
                    data.status === 409 ? 'bg-amber-950 text-amber-300 border border-amber-800' :
                    'bg-rose-950 text-rose-300 border border-rose-800'
                );

                if (typeof data.duration_ms === 'number') {
                    durationEl.textContent = data.duration_ms + ' ms';
                }
                if (data.idempotent_replay) {
                    replayBadge.classList.remove('hidden');
                }
                if (data.request) {
                    reqBox.textContent = 'REQUEST  ' + JSON.stringify(data.request);
                    reqBox.classList.remove('hidden');
                }
                outputEl.textContent = JSON.stringify(data.response, null, 2);

                if (data.latest_tamper_log && data.status !== 200) {
                    const l = data.latest_tamper_log;
                    tamperNote.textContent = `TAMPER_LOG → [${l.severity.toUpperCase()}] ${l.reason} (${l.rule_code || '-'}) @ ${l.created_at}`;
                    tamperNote.classList.remove('hidden');
                }

                await refreshState();
            } catch (err) {
                statusEl.textContent = 'ERROR';
                outputEl.textContent = String(err);
            }
        }

        async function refreshState() {
            const res = await fetch('{{ route("dashboard.state") }}', { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const state = await res.json();

            document.getElementById('stat-saves').textContent = state.stats.total_saves;
            document.getElementById('stat-size').textContent = state.stats.total_size_kb + ' KB';
            document.getElementById('stat-snapshots').textContent = state.stats.total_snapshots;
            document.getElementById('stat-tamper').textContent = state.stats.total_tamper;
            document.getElementById('stat-conflicts').textContent = state.stats.total_conflicts;
            document.getElementById('stat-force').textContent = state.stats.total_force_overwrites;

            const lbEl = document.getElementById('leaderboard-list');
            lbEl.innerHTML = state.leaderboard.length
                ? state.leaderboard.map(r => `
                    <div class="px-4 py-2.5 flex items-center justify-between text-xs hover:bg-[#151e2b]">
                        <div class="flex items-center gap-2.5">
                            <span class="font-mono-ops w-6 ${r.rank === 1 ? 'text-[#c8aa6e] font-bold' : 'text-[#8c99aa]'}">#${r.rank}</span>
                            <span class="text-white font-medium">${escapeHtml(r.player_name)}</span>
                        </div>
                        <div class="flex items-center gap-1.5 font-mono-ops text-[#d4dce6]">
                            <img src="/images/game/res-sigil.png" alt="" class="w-3.5 h-3.5 object-contain" aria-hidden="true">
                            <span>${r.silver_sigil}</span>
                            <span class="text-[#64748b]">•</span>
                            <span class="text-[#9aa8ba]">T${r.turn_number}</span>
                        </div>
                    </div>`).join('')
                : '<div class="px-4 py-6 text-center text-xs text-[#8c99aa]">Chưa có dữ liệu xếp hạng.</div>';

            const savesEl = document.getElementById('saves-tbody');
            savesEl.innerHTML = state.saves.length
                ? state.saves.map(s => `
                    <tr>
                        <td class="text-white font-medium">${escapeHtml(s.player)}</td>
                        <td class="font-mono-ops text-[#c8aa6e]">${escapeHtml(s.slot_name)}</td>
                        <td class="font-mono-ops">v${s.version}</td>
                        <td class="font-mono-ops">${s.turn_number}</td>
                        <td class="font-mono-ops text-[#9aa8ba]">${s.file_size} B</td>
                        <td class="font-mono-ops text-[#7c8a9d]">${escapeHtml(s.checksum)}</td>
                        <td class="font-mono-ops text-[#7c8a9d]">${escapeHtml(s.updated_at || '-')}</td>
                        <td class="text-right">
                            <button type="button" onclick="inspectSave(${s.id})" class="cursor-pointer px-2.5 py-1 bg-[#182231] hover:bg-[#233247] border border-[#2f3e54] text-sky-300 text-xs font-mono-ops transition-colors">
                                Inspect (${s.snapshots_count})
                            </button>
                        </td>
                    </tr>`).join('')
                : '<tr><td colspan="8" class="py-6 text-center text-[#8c99aa]">Chưa có bản save nào.</td></tr>';

            const logsEl = document.getElementById('tamper-tbody');
            logsEl.innerHTML = state.tamper_logs.length
                ? state.tamper_logs.map(l => `
                    <tr data-severity="${escapeHtml(l.severity)}">
                        <td class="font-mono-ops text-[#8c99aa]">${escapeHtml(l.created_at || '-')}</td>
                        <td class="text-[#d4dce6]">${escapeHtml(l.player)}</td>
                        <td class="text-white font-medium">${escapeHtml(l.reason)}</td>
                        <td class="font-mono-ops text-[#c8aa6e]">${escapeHtml(l.rule_code)}</td>
                        <td><span class="font-mono-ops text-[11px] px-1.5 py-0.5 ${l.severity === 'high' ? 'bg-rose-950/80 text-rose-300 border border-rose-800/70' : 'bg-amber-950/60 text-amber-300 border border-amber-800/60'}">${escapeHtml(l.severity)}</span></td>
                        <td class="font-mono-ops text-[#7c8a9d]">${escapeHtml(l.request_id)}</td>
                    </tr>`).join('')
                : '<tr><td colspan="6" class="py-6 text-center text-[#8c99aa]">Chưa có nhật ký nào.</td></tr>';

            setLogFilter(currentLogFilter);
        }

        async function inspectSave(id) {
            const res = await fetch(`/dashboard/saves/${id}`, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();

            document.getElementById('modal-meta').textContent = `slot=${data.slot} • v${data.version} • turn=${data.turn_number} • ${data.file_size} B • sha256=${data.checksum.slice(0, 16)}…`;
            document.getElementById('modal-json-content').textContent = JSON.stringify(data.game_data, null, 2);
            document.getElementById('modal-rollback-msg').textContent = '';

            // Render visual game resources + buildings from decompressed JSON
            const visEl = document.getElementById('modal-visual-summary');
            const gd = data.game_data || {};
            const r = gd.resources || {};
            const buildings = gd.buildings || [];

            visEl.innerHTML = `
                <div class="bg-[#0b0f15] border border-[#243041] p-3">
                    <div class="text-[10.5px] font-mono-ops uppercase tracking-wider text-[#8c99aa] mb-2">Tài nguyên trong bản Save</div>
                    <div class="grid grid-cols-2 gap-2 font-mono-ops text-xs">
                        <div class="flex items-center gap-2"><img src="/images/game/res-wood.png" class="w-5 h-5 object-contain" alt=""> Wood: <strong class="text-white">${r.wood ?? 0}</strong></div>
                        <div class="flex items-center gap-2"><img src="/images/game/res-stone.png" class="w-5 h-5 object-contain" alt=""> Stone: <strong class="text-white">${r.stone ?? 0}</strong></div>
                        <div class="flex items-center gap-2"><img src="/images/game/res-food.png" class="w-5 h-5 object-contain" alt=""> Food: <strong class="text-white">${r.food ?? 0}</strong></div>
                        <div class="flex items-center gap-2"><img src="/images/game/res-sigil.png" class="w-4 h-4 object-contain" alt=""> Sigil: <strong class="text-[#c8aa6e]">${r.silver_sigil ?? 0}</strong></div>
                    </div>
                </div>
                <div class="bg-[#0b0f15] border border-[#243041] p-3">
                    <div class="text-[10.5px] font-mono-ops uppercase tracking-wider text-[#8c99aa] mb-2">Công trình (${buildings.length})</div>
                    <div class="flex flex-wrap gap-2">
                        ${buildings.length ? buildings.map(b => `
                            <div class="flex items-center gap-1.5 px-2 py-1 bg-[#141c28] border border-[#243041] text-xs">
                                ${BUILDING_SPRITES[b.type] ? `<img src="${BUILDING_SPRITES[b.type]}" class="w-6 h-6 object-contain" alt="">` : ''}
                                <span class="text-white">${escapeHtml(b.type)}</span>
                                <span class="font-mono-ops text-[#c8aa6e]">Lv.${b.level}</span>
                            </div>`).join('') : '<span class="text-xs text-[#8c99aa]">Chưa xây công trình</span>'}
                    </div>
                </div>
            `;

            const snapEl = document.getElementById('modal-snapshots');
            snapEl.innerHTML = data.snapshots && data.snapshots.length
                ? data.snapshots.map(snap => `
                    <div class="px-3.5 py-2.5 flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="font-mono-ops text-white font-semibold">v${snap.version}</span>
                            <span class="font-mono-ops text-[#8c99aa]">T${snap.turn_number}</span>
                            <span class="px-1.5 py-0.5 text-[10.5px] font-mono-ops ${snap.is_milestone ? 'bg-[#2a2214] text-[#c8aa6e] border border-[#785a28]' : 'bg-[#141c28] text-[#9aa8ba] border border-[#243041]'}">${escapeHtml(snap.note)}</span>
                            <span class="font-mono-ops text-[10.5px] text-[#64748b]">${escapeHtml(snap.created_at || '')}</span>
                        </div>
                        <button type="button" onclick="rollbackSnapshot(${data.id}, ${snap.id})" class="cursor-pointer px-2.5 py-1 bg-[#152233] hover:bg-[#1e324a] border border-sky-800 text-sky-300 font-mono-ops transition-colors">
                            Rollback → v${snap.version}
                        </button>
                    </div>`).join('')
                : '<div class="p-3.5 text-[#8c99aa]">Chưa có snapshot nào cho slot này.</div>';

            document.getElementById('json-modal').classList.remove('hidden');
        }

        async function rollbackSnapshot(saveId, snapshotId) {
            const msgEl = document.getElementById('modal-rollback-msg');
            msgEl.textContent = 'Rolling back...';
            const res = await fetch(`/dashboard/saves/${saveId}/rollback/${snapshotId}`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            });
            const data = await res.json();
            msgEl.textContent = data.message || data.error || 'Done';
            await refreshState();
            await inspectSave(saveId);
        }

        function closeInspectModal() {
            document.getElementById('json-modal').classList.add('hidden');
        }

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') closeInspectModal();
        });

        function escapeHtml(str) {
            return String(str).replace(/[&<>"']/g, m => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[m]));
        }
    </script>
</body>
</html>
