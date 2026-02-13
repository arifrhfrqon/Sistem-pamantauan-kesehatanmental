<div class="d-flex" style="min-height: 100vh;">
    <div id="sidebar" class="p-3 border-end border-dark" style="width: 250px; background-color: #d4edda; transition: all 0.3s;">
        <div class="text-center mb-4">
            <img src="/img/logolandscape.png" alt="SIKonsul Logo" height="60">
        </div>
        <hr>
        <ul class="nav flex-column border-top border-dark pt-3 mt-3">
            <!-- Home -->
            <li class="nav-item mb-2 border-bottom border-dark pb-2">
                <a class="nav-link sidebar-link {{ request()->is('admin') ? 'active' : '' }}" href="/admin">🏠 Home</a>
            </li>

            <!-- Menu Admin -->
            <li class="nav-item mb-2 border-bottom border-dark pb-2">
                <a class="nav-link sidebar-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#menuAdmin" role="button" aria-expanded="false">
                    📋 Menu Admin
                </a>
                <div class="collapse" id="menuAdmin">
                    <ul class="list-unstyled ps-3">
                        <li><a class="nav-link sidebar-link {{ request()->is('user') ? 'active' : '' }}" href="/user">Informasi User</a></li>
                        <li><a class="nav-link sidebar-link {{ request()->is('datakonsultasi') ? 'active' : '' }}" href="/datakonsultasi">Data Konsultasi</a></li>
                        <li><a class="nav-link sidebar-link {{ request()->is('datahasilskrining') ? 'active' : '' }}" href="/datahasilskrining">Hasil Tes Skrining</a></li>
                    </ul>
                </div>
            </li>

            <!-- Profil -->
            <li class="nav-item mb-2 border-bottom border-dark pb-2">
                <a class="nav-link sidebar-link d-flex justify-content-between align-items-center" data-bs-toggle="collapse" href="#profilAdmin" role="button" aria-expanded="false">
                    👤 Profil
                </a>
                <div class="collapse" id="profilAdmin">
                    <ul class="list-unstyled ps-3">
                        <li><a class="nav-link sidebar-link {{ request()->is('profiladmin') ? 'active' : '' }}" href="/profiladmin">Lihat Profil</a></li>
                    </ul>
                </div>
            </li>

            <!-- Logout -->
            <li class="nav-item mt-4">
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button class="btn btn-outline-success w-100">🔓 Logout</button>
                </form>
            </li>
        </ul>
    </div>

    <!-- Konten -->
    <div class="flex-grow-1 p-3">
        <button class="btn btn-outline-secondary mb-3 d-lg-none" onclick="toggleSidebar()">☰ Menu</button>
        @yield('content')
    </div>
</div>

<!-- CSS Sidebar -->
<style>
  .sidebar-link {
    color: #000;
    transition: background-color 0.2s ease-in-out;
    border-radius: 4px;
    padding: 5px 10px;
  }

  .sidebar-link:hover {
    background-color: #c3e6cb; /* hijau hover */
    text-decoration: none;
  }

  .sidebar-link.active {
    font-weight: bold;
    background-color: #b1dfbb;
    border-left: 4px solid #28a745;
  }

  .btn-outline-success {
    background-color: white;
    color: rgb(167, 40, 40);
    border-color: rgb(5, 20, 0);
  }

  .btn-outline-success:hover {
    background-color: rgb(167, 40, 40);
    color: white;
  }
</style>
