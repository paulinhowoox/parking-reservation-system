<?php

namespace App\Exceptions;

class InvalidReservationTimeException extends \Exception
{
    protected $message = 'Reservation cannot be created in the past.';
}
