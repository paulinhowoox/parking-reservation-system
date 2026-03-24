<?php

use App\Jobs\ExpireReservationsJob;
use Illuminate\Support\Facades\Schedule;

Schedule::call(function () {
    dispatch(new ExpireReservationsJob());
})->everyMinute();
