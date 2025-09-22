@extends('layout.dashboard.layout')
@section('title', 'lazismu donasikan hartamu | latar belakang')
@section('custom-css')

@endsection
@section('content')
    <br><br><br>
    <div class="py-5 bg-light">
        <div class="container">
            <div class="mb-5 text-center">
                <img src="{{ Vite::asset('resources/images/favicon.png') }}" alt="LAZISMU Logo" class="mb-4"
                    style="max-width: 100px;">
                <h2 class="fw-bold text-primary">Visi, Misi</h2>
            </div>

            <div class="visi-section">
                {!! $visi->visi !!}
            </div>
            <div class="misi-section">
                {!! $visi->misi !!}
            </div>
            
        </div>
    </div>
@endsection
@section('custom-js')
@endsection
