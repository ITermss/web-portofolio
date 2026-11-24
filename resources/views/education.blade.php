@extends('layouts.app')
@section('title', 'Education')
@section('content')
<section class="inner-hero"><div class="container"><p class="eyebrow mb-3">ACADEMIC BACKGROUND</p><h1>Education<span>.</span></h1><p class="inner-lead mb-0">Perjalanan akademik dan proses saya dalam mempelajari rekayasa perangkat lunak.</p></div></section>
<section class="py-5"><div class="container py-3">
    @if(isset($educations) && $educations->isNotEmpty())
        @foreach($educations as $education)
            <div class="content-card mb-4">
                <div class="row align-items-center g-4">
                    <div class="col-md-auto"><div class="rounded-4 d-grid place-items-center bg-primary-subtle text-primary fw-bold display-6 px-4 py-4">{{ $education->badge_code ?: 'UGM' }}</div></div>
                    <div class="col">
                        <p class="eyebrow mb-2">PENDIDIKAN TINGGI</p>
                        <h2 class="h3 fw-bold mb-1">{{ $education->institution }}</h2>
                        <h3 class="h5 text-secondary mb-2">{{ $education->degree }}</h3>
                        <p class="text-secondary mb-3">{{ collect([$education->faculty, $education->location])->filter()->implode(' · ') }}</p>
                        <div class="d-flex flex-wrap justify-content-between gap-2 small">
                            <span class="text-success fw-semibold">● {{ $education->status_text ?: 'Sedang menempuh pendidikan' }}</span>
                            <span class="text-secondary">{{ $education->period }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    @else
        <div class="content-card mb-4">
            <div class="row align-items-center g-4">
                <div class="col-md-auto"><div class="rounded-4 d-grid place-items-center bg-primary-subtle text-primary fw-bold display-6 px-4 py-4">UGM</div></div>
                <div class="col">
                    <p class="eyebrow mb-2">PENDIDIKAN TINGGI</p><h2 class="h3 fw-bold mb-1">Universitas Gadjah Mada</h2><h3 class="h5 text-secondary mb-2">D4 Teknologi Rekayasa Perangkat Lunak</h3>
                    <p class="text-secondary mb-3">Sekolah Vokasi · Yogyakarta</p>
                    <div class="d-flex flex-wrap justify-content-between gap-2 small"><span class="text-success fw-semibold">● Sedang menempuh pendidikan</span><span class="text-secondary">Angkatan 2025</span></div>
                </div>
            </div>
        </div>
    @endif
    <div class="soft-section rounded-4 p-4 p-lg-5">
        <p class="eyebrow mb-2">WHAT I'M LEARNING</p><h2 class="section-title mb-4">Membangun fondasi yang kuat.</h2>
        <div class="row g-3">
            <div class="col-md-4"><div class="content-card"><span class="eyebrow">01</span><h3 class="h5 mt-3">Programming</h3><p class="text-secondary mb-0">Logika pemrograman dan pengembangan aplikasi.</p></div></div>
            <div class="col-md-4"><div class="content-card"><span class="eyebrow">02</span><h3 class="h5 mt-3">Database</h3><p class="text-secondary mb-0">Perancangan basis data dan pengelolaan relasi.</p></div></div>
            <div class="col-md-4"><div class="content-card"><span class="eyebrow">03</span><h3 class="h5 mt-3">Software Engineering</h3><p class="text-secondary mb-0">Analisis kebutuhan, desain, dan implementasi sistem.</p></div></div>
        </div>
    </div>
</div></section>
@endsection
