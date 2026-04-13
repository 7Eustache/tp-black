<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inscription;
use Illuminate\Http\Request;

class InscriptionController extends Controller
{
    public function index()
    {
        $inscriptions = Inscription::with(['user', 'formation', 'niveau'])->latest()->paginate(20);
        return view('admin.inscriptions.index', compact('inscriptions'));
    }

    public function show(Inscription $inscription)
    {
        $inscription->load('user', 'formation', 'niveau');
        return view('admin.inscriptions.show', compact('inscription'));
    }

    public function destroy(Inscription $inscription)
    {
        $inscription->delete();
        return redirect()->route('admin.inscriptions.index')->with('success', 'Inscription supprimée.');
    }
}

