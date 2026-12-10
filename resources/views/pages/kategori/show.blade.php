@extends('layouts.admin')

@section('title', 'Kelola Kategori')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h1 class="mb-0">Daftar Kategori Seminar & Workshop</h1>
            <p class="text-muted mb-0">Kelola kategori untuk pengelompokan event</p>
        </div>
        <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-1"></i> Tambah Kategori
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span><i class="fas fa-tags me-1"></i> Tabel Kategori</span>
            <form action="{{ route('admin.kategori.index') }}" method="GET" class="d-flex gap-2">
                <input type="text" class="form-control form-control-sm" placeholder="Cari kategori..." name="keyword" value="{{ request('keyword') }}">
                <button class="btn btn-sm btn-primary" type="submit">Cari</button>
                @if (request('keyword'))
                    <a href="{{ route('admin.kategori.index') }}" class="btn btn-sm btn-secondary">Reset</a>
                @endif
            </form>
        </div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark">
                    <tr>
                        <th width="60">No</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th width="160">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($data_kategori as $kategori)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td><strong>{{ $kategori->nama_kategori }}</strong></td>
                            <td>{{ $kategori->deskripsi_kategori }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a href="{{ route('admin.kategori.edit', $kategori->id) }}" class="btn btn-sm btn-success">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <button type="button" class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#hapus{{ $kategori->id }}">
                                        <i class="fas fa-trash"></i> Hapus
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted py-4">Tidak ada kategori yang ditemukan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @foreach ($data_kategori as $kategori)
        <div class="modal fade" id="hapus{{ $kategori->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog">
                <form action="{{ route('admin.kategori.destroy', $kategori->id) }}" method="POST" class="modal-content">
                    @csrf
                    @method('DELETE')
                    <div class="modal-header">
                        <h5 class="modal-title">Konfirmasi Hapus</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        Apakah Anda yakin ingin menghapus kategori <strong>{{ $kategori->nama_kategori }}</strong>?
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
