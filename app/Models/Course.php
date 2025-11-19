<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\CourseSession;
use Illuminate\Support\Carbon;

class Course extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'requirements',
        'quota',
        'duration',
        'instructor',
        'category',
        'registration_deadline',
        'date',
        'time',
        'link',
        'image',
        'profile_instructor',
        'location',
        'status',
    ];

    protected $casts = [
        'registration_deadline' => 'date',
        'date' => 'date',
        'time' => 'datetime',
        'created_at' => 'datetime:Y-m-d H:i:s',
        'updated_at' => 'datetime:Y-m-d H:i:s',
    ];


    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (!$model->created_at) {
                $model->created_at = Carbon::now('Asia/Jakarta');
            }
        });
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }

    public function users()
    {
        return $this->belongsToMany(User::class, 'registrations');
    }

    public function sessions()
    {
        return $this->hasMany(CourseSession::class);
    }

    public function isActive()
    {
        return $this->status === 'aktif';
    }

    public function isCompleted()
    {
        return $this->status === 'selesai';
    }

    public function getRegisteredCountAttribute()
    {
        return $this->registrations()->count();
    }

    public function getAvailableSlotsAttribute()
    {
        return $this->quota - $this->registered_count;
    }

    public function isFull()
    {
        return $this->registered_count >= $this->quota;
    }
}
