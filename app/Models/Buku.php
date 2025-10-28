<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    // nama tabel di database
    protected $table = 'buku';

    // kolom yang bisa diisi (mass assignment)
    protected $fillable = [
        'judul',
        'penulis',
        'harga',
        'tgl_terbit',
    ];
}
