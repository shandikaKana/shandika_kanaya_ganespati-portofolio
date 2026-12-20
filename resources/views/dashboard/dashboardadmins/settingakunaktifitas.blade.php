<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>Setting Akun Aktifitas - ShandikaEdu</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/settingakun.css') }}">
</head>
<body>
  <div class="setting-page-wrapper">
    <div class="setting-card">
      <div class="setting-header">
        <div class="setting-header-icon">
          <i class="fa-solid fa-calendar-days"></i>
        </div>
        <div>
          <h1 class="setting-title">{{ $setting->login_owner_title ?: 'Setting Akun Aktifitas' }}</h1>
          <p class="setting-subtitle">Atur jam operasional (contoh jam 08.00 sampai 16.00) dan toggle switch merah & hijau setiap hari.</p>
        </div>
      </div>

      @if (session('success'))
        <div class="alert alert-success" role="alert">
          <i class="fa-solid fa-circle-check"></i>
          <span>{{ session('success') }}</span>
        </div>
      @endif

      @php
        $hariList = [
            'senin'  => 'Senin',
            'selasa' => 'Selasa',
            'rabu'   => 'Rabu',
            'kamis'  => 'Kamis',
            'jumat'  => 'Jumat',
            'sabtu'  => 'Sabtu',
            'minggu' => 'Minggu',
        ];
        $savedAktifitas = is_array($setting->aktifitas_harian ?? null) ? $setting->aktifitas_harian : [];
      @endphp

      <form action="{{ route('admin.settingakunaktifitas.store') }}" method="POST" id="settingAktifitasForm" class="setting-form">
        @csrf

        <div class="days-list">
          @foreach ($hariList as $key => $labelHari)
            @php
              $defaultMulai = '08.00';
              $defaultSelesai = '16.00';
              $defaultAktif = !in_array($key, ['minggu'], true);

              $jamMulai = old("aktifitas.$key.mulai", $savedAktifitas[$key]['mulai'] ?? $defaultMulai);
              $jamSelesai = old("aktifitas.$key.selesai", $savedAktifitas[$key]['selesai'] ?? $defaultSelesai);
              $isAktif = (bool) old("aktifitas.$key.aktif", $savedAktifitas[$key]['aktif'] ?? $defaultAktif);
            @endphp

            <div class="day-schedule-row">
              <div class="day-label-box">
                <span class="day-name">{{ $key }}</span>
                <span class="day-sublabel">{{ $labelHari }} • contoh jam 08.00 sampai 16.00</span>
              </div>

              <div class="day-range-box">
                <input
                  type="text"
                  name="aktifitas[{{ $key }}][mulai]"
                  id="mulai_{{ $key }}"
                  class="form-control day-jam-input"
                  value="{{ $jamMulai }}"
                  placeholder="08.00"
                  aria-label="Jam mulai {{ $labelHari }}"
                >
                <span class="range-separator">sampai</span>
                <input
                  type="text"
                  name="aktifitas[{{ $key }}][selesai]"
                  id="selesai_{{ $key }}"
                  class="form-control day-jam-input"
                  value="{{ $jamSelesai }}"
                  placeholder="16.00"
                  aria-label="Jam selesai {{ $labelHari }}"
                >
              </div>

              <div class="day-switch-box">
                <span class="toggle-status-badge {{ $isAktif ? 'is-on' : 'is-off' }}" id="badge_{{ $key }}">
                  {{ $isAktif ? 'Aktif (Hijau)' : 'Nonaktif (Merah)' }}
                </span>

                <label class="red-green-switch" for="aktif_{{ $key }}">
                  <input type="hidden" name="aktifitas[{{ $key }}][aktif]" value="0">
                  <input
                    type="checkbox"
                    id="aktif_{{ $key }}"
                    name="aktifitas[{{ $key }}][aktif]"
                    value="1"
                    class="switch-input"
                    data-badge-id="badge_{{ $key }}"
                    data-on-label="Aktif (Hijau)"
                    data-off-label="Nonaktif (Merah)"
                    {{ $isAktif ? 'checked' : '' }}
                  >
                  <span class="switch-slider"></span>
                </label>
              </div>
            </div>
          @endforeach
        </div>

        <div class="setting-actions">
          <a href="{{ route('admin.setting.index') }}" class="btn btn-secondary">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Kembali ke Setting</span>
          </a>
          <button type="submit" class="btn btn-primary">
            <i class="fa-solid fa-floppy-disk"></i>
            <span>Simpan Jadwal Aktifitas</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <script src="{{ asset('js/settingakun.js') }}"></script>
</body>
</html>