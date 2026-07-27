@extends('layouts.auth')

@section('title')
    Administra tu Chamba
@endsection


@section('auth-contents')
 @if(session()->has('success'))
    <x-alert type="success" :message="session('success')" />
 @endif
@endsection