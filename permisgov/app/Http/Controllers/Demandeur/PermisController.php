<?php
namespace App\Http\Controllers\Demandeur;

use App\Http\Controllers\Controller;
use App\Models\Permis;

class PermisController extends Controller
{
    public function index()
    {
        $permis = auth()->user()->permis()->with('typePermis')->latest()->paginate(10);
        return view('demandeur.permis.index', compact('permis'));
    }

    public function show(Permis $permis)
    {
        if ($permis->user_id !== auth()->id()) abort(403);
        $permis->load(['typePermis','infractions.agent']);
        return view('demandeur.permis.show', compact('permis'));
    }
}
