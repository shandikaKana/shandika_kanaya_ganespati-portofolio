<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>Tambah Info Program Kuliah - Admin Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/infoprogramkuliah.css') }}">
</head>
<body>

<div class="page-wrapper">
    <!-- CARD FORM TAMBAH -->
    <div class="card">
        <div class="card-header">
            <h1 class="card-title">
                <i class="fa-solid fa-graduation-cap"></i>
                Tambah Info Program Kuliah
            </h1>
            <p class="card-subtitle">Pilih jenjang pendidikan dan program studi / jurusan perkuliahan yang tersedia.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                <i class="fa-solid fa-circle-check"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                <i class="fa-solid fa-triangle-exclamation"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form action="{{ route('admin.infoprogramkuliah.store') }}" method="POST" id="formProgramKuliah">
            @csrf

            <div class="form-grid">
                <!-- FIELD: JENJANG -->
                <div class="form-group">
                    <label for="jenjang" class="form-label">jenjang <span class="required">*</span></label>
                    <div class="select-wrapper jenjang-offset">
                        <select name="jenjang" id="jenjang" class="form-control" required>
                            <option value="" disabled {{ old('jenjang') ? '' : 'selected' }}>-- Pilih Jenjang --</option>
                            @foreach(['S1', 'S2', 'S3', 'D1', 'D2', 'D3', 'D4'] as $itemJenjang)
                                <option value="{{ $itemJenjang }}" {{ old('jenjang') == $itemJenjang ? 'selected' : '' }}>
                                    {{ strtolower($itemJenjang) }} ({{ $itemJenjang }})
                                </option>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down select-icon"></i>
                    </div>
                    @error('jenjang')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>

                <!-- FIELD: JURUSAN -->
                <div class="form-group">
                    <label for="jurusan" class="form-label">jurusan <span class="required">*</span></label>

                    <!-- Filter Pencarian Jurusan -->
                    <div class="search-jurusan-box">
                        <i class="fa-solid fa-magnifying-glass icon-left"></i>
                        <input
                            type="text"
                            id="searchJurusan"
                            class="search-jurusan-input"
                            placeholder="Ketik untuk mencari jurusan (misal: Informatika, Manajemen, Hukum)..."
                            autocomplete="off"
                        >
                        <button type="button" id="clearSearch" class="clear-btn" title="Hapus pencarian">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>

                    <div class="select-wrapper">
                        <select name="jurusan" id="jurusan" class="form-control" required>
                            <option value="" disabled {{ old('jurusan') ? '' : 'selected' }}>-- Pilih Jurusan Perkuliahan --</option>
                            @foreach($jurusanList as $kategori => $daftarJurusan)
                                <optgroup label="{{ $kategori }}">
                                    @foreach($daftarJurusan as $namaJurusan)
                                        <option value="{{ $namaJurusan }}" {{ old('jurusan') == $namaJurusan ? 'selected' : '' }}>
                                            {{ $namaJurusan }}
                                        </option>
                                    @endforeach
                                </optgroup>
                            @endforeach
                        </select>
                        <i class="fa-solid fa-chevron-down select-icon"></i>
                    </div>
                    @error('jurusan')
                        <span class="error-text">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <!-- LIVE PREVIEW PILIHAN -->
            <div class="preview-box" style="margin-top: 20px;">
                <span class="preview-label"><i class="fa-regular fa-eye"></i> Pratinjau Program Terpilih:</span>
                <span class="preview-value" id="previewText">Belum ada pilihan</span>
            </div>

            <!-- ACTION BUTTONS -->
            <div class="form-actions" style="margin-top: 22px;">
                <button type="reset" class="btn btn-secondary" id="btnReset">
                    <i class="fa-solid fa-rotate-left"></i> Reset
                </button>
                <button type="submit" class="btn btn-primary">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Program Kuliah
                </button>
            </div>
        </form>
    </div>

    <!-- CARD RIWAYAT DATA TERSIMPAN -->
    <div class="card">
        <div class="card-header" style="margin-bottom: 16px; padding-bottom: 12px;">
            <h2 class="card-title" style="font-size: 1.1rem;">
                <i class="fa-solid fa-list-check"></i>
                Daftar Program Kuliah Tersimpan ({{ $riwayatProgram->count() }})
            </h2>
        </div>

        <div class="table-responsive">
            <table>
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th style="width: 110px;">Jenjang</th>
                        <th>Jurusan</th>
                        <th style="width: 90px; text-align: center;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($riwayatProgram as $index => $row)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td><span class="badge-jenjang">{{ $row->jenjang }}</span></td>
                            <td>{{ $row->jurusan }}</td>
                            <td style="text-align: center;">
                                <form action="{{ route('admin.infoprogramkuliah.destroy', $row->id) }}" method="POST" onsubmit="return confirm('Hapus program kuliah ini?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-delete" title="Hapus">
                                        <i class="fa-solid fa-trash"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; color: #64748b; padding: 24px;">
                                Belum ada data program kuliah yang ditambahkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>