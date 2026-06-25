<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class pendaftaran extends Model
{
    protected $fillable = ['seminar_id', 'peserta_id'];

    public function seminar() {
        return $this->belongsTo(Seminar::class);
    }

    public function peserta() {
        return $this->belongsTo(Peserta::class);
    }
}
