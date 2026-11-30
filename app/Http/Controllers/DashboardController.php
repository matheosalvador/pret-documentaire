<?php

namespace App\Http\Controllers;

class DashboardController extends Controller
{

    public function index()
    {
        return view('dashboard');
    }

    public function admin()
    {
        return view('admin');
    }

    public function loan()
    {
        return view('loan');
    }

    public function return()
    {
        return view('return');
    }

    public function loss()
    {
        return view('loss');
    }
}


