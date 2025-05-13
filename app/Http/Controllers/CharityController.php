<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CharityController 
{
    public function create()
    {
        return view('charities.create'); 
    }
    
}