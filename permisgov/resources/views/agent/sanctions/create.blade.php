@extends('layouts.app')
@section('title','Signaler une infraction')
@section('page-title','Signaler une infraction')

@section('content')
<div style="max-width:760px">
    <a href="{{ route('agent.sanctions.index') }}" class="btn btn-outline btn-sm" style="margin-bottom:24px"><i class="fas fa-arrow-left"></i> Retour</a>

    <div style="background:linear-gradient(135deg,#fef2f2,#fee2e2);border:1px solid #fecaca;border-radius:16px;padding:20px;margin-bottom:24px;display:flex;align-items:center;gap:14px">
        <div style="width:48px;height:48px;background:rgba(239,68,68,.15);border-radius:14px;display:flex;align-items:center;justify-content:center;font-size:22px;color:var(--red)"><i class="fas fa-gavel"></i></div>
        <div>
            <h3 style="font-size:17px;font-weight:700;color:var(--gray-800)">Nouveau signalement d'infraction</h3>
            <p style="font-size:13px;color:var(--gray-500);margin-top:3px">Ce signalement sera transmis à l'administration pour décision. Vous n'avez pas le pouvoir d'approuver ou refuser — votre rôle est de constater et documenter.</p>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <form action="{{ route('agent.sanctions.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                {{-- Recherche permis --}}
                <div class="form-group">
                    <label class="form-label">Numéro du permis concerné <span class="required">*</span></label>
                    @if($permis)
                    {{-- Permis pré-sélectionné depuis la page permis --}}
                    <input type="hidden" name="permis_id" value="{{ $permis->id }}">
                    <div style="display:flex;align-items:center;gap:12px;padding:14px;background:var(--gray-50);border-radius:12px;border:1.5px solid var(--gray-200)">
                        <div class="stat-icon {{ $permis->typePermis->couleur() }}" style="width:40px;height:40px;font-size:16px;flex-shrink:0">
                            <i class="fas fa-{{ $permis->typePermis->icone() }}"></i>
                        </div>
                        <div>
                            <div style="font-weight:700;font-family:monospace">{{ $permis->numero_permis }}</div>
                            <div style="font-size:13px;color:var(--gray-500)">{{ $permis->user->nomComplet() }} · {{ $permis->typePermis->libelle }}</div>
                        </div>
                        <span class="badge badge-{{ match($permis->statut){ 'actif'=>'success','suspendu'=>'warning','expire'=>'secondary',default=>'secondary'} }}" style="margin-left:auto">{{ ucfirst($permis->statut) }}</span>
                    </div>
                    @else
                    <div style="display:flex;gap:10px">
                        <input type="text" id="search-permis" class="form-control" placeholder="Saisir n° permis ou nom du titulaire...">
                        <input type="hidden" name="permis_id" id="permis_id_input">
                    </div>
                    <div id="search-results" style="border:1px solid var(--gray-200);border-radius:10px;margin-top:6px;display:none;max-height:200px;overflow-y:auto;background:white;box-shadow:0 4px 12px rgba(0,0,0,.08)"></div>
                    <div id="permis-selectionne" style="display:none;margin-top:8px;padding:12px;background:var(--gray-50);border-radius:10px;border:1px solid var(--gray-200)"></div>
                    <p class="form-hint">Seuls les permis relevant de votre compétence sont accessibles.</p>
                    @endif
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label class="form-label">Date de l'infraction <span class="required">*</span></label>
                        <input type="datetime-local" name="date_infraction" class="form-control" value="{{ old('date_infraction', now()->format('Y-m-d\TH:i')) }}" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Lieu / Localisation <span class="required">*</span></label>
                        <input type="text" name="lieu" class="form-control" value="{{ old('lieu') }}" placeholder="Carrefour Ponty, Dakar..." required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Description détaillée de l'infraction <span class="required">*</span></label>
                    <textarea name="description" class="form-control" rows="5" required placeholder="Décrivez précisément les faits constatés : comportement, circonstances, témoins éventuels...">{{ old('description') }}</textarea>
                    <p class="form-hint">Minimum 20 caractères. Soyez précis et factuel.</p>
                </div>

                <div class="form-group">
                    <label class="form-label">Type de sanction recommandée <span class="required">*</span></label>
                    <div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px">
                        @php
                        $sanctions = [
                            'photo_evidence'         => ['icone'=>'camera',    'couleur'=>'blue',  'label'=>'Constat photo',         'desc'=>'Documentation photographique de l\'infraction'],
                            'amende'                 => ['icone'=>'file-invoice-dollar', 'couleur'=>'amber', 'label'=>'Amende',  'desc'=>'Recommandation d\'amende administrative'],
                            'suspension_recommandee' => ['icone'=>'ban',       'couleur'=>'red',   'label'=>'Suspension',           'desc'=>'Recommander la suspension du permis'],
                        ];
                        @endphp
                        @foreach($sanctions as $val => $s)
                        <label class="sanction-card" style="padding:16px;border:2px solid var(--gray-200);border-radius:12px;cursor:pointer;text-align:center;transition:all .15s;display:block">
                            <input type="radio" name="type_sanction" value="{{ $val }}" style="display:none" {{ old('type_sanction')==$val?'checked':'' }} required>
                            <i class="fas fa-{{ $s['icone'] }}" style="font-size:24px;color:var(--{{ $s['couleur'] }});display:block;margin-bottom:8px"></i>
                            <strong style="font-size:13px;display:block;margin-bottom:4px">{{ $s['label'] }}</strong>
                            <span style="font-size:11px;color:var(--gray-500)">{{ $s['desc'] }}</span>
                        </label>
                        @endforeach
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Photo de preuve (optionnel)</label>
                    <div class="upload-zone" onclick="document.getElementById('photo-input').click()">
                        <input type="file" id="photo-input" name="photo" accept="image/*" onchange="previewPhoto(this)">
                        <i class="fas fa-camera"></i>
                        <p>Cliquer pour uploader une photo</p>
                        <span class="upload-label">JPG, PNG · Max 5 Mo</span>
                    </div>
                    <div id="photo-preview" style="display:none;margin-top:12px">
                        <img id="preview-img" style="max-height:200px;border-radius:10px;border:1px solid var(--gray-200)">
                    </div>
                </div>

                <div style="display:flex;gap:12px;padding-top:16px;border-top:1px solid var(--gray-100)">
                    <button type="submit" class="btn btn-danger" style="flex:1;justify-content:center">
                        <i class="fas fa-paper-plane"></i> Envoyer le signalement à l'administration
                    </button>
                    <a href="{{ route('agent.sanctions.index') }}" class="btn btn-outline">Annuler</a>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Sélection visuelle des cartes sanction
document.querySelectorAll('.sanction-card').forEach(card => {
    card.addEventListener('click', function() {
        document.querySelectorAll('.sanction-card').forEach(c => c.style.borderColor = 'var(--gray-200)');
        this.style.borderColor = 'var(--navy)';
        this.style.background = 'rgba(15,31,61,.03)';
        this.querySelector('input[type="radio"]').checked = true;
    });
});

// Prévisualisation photo
function previewPhoto(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('preview-img').src = e.target.result;
            document.getElementById('photo-preview').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
@endpush
@endsection
