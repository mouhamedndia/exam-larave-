@extends('layouts.app')
@section('title','Infractions')
@section('page-title','Gestion des infractions')

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title"><i class="fas fa-gavel" style="color:var(--red);margin-right:8px"></i>Toutes les infractions signalées</span>
        <form method="GET" style="display:flex;gap:8px">
            <select name="statut" class="form-control" style="width:auto;padding:8px 12px" onchange="this.form.submit()">
                <option value="">Tous les statuts</option>
                <option value="signale"  {{ request('statut')=='signale' ?'selected':'' }}>Signalées</option>
                <option value="confirme" {{ request('statut')=='confirme'?'selected':'' }}>Confirmées</option>
                <option value="classe"   {{ request('statut')=='classe'  ?'selected':'' }}>Classées</option>
            </select>
        </form>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>N° Infraction</th><th>Permis / Titulaire</th><th>Type</th><th>Agent signaleur</th><th>Date</th><th>Sanction</th><th>Statut</th><th>Action</th></tr>
            </thead>
            <tbody>
                @forelse($infractions as $inf)
                <tr>
                    <td><strong style="font-family:monospace;color:var(--red)">{{ $inf->numero_infraction }}</strong></td>
                    <td>
                        <div style="font-weight:600">{{ $inf->permis->numero_permis }}</div>
                        <div style="font-size:12px;color:var(--gray-500)">{{ $inf->permis->user->nomComplet() }}</div>
                    </td>
                    <td>
                        <span class="badge badge-{{ match($inf->typePermis->code){ 'conduire'=>'info','arme'=>'danger','construire'=>'warning','commercial'=>'success',default=>'secondary'} }}">
                            {{ $inf->typePermis->libelle }}
                        </span>
                    </td>
                    <td style="font-size:13px">{{ $inf->agent->nomComplet() }}</td>
                    <td style="font-size:13px;color:var(--gray-500)">{{ \Carbon\Carbon::parse($inf->date_infraction)->format('d/m/Y') }}</td>
                    <td>
                        <span class="badge badge-{{ match($inf->type_sanction){ 'suspension_recommandee'=>'danger','amende'=>'warning',default=>'secondary'} }}">
                            {{ str_replace('_',' ',ucfirst($inf->type_sanction)) }}
                        </span>
                    </td>
                    <td>{!! $inf->badgeStatut() !!}</td>
                    <td><a href="{{ route('admin.sanctions.show', $inf) }}" class="btn btn-sm btn-outline"><i class="fas fa-eye"></i> Traiter</a></td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:32px;color:var(--gray-400)">Aucune infraction</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:16px">{{ $infractions->links() }}</div>
</div>
@endsection
