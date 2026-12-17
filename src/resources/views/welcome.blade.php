@extends('layouts.admin')
@section('title', '管理者管理')
@section('content')
    <div class="page">
        <div class="page-wrapper">
            <div class="container-xl">
                <div class="page-header d-print-none">
                    <div class="row align-items-center">
                        <div class="col">
                            <h2 class="page-title">
                                Laravel Painter Dashboard
                            </h2>
                        </div>
                    </div>
                </div>
                <div class="row row-cards">
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h3>Products</h3>
                                <h1>120</h1>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-body">
                                <h3>Designs</h3>
                                <h1>350</h1>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection
