<?php

namespace App\Services\Payment;

use App\Interfaces\PaymentGatewayInterface;
use Illuminate\Support\Facades\Log;

class StripePaymentGateway implements PaymentGatewayInterface
{
    public function charge(float $amount, string $token): bool
    {


        Log::info("Stripe Charge: Processing \${$amount} with token: {$token}");


        return true;
    }
}
