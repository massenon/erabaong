<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function index()
    {
        $messages = ContactMessage::withStatus(request('status'))->orderBy('created_at', 'desc')->get();
        return view('admin.pages.contacts.index', ['messages' => $messages]);
    }

    /**
     * Affiche les détails d'un message de contact spécifique.
     * 
     * @param ContactMessage $message
     * @return \Illuminate\View\View
     */
    public function show(ContactMessage $message)
    {
        // Grâce au "Route Model Binding" de Laravel, le framework
        // trouve automatiquement le message dans la base de données
        // en se basant sur l'ID passé dans l'URL.
        // On n'a plus qu'à l'envoyer à la vue.

        return view('admin.pages.contacts.show', [
            'message' => $message
        ]);
    }

    /**
     * Supprime un message de contact spécifique.
     *
     * @param ContactMessage $message
     * @return \Illuminate\Http\RedirectResponse
     */

    public function destroy(ContactMessage $message)
    {
        try {
            $message->delete();
        } catch (\Exception $e) {
            // En cas d'erreur, on redirige avec un message d'erreur
            return redirect()->route('admin.contacts.index')
                             ->with('error', 'Une erreur est survenue lors de la suppression du message.');
        }

        // Si la suppression réussit, on redirige avec un message de succès
        return redirect()->route('admin.contacts.index')
                         ->with('success', 'Le message a été supprimé avec succès.');
    }
}