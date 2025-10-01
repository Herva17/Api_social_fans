<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserCustom extends Model
{
    protected $table = 'users'; // Mets ici le nom exact de ta table

    protected $fillable = [
        'name',
        'email',
        'password',
        'avatar',
        'created_at'
    ];

    public $timestamps = false; // Mets à true si tu as les colonnes updated_at/created_at

    // Relation avec Profile
    public function profile()
    {
        return $this->hasOne(Profile::class, 'user_id');
    }
}
