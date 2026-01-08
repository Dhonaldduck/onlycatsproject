<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>OnlyCats</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap 5 --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <script>
        document.querySelectorAll('.random-cat').forEach((img, index) => {
            img.src = `https://source.unsplash.com/400x400/?cat&sig=${Math.random() * 1000}`;
        });
    </script>

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #fff8ee;
        }
        .btn-orange {
            background-color: #d9772a;
            color: #fff;
            border-radius: 30px;
            padding: 10px 25px;
        }
        .btn-orange:hover {
            background-color: #bf6624;
            color: #fff;
        }
        .text-orange {
            color: #d9772a;
        }
        .navbar {
            background-color: #ffffff;
            box-shadow: 0 2px 10px rgba(0,0,0,.05);
        }
        .card {
            border-radius: 16px;
            box-shadow: 0 8px 20px rgba(0,0,0,.06);
            border: none;
        }
        html {
            scroll-behavior: smooth;
        }
        section {
            scroll-margin-top: 100px; /* offset navbar */
        }

        .section-about {
            background-color: #fff8ee;
        }

        .about-badge {
            background-color: #d9772a;
            color: #fff;
            border-radius: 16px;
            padding: 18px 22px;
            position: absolute;
            bottom: 20px;
            left: 20px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,.15);
        }

        .about-pill {
            background: #fff;
            padding: 10px 18px;
            border-radius: 30px;
            box-shadow: 0 4px 12px rgba(0,0,0,.08);
            font-weight: 500;
        }

        .section-contact {
            background-color: #fff;
        }

        .contact-card {
            border-radius: 18px;
            box-shadow: 0 10px 25px rgba(0,0,0,.08);
            border: none;
        }

        .contact-info-card {
            border-radius: 18px;
            box-shadow: 0 8px 20px rgba(0,0,0,.08);
            border: none;
        }

        .contact-icon {
            font-size: 1.5rem;
            color: #d9772a;
        }

        /* =========================
            IMAGE UNIFORM FIX
        ========================= */
        .img-cover {
            width: 100%;
            height: 250px;          /* tinggi seragam */
            object-fit: cover;      /* crop tanpa gepeng */
            border-radius: 16px;
        }

    </style>
</head>
<body>

{{-- NAVBAR --}}
<nav class="navbar navbar-expand-lg px-5 py-3">
    <a class="navbar-brand fw-bold text-orange fs-4" href="/">OnlyCats</a>

    <div class="collapse navbar-collapse justify-content-end">
        <ul class="navbar-nav gap-3 align-items-center">
            <li class="nav-item"><a class="nav-link" href="#home">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
            <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
            <li class="nav-item"><a class="nav-link" href="#cats">Cats</a></li>
            <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>

            <li class="nav-item">
                <a class="btn btn-outline-dark rounded-pill px-4" href="/login">Login</a>
            </li>
            <li class="nav-item">
                <a class="btn btn-orange" href="/register">Register</a>
            </li>
        </ul>
    </div>
</nav>

{{-- CONTENT --}}
<main class="py-5">
    @yield('content')
</main>

{{-- FOOTER --}}
<footer class="text-center text-muted py-4">
    © {{ date('Y') }} <span class="text-orange">OnlyCats</span>. Saving lives, one cat at a time.
</footer>

</body>
</html>
