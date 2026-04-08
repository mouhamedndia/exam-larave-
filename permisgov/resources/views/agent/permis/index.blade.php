@extends('layouts.app')
@section('title','Permis')
@section('page-title','Permis — ma compétence')

@section('content')
{{-- Chips des types accessibles --}}
<div style="display:flex;gap:10px;margin-bottom:20px;flex-wrap:wrap">
    @foreach($typesAcces as $type)
    <div style="display:flex;align-items:center;gap:8px;padding:8px 16px;border-radius:30px;background:white;border:1.5px solid var(--gray-200)">
        <i class="fas fa-{{ $type->icone() }}" style="color:var(--{{ $type->couleur() }})"></i>
        <span style="font-size:13px;font-weight:600;color:var(--gray-700)">{{ $type->libelle }}</span>
        <span style="background:var(--gray-100);color:var(--gray-500);font-size:11px;font-weight:700;padding:2px 8px;border-radius:20px">
            {{ $type->permis()->where('statut','actif')->count() }} actifs
        </span>
    </div>
    @endforeach
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">Liste des permis</span>
        <form method="GET" style="display:flex;gap:8px;flex-wrap:wrap">
            <select name="type" class="form-control" style="width:auto;padding:8px 12px" onchange="this.form.submit()">
                <option value="">Tous mes types</option>
                @foreach($typesAcces as $t)
                <option value="{{ $t->id }}" {{ request('type')==$t->id?'selected':'' }}>{{ $t->libelle }}</option>
                @endforeach
            </select>
            <select name="statut" class="form-control" style="width:auto;padding:8px 12px" onchange="this.form.submit()">
                <option value="">Tous statuts</option>
                <option value="actif"    {{ request('statut')=='actif'    ?'selected':'' }}>Actif</option>
                <option value="suspendu" {{ request('statut')=='suspendu' ?'selected':'' }}>Suspendu</option>
                <option value="expire"   {{ request('statut')=='expire'   ?'selected':'' }}>Expiré</option>
            </select>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="N° permis ou nom..." class="form-control" style="width:200px;padding:8px 12px">
            <button class="btn btn-primary btn-sm"><i class="fas fa-search"></i></button>
        </form>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>N° Permis</th><th>Titulaire</th><th>Type</th><th>Émission</th><th>Expiration</th><th>Statut</th><th>Infractions</th><th>Action</th></tr>
            </thead>
            <tbody>
                @forelse($permis as $p)
                <tr>
                    <td><strong style="font-family:monospace;color:var(--navy)">{{ $p->numero_permis }}</strong></td>
                    <td>
                        <div style="font-weight:600">{{ $p->user->nomComplet() }}</div>
                        <div style="font-size:12px;color:var(--gray-500)">{{ $p->user->telephone }}</div>
                    </td>
                    <td>
                        <span class="badge badge-{{ match($p->typePermis->code){ 'conduire'=>'info','arme'=>'danger','construire'=>'warning','commercial'=>'success',default=>'secondary'} }}">
                            <i class="fas fa-{{ $p->typePermis->icone() }}" style="margin-right:4px"></i>{{ $p->typePermis->libelle }}
                        </span>
                    </td>
                    <td style="font-size:13px;color:var(--gray-500)">{{ \Carbon\Carbon::parse($p->date_emission)->format('d/m/Y') }}</td>
                    <td style="font-size:13px;color:{{ $p->estExpire() ? 'var(--red)' : 'var(--gray-500)' }}">
                        {{ \Carbon\Carbon::parse($p->date_expiration)->format('d/m/Y') }}
                        @if($p->estExpire()) <span style="font-size:11px">(expiré)</span> @endif
                    </td>
                    <td>{!! $p->badgeStatut() !!}</td>
                    <td style="text-align:center">
                        @php $nbInf = $p->infractions()->count(); @endphp
                        <span class="badge badge-{{ $nbInf > 0 ? 'danger' : 'secondary' }}">{{ $nbInf }}</span>
                    </td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <a href="{{ route('agent.permis.show', $p) }}" class="btn btn-sm btn-outline"><i class="fas fa-eye"></i></a>
                            <a href="{{ route('agent.sanctions.create', ['permis_id'=>$p->id]) }}" class="btn btn-sm btn-danger" title="Signaler infraction"><i class="fas fa-gavel"></i></a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" style="text-align:center;padding:32px;color:var(--gray-400)">Aucun permis trouvé</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div style="padding:16px">{{ $permis->withQueryString()->links() }}</div>
</div>
@endsection
