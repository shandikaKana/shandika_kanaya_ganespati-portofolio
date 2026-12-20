document.addEventListener('DOMContentLoaded', () => {
  const switches = document.querySelectorAll('.switch-input');

  const syncSwitchBadge = (checkbox) => {
    const badgeId = checkbox.dataset.badgeId;
    if (!badgeId) return;
    const badgeEl = document.getElementById(badgeId);
    if (!badgeEl) return;

    const checked = checkbox.checked;
    const onText = checkbox.dataset.onLabel || 'Aktif (Hijau)';
    const offText = checkbox.dataset.offLabel || 'Nonaktif (Merah)';

    badgeEl.textContent = checked ? onText : offText;
    badgeEl.classList.toggle('is-on', checked);
    badgeEl.classList.toggle('is-off', !checked);
  };

  switches.forEach((sw) => {
    syncSwitchBadge(sw);
    sw.addEventListener('change', () => syncSwitchBadge(sw));
  });

  const settingForm = document.getElementById('settingUtamaForm');
  const resetBtn = document.getElementById('resetSettingBtn');

  const setFieldError = (inputEl, errorId, message) => {
    const errorEl = document.getElementById(errorId);
    if (inputEl) inputEl.classList.toggle('is-invalid', Boolean(message));
    if (errorEl) errorEl.textContent = message || '';
  };

  if (settingForm) {
    const requiredFields = [
      { id: 'setting_akun_aktif', label: 'setting akun aktif' },
      { id: 'login_owner_title', label: 'setting akun aktifitas' },
    ];

    requiredFields.forEach(({ id }) => {
      const el = document.getElementById(id);
      el?.addEventListener('input', () => {
        if (el.value.trim()) setFieldError(el, `error-${id}`, '');
      });
    });

    settingForm.addEventListener('submit', (e) => {
      let isValid = true;
      let firstInvalidEl = null;

      requiredFields.forEach(({ id, label }) => {
        const el = document.getElementById(id);
        if (!el || !el.value.trim()) {
          setFieldError(el, `error-${id}`, `${label} wajib diisi.`);
          isValid = false;
          firstInvalidEl = firstInvalidEl || el;
        } else {
          setFieldError(el, `error-${id}`, '');
        }
      });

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
      }, 0);
    });
  }
});