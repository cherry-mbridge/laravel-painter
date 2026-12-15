<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Laravel Painter</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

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

                        <div class="col-auto ms-auto">
                            <form method="POST" action="{{ route('admin.logout') }}">
                                @csrf
                                <button type="submit" class="btn btn-primary">
                                    <i class="ti ti-logout"></i>
                                    Logout
                                </button>
                            </form>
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

</body>

</html>
