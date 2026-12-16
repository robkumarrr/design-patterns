<?php

namespace App\Chapter7_FacadePattern\Models;

/**
 * Subsystem component.
 */
class Projector
{
    public function on(): string
    {
        return "Projector on<br>";
    }

    public function wideScreenMode(): string
    {
        return "Projector in widescreen mode (16x9 aspect ratio)<br>";
    }

    public function off(): string
    {
        return "Projector off<br>";
    }
}
