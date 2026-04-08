@extends('layouts.app')
@section('title','Mes permis')
@section('page-title','Mes permis')

@section('content')
<div class="card">
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>N° Permis</th><th>Type</th><th>Date émission</th><th>Date expiration</th><th>Statut</th><th>Action</th></tr>
            </thead>
            <tbody>
                @forelse($permis as $p)
                <tr>
                    <td><strong style="font-family:monospace;color:var(--navy)">{{ $p->numero_permis }}</strong></td>
                    <td>
                        <span class="badge badge-{{ match($p->typePermis->code){ 'conduire'=>'info','arme'=>'danger','construire'=>'warning','commercial'=>'success',default=>'secondary'} }}">
                            <i class="fas fa-{{ $p->typePermis->icone() }}" style="margin-right:4px"></i>{{ $p->typePermis->libelle }}
                        </span>
                    </td>
                    <td style="font-size:13px;color:var(--gray-500)">{{ \Carbon\Carbon::parse($p->date_emission)->format('d/m/Y') }}</td>
                    <td style="font-size:13px;color:{{ $p->estExpire() ? 'var(--red)' : 'var(--gray-500)' }}">{{ \Carbon\Carbon::parse($p->date_expiration)->format('d/m/Y') }}</td>
                    <td>{!! $p->badgeStatut() !!}</td>
                    <td><a href="{{ route('demandeur.permis.show', $p) }}" class="btn btn-sm btn-outline"><i class="fas fa-eye"></i> Voir</a></td>
                </tr>
                @empty
                <tr><td colspan="6" style="text-align:center;padding:48px;color:var(--gray-400)">
                    <i class="fas fa-id-card" style="font-size:36px;margin-bottom:12px;display:block"></i>
                    <p>Aucun permis délivré</p>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
