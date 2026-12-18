<x-app-layout>
    <div class="admin-page">
        <div class="dashboard-heading">
            <div>
                <p class="eyebrow">PORTFOLIO MANAGEMENT</p>
                <h1>Detail Project</h1>
            </div>
            <a class="btn btn-light" href="{{ route('projects.index') }}">← Kembali</a>
        </div>
        <div class="panel">
            <h1>{{ $project->judul }}</h1>
            <p>{{ $project->deskripsi }}</p>
            <p>Status: <span class="status status-{{ $project->status }}">{{ ucfirst($project->status) }}</span></p>
            @if($project->thumbnail)<img class="admin-detail-image" src="{{ asset('storage/' . $project->thumbnail) }}"
            alt="{{ $project->judul }}">@endif<div class="admin-gallery">@foreach($project->images as $image)<img
                src="{{ asset('storage/' . $image->image) }}" alt="{{ $image->caption }}">@endforeach</div>
            <div class="form-actions"><a class="btn btn-light" href="{{ route('projects.index') }}">Kembali</a><a
                    class="btn btn-primary"
                    href="{{ route('projects.edit', $project) }}">Edit</a>@if($project->status === 'published')<a
                        class="btn btn-light" href="{{ route('projects.public-show', $project->slug) }}"
                    target="_blank">Lihat Publik</a>@endif</div>
        </div>
    </div>
</x-app-layout>