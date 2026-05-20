<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin(){
        return view('auth.login');
    }

    public function login(Request $request){
        //2. Lengkapi fungsi login dan validasinya.

        $email = $request->input("email");
        $password = $request->input("password");
        
        if($email != "admin@mail.com" || $password != "admin123"){
            return back()->withInput()->with('eror', 'Email or password is incorrect');
        }


        return redirect()->route('home');
    }
}
