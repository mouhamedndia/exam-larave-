@extends('layouts.app')
@section('title','Dashboard Admin')
@section('page-title','Tableau de bord')

@section('content')
{{-- Stats globales --}}
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon amber"><i class="fas fa-hourglass-half"></i></div>
        <div><div class="stat-value">{{ $stats['demandes_attente'] }}</div><div class="stat-label">Demandes en attente</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
        <div><div class="stat-value">{{ $stats['permis_actifs'] }}</div><div class="stat-label">Permis actifs</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-exclamation-triangle"></i></div>
        <div><div class="stat-value">{{ $stats['infractions'] }}</div><div class="stat-label">Infractions signalées</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon blue"><i class="fas fa-user-shield"></i></div>
        <div><div class="stat-value">{{ $stats['total_agents'] }}</div><div class="stat-label">Agents actifs</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon navy"><i class="fas fa-users"></i></div>
        <div><div class="stat-value">{{ $stats['total_demandeurs'] }}</div><div class="stat-label">Citoyens enregistrés</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon gold"><i class="fas fa-id-card"></i></div>
        <div><div class="stat-value">{{ $stats['total_demandes'] }}</div><div class="stat-label">Total demandes</div></div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px;margin-bottom:28px">
    {{-- Par type de permis --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-chart-bar" style="color:var(--navy);margin-right:8px"></i>Statistiques par type</span>
        </div>
        <div class="card-body" style="padding:16px">
            @foreach($types as $type)
            @php
                $colors = ['conduire'=>'blue','arme'=>'red','construire'=>'amber','commercial'=>'green'];
                $icons  = ['conduire'=>'car','arme'=>'shield-halved','construire'=>'building','commercial'=>'store'];
                $c = $colors[$type->code] ?? 'navy';
                $i = $icons[$type->code] ?? 'file';
            @endphp
            <div style="display:flex;align-items:center;gap:14px;padding:14px;border-radius:12px;margin-bottom:8px;background:var(--gray-50);border:1px solid var(--gray-100)">
                <div class="stat-icon {{ $c }}" style="width:40px;height:40px;font-size:16px">
                    <i class="fas fa-{{ $i }}"></i>
                </div>
                <div style="flex:1">
                    <div style="font-size:14px;font-weight:700;color:var(--gray-800)">{{ $type->libelle }}</div>
                    <div style="font-size:12px;color:var(--gray-500);margin-top:2px">
                        {{ $type->demandes_count }} demandes · {{ $type->permis_actifs_count }} permis actifs
                    </div>
                </div>
                <div style="text-align:right">
                    @if($type->demandes_attente_count > 0)
                    <span class="badge badge-warning">{{ $type->demandes_attente_count }} en attente</span>
                    @else
                    <span class="badge badge-success">À jour</span>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
    </div>

    {{-- Infractions récentes --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-exclamation-triangle" style="color:var(--red);margin-right:8px"></i>Infractions à traiter</span>
            <a href="{{ route('admin.sanctions.index') }}" class="btn btn-outline btn-sm">Voir tout</a>
        </div>
        <div style="padding:16px">
            @forelse($infractionsPendantes as $inf)
            <div style="display:flex;align-items:flex-start;gap:12px;padding:12px;border-radius:10px;margin-bottom:8px;border:1px solid var(--gray-100)">
                <div style="width:36px;height:36px;border-radius:10px;background:rgba(239,68,68,.1);color:var(--red);display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="fas fa-gavel"></i>
                </div>
                <div style="flex:1;min-width:0">
                    <div style="font-size:13px;font-weight:700;color:var(--gray-800)">{{ $inf->numero_infraction }}</div>
                    <div style="font-size:12px;color:var(--gray-500)">{{ $inf->permis->user->nomComplet() }} · {{ $inf->agent->nomComplet() }}</div>
                    <div style="font-size:12px;color:var(--gray-600);margin-top:2px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $inf->description }}</div>
                </div>
                <a href="{{ route('admin.sanctions.show', $inf) }}" class="btn btn-sm btn-primary">Traiter</a>
            </div>
            @empty
            <div style="text-align:center;padding:24px;color:var(--gray-400)">
                <i class="fas fa-check-circle" style="font-size:28px;margin-bottom:8px"></i>
                <p style="font-size:13px">Aucune infraction en attente</p>
            </div>
            @endforelse
        </div>
    </div>
</div>

{{-- Dernières demandes --}}
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-file-alt" style="color:var(--navy);margin-right:8px"></i>Dernières demandes</span>
        <a href="{{ route('admin.demandes.index') }}" class="btn btn-primary btn-sm">
            <i class="fas fa-arrow-right"></i> Toutes les demandes
        </a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>N° Demande</th>
                    <th>Citoyen</th>
                    <th>Type de permis</th>
                    <th>Date</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dernieresDemandes as $d)
                <tr>
                    <td><strong style="font-family:monospace;color:var(--navy)">{{ $d->numero_demande }}</strong></td>
                    <td>{{ $d->user->nomComplet() }}</td>
                    <td>
                        <span class="badge badge-{{ match($d->typePermis->code) { 'conduire'=>'info', 'arme'=>'danger', 'construire'=>'warning', 'commercial'=>'success', default=>'secondary' } }}">
                            <i class="fas fa-{{ $d->typePermis->icone() }}" style="margin-right:4px"></i>
                            {{ $d->typePermis->libelle }}
                        </span>
                    </td>
                    <td style="color:var(--gray-500);font-size:13px">{{ $d->created_at->format('d/m/Y') }}</td>
                    <td>{!! $d->badgeStatut() !!}</td>
                    <td>
                        <a href="{{ route('admin.demandes.show', $d) }}" class="btn btn-sm btn-outline">
                            <i class="fas fa-eye"></i> Voir
                        </a>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
