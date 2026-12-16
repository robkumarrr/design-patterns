<?php

namespace App\Chapter4_FactoryPattern\Models;

class PizzaPizzaPizzaCheeseIPizza extends Pizza
{
    public function __construct()
    {
        $this->name = 'Pizza Pizza Pizza Cheese Pizza';
        $this->dough = 'Extra Thick Crush Dough';
        $this->sauce = 'Marinara Tomato Sauce';
        $this->toppings[] = 'Shredded Mozzarella Cheese';
    }

    public function prepare(): string
    {
        return $this->describeIngredients();
    }

    public function bake(): string
    {
        return 'Bake for 35 minutes at 350 ...<br>';
    }

    public function cut(): string
    {
        return 'Cutting the pizza into square slices...<br>';
    }

    public function box(): string
    {
        return 'Placing pizza in official PizzaPizzaPizzaStore box <br>';
    }
}
