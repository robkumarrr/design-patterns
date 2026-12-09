<?php

namespace App\Chapter9_IteratorPattern\Controllers;

use App\Chapter9_IteratorPattern\Models\BreakfastMenu;
use App\Chapter9_IteratorPattern\Models\DinnerMenu;
use App\Chapter9_IteratorPattern\Models\Waitress;
use App\Http\Controllers\Controller;

class IteratorController extends Controller
{
    public function index()
    {
        $waitress = new Waitress(new BreakfastMenu(), new DinnerMenu());

        return $waitress->printMenu();
    }
}
