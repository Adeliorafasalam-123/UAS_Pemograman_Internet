@extends('layouts.user')

@section('title', 'Keranjang - SeminarKu')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="font-weight-bold mb-0"><i class="fa fa-shopping-cart"></i> Keranjang Belanja</h3>
        <a href="{{ route('user.home') }}" class="btn btn-sm btn-secondary">&larr; Kembali</a>
    </div>

    @if (count($cart) > 0)
        <div class="card shadow-sm">
            <div class="card-body table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="thead-dark">
                        <tr>
                            <th>Seminar / Workshop</th>
                            <th>Harga</th>
                            <th width="180">Jumlah Tiket</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($cart as $item)
                            <tr>
                                <td>
                                    <strong>{{ $item['judul'] }}</strong><br>
                                    <small class="text-muted">Sisa stok: {{ $item['sisa_tiket'] ?? '-' }} tiket</small>
                                </td>
                                <td>Rp {{ number_format($item['harga'], 0, ',', '.') }}</td>
                                <td>
                                    <form action="{{ route('user.cart.update', $item['id']) }}" method="POST" class="d-flex">
                                        @csrf
                                        @method('PATCH')
                                        <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" max="{{ $item['sisa_tiket'] ?? 99 }}" class="form-control form-control-sm mr-1" style="width: 75px;">
                                        <button type="submit" class="btn btn-sm btn-primary">Ubah</button>
                                    </form>
                                </td>
                                <td>Rp {{ number_format($item['harga'] * $item['qty'], 0, ',', '.') }}</td>
                                <td>
                                    <form action="{{ route('user.cart.remove', $item['id']) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="d-flex justify-content-between align-items-center mt-3">
                    <h4 class="mb-0">Total Bayar: <strong class="text-danger">Rp {{ number_format($totalHarga, 0, ',', '.') }}</strong></h4>

                    <form action="{{ route('user.checkout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-orange btn-lg">
                            <i class="fa fa-check"></i> Checkout Sekarang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info text-center">
            Keranjang masih kosong. <a href="{{ route('user.home') }}">Pilih tiket seminar di sini</a>.
        </div>
    @endif
@endsection
