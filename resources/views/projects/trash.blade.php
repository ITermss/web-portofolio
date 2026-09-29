@extends('layouts.app')

@section('title', 'Trash Project')

@section('content')
<div class="page-wrap">
    <div class="page-heading">
        <div>
            <p class="eyebrow">RECYCLE BIN</p>
            <h1>Trash Project</h1>
            <p class="page-description">Project yang dihapus sementara dapat dipulihkan atau dihapus permanen.</p>
        </div>
        <a href="{{ route('projects.index') }}" class="btn btn-light">← Kembali ke Project</a>
    </div>

    @if ($projects->isEmpty())
        <div class="empty-state panel">
            <div class="empty-icon">♲</div>
            <h3>Trash masih kosong</h3>
            <p>Project yang kamu hapus akan muncul di sini.</p>
        </div>
    @else
        <div class="project-grid">
            @foreach ($projects as $project)
                <article class="project-tile">
                    @if ($project->thumbnail)
                        <img src="{{ asset('storage/'.$project->thumbnail) }}" alt="" class="project-image">
                    @else
                        <div class="project-image project-image-placeholder"><span>▣</span><small>Tanpa thumbnail</small></div>
                    @endif
                    <div class="project-tile-body">
                        <h2>{{ $project->judul }}</h2>
                        <p>{{ \Illuminate\Support\Str::limit($project->deskripsi, 100) }}</p>
                        <div class="project-tile-meta">
                            <span>Dihapus {{ $project->deleted_at->format('d M Y') }}</span>
                        </div>
                        <div class="tile-actions">
                            <form action="{{ route('projects.restore', $project->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button class="btn btn-success btn-small" type="submit">Pulihkan</button>
                            </form>
                            <form action="{{ route('projects.forceDelete', $project->id) }}" method="POST" onsubmit="return confirm('Project dan seluruh gambarnya akan dihapus permanen. Lanjutkan?')">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-small" type="submit">Hapus Permanen</button>
                            </form>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @endif
</div>
@endsection
