@extends('layouts.admin')

@section('title', 'Tambah Kegiatan')

@section('content')
    @include('admin.kegiatan.form', ['kegiatan' => new \App\Models\Kegiatan()])
@endsection
