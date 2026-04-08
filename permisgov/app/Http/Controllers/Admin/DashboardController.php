<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{User, DemandePermis, Permis, Infraction, TypePermis};

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_demandes'      => DemandePermis::count(),
            'demandes_attente'    => DemandePermis::where('statut', 'en_attente')->count(),
            'demandes_approuvees' => DemandePermis::where('statut', 'approuvee')->count(),
            'demandes_rejetees'   => DemandePermis::where('statut', 'rejetee')->count(),
            'permis_actifs'       => Permis::where('statut', 'actif')->count(),
            'permis_suspendus'    => Permis::where('statut', 'suspendu')->count(),
            'infractions'         => Infraction::where('statut', 'signale')->count(),
            'total_agents'        => User::whereIn('role', ['policier','urbanisme','commerce'])->count(),
            'total_demandeurs'    => User::where('role', 'demandeur')->count(),
        ];

        // Stats par type de permis
        $types = TypePermis::withCount([
            'demandes',
            'demandes as demandes_attente_count' => fn($q) => $q->where('statut', 'en_attente'),
            'permis as permis_actifs_count'       => fn($q) => $q->where('statut', 'actif'),
        ])->get();

        // Dernières demandes
        $dernieresDemandes = DemandePermis::with(['user', 'typePermis'])
            ->latest()->limit(10)->get();

        // Infractions récentes non traitées
        $infractionsPendantes = Infraction::with(['agent', 'permis.user', 'typePermis'])
            ->where('statut', 'signale')
            ->latest()->limit(5)->get();

        return view('admin.dashboard.index', compact(
            'stats', 'types', 'dernieresDemandes', 'infractionsPendantes'
        ));
    }
}
