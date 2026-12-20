document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('tambahMediasosialForm');
  const resetBtn = document.getElementById('resetSosmedBtn');

  const platforms = [
    {
      id: 'whatsapp',
      label: 'whatsapp',
      domains: ['wa.me', 'api.whatsapp.com', 'whatsapp.com']
    },
    {
      id: 'instagram',
      label: 'instagram',
      domains: ['instagram.com', 'www.instagram.com']
    },
    {
      id: 'tiktok',
      label: 'tiktok',
      domains: ['tiktok.com', 'www.tiktok.com']
    },
    {
      id: 'github',
      label: 'github',
      domains: ['github.com', 'www.github.com']
    }
  ];

  const isValidUrlFormat = (value) => {
    try {
      const parsed = new URL(value.trim());
      return parsed.protocol === 'https:' || parsed.protocol === 'http:';
    } catch {
      return false;
    }
  };

  const matchesDomain = (value, allowedDomains) => {
    try {
      const hostname = new URL(value.trim()).hostname.toLowerCase();
      return allowedDomains.some((domain) => hostname === domain || hostname.endsWith(`.${domain}`));
    } catch {
      return false;
    }
  };

  const updatePreviewButton = (input, previewBtn) => {
    if (!previewBtn) return;
    const val = input.value.trim();
    if (isValidUrlFormat(val)) {
      previewBtn.href = val;
      previewBtn.classList.add('is-ready');
    } else {
      previewBtn.href = '#';
      previewBtn.classList.remove('is-ready');
    }
  };

  const validatePlatformInput = (platform) => {
    const input = document.getElementById(platform.id);
    const errorEl = document.getElementById(`error-${platform.id}`);
    const previewBtn = document.getElementById(`preview-${platform.id}`);
    if (!input || !errorEl) return true;

    const val = input.value.trim();
    updatePreviewButton(input, previewBtn);

    if (!val) {
      input.classList.remove('is-invalid');
      errorEl.textContent = '';
      return true; // Kosongkan jika opsional; ubah ke false jika wajib diisi semua
    }

    if (!isValidUrlFormat(val)) {
      input.classList.add('is-invalid');
      errorEl.textContent = `Format link ${platform.label} tidak valid (harus diawali https://).`;
      return false;
    }

    if (!matchesDomain(val, platform.domains)) {
      input.classList.add('is-invalid');
      errorEl.textContent = `Link ${platform.label} harus menggunakan domain ${platform.domains[0]}.`;
      return false;
    }

    input.classList.remove('is-invalid');
    errorEl.textContent = '';
    return true;
  };

  platforms.forEach((platform) => {
    const input = document.getElementById(platform.id);
    if (!input) return;

    validatePlatformInput(platform);

    input.addEventListener('input', () => validatePlatformInput(platform));
    input.addEventListener('blur', () => validatePlatformInput(platform));
  });

  form?.addEventListener('submit', (e) => {
    let allValid = true;
    let filledCount = 0;

    platforms.forEach((platform) => {
      const input = document.getElementById(platform.id);
      if (input && input.value.trim() !== '') {
        filledCount++;
      }
      if (!validatePlatformInput(platform)) {
        allValid = false;
      }
    });

    if (filledCount === 0) {
      e.preventDefault();
      const firstInput = document.getElementById('whatsapp');
      const firstError = document.getElementById('error-whatsapp');
      firstInput?.classList.add('is-invalid');
      if (firstError) {
        firstError.textContent = 'Isi minimal satu link media sosial sebelum menyimpan.';
      }
      firstInput?.focus();
      return;
    }

    if (!allValid) {
      e.preventDefault();
      const firstInvalid = form.querySelector('.form-control.is-invalid');
      firstInvalid?.focus();
    }
  });

  resetBtn?.addEventListener('click', () => {
    setTimeout(() => {
      platforms.forEach((platform) => {
        const input = document.getElementById(platform.id);
        const errorEl = document.getElementById(`error-${platform.id}`);
        const previewBtn = document.getElementById(`preview-${platform.id}`);
        input?.classList.remove('is-invalid');
        if (errorEl) errorEl.textContent = '';
        updatePreviewButton(input, previewBtn);
      });
    }, 0);
  });
});