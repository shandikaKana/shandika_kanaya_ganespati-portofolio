document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('tambahAkunPribadiForm');
  const resetBtn = document.getElementById('resetAkunBtn');
  const fotoInput = document.getElementById('foto_profil');
  const dropzone = document.getElementById('fotoDropzone');
  const fotoFileName = document.getElementById('fotoFileName');
  const fotoFileMeta = document.getElementById('fotoFileMeta');
  const previewImg = document.getElementById('previewCircleImg');
  const previewPlaceholder = document.getElementById('previewCirclePlaceholder');
  const namaInput = document.getElementById('nama_lengkap');

  const maxSizeBytes = 5 * 1024 * 1024; // 5 MB
  const allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
  const initialSrc = previewImg?.getAttribute('src') || '';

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

  const handlePhotoChange = () => {
    const file = fotoInput?.files?.[0];
    if (!file) return;

    const ext = (file.name.split('.').pop() || '').toLowerCase();
    if (!allowedExtensions.includes(ext)) {
      dropzone?.classList.remove('has-file');
      dropzone?.classList.add('is-invalid');
      setFieldError(null, 'error-foto_profil', 'Format foto harus JPG, JPEG, PNG, atau WEBP.');
      fotoInput.value = '';
      return false;
    }

    if (file.size > maxSizeBytes) {
      dropzone?.classList.remove('has-file');
      dropzone?.classList.add('is-invalid');
      setFieldError(null, 'error-foto_profil', 'Ukuran foto maksimal 5 MB.');
      fotoInput.value = '';
      return false;
    }

    dropzone?.classList.remove('is-invalid');
    dropzone?.classList.add('has-file');
    if (fotoFileName) fotoFileName.textContent = file.name;
    if (fotoFileMeta) fotoFileMeta.textContent = `Ukuran: ${formatFileSize(file.size)}`;
    setFieldError(null, 'error-foto_profil', '');

    const reader = new FileReader();
    reader.onload = (e) => {
      if (previewImg && e.target?.result) {
        previewImg.src = e.target.result;
        previewImg.classList.remove('is-hidden');
        previewPlaceholder?.classList.add('is-hidden');
      }
    };
    reader.readAsDataURL(file);
    return true;
  };

  fotoInput?.addEventListener('change', handlePhotoChange);

  if (dropzone && fotoInput) {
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
        fotoInput.files = e.dataTransfer.files;
        handlePhotoChange();
      }
    });
  }

  namaInput?.addEventListener('input', () => {
    if (namaInput.value.trim()) {
      setFieldError(namaInput, 'error-nama_lengkap', '');
    }
  });

  form?.addEventListener('submit', (e) => {
    let isValid = true;
    let firstInvalidEl = null;

    if (!namaInput?.value.trim()) {
      setFieldError(namaInput, 'error-nama_lengkap', 'Nama lengkap wajib diisi.');
      isValid = false;
      firstInvalidEl = firstInvalidEl || namaInput;
    } else {
      setFieldError(namaInput, 'error-nama_lengkap', '');
    }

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
      document.querySelectorAll('.form-control.is-invalid, .upload-dropzone.is-invalid, .upload-dropzone.has-file')
        .forEach((el) => el.classList.remove('is-invalid', 'has-file'));

      if (fotoFileName) fotoFileName.textContent = 'Pilih foto profil (JPG, JPEG, PNG, WEBP)';
      if (fotoFileMeta) fotoFileMeta.textContent = 'Maksimal ukuran file 5 MB • Disimpan di storage/Profile';

      if (previewImg) {
        if (initialSrc) {
          previewImg.src = initialSrc;
          previewImg.classList.remove('is-hidden');
          previewPlaceholder?.classList.add('is-hidden');
        } else {
          previewImg.src = '';
          previewImg.classList.add('is-hidden');
          previewPlaceholder?.classList.remove('is-hidden');
        }
      }
    }, 0);
  });
});