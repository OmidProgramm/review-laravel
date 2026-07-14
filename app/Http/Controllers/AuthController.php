<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function register(){
        return view('register');
    }
    public function store(Request $request){
        $request->validate([
        'name' => 'required|min:3,|max:100',
        'email' => 'required|email',
        'password' => 'required|min:8|max:16',
    ]);
        return "validation Passed";
    }
}
