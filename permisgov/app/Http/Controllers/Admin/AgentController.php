<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AgentController extends Controller
{
    public function index()
    {
        $agents = User::whereIn('role', ['policier', 'urbanisme', 'commerce'])
            ->withCount('infractions')->latest()->paginate(15);
        return view('admin.agents.index', compact('agents'));
    }

    public function create()
    {
        return view('admin.agents.form', ['agent' => null]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'prenom'    => 'required|string|max:100',
            'nom'       => 'required|string|max:100',
            'email'     => 'required|email|unique:users',
            'telephone' => 'required|string|max:20',
            'role'      => 'required|in:policier,urbanisme,commerce',
            'matricule' => 'required|string|unique:users',
            'service'   => 'required|string|max:200',
            'password'  => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'prenom'    => $request->prenom,
            'nom'       => $request->nom,
            'email'     => $request->email,
            'telephone' => $request->telephone,
            'role'      => $request->role,
            'matricule' => $request->matricule,
            'service'   => $request->service,
            'password'  => Hash::make($request->password),
            'actif'     => true,
        ]);

        return redirect()->route('admin.agents.index')
            ->with('success', 'Compte agent créé avec succès.');
    }

    public function edit(User $agent)
    {
        return view('admin.agents.form', compact('agent'));
    }

    public function update(Request $request, User $agent)
    {
        $request->validate([
            'prenom'    => 'required|string|max:100',
            'nom'       => 'required|string|max:100',
            'telephone' => 'required|string|max:20',
            'service'   => 'required|string|max:200',
            'actif'     => 'boolean',
        ]);

        $agent->update($request->only('prenom','nom','telephone','service','actif'));

        if ($request->filled('password')) {
            $request->validate(['password' => 'min:8|confirmed']);
            $agent->update(['password' => Hash::make($request->password)]);
        }

        return redirect()->route('admin.agents.index')
            ->with('success', 'Agent mis à jour.');
    }

    public function toggleActif(User $agent)
    {
        $agent->update(['actif' => !$agent->actif]);
        $msg = $agent->actif ? 'activé' : 'désactivé';
        return back()->with('success', "Compte de {$agent->nomComplet()} $msg.");
    }
}
