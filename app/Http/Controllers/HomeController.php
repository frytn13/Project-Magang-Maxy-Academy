<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    // kalau ada route yang panggil HomeController@home
    public function home()
    {
        // arahkan ke dashboard (nanti akan otomatis ke login kalau belum auth)
        return redirect()->route('dashboard');
    }

    // kalau ada route yang pakai HomeController@index
    public function index()
    {
        return $this->home();
    }
}
