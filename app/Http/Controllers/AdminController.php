<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Job;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    private $adminEmail = 'hamza@careerconnect.com';
    private $adminPassword = 'hamza123';

    public function loginForm()
    {
        return view('admin.login');
    }

    public function login(Request $request)
    {
        if (
            $request->email === $this->adminEmail &&
            $request->password === $this->adminPassword
        ) {
            Session::put('admin_logged_in', true);
            return redirect('/admin/dashboard');
        }

        return back()->with('error', 'Invalid admin credentials');
    }

    public function dashboard()
    {
        if (!Session::has('admin_logged_in')) {
            return redirect('/admin/login');
        }

        $users = User::all();
        $jobs  = Job::all();

        return view('admin.dashboard', compact('users', 'jobs'));
    }

    public function deleteUser($id)
    {
        User::where('id', $id)->delete();
        return back()->with('success', 'User deleted');
    }

    public function deleteJob($id)
    {
        Job::where('id', $id)->delete();
        return back()->with('success', 'Job deleted');
    }

    public function logout()
    {
        Session::forget('admin_logged_in');
        return redirect('/admin/login');
    }
}
