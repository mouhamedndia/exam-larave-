@extends('layouts.app')
@section('title','Demandes')
@section('page-title','Gestion des demandes')

@section('content')
<div class="card">
    <div class="card-header">
        <span class="card-title">Toutes les demandes</span>
        <div style="display:flex;gap:10px;flex-wrap:wrap">
            <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap">
                <select name="type" class="form-control" style="width:auto;padding:8px 12px" onchange="this.form.submit()">
                    <option value="">Tous les types</option>
                    @foreach($types as $t)
                    <option value="{{ $t->id }}" {{ request('type')==$t->id?'selected':'' }}>{{ $t->libelle }}</option>
                    @endforeach
                </select>
                <select name="statut" class="form-control" style="width:auto;padding:8px 12px" onchange="this.form.submit()">
                    <option value="">Tous les statuts</option>
                    <option value="en_attente" {{ request('statut')=='en_attente'?'selected':'' }}>En attente</option>
                    <option value="approuvee"  {{ request('statut')=='approuvee'?'selected':'' }}>Approuvées</option>
                    <option value="rejetee"    {{ request('statut')=='rejetee'?'selected':'' }}>Rejetées</option>
                </select>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Rechercher..." class="form-control" style="width:200px;padding:8px 12px">
                <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search"></i></button>
            </form>
        </div>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>N° Demande</th><th>Citoyen</th><th>Type</th><th>Priorité</th><th>Date</th><th>Statut</th><th>Action</th></tr>
            </thead>
            <tbody>
                @forelse($demandes as $d)
                <tr>
                    <td><strong style="font-family:monospace;color:var(--navy)">{{ $d->numero_demande }}</strong></td>
                    <td>
                        <div style="font-weight:600">{{ $d->user->nomComplet() }}</div>
                        <div style="font-size:12px;color:var(--gray-500)">{{ $d->user->email }}</div>
                    </td>
                    <td>
                        <span class="badge badge-{{ match($d->typePermis->code){ 'conduire'=>'info','arme'=>'danger','construire'=>'warning','commercial'=>'success',default=>'secondary'} }}">
                            {{ $d->typePermis->libelle }}
                        </span>
                    </td>
                    <td>
                        <span class="badge badge-{{ match($d->priorite){ 'urgente'=>'warning','critique'=>'danger',default=>'secondary'} }}">
                            {{ ucfirst($d->priorite) }}
                        </span>
                    </td>
                    <td style="font-size:13px;color:var(--gray-500)">{{ $d->created_at->format('d/m/Y') }}</td>
                    <td>{!! $d->badgeStatut() !!}</td>
                    <td><a href="{{ route('admin.demandes.show', $d) }}" class="btn btn-sm btn-outline"><i class="fas fa-eye"></i> Voir</a></td>
                </tr>
                @empty
                <tr><td colspan="7" style="text-align:center;padding:32px;color:var(--gray-400)">Aucune demande trouvée</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:16px">{{ $demandes->withQueryString()->links() }}</div>
</div>
@endsection
