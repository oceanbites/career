<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_id',
        'file_path',
        'issued_at',
    ];

    protected $casts = [
        'issued_at' => 'date',
    ];

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }
}