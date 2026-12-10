<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransaksiModel extends Model
{
    protected $table = 'tb_transaksi';

    protected $primaryKey = 'id_transaksi';

    protected $fillable = [
        'kode_transaksi',
        'user_id',
        'seminar_id',
        'nama_pembeli',
        'jumlah_tiket',
        'total_harga',
        'metode_pembayaran',
        'status_transaksi',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function seminar()
    {
        return $this->belongsTo(seminarModel::class, 'seminar_id', 'id');
    }
}
