@extends('layouts.admin')

@section('title', 'Edit Slider')

@section('content')
    @include('admin.sliders.form', ['slider' => $slider])
@endsection
