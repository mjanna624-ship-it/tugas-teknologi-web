<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $fillable = [
        'nama_pemesan',
        'tujuan',
        'jumlah_tiket',
        'harga',
    ];
}