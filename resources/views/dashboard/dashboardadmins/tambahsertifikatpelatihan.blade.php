<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>Tambah Sertifikat Pelatihan - ShandikaEdu</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/sertifikatpelatihan.css') }}">
</head>
<body>
  <div class="sertifikat-page-wrapper">
    <div class="sertifikat-card">
      <div class="sertifikat-header">
        <div class="sertifikat-header-icon">
          <i class="fa-solid fa-certificate"></i>
        </div>
        <div>
          <h1 class="sertifikat-title">Tambah Sertifikat Pelatihan</h1>
          <p class="sertifikat-subtitle">Simpan data sertifikat workshop, pelatihan, atau seminar beserta file dan tanggal diselenggarakan.</p>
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

      <form action="{{ route('admin.sertifikatpelatihan.store') }}" method="POST" enctype="multipart/form-data" id="tambahSertifikatForm" class="sertifikat-form" novalidate>
        @csrf

        <!-- Dropdown Jenis Kegiatan -->
        <div class="form-group">
          <label for="jenis_kegiatan" class="form-label">Jenis Kegiatan</label>
          @php $selectedJenis = old('jenis_kegiatan', ''); @endphp
          <select
            id="jenis_kegiatan"
            name="jenis_kegiatan"
            class="form-control form-select @error('jenis_kegiatan') is-invalid @enderror"
            required
          >
            <option value="">-- Pilih Jenis Kegiatan --</option>
            <option value="workshop" {{ $selectedJenis === 'workshop' ? 'selected' : '' }}>workshop</option>
            <option value="pelatihan" {{ $selectedJenis === 'pelatihan' ? 'selected' : '' }}>pelatihan</option>
            <option value="seminar" {{ $selectedJenis === 'seminar' ? 'selected' : '' }}>seminar</option>
          </select>
          <span class="client-error" id="error-jenis_kegiatan"></span>
          @error('jenis_kegiatan')
            <span class="server-error">{{ $message }}</span>
          @enderror
        </div>

        <!-- Nama File -->
        <div class="form-group">
          <label for="nama_file" class="form-label">nama file</label>
          <input
            type="text"
            id="nama_file"
            name="nama_file"
            class="form-control @error('nama_file') is-invalid @enderror"
            value="{{ old('nama_file') }}"
            placeholder="masukan nama file anda"
            required
          >
          <span class="client-error" id="error-nama_file"></span>
          @error('nama_file')
            <span class="server-error">{{ $message }}</span>
          @enderror
        </div>

        <!-- Nama Mata Kuliah -->
        <div class="form-group">
          <label for="nama_mata_kuliah" class="form-label">nama mata kuliah</label>
          <input
            type="text"
            id="nama_mata_kuliah"
            name="nama_mata_kuliah"
            class="form-control @error('nama_mata_kuliah') is-invalid @enderror"
            value="{{ old('nama_mata_kuliah') }}"
            placeholder="masukan nama mata kuliah anda"
            required
          >
          <span class="client-error" id="error-nama_mata_kuliah"></span>
          @error('nama_mata_kuliah')
            <span class="server-error">{{ $message }}</span>
          @enderror
        </div>

        <!-- Upload File -->
        <div class="form-group">
          <label for="file_sertifikat" class="form-label">upload file</label>
          <label for="file_sertifikat" class="file-dropzone @error('file_sertifikat') is-invalid @enderror" id="fileDropzone">
            <input
              type="file"
              id="file_sertifikat"
              name="file_sertifikat"
              class="file-input-hidden"
              accept=".pdf,.jpg,.jpeg,.png,.webp"
              required
            >
            <div class="file-dropzone-content">
              <i class="fa-solid fa-cloud-arrow-up file-icon"></i>
              <span class="file-title" id="fileNameDisplay">Pilih file sertifikat (PDF, JPG, PNG, WEBP)</span>
              <span class="file-meta" id="fileMetaDisplay">Maksimal ukuran file 5 MB</span>
            </div>
          </label>
          <span class="client-error" id="error-file_sertifikat"></span>
          @error('file_sertifikat')
            <span class="server-error">{{ $message }}</span>
          @enderror
        </div>

        <!-- Date Diselenggarakan -->
        <div class="form-group">
          <label for="tanggal_diselenggarakan" class="form-label">diselenggarakan</label>
          <input
            type="date"
            id="tanggal_diselenggarakan"
            name="tanggal_diselenggarakan"
            class="form-control @error('tanggal_diselenggarakan') is-invalid @enderror"
            value="{{ old('tanggal_diselenggarakan') }}"
            required
          >
          <span class="client-error" id="error-tanggal_diselenggarakan"></span>
          @error('tanggal_diselenggarakan')
            <span class="server-error">{{ $message }}</span>
          @enderror
        </div>

        <div class="sertifikat-actions">
          <button type="reset" class="btn btn-secondary" id="resetSertifikatBtn">
            <i class="fa-solid fa-rotate-left"></i>
            <span>Reset</span>
          </button>
          <button type="submit" class="btn btn-primary" id="submitSertifikatBtn">
            <i class="fa-solid fa-floppy-disk"></i>
            <span>Simpan Sertifikat</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <script src="{{ asset('js/sertifikatpelatihan.js') }}"></script>
</body>
</html>