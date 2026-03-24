<?php

namespace App\Exceptions;

class InvalidReservationTimeException extends \Exception
{
    public function __construct(
        string $message = 'Reservation cannot be created in the past.',
        int $code = 422
    ) {
        parent::__construct($message, $code);
    }
}
