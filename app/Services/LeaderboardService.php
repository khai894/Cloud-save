<?php

namespace App\Services;

use App\Models\GameSave;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redis;
use Throwable;

class LeaderboardService
{
    private const KEY = 'coa:leaderboard:silver_sigil';

    public function updateScore(User $user, int $silverSigil, int $turnNumber): void
    {
        $score = ($silverSigil * 100000) + $turnNumber;

        try {
            Redis::zadd(self::KEY, $score, (string) $user->id);
        } catch (Throwable $e) {
            Log::warning('Leaderboard Redis update skipped: ' . $e->getMessage());
        }
    }

    public function top(int $limit = 10): array
    {
        try {
            // phpredis requires ['WITHSCORES' => true] (or boolean true); string 'WITHSCORES' is ignored!
            $entries = Redis::zrevrange(self::KEY, 0, $limit - 1, ['WITHSCORES' => true]);
        } catch (Throwable $e) {
            Log::warning('Leaderboard Redis read skipped: ' . $e->getMessage());

            return [];
        }

        if (empty($entries) || ! is_array($entries)) {
            return [];
        }

        $userIds = array_values(array_filter(array_map('intval', array_keys($entries)), fn (int $id) => $id > 0));
        if (empty($userIds)) {
            return [];
        }

        $users = User::whereIn('id', $userIds)->pluck('name', 'id');

        $result = [];
        $rank = 1;
        foreach ($entries as $userId => $score) {
            $uid = (int) $userId;
            if ($uid <= 0 || ! isset($users[$uid])) {
                continue;
            }
            $intScore = (int) round((float) $score);
            $result[] = [
                'rank' => $rank++,
                'user_id' => $uid,
                'player_name' => $users[$uid],
                'silver_sigil' => intdiv($intScore, 100000),
                'turn_number' => $intScore % 100000,
            ];
        }

        return $result;
    }

    public function rebuildFromDatabase(): int
    {
        $bestByUser = [];

        foreach (GameSave::select(['user_id', 'turn_number', 'resources'])->cursor() as $save) {
            $sigil = (int) ($save->resources['silver_sigil'] ?? 0);
            $score = ($sigil * 100000) + (int) $save->turn_number;

            if (! isset($bestByUser[$save->user_id]) || $score > $bestByUser[$save->user_id]) {
                $bestByUser[$save->user_id] = $score;
            }
        }

        try {
            Redis::del(self::KEY);
            foreach ($bestByUser as $userId => $score) {
                Redis::zadd(self::KEY, $score, (string) $userId);
            }
        } catch (Throwable $e) {
            Log::warning('Leaderboard rebuild failed: ' . $e->getMessage());
        }

        return count($bestByUser);
    }
}
