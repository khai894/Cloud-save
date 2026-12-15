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

            'game_data.resources' => ['required', 'array'],
            'game_data.resources.wood' => ['required', 'integer', 'min:0', 'max:1000000'],
            'game_data.resources.stone' => ['required', 'integer', 'min:0', 'max:1000000'],
            'game_data.resources.food' => ['required', 'integer', 'min:0', 'max:1000000'],
            'game_data.resources.silver_sigil' => ['required', 'integer', 'min:0', 'max:1000000'],

            'game_data.buildings' => ['sometimes', 'array', 'max:30'],
            'game_data.buildings.*.slot' => ['required', 'integer', 'min:1', 'distinct'],
            'game_data.buildings.*.type' => ['required', 'string', Rule::in($buildingWhitelist)],
            'game_data.buildings.*.level' => ['required', 'integer', 'min:1', "max:{$maxBuildingLevel}"],

            'game_data.unlocked_sigils' => ['sometimes', 'array'],
            'game_data.unlocked_sigils.*' => ['string', Rule::in($sigilWhitelist), 'distinct'],
        ];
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
