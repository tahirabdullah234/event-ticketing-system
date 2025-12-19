<?php

namespace App\Services\FraudDetection;

use App\Models\FraudAttempt;
use App\Services\FraudDetection\Checks\IpBlacklistCheck;
use App\Services\FraudDetection\Checks\VelocityCheck;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class FraudDetectionService
{
    private array $checks = [];

    public function __construct()
    {
        
        $this->checks = [
            new IpBlacklistCheck(),
            new VelocityCheck(),
        ];
    }

    public function check(Request $request): FraudCheckResult
    {
        return $this->performChecks($request);
    }

    private function performChecks(Request $request): FraudCheckResult
    {
        foreach ($this->checks as $check) {
            $result = $check->check($request);

            if ($result->isFraudulent) {
                $this->logFraudAttempt($request, $result);
                return $result;
            }
        }

        return FraudCheckResult::pass();
    }

    private function logFraudAttempt(Request $request, FraudCheckResult $result): void
    {
        FraudAttempt::create([
            'user_id' => $request->user()?->id,
            'ip_address' => $request->ip(),
            'reason' => $result->reason,
            'details' => $result->details,
            'detected_at' => now(),
        ]);

        Log::warning('Fraud attempt blocked', [
            'ip' => $request->ip(),
            'reason' => $result->reason,
        ]);
    }
}
