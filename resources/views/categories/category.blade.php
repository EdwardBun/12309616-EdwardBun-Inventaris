@php
    use Illuminate\Support\Facades\Auth;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Halaman Awal Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>
<body>
    {{-- navbar --}}
    <nav class="navbar navbar-dark bg-primary px-4">
        <div class="d-flex align-items-center">
            <button class="btn btn-light btn-sm me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar">
                ☰
            </button>

            <span class="navbar-brand mb-0 h5 d-flex">Halaman Awal Admin</span>
        </div>

        <div class="position-absolute top-50 start-50 translate-middle text-white h5 pb-1">
            Halo, {{ Auth::user()->name }}!
        </div>

        <div class="d-flex align-items-end">
            <a href="/categories/create" class="btn btn-success me-2">Tambah Kategori</a>
            <a href="/logout" class="btn btn-danger">Logout</a>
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

                <a href="/admin" class="list-group-item list-group-item-action">
                    🏠 Halaman Awal Admin
                </a>

                <a href="/categories" class="list-group-item list-group-item-action">
                    📂 Halaman Kategori
                </a>

                <a href="/items" class="list-group-item list-group-item-action">
                    📦 Halaman Barang
                </a>

                <a href="/admin/admin?from=admin" class="list-group-item list-group-item-action">
                    👤 Halaman User (Admin)
                </a>

                <a href="/admin/staff?from=staff" class="list-group-item list-group-item-action">
                    👤 Halaman User (Operator/Staff)
                </a>

            </ul>
        </div>
    </div>

    <div class="container mt-3">
        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <h3 class="mb-4">Data Kategori</h3>

        <div class="row">
            @foreach($categories as $category)
                <div class="col-md-4 mb-4">
                    <div class="card shadow p-3">
                        <h5>{{ $category->name }}</h5>
                        <p class="mb-1">Divisi: {{ $category->division }}</p>
                        <p class="mb-1">Total Item: {{ $category->items_count }}</p>
                        <div class="d-flex mt-2">
                            <a href="/categories/{{ $category->id }}/edit" class="btn btn-primary me-2">Edit</a>
                            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $category->id }}">Delete</button>
                        </div>
                    </div>
                </div>
                @include('categories.modal_delete')
            @endforeach
        </div>
    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</html>