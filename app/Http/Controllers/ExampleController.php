<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ExampleController extends Controller
{
    public function showFibonacci()
    {
        return view('example.create');
    }

    public function processFibonacci(Request $request)
    {
        $n = (int) $request->input('number');
        $sequence = [];
        for ($i = 1; $i <= 10; $i++) {
            $sequence[] = $n * $i;
        }
        return view('example.result', ['sequence' => $sequence, 'n' => $n]);
    }
}
