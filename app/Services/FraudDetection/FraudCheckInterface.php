<?php

namespace App\Services\FraudDetection;

use Illuminate\Http\Request;

interface FraudCheckInterface
{

    public function check(Request $request): FraudCheckResult;
}
