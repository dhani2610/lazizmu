@extends('layout.dashboard.layout')
@section('title', 'lazismu donasikan hartamu | latar belakang')
@section('custom-css')

@endsection
@section('content')
<br><br><br>
<div class="pt-5 pb-5 bg-light">
    <div class="container text-center">
        <img src="{{ Vite::asset('resources/images/favicon.png') }}" alt="LAZISMU Logo" class="mb-4" style="max-width: 100px;">
        <h4 class="mb-4 fw-bold text-primary">Latar Belakang</h4>
        <p class="text-justify text-muted">
            {{ $latar->title }}
        </p>
        <p class="text-justify text-muted">
            {{ $latar->deskripsi }}
        </p>
    </div>
</div>

@endsection
@section('custom-js')
@endsection
