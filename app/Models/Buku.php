<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Galeri;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'Buku';

    public const KATEGORI = ['Fiksi', 'Nonfiksi', 'Pendidikan', 'Komik'];

    protected $fillable = [
        'judul',
        'penulis',
        'harga',
        'tgl_terbit',
        'kategori',
        'cover',
        'buku_seo'
    ];

    protected $casts = [
        'tgl_terbit' => 'date',
    ];
    public function photos()
    {
        return $this->hasMany(Galeri::class, 'id_buku', 'id');
    }
}
