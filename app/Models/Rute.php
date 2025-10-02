<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Rute extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'halte_asal',
        'halte_tujuan',
        'estimasi_waktu',
        'slug',
        'halte_id',
    ];

    public function halte(): BelongsTo
    {
        return $this->belongsTo(Halte::class, 'halte_id');
    }

    // otomatis set slug saat set halte_asal
    public function setHalteAsalAttribute($value)
    {
        $this->attributes['halte_asal'] = $value;
        $this->attributes['slug'] = Str::slug($value);
    }
}
