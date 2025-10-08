<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Auth;

use Illuminate\Http\Request;

class MenuController extends Controller
{  
    public function menuPage()
    {
        return view('menu');
    }
    public function welcome()
    {
        return view('welcome');
    }
}
