<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PageController extends Controller
{
     public function bonjour()
    {
        return view('bonjour');
    }
}
