<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    //show login page
    public function showLoginForm(){
        return view('auth.login');
    }

    //process login
    public function login(Request $request){

        //validate input
        $credentials = $request -> validate([
        'email' => 'required|email',
        'password' => 'required',
        ]);

        //check email and password
        if(Auth::attempt($credentials)){
            //regenerate session for security
            $request -> session() -> regenerate();
            return redirect('/tasks');
        }

        //if login fails
        return back()->withErrors([
            'email' => 'Email or password is incorrect.',
        ])-> onlyInput('email');
    }

    //Logout
    public function logout(Request $request){
        Auth::logout();

        $request -> session()->invalidate();
        $request -> session()->regenerateToken();

        return redirect('/login');
    }
}
