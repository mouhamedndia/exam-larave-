@extends('layouts.app')
@section('title','Mon espace')
@section('page-title','Mon espace citoyen')

@section('content')
{{-- Notifications non lues --}}
@if($notifications->count())
<div style="margin-bottom:24px">
    @foreach($notifications as $notif)
    <div class="alert alert-{{ match($notif->type){ 'succes'=>'success','erreur'=>'danger','alerte'=>'warning',default=>'info'} }}" style="margin-bottom:8px">
        <i class="fas fa-{{ match($notif->type){ 'succes'=>'check-circle','erreur'=>'times-circle','alerte'=>'exclamation-triangle',default=>'info-circle'} }}"></i>
        <div>
            <strong>{{ $notif->titre }}</strong><br>
            <span style="font-size:13px">{{ $notif->message }}</span>
        </div>
    </div>
    @endforeach
</div>
@endif

{{-- Stats --}}
<div class="stats-grid" style="grid-template-columns:repeat(5,1fr)">
    <div class="stat-card">
        <div class="stat-icon navy"><i class="fas fa-file-alt"></i></div>
        <div><div class="stat-value">{{ $stats['total_demandes'] }}</div><div class="stat-label">Total demandes</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon amber"><i class="fas fa-hourglass-half"></i></div>
        <div><div class="stat-value">{{ $stats['en_attente'] }}</div><div class="stat-label">En attente</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
        <div><div class="stat-value">{{ $stats['approuvees'] }}</div><div class="stat-label">Approuvées</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon red"><i class="fas fa-times-circle"></i></div>
        <div><div class="stat-value">{{ $stats['rejetees'] }}</div><div class="stat-label">Rejetées</div></div>
    </div>
    <div class="stat-card">
        <div class="stat-icon gold"><i class="fas fa-id-card"></i></div>
        <div><div class="stat-value">{{ $stats['permis_actifs'] }}</div><div class="stat-label">Permis actifs</div></div>
    </div>
</div>

{{-- Types de permis disponibles --}}
<div style="margin-bottom:28px">
    <h3 style="font-size:16px;font-weight:700;color:var(--gray-800);margin-bottom:16px">Faire une nouvelle demande</h3>
    <div style="display:grid;grid-template-columns:repeat(4,1fr);gap:16px">
        @foreach(\App\Models\TypePermis::where('actif',true)->get() as $type)
        <a href="{{ route('demandeur.demandes.create', ['type'=>$type->code]) }}" style="text-decoration:none">
            <div class="permis-type-header {{ $type->code }}" style="flex-direction:column;align-items:flex-start;gap:10px;padding:20px;transition:transform .2s,box-shadow .2s;cursor:pointer" onmouseover="this.style.transform='translateY(-3px)';this.style.boxShadow='0 8px 25px rgba(0,0,0,.1)'" onmouseout="this.style.transform='';this.style.boxShadow=''">
                <div class="permis-type-icon"><i class="fas fa-{{ $type->icone() }}"></i></div>
                <div>
                    <div style="font-size:14px;font-weight:700;color:var(--gray-800)">{{ $type->libelle }}</div>
                    <div style="font-size:12px;color:var(--gray-500);margin-top:4px">{{ number_format($type->frais,0,',',' ') }} FCFA</div>
                </div>
                <span style="font-size:12px;font-weight:600;color:var(--navy)">Faire une demande →</span>
            </div>
        </a>
        @endforeach
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:24px">
    {{-- Mes permis actifs --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-id-card" style="color:var(--green);margin-right:8px"></i>Mes permis actifs</span>
            <a href="{{ route('demandeur.permis.index') }}" class="btn btn-outline btn-sm">Voir tout</a>
        </div>
        <div style="padding:16px">
            @forelse($mesPermis as $p)
            <div style="display:flex;align-items:center;gap:12px;padding:12px;border-radius:12px;border:1px solid var(--gray-100);margin-bottom:8px">
                <div class="stat-icon {{ $p->typePermis->couleur() }}" style="width:42px;height:42px;font-size:18px;flex-shrink:0">
                    <i class="fas fa-{{ $p->typePermis->icone() }}"></i>
                </div>
                <div style="flex:1">
                    <div style="font-weight:700;font-family:monospace;font-size:13px;color:var(--navy)">{{ $p->numero_permis }}</div>
                    <div style="font-size:12px;color:var(--gray-500)">Expire le {{ \Carbon\Carbon::parse($p->date_expiration)->format('d/m/Y') }}</div>
                </div>
                <a href="{{ route('demandeur.permis.show', $p) }}" class="btn btn-sm btn-outline"><i class="fas fa-eye"></i></a>
            </div>
            @empty
            <div style="text-align:center;padding:24px;color:var(--gray-400)">
                <i class="fas fa-id-card" style="font-size:28px;margin-bottom:8px"></i>
                <p style="font-size:13px">Aucun permis actif</p>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Dernières demandes --}}
    <div class="card">
        <div class="card-header">
            <span class="card-title"><i class="fas fa-file-alt" style="color:var(--navy);margin-right:8px"></i>Mes dernières demandes</span>
            <a href="{{ route('demandeur.demandes.index') }}" class="btn btn-outline btn-sm">Voir tout</a>
        </div>
        <div style="padding:16px">
            @forelse($dernieresDemandes as $d)
            <div style="display:flex;align-items:center;gap:12px;padding:12px;border-radius:12px;border:1px solid var(--gray-100);margin-bottom:8px">
                <div class="stat-icon {{ $d->typePermis->couleur() }}" style="width:38px;height:38px;font-size:16px;flex-shrink:0">
                    <i class="fas fa-{{ $d->typePermis->icone() }}"></i>
                </div>
                <div style="flex:1">
                    <div style="font-weight:600;font-family:monospace;font-size:12px">{{ $d->numero_demande }}</div>
                    <div style="font-size:12px;color:var(--gray-500)">{{ $d->created_at->format('d/m/Y') }}</div>
                </div>
                {!! $d->badgeStatut() !!}
                <a href="{{ route('demandeur.demandes.show', $d) }}" class="btn btn-sm btn-outline"><i class="fas fa-eye"></i></a>
            </div>
            @empty
            <div style="text-align:center;padding:24px;color:var(--gray-400)">
                <p style="font-size:13px">Aucune demande</p>
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
