<section class="mt-8">
    <header><h2 class="text-lg font-medium text-gray-900">Foto Profil</h2><p class="mt-1 text-sm text-gray-600">Format JPG, PNG, atau WEBP. Ukuran minimal 200 × 200 px.</p></header>
    @if($user->profile_photo)<img src="{{ asset('storage/'.$user->profile_photo) }}" alt="Foto profil" class="profile-photo-preview">@endif
    <form method="POST" action="{{ route('profile.photo.update') }}" enctype="multipart/form-data" class="mt-4 space-y-4">@csrf
        <input type="file" name="profile_photo" accept="image/jpeg,image/png,image/webp" required>
        @error('profile_photo')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
        <x-primary-button>Perbarui Foto Profil</x-primary-button>
    </form>
</section>
