@extends('layouts.admin')

@section('title', 'Detail Seminar')

@section('content')
    <div class="card shadow-sm">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Detail Seminar & Workshop</h5>
            <a href="{{ route('admin.seminar.index') }}" class="btn btn-sm btn-secondary">&larr; Kembali</a>
        </div>
        <div class="card-body">
            <h3>{{ $seminar->judul_seminar }}</h3>
            <p class="text-muted">{{ $seminar->tema_seminar }} <span
                    class="badge bg-info text-dark">{{ $seminar->nama_kategori }}</span></p>
            <hr>
            <table class="table table-sm table-borderless">
                <tr>
                    <th width="200">Deskripsi</th>
                    <td>: {{ $seminar->deskripsi_seminar }}</td>
                </tr>
                <tr>
                    <th>Pembicara</th>
                    <td>: {{ $seminar->pembicara_seminar }}</td>
                </tr>
                <tr>
                    <th>Benefit</th>
                    <td>: {{ $seminar->benefit_seminar }}</td>
                </tr>
                <tr>
                    <th>Penyelenggara</th>
                    <td>: {{ $seminar->penyelenggara }}</td>
                </tr>
                <tr>
                    <th>Format Acara</th>
                    <td>: {{ $seminar->format_acara }}</td>
                </tr>
                <tr>
                    <th>Lokasi</th>
                    <td>: {{ $seminar->lokasi_pelaksanaan }}</td>
                </tr>
                <tr>
                    <th>Terakhir Daftar</th>
                    <td>: {{ $seminar->terakhir_daftar }}</td>
                </tr>
                <tr>
                    <th>Jadwal</th>
                    <td>: {{ $seminar->waktu_pelaksanaan }} pukul {{ $seminar->jam_pelaksanaan }}</td>
                </tr>
                <tr>
                    <th>Harga Tiket</th>
                    <td>: <strong>Rp {{ number_format($seminar->harga_tiket, 0, ',', '.') }}</strong></td>
                </tr>
                <tr>
                    <th>Sisa Stok Tiket</th>
                    <td>: <span class="badge bg-success">{{ $seminar->sisa_tiket }} tiket</span></td>
                </tr>
            </table>
            <div class="mt-3">
                <a href="{{ route('admin.seminar.edit', $seminar->id) }}" class="btn btn-success">Edit</a>
                <a href="{{ route('admin.seminar.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </div>
    </div>
@endsection