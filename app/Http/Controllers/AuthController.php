<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Hash;

class AuthController extends Controller
{
    public function login(Request $request){
       // dd(Hash::make(123456));
       if (!empty(Auth::check())) {
            return redirect('supreme/dashboard');
        }
    
        return view('auth.login');
    }
     function auth_login(Request $request){

        $remember = !empty($request->remember) ? true : false;
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $remember)) {
                return redirect('supreme/dashboard');
           
        } else {
            return redirect()->back()->with('error', 'Please enter correct email and password');
        }
    }
    public function logout()
    {
        Auth::logout();
        return redirect(url(''));
    }
}