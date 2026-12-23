<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Customize {{ $painterProduct->name }}</title>
    @vite([
        'resources/css/app.css',
        'resources/js/app.js',
        'resources/js/painter-editor.js',
    ])
</head>
<body class="p-4 bg-light">
<div class="container-xl">
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <ul class="nav nav-tabs card-header-tabs">
                        <li class="nav-item"><button type="button" class="nav-link active" data-side="front">Front</button></li>
                        <li class="nav-item"><button type="button" class="nav-link" data-side="back">Back</button></li>
                    </ul>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="btnDownloadPng">Download PNG</button>
                </div>
                <div class="card-body d-flex justify-content-center">
                    <canvas id="customizerCanvas" width="500" height="600"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Customize T-Shirt</h3></div>
                <div class="card-body">
                    <div class="mb-3">
                        <label class="form-label">Print Zone</label>
                        <select id="zoneSelect" class="form-select"></select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Upload Design Image</label>
                        <input type="file" id="designUpload" class="form-control" accept="image/*">
                    </div>

                    <div class="input-group mb-3">
                        <input type="text" id="customText" class="form-control" placeholder="Enter text...">
                        <button type="button" class="btn btn-primary" id="btnAddText">Add Text</button>
                    </div>

                    <button type="button" class="btn btn-outline-danger w-100" id="btnDeleteSelected">Delete Selected Layer</button>
                </div>
            </div>
        </div>
    </div>
</div>

@php
    $painterProductPayload = [
        'mode' => $painterProduct->print_area_mode,
        'front_img' => $painterProduct->front_image_path ? asset('storage/' . $painterProduct->front_image_path) : null,
        'back_img'  => $painterProduct->back_image_path ? asset('storage/' . $painterProduct->back_image_path) : null,
        'areas'     => $painterProduct->print_areas ?? ['canvas_width' => 500, 'canvas_height' => 600, 'front' => [], 'back' => []],
    ];
@endphp

@section('js')
<script>
    const modelData = {{ \Illuminate\Support\Js::from($painterProductPayload) }};
</script>
</body>
</html>
