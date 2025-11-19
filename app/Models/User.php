<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'google_id',
        'email',
        'email_verified_at',
        'role',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'timestamp',
        'password' => 'hashed',
    ];

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function courses()
    {
        return $this->belongsToMany(Course::class, 'registrations');
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isPeserta()
    {
        return $this->role === 'peserta';
    }
}