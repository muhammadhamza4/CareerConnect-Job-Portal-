<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class DashboardController extends Controller
{
    public function index()
    {
        $userName = Session::get('user_name');
        $userType = Session::get('user_type');

        return view('dashboard', compact('userName', 'userType'));
    }
}
