@extends('layouts.admin')
@section('title', '管理者管理')
@section('content')
    <form action="{{ route('admin.update', $admin->public_id) }}" method="POST" class="form-update" autocomplete="off">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">
                    管理者編集
                </h3>
            </div>

            <div class="card-body">
                <div class="row g-3">

                    {{-- Name --}}
                    <div class="col-md-12">
                        <label class="form-label" for="name">氏名 <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $admin->name) }}" maxlength="{{ config('const.default_text_maxlength') }}"
                            placeholder="氏名" required autofocus>

                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- ログインID --}}
                    <div class="col-md-12">
                        <label class="form-label" for="login_id">ログインID<span class="text-danger">*</span></label>
                        <input type="text" id="login_id" name="login_id"
                            class="form-control @error('login_id') is-invalid @enderror"
                            value="{{ old('login_id', $admin->login_id) }}"
                            maxlength="{{ config('const.default_text_maxlength') }}" placeholder="ログインID" required>

                        @error('login_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12">
                        <label class="form-label" for="password">パスワード</label>
                        <input type="password" id="password" name="password"
                            class="form-control @error('password') is-invalid @enderror" placeholder="パスワード" minlength="8"
                            maxlength="60" autocomplete="new-password">

                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-12">
                        <label class="form-label" for="password_confirmation"> パスワード（確認用）</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                            class="form-control @error('password_confirmation') is-invalid @enderror"
                            placeholder="パスワード（確認用）" minlength="8" maxlength="60" autocomplete="new-password">

                        @error('password_confirmation')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                </div>
            </div>

            <div class="card-footer d-flex justify-content-end gap-2">
                <a href="{{ url()->previous() }}" class="btn btn-outline-secondary">キャンセル</a>
                <button type="submit" id="save_button" class="btn btn-primary">保存</button>
            </div>
        </div>
    </form>
    @include('admin.partials.confirm-modal', [
        'message' => '管理者情報を更新してもよろしいですか？',
    ])
@endsection