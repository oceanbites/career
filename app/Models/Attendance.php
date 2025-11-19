<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_id',
        'course_id',
        'course_session_id',
        'status',
    ];

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }

    public function courseSession()
    {
        return $this->belongsTo(CourseSession::class, 'course_id', 'id');
    }

    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id', 'id');
    }

    public function isPresent()
    {
        return $this->status === 'hadir';
    }

    public function isLate()
    {
        return $this->status === 'tidak hadir';
    }
}
