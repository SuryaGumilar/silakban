<header class="top-header">
    <div class="header-content">
        <!-- Left: Hamburger Menu -->
        <button class="hamburger-btn d-lg-none" id="hamburgerBtn">
            <i class="bi bi-list"></i>
        </button>
        
        <!-- Center: App Title -->
        <h1 class="app-title">SILAKBAN</h1>
        
        <!-- Right: Profile Dropdown -->
        <div class="profile-dropdown dropdown">
            <button class="profile-btn" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                <img src="{{ auth()->user()->foto ? asset('storage/' . auth()->user()->foto) : asset('storage/foto_profil/default-avatar.jpg') }}" 
                     alt="Profile" class="profile-img">
            </button>
            
            <ul class="dropdown-menu dropdown-menu-end">
                <li>
                    <h6 class="dropdown-header">
                        <i class="bi bi-person-circle me-2"></i>
                        {{ auth()->user()->nama }}
                    </h6>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    @php
                        $route = Auth::user()->role === 'admin' ? route('admin.profil') :
                                 (Auth::user()->role === 'petugas' ? route('petugas.profil') :
                                  route('peternak.profil.saya'));
                    @endphp
                
                    <a class="dropdown-item" href="{{ $route }}">
                        <i class="bi bi-person me-2"></i>
                        Profil Saya
                    </a>
                </li>                
                <li>
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                            <i class="bi bi-box-arrow-right me-2"></i>
                            Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>
</header>
