
@extends('layouts.app')

@section('title', 'Daftar Project')

@section('content')
<div class="page-wrap">
    {{-- Page Heading --}}
    <div class="page-heading">
        <div>
            <p class="eyebrow">PORTFOLIO MANAGEMENT</p>
            <h1>Daftar Project</h1>
            <p class="page-description">
                Kelola project, thumbnail, dan publikasi portfolio.
            </p>
        </div>

        <div class="heading-actions">
            <a href="{{ route('categories.index') }}" class="btn btn-light">
                🏷️ Kategori
            </a>

            <a href="{{ route('projects.trash') }}" class="btn btn-light">
                ♲ Trash
            </a>

            <a href="{{ route('projects.create') }}" class="btn btn-primary">
                ＋ Tambah Project
            </a>
        </div>
    </div>

    {{-- Search, Filter, dan Sorting --}}
    <form action="{{ route('projects.index') }}" method="GET" class="filter-bar">

        {{-- Search --}}
        <div class="search-control">
            <span>⌕</span>
            <input
                type="search"
                name="search"
                value="{{ $search ?? '' }}"
                placeholder="Cari nama atau deskripsi project..."
            >
        </div>

        {{-- Filter Status --}}
        <label class="filter-control">
            Status
            <select name="status">
                <option value="">Semua Status</option>
                <option value="published" @selected(($status ?? '') === 'published')>
                    Published
                </option>
                <option value="draft" @selected(($status ?? '') === 'draft')>
                    Draft
                </option>
            </select>
        </label>

        {{-- Sorting --}}
        <label class="filter-control">
            Urutkan
            <select name="sort">
                <option value="latest" @selected(($sort ?? 'latest') === 'latest')>
                    Terbaru
                </option>
                <option value="oldest" @selected(($sort ?? '') === 'oldest')>
                    Terlama
                </option>
                <option value="title_asc" @selected(($sort ?? '') === 'title_asc')>
                    Judul A-Z
                </option>
                <option value="title_desc" @selected(($sort ?? '') === 'title_desc')>
                    Judul Z-A
                </option>
            </select>
        </label>

        {{-- Per Page --}}
        <label class="per-page-control">
            Tampilkan
            <select name="per_page" onchange="this.form.submit()">
                @foreach ([5, 10, 25] as $size)
                    <option
                        value="{{ $size }}"
                        @selected(($perPage ?? 10) == $size)
                    >
                        {{ $size }}
                    </option>
                @endforeach
            </select>
            data
        </label>

        <button type="submit" class="btn btn-primary">
            Terapkan
        </button>

        @if (
            ($search ?? '') !== '' ||
            ($status ?? '') !== '' ||
            ($sort ?? 'latest') !== 'latest'
        )
            <a
                href="{{ route('projects.index', ['per_page' => $perPage ?? 10]) }}"
                class="btn btn-light"
            >
                Reset
            </a>
        @endif
    </form>

    {{-- Project Grid --}}
    <div class="project-grid">
        @forelse ($projects as $project)
            <article class="project-tile">

                {{-- Thumbnail --}}
                <a
                    href="{{ route('projects.edit', $project) }}"
                    class="project-image-link"
                >
                    @if ($project->thumbnail)
                        <img
                            src="{{ asset('storage/' . $project->thumbnail) }}"
                            alt="Thumbnail {{ $project->judul }}"
                            class="project-image"
                        >
                    @else
                        <div class="project-image project-image-placeholder">
                            <span>▣</span>
                            <small>Belum ada thumbnail</small>
                        </div>
                    @endif
                </a>

                {{-- Project Information --}}
                <div class="project-tile-body">

                    <div class="project-tile-title">
                        <h2>{{ $project->judul }}</h2>

                        <div class="d-flex align-items-center gap-1">
                            @if ($project->is_featured)
                                <span class="status-badge" style="background:#eef2ff;color:#4f46e5;">
                                    ★ Featured
                                </span>
                            @endif
                            <span class="status-badge status-{{ $project->status }}">
                                {{ ucfirst($project->status) }}
                            </span>
                        </div>
                    </div>

                    <p>
                        {{ \Illuminate\Support\Str::limit($project->deskripsi, 110) }}
                    </p>

                    {{-- Metadata --}}
                    <div class="project-tile-meta">
                        <span>
                            {{ $project->created_at?->format('d M Y') ?? '-' }}
                        </span>

                        <span>
                            {{ $project->images_count ?? $project->images()->count() }}
                            gambar gallery
                        </span>
                    </div>

                    {{-- Actions --}}
                    <div class="tile-actions">

                        @if ($project->status === 'published')
                            <a
                                href="{{ route('projects.public-show', $project->slug) }}"
                                class="btn btn-light btn-small"
                                target="_blank"
                                rel="noopener noreferrer"
                            >
                                Lihat Publik
                            </a>
                        @endif

                        <a
                            href="{{ route('projects.edit', $project) }}"
                            class="btn btn-light btn-small"
                        >
                            Edit
                        </a>

                        @if ($project->status === 'draft')
                            <form
                                action="{{ route('projects.publish', $project) }}"
                                method="POST"
                            >
                                @csrf
                                @method('PATCH')

                                <button
                                    class="btn btn-success btn-small"
                                    type="submit"
                                >
                                    Publish
                                </button>
                            </form>
                        @endif

                        <form
                            action="{{ route('projects.destroy', $project) }}"
                            method="POST"
                            onsubmit="return confirm('Pindahkan project ini ke trash?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                class="btn btn-danger btn-small"
                                type="submit"
                            >
                                Hapus
                            </button>
                        </form>

                    </div>
                </div>
            </article>

        @empty
            {{-- Empty State --}}
            <div class="empty-state full-span">
                <div class="empty-icon">▣</div>

                <h3>Project tidak ditemukan</h3>

                <p>
                    @if (($search ?? '') !== '' || ($status ?? '') !== '')
                        Tidak ada project yang sesuai dengan pencarian atau filter.
                        Coba ubah kata kunci atau filter yang digunakan.
                    @else
                        Mulai dengan menambahkan project pertama.
                    @endif
                </p>

                <a href="{{ route('projects.create') }}" class="btn btn-primary">
                    Tambah Project
                </a>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    <div class="pagination-wrap">
        <div class="pagination-summary">
            Menampilkan
            {{ $projects->firstItem() ?? 0 }}–{{ $projects->lastItem() ?? 0 }}
            dari {{ $projects->total() }} project
        </div>

        {{ $projects->withQueryString()->links() }}
    </div>
</div>
@endsection
