
import $ from 'jquery';

import {
    Canvas,
    Rect,
    FabricImage,
    IText,
} from 'fabric';

document.addEventListener('DOMContentLoaded', () => {

    const CANVAS_W = 500;
    const CANVAS_H = 600;

    // Data from Laravel Blade
    // const modelData = window.painterModelData;

    if (!modelData) {
        console.error('Painter model data not found.');
        return;
    }

    const canvas = new Canvas('customizerCanvas', {
        width: CANVAS_W,
        height: CANVAS_H,
        preserveObjectStacking: true,
    });

    let currentSide = 'front';

    // Keep customer objects separately for Front / Back
    const sideObjects = {
        front: [],
        back: [],
    };

    function getScaleRatio() {
        const srcW = Number(modelData.areas?.canvas_width) || CANVAS_W;
        const srcH = Number(modelData.areas?.canvas_height) || CANVAS_H;

        return {
            sx: CANVAS_W / srcW,
            sy: CANVAS_H / srcH,
        };
    }

    function getScaledZones(side) {
        const { sx, sy } = getScaleRatio();

        const raw = modelData.areas?.[side];
        const list = Array.isArray(raw) ? raw : [];

        return list.map(zone => ({
            ...zone,
            left: (Number(zone.left) || 0) * sx,
            top: (Number(zone.top) || 0) * sy,
            width: (Number(zone.width) || 0) * sx,
            height: (Number(zone.height) || 0) * sy,
        }));
    }

    // Populate Print Area dropdown
    function populateZoneSelect() {

        const $select = $('#zoneSelect').empty();

        if (modelData.mode !== 'restricted') {
            $('<option>')
                .val('full')
                .text('Full Canvas')
                .appendTo($select);

            $select.prop('disabled', true);
            return;
        }

        const zones = getScaledZones(currentSide);

        if (!zones.length) {
            $('<option>')
                .val('full')
                .text('Full Canvas')
                .appendTo($select);

            $select.prop('disabled', true);
            return;
        }

        $select.prop('disabled', false);

        zones.forEach((zone, index) => {
            $('<option>')
                .val(index)
                .text(zone.name)
                .appendTo($select);
        });
    }

    // Get selected Print Area clipping rectangle
    function getActiveClipRect() {

        if (modelData.mode !== 'restricted') {
            return undefined;
        }

        const zones = getScaledZones(currentSide);

        const index = parseInt($('#zoneSelect').val(), 10);

        const zone = zones[index];

        if (!zone) return undefined;

        return new Rect({
            left: zone.left,
            top: zone.top,
            width: zone.width,
            height: zone.height,
            absolutePositioned: true,
        });
    }

    // Draw non-editable Print Area guides
    function drawGuides() {

        if (modelData.mode !== 'restricted') return;

        getScaledZones(currentSide).forEach(zone => {

            const guide = new Rect({
                left: zone.left,
                top: zone.top,
                width: zone.width,
                height: zone.height,

                fill: 'rgba(32, 107, 196, 0.08)',
                stroke: '#206bc4',
                strokeWidth: 2,
                strokeDashArray: [5, 5],

                selectable: false,
                evented: false,
            });

            guide.isGuide = true;

            canvas.add(guide);
        });
    }

    // Load Front / Back background image
    async function loadSideImage() {

        const bgUrl = currentSide === 'front'
            ? modelData.front_img
            : modelData.back_img;

        if (!bgUrl) return;

        try {

            const img = await FabricImage.fromURL(bgUrl, {
                crossOrigin: 'anonymous',
            });

            const scale = Math.min(
                CANVAS_W / img.width,
                CANVAS_H / img.height
            );

            img.set({
                scaleX: scale,
                scaleY: scale,

                originX: 'center',
                originY: 'center',

                left: CANVAS_W / 2,
                top: CANVAS_H / 2,

                selectable: false,
                evented: false,
            });

            canvas.backgroundImage = img;

        } catch (error) {

            console.error('Background image loading failed:', error);

        }
    }

    // Render current Front / Back
    async function renderCanvas() {

        canvas.clear();

        canvas.backgroundColor = '#ffffff';
        canvas.backgroundImage = null;

        populateZoneSelect();

        await loadSideImage();

        drawGuides();

        // Restore customer objects
        sideObjects[currentSide].forEach(obj => {
            canvas.add(obj);
        });

        canvas.requestRenderAll();
    }

    // Save customer objects only (exclude guides)
    function saveLayers() {

        sideObjects[currentSide] = canvas
            .getObjects()
            .filter(obj => !obj.isGuide);
    }

    // Switch Front / Back
    $('[data-side]').on('click', async function () {

        saveLayers();

        $('[data-side]').removeClass('active');

        $(this).addClass('active');

        currentSide = $(this).data('side');

        await renderCanvas();
    });

    // Change selected Print Area
    $('#zoneSelect').on('change', function () {
        canvas.discardActiveObject();
        canvas.requestRenderAll();
    });

    // Upload customer image
    $('#designUpload').on('change', async function () {

        const file = this.files[0];

        if (!file) return;

        if (!file.type.startsWith('image/')) {
            alert('Please select an image file.');
            return;
        }

        const url = URL.createObjectURL(file);

        try {

            const img = await FabricImage.fromURL(url);

            const clip = getActiveClipRect();

            img.scaleToWidth(140);

            img.set({
                left: clip ? clip.left + 10 : 180,
                top: clip ? clip.top + 10 : 200,
                clipPath: clip,
            });

            canvas.add(img);

            canvas.setActiveObject(img);

            canvas.requestRenderAll();

            saveLayers();

        } catch (error) {

            console.error('Image upload failed:', error);

            alert('Unable to load image.');

        } finally {

            URL.revokeObjectURL(url);

            this.value = '';
        }
    });

    // Add customer text
    $('#btnAddText').on('click', function () {

        const text = $('#customText').val().trim();

        if (!text) {
            alert('Please enter text.');
            return;
        }

        const clip = getActiveClipRect();

        const textObject = new IText(text, {

            left: clip ? clip.left + 10 : 180,
            top: clip ? clip.top + 10 : 220,

            fill: '#111827',
            fontFamily: 'Arial',
            fontSize: 28,

            editable: true,
            selectable: true,

            clipPath: clip,
        });

        canvas.add(textObject);

        canvas.setActiveObject(textObject);

        textObject.enterEditing();
        textObject.selectAll();

        canvas.requestRenderAll();

        saveLayers();
    });

    // Delete selected object
    $('#btnDeleteSelected').on('click', function () {

        const active = canvas.getActiveObject();

        if (!active || active.isGuide) return;

        canvas.remove(active);

        canvas.discardActiveObject();

        canvas.requestRenderAll();

        saveLayers();
    });

    // Download PNG without Print Area guides
    $('#btnDownloadPng').on('click', function () {

        const guides = canvas
            .getObjects()
            .filter(obj => obj.isGuide);

        guides.forEach(guide => {
            guide.set('visible', false);
        });

        canvas.requestRenderAll();

        const link = document.createElement('a');

        link.download = `tshirt-${currentSide}.png`;

        link.href = canvas.toDataURL({
            format: 'png',
            multiplier: 1,
        });

        link.click();

        guides.forEach(guide => {
            guide.set('visible', true);
        });

        canvas.requestRenderAll();
    });

    // Initial render
    renderCanvas();

});
