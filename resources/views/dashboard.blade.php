<x-app-layout>
    <div class="admin-page">
        <div class="dashboard-heading">
            <div>
                <p class="eyebrow">OVERVIEW</p>
                <h1>Ringkasan Portfolio</h1>
                <p class="muted">Pantau project, kategori, pesan masuk, status cache, dan antrean job (queue).</p>
            </div>
            <a class="btn btn-primary" href="{{ route('projects.create') }}">+ Tambah Project</a>
        </div>

        <div class="stats-grid">
            <x-stat-card label="Total Projects" :value="$totalProjects" color="text-blue-600" />
            <x-stat-card label="Published" :value="$publishedProjects" color="text-green-600" />
            <x-stat-card label="Draft" :value="$draftProjects" color="text-amber-600" />
            <x-stat-card label="Categories" :value="$totalCategories" color="text-violet-600" />
            <x-stat-card label="Technologies" :value="$totalTechnologies" color="text-cyan-600" />
            <x-stat-card label="Skills" :value="$totalSkills" color="text-rose-600" />
            <x-stat-card label="Messages" :value="$totalMessages ?? 0" color="text-indigo-600" />
            <x-stat-card label="Unread Messages" :value="$unreadMessages ?? 0" color="text-orange-600" />
        </div>

        <div class="dashboard-grid">
            <section class="panel">
                <div class="panel-heading">
                    <div>
                        <h2>Status Cache Portfolio</h2>
                        <span class="muted">Pemeriksaan <code>Cache::has()</code> &amp; Invalidation</span>
                    </div>
                    <form action="{{ route('dashboard.cache.clear') }}" method="POST" class="m-0">
                        @csrf
                        <button type="submit" class="btn btn-danger btn-small m-0">
                            Bersihkan Semua
                        </button>
                    </form>
                </div>

                @foreach ($cacheStatuses ?? [] as $cacheItem)
                    <div class="simple-row">
                        <div>
                            <strong class="d-block" style="font-size: 13px;">{{ $cacheItem['label'] }}</strong>
                            <code class="small text-secondary">{{ $cacheItem['key'] }}</code>
                        </div>
                        <div class="d-flex align-items-center gap-2">
                            @if ($cacheItem['active'])
                                <span class="status-badge status-published">HIT (Aktif)</span>
                            @else
                                <span class="status-badge status-draft">MISS (Kosong)</span>
                            @endif
                            <form action="{{ route('dashboard.cache.clear') }}" method="POST" class="m-0">
                                @csrf
                                <input type="hidden" name="key" value="{{ $cacheItem['key'] }}">
                                <button type="submit" class="btn btn-light btn-small m-0">
                                    Bersihkan
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </section>

            <section class="panel">
                <div class="panel-heading">
                    <div>
                        <h2>Status Antrean Job (Queue)</h2>
                        <span class="muted">Pemantauan tabel <code>jobs</code> &amp; <code>failed_jobs</code></span>
                    </div>
                    <span class="status-badge status-published">Driver: {{ config('queue.default') }}</span>
                </div>

                <div class="stats-grid" style="grid-template-columns: repeat(2, minmax(0, 1fr)); margin: 8px 0 16px;">
                    <x-stat-card label="Pending Jobs (Antrean)" :value="$pendingJobs ?? 0" color="text-amber-600" />
                    <x-stat-card label="Failed Jobs (Gagal)" :value="$failedJobs ?? 0" color="text-rose-600" />
                </div>

                <div class="simple-row">
                    <span class="muted">Worker Command</span>
                    <code>php artisan queue:work</code>
                </div>
                <div class="simple-row">
                    <span class="muted">Retry Failed Jobs</span>
                    <code>php artisan queue:retry all</code>
                </div>
            </section>
        </div>

        <div class="dashboard-grid">
            <section class="panel">
                <div class="panel-heading"><h2>Skill Teratas</h2><span class="muted">Berdasarkan jumlah project</span></div>
                @forelse ($topSkills as $skill)
                    <div class="rank-row">
                        <div>
                            <strong>{{ $skill->name }}</strong>
                            <div class="rank-track"><span style="width: {{ $topSkills->max('projects_count') ? ($skill->projects_count / $topSkills->max('projects_count')) * 100 : 0 }}%"></span></div>
                        </div>
                        <b>{{ $skill->projects_count }} project</b>
                    </div>
                @empty
                    <p class="muted mb-0">Belum ada data skill. Tambahkan skill dan hubungkan ke project.</p>
                @endforelse
            </section>

            <section class="panel">
                <div class="panel-heading"><h2>Project per Kategori</h2><span class="muted">Ringkasan kategori</span></div>
                @forelse ($categories as $category)
                    <div class="simple-row"><span>{{ $category->name }}</span><b>{{ $category->projects_count }}</b></div>
                @empty
                    <p class="muted mb-0">Belum ada kategori.</p>
                @endforelse
            </section>
        </div>

        <section class="panel latest-panel">
            <div class="panel-heading">
                <h2>Project Terbaru</h2>
                <a href="{{ route('projects.index') }}">Kelola semua project →</a>
            </div>
            @forelse ($latestProjects as $project)
                <div class="latest-row">
                    <div class="latest-thumb">
                        @if($project->thumbnail)
                            <img src="{{ asset('storage/'.$project->thumbnail) }}" alt="Thumbnail {{ $project->judul }}">
                        @else
                            <span>IMG</span>
                        @endif
                    </div>
                    <div class="latest-info">
                        <strong>{{ $project->judul }}</strong>
                        <small>{{ $project->category?->name ?? 'Tanpa kategori' }}</small>
                    </div>
                    @if ($project->is_featured)
                        <span class="status-badge" style="background:#eef2ff;color:#4f46e5;">★ Featured</span>
                    @endif
                    <span class="status status-{{ $project->status }}">{{ ucfirst($project->status) }}</span>
                    <a class="btn btn-secondary" href="{{ route('projects.edit',$project) }}">Edit</a>
                </div>
            @empty
                <p class="muted mb-0">Belum ada project.</p>
            @endforelse
        </section>
    </div>
</x-app-layout>
