<?php

namespace App\Chapter9_IteratorPattern\Interfaces;

interface Menu
{
    function createIterator(): IIterator;
}
