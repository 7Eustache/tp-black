<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Formation;
use Illuminate\Http\Request;

class FormationController extends Controller
{
    public function index()
    {
        return Formation::withCount('inscriptions')->get();
    }

    public function show(Formation $formation)
    {
        return $formation->loadCount('inscriptions');
    }
}

