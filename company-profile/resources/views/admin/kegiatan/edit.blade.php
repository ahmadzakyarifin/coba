@extends('layouts.admin')

@section('title', 'Edit Kegiatan')

@section('content')
    @include('admin.kegiatan.form', ['kegiatan' => $kegiatan])
@endsection
