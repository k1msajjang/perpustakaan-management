<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Kategori extends Model
{
    use HasFactory;
protected $table = 'kategoris';

    protected $fillable = [
        'nama_kategori',
        'keterangan'
    ];

    // Relasi: Kategori punya banyak buku
    public function bukus()
    {
        return $this->hasMany(Buku::class);
    }
}
