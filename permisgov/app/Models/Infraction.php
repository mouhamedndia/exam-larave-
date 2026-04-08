<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Infraction extends Model
{
    protected $fillable = [
        'numero_infraction','permis_id','agent_id','type_permis_id',
        'description','lieu','date_infraction','statut',
        'type_sanction','photo_path',
        'decision_admin','traite_par','date_traitement'
    ];
    protected $casts = [
        'date_infraction' => 'datetime',
        'date_traitement' => 'datetime',
    ];

    public function permis()       { return $this->belongsTo(Permis::class); }
    public function agent()        { return $this->belongsTo(User::class, 'agent_id'); }
    public function typePermis()   { return $this->belongsTo(TypePermis::class, 'type_permis_id'); }
    public function traitePar()    { return $this->belongsTo(User::class, 'traite_par'); }

    public static function genererNumero(): string {
        $annee = date('Y');
        $count = self::whereYear('created_at', $annee)->count() + 1;
        return 'INF-'.$annee.'-'.str_pad($count, 4, '0', STR_PAD_LEFT);
    }

    public function badgeStatut(): string {
        return match($this->statut) {
            'signale'  => '<span class="badge badge-warning">Signalée</span>',
            'confirme' => '<span class="badge badge-danger">Confirmée</span>',
            'classe'   => '<span class="badge badge-secondary">Classée</span>',
            default    => '<span class="badge badge-secondary">'.$this->statut.'</span>',
        };
    }
}
