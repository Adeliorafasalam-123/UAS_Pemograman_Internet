<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class kategoriModel extends Model
{
    protected $table = 'kategori'; //nama tabel
    protected $primaryKey = 'id'; //primary key
    protected $fillable = [
        'nama_kategori', 'deskripsi_kategori'
    ]; //kolom yang bisa diisi
}
