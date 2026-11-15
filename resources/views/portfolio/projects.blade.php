@extends('layouts.app')

@section('title', 'Daftar Project')

@section('content')
<div class="container py-5">

    <div class="mb-4">
        <h1>Project Portfolio</h1>
        <p class="text-secondary">
            Jelajahi berbagai project yang telah saya kerjakan.
        </p>
    </div>

    {{-- Search dan Filter --}}
    <form action="{{ route('portfolio.projects') }}"
          method="GET"
          class="card card-body mb-4">

        <div class="row g-3">

            <div class="col-md-4">
                <label class="form-label">Cari Project</label>

                <input
                    type="text"
                    name="search"
                    class="form-control"
                    placeholder="Masukkan judul atau deskripsi..."
                    value="{{ request('search') }}"
                >
            </div>

            <div class="col-md-3">
                <label class="form-label">Kategori</label>

                <select name="category" class="form-select">
                    <option value="">Semua Kategori</option>

                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->slug }}"
                            @selected(request('category') === $category->slug)
                        >
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label">Teknologi</label>

                <select name="technology" class="form-select">
                    <option value="">Semua Teknologi</option>

                    @foreach ($technologies as $technology)
                        <option
                            value="{{ $technology->slug }}"
                            @selected(request('technology') === $technology->slug)
                        >
                            {{ $technology->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label">Urutkan</label>

                <select name="sort" class="form-select">
                    <option value="terbaru" @selected(request('sort', 'terbaru') === 'terbaru')>
                        Terbaru
                    </option>

                    <option value="terlama" @selected(request('sort') === 'terlama')>
                        Terlama
                    </option>

                    <option value="judul" @selected(request('sort') === 'judul')>
                        A-Z
                    </option>

                    <option value="za" @selected(request('sort') === 'za')>
                        Z-A
                    </option>

                    <option value="tanggal" @selected(request('sort') === 'tanggal')>
                        Tanggal Project
                    </option>
                </select>
            </div>

        </div>

        <div class="d-flex flex-wrap align-items-center gap-2 mt-3">
            <button type="submit" class="btn btn-primary">
                Terapkan Filter
            </button>

            <a href="{{ route('portfolio.projects') }}"
               class="btn btn-outline-secondary">
                Reset
            </a>
        </div>

    </form>

    <p class="text-secondary mb-3">
        <strong>{{ $totalResults }}</strong> hasil ditemukan.
    </p>

    {{-- Daftar Project --}}
    <div class="row g-4">

        @forelse ($projects as $project)

            <div class="col-md-6 col-lg-4">
                <div class="card h-100 shadow-sm">

                    @if ($project->thumbnail)
                        <img
                            src="{{ asset('storage/'.$project->thumbnail) }}"
                            class="card-img-top"
                            alt="{{ $project->judul }}"
                            style="height: 220px; object-fit: cover;"
                        >
                    @else
                        <div class="bg-light d-flex align-items-center justify-content-center"
                             style="height: 220px;">
                            Tidak ada gambar
                        </div>
                    @endif

                    <div class="card-body">

                        <span class="badge bg-primary mb-2">
                            {{ $project->category?->name ?? 'Tanpa kategori' }}
                        </span>

                        <h5 class="card-title">
                            {{ $project->judul }}
                        </h5>

                        <p class="card-text text-secondary">
                            {{ $project->short_description ?: \Illuminate\Support\Str::limit($project->deskripsi, 120) }}
                        </p>

                        <div class="d-flex flex-wrap gap-2 mb-3">
                            @foreach ($project->technologies as $technology)
                                <span class="badge bg-light text-dark border">
                                    {{ $technology->name }}
                                </span>
                            @endforeach
                        </div>

                        <a href="{{ route('projects.public-show', $project->slug) }}"
                           class="btn btn-primary">
                            Lihat Detail
                        </a>

                    </div>
                </div>
            </div>

        @empty

            <div class="col-12">
                <div class="alert alert-light border text-center py-5">
                    <h5>Tidak ada project ditemukan.</h5>
                    <p class="text-secondary mb-3">
                        Coba ubah kata kunci atau filter pencarian.
                    </p>

                    <a href="{{ route('portfolio.projects') }}"
                       class="btn btn-outline-primary">
                        Reset Pencarian
                    </a>
                </div>
            </div>

        @endforelse

    </div>

    {{-- Pagination --}}
    <div class="mt-4">
        {{ $projects->links() }}
    </div>

</div>
@endsection