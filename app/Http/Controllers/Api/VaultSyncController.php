<?php

declare(strict_types=1);

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VaultSyncController extends Controller
{
    public function health(): JsonResponse
    {
        return response()->json([
            'status' => 'ok',
            'mode' => 'localhost-sqlite',
            'php' => PHP_VERSION,
            'laravel' => app()->version(),
        ]);
    }

    public function show(string $clientId): JsonResponse
    {
        if (! preg_match('/^[a-zA-Z0-9_-]{3,96}$/', $clientId)) {
            return response()->json(['error' => 'Invalid client identifier'], 422);
        }

        $row = DB::table('candidate_vaults')->where('client_id', $clientId)->first();
        if (! $row) {
            return response()->json(['found' => false, 'payload' => null], 200);
        }

        return response()->json([
            'found' => true,
            'client_id' => $row->client_id,
            'readiness_band' => $row->readiness_band,
            'payload' => json_decode((string) $row->vault_json, true),
            'updated_at' => $row->updated_at,
        ]);
    }

    public function upsert(Request $request, string $clientId): JsonResponse
    {
        if (! preg_match('/^[a-zA-Z0-9_-]{3,96}$/', $clientId)) {
            return response()->json(['error' => 'Invalid client identifier'], 422);
        }

        $validated = $request->validate([
            'payload' => ['required', 'array'],
            'readiness_band' => ['nullable', 'string', 'max:32'],
        ]);

        $now = now()->toDateTimeString();
        $json = json_encode($validated['payload'], JSON_UNESCAPED_UNICODE);
        if ($json === false || strlen($json) > 250000) {
            return response()->json(['error' => 'Vault payload exceeds 250 KB limit'], 422);
        }

        $existing = DB::table('candidate_vaults')->where('client_id', $clientId)->exists();
        if ($existing) {
            DB::table('candidate_vaults')->where('client_id', $clientId)->update([
                'vault_json' => $json,
                'readiness_band' => $validated['readiness_band'] ?? 'Foundation',
                'updated_at' => $now,
            ]);
        } else {
            DB::table('candidate_vaults')->insert([
                'client_id' => $clientId,
                'vault_json' => $json,
                'readiness_band' => $validated['readiness_band'] ?? 'Foundation',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        return response()->json(['synced' => true, 'client_id' => $clientId, 'updated_at' => $now]);
    }
}
