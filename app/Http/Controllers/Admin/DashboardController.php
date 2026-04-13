<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Formation;
use App\Models\Inscription;

class DashboardController extends Controller
{
    public function index()
    {
        $formations = Formation::withCount('inscriptions')->get();
        $inscriptions = Inscription::with(['user', 'formation', 'niveau'])->latest()->take(10)->get();

        return view('admin.dashboard', compact('formations', 'inscriptions'));
    }
}

