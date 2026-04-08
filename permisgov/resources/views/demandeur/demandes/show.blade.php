@extends('layouts.app')
@section('title','Demande '.$demande->numero_demande)
@section('page-title','Suivi de ma demande')

@section('content')
<a href="{{ route('demandeur.demandes.index') }}" class="btn btn-outline btn-sm" style="margin-bottom:24px"><i class="fas fa-arrow-left"></i> Retour</a>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:24px">
    <div>
        <div class="permis-type-header {{ $demande->typePermis->code }}">
            <div class="permis-type-icon"><i class="fas fa-{{ $demande->typePermis->icone() }}"></i></div>
            <div>
                <h2 style="font-size:20px;font-weight:700">{{ $demande->typePermis->libelle }}</h2>
                <p style="font-size:13px;color:var(--gray-500);margin-top:4px">{{ $demande->numero_demande }} · {!! $demande->badgeStatut() !!}</p>
            </div>
        </div>

        {{-- Timeline statut --}}
        <div class="card" style="margin-bottom:20px">
            <div class="card-header"><span class="card-title">Progression de votre demande</span></div>
            <div class="card-body">
                @php
                $etapes = [
                    ['label'=>'Demande soumise','key'=>'soumise','done'=>true],
                    ['label'=>'En cours d\'examen','key'=>'en_cours','done'=>in_array($demande->statut,['en_cours','approuvee','rejetee'])],
                    ['label'=>'Décision prise','key'=>'decision','done'=>in_array($demande->statut,['approuvee','rejetee'])],
                    ['label'=>'Permis délivré','key'=>'permis','done'=>$demande->statut==='approuvee'],
                ];
                @endphp
                <div style="display:flex;align-items:center;justify-content:space-between;position:relative">
                    <div style="position:absolute;top:20px;left:10%;right:10%;height:2px;background:var(--gray-200);z-index:0"></div>
                    @foreach($etapes as $i => $etape)
                    <div style="text-align:center;flex:1;position:relative;z-index:1">
                        <div style="width:40px;height:40px;border-radius:50%;margin:0 auto 8px;display:flex;align-items:center;justify-content:center;font-size:16px;
                            background:{{ $etape['done'] ? 'var(--green)' : 'var(--gray-200)' }};
                            color:{{ $etape['done'] ? 'white' : 'var(--gray-400)' }}">
                            <i class="fas fa-{{ $etape['done'] ? 'check' : 'clock' }}"></i>
                        </div>
                        <div style="font-size:12px;font-weight:600;color:{{ $etape['done'] ? 'var(--green)' : 'var(--gray-400)' }}">{{ $etape['label'] }}</div>
                    </div>
                    @endforeach
                </div>
                @if($demande->statut === 'rejetee')
                <div style="margin-top:20px;padding:14px;background:#fef2f2;border-radius:10px;border:1px solid #fecaca">
                    <strong style="color:var(--red)">Motif du rejet :</strong>
                    <p style="font-size:14px;color:var(--gray-700);margin-top:6px">{{ $demande->motif_rejet }}</p>
                </div>
                @endif
            </div>
        </div>

        {{-- Mes documents --}}
        <div class="card">
            <div class="card-header"><span class="card-title"><i class="fas fa-paperclip"></i> Documents soumis</span></div>
            <div class="card-body">
                @forelse($demande->documents as $doc)
                <div style="display:flex;align-items:center;gap:12px;padding:10px;border:1px solid var(--gray-100);border-radius:10px;margin-bottom:8px">
                    <div style="width:36px;height:36px;background:var(--gray-100);border-radius:8px;display:flex;align-items:center;justify-content:center;color:var(--navy)">
                        <i class="fas fa-{{ str_contains($doc->mime_type,'pdf')?'file-pdf':'image' }}"></i>
                    </div>
                    <div style="flex:1">
                        <div style="font-size:13px;font-weight:600">{{ ucfirst(str_replace('_',' ',$doc->type_document)) }}</div>
                        <div style="font-size:12px;color:var(--gray-400)">{{ $doc->nom_fichier }}</div>
                    </div>
                    <span class="badge badge-{{ $doc->verifie ? 'success' : 'secondary' }}">{{ $doc->verifie ? 'Vérifié' : 'En attente' }}</span>
                </div>
                @empty
                <p style="color:var(--gray-400);text-align:center">Aucun document</p>
                @endforelse
            </div>
        </div>
    </div>

    <div>
        <div class="card" style="margin-bottom:16px">
            <div class="card-body">
                <div style="margin-bottom:16px;padding-bottom:16px;border-bottom:1px solid var(--gray-100)">
                    <div style="font-size:12px;color:var(--gray-500);margin-bottom:4px">N° demande</div>
                    <div style="font-family:monospace;font-weight:700;font-size:16px;color:var(--navy)">{{ $demande->numero_demande }}</div>
                </div>
                <div style="margin-bottom:12px">
                    <div style="font-size:12px;color:var(--gray-500)">Date soumission</div>
                    <div style="font-weight:600">{{ $demande->created_at->format('d/m/Y à H:i') }}</div>
                </div>
                <div style="margin-bottom:12px">
                    <div style="font-size:12px;color:var(--gray-500)">Frais applicables</div>
                    <div style="font-weight:700;font-size:18px;color:var(--navy)">{{ number_format($demande->typePermis->frais,0,',',' ') }} FCFA</div>
                </div>
                @if($demande->permis)
                <div style="padding:14px;background:#ecfdf5;border-radius:10px;border:1px solid #a7f3d0;margin-top:12px">
                    <div style="font-size:12px;color:var(--green);font-weight:700;margin-bottom:4px">✅ Permis délivré</div>
                    <div style="font-family:monospace;font-weight:700;color:var(--navy)">{{ $demande->permis->numero_permis }}</div>
                    <a href="{{ route('demandeur.permis.show', $demande->permis) }}" class="btn btn-success btn-sm" style="margin-top:8px;width:100%;justify-content:center">Voir mon permis</a>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
