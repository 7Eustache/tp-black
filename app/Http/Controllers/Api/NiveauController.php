<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Niveau;

class NiveauController extends Controller
{
    public function index()
    {
        return Niveau::all();
    }
}

