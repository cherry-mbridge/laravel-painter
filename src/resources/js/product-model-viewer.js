
import * as THREE from 'three';
import { GLTFLoader } from 'three/addons/loaders/GLTFLoader.js';
import { OrbitControls } from 'three/addons/controls/OrbitControls.js';

const container = document.querySelector('#product-model-viewer');

if (container) {
    const modelUrl = container.dataset.modelUrl;

    const scene = new THREE.Scene();
    scene.background = new THREE.Color(0xf1f5f9);

    const camera = new THREE.PerspectiveCamera(
        45,
        container.clientWidth / container.clientHeight,
        0.1,
        1000
    );

    camera.position.set(0, 1, 4);

    const renderer = new THREE.WebGLRenderer({
        antialias: true,
        alpha: false,
    });

    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.setSize(container.clientWidth, container.clientHeight);
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.shadowMap.enabled = true;

    container.appendChild(renderer.domElement);

    // Lighting
    const ambientLight = new THREE.AmbientLight(0xffffff, 2);
    scene.add(ambientLight);

    const directionalLight = new THREE.DirectionalLight(0xffffff, 3);
    directionalLight.position.set(3, 5, 5);
    directionalLight.castShadow = true;
    scene.add(directionalLight);

    // Orbit controls
    const controls = new OrbitControls(camera, renderer.domElement);

    controls.enableDamping = true;
    controls.dampingFactor = 0.05;
    controls.minDistance = 1;
    controls.maxDistance = 10;

    // Grid helper
    const grid = new THREE.GridHelper(10, 10, 0x94a3b8, 0xdbe3ed);
    grid.position.y = -0.01;
    scene.add(grid);

    // Load GLB model
    const loader = new GLTFLoader();

    loader.load(
        modelUrl,
        (gltf) => {
            const model = gltf.scene;

            model.traverse((child) => {
                if (child.isMesh) {
                    child.castShadow = true;
                    child.receiveShadow = true;
                }
            });

            scene.add(model);

            // Calculate model size and center
            const box = new THREE.Box3().setFromObject(model);
            const size = box.getSize(new THREE.Vector3());
            const center = box.getCenter(new THREE.Vector3());

            // Center model
            model.position.sub(center);

            // Fit camera to model
            const maxDimension = Math.max(size.x, size.y, size.z);
            const distance = maxDimension / (
                2 * Math.tan(THREE.MathUtils.degToRad(camera.fov / 2))
            );

            camera.position.set(
                0,
                maxDimension * 0.2,
                distance * 1.8
            );

            camera.near = Math.max(maxDimension / 100, 0.01);
            camera.far = maxDimension * 100;
            camera.updateProjectionMatrix();

            controls.target.set(0, 0, 0);
            controls.update();

            container.classList.add('model-loaded');
        },
        undefined,
        (error) => {
            console.error('Failed to load GLB model:', error);

            container.querySelector('.viewer-loading').textContent =
                'Unable to load 3D model. Please check the GLB file.';
        }
    );

    // Responsive resize
    const resizeObserver = new ResizeObserver(() => {
        const width = container.clientWidth;
        const height = container.clientHeight;

        if (!width || !height) return;

        camera.aspect = width / height;
        camera.updateProjectionMatrix();

        renderer.setSize(width, height);
    });

    resizeObserver.observe(container);

    // Render loop
    renderer.setAnimationLoop(() => {
        controls.update();
        renderer.render(scene, camera);
    });
}
