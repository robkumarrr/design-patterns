<?php

namespace App\Chapter9_IteratorPattern\Models;

use App\Chapter9_IteratorPattern\Interfaces\IIterator;
use App\Chapter9_IteratorPattern\Interfaces\Menu;
use App\Chapter9_IteratorPattern\Iterators\DinnerMenuIterator;
use Illuminate\Support\Collection;

class DinnerMenu implements Menu
{

    public Collection $items;

    function __construct()
    {
        $this->items = collect([
            new MenuItem("Pizza", 10, 153, false),
            new MenuItem("Scallops", 53, 153, false),
            new MenuItem("Tacos", 7, 153, true),
        ]);

    }

    function createIterator(): IIterator
    {
        return new DinnerMenuIterator($this->items);
        // TODO: Implement createIterator() method.
        // return new DinerMenuIterator();
    }
}
