<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class LoginController extends Controller
{
    /**
     * Show login form
     */
    public function show()
    {
        return view('auth.login');
    }

    /**
     * Handle login submission
     */
    public function authenticate(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user || !Hash::check($request->password, $user->password)) {
            return back()->withErrors(['Invalid email or password']);
        }

        // Store session data (similar to core PHP)
        Session::put('user_id', $user->id);
        Session::put('user_email', $user->email);
        Session::put('user_type', $user->user_type);

        return redirect('/dashboard');
    }

    /**
     * Logout user
     */
    public function logout()
    {
        Session::flush();
        return redirect('/login');
    }
}
