@extends('layouts.app')

@section('title', 'Login Admin')

@section('content')

<div class="container d-flex justify-content-center align-items-center"
     style="min-height:90vh">

    <div class="card shadow border-0 p-4" style="width:400px">

        <div class="text-center mb-4">
            <i class="bi bi-mortarboard-fill text-primary"
               style="font-size:55px"></i>

            <h3 class="mt-2">Admin Siswa</h3>
            <p class="text-muted">Silakan login untuk melanjutkan</p>
        </div>

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Email Admin</label>

                <input type="email"
                       name="email"
                       class="form-control"
                       placeholder="Masukkan email"
                       value="{{ old('email') }}"
                       required>
            </div>

            <div class="mb-4">
                <label class="form-label">Password</label>

                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Masukkan password"
                       required>
            </div>

            <button type="submit" class="btn btn-primary w-100">
                <i class="bi bi-box-arrow-in-right"></i>
                Login
            </button>
        </form>

        <p class="text-center text-muted mt-4 mb-0">
            © 2026 Sistem Informasi Data Siswa
        </p>

    </div>

</div>

@endsection
