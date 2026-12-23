@extends('layouts.admin')

@section('title', 'Edit Product Model')

@vite([
    'resources/js/app.js',
    'resources/js/admin-print-area.js'
])

@section('content')

<div class="page-header mb-3">
    <h2 class="page-title">Edit Product Model</h2>
</div>

<div class="row">
    <div class="col-md-8">
        <form
            action="{{ route('admin.models.update', $model) }}"
            method="POST"
            enctype="multipart/form-data"
            class="card"
        >
            @csrf
            @method('PUT')

            <div class="card-header">
                <h3 class="card-title">Model Information</h3>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label class="form-label required">
                        Model Name
                    </label>

                    <input
                        type="text"
                        name="name"
                        class="form-control @error('name') is-invalid @enderror"
                        value="{{ old('name', $model->name) }}"
                        required
                    >

                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Current GLB Model
                    </label>

                    @if ($model->model_path)
                        <div class="mb-2">
                    <a
                        href="{{ asset('storage/' . $model->model_path) }}"
                        target="_blank"
                        rel="noopener"
                    >
                    {{ basename($model->model_path) }}
                    </a>
                        </div>
                    @else
                        <div class="text-secondary mb-2">
                            No GLB model uploaded yet.
                        </div>
                    @endif
                </div>

                <div class="mb-3">
                    <label class="form-label">
                        Replace GLB Model
                    </label>

                    <input
                        type="file"
                        name="model_file"
                        class="form-control @error('model_file') is-invalid @enderror"
                        accept=".glb,model/gltf-binary"
                    >

                    <small class="form-hint">
                        Leave empty to keep the current model.
                        Maximum size: 50 MB.
                    </small>

                    @error('model_file')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-check">
                        <input
                            type="checkbox"
                            name="is_active"
                            value="1"
                            class="form-check-input"
                            {{ old('is_active', $model->is_active) ? 'checked' : '' }}
                        >
                        <span class="form-check-label">Active</span>
                    </label>
                </div>

            </div>

            <div class="card-footer text-end">
                <a href="{{ route('admin.models.index') }}"
                   class="btn btn-link">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    Update Product Model
                </button>
            </div>
        </form>
    </div>
</div>

@endsection