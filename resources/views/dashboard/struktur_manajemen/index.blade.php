@extends('layout.dashboard.layout')
@section('title', 'lazismu donasikan hartamu')
@section('custom-css')

    
@endsection
<br><br><br>
@section('content')
    <div class="container py-5">
        <img src="{{ asset(Storage::url($struktur->image->file_path)) }}" class="img-thumbnail" alt="...">
    </div>
@endsection
@section('custom-js')
@endsection
