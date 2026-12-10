<?php

namespace App\Http\Controllers;

use App\Models\kategoriModel;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    public function index(Request $request)
    {
        $keyword = $request->keyword;

        $data_kategori = kategoriModel::when($keyword, function ($query, $keyword) {
            return $query->where('nama_kategori', 'like', "%{$keyword}%")
                ->orWhere('deskripsi_kategori', 'like', "%{$keyword}%");
        })->orderBy('id', 'desc')->get();

        return view('pages.kategori.show', compact('data_kategori'));
    }

    public function create()
    {
        return view('pages.kategori.addKategori');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_kategori' => 'required|min:3|max:50',
            'deskripsi_kategori' => 'required|max:255',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi',
            'deskripsi_kategori.required' => 'Deskripsi kategori wajib diisi',
        ]);

        kategoriModel::create($request->only(['nama_kategori', 'deskripsi_kategori']));

        return redirect()->route('admin.kategori.index')->with('success', 'Data kategori berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        return redirect()->route('admin.kategori.index');
    }

    public function edit(string $id)
    {
        $kategori = kategoriModel::findOrFail($id);

        return view('pages.kategori.editKategori', compact('kategori'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama_kategori' => 'required|min:3|max:50',
            'deskripsi_kategori' => 'required|max:255',
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi',
            'deskripsi_kategori.required' => 'Deskripsi kategori wajib diisi',
        ]);

        $kategori = kategoriModel::findOrFail($id);
        $kategori->update($request->only(['nama_kategori', 'deskripsi_kategori']));

        return redirect()->route('admin.kategori.index')->with('success', 'Data kategori berhasil diubah!');
    }

    public function destroy($id)
    {
        $kategori = kategoriModel::findOrFail($id);
        $kategori->delete();

        return redirect()->route('admin.kategori.index')->with('success', 'Data kategori berhasil dihapus!');
    }
}
