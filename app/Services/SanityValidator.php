<?php

namespace App\Services;

use App\Exceptions\ApiException;
use App\Models\GameSave;
use App\Models\TamperLog;
use App\Models\User;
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

        // First save: check initial caps only
        if ($current === null) {
            $caps = config('crown_of_ash.initial_cap', []);
            foreach ($caps as $res => $cap) {
                if ((int) ($newResources[$res] ?? 0) > $cap) {
                    $this->fail($user, $slot, 'Initial Resource Spike', 'RESOURCE_SPIKE', $newGameData);
                }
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

        // R3: If turn_number is unchanged, resources cannot increase
        if ($deltaTurn === 0) {
            foreach (['wood', 'stone', 'food', 'silver_sigil'] as $res) {
                if ((int) $newResources[$res] > (int) ($currentResources[$res] ?? 0)) {
                    $this->fail($user, $slot, 'Resource Gain Without Turn', 'RESOURCE_GAIN_WITHOUT_TURN', $newGameData);
                }
            }
        } else {
            // R5: Allowed resource gain formula
            $this->validateResourceGains($user, $slot, $newResources, $currentResources, $current->sanity_state['buildings'] ?? [], $deltaTurn, $newGameData);
        }

        // R8: Unlocked sigils cannot be lost
        $currentSigils = $current->sanity_state['unlocked_sigils'] ?? [];
        if (count(array_diff($currentSigils, $newSigils)) > 0) {
            $this->fail($user, $slot, 'Sigil Regression', 'INVALID_SIGIL', $newGameData);
        }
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
        TamperLog::create([
            'user_id' => $user->id,
            'slot_name' => $slot,
            'reason' => $reason,
            'rule_code' => $ruleCode,
            'severity' => 'high',
            'action_taken' => 'blocked',
            'ip_address' => request()->ip(),
            'user_agent' => Str::limit((string) request()->userAgent(), 250),
            'request_id' => request()->header('X-Request-Id'),
            'payload_snippet' => Str::limit(json_encode($payload), 1000),
        ]);

        throw new ApiException(
            'SANITY_VIOLATION',
            "Phát hiện dữ liệu bất thường ({$ruleCode}).",
            403,
            ['rule' => $ruleCode]
        );
    }
}
