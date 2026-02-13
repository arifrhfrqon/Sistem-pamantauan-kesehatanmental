<!-- Toggle Button -->
<button class="btn btn-outline-success d-lg-none m-3" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
  ☰ Menu
</button>

<div class="d-flex">
  <!-- Sidebar -->
  <nav id="sidebarMenu" class="collapse d-lg-block sidebar border-end min-vh-100 position-sticky top-0" style="min-width: 250px; background-color: #d4edda; transition: all 0.3s;">
    <div class="d-flex flex-column h-100 text-dark">
      <div class="text-center mb-4">
        <img src="img/logolandscape.png" alt="SIKonsul Logo" height="100">
      </div>

      <div class="list-group list-group-flush mx-3 mt-4">

        <a href="/index" class="sidebar-link list-group-item list-group-item-action py-2 {{ request()->is('index') ? 'active' : '' }}">
          🏠 Home
        </a>

        <div class="dropdown">
          <a class="sidebar-link list-group-item list-group-item-action dropdown-toggle py-2 {{ request()->is('konsultasi*') || request()->is('konsultasisaya') || request()->is('jadwal') || request()->is('skrining') || request()->is('hasilskrining') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown">
            📋 Menu Konsultasi
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item {{ request()->is('konsultasi') ? 'active text-success' : '' }}" href="/konsultasi">Konsultasi Online</a></li>
            <li><a class="dropdown-item {{ request()->is('konsultasisaya') ? 'active text-success' : '' }}" href="/konsultasisaya">Riwayat Konsultasi</a></li>
            <li><a class="dropdown-item {{ request()->is('jadwal') ? 'active text-success' : '' }}" href="/jadwal">Jadwal Konsultasi</a></li>
            <li><a class="dropdown-item {{ request()->is('skrining') ? 'active text-success' : '' }}" href="/skrining">Tes & Skrining Mental</a></li>
          </ul>
        </div>

        <div class="dropdown mt-2">
          <a class="sidebar-link list-group-item list-group-item-action dropdown-toggle py-2 {{ request()->is('profil') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown">
            👤 Profil
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item {{ request()->is('profil') ? 'active text-success' : '' }}" href="/profil">Lihat Profil</a></li>
            <li>
              <div class="p-3">
                <form action="{{ route('logout') }}" method="POST">
                  @csrf
                  <button class="btn btn-outline-success w-100">🔓 Logout</button>
                </form>
              </div>
            </li>
          </ul>
        </div>

      </div>
    </div>
  </nav>

  <!-- Main content -->
  <div class="container-fluid p-4">
    @yield('content') 
  </div>
</div>

<!-- Tambahkan CSS konsisten -->
<style>
  .sidebar-link {
    color: #000;
    transition: background-color 0.2s ease-in-out;
    border-radius: 4px;
    padding: 5px 10px;
  }

  .sidebar-link:hover {
    background-color: #c3e6cb;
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
