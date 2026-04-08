<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DemandePermis extends Model
{
    protected $table = 'demandes_permis';
    protected $fillable = [
        'numero_demande','user_id','type_permis_id','statut','priorite',
        'motif_demande','motif_rejet','traite_par','date_traitement',
        'numero_certificat_code','date_examen_code','centre_examen_code','resultat_examen_code',
        'numero_certificat_tir','date_examen_tir','centre_tir','type_arme','motif_port_arme',
        'adresse_construction','type_construction','superficie','architecte',
        'nom_entreprise','type_activite','registre_commerce','ninea',
    ];

    protected $casts = ['date_traitement' => 'datetime'];

    public function user()      { return $this->belongsTo(User::class); }
    public function typePermis(){ return $this->belongsTo(TypePermis::class, 'type_permis_id'); }
    public function traitePar() { return $this->belongsTo(User::class, 'traite_par'); }
    public function documents() { return $this->hasMany(DocumentDemande::class, 'demande_id'); }
    public function permis()    { return $this->hasOne(Permis::class, 'demande_id'); }

    public function badgeStatut(): string {
        return match($this->statut) {
            'en_attente' => '<span class="badge badge-warning">En attente</span>',
            'en_cours'   => '<span class="badge badge-info">En cours</span>',
            'approuvee'  => '<span class="badge badge-success">Approuvée</span>',
            'rejetee'    => '<span class="badge badge-danger">Rejetée</span>',
            default      => '<span class="badge badge-secondary">'.$this->statut.'</span>',
        };
    }

    public static function genererNumero(): string {
        $annee = date('Y');
        $count = self::whereYear('created_at', $annee)->count() + 1;
        return 'DEM-'.$annee.'-'.str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}
