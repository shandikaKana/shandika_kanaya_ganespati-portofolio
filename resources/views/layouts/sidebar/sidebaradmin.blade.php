<!-- Overlay untuk Mobile & Tablet -->
<div class="sidebar-overlay" id="sidebarOverlay" aria-hidden="true"></div>

<aside class="sidebar-wrapper" id="sidebar" aria-label="Sidebar Navigasi">
  <!-- Brand Logo & Header Sidebar -->
  <div class="sidebar-brand-wrapper">
    <a href="{{ url('/dashboard/dashboardowner') }}" class="sidebar-brand">
      <img src="{{ asset('logoshandzalea/shandzaleafarm.png') }}" alt="Logo ShandikaEdu" class="brand-logo">
      <span class="brand-name">shandikaedu</span>
    </a>
    <!-- Tombol Close khusus Mobile/Tablet -->
    <button type="button" class="sidebar-close-btn" id="sidebarCloseBtn" aria-label="Tutup Sidebar">
      <i class="fa-solid fa-xmark"></i>
    </button>
  </div>

  <!-- Navigation Menu -->
  <div class="sidebar-content">

    <!-- Group: Menu Utama -->
    <div class="sidebar-menu-section">
      <div class="sidebar-menu-title">Menu Utama</div>
      <ul class="sidebar-menu-list">
        <li class="sidebar-menu-item">
          <a href="{{ url('/dashboard/dashboardadmin') }}"
            class="sidebar-menu-link {{ request()->is('dashboard/dashboardadmin*') ? 'active' : '' }}"
            id="menu-overview"
            title="Dashboard">
            <span class="link-title">
              <i class="fa-solid fa-border-all"></i>
              <span>Dashboard</span>
            </span>
          </a>
        </li>
      </ul>
    </div>

    <!-- Group: Manajemen Konten -->
    <div class="sidebar-menu-section">
      <div class="sidebar-menu-title">Manajemen Portofolio</div>
      <ul class="sidebar-menu-list">

        <!-- Dropdown: Info Program Kuliah -->
        @php $isProgramKuliah = request()->is('dashboard/infoprogramkuliah*') || request()->routeIs('dashboard.infoprogramkuliah.*'); @endphp
        <li class="sidebar-menu-item has-dropdown {{ $isProgramKuliah ? 'open' : '' }}">
          <button type="button" class="sidebar-menu-link dropdown-toggle-btn" aria-expanded="{{ $isProgramKuliah ? 'true' : 'false' }}">
            <span class="link-title">
              <i class="fa-solid fa-book-open"></i>
              <span>Info Program Kuliah</span>
            </span>
            <i class="fa-solid fa-chevron-down arrow-icon"></i>
          </button>
          <ul class="sidebar-submenu">
            <li>
              <a href="{{ url('/dashboard/infoprogramkuliah') }}"
                class="sidebar-submenu-link {{ request()->is('dashboard/infoprogramkuliah') ? 'active' : '' }}">
                <span>Kelola Info Program Kuliah</span>
              </a>
            </li>
            <li>
              <a href="{{ url('dashboard/dashboardadmins/tambahinfoprogramkuliah') }}"
                class="sidebar-submenu-link {{ request()->routeIs('dashboard.infoprogramkuliah.create') ? 'active' : '' }}">
                <span>Tambah Info Program Kuliah</span>
              </a>
            </li>
          </ul>
        </li>

        <!-- Dropdown: Media Sosial -->
        @php $isMedsos = request()->is('dashboard/mediasosial*') || request()->routeIs('dashboard.mediasosial.*'); @endphp
        <li class="sidebar-menu-item has-dropdown {{ $isMedsos ? 'open' : '' }}">
          <button type="button" class="sidebar-menu-link dropdown-toggle-btn" aria-expanded="{{ $isMedsos ? 'true' : 'false' }}">
            <span class="link-title">
              <i class="fa-solid fa-share-nodes"></i>
              <span>Media Sosial</span>
            </span>
            <i class="fa-solid fa-chevron-down arrow-icon"></i>
          </button>
          <ul class="sidebar-submenu">
            <li>
              <a href="{{ url('/dashboard/mediasosial') }}"
                class="sidebar-submenu-link {{ request()->is('dashboard/mediasosial') ? 'active' : '' }}">
                <span>Kelola Media Sosial</span>
              </a>
            </li>
            <li>
              <a href="{{ url('dashboard/dashboardadmins/tambahmediasosial') }}"
                class="sidebar-submenu-link {{ request()->routeIs('dashboard.mediasosial.create') ? 'active' : '' }}">
                <span>Tambah Media Sosial</span>
              </a>
            </li>
          </ul>
        </li>

        <!-- Dropdown: Informasi Pribadi -->
        @php $isInfoPribadi = request()->is('dashboard/informasipribadi*') || request()->routeIs('admin.listprogramaktif.*'); @endphp
        <li class="sidebar-menu-item has-dropdown {{ $isInfoPribadi ? 'open' : '' }}">
          <button type="button" class="sidebar-menu-link dropdown-toggle-btn" aria-expanded="{{ $isInfoPribadi ? 'true' : 'false' }}">
            <span class="link-title">
              <i class="fa-solid fa-user-tie"></i>
              <span>Informasi Pribadi</span>
            </span>
            <i class="fa-solid fa-chevron-down arrow-icon"></i>
          </button>
          <ul class="sidebar-submenu">
            <li>
              <a href="{{ url('dashboard/dashboardadmins/tambahinformasipribadi') }}"
                class="sidebar-submenu-link {{ request()->is('dashboard/informasipribadi/create') ? 'active' : '' }}">
                <span>Tambah Informasi Pribadi</span>
              </a>
            </li>
            <li>
              <a href="{{ url('/dashboard/informasipribadi') }}"
                class="sidebar-submenu-link {{ request()->routeIs('admin.listprogramaktif.create') ? 'active' : '' }}">
                <span>Kelola Informasi Pribadi</span>
              </a>
            </li>
          </ul>
        </li>

        <!-- Dropdown: Project -->
        @php $isProject = request()->is('dashboard/pelatihan*') || request()->is('dashboard/project*'); @endphp
        <li class="sidebar-menu-item has-dropdown {{ $isProject ? 'open' : '' }}">
          <button type="button" class="sidebar-menu-link dropdown-toggle-btn" aria-expanded="{{ $isProject ? 'true' : 'false' }}">
            <span class="link-title">
              <i class="fa-solid fa-folder-open"></i>
              <span>Project</span>
            </span>
            <i class="fa-solid fa-chevron-down arrow-icon"></i>
          </button>
          <ul class="sidebar-submenu">
            <li>
              <a href="{{ url('dashboard/dashboardadmins/tambahprojectunggulanpribadi') }}"
                class="sidebar-submenu-link {{ request()->is('dashboard/dashboardadmins/tambahprojectunggulanpribadi') ? 'active' : '' }}">
                <span>Tambah Project</span>
              </a>
            </li>
            <li>
              <a href="{{ url('dashboard/dashboardadmins/tambahprojectunggulanpribadi') }}"
                class="sidebar-submenu-link {{ request()->is('dashboard/dashboardadmins/tambahprojectunggulanpribadi') ? 'active' : '' }}">
                <span>Kelola Project</span>
              </a>
            </li>
          </ul>
        </li>

        <!-- Dropdown: Pengalaman Kerja & Organisasi -->
        @php $isPengalaman = request()->is('dashboard/pengalaman*'); @endphp
        <li class="sidebar-menu-item has-dropdown {{ $isPengalaman ? 'open' : '' }}">
          <button type="button" class="sidebar-menu-link dropdown-toggle-btn" aria-expanded="{{ $isPengalaman ? 'true' : 'false' }}">
            <span class="link-title">
              <i class="fa-solid fa-briefcase"></i>
              <span>Pengalaman Kerja & Organisasi</span>
            </span>
            <i class="fa-solid fa-chevron-down arrow-icon"></i>
          </button>
          <ul class="sidebar-submenu">
            <li>
              <a href="{{ url('dashboard/dashboardadmins/tambahpengalamankerja') }}"
                class="sidebar-submenu-link {{ request()->is('dashboard/pengalaman-kerja/create') ? 'active' : '' }}">
                <span>Tambah Pengalaman Kerja</span>
              </a>
            </li>
            <li>
              <a href="{{ url('/dashboard/pengalaman-organisasi/create') }}"
                class="sidebar-submenu-link {{ request()->is('dashboard/pengalaman-organisasi/create') ? 'active' : '' }}">
                <span>Tambah Pengalaman Organisasi</span>
              </a>
            </li>
            <li>
              <a href="{{ url('/dashboard/pengalaman-organisasi/create') }}"
                class="sidebar-submenu-link {{ request()->is('dashboard/pengalaman-organisasi/create') ? 'active' : '' }}">
                <span>Kelola Pengalaman Kerja & Organisasi</span>
              </a>
            </li>
          </ul>
        </li>

        <!-- Dropdown: Sertifikat -->
        @php
        $isSertifikat = request()->routeIs('dashboard.admins.sertifikat.*');
        @endphp
        <li class="sidebar-menu-item has-dropdown {{ $isSertifikat ? 'open' : '' }}">
          <button type="button"
            class="sidebar-menu-link dropdown-toggle-btn"
            aria-expanded="{{ $isSertifikat ? 'true' : 'false' }}">
            <span class="link-title">
              <i class="fa-solid fa-folder-open"></i>
              <span>Sertifikat</span>
            </span>
            <i class="fa-solid fa-chevron-down arrow-icon"></i>
          </button>
          <ul class="sidebar-submenu">
            <li>
              <a href="{{ url('dashboard/dashboardadmins/tambahsertifikatpelatihan') }}"
                class="sidebar-submenu-link {{ request()->routeIs('dashboard.admins.sertifikat.create') ? 'active' : '' }}">
                <span>Tambah Sertifikasi</span>
              </a>
            </li>
          </ul>
        </li>

      </ul>
    </div>

  </div>
</aside>