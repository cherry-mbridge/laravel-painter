<?php

namespace App\Http\Controllers\Painter;

use App\Http\Controllers\Controller;
use App\Models\PainterProduct;
use App\Models\ProductModel;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PainterController extends Controller
{
    public function show(string $productCode): View
    {
        // $painterProduct = PainterProduct::with('productModel')
        //     ->where('product_code', $productCode)
        //     ->where('is_active', true)
        //     ->firstOrFail();

        // $productModel = $painterProduct->productModel;

        // abort_unless(
        //     $productModel && $productModel->is_active,
        //     404
        // );

        // abort_unless(
        //     $productModel->model_path &&
        //     Storage::disk('public')->exists($productModel->model_path),
        //     404
        // );
        // return view('painter.editor', [
        //     'painterProduct' => $painterProduct,
        //     'productModel' => $productModel,
        //     'printAreas' => $productModel->print_areas ?? [],
        //     'printAreaMode' => $productModel->print_area_mode,
        // ]);
        $painterProduct = PainterProduct::with('productModel')
            ->where('product_code', $productCode)
            ->where('is_active', true)
            ->firstOrFail();

        return view('painter.editor', [
            'painterProduct' => $painterProduct,
        ]);
    }
}
