<?php
namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\{Permis, TypePermis};
use Illuminate\Http\Request;

class PermisController extends Controller
{
    public function index(Request $request)
    {
        $user    = auth()->user();
        $codes   = $user->typesPermisAccessibles();
        $typeIds = TypePermis::whereIn('code', $codes)->pluck('id');

        $query = Permis::with(['user','typePermis'])
            ->whereIn('type_permis_id', $typeIds);

        // Filtres
        if ($request->filled('type'))   $query->where('type_permis_id', $request->type);
        if ($request->filled('statut')) $query->where('statut', $request->statut);
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('numero_permis','like',"%$s%")
                ->orWhereHas('user', fn($u) => $u->where('nom','like',"%$s%")
                    ->orWhere('prenom','like',"%$s%")));
        }

        $permis       = $query->latest()->paginate(15);
        $typesAcces   = TypePermis::whereIn('code', $codes)->get();

        return view('agent.permis.index', compact('permis','typesAcces'));
    }

    public function show(Permis $permis)
    {
        // Vérifier que cet agent a accès à ce type de permis
        $user  = auth()->user();
        $codes = $user->typesPermisAccessibles();
        $typeIds = TypePermis::whereIn('code', $codes)->pluck('id');

        if (!$typeIds->contains($permis->type_permis_id)) {
            abort(403, 'Vous n\'êtes pas autorisé à consulter ce permis.');
        }

        $permis->load(['user','typePermis','demande.documents','infractions.agent']);
        $mesInfractions = $permis->infractions()->where('agent_id', $user->id)->get();

        return view('agent.permis.show', compact('permis','mesInfractions'));
    }
}
