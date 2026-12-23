@extends('layouts.admin')

@section('title', 'Product Models')

@section('content')

<div class="page-header d-print-none mb-3">
    <div class="row align-items-center">
        <div class="col">
            <h2 class="page-title">Product Models</h2>
            <div class="text-secondary mt-1">
                Manage shared 3D models.
            </div>
        </div>

        <div class="col-auto ms-auto">
            <a href="{{ route('admin.models.create') }}"
               class="btn btn-primary">
                + Create Product Model
            </a>
        </div>
    </div>
</div>

@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<div class="card">
    <div class="table-responsive">
        <table class="table table-vcenter card-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>GLB Model</th>
                    <th>Status</th>
                    <th class="w-1">Actions</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($productModels as $productModel)
                    <tr>
                        <td>
                            <strong>{{ $productModel->name }}</strong>
                        </td>

                        <td>
                            @if ($productModel->model_path)
                                <span class="badge bg-green-lt">
                                    Uploaded
                                </span>
                            @else
                                <span class="badge bg-secondary-lt">
                                    Not uploaded
                                </span>
                            @endif
                        </td>

                        <td>
                            @if ($productModel->is_active)
                                <span class="badge bg-success">
                                    Active
                                </span>
                            @else
                                <span class="badge bg-secondary">
                                    Inactive
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="btn-list flex-nowrap">
                                <a
                                    href="{{ route('admin.models.show', $productModel) }}"
                                    class="btn btn-sm btn-outline-success"
                                >
                                    View 3D
                                </a>
                                <a
                                    href="{{ route('admin.models.edit', $productModel) }}"
                                    class="btn btn-sm btn-outline-primary"
                                >
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.models.destroy', $productModel) }}"
                                    method="POST"
                                    onsubmit="return confirm('Delete this model?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-sm btn-outline-danger"
                                    >
                                        Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center text-secondary">
                            No product models found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="card-footer">
        {{ $productModels->links() }}
    </div>
</div>

@endsection