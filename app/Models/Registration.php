<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'course_id',
        'institution',
        'institution_category',
        'phone',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    public function certificate()
    {
        return $this->hasOne(Certificate::class);
    }

    public function getAttendancePercentageAttribute()
    {
        $totalSessions = $this->course->sessions()->count();
        if ($totalSessions === 0) return 0;

        $attendedSessions = $this->attendances()->where('status', 'hadir')->count();
        return round(($attendedSessions / $totalSessions) * 100, 2);
    }

    public function evaluation()
    {
        return $this->hasOne(Evaluation::class, 'registration_id');
    }

    public function hasCertificate()
    {
        return $this->certificate()->exists();
    }
}
