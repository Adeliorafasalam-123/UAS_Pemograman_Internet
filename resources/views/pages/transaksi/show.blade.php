@extends('layouts.admin')

@section('title', 'Transaksi Penjualan')

@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h1 class="mb-0">Transaksi Penjualan</h1>
            <p class="text-muted mb-0">Daftar pembelian tiket seminar & workshop oleh user</p>
        </div>
        <div>
            <span class="badge bg-success fs-6">Total Pendapatan: Rp {{ number_format($totalPendapatan, 0, ',', '.') }}</span>
            <span class="badge bg-primary fs-6 ms-1">Tiket Terjual: {{ $totalTiket }}</span>
        </div>
    </div>

    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span><i class="fas fa-shopping-bag me-1"></i> Data Penjualan</span>
            <form action="{{ route('admin.transaksi.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" name="keyword" class="form-control form-control-sm" placeholder="Cari kode, pembeli, event..." value="{{ request('keyword') }}">
                <button type="submit" class="btn btn-sm btn-primary">Cari</button>
                @if (request('keyword'))
                    <a href="{{ route('admin.transaksi.index') }}" class="btn btn-sm btn-secondary">Reset</a>
                @endif
            </form>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Kode Transaksi</th>
                        <th>Pembeli</th>
                        <th>Seminar / Workshop</th>
                        <th>Jumlah Tiket</th>
                        <th>Total Harga</th>
                        <th>Sisa Stok</th>
                        <th>Tanggal</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksi as $trx)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><code>{{ $trx->kode_transaksi ?? 'TRX-' . $trx->id_transaksi }}</code></td>
                            <td>
                                <strong>{{ $trx->nama_pembeli ?? ($trx->user->name ?? '-') }}</strong><br>
                                <small class="text-muted">{{ $trx->user->email ?? '-' }}</small>
                            </td>
                            <td>{{ $trx->seminar->judul_seminar ?? 'Event dihapus' }}</td>
                            <td class="text-center">{{ $trx->jumlah_tiket }}</td>
                            <td>Rp {{ number_format($trx->total_harga, 0, ',', '.') }}</td>
                            <td class="text-center">
                                @if ($trx->seminar)
                                    <span class="badge {{ $trx->seminar->sisa_tiket > 0 ? 'bg-info text-dark' : 'bg-danger' }}">
                                        {{ $trx->seminar->sisa_tiket }} tiket
                                    </span>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{ $trx->created_at ? $trx->created_at->format('d/m/Y H:i') : '-' }}</td>
                            <td><span class="badge bg-success text-uppercase">{{ $trx->status_transaksi }}</span></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center text-muted py-4">Belum ada transaksi penjualan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
