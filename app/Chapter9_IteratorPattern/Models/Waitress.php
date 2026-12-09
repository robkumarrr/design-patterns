<?php

namespace App\Chapter9_IteratorPattern\Models;

use App\Chapter9_IteratorPattern\Interfaces\IIterator;
use staabm\SideEffectsDetector\SideEffect;

class Waitress
{
    public function __construct(private BreakfastMenu $breakfastMenu, private DinnerMenu $dinnerMenu)
    {

    }

    public function printMenu(): string {
        $breakfastIterator = $this->breakfastMenu->createIterator();
        $dinnerIterator = $this->dinnerMenu->createIterator();

        $menu = '--- Breakfast Menu ---<br>';

        while ($breakfastIterator->hasNext()) {
            $menu .= $breakfastIterator->next()->name . '<br>';
        }

        $menu .= '--- Dinner Menu ---<br>';

        while($dinnerIterator->hasNext()) {
            $menu .= $dinnerIterator->next()->name . '<br>';
        }

        return $menu;
    }

}
