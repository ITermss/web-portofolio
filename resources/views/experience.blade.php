@extends('layouts.app')
@section('title', 'Experience')
@section('content')
    <section class="inner-hero">
        <div class="container">
            <p class="eyebrow mb-3">MY JOURNEY</p>
            <h1>Experience<span>.</span></h1>
            <p class="inner-lead mb-0">Pengalaman project dan proses belajar yang membentuk kemampuan saya di bidang
                software development.</p>
        </div>
    </section>
    <section class="py-5">
        <div class="container py-3">
            <div class="row g-4">
                @if(isset($experiences) && $experiences->isNotEmpty())
                    @foreach($experiences as $index => $experience)
                        <div class="col-12">
                            <article class="content-card">
                                <div class="d-flex gap-3">
                                    <div class="timeline-number">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</div>
                                    <div class="flex-grow-1">
                                        <div class="d-flex flex-wrap gap-2 justify-content-between small text-secondary mb-2">
                                            <span>{{ $experience->type }}</span><span>{{ $experience->role }}</span>
                                        </div>
                                        <h2 class="h3 fw-bold">{{ $experience->title }}</h2>
                                        <p class="text-secondary">{{ $experience->description }}</p>
                                        @foreach($experience->tagList() as $tag)
                                            <span class="project-tag">{{ $tag }}</span>
                                        @endforeach
                                    </div>
                                </div>
                            </article>
                        </div>
                    @endforeach
                @else
                    <div class="col-12">
                        <article class="content-card">
                            <div class="d-flex gap-3">
                                <div class="timeline-number">01</div>
                                <div class="flex-grow-1">
                                    <div class="d-flex flex-wrap gap-2 justify-content-between small text-secondary mb-2">
                                        <span>PROJECT AKADEMIK</span><span>WEB DEVELOPMENT</span></div>
                                    <h2 class="h3 fw-bold">Web Portfolio</h2>
                                    <p class="text-secondary">Mengembangkan website portfolio menggunakan Laravel. Implementasi
                                        mencakup autentikasi, pengelolaan project, dashboard, upload thumbnail, dan gallery.</p>
                                    <span class="project-tag">Laravel</span><span class="project-tag">PHP</span><span
                                        class="project-tag">MySQL</span>
                                </div>
                            </div>
                        </article>
                    </div>
                    <div class="col-12">
                        <article class="content-card">
                            <div class="d-flex gap-3">
                                <div class="timeline-number">02</div>
                                <div class="flex-grow-1">
                                    <div class="d-flex flex-wrap gap-2 justify-content-between small text-secondary mb-2">
                                        <span>PROJECT AKADEMIK</span><span>WEB APPLICATION</span></div>
                                    <h2 class="h3 fw-bold">RacketRent</h2>
                                    <p class="text-secondary">Membangun website penyewaan perlengkapan olahraga raket dengan
                                        fitur CRUD dan pengelolaan data produk.</p><span class="project-tag">PHP</span><span
                                        class="project-tag">CSS</span><span class="project-tag">JavaScript</span>
                                </div>
                            </div>
                        </article>
                    </div>
                    <div class="col-12">
                        <article class="content-card">
                            <div class="d-flex gap-3">
                                <div class="timeline-number">03</div>
                                <div class="flex-grow-1">
                                    <div class="d-flex flex-wrap gap-2 justify-content-between small text-secondary mb-2">
                                        <span>ONGOING PROJECT</span><span>BACKEND DEVELOPMENT</span></div>
                                    <h2 class="h3 fw-bold">Sistem Inventaris Laboratorium</h2>
                                    <p class="text-secondary">Mengembangkan aplikasi inventaris laboratorium sekolah dengan
                                        fokus pada layanan backend, pengelolaan database, autentikasi, dan pengaturan hak akses
                                        pengguna.</p><span class="project-tag">Laravel</span><span class="project-tag">REST
                                        API</span><span class="project-tag">Database</span>
                                </div>
                            </div>
                        </article>
                    </div>
                @endif
            </div>
        </div>
    </section>
@endsection
