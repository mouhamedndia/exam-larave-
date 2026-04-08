@extends('layouts.app')
@section('title', $agent ? 'Modifier '.$agent->nomComplet() : 'Créer un agent')
@section('page-title', $agent ? 'Modifier l\'agent' : 'Créer un agent')

@section('content')
<div style="max-width:720px">
    <a href="{{ route('admin.agents.index') }}" class="btn btn-outline btn-sm" style="margin-bottom:24px"><i class="fas fa-arrow-left"></i> Retour</a>

    {{-- Info rôles --}}
    @if(!$agent)
    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px;margin-bottom:24px">
        <div style="padding:16px;border-radius:12px;background:#eff6ff;border:1px solid #bfdbfe;text-align:center">
            <i class="fas fa-shield-halved" style="font-size:22px;color:#1d4ed8;margin-bottom:8px"></i>
            <div style="font-weight:700;font-size:14px;color:#1d4ed8">Policier</div>
            <div style="font-size:12px;color:#64748b;margin-top:4px">Permis conduire + Port d'arme</div>
        </div>
        <div style="padding:16px;border-radius:12px;background:#fffbeb;border:1px solid #fde68a;text-align:center">
            <i class="fas fa-building" style="font-size:22px;color:#b45309;margin-bottom:8px"></i>
            <div style="font-weight:700;font-size:14px;color:#b45309">Urbanisme</div>
            <div style="font-size:12px;color:#64748b;margin-top:4px">Permis de construire uniquement</div>
        </div>
        <div style="padding:16px;border-radius:12px;background:#ecfdf5;border:1px solid #a7f3d0;text-align:center">
            <i class="fas fa-store" style="font-size:22px;color:#047857;margin-bottom:8px"></i>
            <div style="font-weight:700;font-size:14px;color:#047857">Commerce</div>
            <div style="font-size:12px;color:#64748b;margin-top:4px">Licences commerciales uniquement</div>
        </div>
    </div>
    @endif

    <div class="card">
        <div class="card-header">
            <span class="card-title">{{ $agent ? 'Modifier le compte agent' : 'Nouveau compte agent' }}</span>
        </div>
        <div class="card-body">
            <form action="{{ $agent ? route('admin.agents.update', $agent) : route('admin.agents.store') }}" method="POST">
                @csrf
                @if($agent) @method('PUT') @endif

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Prénom <span class="required">*</span></label>
                        <input type="text" name="prenom" class="form-control" value="{{ old('prenom', $agent?->prenom) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Nom <span class="required">*</span></label>
                        <input type="text" name="nom" class="form-control" value="{{ old('nom', $agent?->nom) }}" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Email <span class="required">*</span></label>
                    <input type="email" name="email" class="form-control" value="{{ old('email', $agent?->email) }}" {{ $agent ? 'disabled' : 'required' }}>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Téléphone <span class="required">*</span></label>
                        <input type="text" name="telephone" class="form-control" value="{{ old('telephone', $agent?->telephone) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Matricule <span class="required">*</span></label>
                        <input type="text" name="matricule" class="form-control" value="{{ old('matricule', $agent?->matricule) }}" {{ $agent ? 'disabled' : 'required' }} placeholder="POL-2024-001">
                    </div>
                </div>

                @if(!$agent)
                <div class="form-group">
                    <label class="form-label">Rôle / Type de permis <span class="required">*</span></label>
                    <select name="role" class="form-control" required>
                        <option value="">-- Sélectionner le rôle --</option>
                        <option value="policier"  {{ old('role')=='policier' ?'selected':'' }}>🚓 Policier — Conduite + Port d'arme</option>
                        <option value="urbanisme" {{ old('role')=='urbanisme'?'selected':'' }}>🏗️ Agent Urbanisme — Construction</option>
                        <option value="commerce"  {{ old('role')=='commerce' ?'selected':'' }}>🏪 Agent Commerce — Licences commerciales</option>
                    </select>
                </div>
                @endif

                <div class="form-group">
                    <label class="form-label">Service / Direction <span class="required">*</span></label>
                    <input type="text" name="service" class="form-control" value="{{ old('service', $agent?->service) }}" placeholder="Direction de l'Urbanisme..." required>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Mot de passe {{ $agent ? '(laisser vide = inchangé)' : '' }} <span class="required">{{ $agent ? '' : '*' }}</span></label>
                        <input type="password" name="password" class="form-control" {{ $agent ? '' : 'required' }} minlength="8">
                    </div>
                    <div class="form-group">
                        <label class="form-label">Confirmer le mot de passe</label>
                        <input type="password" name="password_confirmation" class="form-control">
                    </div>
                </div>

                @if($agent)
                <div class="form-group">
                    <label style="display:flex;align-items:center;gap:10px;cursor:pointer;font-weight:600;font-size:14px">
                        <input type="checkbox" name="actif" value="1" {{ $agent->actif ? 'checked' : '' }}> Compte actif
                    </label>
                </div>
                @endif

                <div style="display:flex;gap:12px;margin-top:8px">
                    <button type="submit" class="btn btn-gold">
                        <i class="fas fa-save"></i> {{ $agent ? 'Enregistrer les modifications' : 'Créer le compte agent' }}
                    </button>
                    <a href="{{ route('admin.agents.index') }}" class="btn btn-outline">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
