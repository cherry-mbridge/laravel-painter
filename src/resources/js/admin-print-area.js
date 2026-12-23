import $ from 'jquery';
import {
    Canvas,
    Rect,
    FabricImage
} from 'fabric';

document.addEventListener('DOMContentLoaded', () => {
    const CANVAS_W = 500;
    const CANVAS_H = 600;
    
    const canvas = new Canvas('tshirtCanvas', {
        width: CANVAS_W,
        height: CANVAS_H,
        preserveObjectStacking: true
    });

    let currentSide = 'front';
    let isDrawMode = false;
    let isDrawing = false;
    let startX = 0, startY = 0;
    let drawingRect = null;

    // const images = { front: null, back: null };
    console.log(images);
    console.log(zones);
    // const zones = { front: [], back: [] }; // Array of { id, name, left, top, width, height }

    // UI Elements
    const zoneNameInput = document.getElementById('zoneName');
    const zoneLeftInput = document.getElementById('zoneLeft');
    const zoneTopInput = document.getElementById('zoneTop');
    const zoneWidthInput = document.getElementById('zoneWidth');
    const zoneHeightInput = document.getElementById('zoneHeight');
    const btnDeleteZone = document.getElementById('btnDeleteZone');
    const btnDrawMode = document.getElementById('btnDrawMode');
    const btnAddZone = document.getElementById('btnAddZone');
    const zoneListEl = document.getElementById('zoneList');
    const printAreaPanel = document.getElementById('printAreaPanel');

    // Load uploaded image into current side preview
    function handleImageUpload(input, side) {

        input.addEventListener('change', async (e) => {

            const file = e.target.files[0];

            if (!file) return;

            if (!file.type.startsWith('image/')) {
                alert('Please select an image file.');
                return;
            }

            const reader = new FileReader();

            reader.onload = async (ev) => {

                images[side] = ev.target.result;

                if (currentSide === side) {
                    await renderSide();
                }
            };

            reader.onerror = () => {
                alert('Unable to read image file.');
            };

            reader.readAsDataURL(file);
        });
    }

    handleImageUpload(
        document.getElementById('frontImageInput'),
        'front'
    );

    handleImageUpload(
        document.getElementById('backImageInput'),
        'back'
    );

    // Switch Front / Back tabs
    document.querySelectorAll('[data-side]').forEach(btn => {
        btn.addEventListener('click', () => {
            saveCurrentCanvasToState();
            document.querySelectorAll('[data-side]').forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            currentSide = btn.dataset.side;
            document.getElementById('currentSideLabel').textContent = currentSide === 'front' ? 'Front' : 'Back';
            renderSide();
        });
    });

    // Print Area Mode toggle
    document.querySelectorAll('input[name="print_area_mode"]').forEach(radio => {
        radio.addEventListener('change', () => {
            const isRestricted = radio.value === 'restricted' && radio.checked;
            printAreaPanel.style.opacity = isRestricted ? '1' : '0.5';
            btnDrawMode.disabled = !isRestricted;
            btnAddZone.disabled = !isRestricted;
            renderSide();
        });
    });

    function saveCurrentCanvasToState() {
        const list = [];
        canvas.getObjects('rect').forEach(obj => {
            if (!obj.zoneId) return;
            list.push({
                id: obj.zoneId,
                name: obj.zoneName || 'Print Area',
                left: Math.round(obj.left),
                top: Math.round(obj.top),
                width: Math.round(obj.width * obj.scaleX),
                height: Math.round(obj.height * obj.scaleY)
            });
        });
        zones[currentSide] = list;
    }

    function createFabricRect(zone) {

        return new Rect({
            zoneId: zone.id,
            zoneName: zone.name,

            left: zone.left,
            top: zone.top,

            width: zone.width,
            height: zone.height,

            fill: 'rgba(32, 107, 196, 0.18)',
            stroke: '#206bc4',
            strokeWidth: 2,
            strokeDashArray: [6, 4],

            cornerColor: '#206bc4',
            transparentCorners: false,

            lockRotation: true,
            hasRotatingPoint: false,
        });
    }
    
    let renderRequest = 0;

    async function renderSide() {

        const requestId = ++renderRequest;

        canvas.clear();
        clearInspector();

        const imageData = images[currentSide];

        // Load T-shirt template image
        if (imageData) {

            try {
                const img = await FabricImage.fromURL(imageData);

                // Ignore outdated image loading requests
                if (requestId !== renderRequest) {
                    return;
                }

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

                // Set image as canvas background
                canvas.backgroundImage = img;

            } catch (error) {
                console.error('Image loading failed:', error);
                alert('Unable to display T-shirt image.');
            }
        }

        if (requestId !== renderRequest) {
            return;
        }

        // Draw Print Areas
        const mode = document.querySelector(
            'input[name="print_area_mode"]:checked'
        ).value;

        if (mode === 'restricted') {
            zones[currentSide].forEach(zone => {
                canvas.add(createFabricRect(zone));
            });
        }

        canvas.requestRenderAll();

        renderZoneList();
    }


    function renderZoneList() {
        zoneListEl.innerHTML = '';
        zones[currentSide].forEach(z => {
            const li = document.createElement('li');
            li.className = 'list-group-item d-flex justify-content-between align-items-center px-0';
            li.innerHTML = `<span>${z.name}</span><small class="text-muted">${z.width}×${z.height}</small>`;
            li.style.cursor = 'pointer';
            li.addEventListener('click', () => {
                const obj = canvas.getObjects('rect').find(o => o.zoneId === z.id);
                if (obj) {
                    canvas.setActiveObject(obj);
                    canvas.renderAll();
                    syncInspectorFromObject(obj);
                }
            });
            zoneListEl.appendChild(li);
        });
    }

    function clearInspector() {
        [zoneNameInput, zoneLeftInput, zoneTopInput, zoneWidthInput, zoneHeightInput].forEach(el => {
            el.value = '';
            el.disabled = true;
        });
        btnDeleteZone.disabled = true;
    }

    function syncInspectorFromObject(obj) {
        if (!obj || obj.type !== 'rect') return clearInspector();
        zoneNameInput.disabled = false;
        zoneLeftInput.disabled = false;
        zoneTopInput.disabled = false;
        zoneWidthInput.disabled = false;
        zoneHeightInput.disabled = false;
        btnDeleteZone.disabled = false;

        zoneNameInput.value = obj.zoneName || '';
        zoneLeftInput.value = Math.round(obj.left);
        zoneTopInput.value = Math.round(obj.top);
        zoneWidthInput.value = Math.round(obj.width * obj.scaleX);
        zoneHeightInput.value = Math.round(obj.height * obj.scaleY);
    }

    // Fabric Selection / Drag / Resize Events
    canvas.on('selection:created', (e) => syncInspectorFromObject(e.selected[0]));
    canvas.on('selection:updated', (e) => syncInspectorFromObject(e.selected[0]));
    canvas.on('selection:cleared', clearInspector);
    canvas.on('object:moving', (e) => syncInspectorFromObject(e.target));
    canvas.on('object:scaling', (e) => syncInspectorFromObject(e.target));
    canvas.on('object:modified', (e) => {
        syncInspectorFromObject(e.target);
        saveCurrentCanvasToState();
        renderZoneList();
    });

    // Manual Input Changes -> Update Canvas
    [zoneNameInput, zoneLeftInput, zoneTopInput, zoneWidthInput, zoneHeightInput].forEach(input => {
        input.addEventListener('input', () => {
            const obj = canvas.getActiveObject();
            if (!obj) return;
            if (input === zoneNameInput) obj.zoneName = zoneNameInput.value;
            if (input === zoneLeftInput) obj.set('left', parseInt(zoneLeftInput.value || 0, 10));
            if (input === zoneTopInput) obj.set('top', parseInt(zoneTopInput.value || 0, 10));
            if (input === zoneWidthInput) obj.set({ width: Math.max(10, parseInt(zoneWidthInput.value || 10, 10)), scaleX: 1 });
            if (input === zoneHeightInput) obj.set({ height: Math.max(10, parseInt(zoneHeightInput.value || 10, 10)), scaleY: 1 });
            obj.setCoords();
            canvas.renderAll();
            saveCurrentCanvasToState();
            renderZoneList();
        });
    });

    // Add Zone Button
    btnAddZone.addEventListener('click', () => {
        const newZone = {
            id: 'zone_' + Date.now(),
            name: 'Area ' + (zones[currentSide].length + 1),
            left: 250,
            top: 300,
            width: 200,
            height: 240
        };
        const rect = createFabricRect(newZone);
        canvas.add(rect);
        canvas.setActiveObject(rect);
        canvas.renderAll();
        saveCurrentCanvasToState();
        renderZoneList();
        syncInspectorFromObject(rect);
    });

    // Delete Zone Button
    btnDeleteZone.addEventListener('click', () => {
        const obj = canvas.getActiveObject();
        if (!obj) return;
        canvas.remove(obj);
        canvas.discardActiveObject();
        canvas.renderAll();
        saveCurrentCanvasToState();
        renderZoneList();
        clearInspector();
    });

    // Draw Rectangle with Mouse Toggle
    btnDrawMode.addEventListener('click', () => {
        isDrawMode = !isDrawMode;
        btnDrawMode.classList.toggle('btn-primary', isDrawMode);
        btnDrawMode.classList.toggle('btn-outline-primary', !isDrawMode);
        btnDrawMode.textContent = isDrawMode ? 'Drawing... (Click & Drag)' : 'Draw Area with Mouse';
        canvas.selection = !isDrawMode;
        canvas.defaultCursor = isDrawMode ? 'crosshair' : 'default';
    });
    
    canvas.on('mouse:down', (opt) => {
        if (!isDrawMode) return;

        isDrawing = true;

        const p = canvas.getScenePoint(opt.e);

        startX = p.x;
        startY = p.y;

        drawingRect = createFabricRect({
            id: 'zone_' + Date.now(),
            name: 'Area ' + (zones[currentSide].length + 1),
            left: startX,
            top: startY,
            width: 1,
            height: 1
        });

        canvas.add(drawingRect);
    });
    
    canvas.on('mouse:move', (opt) => {
        if (!isDrawing || !drawingRect) return;

        const p = canvas.getScenePoint(opt.e);

        drawingRect.set({
            left: Math.min(startX, p.x),
            top: Math.min(startY, p.y),
            width: Math.max(1, Math.abs(p.x - startX)),
            height: Math.max(1, Math.abs(p.y - startY))
        });

        drawingRect.setCoords();

        canvas.requestRenderAll();
    });


    canvas.on('mouse:up', () => {
        if (!isDrawing) return;
        isDrawing = false;
        if (drawingRect.width < 10 || drawingRect.height < 10) {
            canvas.remove(drawingRect);
        } else {
            drawingRect.setCoords();
            canvas.setActiveObject(drawingRect);
            saveCurrentCanvasToState();
            renderZoneList();
            syncInspectorFromObject(drawingRect);
        }
        drawingRect = null;
        isDrawMode = false;
        btnDrawMode.classList.remove('btn-primary');
        btnDrawMode.classList.add('btn-outline-primary');
        btnDrawMode.textContent = 'Draw Area with Mouse';
        canvas.selection = true;
        canvas.defaultCursor = 'default';
    });

    // Serialize JSON before form submit (POST)
    document.getElementById('painterProductForm').addEventListener('submit', () => {
        saveCurrentCanvasToState();
        document.getElementById('printAreasJson').value = JSON.stringify({
            canvas_width: CANVAS_W,
            canvas_height: CANVAS_H,
            front: zones.front,
            back: zones.back
        });
    });

    // Initial mode + canvas render
    const initialModeRestricted = $('input[name="print_area_mode"]:checked').val() === 'restricted';
    $('#printAreaPanel').css('opacity', initialModeRestricted ? '1' : '0.5');
    $('#btnDrawMode, #btnAddZone').prop('disabled', !initialModeRestricted);
    renderSide();
});