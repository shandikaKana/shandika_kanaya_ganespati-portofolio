<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>Tambah Project Unggulan Pribadi - ShandikaEdu</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
  <link rel="stylesheet" href="{{ asset('css/projectunggulanpribadi.css') }}">
</head>
<body>
  <div class="project-page-wrapper">
    <div class="project-card">
      <div class="project-header">
        <div class="project-header-icon">
          <i class="fa-solid fa-diagram-project"></i>
        </div>
        <div>
          <h1 class="project-title">Tambah Project Unggulan Pribadi</h1>
          <p class="project-subtitle">Tambahkan project unggulan, tautan demo/repository, serta skill yang digunakan.</p>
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

      <form action="{{ route('admin.projectunggulanpribadi.store') }}" method="POST" id="tambahProjectUnggulanForm" class="project-form" novalidate>
        @csrf

        <!-- Nama Project -->
        <div class="form-group">
          <label for="nama_project" class="form-label">nama project</label>
          <input
            type="text"
            id="nama_project"
            name="nama_project"
            class="form-control @error('nama_project') is-invalid @enderror"
            value="{{ old('nama_project') }}"
            placeholder="masukan nama project anda anda"
            required
          >
          <span class="client-error" id="error-nama_project"></span>
          @error('nama_project')
            <span class="server-error">{{ $message }}</span>
          @enderror
        </div>

        <!-- Project Unggulan -->
        <div class="form-group">
          <label for="project_unggulan" class="form-label">project unggulan</label>
          <textarea
            id="project_unggulan"
            name="project_unggulan"
            rows="4"
            class="form-control form-textarea @error('project_unggulan') is-invalid @enderror"
            placeholder="masukan project unggulan anda"
            required
          >{{ old('project_unggulan') }}</textarea>
          <span class="client-error" id="error-project_unggulan"></span>
          @error('project_unggulan')
            <span class="server-error">{{ $message }}</span>
          @enderror
        </div>

        <!-- Link Project -->
        <div class="form-group">
          <label for="link_project" class="form-label">link project</label>
          <div class="input-wrapper">
            <input
              type="url"
              id="link_project"
              name="link_project"
              class="form-control @error('link_project') is-invalid @enderror"
              value="{{ old('link_project') }}"
              placeholder="masukan link project anda"
              autocomplete="url"
            >
            <a href="#" target="_blank" rel="noopener noreferrer" class="preview-link-btn" id="previewLinkProject" title="Buka link project" aria-label="Buka link project">
              <i class="fa-solid fa-arrow-up-right-from-square"></i>
            </a>
          </div>
          <span class="client-error" id="error-link_project"></span>
          @error('link_project')
            <span class="server-error">{{ $message }}</span>
          @enderror
        </div>

        <!-- Skill (Checkbox) -->
        <div class="form-group">
          <span class="form-label">skill</span>
          @php $selectedSkills = old('skill', []); @endphp
          <div class="checkbox-group" role="group" aria-label="Skill">
            <label class="checkbox-card" for="skill_laravel">
              <input
                type="checkbox"
                id="skill_laravel"
                name="skill[]"
                value="laravel"
                {{ in_array('laravel', $selectedSkills) ? 'checked' : '' }}
              >
              <span class="checkbox-custom"></span>
              <span class="checkbox-text">laravel</span>
            </label>

            <label class="checkbox-card" for="skill_uiux">
              <input
                type="checkbox"
                id="skill_uiux"
                name="skill[]"
                value="ui/ux"
                {{ in_array('ui/ux', $selectedSkills) ? 'checked' : '' }}
              >
              <span class="checkbox-custom"></span>
              <span class="checkbox-text">ui/ux</span>
            </label>

            <label class="checkbox-card" for="skill_htmlcssjs">
              <input
                type="checkbox"
                id="skill_htmlcssjs"
                name="skill[]"
                value="html, css, js"
                {{ in_array('html, css, js', $selectedSkills) ? 'checked' : '' }}
              >
              <span class="checkbox-custom"></span>
              <span class="checkbox-text">html, css, js</span>
            </label>
            
            <label class="checkbox-card" for="skill_figma">
              <input
                type="checkbox"
                id="skill_figma"
                name="skill[]"
                value="figma"
                {{ in_array('figma', $selectedSkills) ? 'checked' : '' }}
              >
              <span class="checkbox-custom"></span>
              <span class="checkbox-text">figma</span>
            </label>

          </div>
          <span class="client-error" id="error-skill"></span>
          @error('skill')
            <span class="server-error">{{ $message }}</span>
          @enderror
          @error('skill.*')
            <span class="server-error">{{ $message }}</span>
          @enderror
        </div>

        <div class="project-actions">
          <button type="reset" class="btn btn-secondary" id="resetProjectBtn">
            <i class="fa-solid fa-rotate-left"></i>
            <span>Reset</span>
          </button>
          <button type="submit" class="btn btn-primary" id="submitProjectBtn">
            <i class="fa-solid fa-floppy-disk"></i>
            <span>Simpan Project Unggulan</span>
          </button>
        </div>
      </form>
    </div>
  </div>

  <script src="{{ asset('js/projectunggulanpribadi.js') }}"></script>
</body>
</html>