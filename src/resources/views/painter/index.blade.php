@extends('layouts.app')

@section('content')

<div class="painter-container">

    <div class="toolbar">
        <button id="add-text">Add Text</button>
        <button id="add-image">Add Image</button>
        <button id="delete-object">Delete</button>
        <button id="save-design">Save</button>
    </div>

    <div class="editor-layout">

        <div class="editor-2d">
            <h3>2D Design Editor</h3>

            <canvas id="design-canvas"
                width="512"
                height="512">
            </canvas>
        </div>

        <div class="preview-3d">
            <h3>3D Preview</h3>

            <div id="tshirt-viewer"></div>
        </div>

    </div>

</div>

@endsection

@vite('resources/js/painter.js')