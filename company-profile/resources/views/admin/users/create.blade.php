@extends('layouts.admin')

@section('title', 'Tambah Admin')

@section('content')
    @include('admin.users.form', ['user' => new \App\Models\User()])
@endsection
