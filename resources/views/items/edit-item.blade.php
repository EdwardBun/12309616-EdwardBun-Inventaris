<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Edit Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>
<body class="vh-100 d-flex justify-content-center align-items-center">

    <div class="container">
        <div class="card shadow p-4 mx-auto" style="max-width: 600px;">
            <form action="/items/{{ $items->id }}" method="POST">
                @csrf
                @method('PUT')

                <h3 class="mb-2">Edit Barang</h3>

                @if(session('error'))
                    <div class="alert alert-danger">
                        {{ session('error') }}
                    </div>
                @endif

                <div class="mb-3">
                    <label for="name" class="form-label">Nama</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Nama Barang" value="{{ $items->name }}" required>
                </div>

                <div class="mb-3">
                    <label for="category" class="form-label">Kategori</label>
                    <select class="form-select" id="category" name="category_id" required>
                        <option value="" disabled selected hidden>Pilih Kategori</option>

                        <@foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ $items->category->id ? 'selected' : ''}}>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="total" class="form-label">Total</label>
                    <input type="number" class="form-control" name="total" placeholder="Total" value="{{ $items->total }}" required>
                </div>

                <div class="mb-3">
                    <label for="repair" class="form-label">Repair (currently: {{ $items->repair }})</label>
                    <input type="number" class="form-control" name="repair" placeholder="Kosongkan jika tidak ada yang rusak">
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="/items" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>

</body>
</html>
