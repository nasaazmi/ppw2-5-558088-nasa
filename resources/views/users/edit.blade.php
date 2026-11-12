@extends('layouts.master')

@section('content')
    @include('users._form', [
        'judul_halaman' => 'Edit User',
        'action'        => route('users.update', $user->id),
        'method'        => 'PUT',
    ])
@endsection