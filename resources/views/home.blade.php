@extends('layouts.app')
@section('title', 'Home')
@section('content')
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <p class="eyebrow eyebrow-ring mb-3">SOFTWARE ENGINEERING STUDENT · UGM</p>
                <h1 class="hero-title mb-4">I’m Developer<br><span>Ramos Rambalangi</span></h1>
                <p class="hero-description mb-4">Saya mahasiswa D4 Teknologi Rekayasa Perangkat Lunak di Universitas Gadjah Mada yang tertarik pada software development, khususnya pengembangan aplikasi web dan backend.</p>
                <div class="d-flex flex-wrap gap-3">
                    <a class="btn btn-coral px-4 py-25" href="#selected-projects">Learn More</a>
                    <a class="btn btn-outline-slate px-4 py-25" href="{{ route('contact') }}">Hire Me</a>
                </div>
                <div class="d-flex flex-wrap gap-4 gap-md-5 mt-5">
                    <div><strong class="d-block fs-4">UGM</strong><span class="text-secondary small">Universitas</span></div>
                    <div><strong class="d-block fs-4">TRPL</strong><span class="text-secondary small">Program Studi</span></div>
                    <div><strong class="d-block fs-4">Backend</strong><span class="text-secondary small">Minat Utama</span></div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="hero-art">
                    <small>BUILDING DIGITAL EXPERIENCES</small>
                    <strong>R<span>.</span></strong>
                    <span class="art-bottom">SOFTWARE · WEB · BACKEND</span>
                </div>
            </div>
        </div>
    </div>
</section>
<section class="py-5 py-lg-5" id="selected-projects">
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-end gap-3 mb-4">
            <div><p class="eyebrow mb-2">SELECTED WORK</p><h2 class="section-title mb-2">Project pilihan<span class="accent-text">.</span></h2><p class="text-secondary mb-0">Beberapa project yang sudah dipublikasikan.</p></div>
            <a href="{{ route('portfolio.projects') }}" class="btn btn-outline-slate btn-sm px-3">Lihat Semua Project →</a>
        </div>
        <div class="row g-4">
            @forelse($projects as $project)
                <div class="col-md-6 col-lg-4">
                    <article class="content-card">
                        <a class="project-cover mb-3" href="{{ route('projects.public-show', $project->slug) }}">
                            @if($project->thumbnail)<img src="{{ asset('storage/'.$project->thumbnail) }}" alt="Thumbnail {{ $project->judul }}">@else<div class="display-3 fw-bold text-secondary">{{ strtoupper(substr($project->judul, 0, 1)) }}</div>@endif
                        </a>
                        <div class="d-flex justify-content-between small text-secondary mb-2"><span>{{ $project->category?->name ?? 'Personal Project' }}</span><span>{{ $project->created_at?->format('Y') }}</span></div>
                        <h3 class="h4 fw-bold"><a class="text-dark" href="{{ route('projects.public-show', $project->slug) }}">{{ $project->judul }}</a></h3>
                        <p class="text-secondary">{{ \Illuminate\Support\Str::limit($project->deskripsi, 130) }}</p>
                        @if($project->skills->isNotEmpty())<div>@foreach($project->skills->take(3) as $skill)<span class="project-tag">{{ $skill->name }}</span>@endforeach</div>@endif
                    </article>
                </div>
            @empty
                <div class="col-12"><div class="content-card text-center py-5"><div class="display-5 mb-2">✳</div><h3 class="h4">Project akan segera hadir</h3><p class="text-secondary mb-0">Project yang sudah dipublikasikan akan ditampilkan di sini.</p></div></div>
            @endforelse
        </div>
    </div>
</section>
<section class="soft-section">
    <div class="container d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-4">
        <div><p class="eyebrow mb-2">LET'S CONNECT</p><h2 class="section-title mb-0">Terus belajar, terus<br>membangun sesuatu.</h2></div>
        <a class="btn btn-coral px-4 py-25" href="{{ route('about') }}">Tentang Saya ↗</a>
    </div>
</section>
@endsection
