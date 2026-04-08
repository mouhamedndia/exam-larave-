@extends('layouts.app')
@section('title','Mes demandes')
@section('page-title','Mes demandes de permis')

@section('content')
<div style="display:flex;justify-content:flex-end;margin-bottom:20px">
    <a href="{{ route('demandeur.demandes.create') }}" class="btn btn-gold"><i class="fas fa-plus"></i> Nouvelle demande</a>
</div>
<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>N° Demande</th><th>Type de permis</th><th>Priorité</th><th>Date soumission</th><th>Statut</th><th>Détail</th></tr>
            </thead>
            <tbody>
                @forelse($demandes as $d)
                <tr>
                    <td><strong style="font-family:monospace;color:var(--navy)">{{ $d->numero_demande }}</strong></td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px">
                            <div class="stat-icon {{ $d->typePermis->couleur() }}" style="width:30px;height:30px;font-size:13px">
                                <i class="fas fa-{{ $d->typePermis->icone() }}"></i>
                            </div>
                            {{ $d->typePermis->libelle }}
                        </div>
                    </td>
                    <td><span class="badge badge-{{ match($d->priorite){ 'urgente'=>'warning','critique'=>'danger',default=>'secondary'} }}">{{ ucfirst($d->priorite) }}</span></td>
                    <td style="font-size:13px;color:var(--gray-500)">{{ $d->created_at->format('d/m/Y') }}</td>
                    <td>{!! $d->badgeStatut() !!}</td>
                    <td><a href="{{ route('demandeur.demandes.show', $d) }}" class="btn btn-sm btn-outline"><i class="fas fa-eye"></i> Voir</a></td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:48px;color:var(--gray-400)">
                    <i class="fas fa-file-alt" style="font-size:36px;margin-bottom:12px;display:block"></i>
                    <p>Vous n'avez aucune demande en cours.</p>
                    <a href="{{ route('demandeur.demandes.create') }}" class="btn btn-gold" style="margin-top:16px;display:inline-flex">Faire une demande</a>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:16px">{{ $demandes->links() }}</div>
</div>
@endsection
