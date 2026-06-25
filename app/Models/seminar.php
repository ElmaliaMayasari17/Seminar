<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class seminar extends Model
{
    protected $fillable = ['kategori_id', 'judul', 'pembicara', 'tanggal', 'lokasi', 'kuota', 'poster'];

    public function kategori() {
        return $this->belongsTo(Kategori::class);
    }
}
