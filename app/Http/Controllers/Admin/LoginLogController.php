<?php
// Fichier: app/Http/Controllers/Admin/LoginLogController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoginLog;
use Illuminate\Http\Request;

class LoginLogController extends Controller
{
    /**
     * Affiche la liste paginée des logs de connexion.
     */
    public function index()
    {
        // On récupère les logs, les plus récents en premier, avec les informations de l'utilisateur associé.
        // La pagination est essentielle ici pour ne pas surcharger la page si vous avez beaucoup de logs.
        $logs = LoginLog::with('user') // 'with('user')' charge l'utilisateur pour éviter les requêtes N+1
                        ->orderBy('login_at', 'desc')
                        ->paginate(25); // Affiche 25 logs par page

        return view('admin.pages.login-logs.index', compact('logs'));
    }
}