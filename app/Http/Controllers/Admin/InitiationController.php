<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Initiation; // Importer le modèle

class InitiationController extends Controller
{
    public function index()
    {
        $initiations = Initiation::withStatus(request('status'))->orderBy('created_at', 'desc')->get();
        return view('admin.pages.initiations.index', ['initiations' => $initiations]);
    }

    public function show(Initiation $initiation)
    {
        return view('admin.pages.initiations.show', ['initiation' => $initiation]);
    }

    public function destroy(Initiation $initiation)
    {
        try {
            $initiation->delete();
        } catch (\Exception $e) {
            return redirect()->route('admin.initiations.index')->with('error', 'Erreur lors de la suppression.');
        }
        return redirect()->route('admin.initiations.index')->with('success', 'La demande a été supprimée.');
    }
    
}