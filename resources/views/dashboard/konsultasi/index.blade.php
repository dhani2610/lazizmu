@extends('layout.dashboard.layout')
@section('title', 'lazismu donasikan hartamu | latar belakang')
@section('custom-css')

@endsection
@section('content')
    <br><br><br>
    <div class="py-5 bg-light">
        <div class="container text-center">
            <h2 class="mb-4 fw-bold text-warning">Konsultasi</h2>
            <p class="mb-5 text-muted">Hubungi kami melalui platform berikut untuk mendapatkan informasi lebih lanjut atau konsultasi.</p>
            <div class="row g-4 justify-content-center">
                <!-- WhatsApp -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-lg h-100 text-center p-4 rounded-4">
                        <div class="card-body">
                            <i class="bi bi-whatsapp text-success fs-1 mb-3"></i>
                            <h5 class="card-title fw-bold">WhatsApp</h5>
                            <p class="card-text text-muted">Konsultasi cepat melalui WhatsApp.</p>
                            <a href="https://wa.me/+62{{ substr($sosial->whatsapp, 1) }}?text={{ urlencode('السلام عليكم، saya ingin konsultasi') }}" 
                               target="_blank" class="btn btn-success w-100 py-2 rounded-pill fw-bold shadow-sm">
                                Hubungi
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Instagram -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-lg h-100 text-center p-4 rounded-4">
                        <div class="card-body">
                            <i class="bi bi-instagram text-danger fs-1 mb-3"></i>
                            <h5 class="card-title fw-bold">Instagram</h5>
                            <p class="card-text text-muted">Ikuti kami di Instagram.</p>
                            <a href="https://instagram.com/{{ $sosial->instagram }}" target="_blank" 
                               class="btn btn-danger w-100 py-2 rounded-pill fw-bold shadow-sm">
                                Hubungi
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Telegram -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-lg h-100 text-center p-4 rounded-4">
                        <div class="card-body">
                            <i class="bi bi-telegram text-primary fs-1 mb-3"></i>
                            <h5 class="card-title fw-bold">Telegram</h5>
                            <p class="card-text text-muted">Chat kami di Telegram untuk info lebih lanjut.</p>
                            <a href="https://t.me/{{ $sosial->telegram }}" target="_blank" 
                               class="btn btn-primary w-100 py-2 rounded-pill fw-bold shadow-sm">
                                Hubungi
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Facebook -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-lg h-100 text-center p-4 rounded-4">
                        <div class="card-body">
                            <i class="bi bi-facebook text-primary fs-1 mb-3"></i>
                            <h5 class="card-title fw-bold">Facebook</h5>
                            <p class="card-text text-muted">Ikuti dan hubungi kami melalui Facebook.</p>
                            <a href="https://facebook.com/{{ $sosial->facebook }}" target="_blank" 
                               class="btn btn-primary w-100 py-2 rounded-pill fw-bold shadow-sm">
                                Hubungi
                            </a>
                        </div>
                    </div>
                </div>
                <!-- Email -->
                <div class="col-lg-4 col-md-6">
                    <div class="card border-0 shadow-lg h-100 text-center p-4 rounded-4">
                        <div class="card-body">
                            <i class="bi bi-envelope text-secondary fs-1 mb-3"></i>
                            <h5 class="card-title fw-bold">Email</h5>
                            <p class="card-text text-muted">Kirimkan pertanyaan Anda melalui email.</p>
                            <a href="mailto:{{ $sosial->email }}" target="_blank" 
                               class="btn btn-secondary w-100 py-2 rounded-pill fw-bold shadow-sm">
                                Hubungi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
@endsection
@section('custom-js')
@endsection
