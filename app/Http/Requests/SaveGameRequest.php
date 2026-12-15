<?php

namespace App\Http\Requests;

use App\Exceptions\ApiException;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SaveGameRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $maxBuildingLevel = config('crown_of_ash.max_building_level', 3);
        $buildingWhitelist = config('crown_of_ash.building_whitelist', []);
        $sigilWhitelist = config('crown_of_ash.sigil_whitelist', []);
        $allowedPhases = config('crown_of_ash.allowed_phases', []);
        $allowedMilestones = config('crown_of_ash.allowed_milestones', []);

        return [
            'base_version' => ['required', 'integer', 'min:0'],
            'force_overwrite' => ['sometimes', 'boolean'],
            'milestone' => ['nullable', 'string', Rule::in($allowedMilestones)],

            'game_data' => ['required', 'array'],
            'game_data.turn_number' => ['required', 'integer', 'min:0', 'max:100000'],
            'game_data.phase' => ['required', 'string', Rule::in($allowedPhases)],

            // Note: negative integers are intentionally allowed past schema validation
            // so SanityValidator (R4) blocks them with 403 NEGATIVE_RESOURCE + tamper_log.
            'game_data.resources' => ['required', 'array'],
            'game_data.resources.wood' => ['required', 'integer', 'max:1000000'],
            'game_data.resources.stone' => ['required', 'integer', 'max:1000000'],
            'game_data.resources.food' => ['required', 'integer', 'max:1000000'],
            'game_data.resources.silver_sigil' => ['required', 'integer', 'max:1000000'],

            'game_data.buildings' => ['sometimes', 'array', 'max:30'],
            'game_data.buildings.*.slot' => ['required', 'integer', 'min:1', 'distinct'],
            'game_data.buildings.*.type' => ['required', 'string', Rule::in($buildingWhitelist)],
            'game_data.buildings.*.level' => ['required', 'integer', 'min:1', "max:{$maxBuildingLevel}"],

            'game_data.unlocked_sigils' => ['sometimes', 'array'],
            'game_data.unlocked_sigils.*' => ['string', Rule::in($sigilWhitelist), 'distinct'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            $allowedTopKeys = ['base_version', 'force_overwrite', 'milestone', 'game_data'];
            $extraTopKeys = array_diff(array_keys($this->all()), $allowedTopKeys);
            if (! empty($extraTopKeys)) {
                $validator->errors()->add('payload', 'Chứa khóa lạ không được phép: ' . implode(', ', $extraTopKeys));
            }

            $gameData = $this->input('game_data');
            if (is_array($gameData)) {
                $allowedGameKeys = ['turn_number', 'phase', 'resources', 'buildings', 'unlocked_sigils'];
                $extraGameKeys = array_diff(array_keys($gameData), $allowedGameKeys);
                if (! empty($extraGameKeys)) {
                    $validator->errors()->add('game_data', 'Chứa khóa lạ trong game_data: ' . implode(', ', $extraGameKeys));
                }

                $resources = $gameData['resources'] ?? null;
                if (is_array($resources)) {
                    $allowedResKeys = ['wood', 'stone', 'food', 'silver_sigil'];
                    $extraResKeys = array_diff(array_keys($resources), $allowedResKeys);
                    if (! empty($extraResKeys)) {
                        $validator->errors()->add('game_data.resources', 'Chứa tài nguyên không hợp lệ: ' . implode(', ', $extraResKeys));
                    }
                }
            }
        });
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new ApiException(
            'VALIDATION_FAILED',
            'Dữ liệu save không hợp lệ.',
            422,
            ['errors' => $validator->errors()->toArray()]
        );
    }
}
