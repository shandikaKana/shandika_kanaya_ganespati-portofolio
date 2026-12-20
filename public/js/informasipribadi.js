document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('tambahInformasiPribadiForm');
  const resetBtn = document.getElementById('resetProfilBtn');
  const wilayahSelect = document.getElementById('domisili_wilayah');
  const negaraSelect = document.getElementById('domisili_negara');

  // Daftar semua wilayah/provinsi di Indonesia
  const wilayahList = [
    'Aceh',
    'Bali',
    'Banten',
    'Bengkulu',
    'DI Yogyakarta',
    'DKI Jakarta',
    'Gorontalo',
    'Jambi',
    'Jawa Barat',
    'Jawa Tengah',
    'Jawa Timur',
    'Kalimantan Barat',
    'Kalimantan Selatan',
    'Kalimantan Tengah',
    'Kalimantan Timur',
    'Kalimantan Utara',
    'Kepulauan Bangka Belitung',
    'Kepulauan Riau',
    'Lampung',
    'Maluku',
    'Maluku Utara',
    'Nusa Tenggara Barat',
    'Nusa Tenggara Timur',
    'Papua',
    'Papua Barat',
    'Papua Barat Daya',
    'Papua Pegunungan',
    'Papua Selatan',
    'Papua Tengah',
    'Riau',
    'Sulawesi Barat',
    'Sulawesi Selatan',
    'Sulawesi Tengah',
    'Sulawesi Tenggara',
    'Sulawesi Utara',
    'Sumatera Barat',
    'Sumatera Selatan',
    'Sumatera Utara'
  ];

  // Daftar negara
  const negaraList = [
    'Indonesia',
    'Malaysia',
    'Singapura',
    'Brunei Darussalam',
    'Thailand',
    'Filipina',
    'Vietnam',
    'Jepang',
    'Korea Selatan',
    'China',
    'Taiwan',
    'India',
    'Arab Saudi',
    'Uni Emirat Arab',
    'Australia',
    'Selandia Baru',
    'Amerika Serikat',
    'Kanada',
    'Inggris',
    'Jerman',
    'Belanda',
    'Prancis',
    'Swiss',
    'Swedia',
    'Norwegia',
    'Denmark',
    'Finlandia',
    'Italia',
    'Spanyol',
    'Portugal',
    'Belgia',
    'Austria',
    'Polandia',
    'Irlandia',
    'Turki',
    'Mesir',
    'Afrika Selatan',
    'Brasil',
    'Argentina',
    'Meksiko'
  ];

  const populateSelect = (selectEl, items, defaultPlaceholder) => {
    if (!selectEl) return;
    const oldValue = selectEl.getAttribute('data-old') || '';
    selectEl.innerHTML = `<option value="">${defaultPlaceholder}</option>`;

    items.forEach((item) => {
      const option = document.createElement('option');
      option.value = item;
      option.textContent = item;
      if (oldValue && oldValue.toLowerCase() === item.toLowerCase()) {
        option.selected = true;
      }
      selectEl.appendChild(option);
    });
  };

  populateSelect(wilayahSelect, wilayahList, '-- Pilih Wilayah --');
  populateSelect(negaraSelect, negaraList, '-- Pilih Negara --');

  const setFieldError = (inputEl, errorId, message) => {
    const errorEl = document.getElementById(errorId);
    if (inputEl) {
      inputEl.classList.toggle('is-invalid', Boolean(message));
    }
    if (errorEl) {
      errorEl.textContent = message || '';
    }
  };

  const validateForm = () => {
    let isValid = true;
    let firstInvalidEl = null;

    const namaInput = document.getElementById('nama_lengkap');
    const namaVal = namaInput?.value.trim() || '';
    if (!namaVal) {
      setFieldError(namaInput, 'error-nama_lengkap', 'Nama lengkap wajib diisi.');
      isValid = false;
      firstInvalidEl = firstInvalidEl || namaInput;
    } else {
      setFieldError(namaInput, 'error-nama_lengkap', '');
    }

    const ringkasanInput = document.getElementById('ringkasan_profile');
    const ringkasanVal = ringkasanInput?.value.trim() || '';
    if (!ringkasanVal) {
      setFieldError(ringkasanInput, 'error-ringkasan_profile', 'Ringkasan profile wajib diisi.');
      isValid = false;
      firstInvalidEl = firstInvalidEl || ringkasanInput;
    } else {
      setFieldError(ringkasanInput, 'error-ringkasan_profile', '');
    }

    const skillChecked = form?.querySelector('input[name="skill"]:checked');
    const skillErrorEl = document.getElementById('error-skill');
    if (!skillChecked) {
      if (skillErrorEl) skillErrorEl.textContent = 'Pilih salah satu skill.';
      isValid = false;
      if (!firstInvalidEl) {
        firstInvalidEl = form?.querySelector('input[name="skill"]');
      }
    } else if (skillErrorEl) {
      skillErrorEl.textContent = '';
    }

    return { isValid, firstInvalidEl };
  };

  document.getElementById('nama_lengkap')?.addEventListener('input', (e) => {
    if (e.target.value.trim()) {
      setFieldError(e.target, 'error-nama_lengkap', '');
    }
  });

  document.getElementById('ringkasan_profile')?.addEventListener('input', (e) => {
    if (e.target.value.trim()) {
      setFieldError(e.target, 'error-ringkasan_profile', '');
    }
  });

  form?.querySelectorAll('input[name="skill"]').forEach((radio) => {
    radio.addEventListener('change', () => {
      const skillErrorEl = document.getElementById('error-skill');
      if (skillErrorEl) skillErrorEl.textContent = '';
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
      if (negaraSelect) {
        negaraSelect.value = 'Indonesia';
      }
    }, 0);
  });
});