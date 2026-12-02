<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View;

class HelloController extends Controller
{
    public function index(): View
    {
        return view('hello', [
            'name' => 'Lyonel Oliver Dwiputra',
        ]);
    }
}
