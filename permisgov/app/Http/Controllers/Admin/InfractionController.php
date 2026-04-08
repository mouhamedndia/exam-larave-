<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Infraction, Permis, NotificationPermis};
use Illuminate\Http\Request;

class InfractionController extends Controller
{
    public function index(Request $request)
    {
        $query = Infraction::with(['agent','permis.user','typePermis']);

        if ($request->filled('statut')) $query->where('statut', $request->statut);
        if ($request->filled('type'))   $query->where('type_permis_id', $request->type);

        $infractions = $query->latest()->paginate(15);
        return view('admin.sanctions.index', compact('infractions'));
    }

    public function show(Infraction $infraction)
    {
        $infraction->load(['agent','permis.user','typePermis','traitePar']);
        return view('admin.sanctions.show', compact('infraction'));
    }

    public function traiter(Request $request, Infraction $infraction)
    {
        $request->validate([
            'decision_admin' => 'required|string|min:10',
            'action'         => 'required|in:confirmer,classer,suspendre_permis',
        ]);

        $nouveauStatut = $request->action === 'classer' ? 'classe' : 'confirme';

        $infraction->update([
            'statut'          => $nouveauStatut,
            'decision_admin'  => $request->decision_admin,
            'traite_par'      => auth()->id(),
            'date_traitement' => now(),
        ]);

        // Si décision de suspension du permis
        if ($request->action === 'suspendre_permis') {
            $permis = $infraction->permis;
            $permis->update(['statut' => 'suspendu']);

            NotificationPermis::create([
                'user_id' => $permis->user_id,
                'titre'   => '⚠️ Votre permis a été suspendu',
                'message' => 'Suite à une infraction signalée ('.$infraction->numero_infraction.'), votre permis '.$permis->numero_permis.' a été suspendu. Motif : '.$request->decision_admin,
                'type'    => 'alerte',
            ]);
        }

        // Notifier l'agent
        NotificationPermis::create([
            'user_id' => $infraction->agent_id,
            'titre'   => 'Infraction '.$infraction->numero_infraction.' traitée',
            'message' => 'L\'administration a traité votre signalement. Décision : '.$request->decision_admin,
            'type'    => 'info',
        ]);

        return back()->with('success', 'Infraction traitée avec succès.');
    }
}
