@extends('layouts.app')
@section('title','Gestion des agents')
@section('page-title','Agents')

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">Tous les agents</span>
        <a href="{{ route('admin.agents.create') }}" class="btn btn-gold">
            <i class="fas fa-plus"></i> Créer un agent
        </a>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Agent</th><th>Matricule</th><th>Rôle / Compétences</th><th>Service</th><th>Statut</th><th>Infractions</th><th>Actions</th></tr>
            </thead>
            <tbody>
                @forelse($agents as $agent)
                <tr>
                    <td>
                        <div style="display:flex;align-items:center;gap:10px">
                            <div class="user-avatar" style="width:36px;height:36px;font-size:13px">{{ strtoupper(substr($agent->prenom,0,1).substr($agent->nom,0,1)) }}</div>
                            <div>
                                <div style="font-weight:600">{{ $agent->nomComplet() }}</div>
                                <div style="font-size:12px;color:var(--gray-500)">{{ $agent->email }}</div>
                            </div>
                        </div>
                    </td>
                    <td style="font-family:monospace;font-size:13px">{{ $agent->matricule }}</td>
                    <td>
                        <div style="display:flex;flex-wrap:wrap;gap:4px">
                            @foreach($agent->typesPermisAccessibles() as $code)
                            <span class="permis-type-chip chip-{{ $code }}" style="font-size:11px;padding:3px 8px">
                                {{ match($code){ 'conduire'=>'Conduite','arme'=>'Port d\'arme','construire'=>'Construction','commercial'=>'Commercial',default=>$code} }}
                            </span>
                            @endforeach
                        </div>
                    </td>
                    <td style="font-size:13px;color:var(--gray-600)">{{ $agent->service }}</td>
                    <td>
                        @if($agent->actif)
                            <span class="badge badge-success">Actif</span>
                        @else
                            <span class="badge badge-danger">Inactif</span>
                        @endif
                    </td>
                    <td style="text-align:center">
                        <span class="badge badge-{{ $agent->infractions_count > 0 ? 'warning' : 'secondary' }}">{{ $agent->infractions_count }}</span>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <a href="{{ route('admin.agents.edit', $agent) }}" class="btn btn-sm btn-outline"><i class="fas fa-edit"></i></a>
                            <form action="{{ route('admin.agents.toggle', $agent) }}" method="POST" style="display:inline">
                                @csrf
                                <button type="submit" class="btn btn-sm {{ $agent->actif ? 'btn-danger' : 'btn-success' }}">
                                    <i class="fas fa-{{ $agent->actif ? 'ban' : 'check' }}"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:32px;color:var(--gray-400)">Aucun agent</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:16px">{{ $agents->links() }}</div>
</div>
@endsection
