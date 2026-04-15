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
    <title>Halaman Lending</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>
<body>
    {{-- navbar --}}
    <input type="hidden" id="client-date" name="client_date">

    <nav class="navbar navbar-dark bg-primary px-4">
        <div class="d-flex align-items-center">
            <button class="btn btn-light btn-sm me-2" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar">
                ☰
            </button>

            <span class="navbar-brand mb-0 h5 d-flex">Halaman Lending</span>
        </div>

        <div class="position-absolute top-50 start-50 translate-middle text-white h5 pb-1">
            Halo, {{ Auth::user()->name }}
        </div>

        <div class="d-flex align-items-end">
            <a href="/lendings/create" class="btn btn-success me-2">Tambah Lending</a>
            <div class="dropdown me-2">
                <button class="btn btn-info dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    Excel
                </button>

                <ul class="dropdown-menu">
                    <li>
                        <a class="dropdown-item" href="/lendings/export?range=today">
                            Hari Ini
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="/lendings/export?range=week">
                            1 Minggu
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="/lendings/export?range=month">
                            1 Bulan
                        </a>
                    </li>
                </ul>
            </div>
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

                <a href="/staff" class="list-group-item list-group-item-action">
                    🏠 Halaman Awal Staff
                </a>

                <a href="/lendings" class="list-group-item list-group-item-action">
                    🤝 Halaman Lending
                </a>

                <a href="/lendings/items" class="list-group-item list-group-item-action">
                    📦 Halaman Barang
                </a>

                <a href="/staff/users" class="list-group-item list-group-item-action">
                    👤 Halaman User 
                </a>

            </ul>
        </div>
    </div>

    <div class="container mt-3">
        {{-- Notif sukses --}}
        @if(session('success'))
            <div class="alert alert-success text-center">
                {{ session('success') }}
            </div>
        @endif

        <div class="d-flex justify-content-between align-items-center mb-3">

            <h3 class="mb-0 ms-3">Data Lending</h3>

            <form method="GET" action="" class="d-flex gap-2">
                <input type="text"
                    name="search"
                    class="form-control form-control-sm"
                    placeholder="Cari nama item..."
                    value="{{ request('search') }}">

                <select name="sort" class="form-select form-select-sm" onchange="this.form.submit()">
                    <option value="desc" {{ $sort == 'desc' ? 'selected' : '' }}>
                        Terbaru
                    </option>
                    <option value="asc" {{ $sort == 'asc' ? 'selected' : '' }}>
                        Terlama
                    </option>
                </select>

                <button class="btn btn-primary btn-sm" type="submit">
                    Cari
                </button>
            </form>

        </div>

        <div class="row">
            @foreach($lendings as $lending)
                <div class="col-md-4 mb-4">
                    <div class="card shadow p-3">
                        @foreach($lending->details as $detail)
                            <h5 class="mb-1">{{ $detail->item->name }}</h5>
                            <p class="mb-1">Total: {{ $detail->quantity }}</p>
                        @endforeach
                        <p class="mb-1">Nama Peminjam : {{ $lending->borrower_name }}</p>
                        <p class="mb-1">Ket : {{ $lending->notes }}</p>
                        <p class="mb-1">Tanggal Pinjam : {{ Carbon::parse($lending->lending_date)->format('d-F-Y') }}</p>
                        <p class="mb-1">Tanggal Kembali : {{ $lending->return_date ? Carbon::parse($lending->return_date)->format('d-F-Y') : 'Belum Dikembalikan' }} </p>
                        <p class="mb-1">Dibuat oleh : {{ $lending->user->name }}</p>
                        <div class="d-flex mt-2">
                            @if(!$lending->return_date)
                                <button class="btn btn-success me-2" data-bs-toggle="modal" data-bs-target="#returnModal{{ $lending->id }}">
                                    Return
                                </button>
                            @endif
                            @if($lending->return_date)
                                <button class="btn btn-info me-2"
                                    data-bs-toggle="modal"
                                    data-bs-target="#detailModal{{ $lending->id }}">
                                    Detail
                                </button>
                            @endif
                            @include('lendings.modal_return')
                            @include('lendings.modal_detail')
                            <button class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal{{ $lending->id }}">Delete</button>
                        </div>
                    </div>
                </div>
            @include('lendings.modal_delete')
            @endforeach
        </div>

    </div>
</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</html>

<script src="https://cdn.jsdelivr.net/npm/signature_pad@4.0.0/dist/signature_pad.umd.min.js"></script>

<script>
let signaturePads = {};

function resizeCanvas(canvas) {
    const ratio = Math.max(window.devicePixelRatio || 1, 1);
    canvas.width = canvas.offsetWidth * ratio;
    canvas.height = canvas.offsetHeight * ratio;
    canvas.getContext("2d").scale(ratio, ratio);
}

document.querySelectorAll('.modal').forEach(modal => {
    modal.addEventListener('shown.bs.modal', function () {

        let canvas = modal.querySelector('canvas');
        if (!canvas) return;

        let id = modal.id.replace('returnModal', '');

        resizeCanvas(canvas);

        if (signaturePads[id]) {
            signaturePads[id].off();
        }

        signaturePads[id] = new SignaturePad(canvas);


        let form = canvas.closest('form');

        form.onsubmit = function () {
            if (signaturePads[id].isEmpty()) {
                alert('Tanda tangan wajib diisi!');
                return false;
            }

            document.getElementById('signature-input-' + id).value =
                signaturePads[id].toDataURL();

            return true;
        };
    });
});

document.getElementById('client-date').value =
    new Date().toISOString().split('T')[0];

</script>

