@extends('layouts.app')
@section('title','Dashboard Agent')
@section('page-title','Mon tableau de bord')

@section('content')
{{-- Bannière rôle --}}
@php
$roleConfig = match($user->role) {
    'policier'  => ['couleur'=>'blue', 'icone'=>'shield-halved', 'label'=>'Brigade de Contrôle — Policier', 'bg'=>'linear-gradient(135deg,#eff6ff,#dbeafe)', 'border'=>'#bfdbfe'],
    'urbanisme' => ['couleur'=>'amber','icone'=>'building',      'label'=>'Agent Urbanisme',                  'bg'=>'linear-gradient(135deg,#fffbeb,#fef3c7)', 'border'=>'#fde68a'],
    'commerce'  => ['couleur'=>'green','icone'=>'store',         'label'=>'Agent Commerce',                   'bg'=>'linear-gradient(135deg,#ecfdf5,#d1fae5)', 'border'=>'#a7f3d0'],
    default     => ['couleur'=>'navy', 'icone'=>'user-shield',   'label'=>'Agent',                            'bg'=>'white', 'border'=>'#e2e8f0'],
};
@endphp
<div style="background:{{ $roleConfig['bg'] }};border:1px solid {{ $roleConfig['border'] }};border-radius:16px;padding:24px;margin-bottom:28px;display:flex;align-items:center;justify-content:space-between">
    <div style="display:flex;align-items:center;gap:16px">
        <div class="stat-icon {{ $roleConfig['couleur'] }}" style="width:56px;height:56px;font-size:24px">
            <i class="fas fa-{{ $roleConfig['icone'] }}"></i>
        </div>
        <div>
            <h2 style="font-size:20px;font-weight:700;color:var(--gray-800)">{{ $user->nomComplet() }}</h2>
            <p style="font-size:13px;color:var(--gray-500)">{{ $roleConfig['label'] }} · Matricule : <strong>{{ $user->matricule }}</strong></p>
            <p style="font-size:12px;color:var(--gray-400)">{{ $user->service }}</p>
        </div>
    </div>
    <div style="display:flex;flex-wrap:wrap;gap:8px;justify-content:flex-end">
        @foreach($typesAcces as $type)
        <div style="padding:10px 16px;border-radius:12px;text-align:center;background:white;border:1px solid var(--gray-200);min-width:120px">
            <i class="fas fa-{{ $type->icone() }}" style="font-size:20px;color:var(--{{ $type->couleur() }});margin-bottom:4px;display:block"></i>
            <div style="font-size:12px;font-weight:600;color:var(--gray-700)">{{ $type->libelle }}</div>
        </div>
        @endforeach
    </div>
</div>

{{-- Stats --}}
<div class="stats-grid" style="grid-template-columns:repeat(4,1fr)">
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-id-card"></i></div>
        <div><div class="stat-value">{{ $stats['permis_actifs'] }}</div><div class="stat-label">Permis actifs</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon amber"><i class="fas fa-pause-circle"></i></div>
        <div><div class="stat-value">{{ $stats['permis_suspendus'] }}</div><div class="stat-label">Permis suspendus</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-gavel"></i></div>
        <div><div class="stat-value">{{ $stats['mes_infractions'] }}</div><div class="stat-label">Mes signalements</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon navy"><i class="fas fa-hourglass-half"></i></div>
        <div><div class="stat-value">{{ $stats['infractions_signalees'] }}</div><div class="stat-label">En attente admin</div></div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
    {{-- Permis récents --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-id-card" style="margin-right:8px;color:var(--navy)"></i>Permis récents</span>
            <a href="{{ route('agent.permis.index') }}" class="btn btn-outline btn-sm">Voir tout</a>
        </div>
        <div style="padding:8px 16px">
            @forelse($dernierPermis as $p)
            <div style="display:flex;align-items:center;gap:12px;padding:12px 8px;border-bottom:1px solid var(--gray-100)">
                <div class="stat-icon {{ $p->typePermis->couleur() }}" style="width:38px;height:38px;font-size:15px;flex-shrink:0">
                    <i class="fas fa-{{ $p->typePermis->icone() }}"></i>
                </div>
                <div style="flex:1;min-width:0">
                    <div style="font-size:13px;font-weight:700;font-family:monospace;color:var(--navy)">{{ $p->numero_permis }}</div>
                    <div style="font-size:12px;color:var(--gray-500)">{{ $p->user->nomComplet() }}</div>
                </div>
                <div style="text-align:right">
                    {!! $p->badgeStatut() !!}
                    <a href="{{ route('agent.permis.show', $p) }}" class="btn btn-sm btn-outline" style="display:block;margin-top:4px;font-size:11px">Voir</a>
                </div>
            </div>
            @empty
            <div style="text-align:center;padding:24px;color:var(--gray-400)"><i class="fas fa-inbox" style="font-size:28px"></i><p style="margin-top:8px;font-size:13px">Aucun permis</p></div>
            @endforelse
        </div>
    </div>

    {{-- Mes infractions --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-exclamation-triangle" style="margin-right:8px;color:var(--red)"></i>Mes signalements</span>
            <a href="{{ route('agent.sanctions.create') }}" class="btn btn-danger btn-sm"><i class="fas fa-plus"></i> Signaler</a>
        </div>
        <div style="padding:8px 16px">
            @forelse($mesInfractions as $inf)
            <div style="display:flex;align-items:flex-start;gap:12px;padding:12px 8px;border-bottom:1px solid var(--gray-100)">
                <div style="width:38px;height:38px;border-radius:10px;background:rgba(239,68,68,.1);color:var(--red);display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:15px">
                    <i class="fas fa-gavel"></i>
                </div>
                <div style="flex:1;min-width:0">
                    <div style="font-size:13px;font-weight:700;color:var(--red);font-family:monospace">{{ $inf->numero_infraction }}</div>
                    <div style="font-size:12px;color:var(--gray-500)">{{ $inf->permis->user->nomComplet() }}</div>
                    <div style="font-size:12px;color:var(--gray-600);white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $inf->description }}</div>
                </div>
                <div style="text-align:right;flex-shrink:0">
                    {!! $inf->badgeStatut() !!}
                </div>
            </div>
            @empty
            <div style="text-align:center;padding:24px;color:var(--gray-400)"><i class="fas fa-shield-halved" style="font-size:28px"></i><p style="margin-top:8px;font-size:13px">Aucun signalement</p></div>
            @endforelse
        </div>
    </div>
</div>
@endsection
