<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    public function showRegistrationForm(){

        if(Auth::check()){
            return redirect('/');
        }

        return view('auth.register');
    }

    public function register(Request $request){

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect('/login');
    }

    public function showLoginForm() {

        if(Auth::check()){
            return redirect('/');
        }

        return view('auth.login');
    }

    public function login(Request $request){

        if(Auth::attempt($request->only('name','password'))){
            return redirect('/');
        }

        return back()->withErrors(['name' => 'Неверные данные']);
    }

    public function logout(){
        Auth::logout();
        return redirect('/login');
    }
}
