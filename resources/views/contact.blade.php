@extends('layouts.app')

@section('title', 'Kontak')

@section('content')
<section class="inner-hero">
    <div class="container">
        <p class="eyebrow mb-3">GET IN TOUCH</p>
        <h1>Hubungi <span>Saya.</span></h1>
        <p class="inner-lead mb-0">Punya pertanyaan, tawaran kolaborasi, atau sekadar ingin menyapa? Kirimkan pesan melalui formulir di bawah ini.</p>
    </div>
</section>

<section class="py-5">
    <div class="container py-3">
        <div class="row justify-content-center">
            <div class="col-lg-7">
                <div class="content-card p-4 p-md-5">
                    <h2 class="h3 fw-bold mb-2">Kirim Pesan</h2>
                    <p class="text-secondary mb-4">Formulir ini dilindungi rate limiter (maksimal 3 pesan per menit).</p>

                    <form action="{{ route('contact.store') }}" method="POST" novalidate>
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label fw-semibold">Nama <span class="text-danger">*</span></label>
                            <input
                                type="text"
                                name="name"
                                id="name"
                                value="{{ old('name') }}"
                                class="form-control @error('name') is-invalid @enderror"
                                placeholder="Nama lengkap Anda"
                                required
                            >
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                            <input
                                type="email"
                                name="email"
                                id="email"
                                value="{{ old('email') }}"
                                class="form-control @error('email') is-invalid @enderror"
                                placeholder="nama@email.com"
                                required
                            >
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label fw-semibold">Subjek</label>
                            <input
                                type="text"
                                name="subject"
                                id="subject"
                                value="{{ old('subject') }}"
                                class="form-control @error('subject') is-invalid @enderror"
                                placeholder="Topik pesan (opsional)"
                            >
                            @error('subject')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-4">
                            <label for="message" class="form-label fw-semibold">Pesan <span class="text-danger">*</span></label>
                            <textarea
                                name="message"
                                id="message"
                                rows="5"
                                class="form-control @error('message') is-invalid @enderror"
                                placeholder="Tulis pesan Anda (minimal 10 karakter)..."
                                required
                            >{{ old('message') }}</textarea>
                            @error('message')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-dark rounded-pill px-4 py-2">
                            Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
