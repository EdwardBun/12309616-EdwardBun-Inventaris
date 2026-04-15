<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Halaman Inventaris</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
    <style>
        body {
            background-color: #222222;
            color: #fff;
        }

        .hero {
            height:90vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
        }

        .card {
            background-color: #1e1e1e;
            color: white;
            border: none;
            transition: 0.3s;
        }

        .card:hover {
            transform: scale(1.05);
        }

        footer {
            background-color: #111111;
            color: #aaa;
            text-align: center;
            padding: 15px;
            margin-top: 40px;
        }
    </style>
</head>
<body>
    {{-- navbar --}}
    <nav class="navbar navbar-dark bg-primary px-4">
        <a class="navbar-brand mb-0 h5" href="#">Halaman Inventaris</a>
        <a href="/login" class="btn btn-success">Login</a>
    </nav>

    {{-- hero --}}
    <div class="hero">
        <h1 class="fw-bold">Halaman Inventaris Sedeharna</h1>
        <p>Halaman ini diperuntukkan untuk mengelola inventaris dengan cepat dan mudah.</p>
        <img src="{{asset ('image/inventaris.png')}}" class="card-img-center" alt="...">
    </div>
    
    {{-- cards --}}
    <div class="container mt-5">
        <div class="row g-4">

            <div class="col-md-3 col-lg-4">
                <div class="card">
                    <img src="{{asset ('image/inventaris.png')}}" class="card-img-top" alt="..." style="height: 170px; object-fit: contain;">
                    <div class="card-body">
                        <h5 class="card-title">Card title</h5>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-lg-4">
                <div class="card">
                    <img src="{{asset ('image/inventaris.png')}}" class="card-img-top" alt="..." style="height: 170px; object-fit: contain;">
                    <div class="card-body">
                        <h5 class="card-title">Card title</h5>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                    </div>
                </div>
            </div>

            <div class="col-md-3 col-lg-4">
                <div class="card">
                    <img src="{{asset ('image/inventaris.png')}}" class="card-img-top" alt="..." style="height: 170px; object-fit: contain;">
                    <div class="card-body">
                        <h5 class="card-title">Card title</h5>
                        <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card's content.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <p class="text-center mt-4">Copyright &copy; 2023</p>
    </footer>
</body>
</html>