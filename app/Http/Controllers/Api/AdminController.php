<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BlacklistIpRequest;
use App\Http\Resources\BlacklistedIpResource;
use App\Http\Resources\FraudAttemptResource;
use App\Models\BlacklistedIp;
use App\Models\FraudAttempt;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class AdminController extends Controller
{
    public function indexFraudLogs(): AnonymousResourceCollection
    {
        $logs = FraudAttempt::latest()->paginate(20);
        return FraudAttemptResource::collection($logs);
    }

    public function blacklistIp(BlacklistIpRequest $request): JsonResponse
    {
        $blacklistedIp = BlacklistedIp::create([
            'ip_address' => $request->ip_address,
        ]);

        return response()->json([
            'message' => 'IP Address blacklisted successfully',
            'data' => new BlacklistedIpResource($blacklistedIp),
        ], 201);
    }

    public function unblacklistIp(string $ip): JsonResponse
    {
        $deleted = BlacklistedIp::where('ip_address', $ip)->delete();

        if (! $deleted) {
            return response()->json(['message' => 'IP not found in blacklist'], 404);
        }

        return response()->json(['message' => 'IP removed from blacklist']);
    }
}
