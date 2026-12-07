<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Donation; // Importer le bon modèle
use Illuminate\Http\Request;

class DonationController extends Controller
{
    public function index()
    {
        $donations = Donation::orderBy('created_at', 'desc')->get();
        return view('admin.pages.donations.index', ['donations' => $donations]);
    }

    public function destroy(Donation $donation)
    {
        try {
            $donation->delete();
        } catch (\Exception $e) {
            return redirect()->route('admin.donations.index')->with('error', 'Erreur lors de la suppression.');
        }
        return redirect()->route('admin.donations.index')->with('success', 'Le don a été supprimé.');
    }

}