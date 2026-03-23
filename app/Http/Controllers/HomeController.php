<?php

namespace App\Http\Controllers;

use App\Models\Car;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function root()
    {
        $cars = Car::orderBy('name', 'asc');
        $cars = $cars->paginate(10);

        return $cars;
    }
}
