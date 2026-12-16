<?php

namespace App\Chapter4_FactoryPattern\Models;

/**
 * Product: every step returns its output as a string instead of echoing it,
 * so the store and controller can build up a proper Laravel response.
 */
abstract class Pizza
{
    public string $name;
    public string $dough;
    public string $sauce;
    public array $toppings;

    public function prepare(): string
    {
        return "Preparing {$this->name}...<br>";
    }

    public function bake(): string
    {
        return "Baking {$this->name}...<br>";
    }

    public function cut(): string
    {
        return "Cutting {$this->name}...<br>";
    }

    public function box(): string
    {
        return "Boxing {$this->name}...<br>";
    }

    public function getName(): string
    {
        return $this->name;
    }

    /**
     * Shared by the concrete pizzas: lists the dough, sauce and toppings.
     */
    protected function describeIngredients(): string
    {
        $output = "Preparing {$this->name}<br>";
        $output .= "Tossing {$this->dough}...<br>";
        $output .= "Adding {$this->sauce}...<br>";
        $output .= 'Adding toppings:<br>';

        foreach ($this->toppings as $topping) {
            $output .= "{$topping}<br>";
        }

        return $output;
    }
}
