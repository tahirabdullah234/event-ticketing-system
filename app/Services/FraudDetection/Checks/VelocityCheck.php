<?php

namespace App\Services\FraudDetection\Checks;

use App\Models\Ticket;
use App\Services\FraudDetection\FraudCheckInterface;
use App\Services\FraudDetection\FraudCheckResult;
use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\FraudSetting;

class VelocityCheck implements FraudCheckInterface
{
    private const MAX_ATTEMPTS_PER_HOUR = 5;

    public function check(Request $request): FraudCheckResult
    {
        $ip = $request->ip();
        $user = $request->user();

        $query = Ticket::where('created_at', '>=', Carbon::now()->subHour());
$limit = FraudSetting::where('key', 'max_velocity_per_hour')->value('value') ?? 5;
        $limit = (int) $limit;

        if (!$user) {
return FraudCheckResult::pass(); 
        }

        
        $txCount = Ticket::where('user_id', $user->id)
            ->where('created_at', '>=', Carbon::now()->subHour())
            ->count();

$limit = \App\Models\FraudSetting::where('key', 'max_velocity_per_hour')->value('value') ?? 5;

if ($txCount >= (int)$limit) {
             return FraudCheckResult::fail("Transaction limit exceeded (Max {$limit}/hr)", ['count' => $txCount, 'limit' => (int)$limit]);
        }

        return FraudCheckResult::pass();
    }
}
