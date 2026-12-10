@extends('layouts.master')

@section('content')
    <!-- Header Tentang Kami -->
    <section class="bg-primary text-white py-5">
        <div class="container text-center py-3">
            <h1 class="fw-bold mb-3">Tentang Kami</h1>
            <p class="lead mb-0 mx-auto" style="max-width: 700px;">
                Platform pemesanan tiket seminar dan workshop yang memudahkan kamu menemukan, mendaftar, dan
                mengikuti berbagai acara pengembangan diri secara praktis.
            </p>
        </div>
    </section>

    <!-- Cerita & Deskripsi Singkat -->
    <section class="py-5">
        <div class="container">
            <div class="row align-items-center g-4">
                <div class="col-lg-6">
                    <img src="https://placehold.co/600x400?text=Foto+Seminar+%26+Workshop"
                        alt="Suasana Seminar dan Workshop" class="img-fluid rounded-3 shadow-sm w-100">
                </div>
                <div class="col-lg-6">
                    <span class="badge bg-primary-subtle text-primary mb-2 px-3 py-2">Siapa Kami</span>
                    <h2 class="fw-bold mb-3">Menghubungkan Peserta dengan Ilmu dan Pengalaman Terbaik</h2>
                    <p class="text-muted">
                        Kami hadir sebagai solusi digital untuk menjembatani penyelenggara acara dengan peserta yang
                        ingin terus berkembang. Mulai dari seminar teknologi, workshop keterampilan praktis, hingga
                        diskusi karier, semua tersedia dalam satu tempat.
                    </p>
                    <p class="text-muted mb-4">
                        Dengan sistem kuota real-time dan proses checkout yang ringkas, kamu tidak perlu lagi
                        khawatir kehabisan kursi atau kesulitan saat mendaftar acara favoritmu.
                    </p>
                    <a href="/event/" class="btn btn-primary px-4 py-2">Jelajahi Event</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Keunggulan / Nilai Utama -->
    <section class="py-5 bg-white">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="fw-bold">Mengapa Memilih Kami?</h2>
                <p class="text-muted">Komitmen kami untuk memberikan pengalaman pendaftaran acara terbaik.</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-3">
                        <div class="card-body">
                            <h5 class="card-title fw-bold text-primary">Kuota Real-Time</h5>
                            <p class="card-text text-muted mb-0">
                                Informasi ketersediaan tiket selalu diperbarui otomatis setiap kali transaksi
                                berhasil, sehingga data kuota selalu akurat.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-3">
                        <div class="card-body">
                            <h5 class="card-title fw-bold text-primary">Proses Cepat & Praktis</h5>
                            <p class="card-text text-muted mb-0">
                                Pilih seminar atau workshop yang diminati, masukkan ke keranjang, dan selesaikan
                                pemesanan hanya dalam beberapa langkah.
                            </p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card h-100 border-0 shadow-sm p-3">
                        <div class="card-body">
                            <h5 class="card-title fw-bold text-primary">Acara Terkurasi</h5>
                            <p class="card-text text-muted mb-0">
                                Bekerja sama dengan pembicara dan komunitas kredibel untuk memastikan materi seminar
                                dan workshop relevan dengan kebutuhan saat ini.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection