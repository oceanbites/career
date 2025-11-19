<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class CourseSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'course_id',
        'title',
        'date',
        'time',
        'generate',
        'link',
        'location',
        'keterangan',
    ];

    protected $casts = [
        'date' => 'date',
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

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function getAttendanceCountAttribute()
    {
        return $this->attendances()->where('status', 'hadir')->count();
    }

    public function getTotalParticipantsAttribute()
    {
        return $this->course->registrations()->count();
    }

    public function getAttendanceRateAttribute()
    {
        if ($this->total_participants === 0) return 0;
        return round(($this->attendance_count / $this->total_participants) * 100, 2);
    }
     public function scopeOrdered($query)
    {
        return $query->orderBy('date', 'asc')
                    ->orderBy('time', 'asc')
                    ->orderBy('id', 'asc');
    }
    public function getSessionNumberAttribute()
    {
        $sessions = $this->course->sessions()->ordered()->get();
        return $sessions->search(function ($session) {
            return $session->id === $this->id;
        }) + 1;
    }
}