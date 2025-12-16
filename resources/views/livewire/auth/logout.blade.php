{{-- logout.blade.php --}}
<div>
    <li class="sidebar-item">
		    {{-- ubah href='' menjadi wire:click agar bisa handle fungsi logout yang akan kita buat --}}
        <a wire:click='logout' class='sidebar-link'>
            <i class="bi bi-door-closed"></i>
            <span>Log Out</span>
        </a>
    </li>
</div>