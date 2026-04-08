@extends('layouts.app')
@section('title','Demande '.$demande->numero_demande)
@section('page-title','Détail de la demande')

@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px">
    <a href="{{ route('admin.demandes.index') }}" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Retour</a>
    <div style="display:flex;gap:10px">
        @if($demande->statut === 'en_attente')
        <button onclick="document.getElementById('modal-approuver').classList.add('open')" class="btn btn-success">
            <i class="fas fa-check"></i> Approuver
        </button>
        <button onclick="document.getElementById('modal-rejeter').classList.add('open')" class="btn btn-danger">
            <i class="fas fa-times"></i> Rejeter
        </button>
        @endif
    </div>
</div>

<div style="display:grid;grid-template-columns:2fr 1fr;gap:24px">
    <div>
        {{-- Header type de permis --}}
        <div class="permis-type-header {{ $demande->typePermis->code }}">
            <div class="permis-type-icon"><i class="fas fa-{{ $demande->typePermis->icone() }}"></i></div>
            <div>
                <h2 style="font-size:20px;font-weight:700;color:var(--gray-800)">{{ $demande->typePermis->libelle }}</h2>
                <p style="font-size:13px;color:var(--gray-500);margin-top:4px">{{ $demande->numero_demande }} · {!! $demande->badgeStatut() !!}</p>
            </div>
        </div>

        {{-- Infos demandeur --}}
        <div class="card" style="margin-bottom:20px">
            <div class="card-header"><span class="card-title"><i class="fas fa-user"></i> Informations du demandeur</span></div>
            <div class="card-body">
                <div class="info-grid">
                    <div class="info-row"><span class="info-label">Nom complet</span><span class="info-value">{{ $demande->user->nomComplet() }}</span></div>
                    <div class="info-row"><span class="info-label">Email</span><span class="info-value">{{ $demande->user->email }}</span></div>
                    <div class="info-row"><span class="info-label">Téléphone</span><span class="info-value">{{ $demande->user->telephone }}</span></div>
                    <div class="info-row"><span class="info-label">Adresse</span><span class="info-value">{{ $demande->user->adresse }}</span></div>
                    <div class="info-row"><span class="info-label">Motif demande</span><span class="info-value">{{ $demande->motif_demande }}</span></div>
                </div>
            </div>
        </div>

        {{-- Infos spécifiques au type --}}
        @if($demande->typePermis->code === 'conduire')
        <div class="card" style="margin-bottom:20px">
            <div class="card-header"><span class="card-title"><i class="fas fa-car"></i> Certificat Code de la Route</span></div>
            <div class="card-body">
                <div class="info-row"><span class="info-label">N° Certificat</span><span class="info-value">{{ $demande->numero_certificat_code }}</span></div>
                <div class="info-row"><span class="info-label">Date examen</span><span class="info-value">{{ \Carbon\Carbon::parse($demande->date_examen_code)->format('d/m/Y') }}</span></div>
                <div class="info-row"><span class="info-label">Centre</span><span class="info-value">{{ $demande->centre_examen_code }}</span></div>
                <div class="info-row"><span class="info-label">Résultat</span><span class="info-value" style="color:var(--green)">{{ $demande->resultat_examen_code }}</span></div>
            </div>
        </div>
        @endif

        @if($demande->typePermis->code === 'arme')
        <div class="card" style="margin-bottom:20px">
            <div class="card-header"><span class="card-title"><i class="fas fa-shield-halved"></i> Certificat de Tir</span></div>
            <div class="card-body">
                <div class="info-row"><span class="info-label">N° Certificat</span><span class="info-value">{{ $demande->numero_certificat_tir }}</span></div>
                <div class="info-row"><span class="info-label">Date examen tir</span><span class="info-value">{{ \Carbon\Carbon::parse($demande->date_examen_tir)->format('d/m/Y') }}</span></div>
                <div class="info-row"><span class="info-label">Centre de tir</span><span class="info-value">{{ $demande->centre_tir }}</span></div>
                <div class="info-row"><span class="info-label">Type d'arme</span><span class="info-value">{{ $demande->type_arme }}</span></div>
                <div class="info-row"><span class="info-label">Motif</span><span class="info-value">{{ ucfirst(str_replace('_',' ',$demande->motif_port_arme)) }}</span></div>
            </div>
        </div>
        @endif

        @if($demande->typePermis->code === 'construire')
        <div class="card" style="margin-bottom:20px">
            <div class="card-header"><span class="card-title"><i class="fas fa-building"></i> Détails construction</span></div>
            <div class="card-body">
                <div class="info-row"><span class="info-label">Adresse</span><span class="info-value">{{ $demande->adresse_construction }}</span></div>
                <div class="info-row"><span class="info-label">Type</span><span class="info-value">{{ $demande->type_construction }}</span></div>
                <div class="info-row"><span class="info-label">Superficie</span><span class="info-value">{{ $demande->superficie }} m²</span></div>
                <div class="info-row"><span class="info-label">Architecte</span><span class="info-value">{{ $demande->architecte }}</span></div>
            </div>
        </div>
        @endif

        @if($demande->typePermis->code === 'commercial')
        <div class="card" style="margin-bottom:20px">
            <div class="card-header"><span class="card-title"><i class="fas fa-store"></i> Informations commerciales</span></div>
            <div class="card-body">
                <div class="info-row"><span class="info-label">Entreprise</span><span class="info-value">{{ $demande->nom_entreprise }}</span></div>
                <div class="info-row"><span class="info-label">Activité</span><span class="info-value">{{ $demande->type_activite }}</span></div>
                <div class="info-row"><span class="info-label">RCCM</span><span class="info-value">{{ $demande->registre_commerce }}</span></div>
                <div class="info-row"><span class="info-label">NINEA</span><span class="info-value">{{ $demande->ninea }}</span></div>
            </div>
        </div>
        @endif

        {{-- Documents --}}
        <div class="card">
            <div class="card-header"><span class="card-title"><i class="fas fa-paperclip"></i> Documents fournis</span></div>
            <div class="card-body">
                @forelse($demande->documents as $doc)
                <div style="display:flex;align-items:center;gap:12px;padding:12px;border:1px solid var(--gray-100);border-radius:10px;margin-bottom:8px">
                    <div style="width:40px;height:40px;background:var(--gray-100);border-radius:10px;display:flex;align-items:center;justify-content:center;color:var(--navy)">
                        <i class="fas fa-{{ str_contains($doc->mime_type,'pdf')?'file-pdf':'image' }}"></i>
                    </div>
                    <div style="flex:1">
                        <div style="font-size:13px;font-weight:600">{{ ucfirst(str_replace('_',' ',$doc->type_document)) }}</div>
                        <div style="font-size:12px;color:var(--gray-400)">{{ $doc->nom_fichier }}</div>
                    </div>
                    <a href="{{ Storage::url($doc->chemin_fichier) }}" target="_blank" class="btn btn-sm btn-outline">
                        <i class="fas fa-eye"></i> Voir
                    </a>
                </div>
                @empty
                <p style="color:var(--gray-400);text-align:center;padding:20px">Aucun document</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Sidebar infos --}}
    <div>
        <div class="card" style="margin-bottom:16px">
            <div class="card-body">
                <div style="text-align:center;margin-bottom:16px">
                    <div style="font-size:40px;margin-bottom:8px">{!! $demande->badgeStatut() !!}</div>
                    <div style="font-size:13px;color:var(--gray-500)">Soumise le {{ $demande->created_at->format('d/m/Y à H:i') }}</div>
                </div>
                @if($demande->traite_par)
                <div style="padding:12px;background:var(--gray-50);border-radius:10px;font-size:13px">
                    <strong>Traité par :</strong> {{ $demande->traitePar->nomComplet() }}<br>
                    <strong>Le :</strong> {{ $demande->date_traitement?->format('d/m/Y') }}
                </div>
                @endif
                @if($demande->motif_rejet)
                <div style="margin-top:12px;padding:12px;background:#fef2f2;border-radius:10px;font-size:13px;color:var(--red)">
                    <strong>Motif rejet :</strong><br>{{ $demande->motif_rejet }}
                </div>
                @endif
                @if($demande->permis)
                <div style="margin-top:12px;padding:12px;background:#ecfdf5;border-radius:10px;font-size:13px;color:var(--green)">
                    <strong>Permis émis :</strong><br>{{ $demande->permis->numero_permis }}
                </div>
                @endif
            </div>
        </div>

        <div class="card">
            <div class="card-header"><span class="card-title" style="font-size:14px">Frais applicables</span></div>
            <div class="card-body" style="text-align:center">
                <div style="font-size:28px;font-weight:700;color:var(--navy)">
                    {{ number_format($demande->typePermis->frais, 0, ',', ' ') }} FCFA
                </div>
                <div style="font-size:12px;color:var(--gray-400)">Frais de traitement</div>
            </div>
        </div>
    </div>
</div>

{{-- Modal Approuver --}}
<div class="modal-overlay" id="modal-approuver">
    <div class="modal">
        <h3 class="modal-title">✅ Approuver la demande</h3>
        <p style="color:var(--gray-600);margin-bottom:24px;font-size:14px">
            Vous allez approuver la demande <strong>{{ $demande->numero_demande }}</strong> de <strong>{{ $demande->user->nomComplet() }}</strong>.<br>
            Un permis sera automatiquement créé et le demandeur sera notifié.
        </p>
        <form action="{{ route('admin.demandes.approuver', $demande) }}" method="POST">
            @csrf
            <div style="display:flex;gap:12px">
                <button type="submit" class="btn btn-success" style="flex:1"><i class="fas fa-check"></i> Confirmer l'approbation</button>
                <button type="button" onclick="document.getElementById('modal-approuver').classList.remove('open')" class="btn btn-outline">Annuler</button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Rejeter --}}
<div class="modal-overlay" id="modal-rejeter">
    <div class="modal">
        <h3 class="modal-title">❌ Rejeter la demande</h3>
        <form action="{{ route('admin.demandes.rejeter', $demande) }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Motif du rejet <span class="required">*</span></label>
                <textarea name="motif_rejet" class="form-control" rows="4" placeholder="Expliquez la raison du rejet..." required></textarea>
            </div>
            <div style="display:flex;gap:12px">
                <button type="submit" class="btn btn-danger" style="flex:1"><i class="fas fa-times"></i> Confirmer le rejet</button>
                <button type="button" onclick="document.getElementById('modal-rejeter').classList.remove('open')" class="btn btn-outline">Annuler</button>
            </div>
        </form>
    </div>
</div>
@endsection
