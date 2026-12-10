<?php

namespace App\Http\Controllers;

use App\Models\seminarModel;
use App\Models\TransaksiModel;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // Halaman Beranda User + Search Seminar
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $seminars = seminarModel::with('kategori')
            ->when($keyword, function ($query, $keyword) {
                $query->where('judul_seminar', 'like', "%{$keyword}%")
                    ->orWhere('tema_seminar', 'like', "%{$keyword}%");
            })
            ->orderBy('id', 'desc')
            ->get();

        return view('user.home', compact('seminars', 'keyword'));
    }

    // Halaman Detail Seminar
    public function detail($id)
    {
        $seminar = seminarModel::with('kategori')->findOrFail($id);

        return view('user.detail', compact('seminar'));
    }

    // Tambah tiket ke keranjang (bisa lebih dari 1, disimpan di Session)
    public function tambahKeranjang(Request $request, $id)
    {
        $seminar = seminarModel::findOrFail($id);
        $qty = max(1, (int) $request->input('qty', 1));

        if ($seminar->sisa_tiket <= 0) {
            return back()->with('error', 'Maaf, tiket sudah habis.');
        }

        $cart = session()->get('cart', []);
        $qtySekarang = isset($cart[$id]) ? $cart[$id]['qty'] : 0;

        if ($qtySekarang + $qty > $seminar->sisa_tiket) {
            return back()->with('error', 'Jumlah di keranjang melebihi sisa stok tiket (' . $seminar->sisa_tiket . ' tersisa).');
        }

        $cart[$id] = [
            'id' => $seminar->id,
            'judul' => $seminar->judul_seminar,
            'harga' => $seminar->harga_tiket,
            'qty' => $qtySekarang + $qty,
            'sisa_tiket' => $seminar->sisa_tiket,
        ];

        session()->put('cart', $cart);

        return back()->with('success', $qty . ' tiket berhasil ditambahkan ke keranjang!');
    }

    // Ubah jumlah tiket di keranjang
    public function updateKeranjang(Request $request, $id)
    {
        $seminar = seminarModel::findOrFail($id);
        $qty = max(1, (int) $request->input('qty', 1));

        if ($qty > $seminar->sisa_tiket) {
            return back()->with('error', 'Stok tiket tersisa hanya ' . $seminar->sisa_tiket . '.');
        }

        $cart = session()->get('cart', []);
        if (isset($cart[$id])) {
            $cart[$id]['qty'] = $qty;
            $cart[$id]['sisa_tiket'] = $seminar->sisa_tiket;
            session()->put('cart', $cart);
        }

        return back()->with('success', 'Jumlah tiket di keranjang diperbarui.');
    }

    // Halaman Keranjang
    public function keranjang()
    {
        $cart = session()->get('cart', []);
        $totalHarga = 0;

        foreach ($cart as $id => $item) {
            $seminar = seminarModel::find($id);
            if ($seminar) {
                $cart[$id]['sisa_tiket'] = $seminar->sisa_tiket;
            }
            $totalHarga += $item['harga'] * $item['qty'];
        }

        return view('user.cart', compact('cart', 'totalHarga'));
    }

    // Hapus 1 item dari keranjang
    public function hapusKeranjang($id)
    {
        $cart = session()->get('cart', []);
        unset($cart[$id]);
        session()->put('cart', $cart);

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    // Checkout: kurangi stok di database sesuai jumlah tiket yang dibeli
    public function checkout()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return back()->with('error', 'Keranjang masih kosong.');
        }

        // Cek stok semua item terlebih dahulu
        foreach ($cart as $id => $item) {
            $seminar = seminarModel::findOrFail($id);
            if ($seminar->sisa_tiket < $item['qty']) {
                return back()->with('error', 'Stok tiket "' . $seminar->judul_seminar . '" tidak mencukupi.');
            }
        }

        // Kurangi stok di database & simpan ke tb_transaksi
        foreach ($cart as $id => $item) {
            $seminar = seminarModel::findOrFail($id);
            $seminar->decrement('sisa_tiket', $item['qty']);

            TransaksiModel::create([
                'kode_transaksi' => 'TRX-' . rand(10000, 99999),
                'user_id' => auth()->id(),
                'seminar_id' => $seminar->id,
                'nama_pembeli' => auth()->user()->name,
                'jumlah_tiket' => $item['qty'],
                'total_harga' => $seminar->harga_tiket * $item['qty'],
                'status_transaksi' => 'lunas',
            ]);
        }

        // Kosongkan keranjang di session
        session()->forget('cart');

        return redirect()->route('user.home')->with('success', 'Checkout berhasil!');
    }
}
