<?php

namespace App\Chapter9_IteratorPattern\Iterators;

use App\Chapter9_IteratorPattern\Interfaces\IIterator;
use App\Chapter9_IteratorPattern\Models\MenuItem;
use Illuminate\Support\Collection;

class DinnerMenuIterator implements IIterator
{
    private int $position;

    public function __construct(private Collection $items)
    {
        $this->position = 0;
    }

    function hasNext(): bool
    {
        return $this->position < count($this->items);
    }

    function next(): MenuItem
    {
        $item = $this->items[$this->position];
        $this->position++;

        return $item;
    }

}
