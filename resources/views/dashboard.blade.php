<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin Portal | Crown of Ash</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-color: #f8f8f7;
            color: #18181b;
            font-family: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, sans-serif;
            font-size: 13.5px;
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
        }
        .font-mono-ops {
            font-family: 'JetBrains Mono', ui-monospace, monospace;
            font-variant-numeric: tabular-nums;
        }
        .nav-item {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            color: #52525b;
            cursor: pointer;
            transition: background-color 140ms ease, color 140ms ease;
        }
        .nav-item:hover { background: #f4f4f5; color: #18181b; }
        .nav-item.active { background: #18181b; color: #ffffff; }
        .nav-item.active .nav-badge { background: #3f3f46; color: #f4f4f5; }

        .admin-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
            font-variant-numeric: tabular-nums;
        }
        .admin-table th {
            text-align: left;
            padding: 10px 14px;
            font-size: 11.5px;
            font-weight: 600;
            color: #71717a;
            background: #fafafa;
            border-bottom: 1px solid #e4e4e7;
        }
        .admin-table td {
            padding: 10px 14px;
            border-bottom: 1px solid #f4f4f5;
            vertical-align: middle;
        }
        .admin-table tbody tr:hover { background: #fafaf9; }

        .sim-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
            padding: 8px 12px;
            border-bottom: 1px solid #f4f4f5;
            text-align: left;
            cursor: pointer;
            transition: background-color 120ms ease;
        }
        .sim-btn:hover { background: #f4f4f5; }
        .sim-btn.active-sim { background: #f4f4f5; border-left: 3px solid #18181b; padding-left: 9px; font-weight: 600; }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { transition: none !important; }
        }
    </style>
</head>
<body class="min-h-screen flex">
    <!-- Fixed Left Sidebar (240px) -->
    <aside class="w-60 shrink-0 bg-white border-r border-zinc-200 hidden lg:flex flex-col justify-between sticky top-0 h-screen">
        <div class="p-4 space-y-6 overflow-y-auto">
            <div class="flex items-center gap-2.5 px-2 pt-1">
                <img src="/images/game/crest-demacia.png" alt="" class="w-6 h-6 object-contain" aria-hidden="true">
                <div>
                    <div class="font-bold text-sm text-zinc-900 leading-tight">Crown of Ash</div>
                    <div class="text-[11px] text-zinc-500">Admin Portal</div>
                </div>
            </div>

            <nav aria-label="Phân hệ quản trị" class="space-y-1">
                <button type="button" onclick="switchTab('overview')" id="nav-overview" class="nav-item active">
                    <span>Tổng quan</span>
                </button>
                <button type="button" onclick="switchTab('saves')" id="nav-saves" class="nav-item">
                    <span>Cloud Saves</span>
                    <span id="badge-saves" class="nav-badge font-mono-ops text-[11px] px-1.5 py-0.5 rounded bg-zinc-100 text-zinc-600">{{ $stats['total_saves'] }}</span>
                </button>
                <button type="button" onclick="switchTab('orders')" id="nav-orders" class="nav-item">
                    <span>Đơn hàng &amp; SePay</span>
                    <span id="badge-orders" class="nav-badge font-mono-ops text-[11px] px-1.5 py-0.5 rounded bg-zinc-100 text-zinc-600">{{ $stats['orders_total'] }}</span>
                </button>
                <button type="button" onclick="switchTab('players')" id="nav-players" class="nav-item">
                    <span>Người chơi &amp; Bảo mật</span>
                    <span id="badge-tamper" class="nav-badge font-mono-ops text-[11px] px-1.5 py-0.5 rounded bg-rose-50 text-rose-700">{{ $stats['total_tamper'] }}</span>
                </button>
                <button type="button" onclick="switchTab('simulator')" id="nav-simulator" class="nav-item">
                    <span>API Simulator</span>
                    <span class="nav-badge font-mono-ops text-[10.5px] px-1.5 py-0.5 rounded bg-zinc-100 text-zinc-600">10</span>
                </button>
                <button type="button" onclick="switchTab('system')" id="nav-system" class="nav-item">
                    <span>Hệ thống &amp; R2</span>
                </button>
            </nav>
        </div>

        <div class="p-4 border-t border-zinc-200 space-y-3 text-xs">
            <div class="flex items-center gap-3 text-zinc-600 px-1">
                <a href="{{ route('home') }}" class="hover:text-zinc-900">Trang chủ ↗</a>
                <span class="text-zinc-300">|</span>
                <a href="{{ route('shop.index') }}" class="hover:text-zinc-900">Merch Store ↗</a>
            </div>
            <div class="px-1 pt-2 border-t border-zinc-100 flex items-center justify-between gap-2">
                <div class="min-w-0">
                    <div class="font-medium text-zinc-900 truncate">{{ auth()->user()->name }}</div>
                    <div class="text-[11px] text-zinc-500 truncate">{{ auth()->user()->email }}</div>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="cursor-pointer px-2.5 py-1 text-[11px] border border-zinc-200 hover:bg-zinc-100 text-zinc-700 rounded">Thoát</button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Main Workspace Area -->
    <div class="flex-1 min-w-0 flex flex-col">
        <!-- Clean Top Utility Bar -->
        <header class="sticky top-0 z-30 bg-white/95 border-b border-zinc-200 px-5 sm:px-8 h-14 flex items-center justify-between gap-4 backdrop-blur-sm">
            <div class="flex items-center gap-3">
                <h1 id="page-title" class="font-bold text-base text-zinc-900">Tổng quan hệ thống</h1>
                <span id="page-subtitle" class="hidden sm:inline text-xs text-zinc-500">Cloud Save Backend &amp; SePay Commerce</span>
            </div>
            <div class="flex items-center gap-2">
                <!-- Mobile Tab Switcher -->
                <select aria-label="Chọn phân hệ" onchange="switchTab(this.value)" id="mobile-nav" class="lg:hidden text-xs border border-zinc-300 rounded px-2 py-1 bg-white">
                    <option value="overview">Tổng quan</option>
                    <option value="saves">Cloud Saves</option>
                    <option value="orders">Đơn hàng &amp; SePay</option>
                    <option value="players">Người chơi &amp; Bảo mật</option>
                    <option value="simulator">API Simulator</option>
                    <option value="system">Hệ thống &amp; R2</option>
                </select>
                <button type="button" onclick="refreshState()" class="cursor-pointer px-3 py-1.5 text-xs font-medium bg-white hover:bg-zinc-50 border border-zinc-300 text-zinc-700 rounded">
                    Làm mới dữ liệu
                </button>
            </div>
        </header>

        <main class="p-5 sm:p-8 max-w-6xl w-full space-y-6">
            <!-- ==================== TAB 1: OVERVIEW ==================== -->
            <section id="panel-overview" class="tab-panel space-y-6">
                <!-- KPI Row 1: Game Backend -->
                <div>
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-zinc-500 mb-3">Cloud Save &amp; Anti-Tamper</h2>
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="bg-white border border-zinc-200 rounded-lg p-4">
                            <div class="text-xs text-zinc-500">Save Slots / Dung lượng</div>
                            <div class="mt-1.5 flex items-baseline gap-2 font-mono-ops">
                                <span id="stat-saves" class="text-2xl font-bold text-zinc-900">{{ $stats['total_saves'] }}</span>
                                <span id="stat-size" class="text-xs text-zinc-500">{{ $stats['total_size_kb'] }} KB</span>
                            </div>
                        </div>
                        <div class="bg-white border border-zinc-200 rounded-lg p-4">
                            <div class="text-xs text-zinc-500">Snapshots (Queue)</div>
                            <div id="stat-snapshots" class="mt-1.5 font-mono-ops text-2xl font-bold text-zinc-900">{{ $stats['total_snapshots'] }}</div>
                        </div>
                        <div class="bg-white border border-zinc-200 rounded-lg p-4">
                            <div class="text-xs text-zinc-500">Gian lận bị chặn (High)</div>
                            <div id="stat-tamper" class="mt-1.5 font-mono-ops text-2xl font-bold text-rose-600">{{ $stats['total_tamper'] }}</div>
                        </div>
                        <div class="bg-white border border-zinc-200 rounded-lg p-4">
                            <div class="text-xs text-zinc-500">409 Conflict / Force</div>
                            <div class="mt-1.5 font-mono-ops text-2xl font-bold text-amber-600">
                                <span id="stat-conflicts">{{ $stats['total_conflicts'] }}</span>
                                <span class="text-sm font-normal text-zinc-400">/ <span id="stat-force" class="text-zinc-700">{{ $stats['total_force_overwrites'] }}</span></span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KPI Row 2: Merch & SePay -->
                <div>
                    <h2 class="text-xs font-semibold uppercase tracking-wider text-zinc-500 mb-3">Merch Store &amp; SePay</h2>
                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="bg-white border border-zinc-200 rounded-lg p-4">
                            <div class="text-xs text-zinc-500">Doanh thu đã xác nhận</div>
                            <div id="stat-revenue" class="mt-1.5 font-mono-ops text-2xl font-bold text-emerald-700">{{ number_format($stats['revenue_vnd'], 0, ',', '.') }}₫</div>
                        </div>
                        <div class="bg-white border border-zinc-200 rounded-lg p-4">
                            <div class="text-xs text-zinc-500">Đơn đã thanh toán</div>
                            <div id="stat-orders-paid" class="mt-1.5 font-mono-ops text-2xl font-bold text-zinc-900">{{ $stats['orders_paid'] }}</div>
                        </div>
                        <div class="bg-white border border-zinc-200 rounded-lg p-4">
                            <div class="text-xs text-zinc-500">Đơn chờ chuyển khoản</div>
                            <div id="stat-orders-pending" class="mt-1.5 font-mono-ops text-2xl font-bold text-amber-600">{{ $stats['orders_pending'] }}</div>
                        </div>
                        <div class="bg-white border border-zinc-200 rounded-lg p-4">
                            <div class="text-xs text-zinc-500">Tổng đơn hàng</div>
                            <div id="stat-orders-total" class="mt-1.5 font-mono-ops text-2xl font-bold text-zinc-900">{{ $stats['orders_total'] }}</div>
                        </div>
                    </div>
                </div>

                <!-- Breakdown + Leaderboard -->
                <div class="grid lg:grid-cols-12 gap-6">
                    <div class="lg:col-span-7 bg-white border border-zinc-200 rounded-lg p-5">
                        <h3 class="font-semibold text-sm text-zinc-900 mb-4">Phân bổ sự kiện Tamper &amp; Audit theo Rule</h3>
                        <div id="rule-breakdown" class="space-y-3">
                            @php $maxRule = max(1, collect($tamperByRule)->max('total') ?? 1); @endphp
                            @forelse ($tamperByRule as $rb)
                                <div class="space-y-1">
                                    <div class="flex items-center justify-between text-xs font-mono-ops">
                                        <span class="text-zinc-800 font-medium">{{ $rb['rule_code'] }}</span>
                                        <span class="text-zinc-500">{{ $rb['total'] }}</span>
                                    </div>
                                    <div class="h-2 bg-zinc-100 rounded overflow-hidden">
                                        <div class="h-full bg-zinc-800 rounded" style="width: {{ round(($rb['total'] / $maxRule) * 100) }}%"></div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-xs text-zinc-500">Chưa có dữ liệu thống kê rule.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="lg:col-span-5 bg-white border border-zinc-200 rounded-lg p-5">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="font-semibold text-sm text-zinc-900">Bảng Xếp Hạng (Redis)</h3>
                            <button type="button" onclick="runSystemAction('/admin/system/rebuild-leaderboard')" class="cursor-pointer text-xs text-zinc-600 hover:text-zinc-900 underline">Đồng bộ từ DB</button>
                        </div>
                        <div id="leaderboard-list" class="divide-y divide-zinc-100 text-xs">
                            @forelse ($leaderboard as $row)
                                <div class="py-2.5 flex items-center justify-between">
                                    <div>
                                        <span class="font-mono-ops font-bold text-zinc-500 mr-2">#{{ $row['rank'] }}</span>
                                        <span class="font-medium text-zinc-900">{{ $row['player_name'] }}</span>
                                    </div>
                                    <div class="font-mono-ops text-zinc-700 flex items-center gap-1.5">
                                        <img src="/images/game/res-sigil.png?v=2" alt="" class="w-3.5 h-3.5 object-contain" aria-hidden="true">
                                        <span>{{ $row['silver_sigil'] }}</span>
                                        <span class="text-zinc-300">•</span>
                                        <span>T{{ $row['turn_number'] }}</span>
                                    </div>
                                </div>
                            @empty
                                <p class="py-4 text-zinc-500">Chưa có dữ liệu trong Redis. Bấm "Đồng bộ từ DB" để khởi tạo.</p>
                            @endforelse
                        </div>
                    </div>
                </div>
            </section>

            <!-- ==================== TAB 2: CLOUD SAVES ==================== -->
            <section id="panel-saves" class="tab-panel hidden space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <input type="search" id="save-search" oninput="filterSaves()" placeholder="Tìm theo tên người chơi, email hoặc slot..." class="w-full sm:w-80 px-3 py-2 text-xs bg-white border border-zinc-300 rounded focus:outline-none focus:border-zinc-900">
                    <span class="text-xs text-zinc-500">Bấm "Chi tiết" để giải nén JSON từ R2, tạo Snapshot thủ công hoặc Rollback</span>
                </div>
                <div class="bg-white border border-zinc-200 rounded-lg overflow-x-auto">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Người chơi</th>
                                <th>Slot</th>
                                <th>Version</th>
                                <th>Turn</th>
                                <th>Size</th>
                                <th>Checksum</th>
                                <th>Cập nhật</th>
                                <th class="text-right">Thao tác</th>
                            </tr>
                        </thead>
                        <tbody id="saves-tbody">
                            @forelse ($saves as $save)
                                <tr data-search="{{ strtolower(($save->user->name ?? '') . ' ' . ($save->user->email ?? '') . ' ' . $save->slot_name) }}">
                                    <td>
                                        <div class="font-medium text-zinc-900">{{ $save->user->name ?? 'User #' . $save->user_id }}</div>
                                        <div class="text-[11px] text-zinc-500">{{ $save->user->email ?? '-' }}</div>
                                    </td>
                                    <td class="font-mono-ops text-zinc-800">{{ $save->slot_name }}</td>
                                    <td class="font-mono-ops">v{{ $save->version }}</td>
                                    <td class="font-mono-ops">{{ $save->turn_number }}</td>
                                    <td class="font-mono-ops text-zinc-600">{{ $save->file_size }} B</td>
                                    <td class="font-mono-ops text-zinc-500">{{ substr($save->checksum, 0, 10) }}…</td>
                                    <td class="font-mono-ops text-zinc-500">{{ $save->updated_at?->timezone('Asia/Ho_Chi_Minh')->format('H:i:s d/m') }}</td>
                                    <td class="text-right">
                                        <button type="button" onclick="inspectSave({{ $save->id }})" class="cursor-pointer px-3 py-1 bg-zinc-900 hover:bg-zinc-700 text-white text-xs rounded">
                                            Chi tiết ({{ $save->snapshots_count }})
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="8" class="py-8 text-center text-zinc-500">Chưa có bản save nào.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- ==================== TAB 3: ORDERS & SEPAY ==================== -->
            <section id="panel-orders" class="tab-panel hidden space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div class="flex flex-wrap gap-1.5 text-xs">
                        <button type="button" onclick="filterOrders('all', this)" class="order-filter cursor-pointer px-3 py-1.5 rounded bg-zinc-900 text-white font-medium">Tất cả</button>
                        <button type="button" onclick="filterOrders('paid', this)" class="order-filter cursor-pointer px-3 py-1.5 rounded bg-white border border-zinc-200 text-zinc-700 hover:bg-zinc-50">Đã thanh toán</button>
                        <button type="button" onclick="filterOrders('pending', this)" class="order-filter cursor-pointer px-3 py-1.5 rounded bg-white border border-zinc-200 text-zinc-700 hover:bg-zinc-50">Chờ CK</button>
                        <button type="button" onclick="filterOrders('shipped', this)" class="order-filter cursor-pointer px-3 py-1.5 rounded bg-white border border-zinc-200 text-zinc-700 hover:bg-zinc-50">Đã giao</button>
                        <button type="button" onclick="filterOrders('cancelled', this)" class="order-filter cursor-pointer px-3 py-1.5 rounded bg-white border border-zinc-200 text-zinc-700 hover:bg-zinc-50">Đã hủy</button>
                    </div>
                    <span class="text-xs text-zinc-500">Quản lý đơn hàng Merch &amp; đối soát giao dịch SePay</span>
                </div>

                <div class="bg-white border border-zinc-200 rounded-lg overflow-x-auto">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>Mã đơn</th>
                                <th>Khách hàng</th>
                                <th>Đã thu / Tổng</th>
                                <th>Ngân hàng &amp; Ref</th>
                                <th>Trạng thái</th>
                                <th>Thời gian</th>
                                <th class="text-right">Chi tiết</th>
                            </tr>
                        </thead>
                        <tbody id="orders-tbody">
                            @forelse ($orders as $order)
                                <tr data-status="{{ $order->status }}">
                                    <td class="font-mono-ops font-semibold text-zinc-900">{{ $order->order_code }}</td>
                                    <td>
                                        <div class="font-medium text-zinc-900">{{ $order->customer_name }}</div>
                                        <div class="text-[11px] text-zinc-500">{{ $order->phone }}</div>
                                    </td>
                                    <td class="font-mono-ops">
                                        <span class="{{ $order->paid_amount >= $order->total_vnd ? 'text-emerald-700 font-semibold' : 'text-zinc-600' }}">{{ number_format($order->paid_amount, 0, ',', '.') }}₫</span>
                                        <span class="text-zinc-400">/ {{ number_format($order->total_vnd, 0, ',', '.') }}₫</span>
                                    </td>
                                    <td class="font-mono-ops text-xs text-zinc-600">
                                        <div>{{ $order->sepay_gateway ?: '-' }}</div>
                                        <div class="text-[11px] text-zinc-400">{{ $order->sepay_reference_code ?: '-' }}</div>
                                    </td>
                                    <td>
                                        <select onchange="updateOrderStatus({{ $order->id }}, this.value)" class="text-xs border border-zinc-300 rounded px-2 py-1 bg-white font-medium">
                                            @foreach (['pending' => 'Chờ CK', 'underpaid' => 'Thiếu tiền', 'paid' => 'Đã thanh toán', 'shipped' => 'Đã giao hàng', 'cancelled' => 'Đã hủy'] as $st => $label)
                                                <option value="{{ $st }}" @selected($order->status === $st)>{{ $label }}</option>
                                            @endforeach
                                        </select>
                                    </td>
                                    <td class="font-mono-ops text-xs text-zinc-500">{{ $order->created_at?->timezone('Asia/Ho_Chi_Minh')->format('H:i d/m/Y') }}</td>
                                    <td class="text-right">
                                        <button type="button" onclick="inspectOrder({{ $order->id }})" class="cursor-pointer px-2.5 py-1 border border-zinc-300 hover:bg-zinc-100 rounded text-xs text-zinc-700">Xem</button>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="py-8 text-center text-zinc-500">Chưa có đơn hàng nào.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <!-- ==================== TAB 4: PLAYERS & SECURITY ==================== -->
            <section id="panel-players" class="tab-panel hidden space-y-6">
                <!-- Players Management -->
                <div class="bg-white border border-zinc-200 rounded-lg overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-zinc-200 flex items-center justify-between">
                        <h2 class="font-semibold text-sm text-zinc-900">Danh sách Tài khoản &amp; Trạng thái Cooldown</h2>
                        <span class="text-xs text-zinc-500">Gỡ Cooldown hoặc thu hồi Sanctum token ngay lập tức</span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Tài khoản</th>
                                    <th>Vai trò</th>
                                    <th>Saves</th>
                                    <th>Vi phạm</th>
                                    <th>Tokens</th>
                                    <th>Cooldown</th>
                                    <th class="text-right">Thao tác</th>
                                </tr>
                            </thead>
                            <tbody id="players-tbody">
                                @foreach ($players as $pl)
                                    <tr>
                                        <td>
                                            <div class="font-medium text-zinc-900">{{ $pl['name'] }}</div>
                                            <div class="text-[11px] text-zinc-500">{{ $pl['email'] }}</div>
                                        </td>
                                        <td>
                                            <span class="text-[11px] px-2 py-0.5 rounded font-medium {{ $pl['is_admin'] ? 'bg-zinc-900 text-white' : 'bg-zinc-100 text-zinc-700' }}">
                                                {{ $pl['is_admin'] ? 'Admin' : 'Player' }}
                                            </span>
                                        </td>
                                        <td class="font-mono-ops">{{ $pl['saves_count'] }}</td>
                                        <td class="font-mono-ops {{ $pl['tamper_count'] > 0 ? 'text-rose-600 font-semibold' : 'text-zinc-500' }}">{{ $pl['tamper_count'] }}</td>
                                        <td class="font-mono-ops">{{ $pl['tokens_count'] }}</td>
                                        <td>
                                            @if ($pl['in_cooldown'])
                                                <span class="text-[11px] px-2 py-0.5 rounded bg-rose-100 text-rose-700 font-semibold">Đang bị khóa</span>
                                            @else
                                                <span class="text-[11px] px-2 py-0.5 rounded bg-emerald-50 text-emerald-700">Bình thường</span>
                                            @endif
                                        </td>
                                        <td class="text-right space-x-1.5">
                                            <button type="button" onclick="playerAction('/admin/players/{{ $pl['id'] }}/clear-cooldown')" class="cursor-pointer px-2.5 py-1 border border-zinc-300 hover:bg-zinc-100 rounded text-xs">Gỡ Cooldown</button>
                                            <button type="button" onclick="playerAction('/admin/players/{{ $pl['id'] }}/revoke-tokens')" class="cursor-pointer px-2.5 py-1 border border-rose-200 hover:bg-rose-50 text-rose-700 rounded text-xs">Thu hồi Token</button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Tamper & Audit Logs -->
                <div class="bg-white border border-zinc-200 rounded-lg overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-zinc-200 flex flex-wrap items-center justify-between gap-2">
                        <h2 class="font-semibold text-sm text-zinc-900">Nhật ký chống gian lận &amp; Audit (<code class="font-mono-ops text-xs">tamper_logs</code>)</h2>
                        <div class="flex items-center gap-1.5 text-xs">
                            <button type="button" onclick="setLogFilter('all')" id="filter-all" class="cursor-pointer px-2.5 py-1 rounded bg-zinc-900 text-white">Tất cả</button>
                            <button type="button" onclick="setLogFilter('high')" id="filter-high" class="cursor-pointer px-2.5 py-1 rounded bg-white border border-zinc-200 text-zinc-700">High (Hack)</button>
                            <button type="button" onclick="setLogFilter('low')" id="filter-low" class="cursor-pointer px-2.5 py-1 rounded bg-white border border-zinc-200 text-zinc-700">Low (Audit)</button>
                        </div>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>Thời gian</th>
                                    <th>Người chơi</th>
                                    <th>Lý do</th>
                                    <th>Rule</th>
                                    <th>Mức độ</th>
                                    <th>Request ID</th>
                                    <th class="text-right">Chi tiết</th>
                                </tr>
                            </thead>
                            <tbody id="tamper-tbody">
                                @forelse ($tamperLogs as $log)
                                    <tr data-severity="{{ $log->severity }}">
                                        <td class="font-mono-ops text-xs text-zinc-500">{{ $log->created_at?->timezone('Asia/Ho_Chi_Minh')->format('H:i:s d/m') }}</td>
                                        <td class="font-medium text-zinc-800">{{ $log->user->name ?? 'Guest' }}</td>
                                        <td class="text-zinc-900">{{ $log->reason }}</td>
                                        <td class="font-mono-ops text-xs text-zinc-700">{{ $log->rule_code ?? '-' }}</td>
                                        <td>
                                            <span class="font-mono-ops text-[11px] px-2 py-0.5 rounded {{ $log->severity === 'high' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                                {{ $log->severity }}
                                            </span>
                                        </td>
                                        <td class="font-mono-ops text-xs text-zinc-500">{{ $log->request_id ? substr($log->request_id, 0, 8) : '-' }}</td>
                                        <td class="text-right">
                                            <button type="button" onclick="inspectTamperLog({{ $log->id }})" class="cursor-pointer px-2.5 py-1 border border-zinc-300 hover:bg-zinc-100 rounded text-xs text-zinc-700">Xem</button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="py-8 text-center text-zinc-500">Chưa có nhật ký nào.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>

            <!-- ==================== TAB 5: API SIMULATOR ==================== -->
            <section id="panel-simulator" class="tab-panel hidden space-y-4">
                <div class="bg-white border border-zinc-200 rounded-lg overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-zinc-200 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h2 class="font-semibold text-sm text-zinc-900">API Simulator — 10 Kịch Bản Demo</h2>
                            <p class="text-xs text-zinc-500">Gọi thẳng Laravel API bằng chữ ký HMAC-SHA256 của tài khoản demo <code>player@test.com</code>.</p>
                        </div>
                        <span class="font-mono-ops text-xs px-2.5 py-1 rounded bg-zinc-100 text-zinc-700">POST /api/saves/auto_save</span>
                    </div>

                    <div class="grid lg:grid-cols-12 divide-y lg:divide-y-0 lg:divide-x divide-zinc-200">
                        <div class="lg:col-span-5 bg-white text-xs">
                            <div class="px-3 py-2 bg-zinc-50 border-b border-zinc-200 font-semibold text-zinc-500">Lưu &amp; Idempotency</div>
                            <button type="button" onclick="runSim('valid_save', this)" class="sim-btn"><span>1. Gửi Save hợp lệ (Turn +1, Wood +10)</span><span class="font-mono-ops text-emerald-700">200</span></button>
                            <button type="button" onclick="runSim('replay_recent', this)" class="sim-btn"><span>2. Replay trong 60s (cùng Idempotency-Key)</span><span class="font-mono-ops text-sky-700">200 Replay</span></button>

                            <div class="px-3 py-2 bg-zinc-50 border-y border-zinc-200 font-semibold text-zinc-500">Chống Gian Lận (HMAC &amp; Sanity)</div>
                            <button type="button" onclick="runSim('invalid_hmac', this)" class="sim-btn"><span>3. Sửa 1 byte raw body sau khi ký HMAC</span><span class="font-mono-ops text-rose-700">403 HMAC</span></button>
                            <button type="button" onclick="runSim('replay_old', this)" class="sim-btn"><span>4. Replay Attack với timestamp cũ 5 phút</span><span class="font-mono-ops text-rose-700">403 Replay</span></button>
                            <button type="button" onclick="runSim('hack_resource', this)" class="sim-btn"><span>5. Ký đúng nhưng hack wood = 99,999</span><span class="font-mono-ops text-rose-700">403 Sanity</span></button>
                            <button type="button" onclick="runSim('turn_regression', this)" class="sim-btn"><span>6. Lùi lượt (turn_number nhỏ hơn server)</span><span class="font-mono-ops text-rose-700">403 R1</span></button>

                            <div class="px-3 py-2 bg-zinc-50 border-y border-zinc-200 font-semibold text-zinc-500">Xung Đột, Giới Hạn &amp; Khôi Phục</div>
                            <button type="button" onclick="runSim('parallel_conflict', this)" class="sim-btn"><span>7. 2 máy lưu song song cùng base_version</span><span class="font-mono-ops text-amber-700">200 + 409</span></button>
                            <button type="button" onclick="runSim('force_overwrite', this)" class="sim-btn"><span>8. Force Overwrite (tự tạo Snapshot bản cũ)</span><span class="font-mono-ops text-amber-700">200 Audit</span></button>
                            <button type="button" onclick="runSim('spam_429', this)" class="sim-btn"><span>9. Bắn liên tiếp 12 request (Rate Limiter)</span><span class="font-mono-ops text-purple-700">429</span></button>
                            <button type="button" onclick="runSim('rollback', this)" class="sim-btn border-b-0"><span>10. Rollback về Snapshot (tạo version mới)</span><span class="font-mono-ops text-sky-700">200 Ver+1</span></button>
                        </div>

                        <div class="lg:col-span-7 bg-zinc-950 text-zinc-100 flex flex-col">
                            <div class="px-4 py-2.5 bg-zinc-900 border-b border-zinc-800 flex flex-wrap items-center justify-between gap-2 text-xs font-mono-ops">
                                <div class="flex items-center gap-2.5">
                                    <span id="sim-status" class="px-2 py-0.5 rounded bg-zinc-800 text-zinc-300">IDLE</span>
                                    <span id="sim-duration" class="text-zinc-400"></span>
                                    <span id="sim-replay-badge" class="hidden px-2 py-0.5 rounded bg-sky-950 text-sky-300 border border-sky-800">Idempotent-Replay: true</span>
                                </div>
                                <span id="sim-action-name" class="text-zinc-400">Chọn kịch bản ở cột trái</span>
                            </div>
                            <div id="sim-req-box" class="hidden px-4 py-2 bg-zinc-900/60 border-b border-zinc-800 font-mono-ops text-[11px] text-zinc-400 overflow-x-auto"></div>
                            <pre id="sim-output" class="p-4 font-mono-ops text-xs text-zinc-200 overflow-auto flex-1 min-h-[300px] max-h-[420px] leading-relaxed">// Kết quả phản hồi JSON từ server sẽ hiển thị tại đây.</pre>
                            <div id="sim-tamper-note" class="hidden px-4 py-2 bg-rose-950/70 border-t border-rose-900 font-mono-ops text-[11.5px] text-rose-200"></div>
                        </div>
                    </div>
                </div>
            </section>

            <!-- ==================== TAB 6: SYSTEM & R2 ==================== -->
            <section id="panel-system" class="tab-panel hidden space-y-6">
                <div class="grid md:grid-cols-3 gap-4">
                    <div class="bg-white border border-zinc-200 rounded-lg p-5 flex flex-col justify-between gap-4">
                        <div>
                            <h3 class="font-semibold text-sm text-zinc-900">Đồng bộ Redis Leaderboard</h3>
                            <p class="text-xs text-zinc-500 mt-1">Xóa dữ liệu cũ trong Redis và tính lại toàn bộ điểm xếp hạng từ bảng <code>game_saves</code>.</p>
                        </div>
                        <button type="button" onclick="runSystemAction('/admin/system/rebuild-leaderboard')" class="cursor-pointer w-full py-2 bg-zinc-900 hover:bg-zinc-700 text-white text-xs font-medium rounded">
                            Chạy Rebuild Leaderboard
                        </button>
                    </div>

                    <div class="bg-white border border-zinc-200 rounded-lg p-5 flex flex-col justify-between gap-4">
                        <div>
                            <h3 class="font-semibold text-sm text-zinc-900">Dọn File Mồ Côi R2 (PruneOrphans)</h3>
                            <p class="text-xs text-zinc-500 mt-1">Quét và xóa các file <code>.json.gz</code> trên Storage không còn được DB tham chiếu và cũ hơn 24 giờ.</p>
                        </div>
                        <button type="button" onclick="runSystemAction('/admin/system/prune-orphans')" class="cursor-pointer w-full py-2 bg-white hover:bg-zinc-50 border border-zinc-300 text-zinc-800 text-xs font-medium rounded">
                            Chạy PruneOrphansJob
                        </button>
                    </div>

                    <div class="bg-white border border-zinc-200 rounded-lg p-5 flex flex-col justify-between gap-4">
                        <div>
                            <h3 class="font-semibold text-sm text-zinc-900">Dọn Idempotency Keys hết hạn</h3>
                            <p class="text-xs text-zinc-500 mt-1">Hiện có <strong id="stat-idem" class="font-mono-ops text-zinc-900">{{ $stats['idempotency_count'] }}</strong> khóa trong bảng <code>idempotency_keys</code>.</p>
                        </div>
                        <button type="button" onclick="runSystemAction('/admin/system/prune-idempotency')" class="cursor-pointer w-full py-2 bg-white hover:bg-zinc-50 border border-zinc-300 text-zinc-800 text-xs font-medium rounded">
                            Dọn khóa quá hạn
                        </button>
                    </div>
                </div>

                <div class="bg-white border border-zinc-200 rounded-lg overflow-hidden">
                    <div class="px-5 py-3.5 border-b border-zinc-200">
                        <h3 class="font-semibold text-sm text-zinc-900">Trạng thái Cấu hình Đang Chạy</h3>
                    </div>
                    <div class="divide-y divide-zinc-100 text-xs font-mono-ops">
                        <div class="px-5 py-3 flex justify-between"><span class="text-zinc-500">SAVE_DISK</span><span class="font-semibold text-zinc-900">{{ $systemInfo['save_disk'] }}</span></div>
                        <div class="px-5 py-3 flex justify-between"><span class="text-zinc-500">R2_BUCKET</span><span class="text-zinc-900">{{ $systemInfo['r2_bucket'] }}</span></div>
                        <div class="px-5 py-3 flex justify-between"><span class="text-zinc-500">QUEUE_CONNECTION / CACHE_STORE</span><span class="text-zinc-900">{{ $systemInfo['queue_connection'] }} / {{ $systemInfo['cache_store'] }}</span></div>
                        <div class="px-5 py-3 flex justify-between"><span class="text-zinc-500">SEPAY_BANK / ACCOUNT</span><span class="text-zinc-900">{{ $systemInfo['sepay_bank'] }} — {{ $systemInfo['sepay_account'] }}</span></div>
                        <div class="px-5 py-3 flex justify-between"><span class="text-zinc-500">SEPAY_WEBHOOK_API_KEY</span><span class="{{ $systemInfo['sepay_webhook_configured'] ? 'text-emerald-700 font-semibold' : 'text-rose-600 font-semibold' }}">{{ $systemInfo['sepay_webhook_configured'] ? 'Đã cấu hình' : 'Chưa cấu hình (Fail-Closed)' }}</span></div>
                        <div class="px-5 py-3 flex justify-between"><span class="text-zinc-500">ACCOUNT_COOLDOWN</span><span class="text-zinc-900">{{ $systemInfo['cooldown_enabled'] ? 'Đang bật' : 'Đang tắt' }}</span></div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- Save Inspector & Rollback Modal -->
    <div id="save-modal" role="dialog" aria-modal="true" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4" onclick="closeModal('save-modal')">
        <div class="bg-white border border-zinc-200 rounded-lg max-w-3xl w-full max-h-[90vh] flex flex-col shadow-xl" onclick="event.stopPropagation()">
            <div class="px-5 py-3.5 border-b border-zinc-200 flex items-center justify-between">
                <div>
                    <h3 class="font-bold text-sm text-zinc-900">Chi tiết Cloud Save &amp; Snapshots</h3>
                    <p id="save-modal-meta" class="font-mono-ops text-[11px] text-zinc-500 mt-0.5"></p>
                </div>
                <div class="flex items-center gap-2">
                    <button type="button" id="manual-snap-btn" class="cursor-pointer px-3 py-1 text-xs bg-zinc-900 hover:bg-zinc-700 text-white rounded">+ Tạo Snapshot mốc</button>
                    <button type="button" onclick="closeModal('save-modal')" class="cursor-pointer px-2.5 py-1 text-xs border border-zinc-300 rounded text-zinc-600 hover:text-zinc-900">Đóng</button>
                </div>
            </div>
            <div class="p-5 space-y-5 overflow-y-auto">
                <div id="save-visual-summary" class="grid sm:grid-cols-2 gap-3"></div>
                <div>
                    <div class="text-xs font-semibold text-zinc-700 mb-1.5">Dữ liệu JSON giải nén (.json.gz)</div>
                    <pre id="save-json-content" class="bg-zinc-950 text-emerald-300 p-4 rounded text-xs overflow-auto max-h-52 font-mono-ops"></pre>
                </div>
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-semibold text-zinc-700">Lịch sử Snapshots &amp; Rollback</span>
                        <span id="save-rollback-msg" class="text-xs font-medium text-emerald-700"></span>
                    </div>
                    <div id="save-snapshots" class="border border-zinc-200 rounded divide-y divide-zinc-100 text-xs"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Generic Detail Modal (Orders & Tamper Logs) -->
    <div id="detail-modal" role="dialog" aria-modal="true" class="hidden fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4" onclick="closeModal('detail-modal')">
        <div class="bg-white border border-zinc-200 rounded-lg max-w-2xl w-full max-h-[88vh] flex flex-col shadow-xl" onclick="event.stopPropagation()">
            <div class="px-5 py-3.5 border-b border-zinc-200 flex items-center justify-between">
                <h3 id="detail-modal-title" class="font-bold text-sm text-zinc-900">Chi tiết</h3>
                <button type="button" onclick="closeModal('detail-modal')" class="cursor-pointer px-2.5 py-1 text-xs border border-zinc-300 rounded text-zinc-600 hover:text-zinc-900">Đóng</button>
            </div>
            <div id="detail-modal-body" class="p-5 space-y-4 overflow-y-auto text-xs"></div>
        </div>
    </div>

    <!-- Toast -->
    <div id="toast" class="hidden fixed bottom-5 right-5 z-50 px-4 py-2.5 bg-zinc-900 text-white text-xs rounded shadow-lg"></div>

    <script>
        const CSRF = document.querySelector('meta[name="csrf-token"]').content;
        const BUILDING_SPRITES = {
            Farm: '/images/game/building-farm.png',
            Lumberyard: '/images/game/building-lumberyard.png',
            Quarry: '/images/game/building-quarry.png',
            Forge: '/images/game/building-forge.png',
            RuneTower: '/images/game/building-runetower.png',
            Barracks: '/images/game/building-barracks.png',
        };
        function resolveBuildingSprite(type) {
            if (!type) return null;
            if (BUILDING_SPRITES[type]) return BUILDING_SPRITES[type];
            const key = String(type).toLowerCase().replace(/[^a-z]/g, '');
            const aliasMap = {
                farm: BUILDING_SPRITES.Farm,
                lumberyard: BUILDING_SPRITES.Lumberyard,
                lumbermill: BUILDING_SPRITES.Lumberyard,
                quarry: BUILDING_SPRITES.Quarry,
                forge: BUILDING_SPRITES.Forge,
                citadel: BUILDING_SPRITES.Forge,
                runetower: BUILDING_SPRITES.RuneTower,
                barracks: BUILDING_SPRITES.Barracks,
            };
            return aliasMap[key] || null;
        }
        const TAB_META = {
            overview: ['Tổng quan hệ thống', 'Cloud Save Backend & SePay Commerce'],
            saves: ['Quản lý Cloud Saves', 'Giải nén dữ liệu từ Storage, tạo Snapshot & Rollback'],
            orders: ['Đơn hàng & SePay', 'Theo dõi thanh toán VietQR & cập nhật trạng thái giao hàng'],
            players: ['Người chơi & Bảo mật', 'Quản lý Cooldown, Sanctum Token & Nhật ký Tamper Logs'],
            simulator: ['API Simulator (Demo)', 'Kiểm thử trực tiếp 10 kịch bản Anti-Tamper, Concurrency & Rollback'],
            system: ['Hệ thống & Bảo trì R2', 'Trạng thái kết nối và các tác vụ dọn dẹp / đồng bộ'],
        };

        let currentLogFilter = 'all';
        let currentOrderFilter = 'all';

        function escapeHtml(str) {
            return String(str ?? '').replace(/[&<>"']/g, m => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[m]));
        }
        function formatVnd(n) {
            return new Intl.NumberFormat('vi-VN').format(Number(n) || 0) + '₫';
        }
        function showToast(msg) {
            const el = document.getElementById('toast');
            el.textContent = msg;
            el.classList.remove('hidden');
            clearTimeout(window._t);
            window._t = setTimeout(() => el.classList.add('hidden'), 2800);
        }
        function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

        function switchTab(tab) {
            if (!TAB_META[tab]) tab = 'overview';
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.add('hidden'));
            document.getElementById('panel-' + tab).classList.remove('hidden');

            document.querySelectorAll('.nav-item').forEach(b => b.classList.remove('active'));
            const navBtn = document.getElementById('nav-' + tab);
            if (navBtn) navBtn.classList.add('active');
            document.getElementById('mobile-nav').value = tab;

            document.getElementById('page-title').textContent = TAB_META[tab][0];
            document.getElementById('page-subtitle').textContent = TAB_META[tab][1];
            history.replaceState(null, '', '#' + tab);
        }

        function filterSaves() {
            const q = (document.getElementById('save-search').value || '').trim().toLowerCase();
            document.querySelectorAll('#saves-tbody tr[data-search]').forEach(tr => {
                tr.classList.toggle('hidden', q !== '' && !tr.dataset.search.includes(q));
            });
        }

        function filterOrders(st, btn) {
            currentOrderFilter = st;
            document.querySelectorAll('.order-filter').forEach(b => {
                b.className = 'order-filter cursor-pointer px-3 py-1.5 rounded bg-white border border-zinc-200 text-zinc-700 hover:bg-zinc-50';
            });
            if (btn) btn.className = 'order-filter cursor-pointer px-3 py-1.5 rounded bg-zinc-900 text-white font-medium';
            document.querySelectorAll('#orders-tbody tr[data-status]').forEach(tr => {
                tr.classList.toggle('hidden', st !== 'all' && tr.dataset.status !== st);
            });
        }

        function setLogFilter(sev) {
            currentLogFilter = sev;
            ['all', 'high', 'low'].forEach(k => {
                const b = document.getElementById('filter-' + k);
                b.className = k === sev
                    ? 'cursor-pointer px-2.5 py-1 rounded bg-zinc-900 text-white'
                    : 'cursor-pointer px-2.5 py-1 rounded bg-white border border-zinc-200 text-zinc-700';
            });
            document.querySelectorAll('#tamper-tbody tr[data-severity]').forEach(tr => {
                tr.classList.toggle('hidden', sev !== 'all' && tr.dataset.severity !== sev);
            });
        }

        async function updateOrderStatus(orderId, status) {
            const res = await fetch(`/admin/orders/${orderId}/status`, {
                method: 'PATCH',
                headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
                body: JSON.stringify({ status }),
            });
            const data = await res.json();
            showToast(data.message || 'Đã cập nhật đơn hàng');
            await refreshState();
        }

        async function inspectOrder(orderId) {
            const res = await fetch(`/admin/orders/${orderId}`, { headers: { 'Accept': 'application/json' } });
            const o = await res.json();
            document.getElementById('detail-modal-title').textContent = `Đơn hàng ${o.order_code}`;
            const itemsHtml = (o.items || []).map(i => `
                <div class="py-2 flex justify-between border-b border-zinc-100">
                    <div><strong class="text-zinc-900">${escapeHtml(i.name || i.sku)}</strong> <span class="text-zinc-500">(${escapeHtml(i.variant || '-')}) × ${Number(i.qty || 1)}</span></div>
                    <span class="font-mono-ops">${formatVnd(i.subtotal || 0)}</span>
                </div>`).join('');

            document.getElementById('detail-modal-body').innerHTML = `
                <div class="grid sm:grid-cols-2 gap-3 bg-zinc-50 border border-zinc-200 rounded p-3.5">
                    <div><span class="text-zinc-500 block">Khách hàng</span><strong class="text-zinc-900">${escapeHtml(o.customer_name)}</strong> (${escapeHtml(o.phone)})</div>
                    <div><span class="text-zinc-500 block">Email</span><span class="text-zinc-800">${escapeHtml(o.email)}</span></div>
                    <div class="sm:col-span-2"><span class="text-zinc-500 block">Địa chỉ</span><span class="text-zinc-800">${escapeHtml(o.address)}</span></div>
                    <div><span class="text-zinc-500 block">Đã thu / Tổng</span><strong class="font-mono-ops text-emerald-700">${formatVnd(o.paid_amount)} / ${formatVnd(o.total_vnd)}</strong></div>
                    <div><span class="text-zinc-500 block">SePay Ref / Gateway</span><span class="font-mono-ops">${escapeHtml(o.sepay_gateway || '-')} • ${escapeHtml(o.sepay_reference_code || '-')}</span></div>
                </div>
                <div><div class="font-semibold text-zinc-800 mb-1">Sản phẩm</div>${itemsHtml || '<div class="text-zinc-500">-</div>'}</div>
                <div>
                    <div class="font-semibold text-zinc-800 mb-1">Raw SePay Webhook Payload</div>
                    <pre class="bg-zinc-950 text-zinc-200 p-3 rounded font-mono-ops overflow-auto max-h-52">${escapeHtml(JSON.stringify(o.sepay_payload || { note: 'Chưa có webhook SePay cho đơn này' }, null, 2))}</pre>
                </div>`;
            document.getElementById('detail-modal').classList.remove('hidden');
        }

        async function inspectTamperLog(logId) {
            const res = await fetch(`/admin/tamper-logs/${logId}`, { headers: { 'Accept': 'application/json' } });
            const l = await res.json();
            document.getElementById('detail-modal-title').textContent = `Chi tiết Tamper Log #${l.id}`;
            document.getElementById('detail-modal-body').innerHTML = `
                <div class="grid sm:grid-cols-2 gap-3 bg-zinc-50 border border-zinc-200 rounded p-3.5 font-mono-ops">
                    <div><span class="text-zinc-500 block font-sans">Người chơi</span><strong>${escapeHtml(l.player)}</strong> (${escapeHtml(l.email)})</div>
                    <div><span class="text-zinc-500 block font-sans">Lý do / Rule</span><strong>${escapeHtml(l.reason)}</strong> (${escapeHtml(l.rule_code)})</div>
                    <div><span class="text-zinc-500 block font-sans">IP Address</span>${escapeHtml(l.ip_address)}</div>
                    <div><span class="text-zinc-500 block font-sans">Request ID</span>${escapeHtml(l.request_id)}</div>
                    <div class="sm:col-span-2"><span class="text-zinc-500 block font-sans">User-Agent</span><span class="break-all">${escapeHtml(l.user_agent)}</span></div>
                </div>
                <div>
                    <div class="font-semibold text-zinc-800 mb-1">Payload Snippet (≤ 1 KB)</div>
                    <pre class="bg-zinc-950 text-rose-200 p-3 rounded font-mono-ops overflow-auto max-h-56 whitespace-pre-wrap">${escapeHtml(l.payload_snippet || '(Không có payload)')}</pre>
                </div>`;
            document.getElementById('detail-modal').classList.remove('hidden');
        }

        async function playerAction(url) {
            const res = await fetch(url, { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } });
            const data = await res.json();
            showToast(data.message || 'Hoàn tất');
            await refreshState();
        }

        async function runSystemAction(url) {
            const res = await fetch(url, { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } });
            const data = await res.json();
            showToast(data.message || 'Đã chạy tác vụ');
            await refreshState();
        }

        async function inspectSave(id) {
            const res = await fetch(`/admin/saves/${id}`, { headers: { 'Accept': 'application/json' } });
            const data = await res.json();

            document.getElementById('save-modal-meta').textContent = `${data.player} • slot=${data.slot} • v${data.version} • turn=${data.turn_number} • ${data.file_size} B`;
            document.getElementById('save-json-content').textContent = JSON.stringify(data.game_data, null, 2);
            document.getElementById('save-rollback-msg').textContent = '';

            document.getElementById('manual-snap-btn').onclick = async () => {
                const r = await fetch(`/admin/saves/${id}/snapshot`, { method: 'POST', headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } });
                const d = await r.json();
                showToast(d.message || 'Đã tạo snapshot');
                await refreshState();
                await inspectSave(id);
            };

            const gd = data.game_data || {};
            const r = gd.resources || {};
            const buildings = gd.buildings || [];
            document.getElementById('save-visual-summary').innerHTML = `
                <div class="bg-zinc-50 border border-zinc-200 rounded p-3">
                    <div class="text-[11px] font-semibold text-zinc-500 mb-2">Tài nguyên trong bản Save</div>
                    <div class="grid grid-cols-2 gap-2 font-mono-ops text-xs">
                        <div class="flex items-center gap-2"><img src="/images/game/res-wood.png" class="w-5 h-5 object-contain" alt=""> Wood: <strong>${Number(r.wood ?? 0)}</strong></div>
                        <div class="flex items-center gap-2"><img src="/images/game/res-stone.png" class="w-5 h-5 object-contain" alt=""> Stone: <strong>${Number(r.stone ?? 0)}</strong></div>
                        <div class="flex items-center gap-2"><img src="/images/game/res-food.png" class="w-5 h-5 object-contain" alt=""> Food: <strong>${Number(r.food ?? 0)}</strong></div>
                        <div class="flex items-center gap-2"><img src="/images/game/res-sigil.png?v=2" class="w-4 h-4 object-contain" alt=""> Sigil: <strong class="text-amber-700">${Number(r.silver_sigil ?? 0)}</strong></div>
                    </div>
                </div>
                <div class="bg-zinc-50 border border-zinc-200 rounded p-3">
                    <div class="text-[11px] font-semibold text-zinc-500 mb-2">Công trình (${buildings.length})</div>
                    <div class="flex flex-wrap gap-2">
                        ${buildings.length ? buildings.map(b => {
                            const sprite = resolveBuildingSprite(b.type);
                            return `
                            <div class="flex items-center gap-1.5 px-2 py-1 bg-white border border-zinc-200 rounded text-xs">
                                ${sprite ? `<img src="${sprite}" class="w-5 h-5 object-contain" alt="">` : ''}
                                <span>${escapeHtml(b.type)}</span>
                                <span class="font-mono-ops text-zinc-500">Lv.${Number(b.level || 1)}</span>
                            </div>`;
                        }).join('') : '<span class="text-xs text-zinc-500">Chưa xây công trình</span>'}
                    </div>
                </div>`;

            const snapEl = document.getElementById('save-snapshots');
            snapEl.innerHTML = data.snapshots && data.snapshots.length
                ? data.snapshots.map(snap => `
                    <div class="px-3.5 py-2.5 flex flex-wrap items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <span class="font-mono-ops font-semibold text-zinc-900">v${snap.version}</span>
                            <span class="font-mono-ops text-zinc-500">T${snap.turn_number}</span>
                            <span class="px-1.5 py-0.5 rounded text-[11px] ${snap.is_milestone ? 'bg-amber-50 text-amber-800 border border-amber-200' : 'bg-zinc-100 text-zinc-700'}">${escapeHtml(snap.note)}</span>
                            <span class="font-mono-ops text-[11px] text-zinc-400">${escapeHtml(snap.created_at || '')}</span>
                        </div>
                        <button type="button" onclick="rollbackSnapshot(${data.id}, ${snap.id})" class="cursor-pointer px-2.5 py-1 bg-white hover:bg-zinc-100 border border-zinc-300 rounded font-mono-ops text-zinc-800">
                            Rollback → v${snap.version}
                        </button>
                    </div>`).join('')
                : '<div class="p-3.5 text-zinc-500">Chưa có snapshot nào.</div>';

            document.getElementById('save-modal').classList.remove('hidden');
        }

        async function rollbackSnapshot(saveId, snapshotId) {
            const msgEl = document.getElementById('save-rollback-msg');
            msgEl.textContent = 'Đang rollback...';
            const res = await fetch(`/admin/saves/${saveId}/rollback/${snapshotId}`, {
                method: 'POST',
                headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
            });
            const data = await res.json();
            msgEl.textContent = data.message || data.error || 'Xong';
            await refreshState();
            await inspectSave(saveId);
        }

        async function runSim(action, btnEl) {
            document.querySelectorAll('.sim-btn').forEach(b => b.classList.remove('active-sim'));
            if (btnEl) btnEl.classList.add('active-sim');

            const statusEl = document.getElementById('sim-status');
            const durationEl = document.getElementById('sim-duration');
            const replayBadge = document.getElementById('sim-replay-badge');
            const actionName = document.getElementById('sim-action-name');
            const reqBox = document.getElementById('sim-req-box');
            const outputEl = document.getElementById('sim-output');
            const tamperNote = document.getElementById('sim-tamper-note');

            statusEl.textContent = 'RUNNING';
            statusEl.className = 'px-2 py-0.5 rounded bg-zinc-800 text-amber-300';
            durationEl.textContent = '';
            actionName.textContent = action;
            replayBadge.classList.add('hidden');
            reqBox.classList.add('hidden');
            tamperNote.classList.add('hidden');
            outputEl.textContent = '// Đang gửi request đã ký HMAC-SHA256...';

            try {
                const res = await fetch('{{ route("admin.simulate") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' },
                    body: JSON.stringify({ action }),
                });
                const data = await res.json();
                statusEl.textContent = 'HTTP ' + data.status;
                statusEl.className = 'px-2 py-0.5 rounded font-semibold ' + (
                    data.status === 200 ? 'bg-emerald-950 text-emerald-300' :
                    data.status === 409 ? 'bg-amber-950 text-amber-300' :
                    'bg-rose-950 text-rose-300'
                );
                if (typeof data.duration_ms === 'number') durationEl.textContent = data.duration_ms + ' ms';
                if (data.idempotent_replay) replayBadge.classList.remove('hidden');
                if (data.request) {
                    reqBox.textContent = 'REQUEST  ' + JSON.stringify(data.request);
                    reqBox.classList.remove('hidden');
                }
                outputEl.textContent = JSON.stringify(data.response, null, 2);
                if (data.latest_tamper_log && data.status !== 200) {
                    const l = data.latest_tamper_log;
                    tamperNote.textContent = `TAMPER_LOG → [${String(l.severity).toUpperCase()}] ${l.reason} (${l.rule_code || '-'}) @ ${l.created_at}`;
                    tamperNote.classList.remove('hidden');
                }
                await refreshState();
            } catch (err) {
                statusEl.textContent = 'ERROR';
                outputEl.textContent = String(err);
            }
        }

        async function refreshState() {
            const res = await fetch('{{ route("admin.state") }}', { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const s = await res.json();

            document.getElementById('stat-saves').textContent = s.stats.total_saves;
            document.getElementById('badge-saves').textContent = s.stats.total_saves;
            document.getElementById('stat-size').textContent = s.stats.total_size_kb + ' KB';
            document.getElementById('stat-snapshots').textContent = s.stats.total_snapshots;
            document.getElementById('stat-tamper').textContent = s.stats.total_tamper;
            document.getElementById('badge-tamper').textContent = s.stats.total_tamper;
            document.getElementById('stat-conflicts').textContent = s.stats.total_conflicts;
            document.getElementById('stat-force').textContent = s.stats.total_force_overwrites;
            document.getElementById('stat-revenue').textContent = formatVnd(s.stats.revenue_vnd);
            document.getElementById('stat-orders-paid').textContent = s.stats.orders_paid;
            document.getElementById('stat-orders-pending').textContent = s.stats.orders_pending;
            document.getElementById('stat-orders-total').textContent = s.stats.orders_total;
            document.getElementById('badge-orders').textContent = s.stats.orders_total;
            document.getElementById('stat-idem').textContent = s.stats.idempotency_count;

            const maxRule = Math.max(1, ...(s.tamper_by_rule || []).map(r => r.total));
            document.getElementById('rule-breakdown').innerHTML = (s.tamper_by_rule || []).length
                ? s.tamper_by_rule.map(r => `
                    <div class="space-y-1">
                        <div class="flex items-center justify-between text-xs font-mono-ops">
                            <span class="text-zinc-800 font-medium">${escapeHtml(r.rule_code)}</span>
                            <span class="text-zinc-500">${r.total}</span>
                        </div>
                        <div class="h-2 bg-zinc-100 rounded overflow-hidden"><div class="h-full bg-zinc-800 rounded" style="width:${Math.round((r.total / maxRule) * 100)}%"></div></div>
                    </div>`).join('')
                : '<p class="text-xs text-zinc-500">Chưa có dữ liệu.</p>';

            document.getElementById('leaderboard-list').innerHTML = (s.leaderboard || []).length
                ? s.leaderboard.map(r => `
                    <div class="py-2.5 flex items-center justify-between">
                        <div><span class="font-mono-ops font-bold text-zinc-500 mr-2">#${r.rank}</span><span class="font-medium text-zinc-900">${escapeHtml(r.player_name)}</span></div>
                        <div class="font-mono-ops text-zinc-700 flex items-center gap-1.5">
                            <img src="/images/game/res-sigil.png?v=2" alt="" class="w-3.5 h-3.5 object-contain" aria-hidden="true">
                            <span>${r.silver_sigil}</span><span class="text-zinc-300">•</span><span>T${r.turn_number}</span>
                        </div>
                    </div>`).join('')
                : '<p class="py-4 text-zinc-500">Chưa có dữ liệu trong Redis.</p>';

            document.getElementById('saves-tbody').innerHTML = (s.saves || []).length
                ? s.saves.map(sv => `
                    <tr data-search="${escapeHtml((sv.player + ' ' + sv.email + ' ' + sv.slot_name).toLowerCase())}">
                        <td><div class="font-medium text-zinc-900">${escapeHtml(sv.player)}</div><div class="text-[11px] text-zinc-500">${escapeHtml(sv.email)}</div></td>
                        <td class="font-mono-ops text-zinc-800">${escapeHtml(sv.slot_name)}</td>
                        <td class="font-mono-ops">v${sv.version}</td>
                        <td class="font-mono-ops">${sv.turn_number}</td>
                        <td class="font-mono-ops text-zinc-600">${sv.file_size} B</td>
                        <td class="font-mono-ops text-zinc-500">${escapeHtml(sv.checksum)}</td>
                        <td class="font-mono-ops text-zinc-500">${escapeHtml(sv.updated_at || '-')}</td>
                        <td class="text-right"><button type="button" onclick="inspectSave(${sv.id})" class="cursor-pointer px-3 py-1 bg-zinc-900 hover:bg-zinc-700 text-white text-xs rounded">Chi tiết (${sv.snapshots_count})</button></td>
                    </tr>`).join('')
                : '<tr><td colspan="8" class="py-8 text-center text-zinc-500">Chưa có bản save nào.</td></tr>';

            const statusLabels = { pending: 'Chờ CK', underpaid: 'Thiếu tiền', paid: 'Đã thanh toán', shipped: 'Đã giao hàng', cancelled: 'Đã hủy' };
            document.getElementById('orders-tbody').innerHTML = (s.orders || []).length
                ? s.orders.map(o => `
                    <tr data-status="${escapeHtml(o.status)}">
                        <td class="font-mono-ops font-semibold text-zinc-900">${escapeHtml(o.order_code)}</td>
                        <td><div class="font-medium text-zinc-900">${escapeHtml(o.customer_name)}</div><div class="text-[11px] text-zinc-500">${escapeHtml(o.phone)}</div></td>
                        <td class="font-mono-ops"><span class="${o.paid_amount >= o.total_vnd ? 'text-emerald-700 font-semibold' : 'text-zinc-600'}">${formatVnd(o.paid_amount)}</span> <span class="text-zinc-400">/ ${formatVnd(o.total_vnd)}</span></td>
                        <td class="font-mono-ops text-xs text-zinc-600"><div>${escapeHtml(o.sepay_gateway)}</div><div class="text-[11px] text-zinc-400">${escapeHtml(o.sepay_reference_code)}</div></td>
                        <td><select onchange="updateOrderStatus(${o.id}, this.value)" class="text-xs border border-zinc-300 rounded px-2 py-1 bg-white font-medium">${Object.entries(statusLabels).map(([k, v]) => `<option value="${k}" ${o.status === k ? 'selected' : ''}>${v}</option>`).join('')}</select></td>
                        <td class="font-mono-ops text-xs text-zinc-500">${escapeHtml(o.created_at || '-')}</td>
                        <td class="text-right"><button type="button" onclick="inspectOrder(${o.id})" class="cursor-pointer px-2.5 py-1 border border-zinc-300 hover:bg-zinc-100 rounded text-xs text-zinc-700">Xem</button></td>
                    </tr>`).join('')
                : '<tr><td colspan="7" class="py-8 text-center text-zinc-500">Chưa có đơn hàng nào.</td></tr>';

            document.getElementById('players-tbody').innerHTML = (s.players || []).map(pl => `
                <tr>
                    <td><div class="font-medium text-zinc-900">${escapeHtml(pl.name)}</div><div class="text-[11px] text-zinc-500">${escapeHtml(pl.email)}</div></td>
                    <td><span class="text-[11px] px-2 py-0.5 rounded font-medium ${pl.is_admin ? 'bg-zinc-900 text-white' : 'bg-zinc-100 text-zinc-700'}">${pl.is_admin ? 'Admin' : 'Player'}</span></td>
                    <td class="font-mono-ops">${pl.saves_count}</td>
                    <td class="font-mono-ops ${pl.tamper_count > 0 ? 'text-rose-600 font-semibold' : 'text-zinc-500'}">${pl.tamper_count}</td>
                    <td class="font-mono-ops">${pl.tokens_count}</td>
                    <td>${pl.in_cooldown ? '<span class="text-[11px] px-2 py-0.5 rounded bg-rose-100 text-rose-700 font-semibold">Đang bị khóa</span>' : '<span class="text-[11px] px-2 py-0.5 rounded bg-emerald-50 text-emerald-700">Bình thường</span>'}</td>
                    <td class="text-right space-x-1.5">
                        <button type="button" onclick="playerAction('/admin/players/${pl.id}/clear-cooldown')" class="cursor-pointer px-2.5 py-1 border border-zinc-300 hover:bg-zinc-100 rounded text-xs">Gỡ Cooldown</button>
                        <button type="button" onclick="playerAction('/admin/players/${pl.id}/revoke-tokens')" class="cursor-pointer px-2.5 py-1 border border-rose-200 hover:bg-rose-50 text-rose-700 rounded text-xs">Thu hồi Token</button>
                    </td>
                </tr>`).join('');

            document.getElementById('tamper-tbody').innerHTML = (s.tamper_logs || []).length
                ? s.tamper_logs.map(l => `
                    <tr data-severity="${escapeHtml(l.severity)}">
                        <td class="font-mono-ops text-xs text-zinc-500">${escapeHtml(l.created_at || '-')}</td>
                        <td class="font-medium text-zinc-800">${escapeHtml(l.player)}</td>
                        <td class="text-zinc-900">${escapeHtml(l.reason)}</td>
                        <td class="font-mono-ops text-xs text-zinc-700">${escapeHtml(l.rule_code)}</td>
                        <td><span class="font-mono-ops text-[11px] px-2 py-0.5 rounded ${l.severity === 'high' ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-amber-50 text-amber-700 border border-amber-200'}">${escapeHtml(l.severity)}</span></td>
                        <td class="font-mono-ops text-xs text-zinc-500">${escapeHtml(l.request_id)}</td>
                        <td class="text-right"><button type="button" onclick="inspectTamperLog(${l.id})" class="cursor-pointer px-2.5 py-1 border border-zinc-300 hover:bg-zinc-100 rounded text-xs text-zinc-700">Xem</button></td>
                    </tr>`).join('')
                : '<tr><td colspan="7" class="py-8 text-center text-zinc-500">Chưa có nhật ký nào.</td></tr>';

            filterSaves();
            filterOrders(currentOrderFilter);
            setLogFilter(currentLogFilter);
        }

        document.addEventListener('keydown', e => {
            if (e.key === 'Escape') { closeModal('save-modal'); closeModal('detail-modal'); }
        });

        const initHash = window.location.hash.replace('#', '');
        if (TAB_META[initHash]) switchTab(initHash);
    </script>
</body>
</html>
