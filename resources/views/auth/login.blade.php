@extends('layouts.app')

@section('title', 'Login - SiRoma')

@section('content')
<div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
    <div class="card shadow-lg p-4" style="max-width: 420px; width: 100%; border-radius: 18px;">

        <h3 class="text-center mb-3 fw-bold">Masuk Akun</h3>
        <p class="text-center text-muted mb-4">Silakan masuk menggunakan email Anda</p>

        {{-- ALERT MESSAGE --}}
        @if(session('error'))
            <div class="alert alert-danger py-2">{{ session('error') }}</div>
        @endif

        <form action="{{ route('login') }}" method="POST">
            @csrf

            {{-- EMAIL --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" 
                       name="email" 
                       class="form-control form-control-lg" 
                       placeholder="Masukkan email" required>
            </div>

            {{-- PASSWORD --}}
            <div class="mb-3">
                <label class="form-label fw-semibold">Password</label>
                <input type="password" 
                       name="password" 
                       class="form-control form-control-lg" 
                       placeholder="Masukkan password" required>
            </div>

            <button type="submit" class="btn btn-primary w-100 py-2 fw-bold mt-2">
                Login
            </button>

            <div class="text-center mt-3">
                <p class="text-muted">Belum punya akun?  
                    <a href="{{ route('register') }}" class="text-primary">Register</a>
                </p>
            </div>
        </form>

    </div>
</div>
@endsection
