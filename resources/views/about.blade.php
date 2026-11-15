@extends('layouts.app')
@section('title', 'About')
@section('content')
<section class="inner-hero">
    <div class="container">
        <p class="eyebrow mb-3">A LITTLE INTRODUCTION</p>
        <h1>Tentang <span>Saya.</span></h1>
        <p class="inner-lead mb-0">Mengenal perjalanan, ketertarikan, dan hal-hal yang sedang saya kembangkan di dunia teknologi.</p>
    </div>
</section>
<section class="about-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5">
                <div class="about-visual">
                    <div class="about-initial">R<span class="text-white">.</span></div>
                    <div class="about-caption"><span>RAMOS RAMBALANGI</span><span>YOGYAKARTA · UGM</span></div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="about-copy ps-lg-3">
                    <p class="eyebrow mb-2">WHO I AM</p>
                    <h2>Belajar memahami masalah,<br><span class="accent-text">lalu membangun solusinya.</span></h2>
                    <p>Halo, saya Ramos Rambalangi, mahasiswa D4 Teknologi Rekayasa Perangkat Lunak di Universitas Gadjah Mada. Saya memiliki ketertarikan pada pengembangan perangkat lunak, terutama aplikasi web dan backend development.</p>
                    <p>Saat ini saya terus mengembangkan kemampuan dalam membangun RESTful API, mengelola database, menerapkan autentikasi dan otorisasi, serta mengembangkan aplikasi menggunakan Laravel.</p>
                    <div class="pt-2">
                        @if(isset($skills) && $skills->isNotEmpty())
                            @foreach($skills as $skill)
                                <span class="skill-chip">{{ $skill->name }}</span>
                            @endforeach
                        @else
                            <span class="skill-chip">Web Development</span>
                            <span class="skill-chip">Backend Engineering</span>
                            <span class="skill-chip">Database</span>
                            <span class="skill-chip">Software Design</span>
                        @endif
                    </div>
                    <a href="{{ route('experience') }}" class="btn btn-dark rounded-pill px-4 mt-4">Lihat perjalanan saya <span class="ms-2">↗</span></a>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
