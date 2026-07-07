<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReminderImunisasi extends Model
{
    protected $fillable = [
        'nama_anak',
        'jenis_vaksin',
        'tanggal_jadwal',
        'status_imunisasi',
        'catatan'
    ];
}
