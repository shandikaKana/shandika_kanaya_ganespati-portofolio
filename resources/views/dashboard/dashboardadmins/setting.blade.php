<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>Setting Akun - ShandikaEdu</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/settingakun.css') }}">
</head>
<body>
  <div class="setting-page-wrapper">
    <div class="setting-card">
      <div class="setting-header">
        <div class="setting-header-icon">
          <i class="fa-solid fa-gear"></i>
        </div>
        <div>
          <h1 class="setting-title">Setting Akun</h1>
          <p class="setting-subtitle">Kelola pengaturan akun aktif dan akun aktifitas pada portofolio.</p>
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

      <form action="{{ route('admin.setting.store') }}" method="POST" id="settingUtamaForm" class="setting-form" novalidate>
        @csrf

        <div class="mb-3 form-group">
          <label class="form-label fw-bold" for="setting_akun_aktif">setting akun aktif</label>
          <input
            type="text"
            id="setting_akun_aktif"
            name="setting_akun_aktif"
            class="form-control @error('setting_akun_aktif') is-invalid @enderror"
            value="{{ old('setting_akun_aktif', $setting->setting_akun_aktif ?? '') }}"
            placeholder="Masukkan judul setting akun aktif"
            required
          >
          <span class="client-error" id="error-setting_akun_aktif"></span>
          @error('setting_akun_aktif')
            <span class="server-error">{{ $message }}</span>
          @enderror
        </div>

        <div class="mb-3 form-group">
          <label class="form-label fw-bold" for="login_owner_title">setting akun aktifitas</label>
          <input
            type="text"
            id="login_owner_title"
            name="login_owner_title"
            class="form-control @error('login_owner_title') is-invalid @enderror"
            value="{{ old('login_owner_title', $setting->login_owner_title ?? '') }}"
            placeholder="Masukkan judul setting akun aktifitas"
            required
          >
          <span class="client-error" id="error-login_owner_title"></span>
          @error('login_owner_title')
            <span class="server-error">{{ $message }}</span>
          @enderror
        </div>

        <div class="subpage-links">
          <a href="{{ route('admin.settingakunaktifitas.index') }}" class="subpage-link-card">
            <i class="fa-solid fa-clock"></i>
            <span>Buka Setting Akun Aktifitas</span>
          </a>
        </div>

        <div class="setting-actions">
          <button type="reset" class="btn btn-secondary" id="resetSettingBtn">
            <i class="fa-solid fa-rotate-left"></i>
            <span>Reset</span>
          </button>
          <button type="submit" class="btn btn-primary" id="submitSettingBtn">
            <i class="fa-solid fa-floppy-disk"></i>
            <span>Simpan Setting</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <script src="{{ asset('js/settingakun.js') }}"></script>
</body>
</html>