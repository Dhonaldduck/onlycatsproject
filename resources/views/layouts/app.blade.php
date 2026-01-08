<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>OnlyCats</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- Google Font --}}
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- OnlyCats Theme --}}
    <link href="{{ asset('css/onlycats.css') }}" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">OnlyCats</a>

        <div class="collapse navbar-collapse">
            <ul class="navbar-nav ms-auto align-items-center">

                {{-- ================= GUEST ================= --}}
                @guest
                    <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Services</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Cats</a></li>
                    <li class="nav-item"><a class="nav-link" href="#">Contact</a></li>

                    <li class="nav-item ms-3">
                        <a class="btn btn-outline-orange" href="{{ route('login') }}">Login</a>
                    </li>
                    <li class="nav-item ms-2">
                        <a class="btn btn-orange" href="{{ route('register') }}">Register</a>
                    </li>
                @endguest

                {{-- ================= AUTH ================= --}}
                @auth

                    {{-- USER (Volunteer & Adopter) --}}
                    @if(auth()->user()->isUser())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('user.dashboard') }}">
                                Dashboard
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('user.rescue.index') }}">
                                Rescue
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('user.adoption.index') }}">
                                Adopt
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('user.adoption.my') }}">
                                My Adoption
                            </a>
                        </li>
                    @endif

                    {{-- CLINIC --}}
                    @if(auth()->user()->isClinic())
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('clinic.dashboard') }}">
                                Dashboard
                            </a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('clinic.medical.index') }}">
                                Medical Records
                            </a>
                        </li>
                    @endif

                    {{-- ADMIN --}}
                    @if(auth()->user()->isAdmin())
    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.dashboard') }}">
            Dashboard
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.rescues.index') }}">
            Rescue Requests
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('admin.adoptions.index') }}">
            Adoption Requests
        </a>
    </li>
@endif




                    {{-- LOGOUT --}}
                    <li class="nav-item ms-3">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-outline-orange">
                                Logout
                            </button>
                        </form>
                    </li>

                @endauth

            </ul>
        </div>
    </div>
</nav>

<main class="py-5">
    <div class="container">
        @yield('content')
    </div>
</main>

</body>
</html>
