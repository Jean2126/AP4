<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MessageController extends Controller
{
     // MessageController
    public function index()
    {
        return view('messages.index');
    }

   
}


