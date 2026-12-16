<?php

namespace App\Chapter7_FacadePattern\Models;

/**
 * Subsystem component.
 */
class StreamingPlayer
{
    public string $name = 'Streaming Player';

    public function on(): string
    {
        return "{$this->name} on<br>";
    }

    public function play(string $movie): string
    {
        return "{$this->name} playing \"{$movie}\"<br>";
    }

    public function stop(): string
    {
        return "{$this->name} stopped<br>";
    }

    public function off(): string
    {
        return "{$this->name} off<br>";
    }
}
