<?php

namespace App\Exceptions;

use Exception;

class InvalidWorkflowStateException extends Exception
{
    public function __construct(string $message = '')
    {
        parent::__construct(
            $message ?: 'The requested workflow state transition is not allowed.'
        );
    }
}
