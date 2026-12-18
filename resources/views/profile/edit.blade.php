<x-app-layout>
    <div class="admin-page profile-page">
        <div class="dashboard-heading">
            <div>
                <p class="eyebrow">ACCOUNT SETTINGS</p>
                <h1>Pengaturan Profil</h1>
                <p class="muted">Kelola informasi akun, kata sandi, dan keamanan akun.</p>
            </div>
        </div>

        @if (session('status') === 'photo-updated')
            <div class="alert alert-success">Foto profil berhasil diperbarui.</div>
        @endif

        <div class="profile-card">
            <div class="profile-card-heading">
                <h2>Foto Profil</h2>
                <p>Unggah atau perbarui foto profil akun kamu.</p>
            </div>
            <div class="profile-card-body">
                @include('profile.partials.update-profile-photo-form')
            </div>
        </div>

        <div class="profile-card">
            <div class="profile-card-heading">
                <h2>Informasi Profil</h2>
                <p>Perbarui nama dan alamat email akun kamu.</p>
            </div>
            <div class="profile-card-body">
                @include('profile.partials.update-profile-information-form')
            </div>
        </div>

        <div class="profile-card">
            <div class="profile-card-heading">
                <h2>Ubah Kata Sandi</h2>
                <p>Gunakan kata sandi yang kuat dan tidak mudah ditebak.</p>
            </div>
            <div class="profile-card-body">
                @include('profile.partials.update-password-form')
            </div>
        </div>

        <div class="profile-card profile-danger-card">
            <div class="profile-card-heading">
                <h2>Hapus Akun</h2>
                <p>Tindakan ini permanen dan tidak dapat dibatalkan.</p>
            </div>
            <div class="profile-card-body">
                @include('profile.partials.delete-user-form')
            </div>
        </div>
    </div>
</x-app-layout>
