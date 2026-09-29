<x-app-layout>
    <div class="admin-page">
        <div class="dashboard-heading">
            <div>
                <p class="eyebrow">PORTFOLIO MANAGEMENT</p>
                <h1>Edit Project</h1>
                <p class="muted mb-0">Perbarui informasi project, thumbnail, dan gallery dokumentasi.</p>
            </div>
            <a class="btn btn-light" href="{{ route('projects.index') }}">← Kembali ke Project</a>
        </div>

        <div class="panel form-panel">
            <form action="{{ route('projects.update', $project) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Judul Project</label>
                    <input name="judul" value="{{ old('judul', $project->judul) }}" required>
                    @error('judul')<small class="error-text">{{ $message }}</small>@enderror
                </div>

                <div class="form-group">
                    <label>Ringkasan Singkat (Opsional)</label>
                    <input name="short_description" value="{{ old('short_description', $project->short_description) }}" placeholder="Ringkasan singkat untuk kartu &amp; API...">
                    @error('short_description')<small class="error-text">{{ $message }}</small>@enderror
                </div>

                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="deskripsi" required>{{ old('deskripsi', $project->deskripsi) }}</textarea>
                    @error('deskripsi')<small class="error-text">{{ $message }}</small>@enderror
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="draft" @selected(old('status', $project->status) === 'draft')>Draft</option>
                            <option value="published" @selected(old('status', $project->status) === 'published')>Published</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="category_id">
                            <option value="">Tanpa kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id', $project->category_id) == $category->id)>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="form-grid">
                    <div class="form-group">
                        <label>Tanggal Project</label>
                        <input type="date" name="project_date" value="{{ old('project_date', $project->project_date?->format('Y-m-d')) }}">
                        @error('project_date')<small class="error-text">{{ $message }}</small>@enderror
                    </div>
                    <div class="form-group">
                        <label>URL Demo / Project</label>
                        <input type="url" name="project_url" value="{{ old('project_url', $project->project_url) }}" placeholder="https://example.com">
                        @error('project_url')<small class="error-text">{{ $message }}</small>@enderror
                    </div>
                </div>

                <div class="form-group">
                    <label>URL Repository GitHub</label>
                    <input type="url" name="repository_url" value="{{ old('repository_url', $project->repository_url) }}" placeholder="https://github.com/username/repo">
                    @error('repository_url')<small class="error-text">{{ $message }}</small>@enderror
                </div>

                <div class="form-group">
                    <label class="checkbox-label">
                        <input type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $project->is_featured))>
                        Tandai sebagai Project Unggulan (Featured di Halaman Home)
                    </label>
                </div>

                @if($project->thumbnail)
                    <div class="current-image mb-3">
                        <img src="{{ asset('storage/' . $project->thumbnail) }}" alt="Thumbnail saat ini">
                        <span>Thumbnail saat ini</span>
                    </div>
                @endif

                <div class="form-group">
                    <label>Ganti Thumbnail (min. 400 × 300 px)</label>
                    <input type="file" name="thumbnail" accept="image/jpeg,image/png,image/webp">
                    @error('thumbnail')<small class="error-text">{{ $message }}</small>@enderror
                </div>

                <div class="form-group">
                    <label>Tambah Gallery (maksimal total 10 gambar)</label>
                    <input type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple>
                    @error('images')<small class="error-text">{{ $message }}</small>@enderror
                </div>

                @if(isset($skills) && $skills->isNotEmpty())
                    <div class="form-group">
                        <label>Skills yang digunakan</label>
                        <div class="checkbox-grid">
                            @foreach($skills as $skill)
                                <label class="checkbox-label">
                                    <input type="checkbox" name="skill_ids[]" value="{{ $skill->id }}" @checked($project->skills->contains($skill->id))>
                                    {{ $skill->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if(isset($technologies) && $technologies->isNotEmpty())
                    <div class="form-group">
                        <label>Teknologi yang digunakan</label>
                        <div class="checkbox-grid">
                            @foreach($technologies as $technology)
                                <label class="checkbox-label">
                                    <input type="checkbox" name="technology_ids[]" value="{{ $technology->id }}" @checked($project->technologies->contains($technology->id))>
                                    {{ $technology->name }}
                                </label>
                            @endforeach
                        </div>
                    </div>
                @endif

                <div class="form-actions">
                    <a class="btn btn-light" href="{{ route('projects.index') }}">Batal</a>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>

        <section class="panel form-panel">
            <h2>Gallery ({{ $project->images->count() }}/10)</h2>
            @if($project->images->isNotEmpty())
                <div class="admin-gallery">
                    @foreach($project->images as $image)
                        <div class="admin-gallery-item">
                            <img src="{{ asset('storage/' . $image->image) }}" alt="{{ $image->caption ?: 'Gallery image' }}">
                            <form method="POST" action="{{ route('projects.images.caption', [$project, $image]) }}">
                                @csrf
                                @method('PUT')
                                <label class="small fw-semibold mb-1 d-block">Caption</label>
                                <input name="caption" value="{{ $image->caption }}" placeholder="Tulis caption">
                                <button type="submit" class="btn btn-light btn-small w-100">Simpan Caption</button>
                            </form>
                            <form method="POST" action="{{ route('projects.images.destroy', [$project, $image]) }}" onsubmit="return confirm('Hapus gambar ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-small w-100">Hapus Gambar</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                <p class="muted mb-0 mt-2">Belum ada gambar pada gallery project ini.</p>
            @endif
        </section>
    </div>
</x-app-layout>