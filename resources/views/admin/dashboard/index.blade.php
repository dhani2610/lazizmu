@extends('layout.admin.index')
@section('title', 'lazismu | Dashboard Donasi')
@section('custom-css')
@endsection
@section('content-name')

@endsection

@section('content')
    <h2 class="mb-4 text-xl font-bold">Donasi</h2>
    <div class="grid w-full gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach($donasiData as $data)
            <div class="flex flex-col items-center p-4 bg-white rounded-lg shadow-lg">
                <!-- Card Header -->
                <h3 class="text-xl font-semibold text-center text-gray-700">{{ $data['nama'] }}</h3>

                <!-- Info -->
                <div class="mt-4 space-y-2 text-center">
                    <p class="text-sm text-gray-600">Target: <span class="font-bold text-gray-700">Rp. {{ number_format($data['target'], 0, ',', '.') }}</span></p>
                    <p class="text-sm text-gray-600">Tercapai: <span class="font-bold text-green-600">Rp. {{ number_format($data['tercapai'], 0, ',', '.') }}</span></p>
                </div>

                <!-- Progress Bar -->
                <div class="w-full h-2 mt-4 bg-gray-200 rounded-full">
                    <div class="h-2 bg-green-500 rounded-full" style="width: {{ $data['persentaseTercapai'] }}%"></div>
                </div>

                <!-- Percentage -->
                <p class="mt-2 text-xs text-gray-500">Progress: {{ $data['persentaseTercapai'] }}%</p>
            </div>
        @endforeach
    </div>
@endsection


@section('custom-javascript')
@endsection
