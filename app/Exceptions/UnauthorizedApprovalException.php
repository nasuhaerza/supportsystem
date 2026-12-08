<?php

namespace App\Exceptions;

use Exception;

class UnauthorizedApprovalException extends Exception
{
    public function __construct(string $message = '')
    {
        parent::__construct(
            $message ?: 'You are not authorized to approve this step or it is not your turn.'
        );
    }
}
