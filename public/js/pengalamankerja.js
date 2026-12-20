document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('tambahPengalamanKerjaForm');
  const resetBtn = document.getElementById('resetKerjaBtn');
  const perusahaanInput = document.getElementById('nama_perusahaan');
  const devisiInput = document.getElementById('devisi');
  const mulaiInput = document.getElementById('mulai_bekerja');
  const akhirInput = document.getElementById('akhir_bekerja');

  const setFieldError = (inputEl, errorId, message) => {
    const errorEl = document.getElementById(errorId);
    if (inputEl) {
      inputEl.classList.toggle('is-invalid', Boolean(message));
    }
    if (errorEl) {
      errorEl.textContent = message || '';
    }
  };

  const syncMinEndDate = () => {
    if (mulaiInput && akhirInput) {
      akhirInput.min = mulaiInput.value || '';
    }
  };

  const validateForm = () => {
    let isValid = true;
    let firstInvalidEl = null;

    if (!perusahaanInput?.value.trim()) {
      setFieldError(perusahaanInput, 'error-nama_perusahaan', 'Nama perusahaan wajib diisi.');
      isValid = false;
      firstInvalidEl = firstInvalidEl || perusahaanInput;
    } else {
      setFieldError(perusahaanInput, 'error-nama_perusahaan', '');
    }

    if (!devisiInput?.value.trim()) {
      setFieldError(devisiInput, 'error-devisi', 'Devisi wajib diisi.');
      isValid = false;
      firstInvalidEl = firstInvalidEl || devisiInput;
    } else {
      setFieldError(devisiInput, 'error-devisi', '');
    }

    if (!mulaiInput?.value) {
      setFieldError(mulaiInput, 'error-mulai_bekerja', 'Tanggal mulai bekerja wajib diisi.');
      isValid = false;
      firstInvalidEl = firstInvalidEl || mulaiInput;
    } else {
      setFieldError(mulaiInput, 'error-mulai_bekerja', '');
    }

    if (mulaiInput?.value && akhirInput?.value && akhirInput.value < mulaiInput.value) {
      setFieldError(akhirInput, 'error-akhir_bekerja', 'Tanggal akhir bekerja tidak boleh sebelum mulai bekerja.');
      isValid = false;
      firstInvalidEl = firstInvalidEl || akhirInput;
    } else {
      setFieldError(akhirInput, 'error-akhir_bekerja', '');
    }

    return { isValid, firstInvalidEl };
  };

  syncMinEndDate();

  perusahaanInput?.addEventListener('input', () => {
    if (perusahaanInput.value.trim()) {
      setFieldError(perusahaanInput, 'error-nama_perusahaan', '');
    }
  });

  devisiInput?.addEventListener('input', () => {
    if (devisiInput.value.trim()) {
      setFieldError(devisiInput, 'error-devisi', '');
    }
  });

  mulaiInput?.addEventListener('change', () => {
    syncMinEndDate();
    if (mulaiInput.value) {
      setFieldError(mulaiInput, 'error-mulai_bekerja', '');
    }
    if (akhirInput?.value && akhirInput.value >= mulaiInput.value) {
      setFieldError(akhirInput, 'error-akhir_bekerja', '');
    }
  });

  akhirInput?.addEventListener('change', () => {
    if (!mulaiInput?.value || !akhirInput.value || akhirInput.value >= mulaiInput.value) {
      setFieldError(akhirInput, 'error-akhir_bekerja', '');
    }
  });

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
      if (akhirInput) akhirInput.min = '';
    }, 0);
  });
});