<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\SaveGameRequest;
use App\Services\SaveService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Str;

class SaveController extends Controller
{
    public function __construct(
        private readonly SaveService $saveService,
    ) {}

    public function store(SaveGameRequest $request, string $slot): JsonResponse
    {
        $save = $this->saveService->save($request->user(), $slot, $request->validated());

        return response()->json([
            'data' => [
                'slot' => $save->slot_name,
                'version' => $save->version,
                'turn_number' => $save->turn_number,
                'checksum' => $save->checksum,
                'updated_at' => $save->updated_at?->toIso8601String(),
            ],
            'request_id' => $request->attributes->get('request_id') ?? $request->header('X-Request-Id', (string) Str::uuid()),
        ]);
    }

    public function show(Request $request, string $slot): JsonResponse|Response
    {
        $result = $this->saveService->load($request->user(), $slot, $request->header('If-None-Match'));
        $save = $result['save'];

        if (! empty($result['not_modified'])) {
            return response()->noContent(304)->header('ETag', $save->checksum);
        }

        return response()->json([
            'data' => [
                'version' => $save->version,
                'turn_number' => $save->turn_number,
                'checksum' => $save->checksum,
                'updated_at' => $save->updated_at?->toIso8601String(),
                'game_data' => $result['game_data'],
            ],
            'request_id' => $request->attributes->get('request_id') ?? $request->header('X-Request-Id', (string) Str::uuid()),
        ])->header('ETag', $save->checksum);
    }

    public function snapshots(Request $request, string $slot): JsonResponse
    {
        return response()->json([
            'data' => $this->saveService->snapshots($request->user(), $slot),
            'request_id' => $request->attributes->get('request_id') ?? $request->header('X-Request-Id', (string) Str::uuid()),
        ]);
    }

    public function rollback(Request $request, string $slot, int $snapshotId): JsonResponse
    {
        $validated = $request->validate([
            'base_version' => ['required', 'integer', 'min:0'],
        ]);

        $save = $this->saveService->rollback(
            $request->user(),
            $slot,
            $snapshotId,
            (int) $validated['base_version']
        );

        return response()->json([
            'data' => [
                'slot' => $save->slot_name,
                'version' => $save->version,
                'turn_number' => $save->turn_number,
                'checksum' => $save->checksum,
                'updated_at' => $save->updated_at?->toIso8601String(),
            ],
            'request_id' => $request->attributes->get('request_id') ?? $request->header('X-Request-Id', (string) Str::uuid()),
        ]);
    }
}
