<?php
namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\{Permis, Infraction, TypePermis, DemandePermis};

class DashboardController extends Controller
{
    public function index()
    {
        $user   = auth()->user();
        $codes  = $user->typesPermisAccessibles();
        $typeIds = TypePermis::whereIn('code', $codes)->pluck('id');

        $stats = [
            'permis_actifs'   => Permis::whereIn('type_permis_id', $typeIds)->where('statut','actif')->count(),
            'permis_suspendus'=> Permis::whereIn('type_permis_id', $typeIds)->where('statut','suspendu')->count(),
            'mes_infractions' => Infraction::where('agent_id', $user->id)->count(),
            'infractions_signalees' => Infraction::where('agent_id', $user->id)->where('statut','signale')->count(),
        ];

        $typesAcces = TypePermis::whereIn('code', $codes)->get();

        // Dernières infractions que CET agent a signalées
        $mesInfractions = Infraction::with(['permis.user', 'typePermis'])
            ->where('agent_id', $user->id)
            ->latest()->limit(8)->get();

        // Permis récents dans sa compétence
        $dernierPermis = Permis::with(['user','typePermis'])
            ->whereIn('type_permis_id', $typeIds)
            ->latest()->limit(8)->get();

        return view('agent.dashboard.index', compact(
            'stats','typesAcces','mesInfractions','dernierPermis','user'
        ));
    }
}
