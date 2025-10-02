<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Halte extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['nama_halte', 'lokasi', 'slug'];

    protected $casts = [
        'lokasi' => 'array', // penting agar bisa akses lokasi.lat & lokasi.lng
    ];
}
