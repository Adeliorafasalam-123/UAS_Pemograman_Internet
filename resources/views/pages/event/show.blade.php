@extends('layouts.admin')

@section('title', 'Kelola Seminar & Workshop')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="mb-0">Daftar Seminar & Workshop</h1>
            <p class="text-muted mb-0">Kelola data tiket seminar, workshop, harga, dan stok tersisa</p>
        </div>
        <a href="{{ route('admin.seminar.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Tambah Seminar
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span><i class="fas fa-ticket-alt me-1"></i> Data Seminar & Workshop</span>
            <form action="{{ route('admin.seminar.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" class="form-control form-control-sm" placeholder="Cari judul, tema, pembicara..." name="keyword" value="{{ request('keyword') }}">
                <button class="btn btn-sm btn-primary" type="submit">Cari</button>
                @if (request('keyword'))
                    <a href="{{ route('admin.seminar.index') }}" class="btn btn-sm btn-secondary">Reset</a>
                @endif
            </form>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Judul & Tema</th>
                        <th>Kategori</th>
                        <th>Jadwal & Format</th>
                        <th>Harga Tiket</th>
                        <th>Sisa Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data_seminar as $seminar)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <strong>{{ $seminar->judul_seminar }}</strong><br>
                                <small class="text-muted">{{ $seminar->tema_seminar }}</small>
                            </td>
                            <td><span class="badge bg-info text-dark">{{ $seminar->nama_kategori }}</span></td>
                            <td>
                                {{ $seminar->waktu_pelaksanaan }} ({{ $seminar->jam_pelaksanaan }})<br>
                                <span class="badge bg-secondary">{{ $seminar->format_acara }}</span>
                            </td>
                            <td>Rp {{ number_format($seminar->harga_tiket, 0, ',', '.') }}</td>
                            <td>
                                @if ($seminar->sisa_tiket <= 0)
                                    <span class="badge bg-danger">Habis (0)</span>
                                @else
                                    <span class="badge bg-success">{{ $seminar->sisa_tiket }} tiket</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.seminar.show', $seminar->id) }}" class="btn btn-sm btn-info text-white" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.seminar.edit', $seminar->id) }}" class="btn btn-sm btn-success" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#hapus{{ $seminar->id }}" title="Hapus">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Tidak ada seminar yang ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @foreach ($data_seminar as $seminar)
        <div class="modal fade" id="hapus{{ $seminar->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('admin.seminar.destroy', $seminar->id) }}" method="POST" class="modal-content">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title">Konfirmasi Hapus</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Apakah Anda yakin ingin menghapus <strong>{{ $seminar->judul_seminar }}</strong>?
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-danger">Ya, Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
@endsection
