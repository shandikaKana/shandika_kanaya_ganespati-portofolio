<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>Tambah Media Sosial - ShandikaEdu</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/mediasosial.css') }}">
</head>
<body>
  <div class="sosmed-page-wrapper">
    <div class="sosmed-card">
      <div class="sosmed-header">
        <div class="sosmed-header-icon">
          <i class="fa-solid fa-share-nodes"></i>
        </div>
        <div>
          <h1 class="sosmed-title">Tambah Media Sosial</h1>
          <p class="sosmed-subtitle">Masukkan tautan profil media sosial yang akan ditampilkan pada halaman portofolio.</p>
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
            <strong>Periksa kembali input Anda:</strong>
            <ul>
              @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
              @endforeach
            </ul>
          </div>
        </div>
      @endif

      <form action="{{ route('admin.mediasosial.store') }}" method="POST" id="tambahMediasosialForm" class="sosmed-form" novalidate>
        @csrf

        <!-- WhatsApp -->
        <div class="form-group" data-platform="whatsapp">
          <label for="whatsapp" class="form-label">
            <span class="label-badge wa"><i class="fa-brands fa-whatsapp"></i></span>
            <span>whatsapp</span>
          </label>
          <div class="input-wrapper">
            <input
              type="url"
              id="whatsapp"
              name="whatsapp"
              class="form-control @error('whatsapp') is-invalid @enderror"
              value="{{ old('whatsapp') }}"
              placeholder="https://wa.me/+62-xxx-xxxx-xxxx"
              autocomplete="url"
            >
            <a href="#" target="_blank" rel="noopener noreferrer" class="preview-link-btn" id="preview-whatsapp" title="Buka link WhatsApp" aria-label="Buka link WhatsApp">
              <i class="fa-solid fa-arrow-up-right-from-square"></i>
            </a>
          </div>
          <span class="form-hint">Contoh: <code>https://wa.me/+62-812-3456-7890</code></span>
          <span class="client-error" id="error-whatsapp"></span>
          @error('whatsapp')
            <span class="server-error">{{ $message }}</span>
          @enderror
        </div>

        <!-- Instagram -->
        <div class="form-group" data-platform="instagram">
          <label for="instagram" class="form-label">
            <span class="label-badge ig"><i class="fa-brands fa-instagram"></i></span>
            <span>instagram</span>
          </label>
          <div class="input-wrapper">
            <input
              type="url"
              id="instagram"
              name="instagram"
              class="form-control @error('instagram') is-invalid @enderror"
              value="{{ old('instagram') }}"
              placeholder="https://www.instagram.com/@username"
              autocomplete="url"
            >
            <a href="#" target="_blank" rel="noopener noreferrer" class="preview-link-btn" id="preview-instagram" title="Buka link Instagram" aria-label="Buka link Instagram">
              <i class="fa-solid fa-arrow-up-right-from-square"></i>
            </a>
          </div>
          <span class="form-hint">Contoh: <code>https://www.instagram.com/@username</code></span>
          <span class="client-error" id="error-instagram"></span>
          @error('instagram')
            <span class="server-error">{{ $message }}</span>
          @enderror
        </div>

        <!-- TikTok -->
        <div class="form-group" data-platform="tiktok">
          <label for="tiktok" class="form-label">
            <span class="label-badge tt"><i class="fa-brands fa-tiktok"></i></span>
            <span>tiktok</span>
          </label>
          <div class="input-wrapper">
            <input
              type="url"
              id="tiktok"
              name="tiktok"
              class="form-control @error('tiktok') is-invalid @enderror"
              value="{{ old('tiktok') }}"
              placeholder="https://www.tiktok.com/@username"
              autocomplete="url"
            >
            <a href="#" target="_blank" rel="noopener noreferrer" class="preview-link-btn" id="preview-tiktok" title="Buka link TikTok" aria-label="Buka link TikTok">
              <i class="fa-solid fa-arrow-up-right-from-square"></i>
            </a>
          </div>
          <span class="form-hint">Contoh: <code>https://www.tiktok.com/@username</code></span>
          <span class="client-error" id="error-tiktok"></span>
          @error('tiktok')
            <span class="server-error">{{ $message }}</span>
          @enderror
        </div>

        <!-- GitHub -->
        <div class="form-group" data-platform="github">
          <label for="github" class="form-label">
            <span class="label-badge gh"><i class="fa-brands fa-github"></i></span>
            <span>github</span>
          </label>
          <div class="input-wrapper">
            <input
              type="url"
              id="github"
              name="github"
              class="form-control @error('github') is-invalid @enderror"
              value="{{ old('github') }}"
              placeholder="https://github.com/@username"
              autocomplete="url"
            >
            <a href="#" target="_blank" rel="noopener noreferrer" class="preview-link-btn" id="preview-github" title="Buka link GitHub" aria-label="Buka link GitHub">
              <i class="fa-solid fa-arrow-up-right-from-square"></i>
            </a>
          </div>
          <span class="form-hint">Contoh: <code>https://github.com/@username</code></span>
          <span class="client-error" id="error-github"></span>
          @error('github')
            <span class="server-error">{{ $message }}</span>
          @enderror
        </div>

        <div class="sosmed-actions">
          <button type="reset" class="btn btn-secondary" id="resetSosmedBtn">
            <i class="fa-solid fa-rotate-left"></i>
            <span>Reset</span>
          </button>
          <button type="submit" class="btn btn-primary" id="submitSosmedBtn">
            <i class="fa-solid fa-floppy-disk"></i>
            <span>Simpan Media Sosial</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <script src="{{ asset('js/mediasosial.js') }}"></script>
</body>
</html>