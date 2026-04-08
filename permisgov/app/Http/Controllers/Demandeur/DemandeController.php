<?php
namespace App\Http\Controllers\Demandeur;

use App\Http\Controllers\Controller;
use App\Models\{DemandePermis, TypePermis, DocumentDemande};
use Illuminate\Http\Request;

class DemandeController extends Controller
{
    public function index()
    {
        $demandes = auth()->user()->demandes()
            ->with('typePermis')->latest()->paginate(10);
        return view('demandeur.demandes.index', compact('demandes'));
    }

    public function create(Request $request)
    {
        $types = TypePermis::where('actif', true)->get();
        $typeSelectionne = $request->filled('type') ? TypePermis::where('code', $request->type)->first() : null;
        return view('demandeur.demandes.create', compact('types','typeSelectionne'));
    }

    public function store(Request $request)
    {
        $type = TypePermis::findOrFail($request->type_permis_id);

        // Validation commune
        $rules = [
            'type_permis_id' => 'required|exists:types_permis,id',
            'motif_demande'  => 'required|string|min:10',
            'priorite'       => 'in:normale,urgente,critique',
        ];

        // Validation spécifique par type
        if ($type->code === 'conduire') {
            $rules += [
                'numero_certificat_code' => 'required|string',
                'date_examen_code'       => 'required|date|before:today',
                'centre_examen_code'     => 'required|string',
                'resultat_examen_code'   => 'required|string',
                'doc_certificat_code'    => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
                'doc_carte_identite'     => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
                'doc_certificat_medical' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ];
        } elseif ($type->code === 'arme') {
            $rules += [
                'numero_certificat_tir'  => 'required|string',
                'date_examen_tir'        => 'required|date|before:today',
                'centre_tir'             => 'required|string',
                'type_arme'              => 'required|string',
                'motif_port_arme'        => 'required|in:securite_personnelle,chasse,collection,professionnel',
                'doc_certificat_tir'     => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
                'doc_carte_identite'     => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
                'doc_casier_judiciaire'  => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
                'doc_justificatif_motif' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ];
        } elseif ($type->code === 'construire') {
            $rules += [
                'adresse_construction' => 'required|string',
                'type_construction'    => 'required|string',
                'superficie'           => 'required|numeric|min:1',
                'architecte'           => 'required|string',
                'doc_plan_architectural' => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
                'doc_titre_foncier'    => 'required|file|mimes:pdf,jpg,jpeg,png|max:10240',
            ];
        } elseif ($type->code === 'commercial') {
            $rules += [
                'nom_entreprise'     => 'required|string',
                'type_activite'      => 'required|string',
                'registre_commerce'  => 'required|string',
                'ninea'              => 'required|string',
                'doc_registre_commerce' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
                'doc_carte_identite' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ];
        }

        $request->validate($rules);

        // Vérifier doublon (même type en attente)
        $existante = auth()->user()->demandes()
            ->where('type_permis_id', $type->id)
            ->whereIn('statut', ['en_attente', 'en_cours'])
            ->first();

        if ($existante) {
            return back()->withErrors(['msg' => 'Vous avez déjà une demande en cours pour ce type de permis ('. $existante->numero_demande .')']);
        }

        $demande = DemandePermis::create([
            'numero_demande'  => DemandePermis::genererNumero(),
            'user_id'         => auth()->id(),
            'type_permis_id'  => $type->id,
            'statut'          => 'en_attente',
            'priorite'        => $request->priorite ?? 'normale',
            'motif_demande'   => $request->motif_demande,
            // Conduire
            'numero_certificat_code' => $request->numero_certificat_code,
            'date_examen_code'       => $request->date_examen_code,
            'centre_examen_code'     => $request->centre_examen_code,
            'resultat_examen_code'   => $request->resultat_examen_code,
            // Arme
            'numero_certificat_tir'  => $request->numero_certificat_tir,
            'date_examen_tir'        => $request->date_examen_tir,
            'centre_tir'             => $request->centre_tir,
            'type_arme'              => $request->type_arme,
            'motif_port_arme'        => $request->motif_port_arme,
            // Construire
            'adresse_construction' => $request->adresse_construction,
            'type_construction'    => $request->type_construction,
            'superficie'           => $request->superficie,
            'architecte'           => $request->architecte,
            // Commercial
            'nom_entreprise'    => $request->nom_entreprise,
            'type_activite'     => $request->type_activite,
            'registre_commerce' => $request->registre_commerce,
            'ninea'             => $request->ninea,
        ]);

        // Upload des documents
        foreach ($request->allFiles() as $key => $file) {
            if (str_starts_with($key, 'doc_')) {
                $typeDoc = str_replace('doc_', '', $key);
                $path    = $file->store('documents/'.$demande->id, 'public');
                DocumentDemande::create([
                    'demande_id'    => $demande->id,
                    'type_document' => $typeDoc,
                    'nom_fichier'   => $file->getClientOriginalName(),
                    'chemin_fichier'=> $path,
                    'mime_type'     => $file->getMimeType(),
                    'taille'        => $file->getSize(),
                ]);
            }
        }

        return redirect()->route('demandeur.demandes.show', $demande)
            ->with('success', 'Votre demande '.$demande->numero_demande.' a été soumise avec succès.');
    }

    public function show(DemandePermis $demande)
    {
        if ($demande->user_id !== auth()->id()) abort(403);
        $demande->load(['typePermis','documents','permis','traitePar']);
        return view('demandeur.demandes.show', compact('demande'));
    }
}
