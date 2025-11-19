<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Evaluation extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_id',
        'materi_pemahaman',
        'tujuan_kejelasan',
        'penyelenggaraan_keseluruhan',
        'fasilitas_pendukung',
        'manfaat_workshop',
        'pemahaman_klhs',
        'bersedia_ikut_lagi',
        'semester_saat_ini',
        'pelatihan_diikuti',
        'waktu_pelatihan',
        'saran_perbaikan',
        'pelatihan_dibutuhkan'
    ];

    protected $casts = [
        'pelatihan_diikuti' => 'array'
    ];

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }

    public function user()
    {
        return $this->hasOneThrough(User::class, Registration::class, 'id', 'id', 'registration_id', 'user_id');
    }

    public function course()
    {
        return $this->hasOneThrough(Course::class, Registration::class, 'id', 'id', 'registration_id', 'course_id');
    }
}
