@extends('layouts.app')

@section('title', $project->judul)

@section('content')
<div class="container py-5">

    <a href="{{ route('portfolio.projects') }}"
       class="btn btn-outline-secondary mb-4">
        ← Kembali ke Project
    </a>

    <div class="row g-4">

        <div class="col-lg-7">

            @if ($project->thumbnail)
                <img
                    src="{{ asset('storage/'.$project->thumbnail) }}"
                    class="img-fluid rounded shadow-sm mb-4"
                    alt="{{ $project->judul }}"
                >
            @endif

            <h1 class="mb-3">
                {{ $project->judul }}
            </h1>

            <p class="text-secondary">
                {{ $project->deskripsi }}
            </p>

        </div>

        <div class="col-lg-5">

            <div class="card">
                <div class="card-body">

                    <h5 class="card-title mb-3">
                        Informasi Project
                    </h5>

                    <p>
                        <strong>Kategori:</strong><br>
                        {{ $project->category?->name ?? '-' }}
                    </p>

                    <p>
                        <strong>Tanggal Project:</strong><br>
                        {{ $project->project_date?->format('d F Y') ?? '-' }}
                    </p>

                    <p>
                        <strong>Teknologi:</strong>
                    </p>

                    <div class="d-flex flex-wrap gap-2 mb-4">
                        @forelse ($project->technologies as $technology)
                            <span class="badge bg-primary">
                                {{ $technology->name }}
                            </span>
                        @empty
                            <span class="text-secondary">
                                Belum ada teknologi.
                            </span>
                        @endforelse
                    </div>

                    @if ($project->project_url)
                        <a href="{{ $project->project_url }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn btn-primary w-100 mb-2">
                            Lihat Project
                        </a>
                    @endif

                    @if ($project->repository_url)
                        <a href="{{ $project->repository_url }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="btn btn-outline-dark w-100">
                            Repository GitHub
                        </a>
                    @endif

                </div>
            </div>

        </div>

    </div>

    {{-- Gallery --}}
    <section class="mt-5">

        <h2 class="mb-4">Project Gallery</h2>

        <div class="row g-3">

            @forelse ($project->images as $image)

                <div class="col-md-4">
                    <figure class="mb-0">
                        <img
                            src="{{ asset('storage/'.$image->image) }}"
                            class="img-fluid rounded"
                            alt="{{ $image->caption ?: $project->judul }}"
                        >

                        @if ($image->caption)
                            <figcaption class="text-secondary mt-2">
                                {{ $image->caption }}
                            </figcaption>
                        @endif
                    </figure>
                </div>

            @empty

                <p class="text-secondary">
                    Belum ada gambar gallery.
                </p>

            @endforelse

        </div>

    </section>

</div>
@endsection