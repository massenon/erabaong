<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VisitRequest; // Importer le bon modèle
use Illuminate\Http\Request;

class VisitController extends Controller
{
    public function index()
    {
        $requests = VisitRequest::withStatus(request('status'))->orderBy('created_at', 'desc')->get();
        return view('admin.pages.visits.index', ['requests' => $requests]);
    }

    public function show(VisitRequest $visitRequest)
    {
        return view('admin.pages.visits.show', ['request' => $visitRequest]);
    }

    public function destroy(VisitRequest $visitRequest)
    {
        try {
            $visitRequest->delete();
        } catch (\Exception $e) {
            return redirect()->route('admin.visits.index')->with('error', 'Erreur lors de la suppression.');
        }
        return redirect()->route('admin.visits.index')->with('success', 'La demande a été supprimée.');
    }

}