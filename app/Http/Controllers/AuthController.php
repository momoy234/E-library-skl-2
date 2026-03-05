<?php

namespace App\Http\Controllers;

use App\Models\Books;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    //index
    public function index()
    {
        $books =Books::all();
        return view('user.index', compact('books'));
    }

    // login
    public function login()
    {
        return view('auth.login');
    }

    // regiister
    public function register()
    {
        return view('auth.register');
    }

    //dashboard
    public function dashboard()
    {
        return view('index');
    }

    // action login
    public function actionLogin(Request $request)
    {
        $login = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if(!$login) {
            return redirect()->back()->with('error', 'silahkan isi form dengan benar');
        }

        if(Auth::attempt($login)) {
            if(Auth::user()->role == 'admin'){
                return redirect('dashboard')->with('success', 'berhasil login sebagai admin');
            }
            return redirect()->route('home')->with('success', 'berhasil login sebagai user');
        }
        return redirect()->route('home')->with('error', 'gagal login');
    }

    // logout
    public function logout()
    {
        Auth::logout();
        return redirect()->route('home')->with('success', 'anda berhasil logout');
    }

    //
    public function actionRegister(request $request)
    {
        $validation = $request->validate([
            "username" => "required",
            "email" => "required|email|unique:users,email",
            "password" => "required|min:5"
        ]);

        if(!$validation){
            return redirect()->back()->with('error', 'silahkan isi form dengan benar');
        }

        User::create([
            "name" => $request->username,
            "email" => $request->email,
            "password" => $request->password,
            "role" => "user"
        ]);

        return redirect()->route('login')->with('success', 'selamat anda berhasil membuat akun!!');
    }


}
