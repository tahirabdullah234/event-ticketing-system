<?php

namespace App\Services\FraudDetection;

class FraudCheckResult
{
    public function __construct(
        public bool $isFraudulent,
        public ?string $reason = null,
        public ?array $details = null
    ) {}

    public static function pass(): self
    {
        return new self(false);
    }

    public static function fail(string $reason, array $details = []): self
    {
        return new self(true, $reason, $details);
    }
}
