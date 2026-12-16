<?php

namespace App\Chapter7_AdapterPattern\Controllers;

use App\Chapter7_AdapterPattern\Adapters\TurkeyAdapter;
use App\Chapter7_AdapterPattern\Interfaces\IDuck;
use App\Chapter7_AdapterPattern\Models\MallardDuck;
use App\Chapter7_AdapterPattern\Models\WildTurkey;
use App\Http\Controllers\Controller;

class AdapterController extends Controller
{
    public function index()
    {
        $mallardDuck = new MallardDuck();

        $wildTurkey = new WildTurkey();

        $turkeyAdapter = new TurkeyAdapter($wildTurkey);

        $output = '<b>The Turkey says:</b><br>';
        $output .= $wildTurkey->gobble();
        $output .= $wildTurkey->fly();

        $output .= '<br><b>The Duck says:</b><br>';
        $output .= $this->testDuck($mallardDuck);

        $output .= '<br><b>The TurkeyAdapter says:</b><br>';
        $output .= $this->testDuck($turkeyAdapter);

        return response($output);
    }

    /**
     * Client: only knows about IDuck, so it can't tell the adapter apart from a real duck.
     */
    protected function testDuck(IDuck $duck): string
    {
        return $duck->quack().$duck->fly();
    }
}
