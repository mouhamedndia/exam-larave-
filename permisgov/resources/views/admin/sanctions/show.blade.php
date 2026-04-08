@extends('layouts.app')
@section('title','Infraction '.$infraction->numero_infraction)
@section('page-title','Détail infraction')

@section('content')
<a href="{{ route('admin.sanctions.index') }}" class="btn btn-outline btn-sm" style="margin-bottom:24px"><i class="fas fa-arrow-left"></i> Retour</a>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:24px">
    <div>
        <div style="background:linear-gradient(135deg,#fef2f2,#fee2e2);border:1px solid #fecaca;border-radius:16px;padding:20px;margin-bottom:24px;display:flex;align-items:center;gap:16px">
            <div style="width:56px;height:56px;background:rgba(239,68,68,.15);border-radius:16px;display:flex;align-items:center;justify-content:center;font-size:26px;color:var(--red)">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div>
                <h2 style="font-size:20px;font-weight:700;color:var(--gray-800)">{{ $infraction->numero_infraction }}</h2>
                <p style="font-size:13px;color:var(--gray-500);margin-top:4px">{!! $infraction->badgeStatut() !!}</p>
            </div>
        </div>

        <div class="card" style="margin-bottom:20px">
            <div class="card-header"><span class="card-title">Détails de l'infraction</span></div>
            <div class="card-body">
                <div class="info-row"><span class="info-label">Permis concerné</span><span class="info-value">{{ $infraction->permis->numero_permis }}</span></div>
                <div class="info-row"><span class="info-label">Titulaire du permis</span><span class="info-value">{{ $infraction->permis->user->nomComplet() }}</span></div>
                <div class="info-row"><span class="info-label">Type de permis</span><span class="info-value">{{ $infraction->typePermis->libelle }}</span></div>
                <div class="info-row"><span class="info-label">Agent signaleur</span><span class="info-value">{{ $infraction->agent->nomComplet() }} ({{ $infraction->agent->matricule }})</span></div>
                <div class="info-row"><span class="info-label">Date infraction</span><span class="info-value">{{ \Carbon\Carbon::parse($infraction->date_infraction)->format('d/m/Y à H:i') }}</span></div>
                <div class="info-row"><span class="info-label">Lieu</span><span class="info-value">{{ $infraction->lieu }}</span></div>
                <div class="info-row"><span class="info-label">Type de sanction recommandée</span><span class="info-value">{{ str_replace('_',' ',ucfirst($infraction->type_sanction)) }}</span></div>
                <div style="padding:16px 0">
                    <div class="info-label" style="margin-bottom:8px">Description</div>
                    <div style="padding:14px;background:var(--gray-50);border-radius:10px;font-size:14px;color:var(--gray-700)">{{ $infraction->description }}</div>
                </div>
            </div>
        </div>

        @if($infraction->photo_path)
        <div class="card" style="margin-bottom:20px">
            <div class="card-header"><span class="card-title"><i class="fas fa-camera"></i> Photo de preuve</span></div>
            <div class="card-body">
                <img src="{{ Storage::url($infraction->photo_path) }}" alt="Preuve" style="max-width:100%;border-radius:12px">
            </div>
        </div>
        @endif

        {{-- Formulaire de traitement --}}
        @if($infraction->statut === 'signale')
        <div class="card">
            <div class="card-header"><span class="card-title">⚖️ Traiter cette infraction</span></div>
            <div class="card-body">
                <form action="{{ route('admin.sanctions.traiter', $infraction) }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label class="form-label">Décision de l'administration <span class="required">*</span></label>
                        <textarea name="decision_admin" class="form-control" rows="4" placeholder="Rédigez la décision officielle..." required></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Action <span class="required">*</span></label>
                        <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px">
                            <label style="padding:14px;border:2px solid var(--gray-200);border-radius:12px;cursor:pointer;text-align:center;transition:all .15s" onclick="this.style.borderColor='var(--green)'">
                                <input type="radio" name="action" value="confirmer" required style="display:none">
                                <i class="fas fa-check" style="font-size:20px;color:var(--green);display:block;margin-bottom:6px"></i>
                                <strong style="font-size:13px">Confirmer</strong>
                                <p style="font-size:11px;color:var(--gray-500);margin-top:4px">Infraction confirmée sans suspension</p>
                            </label>
                            <label style="padding:14px;border:2px solid var(--gray-200);border-radius:12px;cursor:pointer;text-align:center;transition:all .15s">
                                <input type="radio" name="action" value="suspendre_permis" style="display:none">
                                <i class="fas fa-ban" style="font-size:20px;color:var(--red);display:block;margin-bottom:6px"></i>
                                <strong style="font-size:13px">Suspendre</strong>
                                <p style="font-size:11px;color:var(--gray-500);margin-top:4px">Confirmer + suspendre le permis</p>
                            </label>
                            <label style="padding:14px;border:2px solid var(--gray-200);border-radius:12px;cursor:pointer;text-align:center;transition:all .15s">
                                <input type="radio" name="action" value="classer" style="display:none">
                                <i class="fas fa-archive" style="font-size:20px;color:var(--gray-400);display:block;margin-bottom:6px"></i>
                                <strong style="font-size:13px">Classer</strong>
                                <p style="font-size:11px;color:var(--gray-500);margin-top:4px">Classer sans suite</p>
                            </label>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-gavel"></i> Valider la décision</button>
                </form>
            </div>
        </div>
        @else
        <div class="card">
            <div class="card-header"><span class="card-title">Décision rendue</span></div>
            <div class="card-body">
                <div style="padding:14px;background:var(--gray-50);border-radius:10px;font-size:14px;margin-bottom:12px">{{ $infraction->decision_admin }}</div>
                <div style="font-size:13px;color:var(--gray-500)">Par {{ $infraction->traitePar?->nomComplet() }} le {{ $infraction->date_traitement?->format('d/m/Y') }}</div>
            </div>
        </div>
        @endif
    </div>

    <div class="card">
        <div class="card-body">
            <h3 style="font-size:15px;font-weight:700;margin-bottom:16px;color:var(--navy)">Permis concerné</h3>
            <div style="padding:14px;background:var(--gray-50);border-radius:12px">
                <div style="font-weight:700;font-size:14px;margin-bottom:4px">{{ $infraction->permis->numero_permis }}</div>
                <div style="font-size:13px;color:var(--gray-500)">{{ $infraction->permis->user->nomComplet() }}</div>
                <div style="margin-top:8px">{!! $infraction->permis->badgeStatut() !!}</div>
                <div style="margin-top:8px;font-size:12px;color:var(--gray-400)">
                    Expire le {{ \Carbon\Carbon::parse($infraction->permis->date_expiration)->format('d/m/Y') }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
