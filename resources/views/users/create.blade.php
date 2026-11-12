@extends('layouts.master')

@section('content')
    @include('users._form', [
        'judul_halaman' => 'Tambah User',
        'action'        => route('users.store'),
        'method'        => 'POST',
    ])
@endsection