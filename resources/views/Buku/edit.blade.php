@extends('layouts.master')

@section('content')
    @include('buku._form', [
        'judul_halaman' => 'Edit Buku',
        'action'        => route('buku.update', $buku->id),
        'method'        => 'PUT',
    ])
@endsection