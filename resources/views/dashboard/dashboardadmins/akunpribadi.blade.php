<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>Akun Pribadi - ShandikaEdu</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/akunpribadi.css') }}">
</head>
<body>
  <div class="akun-page-wrapper">
    <div class="akun-card">
      <div class="akun-header">
        <h1 class="akun-title">Akun Pribadi</h1>
        <p class="akun-subtitle">Kelola foto profil dan informasi akun pribadi Anda.</p>
      </div>

      @if (session('success'))
        <div class="alert alert-success" role="alert">
          <i class="fa-solid fa-circle-check"></i>
          <span>{{ session('success') }}</span>
        </div>
      @endif

      @php
        $fotoProfilUrl = !empty($akun->foto_profil)
            ? route('admin.akunpribadi.foto', ['filename' => basename($akun->foto_profil)])
            : null;
      @endphp

      <!-- Circle Profile di Tengah -->
      <div class="profile-center-box">
        <div class="profile-circle-frame" aria-label="Foto Profil">
          @if ($fotoProfilUrl)
            <img src="{{ $fotoProfilUrl }}" alt="Foto Profil {{ $akun->nama_lengkap ?? 'Akun Pribadi' }}" class="profile-circle-img">
          @else
            <div class="profile-circle-placeholder">
              <i class="fa-solid fa-user"></i>
            </div>
          @endif
        </div>

        <div class="profile-meta">
          <h2 class="profile-name">{{ $akun->nama_lengkap ?? 'Nama Akun Pribadi' }}</h2>
          <p class="profile-role">{{ $akun->jabatan_atau_status ?? 'Administrator Portofolio' }}</p>
          @if (!empty($akun->email))
            <p class="profile-email">{{ $akun->email }}</p>
          @endif
        </div>

        <!-- Button Edit Profile di Tengah -->
        <div class="edit-profile-btn-wrapper">
          <a href="{{ route('admin.akunpribadi.create') }}" class="btn btn-primary btn-edit-profile" id="editProfileBtn">
            <i class="fa-solid fa-pen-to-square"></i>
            <span>Edit Profile</span>
          </a>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('js/akunpribadi.js') }}"></script>
</body>
</html>