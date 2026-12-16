<?php

namespace Database\Seeders;

use App\Models\GameSave;
use App\Models\Order;
use App\Models\SaveSnapshot;
use App\Models\User;
use App\Models\Wishlist;
use App\Services\LeaderboardService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class DemoPlayersSeeder extends Seeder
{
    public function run(): void
    {
        $diskName = config('crown_of_ash.save_disk', 'local');
        $disk = Storage::disk($diskName);

        $players = [
            [
                'name' => 'Kaelen Vệ Binh',
                'email' => 'kaelen.top1@crownofash.test',
                'password' => 'CoaPlayer@01',
                'silver_sigil' => 48,
                'turn' => 74,
                'version' => 14,
                'wood' => 1420, 'stone' => 1180, 'valor' => 960,
                'sigils' => ['ember_sigil', 'blood_pact', 'ash_crown', 'void_ward'],
                'wishlist' => ['COA-ART-01', 'COA-DECK-01', 'COA-PINS-04'],
                'order' => ['code' => 'COADEMO01PAID', 'sku' => 'COA-ART-01', 'name' => 'Artbook Bìa Cứng — Biên Niên Sử Aurelia', 'variant' => 'Bản Collector (Hộp cứng)', 'price' => 790000, 'status' => 'paid', 'phone' => '0912000001', 'address' => '18 Lý Thường Kiệt, Quận Hoàn Kiếm, Hà Nội', 'hours_ago' => 36],
            ],
            [
                'name' => 'Minh Khôi Aurelia',
                'email' => 'minhkhoi@crownofash.test',
                'password' => 'CoaPlayer@02',
                'silver_sigil' => 44,
                'turn' => 68,
                'version' => 12,
                'wood' => 1280, 'stone' => 1040, 'valor' => 880,
                'sigils' => ['ember_sigil', 'ash_crown', 'void_ward'],
                'wishlist' => ['COA-HOOD-01', 'COA-DECK-01'],
                'order' => ['code' => 'COADEMO02SHIP', 'sku' => 'COA-HOOD-01', 'name' => 'Áo Hoodie Crown of Ash — Obsidian Edition', 'variant' => 'Size L', 'price' => 680000, 'status' => 'shipped', 'phone' => '0912000002', 'address' => '45 Nguyễn Huệ, Quận 1, TP. Hồ Chí Minh', 'hours_ago' => 52],
            ],
            [
                'name' => 'Lyra Bóng Đêm',
                'email' => 'lyra.night@crownofash.test',
                'password' => 'CoaPlayer@03',
                'silver_sigil' => 41,
                'turn' => 63,
                'version' => 11,
                'wood' => 1190, 'stone' => 980, 'valor' => 820,
                'sigils' => ['blood_pact', 'ash_crown', 'void_ward'],
                'wishlist' => ['COA-PINS-04'],
                'order' => ['code' => 'COADEMO03PAID', 'sku' => 'COA-DECK-01', 'name' => 'Bộ Bài Cổ Ngữ — Bàn Tiệc Bóng Tối', 'variant' => 'Bản Hộp Gỗ + Khăn trải bàn', 'price' => 490000, 'status' => 'paid', 'phone' => '0912000003', 'address' => '72 Bạch Đằng, Quận Hải Châu, Đà Nẵng', 'hours_ago' => 28],
            ],
            [
                'name' => 'Trần Gia Bảo',
                'email' => 'giabao.tran@crownofash.test',
                'password' => 'CoaPlayer@04',
                'silver_sigil' => 37,
                'turn' => 59,
                'version' => 10,
                'wood' => 1050, 'stone' => 910, 'valor' => 760,
                'sigils' => ['ember_sigil', 'blood_pact', 'ash_crown'],
                'wishlist' => ['COA-ART-02', 'COA-HOOD-01'],
                'order' => ['code' => 'COADEMO04PEND', 'sku' => 'COA-PINS-04', 'name' => 'Bộ 4 Pin Kim Loại — Tứ Đại Cổ Ấn', 'variant' => 'Bộ 4 chiếc + Khay nhung', 'price' => 350000, 'status' => 'pending', 'phone' => '0912000004', 'address' => '210 Phố Huế, Quận Hai Bà Trưng, Hà Nội', 'hours_ago' => 4],
            ],
            [
                'name' => 'Soren Tro Tàn',
                'email' => 'soren.ash@crownofash.test',
                'password' => 'CoaPlayer@05',
                'silver_sigil' => 34,
                'turn' => 54,
                'version' => 9,
                'wood' => 980, 'stone' => 860, 'valor' => 710,
                'sigils' => ['ember_sigil', 'void_ward'],
                'wishlist' => ['COA-DECK-01', 'COA-MAT-01'],
                'order' => null,
            ],
            [
                'name' => 'Nguyễn Thảo Vy',
                'email' => 'thaovy.ng@crownofash.test',
                'password' => 'CoaPlayer@06',
                'silver_sigil' => 31,
                'turn' => 49,
                'version' => 8,
                'wood' => 890, 'stone' => 780, 'valor' => 650,
                'sigils' => ['blood_pact', 'void_ward'],
                'wishlist' => ['COA-ART-01'],
                'order' => ['code' => 'COADEMO06PAID', 'sku' => 'COA-PINS-04', 'name' => 'Bộ 4 Pin Kim Loại — Tứ Đại Cổ Ấn', 'variant' => 'Kèm hộp trưng bày mica', 'price' => 350000, 'status' => 'paid', 'phone' => '0912000006', 'address' => '15 Lạch Tray, Quận Ngô Quyền, Hải Phòng', 'hours_ago' => 19],
            ],
            [
                'name' => 'Đức Anh Chiến Thuật',
                'email' => 'ducanh.tac@crownofash.test',
                'password' => 'CoaPlayer@07',
                'silver_sigil' => 28,
                'turn' => 45,
                'version' => 7,
                'wood' => 840, 'stone' => 730, 'valor' => 610,
                'sigils' => ['ash_crown', 'ember_sigil'],
                'wishlist' => ['COA-HOOD-01'],
                'order' => null,
            ],
            [
                'name' => 'Veyra Cổ Ngữ',
                'email' => 'veyra.rune@crownofash.test',
                'password' => 'CoaPlayer@08',
                'silver_sigil' => 25,
                'turn' => 42,
                'version' => 7,
                'wood' => 790, 'stone' => 690, 'valor' => 570,
                'sigils' => ['ember_sigil', 'blood_pact'],
                'wishlist' => ['COA-DECK-01', 'COA-ART-02'],
                'order' => ['code' => 'COADEMO08PEND', 'sku' => 'COA-DECK-01', 'name' => 'Bộ Bài Cổ Ngữ — Bàn Tiệc Bóng Tối', 'variant' => 'Bản Tiêu Chuẩn', 'price' => 490000, 'status' => 'pending', 'phone' => '0912000008', 'address' => '88 Đường Láng, Quận Đống Đa, Hà Nội', 'hours_ago' => 2],
            ],
            [
                'name' => 'Lê Hoàng Nam',
                'email' => 'hoangnam.le@crownofash.test',
                'password' => 'CoaPlayer@09',
                'silver_sigil' => 22,
                'turn' => 38,
                'version' => 6,
                'wood' => 720, 'stone' => 640, 'valor' => 520,
                'sigils' => ['void_ward'],
                'wishlist' => [],
                'order' => null,
            ],
            [
                'name' => 'Phạm Khánh Linh',
                'email' => 'khanhlinh.p@crownofash.test',
                'password' => 'CoaPlayer@10',
                'silver_sigil' => 19,
                'turn' => 34,
                'version' => 5,
                'wood' => 660, 'stone' => 580, 'valor' => 470,
                'sigils' => ['ember_sigil'],
                'wishlist' => ['COA-PINS-04', 'COA-ART-01'],
                'order' => null,
            ],
            [
                'name' => 'Darius Hộ Thành',
                'email' => 'darius.citadel@crownofash.test',
                'password' => 'CoaPlayer@11',
                'silver_sigil' => 16,
                'turn' => 29,
                'version' => 5,
                'wood' => 590, 'stone' => 530, 'valor' => 420,
                'sigils' => ['ash_crown'],
                'wishlist' => ['COA-HOOD-01'],
                'order' => null,
            ],
            [
                'name' => 'Vũ Quang Huy',
                'email' => 'quanghuy.vu@crownofash.test',
                'password' => 'CoaPlayer@12',
                'silver_sigil' => 14,
                'turn' => 25,
                'version' => 4,
                'wood' => 510, 'stone' => 460, 'valor' => 380,
                'sigils' => ['blood_pact'],
                'wishlist' => [],
                'order' => null,
            ],
            [
                'name' => 'Hải Yến Săn Boss',
                'email' => 'haiyen.boss@crownofash.test',
                'password' => 'CoaPlayer@13',
                'silver_sigil' => 11,
                'turn' => 21,
                'version' => 3,
                'wood' => 440, 'stone' => 390, 'valor' => 310,
                'sigils' => ['void_ward'],
                'wishlist' => ['COA-ART-02'],
                'order' => null,
            ],
            [
                'name' => 'Tuấn Kiệt Tân Binh',
                'email' => 'tuankiet.new@crownofash.test',
                'password' => 'CoaPlayer@14',
                'silver_sigil' => 8,
                'turn' => 15,
                'version' => 2,
                'wood' => 350, 'stone' => 300, 'valor' => 240,
                'sigils' => ['ember_sigil'],
                'wishlist' => [],
                'order' => null,
            ],
            [
                'name' => 'Ngọc Mai Khởi Hành',
                'email' => 'ngocmai.start@crownofash.test',
                'password' => 'CoaPlayer@15',
                'silver_sigil' => 5,
                'turn' => 10,
                'version' => 2,
                'wood' => 260, 'stone' => 220, 'valor' => 170,
                'sigils' => [],
                'wishlist' => ['COA-DECK-01'],
                'order' => null,
            ],
        ];

        foreach ($players as $idx => $p) {
            $user = User::updateOrCreate(
                ['email' => $p['email']],
                [
                    'name' => $p['name'],
                    'password' => Hash::make($p['password']),
                ]
            );
            $user->role = 'player';
            $user->is_admin = false;
            $user->save();

            $tier = $p['turn'] >= 45 ? 3 : ($p['turn'] >= 22 ? 2 : 1);
            $buildings = [
                ['type' => 'Farm', 'level' => min(3, $tier)],
                ['type' => 'Lumberyard', 'level' => min(3, $tier)],
                ['type' => 'Quarry', 'level' => min(3, $tier)],
                ['type' => 'Forge', 'level' => max(1, min(3, $tier))],
                ['type' => 'RuneTower', 'level' => max(1, min(3, count($p['sigils'])))],
                ['type' => 'Barracks', 'level' => max(1, $tier - 1)],
            ];

            $resources = [
                'wood' => $p['wood'],
                'stone' => $p['stone'],
                'food' => $p['valor'],
                'silver_sigil' => $p['silver_sigil'],
            ];

            $gameData = [
                'turn_number' => $p['turn'],
                'phase' => $idx % 2 === 0 ? 'day_kingdom' : 'night_card_battle',
                'resources' => $resources,
                'buildings' => $buildings,
                'unlocked_sigils' => $p['sigils'],
                'best_hand' => $p['silver_sigil'] >= 35 ? 'Crown of Ash' : ($p['silver_sigil'] >= 20 ? 'Marching Horde' : 'Grand Warhost'),
                'bosses_defeated' => intdiv($p['turn'], 8),
            ];

            $json = json_encode($gameData, JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR);
            $checksum = hash('sha256', $json);
            $compressed = gzencode($json, 6);
            $fileSize = strlen($compressed);
            $objectPath = sprintf('saves/%d/slot_1/seed-%s.json.gz', $user->id, Str::slug($p['email']));

            try {
                $disk->put($objectPath, $compressed);
            } catch (\Throwable) {
                // Continue seeding DB even if remote disk is momentarily unavailable
            }

            $save = GameSave::updateOrCreate(
                ['user_id' => $user->id, 'slot_name' => 'slot_1'],
                [
                    'version' => $p['version'],
                    'turn_number' => $p['turn'],
                    'resources' => $resources,
                    'sanity_state' => [
                        'buildings' => $buildings,
                        'unlocked_sigils' => $p['sigils'],
                    ],
                    'r2_path' => $objectPath,
                    'checksum' => $checksum,
                    'file_size' => $fileSize,
                ]
            );

            // Seed a milestone snapshot so Admin "Chi tiết" & Rollback can be tested
            SaveSnapshot::updateOrCreate(
                ['game_save_id' => $save->id, 'version' => max(1, $p['version'] - 1)],
                [
                    'turn_number' => max(1, $p['turn'] - 5),
                    'r2_path' => $objectPath,
                    'checksum' => $checksum,
                    'note' => 'Auto: before Boss Turn ' . max(5, $p['turn'] - 5),
                    'is_milestone' => true,
                    'created_at' => now()->subHours($idx + 2),
                ]
            );

            // Seed wishlists
            foreach ($p['wishlist'] as $sku) {
                Wishlist::firstOrCreate([
                    'user_id' => $user->id,
                    'product_sku' => $sku,
                ]);
            }

            // Seed sample merch orders for selected players
            if ($p['order'] !== null) {
                $ord = $p['order'];
                $isPaid = in_array($ord['status'], ['paid', 'shipped'], true);
                $createdAt = now()->subHours($ord['hours_ago']);

                $order = Order::updateOrCreate(
                    ['order_code' => $ord['code']],
                    [
                        'user_id' => $user->id,
                        'customer_name' => $p['name'],
                        'email' => $p['email'],
                        'phone' => $ord['phone'],
                        'address' => $ord['address'],
                        'items' => [[
                            'sku' => $ord['sku'],
                            'name' => $ord['name'],
                            'variant' => $ord['variant'],
                            'qty' => 1,
                            'unit_price' => $ord['price'],
                            'subtotal' => $ord['price'],
                        ]],
                        'total_vnd' => $ord['price'],
                        'paid_amount' => $isPaid ? $ord['price'] : 0,
                        'status' => $ord['status'],
                        'sepay_gateway' => $isPaid ? 'MBBank' : null,
                        'sepay_reference_code' => $isPaid ? ('FT261216DEMO' . str_pad((string) ($idx + 1), 2, '0', STR_PAD_LEFT)) : null,
                        'paid_at' => $isPaid ? $createdAt->copy()->addMinutes(2) : null,
                    ]
                );
                $order->created_at = $createdAt;
                $order->save();
            }
        }

        // Rebuild Redis leaderboard so all 15 players appear immediately
        app(LeaderboardService::class)->rebuildFromDatabase();
    }
}
