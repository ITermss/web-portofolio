@extends('layouts.app')

@section('title', 'Kelola Kategori')

@section('content')
<div class="page-wrap">
    <div class="page-heading">
        <div>
            <h1>Kelola Kategori</h1>
            <p class="text-muted mb-0">Tambah, ubah nama, atau hapus kategori project. Perubahan otomatis memperbarui cache portofolio.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('projects.index') }}" class="btn btn-outline-secondary">Kembali ke Project</a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title mb-3">Tambah Kategori Baru</h5>
            <form action="{{ route('categories.store') }}" method="POST" class="row g-2 align-items-center">
                @csrf
                <div class="col-md-8">
                    <input type="text" name="name" class="form-control" placeholder="Nama kategori (mis. Web Development)" required>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">Tambah Kategori</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title mb-3">Daftar Kategori</h5>
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Nama Kategori</th>
                            <th>Slug</th>
                            <th>Jumlah Project</th>
                            <th class="text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($categories as $category)
                            <tr>
                                <td>
                                    <form action="{{ route('categories.update', $category) }}" method="POST" class="d-flex gap-2">
                                        @csrf
                                        @method('PUT')
                                        <input type="text" name="name" value="{{ $category->name }}" class="form-control form-control-sm" required>
                                        <button type="submit" class="btn btn-sm btn-outline-primary text-nowrap">Simpan</button>
                                    </form>
                                </td>
                                <td><code>{{ $category->slug }}</code></td>
                                <td><span class="badge bg-secondary">{{ $category->projects_count }}</span></td>
                                <td class="text-end">
                                    <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">Belum ada kategori.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
