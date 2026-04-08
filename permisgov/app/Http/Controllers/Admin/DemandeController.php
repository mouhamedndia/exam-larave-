<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{DemandePermis, Permis, TypePermis, NotificationPermis};
use Illuminate\Http\Request;
use Carbon\Carbon;

class DemandeController extends Controller
{
    public function index(Request $request)
    {
        $query = DemandePermis::with(['user', 'typePermis']);

        if ($request->filled('type'))   $query->where('type_permis_id', $request->type);
        if ($request->filled('statut')) $query->where('statut', $request->statut);
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn($q) => $q->where('numero_demande', 'like', "%$s%")
                ->orWhereHas('user', fn($u) => $u->where('nom', 'like', "%$s%")
                    ->orWhere('prenom', 'like', "%$s%")));
        }

        $demandes = $query->latest()->paginate(15);
        $types    = TypePermis::all();

        return view('admin.demandes.index', compact('demandes', 'types'));
    }

    public function show(DemandePermis $demande)
    {
        $demande->load(['user', 'typePermis', 'documents', 'traitePar', 'permis']);
        return view('admin.demandes.show', compact('demande'));
    }

    public function approuver(Request $request, DemandePermis $demande)
    {
        if ($demande->statut !== 'en_attente') {
            return back()->withErrors(['msg' => 'Cette demande ne peut pas être approuvée.']);
        }

        $type = $demande->typePermis;
        $dateEmission    = Carbon::now();
        $dateExpiration  = $dateEmission->copy()->addDays($type->duree_validite_jours);

        $permis = Permis::create([
            'numero_permis'   => Permis::genererNumero($type->code),
            'demande_id'      => $demande->id,
            'user_id'         => $demande->user_id,
            'type_permis_id'  => $demande->type_permis_id,
            'statut'          => 'actif',
            'date_emission'   => $dateEmission,
            'date_expiration' => $dateExpiration,
            'emis_par'        => auth()->id(),
        ]);

        $demande->update([
            'statut'           => 'approuvee',
            'traite_par'       => auth()->id(),
            'date_traitement'  => now(),
        ]);

        NotificationPermis::create([
            'user_id' => $demande->user_id,
            'titre'   => '✅ Demande approuvée — '.$type->libelle,
            'message' => 'Votre demande '.$demande->numero_demande.' a été approuvée. Votre permis '.$permis->numero_permis.' est actif jusqu\'au '.date('d/m/Y', strtotime($dateExpiration)).'.',
            'type'    => 'succes',
            'lien'    => route('demandeur.permis.show', $permis),
        ]);

        return back()->with('success', 'Demande approuvée. Permis '.$permis->numero_permis.' créé.');
    }

    public function rejeter(Request $request, DemandePermis $demande)
    {
        $request->validate(['motif_rejet' => 'required|string|min:10']);

        $demande->update([
            'statut'          => 'rejetee',
            'motif_rejet'     => $request->motif_rejet,
            'traite_par'      => auth()->id(),
            'date_traitement' => now(),
        ]);

        NotificationPermis::create([
            'user_id' => $demande->user_id,
            'titre'   => '❌ Demande rejetée — '.$demande->typePermis->libelle,
            'message' => 'Votre demande '.$demande->numero_demande.' a été rejetée. Motif : '.$request->motif_rejet,
            'type'    => 'erreur',
        ]);

        return back()->with('success', 'Demande rejetée.');
    }
}
