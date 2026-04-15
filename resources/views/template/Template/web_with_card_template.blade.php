<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Template Halaman Awal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>
<body>
    {{-- navbar --}}
    <nav class="navbar navbar-dark bg-primary px-4">
        <div class="d-flex align-items-center">
            <button class="btn btn-light btn-sm me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar">
                ☰
            </button>

            <span class="navbar-brand mb-0 h5 d-flex">Halaman Awal</span>
        </div>

        <div class="position-absolute top-50 start-50 translate-middle text-white h5 pb-1">
            Halo
        </div>

        <div class="d-flex align-items-end">
            <a href="/" class="btn btn-danger">Logout</a>
        </div>
    </nav>

    {{-- Isi sidebar --}}
    <div class="offcanvas offcanvas-start" tabindex="-1" id="sidebar">
        <div class="offcanvas-header">
            <h5 class="offcanvas-title">Menu</h5>
            <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
        </div>

        <div class="offcanvas-body">
            <ul class="list-group">

                <a href="/" class="list-group-item list-group-item-action">
                    🏠 Halaman Awal Admin
                </a>

                <a href="/" class="list-group-item list-group-item-action">
                    📂 Halaman Kategori
                </a>

                <a href="/" class="list-group-item list-group-item-action">
                    📦 Halaman Barang
                </a>

                <a href="/" class="list-group-item list-group-item-action">
                    👤 Halaman User (Admin)
                </a>

                <a href="/" class="list-group-item list-group-item-action">
                    👤 Halaman User (Operator/Staff)
                </a>

            </ul>
        </div>
    </div>

    <div class="container mt-3">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card shadow p-3">
                </div>
            </div>
        </div>

    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</html>