@extends('layouts.app')
@section('title','Permis '.$permis->numero_permis)
@section('page-title','Mon permis')

@section('content')
<a href="{{ route('demandeur.permis.index') }}" class="btn btn-outline btn-sm" style="margin-bottom:24px"><i class="fas fa-arrow-left"></i> Retour</a>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:24px">
    <div>
        {{-- Carte permis visuelle --}}
        <div style="background:linear-gradient(135deg,var(--navy),var(--navy2));border-radius:20px;padding:32px;margin-bottom:24px;color:white;position:relative;overflow:hidden">
            <div style="position:absolute;top:-40px;right:-40px;width:200px;height:200px;border-radius:50%;background:rgba(201,168,76,.08)"></div>
            <div style="position:absolute;bottom:-60px;left:-20px;width:160px;height:160px;border-radius:50%;background:rgba(255,255,255,.04)"></div>
            <div style="display:flex;align-items:flex-start;justify-content:space-between;margin-bottom:24px;position:relative">
                <div>
                    <div style="font-size:11px;text-transform:uppercase;letter-spacing:1px;color:rgba(255,255,255,.5);margin-bottom:4px">République du Sénégal</div>
                    <div style="font-family:'Syne',sans-serif;font-size:20px;font-weight:700;color:var(--gold2)">{{ $permis->typePermis->libelle }}</div>
                </div>
                <div style="width:52px;height:52px;background:linear-gradient(135deg,var(--gold),var(--gold2));border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:24px;color:var(--navy)">
                    <i class="fas fa-{{ $permis->typePermis->icone() }}"></i>
                </div>
            </div>
            <div style="font-family:monospace;font-size:22px;font-weight:700;letter-spacing:2px;margin-bottom:20px;color:white">{{ $permis->numero_permis }}</div>
            <div style="display:flex;justify-content:space-between;position:relative">
                <div>
                    <div style="font-size:11px;color:rgba(255,255,255,.5);text-transform:uppercase;letter-spacing:.5px">Titulaire</div>
                    <div style="font-size:15px;font-weight:700">{{ $permis->user->nomComplet() }}</div>
                </div>
                <div>
                    <div style="font-size:11px;color:rgba(255,255,255,.5);text-transform:uppercase;letter-spacing:.5px">Émis le</div>
                    <div style="font-size:15px;font-weight:700">{{ \Carbon\Carbon::parse($permis->date_emission)->format('d/m/Y') }}</div>
                </div>
                <div>
                    <div style="font-size:11px;color:rgba(255,255,255,.5);text-transform:uppercase;letter-spacing:.5px">Expire le</div>
                    <div style="font-size:15px;font-weight:700;color:{{ $permis->estExpire() ? '#fca5a5' : '#6ee7b7' }}">{{ \Carbon\Carbon::parse($permis->date_expiration)->format('d/m/Y') }}</div>
                </div>
            </div>
        </div>

        {{-- Infractions --}}
        <div class="card">
            <div class="card-header"><span class="card-title"><i class="fas fa-exclamation-triangle" style="color:var(--red);margin-right:8px"></i>Infractions liées à ce permis</span></div>
            @if($permis->infractions->count())
            <div class="table-wrap">
                <table>
                    <thead><tr><th>N°</th><th>Date</th><th>Lieu</th><th>Statut</th></tr></thead>
                    <tbody>
                        @foreach($permis->infractions as $inf)
                        <tr>
                            <td style="font-family:monospace;font-size:12px;color:var(--red)">{{ $inf->numero_infraction }}</td>
                            <td style="font-size:13px;color:var(--gray-500)">{{ \Carbon\Carbon::parse($inf->date_infraction)->format('d/m/Y') }}</td>
                            <td style="font-size:13px">{{ $inf->lieu }}</td>
                            <td>{!! $inf->badgeStatut() !!}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @else
            <div style="text-align:center;padding:24px;color:var(--gray-400)">
                <i class="fas fa-check-circle" style="font-size:28px;margin-bottom:8px"></i>
                <p style="font-size:13px">Aucune infraction — Continuez ainsi !</p>
            </div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h4 style="font-size:15px;font-weight:700;margin-bottom:16px;color:var(--navy)">Informations</h4>
            <div style="margin-bottom:12px"><div style="font-size:12px;color:var(--gray-500)">Statut</div><div style="margin-top:4px">{!! $permis->badgeStatut() !!}</div></div>
            <div style="margin-bottom:12px"><div style="font-size:12px;color:var(--gray-500)">Type</div><div style="font-weight:600;font-size:14px">{{ $permis->typePermis->libelle }}</div></div>
            @php $jours = \Carbon\Carbon::now()->diffInDays(\Carbon\Carbon::parse($permis->date_expiration), false); @endphp
            <div style="padding:14px;border-radius:12px;text-align:center;background:{{ $jours < 0 ? '#fef2f2' : ($jours < 30 ? '#fffbeb' : '#ecfdf5') }};margin-top:16px">
                <div style="font-size:32px;font-weight:800;color:{{ $jours < 0 ? 'var(--red)' : ($jours < 30 ? 'var(--amber)' : 'var(--green)') }}">{{ abs($jours) }}</div>
                <div style="font-size:12px;color:var(--gray-500)">jours {{ $jours < 0 ? 'expirés' : 'restants' }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
