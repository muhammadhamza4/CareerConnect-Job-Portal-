<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Session;

class RegisterController extends Controller
{
    public function show()
    {
        return view('register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required',
            'user_type' => 'required'
        ]);

        User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'password'  => password_hash($request->password, PASSWORD_DEFAULT),
            'user_type' => $request->user_type
        ]);

        Session::put('user_email', $request->email);
        Session::put('user_type', $request->user_type);

        return redirect('/dashboard');
    }
}
