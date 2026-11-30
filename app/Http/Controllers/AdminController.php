<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

Class AdminController extends Controller
{

    public function store(Request $request)
    {
        echo "emprunt ajouté";
    }

    public function return(Request $request)
    {
        echo "emprunt retourné";
    }

    public function loss(Request $request)
    {
        echo "emprunt perdu";
    }
}
