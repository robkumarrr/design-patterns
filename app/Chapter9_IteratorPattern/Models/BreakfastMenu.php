<?php

namespace App\Chapter9_IteratorPattern\Models;

use App\Chapter9_IteratorPattern\Interfaces\IIterator;
use App\Chapter9_IteratorPattern\Interfaces\Menu;
use App\Chapter9_IteratorPattern\Iterators\BreakfastMenuIterator;

class BreakfastMenu implements Menu
{

    public array $items = [];

    function __construct()
    {
        $this->items = [
            new MenuItem("Pancakes", 10, 153, true),
            new MenuItem("Waffles", 53, 153, true),
            new MenuItem("Eggs Benedict", 7, 153, false),
        ];

    }

    function createIterator(): IIterator
    {
        return new BreakfastMenuIterator($this->items);
    }
}
