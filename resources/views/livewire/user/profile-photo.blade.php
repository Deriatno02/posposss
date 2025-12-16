<div>
    @if (session()->has('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-3">
        @if($user->profile_photo_path)
            <img src="{{ Storage::url($user->profile_photo_path) }}" alt="Foto Profil" class="rounded-circle" style="width: 100px; height: 100px;">
        @else
            <img src="{{ asset('mazer/assets/static/images/default-profile.png') }}" alt="Foto Profil Default" class="rounded-circle" style="width: 100px; height: 100px;">
        @endif
    </div>

    <input type="file" wire:model="photo" class="form-control" accept="image/*">

    @error('photo') <span class="text-danger">{{ $message }}</span> @enderror
</div>
