@extends('layouts.admin')

@section('title', 'Edit Admin')

@section('content')
    @include('admin.users.form', ['user' => $user])
@endsection
