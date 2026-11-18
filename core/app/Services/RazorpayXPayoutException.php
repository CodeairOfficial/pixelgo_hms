<?php

namespace App\Services;

/** Thrown when a RazorpayX Payout API call fails or is misconfigured. */
class RazorpayXPayoutException extends \Exception
{
    public function __construct(string $message, int $statusCode = 0, ?\Throwable $previous = null)
    {
        parent::__construct($message, $statusCode, $previous);
    }

    public function statusCode(): int
    {
        return $this->getCode();
    }
}
