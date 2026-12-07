<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GuidanceRequest; // Importer le bon modèle
use Illuminate\Http\Request;

class GuidanceController extends Controller
{
    public function index()
    {
        $requests = GuidanceRequest::withStatus(request('status'))->orderBy('created_at', 'desc')->get();
        return view('admin.pages.guidance.index', ['requests' => $requests]);
    }

    public function show(GuidanceRequest $guidanceRequest)
    {
        return view('admin.pages.guidance.show', ['request' => $guidanceRequest]);
    }

    public function destroy(GuidanceRequest $guidanceRequest)
    {
        try {
            $guidanceRequest->delete();
        } catch (\Exception $e) {
            return redirect()->route('admin.guidance.index')->with('error', 'Erreur lors de la suppression.');
        }
        return redirect()->route('admin.guidance.index')->with('success', 'La demande a été supprimée.');
    }
}