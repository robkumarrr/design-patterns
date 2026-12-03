<?php

namespace App\Chapter9_IteratorPattern\Iterators;

use App\Chapter9_IteratorPattern\Interfaces\IIterator;
use App\Chapter9_IteratorPattern\Models\MenuItem;
use Illuminate\Support\Collection;

class DinnerMenuIterator implements IIterator
{
    private int $position;

    public function __construct(Collection $items)
    {
        $this->position = 0;
        $this->items = $items;
    }

    function hasNext(): bool
    {
        $this->position++;
        return $this->position < count($this->items);
    }

    function next(): MenuItem
    {
        return $this->items[$this->position];
    }

}
