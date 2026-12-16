<?php

namespace App\Chapter7_FacadePattern\Models;

/**
 * Subsystem component: the facade drives this, the client never touches it directly.
 */
class Amplifier
{
    public function on(): string
    {
        return "Amplifier on<br>";
    }

    public function setStreamingPlayer(StreamingPlayer $player): string
    {
        return "Amplifier setting input to {$player->name}<br>";
    }

    public function setSurroundSound(): string
    {
        return "Amplifier surround sound on (5 speakers, 1 subwoofer)<br>";
    }

    public function setVolume(int $level): string
    {
        return "Amplifier setting volume to {$level}<br>";
    }

    public function off(): string
    {
        return "Amplifier off<br>";
    }
}
