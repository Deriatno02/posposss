<?php

namespace App\Livewire\User;

use Livewire\Component;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfilePhoto extends Component
{
    use WithFileUploads;

    public $photo;
    public $user;
    public $photoVersion = 0;

    public function mount()
    {
        $this->user = Auth::user();
    }

    public function updatedPhoto()
    {
        try {
            $this->validate([
                'photo' => 'image|max:10240', // 10MB Max
            ]);

            if ($this->user->profile_photo_path && file_exists(public_path($this->user->profile_photo_path))) {
                unlink(public_path($this->user->profile_photo_path));
            }

            $directory = public_path('profile-photos');
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }

            $tempPath = $this->photo->getRealPath();
            $filename = time() . '_' . $this->photo->getClientOriginalName();
            $destination = $directory . '/' . $filename;

            if (copy($tempPath, $destination)) {
                $path = 'profile-photos/' . $filename;
            } else {
                throw new \Exception('Gagal menyalin file foto profil.');
            }

            $this->user->profile_photo_path = $path;
            $this->user->save();

            $this->photoVersion++;

            session()->flash('success', 'Foto profil berhasil diperbarui.');

            // Emit event untuk refresh sidebar atau komponen lain yang menampilkan foto profil
            $this->dispatch('profilePhotoUpdated', ['newPhotoUrl' => asset($path)]);
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal mengupdate foto profil: ' . $e->getMessage());
            \Log::error('Profile photo upload error: ' . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.user.profile');
    }
}
