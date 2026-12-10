@extends('layouts.user')

@section('title', 'Beranda - SeminarKu')

@section('content')
    <h2 class="text-center font-weight-bold mb-4">Daftar Tiket Seminar & Workshop</h2>

    @if ($keyword)
        <p class="text-center mb-4">
            Hasil pencarian: <strong>"{{ $keyword }}"</strong>
            <a href="{{ route('user.home') }}" class="btn btn-sm btn-secondary ml-2">Reset</a>
        </p>
    @endif

    <div class="row">
        @forelse ($seminars as $seminar)
            <div class="col-md-4 mb-4">
                <div class="box_main h-100 d-flex flex-column justify-content-between">
                    <div>
                        <span class="badge badge-warning mb-2">{{ $seminar->kategori->nama_kategori ?? 'Umum' }}</span>
                        <span class="badge {{ $seminar->sisa_tiket > 0 ? 'badge-success' : 'badge-danger' }} mb-2">
                            Sisa: {{ $seminar->sisa_tiket }} tiket
                        </span>

                        <h4 class="shirt_text text-left">{{ $seminar->judul_seminar }}</h4>
                        <p class="text-muted small">{{ $seminar->tema_seminar }}</p>

                        <p class="price_text text-left">
                            Harga: <span style="color: #262626;">Rp {{ number_format($seminar->harga_tiket, 0, ',', '.') }}</span>
                        </p>

                        <p class="small text-muted mb-1"><strong>Pembicara:</strong> {{ $seminar->pembicara_seminar }}</p>
                        <p class="small text-muted mb-1"><strong>Tanggal:</strong> {{ $seminar->waktu_pelaksanaan }}</p>
                        <p class="small text-muted mb-3"><strong>Lokasi:</strong> {{ $seminar->format_acara }} - {{ $seminar->lokasi_pelaksanaan }}</p>
                    </div>

                    <div>
                        <a href="{{ route('user.seminar.detail', $seminar->id) }}" class="btn btn-outline-dark btn-sm btn-block mb-2">
                            <i class="fa fa-info-circle"></i> Lihat Detail
                        </a>

                        @if ($seminar->sisa_tiket > 0)
                            <form action="{{ route('user.cart.add', $seminar->id) }}" method="POST" class="d-flex">
                                @csrf
                                <input type="number" name="qty" value="1" min="1" max="{{ $seminar->sisa_tiket }}" class="form-control mr-2" style="width: 75px;">
                                <button type="submit" class="btn btn-orange btn-block">
                                    <i class="fa fa-cart-plus"></i> + Keranjang
                                </button>
                            </form>
                        @else
                            <button class="btn btn-secondary btn-block" disabled>Tiket Habis</button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center py-4">
                <p class="text-muted">Tidak ada seminar atau workshop yang ditemukan.</p>
            </div>
        @endforelse
    </div>
@endsection
