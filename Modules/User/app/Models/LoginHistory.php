<?php

// namespace Modules\User\Models;
namespace Modules\User\App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
// use Modules\User\Database\Factories\LoginHistoryFactory;

class LoginHistory extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'user_id',
        'ip_address',
        'user_agent',
        'logged_in_at',
        'logged_out_at',
        'token_id',
        'token_expires_at',
        'last_activity_at',
        'refresh_token',
        'refresh_token_expires_at'
    ];

    // protected static function newFactory(): LoginHistoryFactory
    // {
    //     // return LoginHistoryFactory::new();
    // }

    protected $casts = [
        'logged_in_at' => 'datetime',
        'logged_out_at' => 'datetime',
        'last_activity_at' => 'datetime',
        'token_expires_at' => 'datetime',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }

}
