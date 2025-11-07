<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function __invoke()
    {
        $vistaActiva = "inicio";
        $scripts = asset("js/home.js");
        return view("index", compact("vistaActiva", "scripts"));
    }
}
