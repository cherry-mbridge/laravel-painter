<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PainterProduct;
use App\Models\ProductModel;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class PainterProductController extends Controller
{
    public function index(): View
    {
        $products = PainterProduct::with('productModel')
            ->latest()
            ->paginate(10);

        return view('painter-products.index', compact('products'));
    }

    public function create(): View
    {
        $productModels = ProductModel::where('is_active', true)
            ->orderBy('name')
            ->get();

        return view(
            'painter-products.create',
            compact('productModels')
        );
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_model_id' => [
                'required',
                'exists:product_models,id',
            ],
            'product_code' => [
                'required',
                'string',
                'max:255',
                'unique:painter_products,product_code',
            ],
            'name' => ['required', 'string', 'max:255'],
            // 'design_zones' => ['required', 'array'],
            // 'design_zones.front' => ['nullable', 'array'],
            // 'design_zones.back' => ['nullable', 'array'],
            // 'design_zones.front.*' => [
            //     'required',
            //     Rule::in(array_keys(config('painter.zones.front'))),
            // ],
            // 'design_zones.back.*' => [
            //     'required',
            //     Rule::in(array_keys(config('painter.zones.back'))),
            // ],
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
        ]);

        // $zones = collect(['front', 'back'])
        //     ->mapWithKeys(fn ($side) => [
        //         $side => array_values(
        //             array_unique($validated['design_zones'][$side] ?? [])
        //         ),
        //     ])
        //     ->filter(fn ($items) => count($items) > 0)
        //     ->all();

        // if (empty($zones)) {
        //     return back()
        //         ->withErrors(['design_zones' => 'Select at least one print position.'])
        //         ->withInput();
        // }

        $painterProduct = new PainterProduct([
            'product_model_id' => $validated['product_model_id'],
            'product_code' => $validated['product_code'],
            'name' => $validated['name'],
            'print_area_mode' => $validated['print_area_mode'],
            'print_areas' => json_decode(
                $validated['print_areas'] ?? '{}',
                true
            ) ?? [],
            'is_active' => $request->boolean('is_active'),
        ]);

        if ($request->hasFile('front_image')) {
            $painterProduct->front_image_path = $request
                ->file('front_image')
                ->store('templates', 'public');
        }

        // Upload Back image.
        if ($request->hasFile('back_image')) {
            $painterProduct->back_image_path = $request
                ->file('back_image')
                ->store('templates', 'public');
        }
        $painterProduct->save();

        // PainterProduct::create([
        //     'product_model_id' => $validated['product_model_id'],
        //     'product_code' => $validated['product_code'],
        //     'name' => $validated['name'],
        //     'print_area_mode' => $validated['print_area_mode'],
        //     'print_areas' => json_decode(
        //         $validated['print_areas'] ?? '{}',
        //         true
        //     ) ?? [],
        //     'is_active' => $request->boolean('is_active'),
        // ]);

        return redirect()
            ->route('admin.painter-products.index')
            ->with('success', 'Painter Product created successfully.');
    }

    public function edit(PainterProduct $painterProduct): View
    {
        $productModels = ProductModel::where('is_active', true)
            ->orWhere('id', $painterProduct->product_model_id)
            ->orderBy('name')
            ->get();

        return view('painter-products.edit', compact(
            'painterProduct',
            'productModels'
        ));
    }

    public function update(
        Request $request,
        PainterProduct $painterProduct
    ): RedirectResponse {
        $validated = $request->validate([
            'product_model_id' => [
                'required',
                'exists:product_models,id',
            ],
            'product_code' => [
                'required',
                'string',
                'max:255',
                Rule::unique('painter_products', 'product_code')
                    ->ignore($painterProduct->id),
            ],
            'name' => ['required', 'string', 'max:255'],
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
        ]);

        $oldFiles = [];

        $painterProduct->name = $validated['name'];
        $painterProduct->is_active = $request->boolean('is_active');

        $painterProduct->print_area_mode = $validated['print_area_mode'];

        $painterProduct->print_areas = json_decode(
            $validated['print_areas'] ?? '{}',
            true
        ) ?? [];

        // Upload Front image.
        if ($request->hasFile('front_image')) {
            if ($painterProduct->front_image_path) {
                $oldFiles[] = $painterProduct->front_image_path;
            }

            $painterProduct->front_image_path = $request
                ->file('front_image')
                ->store('templates', 'public');
        }

        // Upload Back image.
        if ($request->hasFile('back_image')) {
            if ($painterProduct->back_image_path) {
                $oldFiles[] = $painterProduct->back_image_path;
            }

            $painterProduct->back_image_path = $request
                ->file('back_image')
                ->store('templates', 'public');
        }

        $painterProduct->save();

        // Delete old images after successful save.
        foreach ($oldFiles as $file) {
            Storage::disk('public')->delete($file);
        }

        return redirect()
            ->route('admin.painter-products.index')
            ->with('success', 'Painter Product updated successfully.');
    }

    public function destroy(
        PainterProduct $painterProduct
    ): RedirectResponse {
        $painterProduct->delete();

        return redirect()
            ->route('admin.painter-products.index')
            ->with('success', 'Painter Product deleted successfully.');
    }
}
