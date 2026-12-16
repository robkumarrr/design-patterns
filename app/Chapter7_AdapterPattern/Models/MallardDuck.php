<?php

namespace App\Chapter7_AdapterPattern\Models;

use App\Chapter7_AdapterPattern\Interfaces\IDuck;

class MallardDuck implements IDuck
{
    public function quack(): string
    {
        return 'Quack Quack<br>';
    }

    public function fly(): string
    {
        return 'Flap<br>';
    }
}
