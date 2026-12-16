<?php

namespace App\Chapter7_FacadePattern\Models;

/**
 * Subsystem component.
 */
class TheaterLights
{
    public function dim(int $level): string
    {
        return "Theater ceiling lights dimming to {$level}%<br>";
    }

    public function on(): string
    {
        return "Theater ceiling lights on<br>";
    }
}
