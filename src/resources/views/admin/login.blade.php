@extends('layouts.admin_auth')
@section('content')
    <div class="min-vh-100 d-flex align-items-center justify-content-center bg-light">
        <div class="card login-card shadow-sm rounded-4">
            <div class="card-body p-6 fs-4">
                <div class="text-center mb-6">
                    <img src="{{ asset('assets/logo.svg') }}" alt="Logo">
                </div>
                <div class="mb-6">
                    <div class="text-primary text-uppercase fw-bold login-subtitle text-cyan fs-3 mb-2">
                        Admin Login
                    </div>
                    <h1 class="mb-9 login-title display-6 fw-bold text-dark">
                        管理用ログイン
                    </h1>
                </div>
                <form method="POST" action="{{ route('admin.authenticate') }}">
                    @csrf
                    <div class="mb-4">
                        <label for="login_id" class="form-label fw-semibold">ログインID</label>
                        <input type="text" id="login_id" name="login_id" value="{{ old('login_id') }}"
                            class="form-control form-control-lg @error('login_id') is-invalid @enderror"
                            placeholder="ログインID" autocomplete="username" autofocus required>
                        @error('login_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-6">
                        <label for="password" class="form-label fw-semibold">パスワード</label>
                        <input type="password" id="password" name="password"
                            class="form-control form-control-lg @error('password') is-invalid @enderror" placeholder="パスワード"
                            autocomplete="current-password" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary btn-lg w-100 login-button bg-cyan mb-2">ログイン</button>
                </form>
            </div>
        </div>
    </div>
@endsection