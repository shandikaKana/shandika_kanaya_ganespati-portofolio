<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>Tambah Pengalaman Kerja - ShandikaEdu</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/pengalamankerja.css') }}">
</head>
<body>
  <div class="kerja-page-wrapper">
    <div class="kerja-card">
      <div class="kerja-header">
        <div class="kerja-header-icon">
          <i class="fa-solid fa-building"></i>
        </div>
        <div>
          <h1 class="kerja-title">Tambah Pengalaman Kerja</h1>
          <p class="kerja-subtitle">Tambahkan riwayat perusahaan, devisi, serta tanggal mulai dan akhir bekerja.</p>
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

      <form action="{{ route('admin.pengalamankerja.store') }}" method="POST" id="tambahPengalamanKerjaForm" class="kerja-form" novalidate>
        @csrf

        <!-- Nama Perusahaan -->
        <div class="form-group">
          <label for="nama_perusahaan" class="form-label">nama perusahaan</label>
          <input
            type="text"
            id="nama_perusahaan"
            name="nama_perusahaan"
            class="form-control @error('nama_perusahaan') is-invalid @enderror"
            value="{{ old('nama_perusahaan') }}"
            placeholder="masukan nama perusahaan anda"
            required
          >
          <span class="client-error" id="error-nama_perusahaan"></span>
          @error('nama_perusahaan')
            <span class="server-error">{{ $message }}</span>
          @enderror
        </div>

        <!-- Devisi -->
        <div class="form-group">
          <label for="devisi" class="form-label">devisi</label>
          <input
            type="text"
            id="devisi"
            name="devisi"
            class="form-control @error('devisi') is-invalid @enderror"
            value="{{ old('devisi') }}"
            placeholder="masukan devisi anda"
            required
          >
          <span class="client-error" id="error-devisi"></span>
          @error('devisi')
            <span class="server-error">{{ $message }}</span>
          @enderror
        </div>

        <!-- Date Mulai Bekerja & Date Akhir Bekerja -->
        <div class="date-grid">
          <div class="form-group">
            <label for="mulai_bekerja" class="form-label">mulai bekerja</label>
            <input
              type="date"
              id="mulai_bekerja"
              name="mulai_bekerja"
              class="form-control @error('mulai_bekerja') is-invalid @enderror"
              value="{{ old('mulai_bekerja') }}"
              required
            >
            <span class="client-error" id="error-mulai_bekerja"></span>
            @error('mulai_bekerja')
              <span class="server-error">{{ $message }}</span>
            @enderror
          </div>

          <div class="form-group">
            <label for="akhir_bekerja" class="form-label">akhir bekerja</label>
            <input
              type="date"
              id="akhir_bekerja"
              name="akhir_bekerja"
              class="form-control @error('akhir_bekerja') is-invalid @enderror"
              value="{{ old('akhir_bekerja') }}"
            >
            <span class="client-error" id="error-akhir_bekerja"></span>
            @error('akhir_bekerja')
              <span class="server-error">{{ $message }}</span>
            @enderror
          </div>
        </div>

        <div class="kerja-actions">
          <button type="reset" class="btn btn-secondary" id="resetKerjaBtn">
            <i class="fa-solid fa-rotate-left"></i>
            <span>Reset</span>
          </button>
          <button type="submit" class="btn btn-primary" id="submitKerjaBtn">
            <i class="fa-solid fa-floppy-disk"></i>
            <span>Simpan Pengalaman Kerja</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <script src="{{ asset('js/pengalamankerja.js') }}"></script>
</body>
</html>