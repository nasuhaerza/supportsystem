<?php

namespace App\Exceptions;

use Exception;

class InconsistentAHPMatrixException extends Exception
{
    public function __construct(
        private readonly float $consistencyRatio,
        string $message = ''
    ) {
        parent::__construct(
            $message ?: "AHP matrix is inconsistent. CR = {$consistencyRatio} exceeds the maximum allowed value of 0.1."
        );
    }

    public function getConsistencyRatio(): float
    {
        return $this->consistencyRatio;
    }
}
