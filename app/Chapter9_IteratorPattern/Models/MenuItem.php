<?php

namespace App\Chapter9_IteratorPattern\Models;

class MenuItem
{
    public string $name;
    public int $price;
    public int $quantity;
    public bool $isVegetarian;

    public function __construct(string $name, int $price, int $quantity, bool $isVegetarian) {
        $this->name = $name;
        $this->price = $price;
        $this->quantity = $quantity;
        $this->isVegetarian = $isVegetarian;
    }
}
