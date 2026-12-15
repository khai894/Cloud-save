<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Crown of Ash — Cloud Save Dashboard & Simulator</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0e1015] text-[#d4d7dd] min-h-screen antialiased">
    <header class="border-b border-[#252a34] bg-[#14171f] sticky top-0 z-20">
        <div class="max-w-7xl mx-auto px-6 h-14 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <h1 class="font-bold text-base text-white tracking-tight">Crown of Ash <span class="text-[#c8aa6e] font-normal text-xs ml-1">Cloud Save Console</span></h1>
            </div>
            <a href="{{ route('home') }}" class="text-xs text-[#c8aa6e] hover:underline">← Về trang Wiki Game</a>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-8 space-y-8">
        <!-- Overview Stats -->
        <section class="grid grid-cols-2 md:grid-cols-4 gap-4">
            <div class="p-4 rounded-xl bg-slate-900 border border-slate-800">
                <p class="text-xs text-slate-400">Tổng Save Slots</p>
                <p class="text-2xl font-bold text-white mt-1">{{ $stats['total_saves'] }}</p>
            </div>
            <div class="p-4 rounded-xl bg-slate-900 border border-slate-800">
                <p class="text-xs text-slate-400">Tổng Snapshots (Queue)</p>
                <p class="text-2xl font-bold text-sky-400 mt-1">{{ $stats['total_snapshots'] }}</p>
            </div>
            <div class="p-4 rounded-xl bg-slate-900 border border-slate-800">
                <p class="text-xs text-slate-400">Lượt Bị Chặn Hack</p>
                <p class="text-2xl font-bold text-rose-400 mt-1">{{ $stats['total_tamper'] }}</p>
            </div>
            <div class="p-4 rounded-xl bg-slate-900 border border-slate-800">
                <p class="text-xs text-slate-400">Force Overwrite (Audit)</p>
                <p class="text-2xl font-bold text-amber-400 mt-1">{{ $stats['total_conflicts'] }}</p>
            </div>
        </section>

        <!-- Demo Simulator -->
        <section class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <h2 class="text-lg font-bold text-amber-400 mb-1">Demo Simulator (Gọi API Thật)</h2>
            <p class="text-xs text-slate-400 mb-5">Bấm từng nút để giả lập hành vi từ Unity Client / Hacker và xem phản ứng của Laravel Server.</p>

            <div class="grid md:grid-cols-2 gap-6">
                <div class="space-y-2.5">
                    <button onclick="runSim('valid_save')" class="w-full text-left px-4 py-3 rounded-xl bg-emerald-500/10 hover:bg-emerald-500/20 border border-emerald-500/30 text-emerald-300 text-sm font-medium transition">
                        1. Lưu game hợp lệ (Tăng Turn &amp; Tài nguyên chuẩn)
                    </button>
                    <button onclick="runSim('hack_resource')" class="w-full text-left px-4 py-3 rounded-xl bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/30 text-rose-300 text-sm font-medium transition">
                        2. Giả lập Hack tài nguyên (Sửa wood = 99,999 → 403 Sanity)
                    </button>
                    <button onclick="runSim('invalid_hmac')" class="w-full text-left px-4 py-3 rounded-xl bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/30 text-rose-300 text-sm font-medium transition">
                        3. Giả lập Sửa gói tin / Sai chữ ký HMAC (→ 403 Invalid Signature)
                    </button>
                    <button onclick="runSim('replay_old')" class="w-full text-left px-4 py-3 rounded-xl bg-rose-500/10 hover:bg-rose-500/20 border border-rose-500/30 text-rose-300 text-sm font-medium transition">
                        4. Giả lập Replay Attack (Timestamp cũ 2 phút → 403 Replay)
                    </button>
                    <button onclick="runSim('conflict_409')" class="w-full text-left px-4 py-3 rounded-xl bg-amber-500/10 hover:bg-amber-500/20 border border-amber-500/30 text-amber-300 text-sm font-medium transition">
                        5. Giả lập 2 máy lưu đè nhau (base_version cũ → 409 Conflict)
                    </button>
                    <button onclick="runSim('force_overwrite')" class="w-full text-left px-4 py-3 rounded-xl bg-sky-500/10 hover:bg-sky-500/20 border border-sky-500/30 text-sky-300 text-sm font-medium transition">
                        6. Ép ghi đè (force_overwrite = true → 200 + Audit Log)
                    </button>
                </div>

                <div class="bg-slate-950 border border-slate-800 rounded-xl p-4 flex flex-col">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-xs font-semibold text-slate-400">SERVER RESPONSE</span>
                        <span id="sim-status" class="text-xs px-2 py-0.5 rounded bg-slate-800 text-slate-300">Chưa chạy</span>
                    </div>
                    <pre id="sim-output" class="text-xs text-slate-300 overflow-auto max-h-72 font-mono flex-1">Bấm một nút bên trái để xem kết quả...</pre>
                </div>
            </div>
        </section>

        <!-- Leaderboard & Saves -->
        <section class="grid md:grid-cols-3 gap-6">
            <!-- Redis Leaderboard -->
            <div class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
                <h2 class="text-base font-bold text-white mb-4">Top 10 Leaderboard (Redis)</h2>
                @if (empty($leaderboard))
                    <p class="text-xs text-slate-500">Chưa có dữ liệu xếp hạng.</p>
                @else
                    <div class="space-y-2 text-xs">
                        @foreach ($leaderboard as $row)
                            <div class="flex items-center justify-between p-2.5 rounded-lg bg-slate-950 border border-slate-800">
                                <span><strong class="text-amber-400">#{{ $row['rank'] }}</strong> {{ $row['player_name'] }}</span>
                                <span class="text-slate-300">{{ $row['silver_sigil'] }} Sigil • T{{ $row['turn_number'] }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Cloud Save Inspector -->
            <div class="md:col-span-2 bg-slate-900 border border-slate-800 rounded-2xl p-6">
                <h2 class="text-base font-bold text-white mb-4">Cloud Save Inspector</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-xs text-left">
                        <thead class="text-slate-400 border-b border-slate-800">
                            <tr>
                                <th class="py-2">Player</th>
                                <th class="py-2">Slot</th>
                                <th class="py-2">Ver</th>
                                <th class="py-2">Turn</th>
                                <th class="py-2">Size</th>
                                <th class="py-2 text-right">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-800/70">
                            @forelse ($saves as $save)
                                <tr>
                                    <td class="py-2.5">{{ $save->user->name ?? 'User #' . $save->user_id }}</td>
                                    <td class="py-2.5 font-mono text-amber-300">{{ $save->slot_name }}</td>
                                    <td class="py-2.5">v{{ $save->version }}</td>
                                    <td class="py-2.5">{{ $save->turn_number }}</td>
                                    <td class="py-2.5">{{ $save->file_size }} B</td>
                                    <td class="py-2.5 text-right">
                                        <button onclick="inspectSave({{ $save->id }})" class="px-2.5 py-1 rounded bg-slate-800 hover:bg-slate-700 text-sky-300">Xem JSON</button>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="py-4 text-center text-slate-500">Chưa có bản save nào.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- Tamper Logs -->
        <section class="bg-slate-900 border border-slate-800 rounded-2xl p-6">
            <h2 class="text-base font-bold text-rose-400 mb-4">Nhật Ký Chống Gian Lận &amp; Audit (tamper_logs)</h2>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="text-slate-400 border-b border-slate-800">
                        <tr>
                            <th class="py-2">Thời gian</th>
                            <th class="py-2">Player</th>
                            <th class="py-2">Lý do</th>
                            <th class="py-2">Rule</th>
                            <th class="py-2">Mức độ</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-800/70">
                        @forelse ($tamperLogs as $log)
                            <tr>
                                <td class="py-2 text-slate-400">{{ $log->created_at?->format('H:i:s d/m') }}</td>
                                <td class="py-2">{{ $log->user->name ?? 'Guest' }}</td>
                                <td class="py-2 font-medium text-white">{{ $log->reason }}</td>
                                <td class="py-2 font-mono text-amber-300">{{ $log->rule_code ?? '-' }}</td>
                                <td class="py-2">
                                    <span class="px-2 py-0.5 rounded {{ $log->severity === 'high' ? 'bg-rose-500/20 text-rose-300' : 'bg-amber-500/20 text-amber-300' }}">
                                        {{ $log->severity }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-4 text-center text-slate-500">Chưa có log nào.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <!-- JSON Modal -->
    <div id="json-modal" class="hidden fixed inset-0 bg-black/70 z-50 flex items-center justify-center p-4">
        <div class="bg-slate-900 border border-slate-700 rounded-2xl max-w-2xl w-full p-6 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="font-bold text-white">Nội dung Save JSON (Giải nén từ Storage)</h3>
                <button onclick="document.getElementById('json-modal').classList.add('hidden')" class="text-slate-400 hover:text-white">✕</button>
            </div>
            <pre id="modal-json-content" class="bg-slate-950 p-4 rounded-xl text-xs text-emerald-300 overflow-auto max-h-96 font-mono"></pre>
        </div>
    </div>

    <script>
        async function runSim(action) {
            const statusEl = document.getElementById('sim-status');
            const outputEl = document.getElementById('sim-output');
            statusEl.textContent = 'Đang gửi...';
            outputEl.textContent = '...';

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
            statusEl.className = 'text-xs px-2 py-0.5 rounded font-bold ' + (data.status === 200 ? 'bg-emerald-500/20 text-emerald-300' : 'bg-rose-500/20 text-rose-300');
            outputEl.textContent = JSON.stringify(data.response, null, 2);
        }

        async function inspectSave(id) {
            const res = await fetch(`/dashboard/saves/${id}`);
            const data = await res.json();
            document.getElementById('modal-json-content').textContent = JSON.stringify(data, null, 2);
            document.getElementById('json-modal').classList.remove('hidden');
        }
    </script>
</body>
</html>
