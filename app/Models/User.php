<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use PHPOpenSourceSaver\JWTAuth\Contracts\JWTSubject; // Import this

class User extends Authenticatable implements JWTSubject // Implement this
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'company_id', // Add this
        'name',
        'email',
        'password',
        'role'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // JWT Methods
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [
            'company_id' => $this->company_id, // Store company_id in token for easy access
            'role' => $this->role,
        ];
    }

    public function company()
    {
        return $this->belongsTo(Company::class);
    }
}
