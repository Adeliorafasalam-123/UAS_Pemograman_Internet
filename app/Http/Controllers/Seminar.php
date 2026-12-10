<?php

namespace App\Http\Controllers;

use App\Models\kategoriModel;
use App\Models\seminarModel;
use Illuminate\Http\Request;

class Seminar extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $data_seminar = seminarModel::when($keyword, function ($query, $keyword) {
            return $query->where(function ($q) use ($keyword) {
                $q->where('judul_seminar', 'like', "%{$keyword}%")
                    ->orWhere('tema_seminar', 'like', "%{$keyword}%")
                    ->orWhere('pembicara_seminar', 'like', "%{$keyword}%");
            });
        })
            ->join('kategori', 'seminars_models.kategori_id', '=', 'kategori.id')
            ->select('seminars_models.*', 'kategori.nama_kategori')
            ->orderBy('seminars_models.id', 'desc')
            ->get();

        return view('pages.event.show', [
            'data_seminar' => $data_seminar,
        ]);
    }

    public function createSeminar()
    {
        $data_kategori = kategoriModel::get();

        return view('pages.event.addSeminar', [
            'data_kategori' => $data_kategori,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul_seminar' => 'required|min:3|max:150',
            'tema_seminar' => 'required|min:3|max:150',
            'kategori_id' => 'required|exists:kategori,id',
            'deskripsi_seminar' => 'required|max:1000',
            'pembicara_seminar' => 'required|max:150',
            'benefit_seminar' => 'required|max:500',
            'penyelenggara' => 'required|max:150',
            'format_acara' => 'required',
            'lokasi_pelaksanaan' => 'required|max:150',
            'terakhir_daftar' => 'required|date',
            'waktu_pelaksanaan' => 'required|date',
            'jam_pelaksanaan' => 'required',
            'harga_tiket' => 'required|integer|min:0',
            'sisa_tiket' => 'required|integer|min:0',
        ], [
            'judul_seminar.required' => 'Judul seminar wajib diisi',
            'tema_seminar.required' => 'Tema seminar wajib diisi',
            'kategori_id.required' => 'Kategori seminar wajib diisi',
            'deskripsi_seminar.required' => 'Deskripsi seminar wajib diisi',
            'pembicara_seminar.required' => 'Pembicara seminar wajib diisi',
            'benefit_seminar.required' => 'Benefit seminar wajib diisi',
            'penyelenggara.required' => 'Penyelenggara seminar wajib diisi',
            'format_acara.required' => 'Format acara seminar wajib diisi',
            'lokasi_pelaksanaan.required' => 'Lokasi pelaksanaan seminar wajib diisi',
            'terakhir_daftar.required' => 'Terakhir daftar seminar wajib diisi',
            'waktu_pelaksanaan.required' => 'Waktu pelaksanaan seminar wajib diisi',
            'jam_pelaksanaan.required' => 'Jam pelaksanaan seminar wajib diisi',
            'harga_tiket.required' => 'Harga tiket seminar wajib diisi',
            'sisa_tiket.required' => 'Sisa tiket seminar wajib diisi',
        ]);

        seminarModel::create([
            'judul_seminar' => $request->judul_seminar,
            'tema_seminar' => $request->tema_seminar,
            'deskripsi_seminar' => $request->deskripsi_seminar,
            'pembicara_seminar' => $request->pembicara_seminar,
            'benefit_seminar' => $request->benefit_seminar,
            'penyelenggara' => $request->penyelenggara,
            'format_acara' => $request->format_acara,
            'lokasi_pelaksanaan' => $request->lokasi_pelaksanaan,
            'terakhir_daftar' => $request->terakhir_daftar,
            'waktu_pelaksanaan' => $request->waktu_pelaksanaan,
            'jam_pelaksanaan' => $request->jam_pelaksanaan,
            'harga_tiket' => $request->harga_tiket,
            'sisa_tiket' => $request->sisa_tiket,
            'kategori_id' => $request->kategori_id,
        ]);

        return redirect()->route('admin.seminar.index')->with('success', 'Seminar & Workshop berhasil ditambahkan!');
    }

    public function show($id)
    {
        $seminar = seminarModel::join('kategori', 'seminars_models.kategori_id', '=', 'kategori.id')
            ->select('seminars_models.*', 'kategori.nama_kategori')
            ->where('seminars_models.id', $id)
            ->firstOrFail();

        return view('pages.event.detailSeminar', compact('seminar'));
    }

    public function edit($id)
    {
        $seminar = seminarModel::findOrFail($id);
        $data_kategori = kategoriModel::get();

        return view('pages.event.editSeminar', [
            'seminar' => $seminar,
            'data_kategori' => $data_kategori,
        ]);
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'judul_seminar' => 'required|min:3|max:150',
            'tema_seminar' => 'required|min:3|max:150',
            'kategori_id' => 'required|exists:kategori,id',
            'deskripsi_seminar' => 'required|max:1000',
            'pembicara_seminar' => 'required|max:150',
            'benefit_seminar' => 'required|max:500',
            'penyelenggara' => 'required|max:150',
            'format_acara' => 'required',
            'lokasi_pelaksanaan' => 'required|max:150',
            'terakhir_daftar' => 'required|date',
            'waktu_pelaksanaan' => 'required|date',
            'jam_pelaksanaan' => 'required',
            'harga_tiket' => 'required|integer|min:0',
            'sisa_tiket' => 'required|integer|min:0',
        ]);

        $seminar = seminarModel::findOrFail($id);

        $seminar->update([
            'judul_seminar' => $request->judul_seminar,
            'tema_seminar' => $request->tema_seminar,
            'kategori_id' => $request->kategori_id,
            'deskripsi_seminar' => $request->deskripsi_seminar,
            'pembicara_seminar' => $request->pembicara_seminar,
            'benefit_seminar' => $request->benefit_seminar,
            'penyelenggara' => $request->penyelenggara,
            'format_acara' => $request->format_acara,
            'lokasi_pelaksanaan' => $request->lokasi_pelaksanaan,
            'terakhir_daftar' => $request->terakhir_daftar,
            'waktu_pelaksanaan' => $request->waktu_pelaksanaan,
            'jam_pelaksanaan' => $request->jam_pelaksanaan,
            'harga_tiket' => $request->harga_tiket,
            'sisa_tiket' => $request->sisa_tiket,
        ]);

        return redirect()->route('admin.seminar.index')->with('success', 'Data seminar berhasil diubah!');
    }

    public function destroy($id)
    {
        $seminar = seminarModel::findOrFail($id);
        $seminar->delete();

        return redirect()->route('admin.seminar.index')->with('success', 'Data seminar berhasil dihapus!');
    }
}
