@extends('layouts.app')
@section('title','Permis '.$permis->numero_permis)
@section('page-title','Détail du permis')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
    <a href="{{ route('agent.permis.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Retour</a>
    <a href="{{ route('agent.sanctions.create', ['permis_id'=>$permis->id]) }}" class="btn btn-danger">
        <i class="fas fa-gavel"></i> Signaler une infraction
    </a>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:24px">
    <div>
        {{-- Header --}}
        <div class="permis-type-header {{ $permis->typePermis->code }}">
            <div class="permis-type-icon"><i class="fas fa-{{ $permis->typePermis->icone() }}"></i></div>
            <div>
                <h2 style="font-size:20px;font-weight:700;color:var(--gray-800)">{{ $permis->numero_permis }}</h2>
                <p style="font-size:13px;color:var(--gray-500);margin-top:4px">{{ $permis->typePermis->libelle }} · {!! $permis->badgeStatut() !!}</p>
            </div>
        </div>

        {{-- Infos titulaire --}}
        <div class="card" style="margin-bottom:20px">
            <div class="card-header"><span class="card-title"><i class="fas fa-user"></i> Titulaire du permis</span></div>
            <div class="card-body">
                <div style="display:flex;align-items:center;gap:16px;margin-bottom:16px">
                    <div class="user-avatar" style="width:52px;height:52px;font-size:20px">
                        {{ strtoupper(substr($permis->user->prenom,0,1).substr($permis->user->nom,0,1)) }}
                    </div>
                    <div>
                        <div style="font-size:18px;font-weight:700">{{ $permis->user->nomComplet() }}</div>
                        <div style="font-size:13px;color:var(--gray-500)">{{ $permis->user->email }}</div>
                    </div>
                </div>
                <div class="info-row"><span class="info-label">Téléphone</span><span class="info-value">{{ $permis->user->telephone }}</span></div>
                <div class="info-row"><span class="info-label">Adresse</span><span class="info-value">{{ $permis->user->adresse ?? 'Non renseignée' }}</span></div>
                <div class="info-row"><span class="info-label">Date d'émission</span><span class="info-value">{{ \Carbon\Carbon::parse($permis->date_emission)->format('d/m/Y') }}</span></div>
                <div class="info-row">
                    <span class="info-label">Date d'expiration</span>
                    <span class="info-value" style="color:{{ $permis->estExpire() ? 'var(--red)' : 'var(--green)' }}">
                        {{ \Carbon\Carbon::parse($permis->date_expiration)->format('d/m/Y') }}
                        @if($permis->estExpire()) <strong>(EXPIRÉ)</strong> @endif
                    </span>
                </div>
            </div>
        </div>

        {{-- Documents de la demande --}}
        @if($permis->demande && $permis->demande->documents->count())
        <div class="card" style="margin-bottom:20px">
            <div class="card-header"><span class="card-title"><i class="fas fa-paperclip"></i> Documents fournis lors de la demande</span></div>
            <div class="card-body">
                @foreach($permis->demande->documents as $doc)
                <div style="display:flex;align-items:center;gap:12px;padding:10px;border:1px solid var(--gray-100);border-radius:10px;margin-bottom:8px">
                    <div style="width:36px;height:36px;background:var(--gray-100);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--navy);font-size:14px">
                        <i class="fas fa-{{ str_contains($doc->mime_type,'pdf')?'file-pdf':'image' }}"></i>
                    </div>
                    <div style="flex:1">
                        <div style="font-size:13px;font-weight:600">{{ ucfirst(str_replace('_',' ',$doc->type_document)) }}</div>
                    </div>
                    <a href="{{ Storage::url($doc->chemin_fichier) }}" target="_blank" class="btn btn-sm btn-outline"><i class="fas fa-eye"></i></a>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        {{-- Infractions sur ce permis --}}
        <div class="card">
            <div class="card-header">
                <span class="card-title"><i class="fas fa-exclamation-triangle" style="color:var(--red);margin-right:8px"></i>Infractions sur ce permis</span>
            </div>
            @if($permis->infractions->count())
            <div class="table-wrap">
                <table>
                    <thead><tr><th>N°</th><th>Agent</th><th>Date</th><th>Description</th><th>Statut</th></tr></thead>
                    <tbody>
                        @foreach($permis->infractions as $inf)
                        <tr>
                            <td><strong style="font-family:monospace;color:var(--red);font-size:12px">{{ $inf->numero_infraction }}</strong></td>
                            <td style="font-size:13px">{{ $inf->agent->nomComplet() }}</td>
                            <td style="font-size:13px;color:var(--gray-500)">{{ \Carbon\Carbon::parse($inf->date_infraction)->format('d/m/Y') }}</td>
                            <td style="font-size:13px;max-width:200px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $inf->description }}</td>
                            <td>{!! $inf->badgeStatut() !!}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div style="text-align:center;padding:24px;color:var(--gray-400)"><i class="fas fa-check-circle" style="font-size:28px"></i><p style="font-size:13px;margin-top:8px">Aucune infraction enregistrée</p></div>
            @endif
        </div>
    </div>

    {{-- Sidebar --}}
    <div>
        <div class="card" style="margin-bottom:16px">
            <div class="card-body" style="text-align:center">
                @php $jours = \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($permis->date_expiration), false); @endphp
                <div style="font-size:42px;font-weight:800;color:{{ $jours < 0 ? 'var(--red)' : ($jours < 30 ? 'var(--amber)' : 'var(--green)') }}">
                    {{ abs($jours) }}
                </div>
                <div style="font-size:13px;color:var(--gray-500)">
                    jours {{ $jours < 0 ? 'depuis expiration' : 'avant expiration' }}
                </div>
                <div style="margin-top:16px;padding:12px;background:var(--gray-50);border-radius:10px;font-size:12px;color:var(--gray-500)">
                    Émis le {{ \Carbon\Carbon::parse($permis->date_emission)->format('d/m/Y') }}<br>
                    Expire le {{ \Carbon\Carbon::parse($permis->date_expiration)->format('d/m/Y') }}
                </div>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h4 style="font-size:14px;font-weight:700;color:var(--navy);margin-bottom:12px">Actions rapides</h4>
                <a href="{{ route('agent.sanctions.create', ['permis_id'=>$permis->id]) }}" class="btn btn-danger" style="width:100%;justify-content:center;margin-bottom:8px">
                    <i class="fas fa-gavel"></i> Signaler une infraction
                </a>
                <a href="{{ route('agent.sanctions.index') }}" class="btn btn-outline" style="width:100%;justify-content:center">
                    <i class="fas fa-list"></i> Mes signalements
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
