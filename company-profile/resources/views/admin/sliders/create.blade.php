@extends('layouts.admin')

@section('title', 'Tambah Slider')

@section('content')
    @include('admin.sliders.form', ['slider' => new \App\Models\Slider()])
@endsection
