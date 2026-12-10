<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class seminarModel extends Model
{
    protected $table = 'seminars_models';

    protected $primaryKey = 'id';

    protected $fillable = [
        'judul_seminar',
        'tema_seminar',
        'kategori_id',
        'deskripsi_seminar',
        'pembicara_seminar',
        'benefit_seminar',
        'penyelenggara',
        'format_acara',
        'lokasi_pelaksanaan',
        'terakhir_daftar',
        'waktu_pelaksanaan',
        'jam_pelaksanaan',
        'harga_tiket',
        'sisa_tiket',
    ];

    public function kategori()
    {
        //artinya satu seminar memiliki satu kategori, dan relasi ini menggunakan foreign key kategori_id pada tabel seminars_models yang merujuk ke primary key id pada tabel kategori.
        return $this->belongsTo(kategoriModel::class, 'kategori_id', 'id');
    }

    public function transaksi()
    {
        return $this->hasMany(TransaksiModel::class, 'seminar_id', 'id');
    }
}
