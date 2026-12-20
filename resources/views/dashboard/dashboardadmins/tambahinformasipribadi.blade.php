<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>Tambah Informasi Pribadi - ShandikaEdu</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/informasipribadi.css') }}">
</head>
<body>
  <div class="profil-page-wrapper">
    <div class="profil-card">
      <div class="profil-header">
        <div class="profil-header-icon">
          <i class="fa-solid fa-user-tie"></i>
        </div>
        <div>
          <h1 class="profil-title">Tambah Informasi Pribadi</h1>
          <p class="profil-subtitle">Lengkapi data pendidikan, domisili, ringkasan profil, dan keahlian utama.</p>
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

      <form action="{{ route('admin.informasipribadi.store') }}" method="POST" id="tambahInformasiPribadiForm" class="profil-form" novalidate>
        @csrf

        <!-- SECTION 1: INFORMASI PRIBADI -->
        <fieldset class="form-section">
          <legend class="section-heading">
            <i class="fa-solid fa-id-card"></i>
            <span>Informasi Pribadi</span>
          </legend>

          <!-- Nama Lengkap -->
          <div class="form-group">
            <label for="nama_lengkap" class="form-label">nama lengkap</label>
            <input
              type="text"
              id="nama_lengkap"
              name="nama_lengkap"
              class="form-control @error('nama_lengkap') is-invalid @enderror"
              value="{{ old('nama_lengkap') }}"
              placeholder="masukan nama lengkap anda"
              required
            >
            <span class="client-error" id="error-nama_lengkap"></span>
            @error('nama_lengkap')
              <span class="server-error">{{ $message }}</span>
            @enderror
          </div>

          <!-- Pendidikan Pertama -->
          <div class="form-group">
            <label for="pendidikan_pertama" class="form-label">Pendidikan pertama</label>
            <input
              type="text"
              id="pendidikan_pertama"
              name="pendidikan_pertama"
              class="form-control @error('pendidikan_pertama') is-invalid @enderror"
              value="{{ old('pendidikan_pertama') }}"
              placeholder="masukan Pendidikan pertama anda"
            >
            <span class="client-error" id="error-pendidikan_pertama"></span>
            @error('pendidikan_pertama')
              <span class="server-error">{{ $message }}</span>
            @enderror
          </div>

          <!-- Pendidikan Kedua -->
          <div class="form-group">
            <label for="pendidikan_kedua" class="form-label">Pendidikan kedua</label>
            <input
              type="text"
              id="pendidikan_kedua"
              name="pendidikan_kedua"
              class="form-control @error('pendidikan_kedua') is-invalid @enderror"
              value="{{ old('pendidikan_kedua') }}"
              placeholder="masukan Pendidikan kedua anda"
            >
            <span class="client-error" id="error-pendidikan_kedua"></span>
            @error('pendidikan_kedua')
              <span class="server-error">{{ $message }}</span>
            @enderror
          </div>

          <!-- Pendidikan Ketiga -->
          <div class="form-group">
            <label for="pendidikan_ketiga" class="form-label">Pendidikan ketiga</label>
            <input
              type="text"
              id="pendidikan_ketiga"
              name="pendidikan_ketiga"
              class="form-control @error('pendidikan_ketiga') is-invalid @enderror"
              value="{{ old('pendidikan_ketiga') }}"
              placeholder="masukan Pendidikan ketiga anda"
            >
            <span class="client-error" id="error-pendidikan_ketiga"></span>
            @error('pendidikan_ketiga')
              <span class="server-error">{{ $message }}</span>
            @enderror
          </div>

          <!-- Domisili: Dropdown Semua Wilayah & Dropdown Semua Negara -->
          <div class="form-group">
            <span class="form-label">Domisili</span>
            <div class="domisili-grid">
              <div class="sub-field">
                <label for="domisili_wilayah" class="sub-label">Wilayah / Provinsi</label>
                <select
                  id="domisili_wilayah"
                  name="domisili_wilayah"
                  class="form-control form-select @error('domisili_wilayah') is-invalid @enderror"
                  data-old="{{ old('domisili_wilayah') }}"
                >
                  <option value="">-- Pilih Wilayah --</option>
                </select>
                <span class="client-error" id="error-domisili_wilayah"></span>
                @error('domisili_wilayah')
                  <span class="server-error">{{ $message }}</span>
                @enderror
              </div>

              <div class="sub-field">
                <label for="domisili_negara" class="sub-label">Negara</label>
                <select
                  id="domisili_negara"
                  name="domisili_negara"
                  class="form-control form-select @error('domisili_negara') is-invalid @enderror"
                  data-old="{{ old('domisili_negara', 'Indonesia') }}"
                >
                  <option value="">-- Pilih Negara --</option>
                </select>
                <span class="client-error" id="error-domisili_negara"></span>
                @error('domisili_negara')
                  <span class="server-error">{{ $message }}</span>
                @enderror
              </div>
            </div>
          </div>
        </fieldset>

        <!-- SECTION 2: RINGKASAN PRIBADI -->
        <fieldset class="form-section">
          <legend class="section-heading">
            <i class="fa-solid fa-file-lines"></i>
            <span>Ringkasan Pribadi</span>
          </legend>

          <!-- Ringkasan Profile -->
          <div class="form-group">
            <label for="ringkasan_profile" class="form-label">ringkasan profile</label>
            <textarea
              id="ringkasan_profile"
              name="ringkasan_profile"
              rows="4"
              class="form-control form-textarea @error('ringkasan_profile') is-invalid @enderror"
              placeholder="masukan ringkasan profile anda"
            >{{ old('ringkasan_profile') }}</textarea>
            <span class="client-error" id="error-ringkasan_profile"></span>
            @error('ringkasan_profile')
              <span class="server-error">{{ $message }}</span>
            @enderror
          </div>

          <!-- Skill (Radio) -->
          <div class="form-group">
            <span class="form-label">skill</span>
            <div class="radio-group" role="radiogroup" aria-label="Skill">
              @php $selectedSkill = old('skill'); @endphp

              <label class="radio-card" for="skill_laravel">
                <input
                  type="radio"
                  id="skill_laravel"
                  name="skill"
                  value="laravel"
                  {{ $selectedSkill === 'laravel' ? 'checked' : '' }}
                >
                <span class="radio-custom"></span>
                <span class="radio-text">laravel</span>
              </label>

              <label class="radio-card" for="skill_uiux">
                <input
                  type="radio"
                  id="skill_uiux"
                  name="skill"
                  value="ui/ux"
                  {{ $selectedSkill === 'ui/ux' ? 'checked' : '' }}
                >
                <span class="radio-custom"></span>
                <span class="radio-text">ui/ux</span>
              </label>

              <label class="radio-card" for="skill_htmlcss">
                <input
                  type="radio"
                  id="skill_htmlcss"
                  name="skill"
                  value="html, css"
                  {{ $selectedSkill === 'html, css' ? 'checked' : '' }}
                >
                <span class="radio-custom"></span>
                <span class="radio-text">html, css</span>
              </label>
            </div>
            <span class="client-error" id="error-skill"></span>
            @error('skill')
              <span class="server-error">{{ $message }}</span>
            @enderror
          </div>
        </fieldset>

        <div class="profil-actions">
          <button type="reset" class="btn btn-secondary" id="resetProfilBtn">
            <i class="fa-solid fa-rotate-left"></i>
            <span>Reset</span>
          </button>
          <button type="submit" class="btn btn-primary" id="submitProfilBtn">
            <i class="fa-solid fa-floppy-disk"></i>
            <span>Simpan Informasi Pribadi</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <script src="{{ asset('js/informasipribadi.js') }}"></script>
</body>
</html>