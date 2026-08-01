@extends('layouts.admin')

@section('title', 'Tulis Berita')

@section('content')
    @include('admin.berita.form', ['berita' => new \App\Models\Berita()])
@endsection
