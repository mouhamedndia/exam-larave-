<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class NotificationPermis extends Model
{
    protected $table = 'notifications_permis';
    protected $fillable = ['user_id','titre','message','type','lien','lue'];
    protected $casts = ['lue' => 'boolean'];
    public function user() { return $this->belongsTo(User::class); }

    public static function envoyer(int $userId, string $titre, string $message, string $type = 'info', ?string $lien = null): void {
        self::create([
            'user_id' => $userId,
            'titre'   => $titre,
            'message' => $message,
            'type'    => $type,
            'lien'    => $lien,
        ]);
    }
}
