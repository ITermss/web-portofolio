<x-app-layout>
    <div class="admin-page">
        <div class="dashboard-heading">
            <div>
                <p class="eyebrow">INBOX MANAGEMENT</p>
                <h1>Pesan Masuk (Messages)</h1>
                <p class="muted mb-0">Daftar pesan yang dikirim pengunjung melalui formulir kontak.</p>
            </div>
            <a class="btn btn-light" href="{{ route('dashboard') }}">← Dashboard</a>
        </div>

        <section class="panel p-0">
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Pengirim</th>
                            <th>Subjek</th>
                            <th>Waktu Kirim</th>
                            <th>Status</th>
                            <th class="text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($contacts as $contact)
                            <tr>
                                <td>
                                    <strong>{{ $contact->name }}</strong>
                                    <small>{{ $contact->email }}</small>
                                </td>
                                <td>
                                    <strong>{{ $contact->subject ?: '(Tanpa subjek)' }}</strong>
                                    <small>{{ \Illuminate\Support\Str::limit($contact->message, 60) }}</small>
                                </td>
                                <td>
                                    {{ $contact->created_at?->format('d M Y, H:i') ?? '-' }}
                                </td>
                                <td>
                                    @if ($contact->is_read)
                                        <span class="status-badge status-published">Sudah dibaca</span>
                                    @else
                                        <span class="status-badge status-draft">Belum dibaca</span>
                                    @endif
                                </td>
                                <td class="text-right">
                                    <a href="{{ route('post.contacts.show', $contact) }}" class="btn btn-light btn-small">
                                        Buka Pesan
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5">
                                    <div class="empty-state">
                                        <div class="empty-icon">✉</div>
                                        <h3>Belum ada pesan masuk</h3>
                                        <p>Pesan dari halaman Contact akan tampil di sini.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="pagination-wrap">
            <div class="pagination-summary">
                Menampilkan {{ $contacts->firstItem() ?? 0 }}–{{ $contacts->lastItem() ?? 0 }} dari {{ $contacts->total() }} pesan
            </div>
            {{ $contacts->links() }}
        </div>
    </div>
</x-app-layout>
