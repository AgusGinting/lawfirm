<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Artikel extends Model
{
    protected $table = 'artikel'; // pakai nama tabel kamu
    protected $fillable = ['judul', 'konten', 'tanggal'];
}
