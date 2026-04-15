<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Buat Kategori</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>
<body class="vh-100 d-flex justify-content-center align-items-center">

    <div class="container">
        <div class="card shadow p-4 mx-auto" style="max-width: 600px;">
            <form action="/categories/{{ $category->id }}" method="POST">
                @csrf
                @method('PUT')

                <h3 class="mb-2">Buat Kategori</h3>

                <div class="mb-3">
                    <label for="name" class="form-label">Nama</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Nama Kategori" value="{{ $category->name }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Division</label>
                    <select name="division" class="form-select" required>
                        <option disabled selected hidden>Pilih Divisi</option>
                        <option value="Sarpras" {{ $category->division == 'Sarpras' ? 'selected' : '' }}>Sarpras</option>
                        <option value="Tefa" {{ $category->division == 'Tefa' ? 'selected' : '' }}>Tefa</option>
                        <option value="Tata Usaha" {{ $category->division == 'Tata Usaha' ? 'selected' : '' }}>Tata Usaha</option>
                        <option value="Teknisi" {{ $category->division == 'Teknisi' ? 'selected' : '' }}>Teknisi</option>
                    </select>
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="/categories" class="btn btn-secondary">Batal</a>
            </form>
        </div>
    </div>

</body>
</html>
