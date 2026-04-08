<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class DocumentDemande extends Model
{
    protected $table = 'documents_demande';
    protected $fillable = [
        'demande_id','type_document','nom_fichier','chemin_fichier','mime_type','taille','verifie'
    ];
    protected $casts = ['verifie' => 'boolean'];
    public function demande() { return $this->belongsTo(DemandePermis::class, 'demande_id'); }
}
