<?php

namespace App\Interfaces;

interface PaymentGatewayInterface
{

    public function charge(float $amount, string $token): bool;
}
