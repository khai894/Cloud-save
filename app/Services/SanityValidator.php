<?php

namespace App\Services;

use App\Exceptions\ApiException;
use App\Models\GameSave;
use App\Models\TamperLog;
use App\Models\User;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;

class SanityValidator
{
    public function validate(User $user, string $slot, array $newGameData, ?GameSave $current): void
    {
        $newTurn = (int) $newGameData['turn_number'];
        $newResources = $newGameData['resources'];
        $newBuildings = $newGameData['buildings'] ?? [];
        $newSigils = $newGameData['unlocked_sigils'] ?? [];

        // R4: Resources must be non-negative integers
        foreach (['wood', 'stone', 'food', 'silver_sigil'] as $res) {
            if (! isset($newResources[$res]) || (int) $newResources[$res] < 0) {
                $this->fail($user, $slot, 'Negative Resource', 'NEGATIVE_RESOURCE', $newGameData);
            }
        }

        // First save: check initial caps, initial building levels, and initial sigil unlocks
        if ($current === null) {
            $caps = config('crown_of_ash.initial_cap', []);
            foreach ($caps as $res => $cap) {
                if ((int) ($newResources[$res] ?? 0) > $cap) {
                    $this->fail($user, $slot, 'Initial Resource Spike', 'RESOURCE_SPIKE', $newGameData);
                }
            }

            $maxInitLevels = (int) config('crown_of_ash.initial_max_building_levels', 6);
            if ($this->sumBuildingLevels($newBuildings) > $maxInitLevels) {
                $this->fail($user, $slot, 'Initial Building Spike', 'BUILDING_SPIKE', $newGameData);
            }

            $maxSigilUnlock = (int) config('crown_of_ash.max_sigil_unlock_per_save', 2);
            if (count($newSigils) > $maxSigilUnlock) {
                $this->fail($user, $slot, 'Initial Sigil Spike', 'INVALID_SIGIL', $newGameData);
            }

            return;
        }

        $currentTurn = (int) $current->turn_number;
        $deltaTurn = $newTurn - $currentTurn;

        // R1: Turn cannot regress
        if ($deltaTurn < 0) {
            $this->fail($user, $slot, 'Turn Regression', 'TURN_REGRESSION', $newGameData);
        }

        // R2: Turn jump cannot exceed max_turn_jump
        $maxTurnJump = (int) config('crown_of_ash.max_turn_jump', 5);
        if ($deltaTurn > $maxTurnJump) {
            $this->fail($user, $slot, 'Turn Jump Too Large', 'TURN_JUMP_TOO_LARGE', $newGameData);
        }

        $currentResources = $current->resources ?? [];
        $currentBuildings = $current->sanity_state['buildings'] ?? [];

        // R3: If turn_number is unchanged, resources cannot increase
        if ($deltaTurn === 0) {
            foreach (['wood', 'stone', 'food', 'silver_sigil'] as $res) {
                if ((int) $newResources[$res] > (int) ($currentResources[$res] ?? 0)) {
                    $this->fail($user, $slot, 'Resource Gain Without Turn', 'RESOURCE_GAIN_WITHOUT_TURN', $newGameData);
                }
            }
        } else {
            // R5: Allowed resource gain formula
            $this->validateResourceGains($user, $slot, $newResources, $currentResources, $currentBuildings, $deltaTurn, $newGameData);
        }

        // R7: Building level/count increase cannot exceed max_build_per_turn * max(1, deltaTurn)
        $maxBuildPerTurn = (int) config('crown_of_ash.max_build_per_turn', 2);
        $allowedBuildGain = $maxBuildPerTurn * max(1, $deltaTurn);
        $buildingLevelGain = $this->sumBuildingLevels($newBuildings) - $this->sumBuildingLevels($currentBuildings);
        if ($buildingLevelGain > $allowedBuildGain) {
            $this->fail($user, $slot, 'Building Spike', 'BUILDING_SPIKE', $newGameData);
        }

        // R8: Unlocked sigils cannot be lost, and newly unlocked sigils cannot exceed max_sigil_unlock_per_save
        $currentSigils = $current->sanity_state['unlocked_sigils'] ?? [];
        if (count(array_diff($currentSigils, $newSigils)) > 0) {
            $this->fail($user, $slot, 'Sigil Regression', 'INVALID_SIGIL', $newGameData);
        }

        $maxSigilUnlock = (int) config('crown_of_ash.max_sigil_unlock_per_save', 2);
        $newSigilGains = array_diff($newSigils, $currentSigils);
        if (count($newSigilGains) > $maxSigilUnlock) {
            $this->fail($user, $slot, 'Sigil Unlock Spike', 'INVALID_SIGIL', $newGameData);
        }
    }

    private function sumBuildingLevels(array $buildings): int
    {
        $total = 0;
        foreach ($buildings as $b) {
            $total += (int) ($b['level'] ?? 0);
        }

        return $total;
    }

    private function validateResourceGains(
        User $user,
        string $slot,
        array $newResources,
        array $currentResources,
        array $currentBuildings,
        int $deltaTurn,
        array $newGameData
    ): void {
        $baseIncome = config('crown_of_ash.base_income', []);
        $production = config('crown_of_ash.production', []);
        $tolerance = (float) config('crown_of_ash.tolerance', 1.5);
        $eventAllowance = config('crown_of_ash.event_allowance', []);

        foreach (['wood', 'stone', 'food'] as $res) {
            $incomePerTurn = (int) ($baseIncome[$res] ?? 0);
            foreach ($currentBuildings as $b) {
                $type = $b['type'] ?? '';
                $level = (int) ($b['level'] ?? 0);
                $incomePerTurn += ((int) ($production[$type][$res] ?? 0)) * $level;
            }

            $allowedGain = (int) ceil($incomePerTurn * $deltaTurn * $tolerance) + (int) ($eventAllowance[$res] ?? 0);
            $gain = max(0, (int) $newResources[$res] - (int) ($currentResources[$res] ?? 0));

            if ($gain > $allowedGain) {
                $this->fail($user, $slot, 'Resource Spike', 'RESOURCE_SPIKE', $newGameData);
            }
        }

        // Silver sigil hard cap per save
        $maxSigilGain = (int) config('crown_of_ash.max_silver_sigil_gain_per_save', 2);
        $sigilGain = max(0, (int) $newResources['silver_sigil'] - (int) ($currentResources['silver_sigil'] ?? 0));
        if ($sigilGain > $maxSigilGain) {
            $this->fail($user, $slot, 'Silver Sigil Spike', 'RESOURCE_SPIKE', $newGameData);
        }
    }

    private function fail(User $user, string $slot, string $reason, string $ruleCode, array $payload): never
    {
        $requestId = request()->attributes->get('request_id') ?? request()->header('X-Request-Id');

        TamperLog::create([
            'user_id' => $user->id,
            'slot_name' => $slot,
            'reason' => $reason,
            'rule_code' => $ruleCode,
            'severity' => 'high',
            'action_taken' => 'blocked',
            'ip_address' => request()->ip(),
            'user_agent' => Str::limit((string) request()->userAgent(), 250),
            'request_id' => $requestId,
            'payload_snippet' => Str::limit(json_encode($payload), 1000),
        ]);

        if (config('crown_of_ash.cooldown_enabled', true)) {
            $threshold = (int) config('crown_of_ash.cooldown_threshold', 5);
            $windowMinutes = (int) config('crown_of_ash.cooldown_window_minutes', 10);
            $cooldownMinutes = (int) config('crown_of_ash.cooldown_duration_minutes', 15);

            $recentCount = TamperLog::where('user_id', $user->id)
                ->where('severity', 'high')
                ->where('created_at', '>=', now()->subMinutes($windowMinutes))
                ->count();

            if ($recentCount >= $threshold) {
                try {
                    Cache::put("coa:cooldown:{$user->id}", true, now()->addMinutes($cooldownMinutes));
                } catch (\Throwable) {
                    // Ignore cache errors
                }
            }
        }

        throw new ApiException(
            'SANITY_VIOLATION',
            "Phát hiện dữ liệu bất thường ({$ruleCode}).",
            403,
            ['rule' => $ruleCode]
        );
    }
}
