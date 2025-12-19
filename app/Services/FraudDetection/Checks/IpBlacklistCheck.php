<?php

namespace App\Services\FraudDetection\Checks;

use App\Services\FraudDetection\FraudCheckInterface;
use App\Services\FraudDetection\FraudCheckResult;
use Illuminate\Http\Request;

class IpBlacklistCheck implements FraudCheckInterface
{
    public function check(Request $request): FraudCheckResult
    {
        $ip = $request->ip();

        if (\App\Models\BlacklistedIp::where('ip_address', $ip)->exists()) {
             return FraudCheckResult::fail('IP Address is blacklisted (DB)', ['ip' => $ip]);
        }

        return FraudCheckResult::pass();
    }
}
