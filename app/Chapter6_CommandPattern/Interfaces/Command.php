<?php

namespace App\Chapter6_CommandPattern\Interfaces;

/**
 * The Command Interface
 * All commands must implement these methods. Each returns what the
 * receiver did, so the invoker can hand it back to the controller.
 */
interface Command
{
    public function execute(): string;

    public function undo(): string;
}
