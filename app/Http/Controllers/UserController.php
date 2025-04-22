<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('welcome');

    }

    public function log(){
        return view('login');
    }

    public function login(Request $request)
    {
        $request->validate(
            [
                'email' => 'required',
                'password' => 'required'
            ],

            [
                'email.required' => 'Email Wajib diisi',
                'password.required' => 'Password Wajib diisi'
            ]
        );

        $infologin = [
            'email' => $request->email,
            'password' => $request->password
        ];

        if (Auth::attempt($infologin)) {
            if(Auth::user()->role =='admin'){
                return redirect('/profile.index');
            } else if(Auth::user()->role =='guest'){
                return redirect('guest');
            }
        } else {
            return redirect('/login')->withErrors('Email dan Password tidak sesuai')->withInput();
        }
    }

}
