<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Perpustakaan</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootswatch@5.3.3/dist/lux/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand" href="{{ route('buku.index') }}">Perpustakaan</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="menu">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('buku.index') ? 'active' : '' }}" href="{{ route('buku.index') }}">Daftar Buku</a>
                    </li>

                    @if (Auth::check() && Auth::user()->level == 'admin')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('buku.create') ? 'active' : '' }}" href="{{ route('buku.create') }}">Tambah Buku</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('users.*') ? 'active' : '' }}" href="{{ route('users.index') }}">Users</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ (request()->is('gallery')) ? 'active' : '' }}" href="{{route('gallery.index') }}">Gallery</a>
                    </li>
                    @endif
                </ul>

                {{-- Tugas 4: badge jumlah notifikasi belum dibaca + tombol tandai dibaca (khusus admin) --}}
                @auth
                @if (Auth::user()->level == 'admin')
                @php $belumDibaca = Auth::user()->unreadNotifications->count(); @endphp
                <div class="d-flex align-items-center gap-2 me-3">
                    <span class="position-relative text-white">
                        Notifikasi
                        @if ($belumDibaca > 0)
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                            {{ $belumDibaca }}
                        </span>
                        @endif
                    </span>

                    @if ($belumDibaca > 0)
                    <form action="{{ route('notifikasi.baca') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-light">Tandai semua dibaca</button>
                    </form>
                    @endif
                </div>
                @endif
                @endauth

                @auth
                <div class="dropdown">
                    <a class="btn btn-light dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        @if (Auth::user()->avatar)
                        <img src="{{ Auth::user()->avatar }}" class="rounded-circle me-1" width="22" height="22"
                            alt="avatar" referrerpolicy="no-referrer">
                        @endif
                        {{ Auth::user()->name }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"
                                onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a></li>
                    </ul>
                </div>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container pb-5">
        @if (Session::has('pesan'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ Session::get('pesan') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        {{-- pesan sukses dari GoogleController dan route notifikasi.baca (memakai kunci 'success') --}}
        @if (Session::has('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ Session::get('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif
        @if (Session::has('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ Session::get('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        {{-- Daftar notifikasi belum dibaca untuk admin (tombolnya sudah ada di navbar) --}}
        @auth
        @if (Auth::user()->level == 'admin' && Auth::user()->unreadNotifications->count())
        <div class="alert alert-info">
            @foreach (Auth::user()->unreadNotifications->take(5) as $n)
            <div>
                {{ $n->data['pesan'] }}
                <small class="text-muted">{{ $n->created_at->diffForHumans() }}</small>
            </div>
            @endforeach
        </div>
        @endif
        @endauth

        @yield('content')
    </main>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
    <script src="{{ asset('js/buku.js') }}"></script>
</body>