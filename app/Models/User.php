<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Crypt;
class User extends Authenticatable
{
    use HasFactory, Notifiable,HasApiTokens;

    /**
     * Mass assignable attributes.
     */
    protected $fillable = [
        'name',
        'email',
        'email_hash',
        'password',
        'otp',
        'otp_expires_at',
        'is_verified',
        'warning_count',
        'is_blacklisted',
        
    ];

    /**
     * Hidden attributes.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Attribute casting.
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'otp_expires_at' => 'datetime',
        'password' => 'hashed',
        'is_verified' => 'boolean',
    ];

     // 🔐 Encrypt email when saving
    public function setEmailAttribute($value)
    {
        $normalized = strtolower(trim($value));

    // deterministic lookup value
    $this->attributes['email_hash'] = hash('sha256', $normalized);
        $this->attributes['email'] = Crypt::encryptString($value);
    }

    // 🔓 Decrypt email when accessing
    public function getEmailAttribute($value)
    {
        return Crypt::decryptString($value);
    }


public function customNotifications()
{
    return $this->hasMany(\App\Models\Notification::class);
}

public function projects()
{
    return $this->belongsToMany(Project::class);
}


}
