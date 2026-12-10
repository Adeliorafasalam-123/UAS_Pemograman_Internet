@extends('layouts.admin')

@section('title', 'Edit Seminar & Workshop')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Edit Seminar & Workshop</h5>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.seminar.update', $seminar->id) }}" method="POST">
                @method('PUT')
                @csrf
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="judul_seminar" class="form-label">Judul Seminar / Workshop</label>
                        <input type="text" class="form-control" id="judul_seminar" name="judul_seminar" value="{{ old('judul_seminar', $seminar->judul_seminar) }}">
                        @error('judul_seminar')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="tema_seminar" class="form-label">Tema Seminar</label>
                        <input type="text" class="form-control" id="tema_seminar" name="tema_seminar" value="{{ old('tema_seminar', $seminar->tema_seminar) }}">
                        @error('tema_seminar')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="kategori_id" class="form-label">Kategori</label>
                        <select class="form-select" id="kategori_id" name="kategori_id">
                            <option value="" disabled>-- Pilih Kategori --</option>
                            @foreach ($data_kategori as $kategori)
                                <option value="{{ $kategori->id }}" @selected(old('kategori_id', $seminar->kategori_id) == $kategori->id)>
                                    {{ $kategori->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="deskripsi_seminar" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="deskripsi_seminar" name="deskripsi_seminar" rows="3">{{ old('deskripsi_seminar', $seminar->deskripsi_seminar) }}</textarea>
                        @error('deskripsi_seminar')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="pembicara_seminar" class="form-label">Pembicara</label>
                        <input type="text" class="form-control" id="pembicara_seminar" name="pembicara_seminar" value="{{ old('pembicara_seminar', $seminar->pembicara_seminar) }}">
                        @error('pembicara_seminar')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="benefit_seminar" class="form-label">Benefit</label>
                        <input type="text" class="form-control" id="benefit_seminar" name="benefit_seminar" value="{{ old('benefit_seminar', $seminar->benefit_seminar) }}">
                        @error('benefit_seminar')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="penyelenggara" class="form-label">Penyelenggara</label>
                        <input type="text" class="form-control" id="penyelenggara" name="penyelenggara" value="{{ old('penyelenggara', $seminar->penyelenggara) }}">
                        @error('penyelenggara')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="format_acara" class="form-label">Format Acara</label>
                        <select class="form-select" id="format_acara" name="format_acara">
                            <option value="Offline" @selected(old('format_acara', $seminar->format_acara) == 'Offline')>Offline</option>
                            <option value="Online" @selected(old('format_acara', $seminar->format_acara) == 'Online')>Online</option>
                            <option value="Hybrid" @selected(old('format_acara', $seminar->format_acara) == 'Hybrid')>Hybrid</option>
                        </select>
                        @error('format_acara')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="lokasi_pelaksanaan" class="form-label">Lokasi Pelaksanaan</label>
                        <input type="text" class="form-control" id="lokasi_pelaksanaan" name="lokasi_pelaksanaan" value="{{ old('lokasi_pelaksanaan', $seminar->lokasi_pelaksanaan) }}">
                        @error('lokasi_pelaksanaan')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="terakhir_daftar" class="form-label">Terakhir Daftar</label>
                        <input type="date" class="form-control" id="terakhir_daftar" name="terakhir_daftar" value="{{ old('terakhir_daftar', $seminar->terakhir_daftar) }}">
                        @error('terakhir_daftar')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="waktu_pelaksanaan" class="form-label">Tanggal Pelaksanaan</label>
                        <input type="date" class="form-control" id="waktu_pelaksanaan" name="waktu_pelaksanaan" value="{{ old('waktu_pelaksanaan', $seminar->waktu_pelaksanaan) }}">
                        @error('waktu_pelaksanaan')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="jam_pelaksanaan" class="form-label">Jam Pelaksanaan</label>
                        <input type="time" class="form-control" id="jam_pelaksanaan" name="jam_pelaksanaan" value="{{ old('jam_pelaksanaan', $seminar->jam_pelaksanaan) }}">
                        @error('jam_pelaksanaan')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="harga_tiket" class="form-label">Harga Tiket (Rp)</label>
                        <input type="number" class="form-control" id="harga_tiket" name="harga_tiket" min="0" value="{{ old('harga_tiket', $seminar->harga_tiket) }}">
                        @error('harga_tiket')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="sisa_tiket" class="form-label">Stok / Sisa Tiket</label>
                        <input type="number" class="form-control" id="sisa_tiket" name="sisa_tiket" min="0" value="{{ old('sisa_tiket', $seminar->sisa_tiket) }}">
                        @error('sisa_tiket')
                            <div class="form-text text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12 mt-4">
                        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                        <a href="{{ route('admin.seminar.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection
