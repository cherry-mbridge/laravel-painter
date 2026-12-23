@extends('layouts.admin')

@section('title', 'Painter Products')

@section('content')

<div class="page-header mb-3">
    <div class="row align-items-center">
        <div class="col">
            <h2 class="page-title">Painter Products</h2>
        </div>

        <div class="col-auto">
            <a href="{{ route('admin.painter-products.create') }}"
               class="btn btn-primary">
                Add Product
            </a>
        </div>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    <th>Product Code</th>
                    <th>Name</th>
                    <th>3D Model</th>
                    <th>Print Zones</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>

            <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td>{{ $product->product_code }}</td>
                        <td>{{ $product->name }}</td>
                        <td>{{ $product->productModel?->name }}</td>

                        <td>
                            @foreach ($product->design_zones ?? [] as $side => $zones)
                                <div>
                                    <strong>{{ ucfirst($side) }}:</strong>
                                    {{ collect($zones)->map(
                                        fn ($zone) => config("painter.zones.$side.$zone", $zone)
                                    )->join(', ') }}
                                </div>
                            @endforeach
                        </td>

                        <td>
                            @if ($product->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-secondary">Inactive</span>
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('admin.painter-products.edit', $product) }}"
                               class="btn btn-sm btn-outline-primary">
                                Edit
                            </a>

                            <form action="{{ route('admin.painter-products.destroy', $product) }}"
                                  method="POST"
                                  class="d-inline">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                        onclick="return confirm('Delete this product?')">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">
                            No products found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer">
        {{ $products->links() }}
    </div>
</div>

@endsection
