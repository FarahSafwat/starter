<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class SecondController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }
    public function showUserSecond ()
    {
        return 'static string';
    }
}
