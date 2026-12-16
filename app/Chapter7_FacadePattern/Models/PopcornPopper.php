<?php

namespace App\Chapter7_FacadePattern\Models;

/**
 * Subsystem component.
 */
class PopcornPopper
{
    public function on(): string
    {
        return "Popcorn popper on<br>";
    }

    public function pop(): string
    {
        return "Popcorn popper popping popcorn!<br>";
    }

    public function off(): string
    {
        return "Popcorn popper off<br>";
    }
}
