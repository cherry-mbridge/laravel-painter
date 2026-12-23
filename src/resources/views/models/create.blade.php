
@extends('layouts.admin')

@section('title', 'Create Product Model')
@section('page-title', 'Create Product Model')
<!-- @vite([
    'resources/js/app.js',
    'resources/js/admin-print-area.js'
]) -->

@section('content')

<div class="row">
    <div class="col-md-8 col-lg-6">

        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Product Model Information</h3>
            </div>

            <div class="card-body">

                <form
                    action="{{ route('admin.models.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
                >
                    @csrf

                    {{-- Product Model Name --}}
                    <div class="mb-3">
                        <label class="form-label required">
                            Model Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name') }}"
                            placeholder="e.g. T-Shirt"
                            required
                        >

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- GLB File --}}
                    <div class="mb-3">
                        <label class="form-label">
                            3D Model (GLB)
                        </label>

                        <input
                            type="file"
                            name="model_file"
                            class="form-control @error('model_file') is-invalid @enderror"
                            accept=".glb,model/gltf-binary"
                        >

                        <small class="form-hint">
                            Upload a GLB file. Maximum file size: 100 MB.
                        </small>

                        @error('model_file')
                            <div class="text-danger mt-1">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Active Status --}}
                    <div class="mb-3">
                        <label class="form-check">
                            <input
                                type="checkbox"
                                name="is_active"
                                value="1"
                                class="form-check-input"
                                {{ old('is_active') ? 'checked' : '' }}
                            >

                            <span class="form-check-label">
                                Active
                            </span>
                        </label>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a
                            href="{{ route('admin.models.index') }}"
                            class="btn btn-outline-secondary"
                        >
                            Cancel
                        </a>

                        <button type="submit" class="btn btn-primary">
                            <i class="ti ti-device-floppy me-1"></i>
                            Save Product Model
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
