<?php

namespace App\Chapter4_FactoryPattern\Controllers;

use App\Chapter4_FactoryPattern\Models\PizzaPizzaPizzaPizzaStore;
use App\Chapter4_FactoryPattern\Models\PizzaPizzaPizzaStore;
use App\Http\Controllers\Controller;

class PizzaController extends Controller
{
    public function index()
    {
        $pizzaPizzaStore = new PizzaPizzaPizzaStore();
        $pizzaPizzaPizzaStore = new PizzaPizzaPizzaPizzaStore();

        $output = '<b>Bob ordered a pepperoni pizza:</b><br>';
        $output .= $pizzaPizzaStore->orderPizza('pepperoni');

        $output .= '<br><b>Ted ordered a cheese pizza:</b><br>';
        $output .= $pizzaPizzaPizzaStore->orderPizza('cheese');

        return response($output);
    }
}
