<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>Tambah / Edit Akun Pribadi - ShandikaEdu</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/akunpribadi.css') }}">
</head>
<body>
  <div class="akun-page-wrapper">
    <div class="akun-card">
      <div class="akun-header">
        <div>
          <h1 class="akun-title">Tambah / Edit Akun Pribadi</h1>
          <p class="akun-subtitle">Unggah foto profil ke penyimpanan <code>storage/Profile</code>.</p>
        </div>
      </div>

      @if (session('success'))
        <div class="alert alert-success" role="alert">
          <i class="fa-solid fa-circle-check"></i>
          <span>{{ session('success') }}</span>
        </div>
      @endif

      @if ($errors->any())
        <div class="alert alert-error" role="alert">
          <i class="fa-solid fa-circle-exclamation"></i>
          <div>
            <strong>Periksa kembali isian form Anda:</strong>
            <ul>
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      @endif

      @php
        $existingFotoUrl = !empty($akun->foto_profil)
            ? route('admin.akunpribadi.foto', ['filename' => basename($akun->foto_profil)])
            : null;
      @endphp

      <form action="{{ route('admin.akunpribadi.store') }}" method="POST" enctype="multipart/form-data" id="tambahAkunPribadiForm" class="akun-form" novalidate>
        @csrf

        <!-- Pratinjau Circle Profile di Tengah -->
        <div class="profile-center-box compact">
          <div class="profile-circle-frame" id="previewCircleFrame">
            @if ($existingFotoUrl)
              <img src="{{ $existingFotoUrl }}" alt="Pratinjau Foto Profil" class="profile-circle-img" id="previewCircleImg">
              <div class="profile-circle-placeholder is-hidden" id="previewCirclePlaceholder">
                <i class="fa-solid fa-user"></i>
              </div>
            @else
              <img src="" alt="Pratinjau Foto Profil" class="profile-circle-img is-hidden" id="previewCircleImg">
              <div class="profile-circle-placeholder" id="previewCirclePlaceholder">
                <i class="fa-solid fa-user"></i>
              </div>
            @endif
          </div>
        </div>

        <!-- Upload Foto -->
        <div class="form-group">
          <label for="foto_profil" class="form-label">Upload Foto</label>
          <label for="foto_profil" class="upload-dropzone @error('foto_profil') is-invalid @enderror" id="fotoDropzone">
            <input
              type="file"
              id="foto_profil"
              name="foto_profil"
              class="file-input-hidden"
              accept=".jpg,.jpeg,.png,.webp"
            >
            <div class="upload-dropzone-content">
              <i class="fa-solid fa-camera upload-icon"></i>
              <span class="upload-title" id="fotoFileName">Pilih foto profil (JPG, JPEG, PNG, WEBP)</span>
              <span class="upload-hint" id="fotoFileMeta">Maksimal ukuran file 5 MB • Disimpan di storage/Profile</span>
            </div>
          </label>
          <span class="client-error" id="error-foto_profil"></span>
          @error('foto_profil')
            <span class="server-error">{{ $message }}</span>
          @enderror
        </div>

        <!-- Nama Lengkap -->
        <div class="form-group">
          <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
          <input
            type="text"
            id="nama_lengkap"
            name="nama_lengkap"
            class="form-control @error('nama_lengkap') is-invalid @enderror"
            value="{{ old('nama_lengkap', $akun->nama_lengkap ?? '') }}"
            placeholder="Masukkan nama lengkap Anda"
            required
          >
          <span class="client-error" id="error-nama_lengkap"></span>
          @error('nama_lengkap')
            <span class="server-error">{{ $message }}</span>
          @enderror
        </div>

        <!-- Email -->
        <div class="form-group">
          <label for="email" class="form-label">Email</label>
          <input
            type="email"
            id="email"
            name="email"
            class="form-control @error('email') is-invalid @enderror"
            value="{{ old('email', $akun->email ?? '') }}"
            placeholder="Masukkan email Anda"
          >
          <span class="client-error" id="error-email"></span>
          @error('email')
            <span class="server-error">{{ $message }}</span>
          @enderror
        </div>

        <!-- Jabatan / Status -->
        <div class="form-group">
          <label for="jabatan_atau_status" class="form-label">Jabatan / Status</label>
          <input
            type="text"
            id="jabatan_atau_status"
            name="jabatan_atau_status"
            class="form-control @error('jabatan_atau_status') is-invalid @enderror"
            value="{{ old('jabatan_atau_status', $akun->jabatan_atau_status ?? '') }}"
            placeholder="Contoh: Full-Stack Web Developer"
          >
          <span class="client-error" id="error-jabatan_atau_status"></span>
          @error('jabatan_atau_status')
            <span class="server-error">{{ $message }}</span>
          @enderror
        </div>

        <div class="akun-actions">
          <a href="{{ route('admin.akunpribadi.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali</span>
          </a>
          <button type="reset" class="btn btn-secondary" id="resetAkunBtn">
            <i class="fa-solid fa-rotate-left"></i>
            <span>Reset</span>
          </button>
          <button type="submit" class="btn btn-primary" id="submitAkunBtn">
            <i class="fa-solid fa-floppy-disk"></i>
            <span>Simpan Akun</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <script src="{{ asset('js/akunpribadi.js') }}"></script>
</body>
</html>