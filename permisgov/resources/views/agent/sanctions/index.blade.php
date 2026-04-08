@extends('layouts.app')
@section('title','Mes signalements')
@section('page-title','Mes signalements d\'infractions')

@section('content')
<div style="display:flex;justify-content:flex-end;margin-bottom:20px">
    <a href="{{ route('agent.sanctions.create') }}" class="btn btn-danger"><i class="fas fa-plus"></i> Nouveau signalement</a>
</div>
<div class="card">
    <div class="card-header"><span class="card-title"><i class="fas fa-gavel" style="color:var(--red);margin-right:8px"></i>Infractions signalées par moi</span></div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>N° Infraction</th><th>Permis / Titulaire</th><th>Type</th><th>Date</th><th>Lieu</th><th>Sanction</th><th>Statut</th><th>Détail</th></tr>
            </thead>
            <tbody>
                @forelse($infractions as $inf)
                <tr>
                    <td><strong style="font-family:monospace;color:var(--red);font-size:12px">{{ $inf->numero_infraction }}</strong></td>
                    <td>
                        <div style="font-weight:600;font-size:13px">{{ $inf->permis->numero_permis }}</div>
                        <div style="font-size:12px;color:var(--gray-500)">{{ $inf->permis->user->nomComplet() }}</div>
                    </td>
                    <td><span class="badge badge-{{ match($inf->typePermis->code){ 'conduire'=>'info','arme'=>'danger','construire'=>'warning','commercial'=>'success',default=>'secondary'} }}">{{ $inf->typePermis->libelle }}</span></td>
                    <td style="font-size:13px;color:var(--gray-500)">{{ \Carbon\Carbon::parse($inf->date_infraction)->format('d/m/Y') }}</td>
                    <td style="font-size:13px">{{ $inf->lieu }}</td>
                    <td><span class="badge badge-warning">{{ str_replace('_',' ',ucfirst($inf->type_sanction)) }}</span></td>
                    <td>{!! $inf->badgeStatut() !!}</td>
                    <td><a href="{{ route('agent.sanctions.show', $inf) }}" class="btn btn-sm btn-outline"><i class="fas fa-eye"></i></a></td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:32px;color:var(--gray-400)">Vous n'avez signalé aucune infraction</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:16px">{{ $infractions->links() }}</div>
</div>
@endsection
