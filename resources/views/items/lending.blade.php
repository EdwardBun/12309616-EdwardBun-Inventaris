@php
    use Illuminate\Support\Facades\Auth;
    use Carbon\Carbon;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Halaman Detail Lending</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>
<body>
    {{-- navbar --}}
    <nav class="navbar navbar-dark bg-primary px-4">
        <div class="d-flex align-items-center">
            <span class="navbar-brand mb-0 h5 d-flex">Halaman Detail Lending</span>
        </div>

        <div class="position-absolute top-50 start-50 translate-middle text-white h5 pb-1">
            Halo, {{ Auth::user()->name }}
        </div>

        <div class="d-flex align-items-end">
            <a href="/items" class="btn btn-success me-2">Back</a>
            <a href="/logout" class="btn btn-danger">Logout</a>
        </div>
    </nav>

    <div class="container mt-3">
        <h3 class="mb-4">Data Detail Lending</h3>

        <div class="row">
            @foreach($lendings as $lending)
                <div class="col-md-4 mb-4">
                    <div class="card shadow p-3">
                        @foreach($lending->details->where('item_id', $item->id) as $detail)
                            <h5 class="mb-1">{{ $item->name }}</h5>
                            <p class="mb-1">Total: {{ $detail->quantity }}</p>
                        @endforeach
                        <p class="mb-1">Nama: {{ $lending->name }}</p>
                        <p class="mb-1">Ket: {{ $lending->notes }}</p>
                        <p class="mb-1">Tanggal Pinjam: {{ Carbon::parse($lending->lending_date)->format('d-F-Y') }}</p>
                        <p class="mb-1">Tanggal Kembali: {{ $lending->return_date ? Carbon::parse($lending->return_date)->format('d-F-Y') : '-' }}</p>
                        <p class="mb-1">Dibuat oleh: {{ $lending->user->name ?? '-' }}</p>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</html>