@extends('layouts.user')

@section('title', 'Detail Seminar - SeminarKu')

@section('content')
    <a href="{{ route('user.home') }}" class="btn btn-sm btn-secondary mb-3">&larr; Kembali ke Beranda</a>

    <div class="card shadow-sm">
        <div class="card-body">
            <span class="badge badge-warning mb-2">{{ $seminar->kategori->nama_kategori ?? 'Umum' }}</span>
            <span class="badge {{ $seminar->sisa_tiket > 0 ? 'badge-success' : 'badge-danger' }} mb-2">
                Sisa: {{ $seminar->sisa_tiket }} tiket
            </span>

            <h3 class="font-weight-bold mb-1">{{ $seminar->judul_seminar }}</h3>
            <p class="text-muted">{{ $seminar->tema_seminar }}</p>

            <h4 class="text-danger font-weight-bold my-3">
                Rp {{ number_format($seminar->harga_tiket, 0, ',', '.') }}
            </h4>

            <p>{{ $seminar->deskripsi_seminar }}</p>

            <table class="table table-sm table-borderless mt-3">
                <tr><th width="170">Pembicara</th><td>: {{ $seminar->pembicara_seminar }}</td></tr>
                <tr><th>Benefit</th><td>: {{ $seminar->benefit_seminar }}</td></tr>
                <tr><th>Penyelenggara</th><td>: {{ $seminar->penyelenggara }}</td></tr>
                <tr><th>Format Acara</th><td>: {{ $seminar->format_acara }}</td></tr>
                <tr><th>Lokasi</th><td>: {{ $seminar->lokasi_pelaksanaan }}</td></tr>
                <tr><th>Tanggal & Jam</th><td>: {{ $seminar->waktu_pelaksanaan }} ({{ $seminar->jam_pelaksanaan }})</td></tr>
                <tr><th>Terakhir Daftar</th><td>: {{ $seminar->terakhir_daftar }}</td></tr>
            </table>

            <hr>

            @if ($seminar->sisa_tiket > 0)
                <form action="{{ route('user.cart.add', $seminar->id) }}" method="POST" class="d-flex align-items-center">
                    @csrf
                    <label for="qty" class="mr-2 mb-0 font-weight-bold">Jumlah:</label>
                    <input type="number" name="qty" id="qty" value="1" min="1" max="{{ $seminar->sisa_tiket }}" class="form-control mr-2" style="width: 80px;">
                    <button type="submit" class="btn btn-orange">
                        <i class="fa fa-cart-plus"></i> + Tambah ke Keranjang
                    </button>
                </form>
            @else
                <button class="btn btn-secondary" disabled>Tiket Habis</button>
            @endif
        </div>
    </div>
@endsection
