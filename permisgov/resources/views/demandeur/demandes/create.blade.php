@extends('layouts.app')
@section('title','Nouvelle demande')
@section('page-title','Nouvelle demande de permis')

@section('content')
<div style="max-width:800px">
    <a href="{{ route('demandeur.dashboard') }}" class="btn btn-outline btn-sm" style="margin-bottom:24px"><i class="fas fa-arrow-left"></i> Retour</a>

    {{-- Sélecteur de type --}}
    @if(!$typeSelectionne)
    <div class="card" style="margin-bottom:24px">
        <div class="card-header"><span class="card-title">Choisir le type de permis</span></div>
        <div class="card-body">
            <div style="display:grid;grid-template-columns:repeat(2,1fr);gap:16px">
                @foreach($types as $type)
                <a href="{{ route('demandeur.demandes.create', ['type'=>$type->code]) }}" style="text-decoration:none">
                    <div class="permis-type-header {{ $type->code }}" style="flex-direction:row;gap:16px;transition:transform .2s" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform=''">
                        <div class="permis-type-icon"><i class="fas fa-{{ $type->icone() }}"></i></div>
                        <div>
                            <div style="font-size:16px;font-weight:700;color:var(--gray-800)">{{ $type->libelle }}</div>
                            <div style="font-size:13px;color:var(--gray-500)">{{ $type->description }}</div>
                            <div style="font-size:13px;font-weight:700;color:var(--navy);margin-top:6px">{{ number_format($type->frais,0,',',' ') }} FCFA</div>
                        </div>
                    </div>
                </a>
                @endforeach
            </div>
        </div>
    </div>
    @else

    {{-- Formulaire pour le type sélectionné --}}
    @php $type = $typeSelectionne; @endphp

    <div class="permis-type-header {{ $type->code }}" style="margin-bottom:24px">
        <div class="permis-type-icon"><i class="fas fa-{{ $type->icone() }}"></i></div>
        <div>
            <h2 style="font-size:20px;font-weight:700;color:var(--gray-800)">{{ $type->libelle }}</h2>
            <p style="font-size:13px;color:var(--gray-500)">{{ number_format($type->frais,0,',',' ') }} FCFA · Validité : {{ $type->duree_validite_jours }} jours</p>
        </div>
        <a href="{{ route('demandeur.demandes.create') }}" class="btn btn-outline btn-sm" style="margin-left:auto">Changer</a>
    </div>

    {{-- Documents requis --}}
    <div class="card" style="margin-bottom:20px">
        <div class="card-header"><span class="card-title"><i class="fas fa-list-check"></i> Documents requis</span></div>
        <div class="card-body">
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px">
                @foreach($type->documents_requis as $key => $desc)
                <div style="display:flex;align-items:flex-start;gap:10px;padding:10px;background:var(--gray-50);border-radius:8px">
                    <i class="fas fa-circle-check" style="color:var(--green);margin-top:2px;flex-shrink:0"></i>
                    <span style="font-size:13px;color:var(--gray-700)">{{ $desc }}</span>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">Remplir votre demande</span></div>
        <div class="card-body">
            <form action="{{ route('demandeur.demandes.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="type_permis_id" value="{{ $type->id }}">

                <div class="form-group">
                    <label class="form-label">Motif de la demande <span class="required">*</span></label>
                    <textarea name="motif_demande" class="form-control" rows="3" required placeholder="Expliquez pourquoi vous faites cette demande...">{{ old('motif_demande') }}</textarea>
                </div>

                {{-- ════ PERMIS DE CONDUIRE ════ --}}
                @if($type->code === 'conduire')
                <div style="padding:20px;background:linear-gradient(135deg,#eff6ff,#dbeafe);border-radius:14px;border:1px solid #bfdbfe;margin-bottom:20px">
                    <h3 style="font-size:15px;font-weight:700;color:#1d4ed8;margin-bottom:16px"><i class="fas fa-car"></i> Informations examen code de la route</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">N° Certificat de réussite <span class="required">*</span></label>
                            <input type="text" name="numero_certificat_code" class="form-control" value="{{ old('numero_certificat_code') }}" placeholder="CERT-CODE-2024-XXXX" required>
                            <p class="form-hint">Numéro figurant sur votre certificat de réussite</p>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Date de l'examen <span class="required">*</span></label>
                            <input type="date" name="date_examen_code" class="form-control" value="{{ old('date_examen_code') }}" max="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Centre d'examen <span class="required">*</span></label>
                            <input type="text" name="centre_examen_code" class="form-control" value="{{ old('centre_examen_code') }}" placeholder="Auto-École Nationale de Dakar" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Résultat / Mention <span class="required">*</span></label>
                            <input type="text" name="resultat_examen_code" class="form-control" value="{{ old('resultat_examen_code') }}" placeholder="Reçu avec mention Bien" required>
                        </div>
                    </div>
                </div>
                <h4 style="font-size:14px;font-weight:700;margin-bottom:16px;color:var(--gray-700)">Uploader les documents</h4>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Certificat code de la route <span class="required">*</span></label>
                        <div class="upload-zone" onclick="this.querySelector('input').click()">
                            <input type="file" name="doc_certificat_code" accept=".pdf,.jpg,.jpeg,.png" required>
                            <i class="fas fa-file-pdf"></i><p>Certificat code</p><span class="upload-label">PDF, JPG · Max 5Mo</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Carte nationale d'identité <span class="required">*</span></label>
                        <div class="upload-zone" onclick="this.querySelector('input').click()">
                            <input type="file" name="doc_carte_identite" accept=".pdf,.jpg,.jpeg,.png" required>
                            <i class="fas fa-id-card"></i><p>Carte d'identité</p><span class="upload-label">PDF, JPG · Max 5Mo</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Certificat médical <span class="required">*</span></label>
                        <div class="upload-zone" onclick="this.querySelector('input').click()">
                            <input type="file" name="doc_certificat_medical" accept=".pdf,.jpg,.jpeg,.png" required>
                            <i class="fas fa-stethoscope"></i><p>Certificat médical</p><span class="upload-label">PDF, JPG · Max 5Mo</span>
                        </div>
                    </div>
                </div>
                @endif

                {{-- ════ PORT D'ARME ════ --}}
                @if($type->code === 'arme')
                <div style="padding:20px;background:linear-gradient(135deg,#fef2f2,#fee2e2);border-radius:14px;border:1px solid #fecaca;margin-bottom:20px">
                    <h3 style="font-size:15px;font-weight:700;color:#dc2626;margin-bottom:16px"><i class="fas fa-shield-halved"></i> Informations certificat de tir</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">N° Certificat de tir <span class="required">*</span></label>
                            <input type="text" name="numero_certificat_tir" class="form-control" value="{{ old('numero_certificat_tir') }}" placeholder="CERT-TIR-2024-XXXX" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Date de l'examen de tir <span class="required">*</span></label>
                            <input type="date" name="date_examen_tir" class="form-control" value="{{ old('date_examen_tir') }}" max="{{ date('Y-m-d') }}" required>
                        </div>
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Centre de tir agréé <span class="required">*</span></label>
                            <input type="text" name="centre_tir" class="form-control" value="{{ old('centre_tir') }}" placeholder="Centre de Tir de Dakar" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Type d'arme <span class="required">*</span></label>
                            <input type="text" name="type_arme" class="form-control" value="{{ old('type_arme') }}" placeholder="Pistolet 9mm" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Motif du port d'arme <span class="required">*</span></label>
                        <select name="motif_port_arme" class="form-control" required>
                            <option value="">-- Sélectionner le motif --</option>
                            <option value="securite_personnelle" {{ old('motif_port_arme')=='securite_personnelle'?'selected':'' }}>Sécurité personnelle</option>
                            <option value="chasse"               {{ old('motif_port_arme')=='chasse'              ?'selected':'' }}>Chasse sportive</option>
                            <option value="collection"           {{ old('motif_port_arme')=='collection'          ?'selected':'' }}>Collection</option>
                            <option value="professionnel"        {{ old('motif_port_arme')=='professionnel'       ?'selected':'' }}>Usage professionnel (sécurité)</option>
                        </select>
                        <p class="form-hint">Vous devrez fournir un justificatif correspondant à ce motif</p>
                    </div>
                </div>
                <h4 style="font-size:14px;font-weight:700;margin-bottom:16px;color:var(--gray-700)">Uploader les documents</h4>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Certificat de tir <span class="required">*</span></label>
                        <div class="upload-zone" onclick="this.querySelector('input').click()">
                            <input type="file" name="doc_certificat_tir" accept=".pdf,.jpg,.jpeg,.png" required>
                            <i class="fas fa-crosshairs"></i><p>Certificat de tir</p><span class="upload-label">PDF, JPG · Max 5Mo</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Carte nationale d'identité <span class="required">*</span></label>
                        <div class="upload-zone" onclick="this.querySelector('input').click()">
                            <input type="file" name="doc_carte_identite" accept=".pdf,.jpg,.jpeg,.png" required>
                            <i class="fas fa-id-card"></i><p>Carte d'identité</p>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Casier judiciaire <span class="required">*</span></label>
                        <div class="upload-zone" onclick="this.querySelector('input').click()">
                            <input type="file" name="doc_casier_judiciaire" accept=".pdf,.jpg,.jpeg,.png" required>
                            <i class="fas fa-file-shield"></i><p>Casier judiciaire</p>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Justificatif du motif <span class="required">*</span></label>
                        <div class="upload-zone" onclick="this.querySelector('input').click()">
                            <input type="file" name="doc_justificatif_motif" accept=".pdf,.jpg,.jpeg,.png" required>
                            <i class="fas fa-file-contract"></i><p>Justificatif motif</p>
                        </div>
                    </div>
                </div>
                @endif

                {{-- ════ CONSTRUIRE ════ --}}
                @if($type->code === 'construire')
                <div style="padding:20px;background:linear-gradient(135deg,#fffbeb,#fef3c7);border-radius:14px;border:1px solid #fde68a;margin-bottom:20px">
                    <h3 style="font-size:15px;font-weight:700;color:#b45309;margin-bottom:16px"><i class="fas fa-building"></i> Informations du projet de construction</h3>
                    <div class="form-group">
                        <label class="form-label">Adresse de construction <span class="required">*</span></label>
                        <input type="text" name="adresse_construction" class="form-control" value="{{ old('adresse_construction') }}" placeholder="Lot 12, Cité Keur Gorgui, Dakar" required>
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Type de construction <span class="required">*</span></label>
                            <select name="type_construction" class="form-control" required>
                                <option value="">-- Choisir --</option>
                                <option value="Villa individuelle">Villa individuelle</option>
                                <option value="Immeuble résidentiel">Immeuble résidentiel</option>
                                <option value="Local commercial">Local commercial</option>
                                <option value="Entrepôt">Entrepôt</option>
                                <option value="Autre">Autre</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Superficie (m²) <span class="required">*</span></label>
                            <input type="number" name="superficie" class="form-control" value="{{ old('superficie') }}" min="1" placeholder="150" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Architecte agréé responsable <span class="required">*</span></label>
                        <input type="text" name="architecte" class="form-control" value="{{ old('architecte') }}" placeholder="Nom et numéro d'agrément de l'architecte" required>
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Plan architectural <span class="required">*</span></label>
                        <div class="upload-zone" onclick="this.querySelector('input').click()">
                            <input type="file" name="doc_plan_architectural" accept=".pdf,.jpg,.jpeg,.png" required>
                            <i class="fas fa-drafting-compass"></i><p>Plan architectural</p><span class="upload-label">PDF · Max 10Mo</span>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Titre foncier <span class="required">*</span></label>
                        <div class="upload-zone" onclick="this.querySelector('input').click()">
                            <input type="file" name="doc_titre_foncier" accept=".pdf,.jpg,.jpeg,.png" required>
                            <i class="fas fa-file-contract"></i><p>Titre foncier</p><span class="upload-label">PDF · Max 10Mo</span>
                        </div>
                    </div>
                </div>
                @endif

                {{-- ════ COMMERCIAL ════ --}}
                @if($type->code === 'commercial')
                <div style="padding:20px;background:linear-gradient(135deg,#ecfdf5,#d1fae5);border-radius:14px;border:1px solid #a7f3d0;margin-bottom:20px">
                    <h3 style="font-size:15px;font-weight:700;color:#047857;margin-bottom:16px"><i class="fas fa-store"></i> Informations de l'entreprise</h3>
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">Nom de l'entreprise <span class="required">*</span></label>
                            <input type="text" name="nom_entreprise" class="form-control" value="{{ old('nom_entreprise') }}" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">Type d'activité <span class="required">*</span></label>
                            <input type="text" name="type_activite" class="form-control" value="{{ old('type_activite') }}" placeholder="Commerce de détail alimentaire" required>
                        </div>
                    </div>
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">N° RCCM <span class="required">*</span></label>
                            <input type="text" name="registre_commerce" class="form-control" value="{{ old('registre_commerce') }}" placeholder="SN-DKR-2024-B-XXXXX" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label">NINEA <span class="required">*</span></label>
                            <input type="text" name="ninea" class="form-control" value="{{ old('ninea') }}" placeholder="00XXXXXXX" required>
                        </div>
                    </div>
                </div>
                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Registre de commerce <span class="required">*</span></label>
                        <div class="upload-zone" onclick="this.querySelector('input').click()">
                            <input type="file" name="doc_registre_commerce" accept=".pdf,.jpg,.jpeg,.png" required>
                            <i class="fas fa-file-contract"></i><p>RCCM</p>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Carte nationale d'identité <span class="required">*</span></label>
                        <div class="upload-zone" onclick="this.querySelector('input').click()">
                            <input type="file" name="doc_carte_identite" accept=".pdf,.jpg,.jpeg,.png" required>
                            <i class="fas fa-id-card"></i><p>Carte d'identité du gérant</p>
                        </div>
                    </div>
                </div>
                @endif

                <div style="padding:16px;background:var(--gray-50);border-radius:12px;margin-bottom:20px;font-size:13px;color:var(--gray-600)">
                    <i class="fas fa-info-circle" style="color:var(--blue);margin-right:6px"></i>
                    <strong>Note :</strong> Votre dossier sera examiné par l'administration dans un délai de 5 à 10 jours ouvrables. Vous serez notifié par email et dans votre espace citoyen.
                </div>

                <div style="display:flex;gap:12px">
                    <button type="submit" class="btn btn-gold" style="flex:1;justify-content:center;font-size:15px;padding:13px">
                        <i class="fas fa-paper-plane"></i> Soumettre ma demande
                    </button>
                    <a href="{{ route('demandeur.dashboard') }}" class="btn btn-outline">Annuler</a>
                </div>
            </form>
        </div>
    </div>
    @endif
</div>
@endsection
