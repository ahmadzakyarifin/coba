@extends('layouts.admin')

@section('title', 'Edit Pengurus')

@section('content')
    @include('admin.pengurus.form', ['pengurus' => $pengurus])
@endsection
