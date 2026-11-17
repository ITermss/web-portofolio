<x-app-layout>
    <div class="admin-page">
        <div class="dashboard-heading">
            <div>
                <p class="eyebrow">MESSAGE DETAIL</p>
                <h1>{{ $contact->subject ?: '(Tanpa Subjek)' }}</h1>
                <p class="muted mb-0">Detail pesan masuk dari pengunjung.</p>
            </div>
            <a class="btn btn-light" href="{{ route('post.contacts.index') }}">← Kembali ke Messages</a>
        </div>

        <section class="panel">
            <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 pb-3 mb-3 border-bottom">
                <div>
                    <strong class="d-block fs-5">{{ $contact->name }}</strong>
                    <a href="mailto:{{ $contact->email }}" class="text-primary small">{{ $contact->email }}</a>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <span class="muted small">{{ $contact->created_at?->format('d F Y, H:i') }}</span>
                    @if ($contact->is_read)
                        <span class="status-badge status-published">Sudah dibaca</span>
                    @else
                        <span class="status-badge status-draft">Belum dibaca</span>
                    @endif
                </div>
            </div>

            <div class="description-text my-3">{{ $contact->message }}</div>

            <div class="form-actions px-0 pb-0 bg-transparent border-top pt-3 mt-4">
                <a class="btn btn-light" href="{{ route('post.contacts.index') }}">Kembali</a>
                <a class="btn btn-primary" href="mailto:{{ $contact->email }}?subject=Re: {{ urlencode($contact->subject ?: 'Pesan Portfolio') }}">
                    Balas via Email
                </a>
            </div>
        </section>
    </div>
</x-app-layout>
