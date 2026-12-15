<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Redis;

class LeaderboardService
{
    private const KEY = 'coa:leaderboard:silver_sigil';

    public function updateScore(User $user, int $silverSigil, int $turnNumber): void
    {
        // Composite score: silver_sigil * 100000 + turn_number (higher sigil wins, tie-breaker higher turn)
        $score = ($silverSigil * 100000) + $turnNumber;
        Redis::zadd(self::KEY, $score, (string) $user->id);
    }

    public function top(int $limit = 10): array
    {
        $entries = Redis::zrevrange(self::KEY, 0, $limit - 1, 'WITHSCORES');
        if (empty($entries)) {
            return [];
        }

        $userIds = array_map('intval', array_keys($entries));
        $users = User::whereIn('id', $userIds)->pluck('name', 'id');

        $result = [];
        $rank = 1;
        foreach ($entries as $userId => $score) {
            $intScore = (int) $score;
            $result[] = [
                'rank' => $rank++,
                'user_id' => (int) $userId,
                'player_name' => $users[(int) $userId] ?? "Player #{$userId}",
                'silver_sigil' => intdiv($intScore, 100000),
                'turn_number' => $intScore % 100000,
            ];
        }

        return $result;
    }
}
