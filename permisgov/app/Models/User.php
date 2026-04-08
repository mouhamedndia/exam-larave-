<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'prenom', 'nom', 'email', 'telephone', 'adresse',
        'password', 'role', 'actif', 'matricule', 'service',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected $casts = ['actif' => 'boolean'];

    // ── Helpers rôle ────────────────────────────────────────────────────
    public function isAdmin(): bool     { return $this->role === 'admin'; }
    public function isPolicier(): bool  { return $this->role === 'policier'; }
    public function isUrbanisme(): bool { return $this->role === 'urbanisme'; }
    public function isCommerce(): bool  { return $this->role === 'commerce'; }
    public function isAgent(): bool     { return in_array($this->role, ['policier', 'urbanisme', 'commerce']); }
    public function isDemandeur(): bool { return $this->role === 'demandeur'; }

    /**
     * Retourne les codes de types de permis que cet agent peut voir.
     */
    public function typesPermisAccessibles(): array
    {
        return match($this->role) {
            'policier'  => ['conduire', 'arme'],
            'urbanisme' => ['construire'],
            'commerce'  => ['commercial'],
            'admin'     => ['conduire', 'arme', 'construire', 'commercial'],
            default     => [],
        };
    }

    public function nomComplet(): string
    {
        return $this->prenom . ' ' . $this->nom;
    }

    // ── Relations ────────────────────────────────────────────────────────
    public function demandes()
    {
        return $this->hasMany(DemandePermis::class);
    }

    public function permis()
    {
        return $this->hasMany(Permis::class);
    }

    public function infractions()
    {
        return $this->hasMany(Infraction::class, 'agent_id');
    }

    public function notifications()
    {
        return $this->hasMany(NotificationPermis::class);
    }
}
