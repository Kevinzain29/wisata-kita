<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    protected $fillable = [
        'nama_fasilitas'
    ];

    public function wisatas()
    {
        return $this->belongsToMany(Wisata::class, 'facility_wisata');
    }
}
