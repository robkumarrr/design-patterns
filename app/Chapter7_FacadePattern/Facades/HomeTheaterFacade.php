<?php

namespace App\Chapter7_FacadePattern\Facades;

use App\Chapter7_FacadePattern\Models\Amplifier;
use App\Chapter7_FacadePattern\Models\PopcornPopper;
use App\Chapter7_FacadePattern\Models\Projector;
use App\Chapter7_FacadePattern\Models\Screen;
use App\Chapter7_FacadePattern\Models\StreamingPlayer;
use App\Chapter7_FacadePattern\Models\TheaterLights;

/**
 * Facade: one simple interface over the whole home theater subsystem.
 *
 * Not to be confused with Laravel's Illuminate\Support\Facades, which are
 * static proxies to objects in the service container, not the GoF Facade.
 */
class HomeTheaterFacade
{
    public function __construct(
        protected Amplifier $amp,
        protected StreamingPlayer $player,
        protected Projector $projector,
        protected Screen $screen,
        protected TheaterLights $lights,
        protected PopcornPopper $popper,
    ) {
    }

    public function watchMovie(string $movie): string
    {
        $output = "<i>Get ready to watch a movie...</i><br>";
        $output .= $this->popper->on();
        $output .= $this->popper->pop();
        $output .= $this->lights->dim(10);
        $output .= $this->screen->down();
        $output .= $this->projector->on();
        $output .= $this->projector->wideScreenMode();
        $output .= $this->amp->on();
        $output .= $this->amp->setStreamingPlayer($this->player);
        $output .= $this->amp->setSurroundSound();
        $output .= $this->amp->setVolume(5);
        $output .= $this->player->on();
        $output .= $this->player->play($movie);

        return $output;
    }

    public function endMovie(): string
    {
        $output = "<i>Shutting movie theater down...</i><br>";
        $output .= $this->popper->off();
        $output .= $this->lights->on();
        $output .= $this->screen->up();
        $output .= $this->projector->off();
        $output .= $this->amp->off();
        $output .= $this->player->stop();
        $output .= $this->player->off();

        return $output;
    }
}
