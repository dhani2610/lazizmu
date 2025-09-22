@foreach ($donasis as $donasi)
    <div class="col-sm">
        <a href="{{ url('./donasi/' . Str::slug($donasi->nama)) }}">
            <img src="{{ asset(Storage::url($donasi->image->file_path)) }}" class="img-thumbnail" alt="...">
        </a>

        <div class="container">
            Terkini <br>
            <a href="{{ url('./donasi/' . Str::slug($donasi->nama)) }}" class="text-decoration-none">
                {{ Str::limit($donasi->nama, 40, '...') }}
            </a>
            <hr>
            <p>Donasi Terkumpul</p>
            {{ 'Rp ' . number_format($donasi->terkumpul, 0, ',', '.') }}
        </div>
    </div>
@endforeach
