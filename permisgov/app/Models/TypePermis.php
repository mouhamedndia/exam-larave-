<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class TypePermis extends Model
{
    protected $table = 'types_permis';
    protected $fillable = [
        'code','libelle','description','frais',
        'duree_validite_jours','documents_requis','conditions_requises','actif'
    ];
    protected $casts = [
        'documents_requis'  => 'array',
        'conditions_requises' => 'array',
        'actif' => 'boolean',
    ];

    public function demandes() { return $this->hasMany(DemandePermis::class); }
    public function permis()   { return $this->hasMany(Permis::class); }
    public function infractions() { return $this->hasMany(Infraction::class); }

    public function icone(): string {
        return match($this->code) {
            'conduire'   => 'fa-car',
            'arme'       => 'fa-shield-halved',
            'construire' => 'fa-building',
            'commercial' => 'fa-store',
            default      => 'fa-file',
        };
    }

    public function couleur(): string {
        return match($this->code) {
            'conduire'   => 'blue',
            'arme'       => 'red',
            'construire' => 'amber',
            'commercial' => 'emerald',
            default      => 'gray',
        };
    }
}
