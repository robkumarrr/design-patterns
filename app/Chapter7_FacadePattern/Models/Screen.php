<?php

namespace App\Chapter7_FacadePattern\Models;

/**
 * Subsystem component.
 */
class Screen
{
    public function down(): string
    {
        return "Theater screen going down<br>";
    }

    public function up(): string
    {
        return "Theater screen going up<br>";
    }
}
