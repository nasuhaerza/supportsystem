<?php

namespace App\Exceptions;

use Exception;

class InvalidStatusTransitionException extends Exception
{
    public function __construct(string $from, string $to)
    {
        parent::__construct(
            "Transisi status dari '{$from}' ke '{$to}' tidak diizinkan."
        );
    }
}
