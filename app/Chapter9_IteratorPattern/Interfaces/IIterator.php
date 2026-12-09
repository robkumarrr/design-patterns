<?php

namespace App\Chapter9_IteratorPattern\Interfaces;

use App\Chapter9_IteratorPattern\Models\MenuItem;

interface IIterator
{
    function hasNext(): bool;
    function next(): MenuItem;

}
