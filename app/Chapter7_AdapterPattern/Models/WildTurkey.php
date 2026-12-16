<?php

namespace App\Chapter7_AdapterPattern\Models;

use App\Chapter7_AdapterPattern\Interfaces\ITurkey;

class WildTurkey implements ITurkey
{
    public function gobble(): string
    {
        return 'Gobble Gobble<br>';
    }

    public function fly(): string
    {
        return 'Flap weakly<br>';
    }
}
