@extends('layouts.admin')

@section('title', '3D Model Viewer')

@section('content')

<div class="page-header d-print-none mb-3">
    <div class="row align-items-center">
        <div class="col">
            <h2 class="page-title">{{ $model->name }}</h2>
            <div class="text-secondary mt-1">
                3D Model Preview
            </div>
        </div>

        <div class="col-auto ms-auto">
            <a
                href="{{ route('admin.models.index') }}"
                class="btn btn-outline-secondary"
            >
                Back
            </a>

            <a
                href="{{ route('admin.models.edit', $model) }}"
                class="btn btn-primary"
            >
                Edit Model
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3 class="card-title">3D Preview</h3>
    </div>

    <div class="card-body p-0">

        @if ($modelFileExists)
            <div
                id="product-model-viewer"
                data-model-url="{{ asset('storage/' . $model->model_path) }}"
                class="product-model-viewer"
            >
                <div class="viewer-loading">
                    Loading 3D Model...
                </div>
            </div>
        @else
            <div class="empty py-5">
                <div class="empty-icon">
                    <i class="ti ti-box"></i>
                </div>

                <p class="empty-title">
                    No GLB Model Available
                </p>

                <p class="empty-subtitle text-secondary">
                    Please upload a GLB file first.
                </p>

                <div class="empty-action">
                    <a
                        href="{{ route('admin.models.edit', $model) }}"
                        class="btn btn-primary"
                    >
                        Upload GLB Model
                    </a>
                </div>
            </div>
        @endif

    </div>

    @if ($modelFileExists)
        <div class="card-footer text-secondary">
            <div>
                File: {{ basename($model->model_path) }}
            </div>

            <small>
                Drag to rotate. Scroll to zoom. Right-click and drag to pan.
            </small>
        </div>
    @endif
</div>

@endsection

@push('scripts')
    @if ($modelFileExists)
        @vite('resources/js/product-model-viewer.js')
    @endif
@endpush
