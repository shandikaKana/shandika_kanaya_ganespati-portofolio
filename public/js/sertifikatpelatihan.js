document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('tambahSertifikatForm');
  const resetBtn = document.getElementById('resetSertifikatBtn');
  const jenisSelect = document.getElementById('jenis_kegiatan');
  const namaFileInput = document.getElementById('nama_file');
  const mataKuliahInput = document.getElementById('nama_mata_kuliah');
  const fileInput = document.getElementById('file_sertifikat');
  const dropzone = document.getElementById('fileDropzone');
  const fileNameDisplay = document.getElementById('fileNameDisplay');
  const fileMetaDisplay = document.getElementById('fileMetaDisplay');
  const tanggalInput = document.getElementById('tanggal_diselenggarakan');

  const maxSizeBytes = 5 * 1024 * 1024; // 5 MB
  const allowedExtensions = ['pdf', 'jpg', 'jpeg', 'png', 'webp'];

  const setFieldError = (inputEl, errorId, message) => {
    const errorEl = document.getElementById(errorId);
    if (inputEl) {
      inputEl.classList.toggle('is-invalid', Boolean(message));
    }
    if (errorEl) {
      errorEl.textContent = message || '';
    }
  };

  const formatFileSize = (bytes) => {
    if (bytes < 1024) return `${bytes} B`;
    if (bytes < 1024 * 1024) return `${(bytes / 1024).toFixed(1)} KB`;
    return `${(bytes / (1024 * 1024)).toFixed(2)} MB`;
  };

  const resetFileUI = () => {
    if (fileNameDisplay) {
      fileNameDisplay.textContent = 'Pilih file sertifikat (PDF, JPG, PNG, WEBP)';
    }
    if (fileMetaDisplay) {
      fileMetaDisplay.textContent = 'Maksimal ukuran file 5 MB';
    }
    dropzone?.classList.remove('has-file', 'is-invalid');
  };

  const validateFileInput = () => {
    const file = fileInput?.files?.[0];
    if (!file) {
      dropzone?.classList.remove('has-file');
      dropzone?.classList.add('is-invalid');
      setFieldError(null, 'error-file_sertifikat', 'File sertifikat wajib diunggah.');
      return false;
    }

    const ext = (file.name.split('.').pop() || '').toLowerCase();
    if (!allowedExtensions.includes(ext)) {
      dropzone?.classList.remove('has-file');
      dropzone?.classList.add('is-invalid');
      setFieldError(null, 'error-file_sertifikat', 'Format file harus PDF, JPG, JPEG, PNG, atau WEBP.');
      return false;
    }

    if (file.size > maxSizeBytes) {
      dropzone?.classList.remove('has-file');
      dropzone?.classList.add('is-invalid');
      setFieldError(null, 'error-file_sertifikat', 'Ukuran file maksimal 5 MB.');
      return false;
    }

    dropzone?.classList.remove('is-invalid');
    dropzone?.classList.add('has-file');
    if (fileNameDisplay) fileNameDisplay.textContent = file.name;
    if (fileMetaDisplay) fileMetaDisplay.textContent = `Ukuran: ${formatFileSize(file.size)}`;
    setFieldError(null, 'error-file_sertifikat', '');
    return true;
  };

  const validateForm = () => {
    let isValid = true;
    let firstInvalidEl = null;

    if (!jenisSelect?.value) {
      setFieldError(jenisSelect, 'error-jenis_kegiatan', 'Pilih jenis kegiatan (workshop, pelatihan, atau seminar).');
      isValid = false;
      firstInvalidEl = firstInvalidEl || jenisSelect;
    } else {
      setFieldError(jenisSelect, 'error-jenis_kegiatan', '');
    }

    if (!namaFileInput?.value.trim()) {
      setFieldError(namaFileInput, 'error-nama_file', 'Nama file wajib diisi.');
      isValid = false;
      firstInvalidEl = firstInvalidEl || namaFileInput;
    } else {
      setFieldError(namaFileInput, 'error-nama_file', '');
    }

    if (!mataKuliahInput?.value.trim()) {
      setFieldError(mataKuliahInput, 'error-nama_mata_kuliah', 'Nama mata kuliah wajib diisi.');
      isValid = false;
      firstInvalidEl = firstInvalidEl || mataKuliahInput;
    } else {
      setFieldError(mataKuliahInput, 'error-nama_mata_kuliah', '');
    }

    if (!validateFileInput()) {
      isValid = false;
      firstInvalidEl = firstInvalidEl || dropzone;
    }

    if (!tanggalInput?.value) {
      setFieldError(tanggalInput, 'error-tanggal_diselenggarakan', 'Tanggal diselenggarakan wajib diisi.');
      isValid = false;
      firstInvalidEl = firstInvalidEl || tanggalInput;
    } else {
      setFieldError(tanggalInput, 'error-tanggal_diselenggarakan', '');
    }

    return { isValid, firstInvalidEl };
  };

  jenisSelect?.addEventListener('change', () => {
    if (jenisSelect.value) setFieldError(jenisSelect, 'error-jenis_kegiatan', '');
  });

  namaFileInput?.addEventListener('input', () => {
    if (namaFileInput.value.trim()) setFieldError(namaFileInput, 'error-nama_file', '');
  });

  mataKuliahInput?.addEventListener('input', () => {
    if (mataKuliahInput.value.trim()) setFieldError(mataKuliahInput, 'error-nama_mata_kuliah', '');
  });

  fileInput?.addEventListener('change', validateFileInput);

  tanggalInput?.addEventListener('change', () => {
    if (tanggalInput.value) setFieldError(tanggalInput, 'error-tanggal_diselenggarakan', '');
  });

  if (dropzone && fileInput) {
    ['dragenter', 'dragover'].forEach((evt) => {
      dropzone.addEventListener(evt, (e) => {
        e.preventDefault();
        dropzone.classList.add('is-dragover');
      });
    });

    ['dragleave', 'drop'].forEach((evt) => {
      dropzone.addEventListener(evt, (e) => {
        e.preventDefault();
        dropzone.classList.remove('is-dragover');
      });
    });

    dropzone.addEventListener('drop', (e) => {
      if (e.dataTransfer?.files?.length) {
        fileInput.files = e.dataTransfer.files;
        validateFileInput();
      }
    });
  }

  form?.addEventListener('submit', (e) => {
    const { isValid, firstInvalidEl } = validateForm();
    if (!isValid) {
      e.preventDefault();
      firstInvalidEl?.focus();
    }
  });

  resetBtn?.addEventListener('click', () => {
    setTimeout(() => {
      document.querySelectorAll('.client-error').forEach((el) => {
        el.textContent = '';
      });
      document.querySelectorAll('.form-control.is-invalid').forEach((el) => {
        el.classList.remove('is-invalid');
      });
      resetFileUI();
    }, 0);
  });
});