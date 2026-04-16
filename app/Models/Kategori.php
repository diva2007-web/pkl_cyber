<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kategori',
        'slug',
    ];

    // Relasi: satu kategori punya banyak berita
    public function beritas()
    {
        return $this->hasMany(Berita::class, 'kategori_id');
    }
}
