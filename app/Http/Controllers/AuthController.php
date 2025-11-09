<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    public function loginPage(){
        return view("login");
    }
    public function login(Request $request){
        $valid = $request->validate([
            "nip"=> "required",
            "password" => "required"
        ]);

        if(Auth::attempt($valid)){
            return redirect()->route("absensi");
        }
        else{
            return redirect()->back()->with("error", "Nip Atau Password Salah");
        }
    }

    public function logout(Request $request){
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route("login.page");
    }
}
