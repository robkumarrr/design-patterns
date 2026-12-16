<?php

namespace App\Chapter7_AdapterPattern\Interfaces;

/**
 * Target: the interface the client expects.
 */
interface IDuck
{
    public function quack(): string;

    public function fly(): string;
}
