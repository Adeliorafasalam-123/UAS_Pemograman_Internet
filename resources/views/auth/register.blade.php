<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Register - SeminarKu</title>
    <link href="{{ asset('admin/css/styles.css') }}" rel="stylesheet" />
</head>
<body class="bg-primary">
    <div id="layoutAuthentication">
        <div id="layoutAuthentication_content">
            <main>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-5">
                            <div class="card shadow-lg border-0 rounded-lg mt-5">
                                <div class="card-header text-center">
                                    <h3 class="font-weight-light my-3">Register SeminarKu</h3>
                                    <p class="text-muted small mb-0">Buat akun baru untuk membeli tiket</p>
                                </div>
                                <div class="card-body">
                                    <form action="{{ route('register.post') }}" method="POST">
                                        @csrf
                                        <div class="mb-3">
                                            <label for="inputName" class="form-label">Nama Lengkap</label>
                                            <input class="form-control @error('name') is-invalid @enderror"
                                                id="inputName" name="name" type="text"
                                                value="{{ old('name') }}" placeholder="Nama Lengkap" required />
                                            @error('name')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="inputEmail" class="form-label">Email</label>
                                            <input class="form-control @error('email') is-invalid @enderror"
                                                id="inputEmail" name="email" type="email"
                                                value="{{ old('email') }}" placeholder="contoh@email.com" required />
                                            @error('email')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
    
                                        <div class="mb-3">
                                            <label for="inputPassword" class="form-label">Password</label>
                                            <input class="form-control @error('password') is-invalid @enderror"
                                                id="inputPassword" name="password" type="password"
                                                placeholder="Minimal 6 karakter" required />
                                            @error('password')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                        </div>
                                        <div class="mb-3">
                                            <label for="inputPasswordConfirm" class="form-label">Konfirmasi Password</label>
                                            <input class="form-control"
                                                id="inputPasswordConfirm" name="password_confirmation" type="password"
                                                placeholder="Ulangi password" required />
                                        </div>
                                        <div class="d-grid mt-4">
                                            <button type="submit" class="btn btn-primary">Daftar Sekarang</button>
                                        </div>
                                    </form>
                                </div>
                                <div class="card-footer text-center py-3">
                                    <div class="small">Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
</body>
</html>
