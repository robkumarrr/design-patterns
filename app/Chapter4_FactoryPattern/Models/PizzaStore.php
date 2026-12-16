<?php

namespace App\Chapter4_FactoryPattern\Models;

/**
 * Creator: orderPizza() runs the same steps for every pizza, and the
 * factory method createPizza() lets each store decide which pizza to make.
 */
abstract class PizzaStore
{
    /**
     * Returns the full order, step by step, as a string.
     */
    public function orderPizza(string $type): string
    {
        $pizza = $this->createPizza($type);

        $output = $pizza->prepare();
        $output .= $pizza->bake();
        $output .= $pizza->cut();
        $output .= $pizza->box();
        $output .= "{$pizza->getName()} is ready!<br>";

        return $output;
    }

    abstract public function createPizza($type): Pizza;
}
