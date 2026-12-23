@extends('layouts.admin')

@section('title', 'Create Painter Product')

@section('content')

<div class="page-header mb-3">
    <h2 class="page-title">Create Painter Product</h2>
</div>
<form id="painterProductForm" action="{{ route('admin.painter-products.update', $painterProduct) }}"
      method="POST" enctype="multipart/form-data">

    @csrf
    
    @method('PUT')
    <input type="hidden" name="print_areas" id="printAreasJson">
    <div class="row g-4">
        <!-- Left Side: Canvas Editor -->
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <ul class="nav nav-tabs card-header-tabs" role="tablist">
                        <li class="nav-item">
                            <button type="button" class="nav-link active" data-side="front">Front View</button>
                        </li>
                        <li class="nav-item">
                            <button type="button" class="nav-link" data-side="back">Back View</button>
                        </li>
                    </ul>

                    <div class="btn-group">
                        <button type="button" class="btn btn-sm btn-outline-primary" id="btnDrawMode">
                            Draw Area with Mouse
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-success" id="btnAddZone">
                            + Add Zone
                        </button>
                    </div>
                </div>

                <div class="card-body d-flex justify-content-center bg-light">
                    <div style="border: 1px dashed #ccc; background: repeating-conic-gradient(#f1f1f1 0% 25%, #fff 0% 50%) 50% / 20px 20px;">
                        <canvas id="tshirtCanvas" width="500" height="600"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Side: Form & Properties -->
        <div class="col-lg-5">
            <div class="card mb-3">
                <div class="card-header"><h3 class="card-title">Template Settings</h3></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Product Model</label>

                        <select name="product_model_id"
                                class="form-select"
                                required>

                            <option value="">Select Model</option>

                            @foreach ($productModels as $model)
                                <option value="{{ $model->id }}"
                                    @selected(old('product_model_id', $painterProduct->product_model_id) == $model->id)>
                                    {{ $model->name }}
                                </option>
                            @endforeach

                        </select>

                        @error('product_model_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Product Code</label>

                        <input type="text"
                            name="product_code"
                            class="form-control"
                            value="{{ old('product_code', $painterProduct->product_code) }}"
                            required>

                        @error('product_code')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label required">Template Name</label>
                        <input type="text" name="name" class="form-control" value="{{ old('name', $painterProduct->name) }}" placeholder="e.g. White T-Shirt" required>
                    </div>

                    <div class="row mb-3">
                        <div class="col-6">
                            <label class="form-label">Front Image</label>
                            <input type="file" name="front_image" id="frontImageInput" class="form-control" accept="image/*">
                        </div>
                        <div class="col-6">
                            <label class="form-label">Back Image</label>
                            <input type="file" name="back_image" id="backImageInput" class="form-control" accept="image/*">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Print Area Mode</label>
                        <div class="form-selectgroup">
                            <label class="form-selectgroup-item">
                                <input type="radio" name="print_area_mode" value="restricted" class="form-selectgroup-input" checked>
                                <span class="form-selectgroup-label">With Print Area</span>
                            </label>
                            <label class="form-selectgroup-item">
                                <input type="radio" name="print_area_mode" value="unrestricted" class="form-selectgroup-input">
                                <span class="form-selectgroup-label">Without Print Area</span>
                            </label>
                        </div>
                    </div>

                    <label class="form-check">
                        <input class="form-check-input" type="checkbox" name="is_active" value="1"
                            {{ old('is_active', $painterProduct->is_active) ? 'checked' : '' }}>
                        <span class="form-check-label">Active</span>
                    </label>
                </div>
            </div>

            <!-- Selected Print Area Inspector -->
            <div class="card" id="printAreaPanel">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title">Print Area Properties (<span id="currentSideLabel">Front</span>)</h3>
                    <button type="button" class="btn btn-sm btn-danger" id="btnDeleteZone" disabled>Delete</button>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Zone Name</label>
                        <input type="text" id="zoneName" class="form-control" placeholder="e.g. Chest Center" disabled>
                    </div>

                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label">Left (X)</label>
                            <input type="number" id="zoneLeft" class="form-control" disabled>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Top (Y)</label>
                            <input type="number" id="zoneTop" class="form-control" disabled>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Width</label>
                            <input type="number" id="zoneWidth" class="form-control" disabled>
                        </div>
                        <div class="col-6">
                            <label class="form-label">Height</label>
                            <input type="number" id="zoneHeight" class="form-control" disabled>
                        </div>
                    </div>

                    <hr>
                    <div class="small text-muted mb-2">Zones on current side:</div>
                    <ul class="list-group list-group-flush" id="zoneList"></ul>
                </div>
            </div>

            <div class="mt-3 d-grid">
                <button type="submit" class="btn btn-primary btn-lg">Save Product Model</button>
            </div>
        </div>
    </div>

</form>

@endsection
@section('js')
<script>
    const zones = @json($painterProduct->print_areas ?? ['front' => [], 'back' => []]);
    const images = {
        front: @json($painterProduct->front_image_path ? asset('storage/' . $painterProduct->front_image_path) : null),
        back: @json($painterProduct->back_image_path ? asset('storage/' . $painterProduct->back_image_path) : null)
    };
</script>
@vite('resources/js/admin-print-area.js')
@endsection
