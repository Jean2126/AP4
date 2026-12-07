<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MesAnnoncesController extends Controller
{
        // MesAnnoncesController
    public function index()
    {
        return view('mes-annonces.index');
    }
}
