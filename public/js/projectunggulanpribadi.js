document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('tambahProjectUnggulanForm');
  const resetBtn = document.getElementById('resetProjectBtn');
  const namaInput = document.getElementById('nama_project');
  const unggulanInput = document.getElementById('project_unggulan');
  const linkInput = document.getElementById('link_project');
  const previewBtn = document.getElementById('previewLinkProject');

  const isValidUrl = (value) => {
    try {
      const parsed = new URL(value.trim());
      return parsed.protocol === 'https:' || parsed.protocol === 'http:';
    } catch {
      return false;
    }
  };

  const updatePreviewLink = () => {
    if (!previewBtn || !linkInput) return;
    const val = linkInput.value.trim();
    if (isValidUrl(val)) {
      previewBtn.href = val;
      previewBtn.classList.add('is-ready');
    } else {
      previewBtn.href = '#';
      previewBtn.classList.remove('is-ready');
    }
  };

  const setFieldError = (inputEl, errorId, message) => {
    const errorEl = document.getElementById(errorId);
    if (inputEl) {
      inputEl.classList.toggle('is-invalid', Boolean(message));
    }
    if (errorEl) {
      errorEl.textContent = message || '';
    }
  };

  const validateLinkField = () => {
    updatePreviewLink();
    const val = linkInput?.value.trim() || '';
    if (!val) {
      setFieldError(linkInput, 'error-link_project', '');
      return true;
    }
    if (!isValidUrl(val)) {
      setFieldError(linkInput, 'error-link_project', 'Link project harus berupa URL valid (diawali http:// atau https://).');
      return false;
    }
    setFieldError(linkInput, 'error-link_project', '');
    return true;
  };

  const validateForm = () => {
    let isValid = true;
    let firstInvalidEl = null;

    if (!namaInput?.value.trim()) {
      setFieldError(namaInput, 'error-nama_project', 'Nama project wajib diisi.');
      isValid = false;
      firstInvalidEl = firstInvalidEl || namaInput;
    } else {
      setFieldError(namaInput, 'error-nama_project', '');
    }

    if (!unggulanInput?.value.trim()) {
      setFieldError(unggulanInput, 'error-project_unggulan', 'Project unggulan wajib diisi.');
      isValid = false;
      firstInvalidEl = firstInvalidEl || unggulanInput;
    } else {
      setFieldError(unggulanInput, 'error-project_unggulan', '');
    }

    if (!validateLinkField()) {
      isValid = false;
      firstInvalidEl = firstInvalidEl || linkInput;
    }

    const checkedSkills = form?.querySelectorAll('input[name="skill[]"]:checked') || [];
    const skillErrorEl = document.getElementById('error-skill');
    if (checkedSkills.length === 0) {
      if (skillErrorEl) skillErrorEl.textContent = 'Pilih minimal satu skill.';
      isValid = false;
      if (!firstInvalidEl) {
        firstInvalidEl = form?.querySelector('input[name="skill[]"]');
      }
    } else if (skillErrorEl) {
      skillErrorEl.textContent = '';
    }

    return { isValid, firstInvalidEl };
  };

  validateLinkField();

  namaInput?.addEventListener('input', () => {
    if (namaInput.value.trim()) setFieldError(namaInput, 'error-nama_project', '');
  });

  unggulanInput?.addEventListener('input', () => {
    if (unggulanInput.value.trim()) setFieldError(unggulanInput, 'error-project_unggulan', '');
  });

  linkInput?.addEventListener('input', validateLinkField);
  linkInput?.addEventListener('blur', validateLinkField);

  form?.querySelectorAll('input[name="skill[]"]').forEach((cb) => {
    cb.addEventListener('change', () => {
      const checked = form.querySelectorAll('input[name="skill[]"]:checked');
      const skillErrorEl = document.getElementById('error-skill');
      if (checked.length > 0 && skillErrorEl) {
        skillErrorEl.textContent = '';
      }
    });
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
      updatePreviewLink();
    }, 0);
  });
});