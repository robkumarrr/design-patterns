<?php

namespace App\Chapter4_FactoryPattern\Models;

class PizzaPizzaPepperoniIPizza extends Pizza
{
    public function __construct()
    {
        $this->name = 'Pizza Pizza Pepperoni Pizza';
        $this->dough = 'Extra Thin Crush Dough';
        $this->sauce = 'Plum Tomato Sauce';
        $this->toppings[] = 'Shredded Mozzarella Cheese';
    }

    public function prepare(): string
    {
        return $this->describeIngredients();
    }

    public function bake(): string
    {
        return 'Bake for 25 minutes at 350 ...<br>';
    }

    public function cut(): string
    {
        return 'Cutting the pizza into diagonal slices...<br>';
    }

    public function box(): string
    {
        return 'Placing pizza in official PizzaPizzaStore box <br>';
    }
}
