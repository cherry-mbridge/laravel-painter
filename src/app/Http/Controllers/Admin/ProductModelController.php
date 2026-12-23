<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ProductModel;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;

class ProductModelController extends Controller
{
    /**
     * Display all product models.
     */
    public function index(): View
    {
        $productModels = ProductModel::latest()->paginate(10);

        return view('models.index', compact('productModels'));
    }

    public function show(ProductModel $model): View
    {
        $modelFileExists = $model->model_path
            && Storage::disk('public')->exists($model->model_path);

        return view('models.show', compact(
            'model',
            'modelFileExists'
        ));
    }

    /**
     * Show create form.
     */
    public function create(): View
    {
        return view('models.create');
    }

    /**
     * Store a new product model.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'model_file' => ['nullable', 'file', 'mimes:glb', 'max:51200'],
            // 'front_image' => [
            //     'nullable',
            //     'image',
            //     'mimes:png,jpg,jpeg,webp',
            //     'max:5120',
            // ],

            // 'back_image' => [
            //     'nullable',
            //     'image',
            //     'mimes:png,jpg,jpeg,webp',
            //     'max:5120',
            // ],

            // 'print_area_mode' => [
            //     'required',
            //     'in:restricted,free',
            // ],

            // 'print_areas' => [
            //     'nullable',
            //     'json',
            // ],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $productModel = new ProductModel([
            'name' => $validated['name'],
            // 'print_area_mode' => $validated['print_area_mode'],
            // 'print_areas' => json_decode(
            //     $validated['print_areas'] ?? '{}',
            //     true
            // ) ?? [],
            'is_active' => $request->boolean('is_active'),
        ]);

        if ($request->hasFile('model_file')) {
            $productModel->model_path = $request
                ->file('model_file')
                ->store('models', 'public');
        }

        if ($request->hasFile('front_image')) {
            $productModel->front_image_path = $request
                ->file('front_image')
                ->store('templates', 'public');
        }

        // Upload Back image.
        if ($request->hasFile('back_image')) {
            $productModel->back_image_path = $request
                ->file('back_image')
                ->store('templates', 'public');
        }

        $productModel->save();

        return redirect()
            ->route('admin.models.index')
            ->with('success', 'Product Model created successfully.');
    }

    /**
     * Show edit form.
     */
    public function edit(ProductModel $model): View
    {
        return view('models.edit', compact('model'));
    }

    /**
     * Update product model.
     */
    public function update(Request $request, ProductModel $model): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'model_file' => ['nullable', 'file', 'mimes:glb', 'max:51200'],
            'front_image' => [
                'nullable',
                'image',
                'mimes:png,jpg,jpeg,webp',
                'max:5120',
            ],

            'back_image' => [
                'nullable',
                'image',
                'mimes:png,jpg,jpeg,webp',
                'max:5120',
            ],

            'print_area_mode' => [
                'required',
                'in:restricted,free',
            ],

            'print_areas' => [
                'nullable',
                'json',
            ],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $oldFiles = [];

        $model->name = $validated['name'];
        $model->is_active = $request->boolean('is_active');

        $model->print_area_mode = $validated['print_area_mode'];

        $model->print_areas = json_decode(
            $validated['print_areas'] ?? '{}',
            true
        ) ?? [];

        if ($request->hasFile('model_file')) {
            $oldPath = $model->model_path;

            $newPath = $request
                ->file('model_file')
                ->store('models', 'public');

            $model->model_path = $newPath;

            if ($oldPath) {
                Storage::disk('public')->delete($oldPath);
            }
        }

        // Upload Front image.
        if ($request->hasFile('front_image')) {
            if ($model->front_image_path) {
                $oldFiles[] = $model->front_image_path;
            }

            $model->front_image_path = $request
                ->file('front_image')
                ->store('templates', 'public');
        }

        // Upload Back image.
        if ($request->hasFile('back_image')) {
            if ($model->back_image_path) {
                $oldFiles[] = $model->back_image_path;
            }

            $model->back_image_path = $request
                ->file('back_image')
                ->store('templates', 'public');
        }

        $model->save();

        // Delete old images after successful save.
        foreach ($oldFiles as $file) {
            Storage::disk('public')->delete($file);
        }

        return redirect()
            ->route('admin.models.index')
            ->with('success', 'Product Model updated successfully.');
    }

    /**
     * Delete product model.
     */
    public function destroy(ProductModel $model): RedirectResponse
    {
        if ($model->painterProducts()->exists()) {
            return redirect()
                ->route('admin.models.index')
                ->with('error', 'This model is being used by Painter Products.');
        }

        if ($model->model_path) {
            Storage::disk('public')->delete($model->model_path);
        }

        $model->delete();

        return redirect()
            ->route('admin.models.index')
            ->with('success', 'Product Model deleted successfully.');
    }
}
