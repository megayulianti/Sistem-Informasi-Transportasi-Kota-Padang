<?php

namespace App\Http\Controllers;

use App\Models\Halte;
use App\Models\Rute;
use Illuminate\Http\Request;

class FrontController extends Controller
{
    public function index()
    {
        $haltes = Halte::all();
        $rutes = Rute::all();

        return view('front.index', compact('haltes', 'rutes'));
    }
}
