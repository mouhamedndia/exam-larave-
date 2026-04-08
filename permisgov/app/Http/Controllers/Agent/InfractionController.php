<?php
namespace App\Http\Controllers\Agent;

use App\Http\Controllers\Controller;
use App\Models\{Infraction, Permis, TypePermis, NotificationPermis};
use Illuminate\Http\Request;

class InfractionController extends Controller
{
    public function index()
    {
        $infractions = Infraction::with(['permis.user','typePermis'])
            ->where('agent_id', auth()->id())
            ->latest()->paginate(15);

        return view('agent.sanctions.index', compact('infractions'));
    }

    public function create(Request $request)
    {
        $user    = auth()->user();
        $codes   = $user->typesPermisAccessibles();
        $typeIds = TypePermis::whereIn('code', $codes)->pluck('id');

        // Si un permis est pré-sélectionné
        $permis = null;
        if ($request->filled('permis_id')) {
            $permis = Permis::with(['user','typePermis'])
                ->whereIn('type_permis_id', $typeIds)
                ->findOrFail($request->permis_id);
        }

        return view('agent.sanctions.create', compact('permis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'permis_id'      => 'required|exists:permis,id',
            'description'    => 'required|string|min:20',
            'lieu'           => 'required|string|max:200',
            'date_infraction'=> 'required|date|before_or_equal:today',
            'type_sanction'  => 'required|in:photo_evidence,amende,suspension_recommandee',
            'photo'          => 'nullable|image|max:5120',
        ], [
            'description.min' => 'La description doit contenir au moins 20 caractères.',
            'photo.max'       => 'La photo ne doit pas dépasser 5 Mo.',
        ]);

        $user    = auth()->user();
        $codes   = $user->typesPermisAccessibles();
        $typeIds = TypePermis::whereIn('code', $codes)->pluck('id');

        $permis = Permis::whereIn('type_permis_id', $typeIds)->findOrFail($request->permis_id);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('infractions', 'public');
        }

        $infraction = Infraction::create([
            'numero_infraction' => Infraction::genererNumero(),
            'permis_id'         => $permis->id,
            'agent_id'          => $user->id,
            'type_permis_id'    => $permis->type_permis_id,
            'description'       => $request->description,
            'lieu'              => $request->lieu,
            'date_infraction'   => $request->date_infraction,
            'statut'            => 'signale',
            'type_sanction'     => $request->type_sanction,
            'photo_path'        => $photoPath,
        ]);

        // Notifier l'admin
        $admins = \App\Models\User::where('role','admin')->get();
        foreach ($admins as $admin) {
            NotificationPermis::create([
                'user_id' => $admin->id,
                'titre'   => '🚨 Nouvelle infraction signalée — '.$infraction->numero_infraction,
                'message' => 'L\'agent '.$user->nomComplet().' a signalé une infraction sur le permis '.$permis->numero_permis.'. Type : '.$request->type_sanction,
                'type'    => 'alerte',
                'lien'    => route('admin.sanctions.show', $infraction),
            ]);
        }

        // Notifier le titulaire du permis
        NotificationPermis::create([
            'user_id' => $permis->user_id,
            'titre'   => '⚠️ Infraction signalée sur votre permis',
            'message' => 'Une infraction a été signalée sur votre permis '.$permis->numero_permis.'. Elle est en cours d\'examen par l\'administration.',
            'type'    => 'alerte',
        ]);

        return redirect()->route('agent.sanctions.index')
            ->with('success', 'Infraction '.$infraction->numero_infraction.' signalée. L\'administration a été notifiée.');
    }

    public function show(Infraction $infraction)
    {
        if ($infraction->agent_id !== auth()->id()) {
            abort(403);
        }
        $infraction->load(['permis.user','typePermis','traitePar']);
        return view('agent.sanctions.show', compact('infraction'));
    }
}
