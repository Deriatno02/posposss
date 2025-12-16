<div class="container mt-4">
    <h3>Profil Saya</h3>
    <div class="card p-4">
        @if (session()->has('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session()->has('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        <div class="mb-3">
            @if($user->profile_photo_path)
                <img src="{{ asset($user->profile_photo_path) }}?v={{ $photoVersion }}" alt="Foto Profil" class="rounded-circle" style="width: 100px; height: 100px;">
            @else
                <img src="{{ asset('mazer/assets/static/images/faces/deri.jpg') }}" alt="Foto Profil Default" class="rounded-circle" style="width: 100px; height: 100px;">
            @endif
        </div>

        <input type="file" wire:model="photo" class="form-control" accept="image/*">

        @error('photo') <span class="text-danger">{{ $message }}</span> @enderror
    </div>
</div>

<script>
    document.addEventListener('livewire:dispatch', (event) => {
        if (event.detail.event === 'profilePhotoUpdated') {
            // Update sidebar profile photo
            const sidebarImg = document.querySelector('#sidebar img[alt="Foto Profil"]');
            if (sidebarImg && event.detail.params.newPhotoUrl) {
                sidebarImg.src = event.detail.params.newPhotoUrl + '?v=' + Date.now(); // Add timestamp to prevent cache
            }
        }
    });
</script>
