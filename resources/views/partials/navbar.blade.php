<button class="btn btn-outline-secondary d-lg-none mb-3" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMenu">
  ☰ Menu
</button>

<div class="d-flex">
  <nav id="sidebarMenu" class="d-lg-block bg-light sidebar collapse border-end">
    <div class="position-sticky">
      <div class="list-group list-group-flush mx-3 mt-4">
        <div class="text-center mb-4">
          <img src="img/logolandscape.png" alt="SIKonsul Logo" height="40">
        </div>
        <a href="/" class="list-group-item list-group-item-action py-2 ripple active" aria-current="true">
          <i class="fas fa-home fa-fw me-3"></i><span>Home</span>
        </a>
        <div class="dropdown">
          <a class="list-group-item list-group-item-action py-2 ripple dropdown-toggle" href="#" id="petunjukDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-info-circle fa-fw me-3"></i><span>Petunjuk Konsultasi</span>
          </a>
          <ul class="dropdown-menu" aria-labelledby="petunjukDropdown">
            <li><a class="dropdown-item" href="/petunjukkonsultasionline">Petunjuk Konsultasi Online</a></li>
            <li><a class="dropdown-item" href="/petunjukskrining">Petunjuk Tes Skrining</a></li>
          </ul>
        </div>
        <div class="dropdown">
          <a class="list-group-item list-group-item-action py-2 ripple dropdown-toggle" href="#" id="profilDropdown" data-bs-toggle="dropdown" aria-expanded="false">
            <i class="fas fa-user fa-fw me-3"></i><span>Profil</span>
          </a>
          <ul class="dropdown-menu" aria-labelledby="profilDropdown">
            <li><a class="dropdown-item" href="/lihatprofil">Lihat Profil Pembimbing</a></li>
          </ul>
        </div>
        <a href="/login" class="btn btn-success mt-4">Login</a>
      </div>
    </div>
  </nav>

  <div class="container-fluid p-4">
            @yield('content') 
  </div>
</div>
