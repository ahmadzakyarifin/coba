@extends('layouts.admin')

@section('title', 'Edit Berita')

@section('content')
    @include('admin.berita.form', ['berita' => $berita])
@endsection
