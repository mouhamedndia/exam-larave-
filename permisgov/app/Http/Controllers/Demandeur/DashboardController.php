<?php
namespace App\Http\Controllers\Demandeur;

use App\Http\Controllers\Controller;
use App\Models\{DemandePermis, Permis, NotificationPermis};

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $stats = [
            'total_demandes'  => $user->demandes()->count(),
            'en_attente'      => $user->demandes()->where('statut','en_attente')->count(),
            'approuvees'      => $user->demandes()->where('statut','approuvee')->count(),
            'rejetees'        => $user->demandes()->where('statut','rejetee')->count(),
            'permis_actifs'   => $user->permis()->where('statut','actif')->count(),
        ];

        $dernieresDemandes = $user->demandes()->with('typePermis')->latest()->limit(5)->get();
        $mesPermis         = $user->permis()->with('typePermis')->where('statut','actif')->get();
        $notifications     = $user->notifications()->where('lue',false)->latest()->limit(5)->get();

        return view('demandeur.dashboard.index', compact(
            'stats','dernieresDemandes','mesPermis','notifications'
        ));
    }
}
