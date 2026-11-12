<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'Buku';

    public const KATEGORI = ['Fiksi', 'Nonfiksi', 'Pendidikan', 'Komik'];

    protected $fillable = [
        'judul', 'penulis', 'harga', 'tgl_terbit', 'kategori', 'cover',
    ];

    protected $casts = [
        'tgl_terbit' => 'date',
    ];
}