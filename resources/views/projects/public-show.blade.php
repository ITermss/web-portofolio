@extends('layouts.app')
@section('title', $project->judul)
@section('content')
    <section class="detail-top">
        <div class="public-container"><a href="{{ route('home') }}#selected-projects" class="detail-back">← Kembali ke
                project</a>
            <div class="detail-heading">
                <p class="eyebrow">PROJECT CASE STUDY</p>
                <h1>{{ $project->judul }}<span>.</span></h1>
                <div class="detail-meta">
                    <span>{{ $project->category?->name ?? 'Project' }}</span>
                    <span>{{ ($project->project_date ?? $project->created_at)?->format('F Y') }}</span>
                </div>
            </div>@if($project->thumbnail)
                <div class="detail-cover"><img src="{{ asset('storage/' . $project->thumbnail) }}"
            alt="Thumbnail {{ $project->judul }}"></div>@endif
        </div>
    </section>
    <section class="section-block compact-section">
        <div class="public-container detail-content-grid">
            <article class="detail-description">
                <p class="eyebrow">OVERVIEW</p>
                <h2>Tentang project</h2>
                <p>{{ $project->deskripsi }}</p>
            </article>
            <aside class="detail-sidebar">
                <p class="eyebrow">TECHNOLOGIES &amp; SKILLS</p>
                <div class="project-tags">
                    @php
                        $tags = $project->skills->pluck('name')
                            ->merge($project->technologies->pluck('name'))
                            ->unique();
                    @endphp
                    @forelse($tags as $tag)
                        <span>{{ $tag }}</span>
                    @empty
                        <span>Belum ditambahkan</span>
                    @endforelse
                </div>
                @if($project->project_url || $project->repository_url)
                    <div class="d-flex flex-column gap-2 mt-4">
                        @if($project->project_url)
                            <a href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-dark btn-sm rounded-pill">
                                Lihat Live Project ↗
                            </a>
                        @endif
                        @if($project->repository_url)
                            <a href="{{ $project->repository_url }}" target="_blank" rel="noopener noreferrer" class="btn btn-outline-dark btn-sm rounded-pill">
                                Repository GitHub ↗
                            </a>
                        @endif
                    </div>
                @endif
            </aside>
        </div>
    </section>
    <section class="section-block gallery-section">
        <div class="public-container">
            <div class="section-heading">
                <div>
                    <p class="eyebrow">VISUAL DOCUMENTATION</p>
                    <h2>Project gallery<span>.</span></h2>
                </div><span class="section-index">{{ $project->images->count() }} IMAGES</span>
            </div>
            <div class="public-gallery">@forelse($project->images as $image)
                <figure><img src="{{ asset('storage/' . $image->image) }}"
                        alt="{{ $image->caption ?: 'Gallery ' . $project->judul }}">@if($image->caption)
                        <figcaption>{{ $image->caption }}</figcaption>@endif
            </figure>@empty<div class="empty-projects">
                    <p>Belum ada gambar gallery untuk project ini.</p>
                </div>@endforelse
            </div>
        </div>
    </section>
@endsection