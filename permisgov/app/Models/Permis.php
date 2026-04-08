<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Permis extends Model
{
    protected $fillable = [
        'numero_permis','demande_id','user_id','type_permis_id',
        'statut','date_emission','date_expiration','emis_par'
    ];

    public function user()       { return $this->belongsTo(User::class); }
    public function typePermis() { return $this->belongsTo(TypePermis::class, 'type_permis_id'); }
    public function demande()    { return $this->belongsTo(DemandePermis::class, 'demande_id'); }
    public function emetteur()   { return $this->belongsTo(User::class, 'emis_par'); }
    public function infractions(){ return $this->hasMany(Infraction::class); }

    public function estExpire(): bool {
        return \Carbon\Carbon::parse($this->date_expiration)->isPast();
    }

    public function badgeStatut(): string {
        return match($this->statut) {
            'actif'    => '<span class="badge badge-success">Actif</span>',
            'suspendu' => '<span class="badge badge-warning">Suspendu</span>',
            'expire'   => '<span class="badge badge-secondary">Expiré</span>',
            'revoque'  => '<span class="badge badge-danger">Révoqué</span>',
            default    => '<span class="badge badge-secondary">'.$this->statut.'</span>',
        };
    }

    public static function genererNumero(string $code): string {
        $annee = date('Y');
        $prefix = strtoupper(substr($code, 0, 3));
        $count = self::whereYear('created_at', $annee)->count() + 1;
        return 'P-'.$prefix.'-'.$annee.'-'.str_pad($count, 5, '0', STR_PAD_LEFT);
    }
}
