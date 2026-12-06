@extends('layouts.master')
@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Daftar Buku</h2>
    <div class="row">
        @foreach ($bukus as $buku)
        <div class="col-md-3 text-center mb-4">
            <a href="{{ route('galeri.buku', $buku->buku_seo) }}" class="text-decoration-none text-dark">
                @if ($buku->cover)
                    <img src="{{ asset('storage/'.$buku->cover) }}" style="width:200px; height:250px; object-fit:cover" alt="{{ $buku->judul }}">
                @else
                    <div class="border d-flex align-items-center justify-content-center mx-auto" style="width:200px; height:250px">Tidak ada cover</div>
                @endif
                <h5 class="mt-2">{{ $buku->judul }}</h5>
            </a>
        </div>
        @endforeach
    </div>
    <div>{{ $bukus->links() }}</div>
</div>
@endsection@extends('layouts.app')
@section('content')
<div class="container mt-4">
    <h2 class="mb-4">Daftar Buku</h2>
    <div class="row">
        @foreach ($bukus as $buku)
        <div class="col-md-3 text-center mb-4">
            <a href="{{ route('galeri.buku', $buku->buku_seo) }}" class="text-decoration-none text-dark">
                @if ($buku->cover)
                    <img src="{{ asset('storage/'.$buku->cover) }}" style="width:200px; height:250px; object-fit:cover" alt="{{ $buku->judul }}">
                @else
                    <div class="border d-flex align-items-center justify-content-center mx-auto" style="width:200px; height:250px">Tidak ada cover</div>
                @endif
                <h5 class="mt-2">{{ $buku->judul }}</h5>
            </a>
        </div>
        @endforeach
    </div>
    <div>{{ $bukus->links() }}</div>
</div>
@endsection