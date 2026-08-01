@extends('layouts.admin')

@section('title', 'Tambah Pengurus')

@section('content')
    @include('admin.pengurus.form', ['pengurus' => new \App\Models\Pengurus()])
@endsection
