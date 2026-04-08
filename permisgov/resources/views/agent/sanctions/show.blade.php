@extends('layouts.app')
@section('title','Infraction '.$infraction->numero_infraction)
@section('page-title','Détail du signalement')

@section('content')
<a href="{{ route('agent.sanctions.index') }}" class="btn btn-outline btn-sm" style="margin-bottom:24px"><i class="fas fa-arrow-left"></i> Retour</a>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:24px">
    <div>
        <div style="background:linear-gradient(135deg,#fef2f2,#fee2e2);border:1px solid #fecaca;border-radius:16px;padding:20px;margin-bottom:24px;display:flex;align-items:center;gap:14px">
            <div style="width:48px;height:48px;background:rgba(239,68,68,.15);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:22px;color:var(--red)"><i class="fas fa-gavel"></i></div>
            <div>
                <h2 style="font-weight:700;font-size:18px">{{ $infraction->numero_infraction }}</h2>
                <p style="font-size:13px;color:var(--gray-500);margin-top:4px">{!! $infraction->badgeStatut() !!}</p>
            </div>
        </div>

        <div class="card" style="margin-bottom:20px">
            <div class="card-header"><span class="card-title">Détails</span></div>
            <div class="card-body">
                <div class="info-row"><span class="info-label">Permis concerné</span><span class="info-value">{{ $infraction->permis->numero_permis }}</span></div>
                <div class="info-row"><span class="info-label">Titulaire</span><span class="info-value">{{ $infraction->permis->user->nomComplet() }}</span></div>
                <div class="info-row"><span class="info-label">Date infraction</span><span class="info-value">{{ \Carbon\Carbon::parse($infraction->date_infraction)->format('d/m/Y à H:i') }}</span></div>
                <div class="info-row"><span class="info-label">Lieu</span><span class="info-value">{{ $infraction->lieu }}</span></div>
                <div class="info-row"><span class="info-label">Sanction recommandée</span><span class="info-value">{{ str_replace('_',' ',ucfirst($infraction->type_sanction)) }}</span></div>
                <div style="padding:16px 0">
                    <div class="info-label" style="margin-bottom:8px">Description</div>
                    <div style="background:var(--gray-50);border-radius:10px;padding:14px;font-size:14px;color:var(--gray-700)">{{ $infraction->description }}</div>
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

        @if($infraction->decision_admin)
        <div class="card" style="border:2px solid {{ $infraction->statut === 'confirme' ? 'var(--red)' : 'var(--gray-200)' }}">
            <div class="card-header"><span class="card-title">⚖️ Décision de l'administration</span></div>
            <div class="card-body">
                <div style="background:var(--gray-50);border-radius:10px;padding:14px;font-size:14px">{{ $infraction->decision_admin }}</div>
                <div style="margin-top:12px;font-size:13px;color:var(--gray-500)">
                    Décidé par {{ $infraction->traitePar?->nomComplet() }} le {{ $infraction->date_traitement?->format('d/m/Y') }}
                </div>
            </div>
        </div>
        @else
        <div style="padding:20px;text-align:center;background:var(--gray-50);border-radius:12px;color:var(--gray-500)">
            <i class="fas fa-clock" style="font-size:28px;margin-bottom:8px;display:block"></i>
            <p style="font-size:14px">En attente de traitement par l'administration</p>
        </div>
        @endif
    </div>

    <div class="card">
        <div class="card-body">
            <h4 style="font-size:15px;font-weight:700;color:var(--navy);margin-bottom:16px">Permis concerné</h4>
            <div style="padding:14px;background:var(--gray-50);border-radius:12px">
                <div style="font-weight:700;margin-bottom:4px">{{ $infraction->permis->numero_permis }}</div>
                <div style="font-size:13px;color:var(--gray-500);margin-bottom:8px">{{ $infraction->permis->user->nomComplet() }}</div>
                {!! $infraction->permis->badgeStatut() !!}
            </div>
            <div style="margin-top:16px">
                <a href="{{ route('agent.permis.show', $infraction->permis) }}" class="btn btn-outline" style="width:100%;justify-content:center">
                    <i class="fas fa-eye"></i> Voir le permis
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
