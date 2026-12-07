<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ServisController extends Controller
{
    public function index()
    {
        return view('welcome');
    }

    public function developer($nama)
    {
        if (view()->exists("developer.$nama")) {
            return view("developer.$nama");
        }
        abort(404);
    }
}
