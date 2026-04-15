<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Tambah Akun</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>
<body class="vh-100 d-flex justify-content-center align-items-center">

    <div class="container">
        <div class="card shadow p-4 mx-auto" style="max-width: 600px;">
            <form action="/admin" method="POST">
                @csrf

                <input type="hidden" name="from" value="{{ request('from') }}">

                <h3 class="mb-2 text-center">Tambah Akun</h3>

                <div class="mb-3">
                    <label for="name" class="form-label">Name</label>
                    <input type="text" class="form-control" name="name" placeholder="Nama" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" name="email" placeholder="Email" required>
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Role</label>
                    <select name="role" class="form-select" required>
                        <option value="" disabled selected hidden>Pilih Role</option>
                        <option value="admin">Admin</option>
                        <option value="staff">Staff</option>
                    </select>
                </div>

                <div>
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a href="{{ request('from') == 'staff' ? '/admin/staff' : '/admin/admin' }}" class="btn btn-secondary">
                        Back
                    </a>
                </div>
            </form>
        </div>
    </div>

</body>
</html>