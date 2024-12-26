<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminController extends Controller
{   
    public function index()
    {
        return view('a_views.a_profile');
    }
}
