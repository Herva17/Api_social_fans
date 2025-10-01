<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $table = 'profiles';

    protected $fillable = [
        'user_id',
        'bio',
        'favorite_team',
        'favorite_movie',
    ];

    public $timestamps = false;

    // Relation avec UserCustom
    public function user()
    {
        return $this->belongsTo(UserCustom::class, 'user_id');
    }
}
