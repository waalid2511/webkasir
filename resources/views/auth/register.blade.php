@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="login-container">
    <div class="login-card">
        <h3 class="text-center mb-2 fw-bold">Daftar Akun</h3>
        <p class="text-center text-muted mb-4">Silakan isi data berikut untuk membuat akun baru</p>

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="form-group mb-3">
                <label class="form-label fw-semibold text-secondary">Nama</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                       name="name" value="{{ old('name') }}" placeholder="Masukkan Nama" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label class="form-label fw-semibold text-secondary">Email</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                       name="email" value="{{ old('email') }}" placeholder="Masukkan Email" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label class="form-label fw-semibold text-secondary">Password</label>
                <input type="password" class="form-control @error('password') is-invalid @enderror" 
                       name="password" placeholder="Masukkan Password" required>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group mb-3">
                <label class="form-label fw-semibold text-secondary">Konfirmasi Password</label>
                <input type="password" class="form-control" 
                       name="password_confirmation" placeholder="Konfirmasi Password" required>
            </div>

            <button type="submit" class="btn btn-login w-100 mb-3">Daftar</button>

            <div class="text-center">
                <p class="text-muted">Sudah punya akun? <a href="{{ route('login') }}" class="text-primary fw-semibold">Login disini</a></p>
            </div>
        </form>
    </div>
</div>

<style>
html, body {
    height: 100%;
    width: 100%;
    margin: 0;
    padding: 0;
    font-family: 'Inter', sans-serif;
}

/* Background full layar dengan gradient animasi */
.login-container {
    position: fixed;
    top: 0;
    left: 0;
    width: 100vw;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(135deg, #89f7fe, #66a6ff);
    background-size: 400% 400%;
    animation: gradientMove 15s ease infinite;
    overflow: hidden;
}

@keyframes gradientMove {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

.login-card {
    background: rgba(255,255,255,0.95);
    backdrop-filter: blur(8px);
    padding: 40px;
    border-radius: 20px;
    width: 90%;
    max-width: 400px;
    box-shadow: 0 15px 35px rgba(0,0,0,0.2);
    transform: translateY(-20px);
    animation: cardPop 0.6s ease forwards;
}

@keyframes cardPop {
    from { opacity: 0; transform: translateY(-50px); }
    to { opacity: 1; transform: translateY(0); }
}

.form-control {
    border-radius: 12px;
    border: 1px solid #dcdfe6;
    padding: 10px 15px;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #6c63ff;
    box-shadow: 0 0 0 0.2rem rgba(108, 99, 255, 0.25);
}

.btn-login {
    background: linear-gradient(135deg, #6c63ff, #8e7dff);
    color: white;
    border-radius: 12px;
    padding: 10px 0;
    font-weight: 600;
    transition: all 0.3s ease;
}

.btn-login:hover {
    background: linear-gradient(135deg, #574bdb, #7e6cff);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
}

label.form-label {
    font-size: 0.95rem;
}

.text-muted {
    font-size: 0.9rem;
}
</style>
@endsection
