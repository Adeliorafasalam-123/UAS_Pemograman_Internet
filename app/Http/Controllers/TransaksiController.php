<?php

namespace App\Http\Controllers;

use App\Models\TransaksiModel;
use Illuminate\Http\Request;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $transaksi = TransaksiModel::with(['user', 'seminar'])
            ->when($keyword, function ($query, $keyword) {
                $query->where('kode_transaksi', 'like', "%{$keyword}%")
                    ->orWhere('nama_pembeli', 'like', "%{$keyword}%")
                    ->orWhereHas('seminar', function ($q) use ($keyword) {
                        $q->where('judul_seminar', 'like', "%{$keyword}%");
                    });
            })
            ->latest()
            ->get();

        $totalPendapatan = $transaksi->sum('total_harga');
        $totalTiket = $transaksi->sum('jumlah_tiket');

        return view('pages.transaksi.show', compact('transaksi', 'totalPendapatan', 'totalTiket'));
    }
}
