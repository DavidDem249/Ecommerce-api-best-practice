<?php

// namespace Modules\User\Models;
namespace Modules\User\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\User\Database\Factories\UserProfileFactory;

class UserProfile extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */

    /*
        - id
        - user_id
        - phone
        - address
        - city
        - country
        - avatar
        - birth_date
        - bio
    */

    protected $fillable = [
        'user_id',
        'phone',
        'address',
        'city',
        'country',
        'avatar',
        'birth_date',
        'bio',
    ];

    // protected static function newFactory(): UserProfileFactory
    // {
    //     // return UserProfileFactory::new();
    // }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
