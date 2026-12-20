<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <title>Portofolio - Shandika Kanaya Ganespati</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- FontAwesome 6 CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">

    <style>
        /* =========================================
           CSS VARIABLES & RESET
           ========================================= */
        :root {
            --bg-main: #0f172a;
            --bg-card: #1e293b;
            --bg-card-hover: #273549;
            --text-primary: #f8fafc;
            --text-secondary: #94a3b8;
            --accent: #38bdf8;
            --accent-glow: rgba(56, 189, 248, 0.25);
            --border-color: rgba(255, 255, 255, 0.1);
            --nav-bg: rgba(15, 23, 42, 0.9);
            --radius-lg: 16px;
            --radius-md: 12px;
            --transition: all 0.28s cubic-bezier(0.4, 0, 0.2, 1);
        }

        *,
        *::before,
        *::after {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        html {
            scroll-behavior: smooth;
            background-color: var(--bg-main);
            color: var(--text-primary);
        }

        body {
            min-height: 100vh;
            background: radial-gradient(circle at top center, #1e293b 0%, #0f172a 60%);
            overflow-x: hidden;
            line-height: 1.6;
        }

        /* Icon SVG Helper (jamin tampil walau offline/CDN diblokir) */
        .ico {
            width: 1em;
            height: 1em;
            display: inline-block;
            vertical-align: -0.14em;
            flex-shrink: 0;
            fill: currentColor;
        }

        .ico-lg {
            width: 1.25em;
            height: 1.25em;
        }

        /* =========================================
           CONTAINER UTAMA
           ========================================= */
        .container {
            width: 100%;
            max-width: 1040px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* =========================================
           TOP BAR DROPDOWN BAHASA (KANAN ATAS)
           ========================================= */
        .top-lang-bar {
            padding: 16px 0 6px;
            display: flex;
            justify-content: flex-end;
        }

        .lang-dropdown-box {
            position: relative;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 8px 12px;
            transition: var(--transition);
            color: var(--accent);
        }

        .lang-dropdown-box:hover,
        .lang-dropdown-box:focus-within {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-glow);
        }

        .lang-select {
            background: transparent;
            border: none;
            color: var(--text-primary);
            font-size: 0.86rem;
            font-weight: 600;
            outline: none;
            cursor: pointer;
            padding-right: 4px;
            max-width: 260px;
        }

        .lang-select option {
            background-color: var(--bg-card);
            color: var(--text-primary);
        }

        /* =========================================
           HERO SECTION
           ========================================= */
        .hero-section {
            padding: 18px 0 32px;
            text-align: center;
            position: relative;
        }

        .profile-wrapper {
            position: relative;
            width: 136px;
            height: 136px;
            margin: 0 auto 18px;
        }

        .profile-circle {
            width: 100%;
            height: 100%;
            border-radius: 50%;
            padding: 4px;
            background: linear-gradient(135deg, #38bdf8, #818cf8, #c084fc);
            box-shadow: 0 10px 30px var(--accent-glow);
            transition: var(--transition);
        }

        .profile-circle:hover {
            transform: scale(1.04);
        }

        .profile-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
            background-color: var(--bg-card);
            display: block;
        }

        .status-dot {
            position: absolute;
            bottom: 8px;
            right: 8px;
            width: 20px;
            height: 20px;
            background-color: #22c55e;
            border: 3px solid var(--bg-main);
            border-radius: 50%;
        }

        .hero-name {
            font-size: 1.85rem;
            font-weight: 800;
            letter-spacing: -0.02em;
            background: linear-gradient(to right, #ffffff, #cbd5e1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            margin-bottom: 16px;
            line-height: 1.25;
        }

        /* Baris di Bawah Nama: Kiri (Jenjang) & Kanan (Jurusan) */
        .edu-row {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 14px;
            max-width: 520px;
            margin: 0 auto 24px;
        }

        .edu-box {
            flex: 1;
            display: flex;
            align-items: center;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-md);
            padding: 9px 14px;
            gap: 9px;
            transition: var(--transition);
            min-width: 0;
            color: var(--accent);
        }

        .edu-box:hover,
        .edu-box:focus-within {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px var(--accent-glow);
        }

        .edu-select,
        .edu-input {
            background: transparent;
            border: none;
            color: var(--text-primary);
            font-size: 0.9rem;
            font-weight: 600;
            outline: none;
            width: 100%;
            min-width: 0;
        }

        .edu-select {
            cursor: pointer;
        }

        .edu-select option {
            background-color: var(--bg-card);
            color: var(--text-primary);
        }

        .edu-input {
            cursor: text;
        }

        .edu-input::placeholder {
            color: var(--text-secondary);
            font-weight: 400;
        }

        /* Media Sosial */
        .social-links {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .social-btn {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 9px 18px;
            border-radius: 50px;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            color: var(--text-primary);
            text-decoration: none;
            font-size: 0.875rem;
            font-weight: 600;
            transition: var(--transition);
        }

        .social-btn.wa:hover {
            background: #16a34a;
            border-color: #22c55e;
            transform: translateY(-2px);
        }

        .social-btn.ig:hover {
            background: linear-gradient(45deg, #f09433, #e6683c, #dc2743, #cc2366, #bc1888);
            border-color: transparent;
            transform: translateY(-2px);
        }

        .social-btn.tt:hover {
            background: #000000;
            border-color: #25f4ee;
            box-shadow: -2px 0 #fe2c55, 2px 0 #25f4ee;
            transform: translateY(-2px);
        }

        .social-btn.gh:hover {
            background: #334155;
            border-color: #94a3b8;
            transform: translateY(-2px);
        }

        /* =========================================
           STICKY TAB NAVIGATION
           ========================================= */
        .sticky-nav-wrapper {
            position: sticky;
            top: 0;
            z-index: 999;
            background: var(--nav-bg);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-top: 1px solid var(--border-color);
            border-bottom: 1px solid var(--border-color);
            padding: 10px 0;
        }

        .tab-nav {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 8px;
            overflow-x: auto;
            scrollbar-width: none;
            -ms-overflow-style: none;
            padding: 2px 4px;
        }

        .tab-nav::-webkit-scrollbar {
            display: none;
        }

        .tab-btn {
            background: transparent;
            border: 1px solid transparent;
            color: var(--text-secondary);
            padding: 10px 18px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: var(--transition);
        }

        .tab-btn:hover {
            color: var(--text-primary);
            background: rgba(255, 255, 255, 0.05);
        }

        .tab-btn.active {
            background: var(--accent);
            color: #0f172a;
            font-weight: 700;
            box-shadow: 0 4px 15px var(--accent-glow);
        }

        /* =========================================
           TAB CONTENT SECTIONS
           ========================================= */
        .main-content {
            padding: 36px 0 80px;
        }

        .tab-panel {
            display: none;
            animation: fadeSlideUp 0.35s ease forwards;
        }

        .tab-panel.active {
            display: block;
        }

        @keyframes fadeSlideUp {
            from {
                opacity: 0;
                transform: translateY(12px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .section-title {
            font-size: 1.35rem;
            font-weight: 700;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
            color: var(--text-primary);
        }

        .section-title .ico {
            color: var(--accent);
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 22px;
            transition: var(--transition);
        }

        .card:hover {
            border-color: rgba(56, 189, 248, 0.4);
            transform: translateY(-3px);
        }

        .info-list {
            list-style: none;
            display: grid;
            gap: 14px;
        }

        .info-list li {
            display: flex;
            justify-content: space-between;
            border-bottom: 1px dashed var(--border-color);
            padding-bottom: 10px;
            font-size: 0.92rem;
            gap: 12px;
        }

        .info-list li:last-child {
            border-bottom: none;
            padding-bottom: 0;
        }

        .info-label {
            color: var(--text-secondary);
            font-weight: 500;
        }

        .info-value {
            color: var(--text-primary);
            font-weight: 600;
            text-align: right;
        }

        .project-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .project-badge {
            display: inline-block;
            font-size: 0.75rem;
            font-weight: 700;
            padding: 4px 10px;
            border-radius: 6px;
            background: var(--accent-glow);
            color: var(--accent);
            margin-bottom: 12px;
        }

        .project-title {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .project-desc {
            font-size: 0.88rem;
            color: var(--text-secondary);
            margin-bottom: 16px;
        }

        .tech-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .tech-tag {
            font-size: 0.75rem;
            padding: 3px 9px;
            border-radius: 4px;
            background: rgba(255, 255, 255, 0.06);
            color: #cbd5e1;
        }

        .timeline {
            display: grid;
            gap: 18px;
        }

        .timeline-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 10px;
        }

        .timeline-role {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-primary);
        }

        .timeline-company {
            color: var(--accent);
            font-weight: 600;
            font-size: 0.9rem;
        }

        .timeline-date {
            font-size: 0.8rem;
            padding: 4px 12px;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.06);
            color: var(--text-secondary);
        }

        .cert-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }

        .cert-card {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .cert-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: var(--accent-glow);
            color: var(--accent);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.4rem;
            flex-shrink: 0;
        }

        /* =========================================================================
           RESPONSIVE BREAKPOINTS (ANDROID, IPHONE, TABLET)
           ========================================================================= */

        @media screen and (max-width: 1114px) {
            .container {
                max-width: 920px;
            }

            .project-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media screen and (max-width: 890px) {
            .container {
                max-width: 720px;
            }

            .hero-name {
                font-size: 1.65rem;
            }
        }

        @media screen and (max-width: 466px) {
            .container {
                padding: 0 16px;
            }

            .top-lang-bar {
                justify-content: center;
            }

            .lang-select {
                max-width: 220px;
                font-size: 0.82rem;
            }

            .hero-section {
                padding: 18px 0 24px;
            }

            .profile-wrapper {
                width: 116px;
                height: 116px;
            }

            .hero-name {
                font-size: 1.42rem;
            }

            .edu-row {
                gap: 10px;
                max-width: 100%;
            }

            .edu-box {
                padding: 8px 11px;
            }

            .edu-select,
            .edu-input {
                font-size: 0.84rem;
            }

            .info-grid,
            .project-grid,
            .cert-grid {
                grid-template-columns: 1fr;
            }

            .tab-nav {
                justify-content: flex-start;
                padding-bottom: 4px;
            }

            .tab-btn {
                padding: 8px 14px;
                font-size: 0.84rem;
            }

            .link-container {
                margin-top: 14px;
                display: flex;
                flex-direction: column;
                gap: 6px;
            }

            .link-container label {
                font-size: 0.85rem;
                font-weight: 600;
                color: var(--text-secondary, #4b5563);
            }

            .link-input-group {
                display: flex;
                align-items: stretch;
                gap: 8px;
                width: 100%;
                min-width: 0;
            }

            .generated-link {
                flex: 1;
                min-width: 0;
                padding: 9px 14px;
                font-size: 0.9rem;
                font-family: inherit;
                color: var(--text-secondary, #4b5563);
                background-color: #ffffff;
                border: 1.5px solid #cfd8e3;
                border-radius: 10px;
                outline: none;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }

            .generated-link:focus {
                border-color: #2563eb;
                box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
            }

            .btn-copy {
                display: inline-flex;
                align-items: center;
                justify-content: center;
                padding: 9px 16px;
                font-size: 0.9rem;
                font-weight: 700;
                font-family: inherit;
                color: #ffffff;
                background-color: #2563eb;
                border: none;
                border-radius: 10px;
                cursor: pointer;
                white-space: nowrap;
                flex-shrink: 0;
                transition: background-color 0.18s ease, transform 0.12s ease;
            }

            .btn-copy:hover {
                background-color: #1d4ed8;
            }

            .btn-copy:active {
                transform: scale(0.98);
            }
        }

        .link-container {
            margin-top: 14px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .link-container label {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text-secondary, #4b5563);
        }

        .link-input-group {
            display: flex;
            align-items: stretch;
            gap: 8px;
            width: 100%;
            min-width: 0;
        }

        .generated-link {
            flex: 1;
            min-width: 0;
            padding: 9px 14px;
            font-size: 0.9rem;
            font-family: inherit;
            color: var(--text-secondary, #4b5563);
            background-color: #ffffff;
            border: 1.5px solid #cfd8e3;
            border-radius: 10px;
            outline: none;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .generated-link:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
        }

        .btn-copy {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 9px 16px;
            font-size: 0.9rem;
            font-weight: 700;
            font-family: inherit;
            color: #ffffff;
            background-color: #2563eb;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            white-space: nowrap;
            flex-shrink: 0;
            transition: background-color 0.18s ease, transform 0.12s ease;
        }

        .btn-copy:hover {
            background-color: #1d4ed8;
        }

        .btn-copy:active {
            transform: scale(0.98);
        }

        /* Tablet & layar menengah */
        @media (max-width: 1114px) {
            .btn-copy {
                padding: 9px 14px;
                font-size: 0.86rem;
            }
        }

        /* iPhone / Android ukuran kecil */
        @media (max-width: 480px) {
            .link-input-group {
                flex-wrap: wrap;
                gap: 6px;
            }

            .generated-link {
                flex: 1 1 100%;
                padding: 8px 12px;
                font-size: 0.84rem;
            }

            .btn-copy {
                flex: 1 1 auto;
                padding: 8px 10px;
                font-size: 0.8rem;
                border-radius: 8px;
            }
        }

        @media (max-width: 360px) {
            .generated-link {
                padding: 7px 10px;
                font-size: 0.78rem;
            }

            .btn-copy {
                padding: 7px 8px;
                font-size: 0.75rem;
            }
        }

        @media screen and (max-width: 414px) {
            .hero-name {
                font-size: 1.32rem;
            }

            .edu-row {
                gap: 8px;
            }

            .edu-box {
                padding: 8px 10px;
                gap: 6px;
            }

            .edu-select,
            .edu-input {
                font-size: 0.8rem;
            }

            .social-links {
                gap: 8px;
            }

            .social-btn {
                padding: 8px 12px;
                font-size: 0.8rem;
            }

            .card {
                padding: 18px;
            }

            .info-list li {
                flex-direction: column;
                gap: 4px;
            }

            .info-value {
                text-align: left;
            }
        }

        @media screen and (max-width: 360px) {
            .container {
                padding: 0 12px;
            }

            .lang-dropdown-box {
                padding: 6px 10px;
            }

            .lang-select {
                max-width: 185px;
                font-size: 0.78rem;
            }

            .profile-wrapper {
                width: 100px;
                height: 100px;
            }

            .hero-name {
                font-size: 1.18rem;
            }

            .edu-row {
                flex-direction: column;
                gap: 8px;
            }

            .edu-box {
                width: 100%;
                padding: 8px 12px;
            }

            .social-btn span {
                display: none;
            }

            .social-btn {
                width: 40px;
                height: 40px;
                justify-content: center;
                padding: 0;
            }

            .tab-btn {
                padding: 7px 12px;
                font-size: 0.8rem;
            }

        }
    </style>
</head>

<body>

    <div class="container">
        <!-- DROPDOWN BAHASA NEGARA DI KANAN ATAS -->
        <div class="top-lang-bar">
            <div class="lang-dropdown-box" title="Pilih Bahasa Negara">
                <svg class="ico" viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M12 2a10 10 0 1 0 10 10A10.011 10.011 0 0 0 12 2Zm6.93 6h-3.2a15.69 15.69 0 0 0-1.38-3.56A8.03 8.03 0 0 1 18.93 8ZM12 4.04A13.84 13.84 0 0 1 13.65 8h-3.3A13.84 13.84 0 0 1 12 4.04ZM4.26 14a7.84 7.84 0 0 1 0-4h3.38a16.46 16.46 0 0 0 0 4Zm.81 2h3.2a15.69 15.69 0 0 0 1.38 3.56A8.03 8.03 0 0 1 5.07 16Zm3.2-8H5.07a8.03 8.03 0 0 1 4.58-3.56A15.69 15.69 0 0 0 8.27 8ZM12 19.96A13.84 13.84 0 0 1 10.35 16h3.3A13.84 13.84 0 0 1 12 19.96ZM14.34 14H9.66a14.56 14.56 0 0 1 0-4h4.68a14.56 14.56 0 0 1 0 4Zm.29 5.56A15.69 15.69 0 0 0 16 16h3.2a8.03 8.03 0 0 1-4.57 3.56ZM16.36 14a16.46 16.46 0 0 0 0-4h3.38a7.84 7.84 0 0 1 0 4Z" />
                </svg>
                <select id="languageSelect" class="lang-select" aria-label="Pilih Bahasa Negara">
                    <option value="id" selected>🇮🇩 Indonesia (Bahasa Indonesia)</option>
                    <option value="en">🇺🇸 United States (English)</option>
                    <option value="gb">🇬🇧 United Kingdom (English)</option>
                    <option value="jp">🇯🇵 Japan (日本語)</option>
                    <option value="kr">🇰🇷 South Korea (한국어)</option>
                    <option value="cn">🇨🇳 China (中文)</option>
                    <option value="my">🇲🇾 Malaysia (Bahasa Melayu)</option>
                    <option value="th">🇹🇭 Thailand (ไทย)</option>
                    <option value="vn">🇻🇳 Vietnam (Tiếng Việt)</option>
                    <option value="ph">🇵🇭 Philippines (Filipino)</option>
                    <option value="in">🇮🇳 India (हिन्दी / English)</option>
                    <option value="au">🇦🇺 Australia (English)</option>
                    <option value="nz">🇳🇿 New Zealand (English)</option>
                    <option value="de">🇩🇪 Germany (Deutsch)</option>
                    <option value="fr">🇫🇷 France (Français)</option>
                    <option value="es">🇪🇸 Spain (Español)</option>
                    <option value="it">🇮🇹 Italy (Italiano)</option>
                    <option value="nl">🇳🇱 Netherlands (Nederlands)</option>
                    <option value="pt">🇵🇹 Portugal (Português)</option>
                    <option value="ru">🇷🇺 Russia (Русский)</option>
                    <option value="tr">🇹🇷 Turkey (Türkçe)</option>
                    <option value="sa">🇸🇦 Saudi Arabia (العربية)</option>
                    <option value="ae">🇦🇪 UAE (العربية)</option>
                    <option value="br">🇧🇷 Brazil (Português)</option>
                    <option value="mx">🇲🇽 Mexico (Español)</option>
                    <option value="ca">🇨🇦 Canada (English / Français)</option>
                </select>
            </div>
        </div>
    </div>

    <header class="hero-section">
        <div class="container">
            <!-- Circle Profile di Tengah -->
            <div class="profile-wrapper">
                @php
                $akunPribadi = $akunpribadi ?? \App\Models\Akunpribadi::latest()->first();
                $namaProfil = $akunPribadi->nama_lengkap ?? 'Shandika Kanaya Ganespati';
                $avatarFallback = 'https://ui-avatars.com/api/?name=' . urlencode($namaProfil) . '&background=1e293b&color=38bdf8&size=256&bold=true';
                $fotoProfilSrc = !empty($akunPribadi?->foto_profil)
                ? route('admin.akunpribadi.foto', ['filename' => basename($akunPribadi->foto_profil)])
                : $avatarFallback;
                @endphp

                <div class="profile-circle">
                    <img
                        src="{{ $fotoProfilSrc }}"
                        alt="{{ $namaProfil }}"
                        onerror="this.onerror=null;this.src='{{ $avatarFallback }}';">
                </div>
                @php
                $settingAkun = $settingakun ?? \App\Models\Settingakun::latest()->first();

                // Pastikan aktifitas_harian terbaca sebagai array (baik sudah cast array maupun JSON string)
                $rawAktifitas = $settingAkun?->aktifitas_harian;
                if (is_string($rawAktifitas)) {
                $aktifitasHarian = json_decode($rawAktifitas, true) ?? [];
                } elseif (is_array($rawAktifitas)) {
                $aktifitasHarian = $rawAktifitas;
                } else {
                $aktifitasHarian = [];
                }

                // Gunakan timezone Asia/Jakarta agar sesuai waktu lokal Indonesia (WIB)
                $tz = 'Asia/Jakarta';
                $waktuSekarang = now($tz);

                $hariMap = [
                0 => 'minggu',
                1 => 'senin',
                2 => 'selasa',
                3 => 'rabu',
                4 => 'kamis',
                5 => 'jumat',
                6 => 'sabtu',
                ];

                $hariIniKey = $hariMap[$waktuSekarang->dayOfWeek];
                $jadwalHariIni = $aktifitasHarian[$hariIniKey] ?? null;

                $isDotHijau = false;

                if (is_array($jadwalHariIni)) {
                $toggleAktif = filter_var($jadwalHariIni['aktif'] ?? false, FILTER_VALIDATE_BOOLEAN);

                if ($toggleAktif && !empty($jadwalHariIni['mulai']) && !empty($jadwalHariIni['selesai'])) {
                try {
                $mulaiStr = str_replace('.', ':', trim((string) $jadwalHariIni['mulai']));
                $selesaiStr = str_replace('.', ':', trim((string) $jadwalHariIni['selesai']));

                $mulaiCarbon = \Carbon\Carbon::parse($waktuSekarang->toDateString() . ' ' . $mulaiStr, $tz);
                $selesaiCarbon = \Carbon\Carbon::parse($waktuSekarang->toDateString() . ' ' . $selesaiStr, $tz);

                // Hanya hijau jika waktu sekarang berada di antara jam mulai dan jam selesai hari ini
                if ($selesaiCarbon->greaterThan($mulaiCarbon)) {
                $isDotHijau = $waktuSekarang->betweenIncluded($mulaiCarbon, $selesaiCarbon);
                }
                } catch (\Throwable $e) {
                $isDotHijau = false;
                }
                }
                }

                $titleStatus = $isDotHijau ? 'Aktif' : 'Tidak Aktif';
                @endphp

                <span
                    class="status-dot {{ $isDotHijau ? 'status-hijau' : 'status-merah' }}"
                    style="display:inline-block; width:28px; height:28px; border-radius:50%; background-color: {{ $isDotHijau ? '#22c55e' : '#ef4444' }};"
                    title="{{ $titleStatus }}">
                </span>
            </div>

            <!-- Nama di Tengah Bawah Circle Profile -->
            <h1 class="hero-name">Shandika Kanaya Ganespati</h1>

            <!-- Di Bawah Nama: Kiri (Jenjang) & Kanan (Jurusan) -->
            <div class="edu-row">
                <div class="edu-box" data-i18n-title="jenjang_title" title="Pilih Jenjang Pendidikan">
                    <svg class="ico" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 3 1 9l11 6 9-4.91V17h2V9L12 3Zm0 14.27L5.74 13.8v3.72c0 1.66 2.8 3 6.26 3s6.26-1.34 6.26-3V13.8L12 17.27Z" />
                    </svg>
                    <span>{{ $infoProgramKuliah->jenjang ?? 's1' }}</span>
                </div>

                <div class="edu-box" data-i18n-title="jurusan_title" title="Pilih atau Ketik Jurusan">
                    <svg class="ico" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M21 5c-1.11-.35-2.33-.5-3.5-.5-1.95 0-4.05.4-5.5 1.5-1.45-1.1-3.55-1.5-5.5-1.5S2.45 4.9 1 6v14.65c0 .25.25.5.5.5.1 0 .15-.05.25-.05C3.1 20.45 5.05 20 6.5 20c1.95 0 4.05.4 5.5 1.5 1.35-.85 3.8-1.5 5.5-1.5 1.65 0 3.35.3 4.75 1.05.1.05.15.05.25.05.25 0 .5-.25.5-.5V6c-.6-.45-1.25-.75-2-1Zm0 13.5c-1.1-.35-2.3-.5-3.5-.5-1.7 0-4.15.65-5.5 1.5V8c1.35-.85 3.8-1.5 5.5-1.5 1.2 0 2.4.15 3.5.5v11.5Z" />
                    </svg>
                    <h4>{{ $infoProgramKuliah->jurusan ?? 'informatika' }}</h4>
                </div>
            </div>

            <!-- Media Sosial -->
            <div class="social-links">
                <a href="{{ $mediasosial->whatsapp ?? 'https://wa.me/+6281287727321' }}" target="_blank" rel="noopener noreferrer" class="social-btn wa">
                    <i class="fa-brands fa-whatsapp"></i>
                    <svg class="ico" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M16.75 13.96c.27.13.45.2.57.31.18.18.18.55.02.98-.16.43-.92.84-1.28.88-.34.04-.77.06-1.24-.09-.29-.09-.65-.21-1.12-.42-1.97-.86-3.25-2.85-3.35-2.98-.1-.13-.8-1.06-.8-2.02s.5-1.43.68-1.63c.18-.2.39-.25.52-.25h.38c.12 0 .29 0 .45.35.17.37.57 1.39.62 1.49.05.1.08.22.02.35-.06.13-.1.21-.2.33-.1.12-.21.26-.3.35-.1.1-.2.21-.09.41.11.2.5.82 1.07 1.33.74.66 1.36.87 1.56.97.2.1.32.08.44-.05.12-.13.51-.6.65-.8.13-.2.27-.17.46-.1.19.07 1.2.57 1.41.67ZM12 2a10 10 0 0 0-8.66 15L2 22l5.14-1.35A10 10 0 1 0 12 2Zm0 18.18a8.15 8.15 0 0 1-4.16-1.14l-.3-.18-3.05.8.81-2.97-.2-.31A8.18 8.18 0 1 1 12 20.18Z" />
                    </svg>
                    <span>WhatsApp</span>
                </a>

                <a href="{{ $mediasosial->instagram ?? 'https://www.instagram.com/shandikaxi.pp?cnvx=NGVtem5ydHFneWM4' }}" target="_blank" rel="noopener noreferrer" class="social-btn ig">
                    <i class="fa-brands fa-instagram"></i>
                    <svg class="ico" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M7.8 2h8.4C19.4 2 22 4.6 22 7.8v8.4a5.8 5.8 0 0 1-5.8 5.8H7.8C4.6 22 2 19.4 2 16.2V7.8A5.8 5.8 0 0 1 7.8 2Zm-.2 2A3.6 3.6 0 0 0 4 7.6v8.8C4 18.39 5.61 20 7.6 20h8.8a3.6 3.6 0 0 0 3.6-3.6V7.6C20 5.61 18.39 4 16.4 4H7.6Zm9.65 1.5a1.25 1.25 0 1 1 0 2.5 1.25 1.25 0 0 1 0-2.5ZM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10Zm0 2a3 3 0 1 0 0 6 3 3 0 0 0 0-6Z" />
                    </svg>
                    <span>Instagram</span>
                </a>

                <a href="{{ $mediasosial->tiktok ?? 'https://www.tiktok.com/@shandika132?is_from_webapp=1&sender_device=pc' }}" target="_blank" rel="noopener noreferrer" class="social-btn tt">
                    <i class="fa-brands fa-tiktok"></i>
                    <svg class="ico" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-5.2 1.74 2.89 2.89 0 0 1 2.31-4.64 2.93 2.93 0 0 1 .88.13V9.4a6.84 6.84 0 0 0-1-.05A6.33 6.33 0 0 0 5 20.1a6.34 6.34 0 0 0 10.86-4.43v-7a8.16 8.16 0 0 0 4.77 1.52v-3.4a4.85 4.85 0 0 1-1-.1Z" />
                    </svg>
                    <span>TikTok</span>
                </a>

                <a href="{{ $mediasosial->github ?? 'https://github.com/shandikaKana' }}" target="_blank" rel="noopener noreferrer" class="social-btn gh">
                    <i class="fa-brands fa-github"></i>
                    <svg class="ico" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 2a10 10 0 0 0-3.16 19.49c.5.09.68-.22.68-.48v-1.7c-2.78.6-3.37-1.34-3.37-1.34-.45-1.16-1.11-1.47-1.11-1.47-.91-.62.07-.61.07-.61 1 .07 1.53 1.03 1.53 1.03.89 1.52 2.34 1.08 2.91.83.09-.65.35-1.09.63-1.34-2.22-.25-4.55-1.11-4.55-4.94 0-1.09.39-1.98 1.03-2.68-.1-.25-.45-1.27.1-2.64 0 0 .84-.27 2.75 1.02a9.58 9.58 0 0 1 5 0c1.91-1.29 2.75-1.02 2.75-1.02.55 1.37.2 2.39.1 2.64.64.7 1.03 1.59 1.03 2.68 0 3.84-2.34 4.68-4.57 4.93.36.31.68.92.68 1.85v2.75c0 .27.18.58.69.48A10 10 0 0 0 12 2Z" />
                    </svg>
                    <span>GitHub</span>
                </a>
            </div>
    </header>

    <!-- STICKY TAB NAVIGATION -->
    <nav class="sticky-nav-wrapper" id="stickyNav">
        <div class="container">
            <div class="tab-nav" role="tablist">
                <button class="tab-btn active" data-target="tab-pribadi" role="tab" aria-selected="true">
                    <svg class="ico" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4Zm0 2c-4.42 0-8 2.24-8 5v1h16v-1c0-2.76-3.58-5-8-5Z" />
                    </svg>
                    <span data-i18n="tab_pribadi">Informasi Pribadi</span>
                </button>
                <button class="tab-btn" data-target="tab-project" role="tab" aria-selected="false">
                    <svg class="ico" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="m8.7 15.9-3.6-3.6 3.6-3.6-1.4-1.4-5 5 5 5 1.4-1.4Zm6.6 0 3.6-3.6-3.6-3.6 1.4-1.4 5 5-5 5-1.4-1.4Zm-1.7-9.6-3 12 1.9.5 3-12-1.9-.5Z" />
                    </svg>
                    <span data-i18n="tab_project">Project</span>
                </button>
                <button class="tab-btn" data-target="tab-pengalaman" role="tab" aria-selected="false">
                    <svg class="ico" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M10 4h4a2 2 0 0 1 2 2v2h4a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-9a2 2 0 0 1 2-2h4V6a2 2 0 0 1 2-2Zm4 4V6h-4v2h4Zm-10 4v7h16v-7h-5v2h-6v-2H4Z" />
                    </svg>
                    <span data-i18n="tab_pengalaman">Pengalaman Kerja</span>
                </button>
                <button class="tab-btn" data-target="tab-sertifikat" role="tab" aria-selected="false">
                    <svg class="ico" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 2a7 7 0 0 0-3.5 13.05V22l3.5-1.75L15.5 22v-6.95A7 7 0 0 0 12 2Zm0 2a5 5 0 1 1-5 5 5 5 0 0 1 5-5Z" />
                    </svg>
                    <span data-i18n="tab_sertifikat">Sertifikat</span>
                </button>
            </div>
        </div>
    </nav>

    <!-- KONTEN TAB DINAMIS -->
    <main class="main-content">
        <div class="container">

            <section id="tab-pribadi" class="tab-panel active" role="tabpanel">
                <h2 class="section-title">
                    <svg class="ico" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M3 5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5Zm5 5a2 2 0 1 0 0-4 2 2 0 0 0 0 4Zm-3 7c0-1.67 2-2.5 3-2.5s3 .83 3 2.5v1H5v-1Zm8-9h6v2h-6V8Zm0 4h6v2h-6v-2Zm0 4h4v2h-4v-2Z" />
                    </svg>
                    <span data-i18n="heading_pribadi">Informasi Pribadi:</span>
                </h2>
                <div class="info-grid">
                    <div class="card">
                        <ul class="info-list">
                            <li>
                                <span class="info-label" data-i18n="label_nama">Nama Lengkap</span>
                                <span class="info-value">{{ $informasipribadi->nama_lengkap ?? 'Shandika Kanaya Ganespati' }}</span>
                            </li>

                            <li>
                                <span class="info-label">Pendidikan Pertama</span>
                                <span class="info-value">{{ $informasipribadi->pendidikan_pertama ?? 'S1 - Informatika' }}</span>
                            </li>
                            @if(!empty($informasipribadi?->pendidikan_kedua))
                            <li>
                                <span class="info-label">Pendidikan Kedua</span>
                                <span class="info-value">{{ $informasipribadi->pendidikan_kedua }}</span>
                            </li>

                            @endif
                            @if(!empty($informasipribadi?->pendidikan_ketiga))
                            <li>
                                <span class="info-label">Pendidikan Ketiga</span>
                                <span class="info-value">{{ $informasipribadi->pendidikan_ketiga }}</span>
                            </li>
                            @endif

                            <li>
                                <span class="info-label" data-i18n="label_domisili">Domisili</span>
                                <span class="info-value">
                                    @php
                                    $domisiliList = array_filter([
                                    $informasipribadi->domisili_wilayah ?? null,
                                    $informasipribadi->domisili_negara ?? null,
                                    ]);
                                    @endphp
                                    {{ !empty($domisiliList) ? implode(', ', $domisiliList) : 'Jakarta, Indonesia' }}
                                </span>
                            </li>
                        </ul>
                    </div>

                    <div class="card">
                        <h3 style="font-size: 1rem; margin-bottom: 10px; color: var(--accent);" data-i18n="ringkasan_title">Ringkasan Profil</h3>
                        <p style="font-size: 0.92rem; color: var(--text-secondary);" data-i18n="ringkasan_desc">
                            {{ $informasipribadi->ringkasan_profile ?? 'Mahasiswa Informatika yang berfokus pada pengembangan aplikasi web Full-Stack (Laravel, PHP, MySQL, JavaScript), perancangan antarmuka UI/UX yang responsif, serta manajemen basis data dan jaringan komputer.' }}
                        </p>
                        <div class="tech-tags" style="margin-top: 14px;">
                            @if(!empty($informasipribadi?->skill))
                            <span class="tech-tag">{{ $informasipribadi->skill }}</span>
                            @else
                            <span class="tech-tag">Laravel</span>
                            <span class="tech-tag">PHP</span>
                            <span class="tech-tag">MySQL</span>
                            <span class="tech-tag">HTML5 & CSS3</span>
                            <span class="tech-tag">JavaScript</span>
                            <span class="tech-tag">UI/UX Figma</span>
                            @endif
                        </div>
                    </div>
                </div>
            </section>

            <!-- TAB 2: PROJECT -->
            <section id="tab-project" class="tab-panel" role="tabpanel">
                <h2 class="section-title">
                    <svg class="ico" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M4 5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v11a2 2 0 0 1-2 2h-4l2 2v1H8v-1l2-2H6a2 2 0 0 1-2-2V5Zm2 0v9h12V5H6Z" />
                    </svg>
                    <span data-i18n="heading_project">Project Unggulan:</span>
                </h2>

                <div class="project-grid">
                    @forelse ($projectunggulanpribadi as $project)
                    @php
                    $skills = is_array($project->skill)
                    ? $project->skill
                    : (json_decode($project->skill, true) ?: array_filter(array_map('trim', explode(',', (string) $project->skill))));
                    $projectUrl = $project->link_project ?: 'https://example.com/pendaftaran-otomatis';
                    @endphp

                    <article class="card">
                        <h3 class="project-title">{{ $project->nama_project }}</h3>
                        <p class="project-desc">{{ $project->project_unggulan }}</p>

                        <div class="tech-tags">
                            @forelse ($skills as $itemSkill)
                            <span class="tech-tag">{{ $itemSkill }}</span>
                            @empty
                            <span class="tech-tag">Laravel</span>
                            @endforelse
                        </div>

                        <div class="link-container">
                            <label>Link Project:</label>
                            <div class="link-input-group">
                                <input
                                    type="text"
                                    class="generated-link"
                                    value="{{ $projectUrl }}"
                                    readonly>
                                <button type="button" class="btn-copy" onclick="lihatProjectLink(this)">lihat</button>
                                <button type="button" class="btn-copy" onclick="copyProjectLink(this)">Copy</button>
                                <button type="button" class="btn-copy" onclick="bagikanKeWhatsApp(this, @js($project->nama_project))">bagikan</button>
                            </div>
                        </div>
                    </article>
                    @empty
                    <article class="card">
                        <h3 class="project-title">nama project</h3>
                        <p class="project-desc">Sistem katalog program pelatihan aktif dan panel admin dengan filter lokasi kota dan integrasi pendaftaran otomatis.</p>
                        <div class="tech-tags">
                            <span class="tech-tag">Laravel</span>
                            <span class="tech-tag">Blade</span>
                            <span class="tech-tag">MySQL</span>
                        </div>
                        <div class="link-container">
                            <label>Link Project:</label>
                            <div class="link-input-group">
                                <input
                                    type="text"
                                    class="generated-link"
                                    value="https://example.com/pendaftaran-otomatis"
                                    readonly>
                                <button type="button" class="btn-copy" onclick="lihatProjectLink(this)">lihat</button>
                                <button type="button" class="btn-copy" onclick="copyProjectLink(this)">Copy</button>
                                <button type="button" class="btn-copy" onclick="bagikanKeWhatsApp(this, 'nama project')">bagikan</button>
                            </div>
                        </div>
                    </article>
                    @endforelse
                </div>
            </section>

            <!-- TAB 3: PENGALAMAN KERJA & ORGANISASI -->
            <section id="tab-pengalaman" class="tab-panel" role="tabpanel">
                <!-- PENGALAMAN KERJA -->
                <h2 class="section-title">
                    <svg class="ico" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M10 4h4a2 2 0 0 1 2 2v2h4a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2v-9a2 2 0 0 1 2-2h4V6a2 2 0 0 1 2-2Zm4 4V6h-4v2h4Z" />
                    </svg>
                    <span data-i18n="heading_pengalaman">Pengalaman Kerja:</span>
                </h2>

                <div class="timeline">
                    @forelse ($pengalamanKerja as $kerja)
                    @php
                    $mulaiKerja = $kerja->mulai_bekerja
                    ? \Carbon\Carbon::parse($kerja->mulai_bekerja)->translatedFormat('M Y')
                    : '';
                    $akhirKerja = $kerja->akhir_bekerja
                    ? \Carbon\Carbon::parse($kerja->akhir_bekerja)->translatedFormat('M Y')
                    : 'Sekarang';
                    @endphp

                    <div class="card">
                        <div class="timeline-header">
                            <div>
                                <div class="timeline-role">{{ $kerja->devisi }}</div>
                                <div class="timeline-company">{{ $kerja->nama_perusahaan }}</div>
                            </div>
                            <span class="timeline-date">
                                {{ $mulaiKerja ? $mulaiKerja . ' - ' . $akhirKerja : $akhirKerja }}
                            </span>
                        </div>
                    </div>
                    @empty
                    <div class="card">
                        <div class="timeline-header">
                            <div>
                                <div class="timeline-role" data-i18n="exp1_role">Full-Stack Web Developer (Freelance / Project)</div>
                                <div class="timeline-company" data-i18n="exp1_comp">Pengembangan Sistem Informasi & Web</div>
                            </div>
                            <span class="timeline-date" data-i18n="exp1_date">2025 - Sekarang</span>
                        </div>
                        <p style="font-size: 0.9rem; color: var(--text-secondary);" data-i18n="exp1_desc">
                            Membangun aplikasi web berbasis Laravel dari perancangan skema basis data relasional (ERD/LRS), pembuatan RESTful routes, hingga optimasi tampilan responsif lintas perangkat mobile dan tablet.
                        </p>
                    </div>
                    @endforelse
                </div>

                <!-- PENGALAMAN ORGANISASI -->
                <h2 class="section-title" style="margin-top: 24px;">
                    <svg class="ico" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3Zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3Zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5Zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5Z" />
                    </svg>
                    <span data-i18n="heading_organisasi">Pengalaman Organisasi:</span>
                </h2>
                -

            </section>
            <!-- TAB 4: SERTIFIKAT -->
            <section id="tab-sertifikat" class="tab-panel" role="tabpanel">
                <h2 class="section-title">
                    <svg class="ico" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M12 2a7 7 0 0 0-3.5 13.05V22l3.5-1.75L15.5 22v-6.95A7 7 0 0 0 12 2Zm0 2a5 5 0 1 1-5 5 5 5 0 0 1 5-5Z" />
                    </svg>
                    <span data-i18n="heading_sertifikat">Sertifikat pelatihan, seminar, workshop:</span>
                </h2>
                <span>maaf!! sementara sertifikat pelatihan, seminar, workshop belum tersedia.</span>
                <!-- <div class="cert-grid">
                    @forelse ($sertifikatPelatihan as $sertifikat)
                    @php
                    $tanggalDiselenggarakan = $sertifikat->tanggal_diselenggarakan
                    ? \Carbon\Carbon::parse($sertifikat->tanggal_diselenggarakan)->translatedFormat('d M Y')
                    : '';
                    $fileUrl = $sertifikat->file_sertifikat
                    ? asset('storage/' . $sertifikat->file_sertifikat)
                    : null;
                    @endphp

                    <div class="card cert-card">
                        <div class="cert-icon">
                            <svg class="ico ico-lg" viewBox="0 0 24 24" aria-hidden="true">
                                <path d="M6 3a3 3 0 1 0 1 5.83V11a3 3 0 0 0 3 3h4a3 3 0 0 0 3-3V8.83A3 3 0 1 0 15 8.83V11a1 1 0 0 1-1 1h-4a1 1 0 0 1-1-1V8.83A3 3 0 0 0 6 3Zm0 12a3 3 0 1 0 1 5.83V21h2v-.17A3 3 0 0 0 6 15Z" />
                            </svg>
                        </div>
                        <div>
                            <h3 style="font-size: 1rem; font-weight: 700;">{{ $sertifikat->nama_file }}</h3>
                            <p style="font-size: 0.85rem; color: var(--text-secondary);">
                                {{ ucfirst($sertifikat->jenis_kegiatan) }} • {{ $sertifikat->nama_mata_kuliah }}
                                @if ($tanggalDiselenggarakan)
                                • {{ $tanggalDiselenggarakan }}
                                @endif
                            </p>
                            @if ($fileUrl)
                            <a
                                href="{{ $fileUrl }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                style="display: inline-block; margin-top: 0.4rem; font-size: 0.82rem; font-weight: 600; color: var(--primary, #4f46e5); text-decoration: none;">
                                Lihat Sertifikat
                            </a>
                            @endif
                        </div>
                    </div>
                    @empty
                    @endforelse -->
                </div>
            </section>

        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            // Sembunyikan <i class="fa-..."> jika FontAwesome webfont tidak termuat, sehingga SVG tetap tampil bersih
            const testSpan = document.createElement('span');
            testSpan.className = 'fa-solid fa-globe';
            testSpan.style.position = 'absolute';
            testSpan.style.visibility = 'hidden';
            document.body.appendChild(testSpan);
            const faLoaded = getComputedStyle(testSpan).fontFamily.toLowerCase().includes('font awesome');
            testSpan.remove();

            document.querySelectorAll('.fa-brands, .fa-solid').forEach(faEl => {
                if (faLoaded) {
                    const nextSvg = faEl.nextElementSibling;
                    if (nextSvg && nextSvg.classList.contains('ico')) {
                        nextSvg.style.display = 'none';
                    }
                } else {
                    faEl.style.display = 'none';
                }
            });

            const baseId = {
                page_title: 'Portofolio - Shandika Kanaya Ganespati',
                status_title: 'Siap Berkolaborasi',
                jenjang_title: 'Pilih Jenjang Pendidikan',
                jurusan_title: 'Pilih atau Ketik Jurusan',
                jurusan_placeholder: 'Informatika / Semua Jurusan',
                default_jurusan: 'Semua Jurusan',
                tab_pribadi: 'Informasi Pribadi',
                tab_project: 'Project',
                tab_pengalaman: 'Pengalaman Kerja',
                tab_sertifikat: 'Sertifikat',
                heading_pribadi: 'Informasi Pribadi',
                label_nama: 'Nama Lengkap',
                label_pendidikan: 'Pendidikan Terkini',
                label_domisili: 'Domisili',
                label_status: 'Status',
                val_status: 'Terbuka untuk Peluang',
                ringkasan_title: 'Ringkasan Profil',
                ringkasan_desc: 'Mahasiswa Informatika yang berfokus pada pengembangan aplikasi web Full-Stack (Laravel, PHP, MySQL, JavaScript), perancangan antarmuka UI/UX yang responsif, serta manajemen basis data dan jaringan komputer.',
                heading_project: 'Project Unggulan',
                p1_badge: 'Aplikasi Web',
                p1_title: 'Portal Pelatihan K3 & Manajemen',
                p1_desc: 'Sistem katalog program pelatihan aktif dan panel admin dengan filter lokasi kota dan integrasi pendaftaran otomatis.',
                p2_badge: 'Sistem Enterprise',
                p2_title: 'Sistem Manajemen Peternakan',
                p2_desc: 'Aplikasi multi-role (Owner, Peternak, Pengemudi) dilengkapi pencatatan inventaris dan cetak QR Code batch.',
                p3_badge: 'Desain UI/UX',
                p3_title: 'Redesign Evaluasi UX Mobile App',
                p3_desc: 'Riset pengguna dengan metode Design Thinking, Crazy 8s wireframing, hingga prototipe interaktif responsif.',
                heading_pengalaman: 'Pengalaman Kerja & Organisasi',
                exp1_role: 'Full-Stack Web Developer (Freelance / Project)',
                exp1_comp: 'Pengembangan Sistem Informasi & Web',
                exp1_date: '2025 - Sekarang',
                exp1_desc: 'Membangun aplikasi web berbasis Laravel dari perancangan skema basis data relasional (ERD/LRS), pembuatan RESTful routes, hingga optimasi tampilan responsif lintas perangkat mobile dan tablet.',
                exp2_role: 'Network & System Lab Assistant / Project',
                exp2_comp: 'Simulasi Jaringan & Administrasi Server',
                exp2_date: '2025 - 2026',
                exp2_desc: 'Melakukan konfigurasi jaringan MikroTik Hotspot menggunakan VirtualBox dan Winbox, manajemen IPv4/IPv6, serta perhitungan alokasi bandwidth.',
                heading_sertifikat: 'Sertifikat & Pelatihan',
                cert1_title: 'Full-Stack Web Development',
                cert1_sub: 'Laravel, PHP & Basis Data Relasional • 2026',
                cert2_title: 'MikroTik Certified Network Associate',
                cert2_sub: 'Routing, Hotspot & Keamanan Jaringan • 2026',
                cert3_title: 'UI/UX Design & Prototyping',
                cert3_sub: 'Design Thinking & Wireframing Figma • 2025',
                cert4_title: 'Seminar Kewirausahaan Digital',
                cert4_sub: 'BSI Entrepreneur Center • 2025'
            };

            const baseEn = {
                page_title: 'Portfolio - Shandika Kanaya Ganespati',
                status_title: 'Open to Collaborate',
                jenjang_title: 'Select Education Level',
                jurusan_title: 'Select or Type Major',
                jurusan_placeholder: 'Informatics / All Majors',
                default_jurusan: 'All Majors',
                tab_pribadi: 'Personal Info',
                tab_project: 'Projects',
                tab_pengalaman: 'Work Experience',
                tab_sertifikat: 'Certificates',
                heading_pribadi: 'Personal Information',
                label_nama: 'Full Name',
                label_pendidikan: 'Current Education',
                label_domisili: 'Location',
                label_status: 'Status',
                val_status: 'Open to Opportunities',
                ringkasan_title: 'Profile Summary',
                ringkasan_desc: 'Informatics student focused on Full-Stack web application development (Laravel, PHP, MySQL, JavaScript), responsive UI/UX interface design, database management, and computer networking.',
                heading_project: 'Featured Projects',
                p1_badge: 'Web Application',
                p1_title: 'K3 & Management Training Portal',
                p1_desc: 'Active training catalog system and admin panel with city location filtering and automated registration integration.',
                p2_badge: 'Enterprise System',
                p2_title: 'Poultry Farm Management System',
                p2_desc: 'Multi-role application (Owner, Farmer, Driver) with inventory tracking and batch QR Code printing.',
                p3_badge: 'UI/UX Design',
                p3_title: 'Mobile App UX Evaluation Redesign',
                p3_desc: 'User research using Design Thinking, Crazy 8s wireframing, and responsive interactive prototypes.',
                heading_pengalaman: 'Work & Organization Experience',
                exp1_role: 'Full-Stack Web Developer (Freelance / Project)',
                exp1_comp: 'Information Systems & Web Development',
                exp1_date: '2025 - Present',
                exp1_desc: 'Built Laravel web applications from relational database schema design (ERD/LRS) and RESTful routing to responsive layouts across mobile and tablet devices.',
                exp2_role: 'Network & System Lab Assistant / Project',
                exp2_comp: 'Network Simulation & Server Administration',
                exp2_date: '2025 - 2026',
                exp2_desc: 'Configured MikroTik Hotspot networks using VirtualBox and Winbox, IPv4/IPv6 management, and bandwidth allocation calculations.',
                heading_sertifikat: 'Certificates & Training',
                cert1_title: 'Full-Stack Web Development',
                cert1_sub: 'Laravel, PHP & Relational Database • 2026',
                cert2_title: 'MikroTik Certified Network Associate',
                cert2_sub: 'Routing, Hotspot & Network Security • 2026',
                cert3_title: 'UI/UX Design & Prototyping',
                cert3_sub: 'Design Thinking & Figma Wireframing • 2025',
                cert4_title: 'Digital Entrepreneurship Seminar',
                cert4_sub: 'BSI Entrepreneur Center • 2025'
            };

            const jpDict = {
                page_title: 'ポートフォリオ - Shandika Kanaya Ganespati',
                status_title: 'コラボ歓迎',
                jenjang_title: '学歴を選択',
                jurusan_title: '専攻を選択または入力',
                jurusan_placeholder: '情報工学 / 全専攻',
                default_jurusan: '全専攻',
                tab_pribadi: '個人情報',
                tab_project: 'プロジェクト',
                tab_pengalaman: '職務経歴',
                tab_sertifikat: '資格・認定',
                heading_pribadi: '個人情報',
                label_nama: '氏名',
                label_pendidikan: '現在の学歴',
                label_domisili: '居住地',
                label_status: 'ステータス',
                val_status: 'オファー受付中',
                ringkasan_title: 'プロフィール概要',
                ringkasan_desc: 'Laravel・PHP・MySQL・JavaScriptを用いたフルスタックWeb開発、レスポンシブなUI/UX設計、データベース管理、ネットワーク構築を学ぶ情報系学生です。',
                heading_project: '主なプロジェクト',
                p1_badge: 'Webアプリ',
                p1_title: '安全管理・研修ポータル',
                p1_desc: '都市別フィルターと自動登録連携を備えた研修カタログおよび管理パネルシステム。',
                p2_badge: '業務システム',
                p2_title: '養鶏管理システム',
                p2_desc: '複数ロール（オーナー・飼育担当・ドライバー）対応の在庫管理とバッチQRコード発行機能。',
                p3_badge: 'UI/UXデザイン',
                p3_title: 'モバイルアプリUX改善リデザイン',
                p3_desc: 'デザイン思考、Crazy 8sワイヤーフレーム、レスポンシブなインタラクティブ試作を実施。',
                heading_pengalaman: '職務・活動経歴',
                exp1_role: 'フルスタックWebデベロッパー（フリーランス／案件）',
                exp1_comp: '情報システム・Web開発',
                exp1_date: '2025年 - 現在',
                exp1_desc: 'リレーショナルDB設計（ERD/LRS）やルーティングからスマホ・タブレット対応のレスポンシブ画面までLaravelで開発。',
                exp2_role: 'ネットワーク・システム実習補助／案件',
                exp2_comp: 'ネットワーク検証・サーバー管理',
                exp2_date: '2025年 - 2026年',
                exp2_desc: 'VirtualBoxとWinboxを用いたMikroTik Hotspot構築、IPv4/IPv6管理、帯域割り当て計算を担当。',
                heading_sertifikat: '資格・研修',
                cert1_title: 'フルスタックWeb開発',
                cert1_sub: 'Laravel, PHP & リレーショナルDB • 2026',
                cert2_title: 'MikroTik認定ネットワークアソシエイト',
                cert2_sub: 'ルーティング・Hotspot・セキュリティ • 2026',
                cert3_title: 'UI/UXデザイン＆プロトタイピング',
                cert3_sub: 'デザイン思考・Figmaワイヤーフレーム • 2025',
                cert4_title: 'デジタル起業セミナー',
                cert4_sub: 'BSIアントレプレナーセンター • 2025'
            };

            const krDict = {
                page_title: '포트폴리오 - Shandika Kanaya Ganespati',
                status_title: '협업 가능',
                jenjang_title: '학위 과정 선택',
                jurusan_title: '전공 선택 또는 입력',
                jurusan_placeholder: '정보학 / 전체 전공',
                default_jurusan: '전체 전공',
                tab_pribadi: '개인 정보',
                tab_project: '프로젝트',
                tab_pengalaman: '경력 사항',
                tab_sertifikat: '자격증',
                heading_pribadi: '개인 정보',
                label_nama: '이름',
                label_pendidikan: '현재 학력',
                label_domisili: '거주지',
                label_status: '상태',
                val_status: '기회 열려 있음',
                ringkasan_title: '프로필 요약',
                ringkasan_desc: 'Laravel, PHP, MySQL, JavaScript 기반 풀스택 웹 개발, 반응형 UI/UX 디자인, 데이터베이스 및 네트워크 관리를 다루는 정보학 전공 학생입니다.',
                heading_project: '주요 프로젝트',
                p1_badge: '웹 애플리케이션',
                p1_title: '안전관리 및 교육 포털',
                p1_desc: '도시별 필터링과 자동 등록 연동이 포함된 교육 프로그램 카탈로그 및 관리자 패널입니다.',
                p2_badge: '엔터프라이즈 시스템',
                p2_title: '양계장 관리 시스템',
                p2_desc: '다중 역할(소유자, 사육사, 기사) 지원 재고 관리 및 배치 QR 코드 출력 시스템입니다.',
                p3_badge: 'UI/UX 디자인',
                p3_title: '모바일 앱 UX 평가 리디자인',
                p3_desc: '디자인 씽킹, Crazy 8s 와이어프레이밍 및 반응형 인터랙티브 프로토타입 제작을 진행했습니다.',
                heading_pengalaman: '경력 및 활동',
                exp1_role: '풀스택 웹 개발자 (프리랜서 / 프로젝트)',
                exp1_comp: '정보시스템 및 웹 개발',
                exp1_date: '2025 - 현재',
                exp1_desc: 'ERD/LRS 데이터베이스 설계와 라우팅부터 모바일·태블릿 반응형 화면까지 Laravel로 웹 앱을 구축했습니다.',
                exp2_role: '네트워크 및 시스템 실습 보조 / 프로젝트',
                exp2_comp: '네트워크 시뮬레이션 및 서버 관리',
                exp2_date: '2025 - 2026',
                exp2_desc: 'VirtualBox와 Winbox를 활용한 MikroTik Hotspot 구성, IPv4/IPv6 관리 및 대역폭 계산을 수행했습니다.',
                heading_sertifikat: '자격증 및 교육',
                cert1_title: '풀스택 웹 개발',
                cert1_sub: 'Laravel, PHP & 관계형 데이터베이스 • 2026',
                cert2_title: 'MikroTik 공인 네트워크 어소시에이트',
                cert2_sub: '라우팅, Hotspot 및 네트워크 보안 • 2026',
                cert3_title: 'UI/UX 디자인 및 프로토타이핑',
                cert3_sub: '디자인 씽킹 및 Figma 와이어프레임 • 2025',
                cert4_title: '디지털 창업 세미나',
                cert4_sub: 'BSI 창업센터 • 2025'
            };

            const cnDict = {
                page_title: '作品集 - Shandika Kanaya Ganespati',
                status_title: '欢迎合作',
                jenjang_title: '选择学历层次',
                jurusan_title: '选择或输入专业',
                jurusan_placeholder: '信息学 / 所有专业',
                default_jurusan: '所有专业',
                tab_pribadi: '个人信息',
                tab_project: '项目',
                tab_pengalaman: '工作经历',
                tab_sertifikat: '证书',
                heading_pribadi: '个人信息',
                label_nama: '姓名',
                label_pendidikan: '当前学历',
                label_domisili: '所在地',
                label_status: '状态',
                val_status: '寻找机会中',
                ringkasan_title: '个人简介',
                ringkasan_desc: '专注于全栈 Web 应用开发（Laravel、PHP、MySQL、JavaScript）、响应式 UI/UX 界面设计、数据库管理及计算机网络的信息学学生。',
                heading_project: '精选项目',
                p1_badge: 'Web 应用',
                p1_title: '安全与管理培训门户',
                p1_desc: '具备城市筛选和自动报名集成的培训目录系统及管理后台。',
                p2_badge: '企业系统',
                p2_title: '家禽养殖管理系统',
                p2_desc: '支持多角色（场主、饲养员、司机）的库存记录与批次二维码打印系统。',
                p3_badge: 'UI/UX 设计',
                p3_title: '移动应用 UX 评估重设计',
                p3_desc: '采用设计思维、Crazy 8s 线框图及响应式交互原型进行用户研究与设计。',
                heading_pengalaman: '工作与组织经历',
                exp1_role: '全栈 Web 开发工程师（自由职业 / 项目）',
                exp1_comp: '信息系统与 Web 开发',
                exp1_date: '2025 - 至今',
                exp1_desc: '基于 Laravel 构建 Web 应用，涵盖关系型数据库设计（ERD/LRS）、路由及移动端与平板响应式适配。',
                exp2_role: '网络与系统实验室助教 / 项目',
                exp2_comp: '网络仿真与服务器管理',
                exp2_date: '2025 - 2026',
                exp2_desc: '使用 VirtualBox 与 Winbox 配置 MikroTik Hotspot 网络、IPv4/IPv6 管理及带宽分配计算。',
                heading_sertifikat: '证书与培训',
                cert1_title: '全栈 Web 开发',
                cert1_sub: 'Laravel, PHP 与关系型数据库 • 2026',
                cert2_title: 'MikroTik 认证网络工程师',
                cert2_sub: '路由、Hotspot 与网络安全 • 2026',
                cert3_title: 'UI/UX 设计与原型制作',
                cert3_sub: '设计思维与 Figma 线框 • 2025',
                cert4_title: '数字创业研讨会',
                cert4_sub: 'BSI 创业中心 • 2025'
            };

            const arDict = {
                page_title: 'ملف الأعمال - Shandika Kanaya Ganespati',
                status_title: 'متاح للتعاون',
                jenjang_title: 'اختر المرحلة الدراسية',
                jurusan_title: 'اختر أو اكتب التخصص',
                jurusan_placeholder: 'المعلوماتية / جميع التخصصات',
                default_jurusan: 'جميع التخصصات',
                tab_pribadi: 'المعلومات الشخصية',
                tab_project: 'المشاريع',
                tab_pengalaman: 'الخبرات العملية',
                tab_sertifikat: 'الشهادات',
                heading_pribadi: 'المعلومات الشخصية',
                label_nama: 'الاسم الكامل',
                label_pendidikan: 'المستوى التعليمي الحالي',
                label_domisili: 'الإقامة',
                label_status: 'الحالة',
                val_status: 'متاح للفرص',
                ringkasan_title: 'نبذة تعريفية',
                ringkasan_desc: 'طالب معلوماتية مهتم بتطوير تطبيقات الويب المتكاملة (Laravel, PHP, MySQL, JavaScript)، وتصميم واجهات UI/UX متجاوبة، وإدارة قواعد البيانات والشبكات.',
                heading_project: 'أبرز المشاريع',
                p1_badge: 'تطبيق ويب',
                p1_title: 'بوابة التدريب والسلامة والإدارة',
                p1_desc: 'نظام كتالوج للبرامج التدريبية ولوحة إدارة مع تصفية حسب المدينة وربط التسجيل التلقائي.',
                p2_badge: 'نظام مؤسسي',
                p2_title: 'نظام إدارة مزارع الدواجن',
                p2_desc: 'تطبيق متعدد الأدوار (المالك، المربي، السائق) مع تتبع المخزون وطباعة رموز QR للدفعات.',
                p3_badge: 'تصميم UI/UX',
                p3_title: 'إعادة تصميم تجربة المستخدم لتطبيق جوال',
                p3_desc: 'بحث مستخدمين باستخدام التفكير التصميمي، ورسم الإطارات الشبكية Crazy 8s، ونماذج تفاعلية متجاوبة.',
                heading_pengalaman: 'الخبرات العملية والأنشطة',
                exp1_role: 'مطور ويب متكامل (عمل حر / مشاريع)',
                exp1_comp: 'تطوير نظم المعلومات والويب',
                exp1_date: '2025 - الآن',
                exp1_desc: 'بناء تطبيقات ويب باستخدام Laravel بدءًا من تصميم قواعد البيانات العلائقية وحتى التوافق مع الجوال والتابلت.',
                exp2_role: 'مساعد مختبر الشبكات والأنظمة / مشاريع',
                exp2_comp: 'محاكاة الشبكات وإدارة الخوادم',
                exp2_date: '2025 - 2026',
                exp2_desc: 'إعداد شبكات MikroTik Hotspot عبر VirtualBox وWinbox، وإدارة IPv4/IPv6 وحساب توزيع النطاق الترددي.',
                heading_sertifikat: 'الشهادات والدورات',
                cert1_title: 'تطوير الويب المتكامل',
                cert1_sub: 'Laravel وPHP وقواعد البيانات العلائقية • 2026',
                cert2_title: 'شهادة MikroTik للشبكات',
                cert2_sub: 'التوجيه وHotspot وأمن الشبكات • 2026',
                cert3_title: 'تصميم UI/UX والنماذج الأولية',
                cert3_sub: 'التفكير التصميمي وإطارات Figma • 2025',
                cert4_title: 'ندوة ريادة الأعمال الرقمية',
                cert4_sub: 'مركز ريادة الأعمال BSI • 2025'
            };

            const frDict = {
                ...baseEn,
                page_title: 'Portfolio - Shandika Kanaya Ganespati',
                status_title: 'Disponible pour collaborer',
                jenjang_title: 'Choisir le niveau d’études',
                jurusan_title: 'Choisir ou saisir la filière',
                jurusan_placeholder: 'Informatique / Toutes filières',
                default_jurusan: 'Toutes filières',
                tab_pribadi: 'Infos personnelles',
                tab_project: 'Projets',
                tab_pengalaman: 'Expérience',
                tab_sertifikat: 'Certificats',
                heading_pribadi: 'Informations personnelles',
                label_nama: 'Nom complet',
                label_pendidikan: 'Formation actuelle',
                label_domisili: 'Lieu de résidence',
                label_status: 'Statut',
                val_status: 'Ouvert aux opportunités',
                ringkasan_title: 'Résumé du profil',
                ringkasan_desc: 'Étudiant en informatique spécialisé dans le développement web Full-Stack (Laravel, PHP, MySQL, JavaScript), le design UI/UX réactif, les bases de données et les réseaux.',
                heading_project: 'Projets phares',
                p1_badge: 'Application Web',
                p1_title: 'Portail de formation SST & gestion',
                p1_desc: 'Catalogue de formations actives et panneau admin avec filtre par ville et inscription automatique.',
                p2_badge: 'Système entreprise',
                p2_title: 'Système de gestion avicole',
                p2_desc: 'Application multi-rôles (Propriétaire, Éleveur, Chauffeur) avec suivi des stocks et QR codes.',
                p3_badge: 'Design UI/UX',
                p3_title: 'Refonte UX d’application mobile',
                p3_desc: 'Recherche utilisateur avec Design Thinking, wireframes Crazy 8s et prototypes interactifs.',
                heading_pengalaman: 'Expérience professionnelle',
                exp1_role: 'Développeur Web Full-Stack (Freelance / Projet)',
                exp1_comp: 'Systèmes d’information & développement web',
                exp1_date: '2025 - Présent',
                exp1_desc: 'Développement d’applications web Laravel de la modélisation relationnelle (ERD/LRS) aux écrans mobiles et tablettes.',
                exp2_role: 'Assistant labo réseau & systèmes / Projet',
                exp2_comp: 'Simulation réseau & administration serveur',
                exp2_date: '2025 - 2026',
                exp2_desc: 'Configuration MikroTik Hotspot sur VirtualBox et Winbox, gestion IPv4/IPv6 et bande passante.',
                heading_sertifikat: 'Certificats & formations',
                cert1_title: 'Développement Web Full-Stack',
                cert1_sub: 'Laravel, PHP & Base de données relationnelle • 2026',
                cert2_title: 'MikroTik Certified Network Associate',
                cert2_sub: 'Routage, Hotspot & Sécurité réseau • 2026',
                cert3_title: 'Design UI/UX & prototypage',
                cert3_sub: 'Design Thinking & Wireframing Figma • 2025',
                cert4_title: 'Séminaire entrepreneuriat numérique',
                cert4_sub: 'BSI Entrepreneur Center • 2025'
            };

            const deDict = {
                ...baseEn,
                page_title: 'Portfolio - Shandika Kanaya Ganespati',
                status_title: 'Offen für Zusammenarbeit',
                jenjang_title: 'Bildungsabschluss wählen',
                jurusan_title: 'Fachrichtung wählen oder eingeben',
                jurusan_placeholder: 'Informatik / Alle Fachrichtungen',
                default_jurusan: 'Alle Fachrichtungen',
                tab_pribadi: 'Persönliche Daten',
                tab_project: 'Projekte',
                tab_pengalaman: 'Berufserfahrung',
                tab_sertifikat: 'Zertifikate',
                heading_pribadi: 'Persönliche Daten',
                label_nama: 'Vollständiger Name',
                label_pendidikan: 'Aktuelle Ausbildung',
                label_domisili: 'Wohnort',
                label_status: 'Status',
                val_status: 'Offen für Angebote',
                ringkasan_title: 'Profilübersicht',
                ringkasan_desc: 'Informatikstudent mit Fokus auf Full-Stack-Webentwicklung (Laravel, PHP, MySQL, JavaScript), responsives UI/UX-Design, Datenbanken und Netzwerke.',
                heading_project: 'Ausgewählte Projekte',
                p1_badge: 'Webanwendung',
                p1_title: 'Portal für Arbeitssicherheit & Management',
                p1_desc: 'Trainingskatalog und Admin-Panel mit Stadtfilter und automatischer Registrierung.',
                p2_badge: 'Unternehmenssystem',
                p2_title: 'Geflügelfarm-Managementsystem',
                p2_desc: 'Mehrrollen-App (Inhaber, Tierpfleger, Fahrer) mit Bestandsführung und Batch-QR-Codes.',
                p3_badge: 'UI/UX-Design',
                p3_title: 'Mobile-App-UX-Redesign',
                p3_desc: 'Nutzerforschung mit Design Thinking, Crazy-8s-Wireframes und interaktiven Prototypen.',
                heading_pengalaman: 'Berufs- & Projekterfahrung',
                exp1_role: 'Full-Stack-Webentwickler (Freelance / Projekt)',
                exp1_comp: 'Informationssysteme & Webentwicklung',
                exp1_date: '2025 - Heute',
                exp1_desc: 'Entwicklung von Laravel-Webanwendungen von relationalen Datenbankschemas (ERD/LRS) bis zu responsiven Layouts.',
                exp2_role: 'Netzwerk- & System-Lab-Assistent / Projekt',
                exp2_comp: 'Netzwerksimulation & Serveradministration',
                exp2_date: '2025 - 2026',
                exp2_desc: 'Konfiguration von MikroTik Hotspot mit VirtualBox und Winbox, IPv4/IPv6 und Bandbreite.',
                heading_sertifikat: 'Zertifikate & Schulungen',
                cert1_title: 'Full-Stack-Webentwicklung',
                cert1_sub: 'Laravel, PHP & Relationale Datenbank • 2026',
                cert2_title: 'MikroTik Certified Network Associate',
                cert2_sub: 'Routing, Hotspot & Netzwerksicherheit • 2026',
                cert3_title: 'UI/UX-Design & Prototyping',
                cert3_sub: 'Design Thinking & Figma Wireframing • 2025',
                cert4_title: 'Digitales Entrepreneurship-Seminar',
                cert4_sub: 'BSI Entrepreneur Center • 2025'
            };

            const esDict = {
                ...baseEn,
                page_title: 'Portafolio - Shandika Kanaya Ganespati',
                status_title: 'Disponible para colaborar',
                jenjang_title: 'Seleccionar nivel educativo',
                jurusan_title: 'Seleccionar o escribir carrera',
                jurusan_placeholder: 'Informática / Todas las carreras',
                default_jurusan: 'Todas las carreras',
                tab_pribadi: 'Información personal',
                tab_project: 'Proyectos',
                tab_pengalaman: 'Experiencia laboral',
                tab_sertifikat: 'Certificados',
                heading_pribadi: 'Información personal',
                label_nama: 'Nombre completo',
                label_pendidikan: 'Educación actual',
                label_domisili: 'Ubicación',
                label_status: 'Estado',
                val_status: 'Abierto a oportunidades',
                ringkasan_title: 'Resumen del perfil',
                ringkasan_desc: 'Estudiante de Informática enfocado en desarrollo web Full-Stack (Laravel, PHP, MySQL, JavaScript), diseño UI/UX adaptable, bases de datos y redes.',
                heading_project: 'Proyectos destacados',
                p1_badge: 'Aplicación web',
                p1_title: 'Portal de capacitación SST y gestión',
                p1_desc: 'Catálogo de cursos activos y panel de administración con filtro por ciudad y registro automático.',
                p2_badge: 'Sistema empresarial',
                p2_title: 'Sistema de gestión avícola',
                p2_desc: 'Aplicación multirol (Propietario, Granjero, Conductor) con inventario y códigos QR por lote.',
                p3_badge: 'Diseño UI/UX',
                p3_title: 'Rediseño de evaluación UX en app móvil',
                p3_desc: 'Investigación de usuarios con Design Thinking, wireframes Crazy 8s y prototipos interactivos.',
                heading_pengalaman: 'Experiencia laboral y proyectos',
                exp1_role: 'Desarrollador Web Full-Stack (Freelance / Proyecto)',
                exp1_comp: 'Sistemas de información y desarrollo web',
                exp1_date: '2025 - Actualidad',
                exp1_desc: 'Creación de aplicaciones web en Laravel desde esquemas relacionales (ERD/LRS) hasta diseños adaptables.',
                exp2_role: 'Asistente de laboratorio de redes y sistemas / Proyecto',
                exp2_comp: 'Simulación de redes y administración de servidores',
                exp2_date: '2025 - 2026',
                exp2_desc: 'Configuración de MikroTik Hotspot con VirtualBox y Winbox, gestión IPv4/IPv6 y ancho de banda.',
                heading_sertifikat: 'Certificados y capacitación',
                cert1_title: 'Desarrollo Web Full-Stack',
                cert1_sub: 'Laravel, PHP y Base de datos relacional • 2026',
                cert2_title: 'MikroTik Certified Network Associate',
                cert2_sub: 'Enrutamiento, Hotspot y Seguridad de red • 2026',
                cert3_title: 'Diseño UI/UX y prototipado',
                cert3_sub: 'Design Thinking y Wireframing en Figma • 2025',
                cert4_title: 'Seminario de emprendimiento digital',
                cert4_sub: 'BSI Entrepreneur Center • 2025'
            };

            const ptDict = {
                ...baseEn,
                page_title: 'Portfólio - Shandika Kanaya Ganespati',
                status_title: 'Disponível para colaborar',
                jenjang_title: 'Selecionar nível educacional',
                jurusan_title: 'Selecionar ou digitar curso',
                jurusan_placeholder: 'Informática / Todos os cursos',
                default_jurusan: 'Todos os cursos',
                tab_pribadi: 'Informações pessoais',
                tab_project: 'Projetos',
                tab_pengalaman: 'Experiência',
                tab_sertifikat: 'Certificados',
                heading_pribadi: 'Informações pessoais',
                label_nama: 'Nome completo',
                label_pendidikan: 'Formação atual',
                label_domisili: 'Localização',
                label_status: 'Status',
                val_status: 'Aberto a oportunidades',
                ringkasan_title: 'Resumo do perfil',
                ringkasan_desc: 'Estudante de Informática focado em desenvolvimento web Full-Stack (Laravel, PHP, MySQL, JavaScript), UI/UX responsivo, bancos de dados e redes.',
                heading_project: 'Projetos em destaque',
                p1_badge: 'Aplicação Web',
                p1_title: 'Portal de treinamento SST e gestão',
                p1_desc: 'Catálogo de treinamentos ativos e painel admin com filtro por cidade e inscrição automática.',
                p2_badge: 'Sistema corporativo',
                p2_title: 'Sistema de gestão avícola',
                p2_desc: 'Aplicação multi-papel (Proprietário, Criador, Motorista) com estoque e QR Code por lote.',
                p3_badge: 'Design UI/UX',
                p3_title: 'Redesign de avaliação UX em app mobile',
                p3_desc: 'Pesquisa com usuários usando Design Thinking, wireframes Crazy 8s e protótipos interativos.',
                heading_pengalaman: 'Experiência profissional e projetos',
                exp1_role: 'Desenvolvedor Web Full-Stack (Freelance / Projeto)',
                exp1_comp: 'Sistemas de informação e desenvolvimento web',
                exp1_date: '2025 - Atual',
                exp1_desc: 'Desenvolvimento de aplicações web em Laravel do esquema relacional (ERD/LRS) ao layout responsivo.',
                exp2_role: 'Assistente de lab de redes e sistemas / Projeto',
                exp2_comp: 'Simulação de redes e administração de servidores',
                exp2_date: '2025 - 2026',
                exp2_desc: 'Configuração de MikroTik Hotspot via VirtualBox e Winbox, IPv4/IPv6 e largura de banda.',
                heading_sertifikat: 'Certificados e treinamentos',
                cert1_title: 'Desenvolvimento Web Full-Stack',
                cert1_sub: 'Laravel, PHP e Banco de dados relacional • 2026',
                cert2_title: 'MikroTik Certified Network Associate',
                cert2_sub: 'Roteamento, Hotspot e Segurança de rede • 2026',
                cert3_title: 'Design UI/UX e prototipagem',
                cert3_sub: 'Design Thinking e Wireframing no Figma • 2025',
                cert4_title: 'Seminário de empreendedorismo digital',
                cert4_sub: 'BSI Entrepreneur Center • 2025'
            };

            const itDict = {
                ...baseEn,
                page_title: 'Portfolio - Shandika Kanaya Ganespati',
                status_title: 'Disponibile a collaborare',
                jenjang_title: 'Seleziona livello di istruzione',
                jurusan_title: 'Seleziona o scrivi indirizzo',
                jurusan_placeholder: 'Informatica / Tutti gli indirizzi',
                default_jurusan: 'Tutti gli indirizzi',
                tab_pribadi: 'Info personali',
                tab_project: 'Progetti',
                tab_pengalaman: 'Esperienza',
                tab_sertifikat: 'Certificati',
                heading_pribadi: 'Informazioni personali',
                label_nama: 'Nome completo',
                label_pendidikan: 'Istruzione attuale',
                label_domisili: 'Località',
                label_status: 'Stato',
                val_status: 'Aperto a opportunità',
                ringkasan_title: 'Riepilogo profilo',
                ringkasan_desc: 'Studente di Informatica specializzato in sviluppo web Full-Stack (Laravel, PHP, MySQL, JavaScript), design UI/UX responsive, database e reti.',
                heading_project: 'Progetti in evidenza',
                p1_badge: 'Applicazione Web',
                p1_title: 'Portale formazione sicurezza e gestione',
                p1_desc: 'Catalogo corsi attivi e pannello admin con filtro città e iscrizione automatica.',
                p2_badge: 'Sistema enterprise',
                p2_title: 'Sistema gestione allevamento avicolo',
                p2_desc: 'App multi-ruolo (Proprietario, Allevatore, Autista) con inventario e QR code di lotto.',
                p3_badge: 'Design UI/UX',
                p3_title: 'Redesign valutazione UX app mobile',
                p3_desc: 'Ricerca utenti con Design Thinking, wireframe Crazy 8s e prototipi interattivi.',
                heading_pengalaman: 'Esperienza lavorativa e progetti',
                exp1_role: 'Sviluppatore Web Full-Stack (Freelance / Progetto)',
                exp1_comp: 'Sistemi informativi e sviluppo web',
                exp1_date: '2025 - Oggi',
                exp1_desc: 'Sviluppo app web Laravel da schemi relazionali (ERD/LRS) fino a layout responsive mobile/tablet.',
                exp2_role: 'Assistente lab reti e sistemi / Progetto',
                exp2_comp: 'Simulazione reti e amministrazione server',
                exp2_date: '2025 - 2026',
                exp2_desc: 'Configurazione MikroTik Hotspot con VirtualBox e Winbox, IPv4/IPv6 e banda.',
                heading_sertifikat: 'Certificati e formazione',
                cert1_title: 'Sviluppo Web Full-Stack',
                cert1_sub: 'Laravel, PHP e Database relazionale • 2026',
                cert2_title: 'MikroTik Certified Network Associate',
                cert2_sub: 'Routing, Hotspot e Sicurezza di rete • 2026',
                cert3_title: 'UI/UX Design e prototipazione',
                cert3_sub: 'Design Thinking e Wireframing Figma • 2025',
                cert4_title: 'Seminario imprenditoria digitale',
                cert4_sub: 'BSI Entrepreneur Center • 2025'
            };

            const nlDict = {
                ...baseEn,
                page_title: 'Portfolio - Shandika Kanaya Ganespati',
                status_title: 'Beschikbaar voor samenwerking',
                jenjang_title: 'Kies opleidingsniveau',
                jurusan_title: 'Kies of typ studierichting',
                jurusan_placeholder: 'Informatica / Alle richtingen',
                default_jurusan: 'Alle richtingen',
                tab_pribadi: 'Persoonlijke info',
                tab_project: 'Projecten',
                tab_pengalaman: 'Werkervaring',
                tab_sertifikat: 'Certificaten',
                heading_pribadi: 'Persoonlijke gegevens',
                label_nama: 'Volledige naam',
                label_pendidikan: 'Huidige opleiding',
                label_domisili: 'Woonplaats',
                label_status: 'Status',
                val_status: 'Open voor kansen',
                ringkasan_title: 'Profielsamenvatting',
                ringkasan_desc: 'Student Informatica gericht op Full-Stack webontwikkeling (Laravel, PHP, MySQL, JavaScript), responsief UI/UX-design, databases en netwerken.',
                heading_project: 'Uitgelichte projecten',
                p1_badge: 'Webapplicatie',
                p1_title: 'Portaal veiligheidstraining & beheer',
                p1_desc: 'Trainingscatalogus en beheerpaneel met stadfilter en automatische inschrijving.',
                p2_badge: 'Enterprisesysteem',
                p2_title: 'Pluimveebedrijf beheersysteem',
                p2_desc: 'Multi-rol app (Eigenaar, verzorger, chauffeur) met voorraad en batch-QR-codes.',
                p3_badge: 'UI/UX-design',
                p3_title: 'Mobiele app UX-evaluatie redesign',
                p3_desc: 'Gebruikersonderzoek met Design Thinking, Crazy 8s wireframes en prototypes.',
                heading_pengalaman: 'Werk- en projectervaring',
                exp1_role: 'Full-Stack Web Developer (Freelance / Project)',
                exp1_comp: 'Informatiesystemen & webontwikkeling',
                exp1_date: '2025 - Heden',
                exp1_desc: 'Bouwen van Laravel-webapps van relationele schemas (ERD/LRS) tot responsieve schermen.',
                exp2_role: 'Netwerk- & systeemlab assistent / Project',
                exp2_comp: 'Netwerksimulatie & serverbeheer',
                exp2_date: '2025 - 2026',
                exp2_desc: 'Configuratie van MikroTik Hotspot via VirtualBox en Winbox, IPv4/IPv6 en bandbreedte.',
                heading_sertifikat: 'Certificaten & trainingen',
                cert1_title: 'Full-Stack Webontwikkeling',
                cert1_sub: 'Laravel, PHP & Relationele database • 2026',
                cert2_title: 'MikroTik Certified Network Associate',
                cert2_sub: 'Routing, Hotspot & Netwerkbeveiliging • 2026',
                cert3_title: 'UI/UX-design & prototyping',
                cert3_sub: 'Design Thinking & Figma Wireframing • 2025',
                cert4_title: 'Seminar digitaal ondernemerschap',
                cert4_sub: 'BSI Entrepreneur Center • 2025'
            };

            const ruDict = {
                ...baseEn,
                page_title: 'Портфолио - Shandika Kanaya Ganespati',
                status_title: 'Открыт к сотрудничеству',
                jenjang_title: 'Выберите уровень образования',
                jurusan_title: 'Выберите или введите специальность',
                jurusan_placeholder: 'Информатика / Все направления',
                default_jurusan: 'Все направления',
                tab_pribadi: 'Личные данные',
                tab_project: 'Проекты',
                tab_pengalaman: 'Опыт работы',
                tab_sertifikat: 'Сертификаты',
                heading_pribadi: 'Личные данные',
                label_nama: 'Полное имя',
                label_pendidikan: 'Текущее образование',
                label_domisili: 'Место жительства',
                label_status: 'Статус',
                val_status: 'Открыт к предложениям',
                ringkasan_title: 'О себе',
                ringkasan_desc: 'Студент направления «Информатика», специализирующийся на Full-Stack веб-разработке (Laravel, PHP, MySQL, JavaScript), адаптивном UI/UX, базах данных и сетях.',
                heading_project: 'Ключевые проекты',
                p1_badge: 'Веб-приложение',
                p1_title: 'Портал обучения охране труда и управлению',
                p1_desc: 'Каталог активных программ обучения и админ-панель с фильтром по городам и авторегистрацией.',
                p2_badge: 'Корпоративная система',
                p2_title: 'Система управления птицефермой',
                p2_desc: 'Многоролевое приложение (Владелец, Работник, Водитель) с учётом остатков и QR-кодами.',
                p3_badge: 'UI/UX-дизайн',
                p3_title: 'Редизайн UX мобильного приложения',
                p3_desc: 'Исследование пользователей по Design Thinking, вайрфреймы Crazy 8s и прототипы.',
                heading_pengalaman: 'Опыт работы и проекты',
                exp1_role: 'Full-Stack Web-разработчик (Фриланс / Проекты)',
                exp1_comp: 'Информационные системы и веб-разработка',
                exp1_date: '2025 - Наст. время',
                exp1_desc: 'Создание веб-приложений на Laravel от реляционных схем (ERD/LRS) до адаптивной вёрстки.',
                exp2_role: 'Ассистент лаборатории сетей и систем / Проекты',
                exp2_comp: 'Симуляция сетей и администрирование серверов',
                exp2_date: '2025 - 2026',
                exp2_desc: 'Настройка MikroTik Hotspot в VirtualBox и Winbox, IPv4/IPv6 и расчёт пропускной способности.',
                heading_sertifikat: 'Сертификаты и обучение',
                cert1_title: 'Full-Stack веб-разработка',
                cert1_sub: 'Laravel, PHP и Реляционные БД • 2026',
                cert2_title: 'MikroTik Certified Network Associate',
                cert2_sub: 'Маршрутизация, Hotspot и Сетевая безопасность • 2026',
                cert3_title: 'UI/UX-дизайн и прототипирование',
                cert3_sub: 'Design Thinking и вайрфреймы Figma • 2025',
                cert4_title: 'Семинар по цифровому предпринимательству',
                cert4_sub: 'BSI Entrepreneur Center • 2025'
            };

            const trDict = {
                ...baseEn,
                page_title: 'Portföy - Shandika Kanaya Ganespati',
                status_title: 'İş birliğine açık',
                jenjang_title: 'Eğitim seviyesini seçin',
                jurusan_title: 'Bölüm seçin veya yazın',
                jurusan_placeholder: 'Bilişim / Tüm Bölümler',
                default_jurusan: 'Tüm Bölümler',
                tab_pribadi: 'Kişisel Bilgiler',
                tab_project: 'Projeler',
                tab_pengalaman: 'İş Deneyimi',
                tab_sertifikat: 'Sertifikalar',
                heading_pribadi: 'Kişisel Bilgiler',
                label_nama: 'Ad Soyad',
                label_pendidikan: 'Mevcut Eğitim',
                label_domisili: 'Konum',
                label_status: 'Durum',
                val_status: 'Fırsatlara Açık',
                ringkasan_title: 'Profil Özeti',
                ringkasan_desc: 'Full-Stack web geliştirme (Laravel, PHP, MySQL, JavaScript), duyarlı UI/UX tasarımı, veritabanı yönetimi ve bilgisayar ağlarına odaklanan bilişim öğrencisi.',
                heading_project: 'Öne Çıkan Projeler',
                p1_badge: 'Web Uygulaması',
                p1_title: 'İSG ve Yönetim Eğitim Portalı',
                p1_desc: 'Şehir filtrelemeli ve otomatik kayıt entegrasyonlu aktif eğitim kataloğu ve admin paneli.',
                p2_badge: 'Kurumsal Sistem',
                p2_title: 'Kümes Hayvancılığı Yönetim Sistemi',
                p2_desc: 'Çok rollü uygulama (Sahip, Bakıcı, Sürücü), stok takibi ve parti QR kod yazdırma.',
                p3_badge: 'UI/UX Tasarım',
                p3_title: 'Mobil Uygulama UX Değerlendirme Yeniden Tasarımı',
                p3_desc: 'Design Thinking araştırması, Crazy 8s wireframe ve etkileşimli prototipler.',
                heading_pengalaman: 'İş ve Proje Deneyimi',
                exp1_role: 'Full-Stack Web Geliştirici (Freelance / Proje)',
                exp1_comp: 'Bilgi Sistemleri ve Web Geliştirme',
                exp1_date: '2025 - Günümüz',
                exp1_desc: 'İlişkisel veritabanı şemasından (ERD/LRS) mobil ve tablet uyumlu arayüzlere Laravel uygulamaları.',
                exp2_role: 'Ağ ve Sistem Laboratuvar Asistanı / Proje',
                exp2_comp: 'Ağ Simülasyonu ve Sunucu Yönetimi',
                exp2_date: '2025 - 2026',
                exp2_desc: 'VirtualBox ve Winbox ile MikroTik Hotspot yapılandırma, IPv4/IPv6 ve bant genişliği.',
                heading_sertifikat: 'Sertifikalar ve Eğitimler',
                cert1_title: 'Full-Stack Web Geliştirme',
                cert1_sub: 'Laravel, PHP ve İlişkisel Veritabanı • 2026',
                cert2_title: 'MikroTik Certified Network Associate',
                cert2_sub: 'Yönlendirme, Hotspot ve Ağ Güvenliği • 2026',
                cert3_title: 'UI/UX Tasarım ve Prototipleme',
                cert3_sub: 'Design Thinking ve Figma Wireframing • 2025',
                cert4_title: 'Dijital Girişimcilik Semineri',
                cert4_sub: 'BSI Entrepreneur Center • 2025'
            };

            const thDict = {
                ...baseEn,
                page_title: 'พอร์ตโฟลิโอ - Shandika Kanaya Ganespati',
                status_title: 'พร้อมร่วมงาน',
                jenjang_title: 'เลือกระดับการศึกษา',
                jurusan_title: 'เลือกหรือพิมพ์สาขาวิชา',
                jurusan_placeholder: 'สารสนเทศ / ทุกสาขา',
                default_jurusan: 'ทุกสาขา',
                tab_pribadi: 'ข้อมูลส่วนตัว',
                tab_project: 'โปรเจกต์',
                tab_pengalaman: 'ประสบการณ์ทำงาน',
                tab_sertifikat: 'ใบรับรอง',
                heading_pribadi: 'ข้อมูลส่วนตัว',
                label_nama: 'ชื่อ-นามสกุล',
                label_pendidikan: 'ระดับการศึกษาปัจจุบัน',
                label_domisili: 'ที่อยู่',
                label_status: 'สถานะ',
                val_status: 'เปิดรับโอกาส',
                ringkasan_title: 'สรุปโปรไฟล์',
                ringkasan_desc: 'นักศึกษาด้านสารสนเทศที่เน้นการพัฒนาเว็บแอปพลิเคชัน Full-Stack (Laravel, PHP, MySQL, JavaScript) การออกแบบ UI/UX ฐานข้อมูล และระบบเครือข่าย',
                heading_project: 'โปรเจกต์เด่น',
                p1_badge: 'เว็บแอปพลิเคชัน',
                p1_title: 'พอร์ทัลฝึกอบรมความปลอดภัยและการจัดการ',
                p1_desc: 'ระบบแคตตาล็อกหลักสูตรและแผงผู้ดูแลระบบพร้อมตัวกรองเมืองและการลงทะเบียนอัตโนมัติ',
                p2_badge: 'ระบบองค์กร',
                p2_title: 'ระบบจัดการฟาร์มสัตว์ปีก',
                p2_desc: 'แอปหลายบทบาท (เจ้าของ ผู้เลี้ยง คนขับ) พร้อมบันทึกสินค้าคงคลังและพิมพ์ QR Code',
                p3_badge: 'ออกแบบ UI/UX',
                p3_title: 'ออกแบบ UX แอปมือถือใหม่',
                p3_desc: 'วิจัยผู้ใช้งานด้วย Design Thinking, Wireframe Crazy 8s และต้นแบบเชิงโต้ตอบ',
                heading_pengalaman: 'ประสบการณ์ทำงานและโปรเจกต์',
                exp1_role: 'นักพัฒนาเว็บ Full-Stack (ฟรีแลนซ์ / โปรเจกต์)',
                exp1_comp: 'พัฒนาระบบสารสนเทศและเว็บ',
                exp1_date: '2025 - ปัจจุบัน',
                exp1_desc: 'พัฒนาเว็บด้วย Laravel ตั้งแต่โครงสร้างฐานข้อมูล (ERD/LRS) จนถึงหน้าจอที่รองรับมือถือและแท็บเล็ต',
                exp2_role: 'ผู้ช่วยแล็บเครือข่ายและระบบ / โปรเจกต์',
                exp2_comp: 'จำลองเครือข่ายและดูแลเซิร์ฟเวอร์',
                exp2_date: '2025 - 2026',
                exp2_desc: 'ตั้งค่า MikroTik Hotspot ด้วย VirtualBox และ Winbox จัดการ IPv4/IPv6 และแบนด์วิดท์',
                heading_sertifikat: 'ใบรับรองและการอบรม',
                cert1_title: 'พัฒนาเว็บ Full-Stack',
                cert1_sub: 'Laravel, PHP และฐานข้อมูลเชิงสัมพันธ์ • 2026',
                cert2_title: 'MikroTik Certified Network Associate',
                cert2_sub: 'เราท์ติ้ง Hotspot และความปลอดภัยเครือข่าย • 2026',
                cert3_title: 'ออกแบบ UI/UX และต้นแบบ',
                cert3_sub: 'Design Thinking และ Figma Wireframing • 2025',
                cert4_title: 'สัมมนาผู้ประกอบการดิจิทัล',
                cert4_sub: 'BSI Entrepreneur Center • 2025'
            };

            const vnDict = {
                ...baseEn,
                page_title: 'Hồ sơ năng lực - Shandika Kanaya Ganespati',
                status_title: 'Sẵn sàng hợp tác',
                jenjang_title: 'Chọn trình độ học vấn',
                jurusan_title: 'Chọn hoặc nhập chuyên ngành',
                jurusan_placeholder: 'Tin học / Mọi chuyên ngành',
                default_jurusan: 'Mọi chuyên ngành',
                tab_pribadi: 'Thông tin cá nhân',
                tab_project: 'Dự án',
                tab_pengalaman: 'Kinh nghiệm làm việc',
                tab_sertifikat: 'Chứng chỉ',
                heading_pribadi: 'Thông tin cá nhân',
                label_nama: 'Họ và tên',
                label_pendidikan: 'Học vấn hiện tại',
                label_domisili: 'Nơi ở',
                label_status: 'Trạng thái',
                val_status: 'Sẵn sàng nhận cơ hội',
                ringkasan_title: 'Tóm tắt hồ sơ',
                ringkasan_desc: 'Sinh viên ngành Tin học tập trung phát triển ứng dụng web Full-Stack (Laravel, PHP, MySQL, JavaScript), thiết kế UI/UX đáp ứng, cơ sở dữ liệu và mạng máy tính.',
                heading_project: 'Dự án nổi bật',
                p1_badge: 'Ứng dụng Web',
                p1_title: 'Cổng đào tạo An toàn & Quản lý',
                p1_desc: 'Hệ thống danh mục khóa học và trang quản trị có lọc theo thành phố và đăng ký tự động.',
                p2_badge: 'Hệ thống doanh nghiệp',
                p2_title: 'Hệ thống quản lý trang trại gia cầm',
                p2_desc: 'Ứng dụng đa vai trò (Chủ trại, Chăn nuôi, Tài xế) kèm quản lý kho và in mã QR lô.',
                p3_badge: 'Thiết kế UI/UX',
                p3_title: 'Thiết kế lại UX ứng dụng di động',
                p3_desc: 'Nghiên cứu người dùng với Design Thinking, wireframe Crazy 8s và nguyên mẫu tương tác.',
                heading_pengalaman: 'Kinh nghiệm làm việc & dự án',
                exp1_role: 'Lập trình viên Web Full-Stack (Freelance / Dự án)',
                exp1_comp: 'Hệ thống thông tin & phát triển web',
                exp1_date: '2025 - Hiện tại',
                exp1_desc: 'Xây dựng ứng dụng web Laravel từ thiết kế CSDL quan hệ (ERD/LRS) đến giao diện đa thiết bị.',
                exp2_role: 'Trợ giảng lab mạng & hệ thống / Dự án',
                exp2_comp: 'Mô phỏng mạng & quản trị máy chủ',
                exp2_date: '2025 - 2026',
                exp2_desc: 'Cấu hình MikroTik Hotspot qua VirtualBox và Winbox, quản lý IPv4/IPv6 và băng thông.',
                heading_sertifikat: 'Chứng chỉ & đào tạo',
                cert1_title: 'Phát triển Web Full-Stack',
                cert1_sub: 'Laravel, PHP & CSDL Quan hệ • 2026',
                cert2_title: 'MikroTik Certified Network Associate',
                cert2_sub: 'Định tuyến, Hotspot & Bảo mật mạng • 2026',
                cert3_title: 'Thiết kế UI/UX & tạo mẫu',
                cert3_sub: 'Design Thinking & Wireframing Figma • 2025',
                cert4_title: 'Hội thảo khởi nghiệp số',
                cert4_sub: 'BSI Entrepreneur Center • 2025'
            };

            const phDict = {
                ...baseEn,
                page_title: 'Portfolio - Shandika Kanaya Ganespati',
                status_title: 'Bukas sa pakikipagtulungan',
                jenjang_title: 'Pumili ng antas ng edukasyon',
                jurusan_title: 'Pumili o mag-type ng kurso',
                jurusan_placeholder: 'Informatics / Lahat ng kurso',
                default_jurusan: 'Lahat ng kurso',
                tab_pribadi: 'Personal na Impormasyon',
                tab_project: 'Mga Proyekto',
                tab_pengalaman: 'Karanasan sa Trabaho',
                tab_sertifikat: 'Mga Sertipiko',
                heading_pribadi: 'Personal na Impormasyon',
                label_nama: 'Buong Pangalan',
                label_pendidikan: 'Kasalukuyang Edukasyon',
                label_domisili: 'Lokasyon',
                label_status: 'Katayuan',
                val_status: 'Bukas sa mga Oportunidad',
                ringkasan_title: 'Buod ng Profile',
                ringkasan_desc: 'Estudyante ng Informatics na nakatuon sa Full-Stack web development (Laravel, PHP, MySQL, JavaScript), responsive UI/UX design, database, at networking.',
                heading_project: 'Mga Tampok na Proyekto',
                p1_badge: 'Web Application',
                p1_title: 'K3 at Management Training Portal',
                p1_desc: 'Katalogo ng aktibong pagsasanay at admin panel na may filter sa lungsod at awtomatikong rehistrasyon.',
                p2_badge: 'Enterprise System',
                p2_title: 'Poultry Farm Management System',
                p2_desc: 'Multi-role app (May-ari, Tagapag-alaga, Drayber) na may imbentaryo at batch QR code.',
                p3_badge: 'UI/UX Design',
                p3_title: 'Mobile App UX Evaluation Redesign',
                p3_desc: 'User research gamit ang Design Thinking, Crazy 8s wireframing, at interactive prototypes.',
                heading_pengalaman: 'Karanasan sa Trabaho at Proyekto',
                exp1_role: 'Full-Stack Web Developer (Freelance / Proyekto)',
                exp1_comp: 'Information Systems at Web Development',
                exp1_date: '2025 - Kasalukuyan',
                exp1_desc: 'Gumawa ng Laravel web apps mula sa relational schema (ERD/LRS) hanggang sa responsive layout.',
                exp2_role: 'Network at System Lab Assistant / Proyekto',
                exp2_comp: 'Network Simulation at Server Administration',
                exp2_date: '2025 - 2026',
                exp2_desc: 'Nag-configure ng MikroTik Hotspot gamit ang VirtualBox at Winbox, IPv4/IPv6 at bandwidth.',
                heading_sertifikat: 'Mga Sertipiko at Pagsasanay',
                cert1_title: 'Full-Stack Web Development',
                cert1_sub: 'Laravel, PHP at Relational Database • 2026',
                cert2_title: 'MikroTik Certified Network Associate',
                cert2_sub: 'Routing, Hotspot at Network Security • 2026',
                cert3_title: 'UI/UX Design at Prototyping',
                cert3_sub: 'Design Thinking at Figma Wireframing • 2025',
                cert4_title: 'Digital Entrepreneurship Seminar',
                cert4_sub: 'BSI Entrepreneur Center • 2025'
            };

            const hiDict = {
                ...baseEn,
                page_title: 'पोर्टफोलियो - Shandika Kanaya Ganespati',
                status_title: 'सहयोग के लिए उपलब्ध',
                jenjang_title: 'शिक्षा स्तर चुनें',
                jurusan_title: 'विषय चुनें या लिखें',
                jurusan_placeholder: 'सूचना विज्ञान / सभी विषय',
                default_jurusan: 'सभी विषय',
                tab_pribadi: 'व्यक्तिगत जानकारी',
                tab_project: 'प्रोजेक्ट्स',
                tab_pengalaman: 'कार्य अनुभव',
                tab_sertifikat: 'प्रमाणपत्र',
                heading_pribadi: 'व्यक्तिगत जानकारी',
                label_nama: 'पूरा नाम',
                label_pendidikan: 'वर्तमान शिक्षा',
                label_domisili: 'निवास स्थान',
                label_status: 'स्थिति',
                val_status: 'अवसरों के लिए उपलब्ध',
                ringkasan_title: 'प्रोफ़ाइल सारांश',
                ringkasan_desc: 'सूचना विज्ञान के छात्र जो Full-Stack वेब विकास (Laravel, PHP, MySQL, JavaScript), रिस्पॉन्सिव UI/UX डिज़ाइन, डेटाबेस और नेटवर्किंग पर केंद्रित हैं।',
                heading_project: 'प्रमुख प्रोजेक्ट्स',
                p1_badge: 'वेब एप्लिकेशन',
                p1_title: 'सुरक्षा एवं प्रबंधन प्रशिक्षण पोर्टल',
                p1_desc: 'शहर फ़िल्टर और स्वचालित पंजीकरण के साथ प्रशिक्षण कैटलॉग और एडमिन पैनल।',
                p2_badge: 'एंटरप्राइज़ सिस्टम',
                p2_title: 'पोल्ट्री फ़ार्म प्रबंधन प्रणाली',
                p2_desc: 'मल्टी-रोल ऐप (मालिक, पालक, चालक) जिसमें इन्वेंट्री और बैच QR कोड प्रिंटिंग शामिल है।',
                p3_badge: 'UI/UX डिज़ाइन',
                p3_title: 'मोबाइल ऐप UX मूल्यांकन रीडिज़ाइन',
                p3_desc: 'Design Thinking, Crazy 8s वायरफ़्रेमिंग और इंटरैक्टिव प्रोटोटाइप के माध्यम से यूज़र रिसर्च।',
                heading_pengalaman: 'कार्य एवं परियोजना अनुभव',
                exp1_role: 'Full-Stack वेब डेवलपर (फ़्रीलांस / प्रोजेक्ट)',
                exp1_comp: 'सूचना प्रणाली एवं वेब विकास',
                exp1_date: '2025 - वर्तमान',
                exp1_desc: 'रिलेशनल डेटाबेस (ERD/LRS) से लेकर मोबाइल और टैबलेट रिस्पॉन्सिव लेआउट तक Laravel वेब ऐप्स बनाए।',
                exp2_role: 'नेटवर्क एवं सिस्टम लैब सहायक / प्रोजेक्ट',
                exp2_comp: 'नेटवर्क सिमुलेशन एवं सर्वर प्रशासन',
                exp2_date: '2025 - 2026',
                exp2_desc: 'VirtualBox और Winbox से MikroTik Hotspot कॉन्फ़िगरेशन, IPv4/IPv6 और बैंडविड्थ प्रबंधन।',
                heading_sertifikat: 'प्रमाणपत्र एवं प्रशिक्षण',
                cert1_title: 'Full-Stack वेब डेवलपमेंट',
                cert1_sub: 'Laravel, PHP और रिलेशनल डेटाबेस • 2026',
                cert2_title: 'MikroTik सर्टिफाइड नेटवर्क एसोसिएट',
                cert2_sub: 'रूटिंग, Hotspot और नेटवर्क सुरक्षा • 2026',
                cert3_title: 'UI/UX डिज़ाइन एवं प्रोटोटाइपिंग',
                cert3_sub: 'Design Thinking और Figma वायरफ़्रेमिंग • 2025',
                cert4_title: 'डिजिटल उद्यमिता सेमिनार',
                cert4_sub: 'BSI एंटरप्रेन्योर सेंटर • 2025'
            };

            const translations = {
                id: baseId,
                my: baseId,
                en: baseEn,
                gb: baseEn,
                au: baseEn,
                nz: baseEn,
                ca: frDict,
                jp: jpDict,
                kr: krDict,
                cn: cnDict,
                sa: arDict,
                ae: arDict,
                fr: frDict,
                de: deDict,
                es: esDict,
                mx: esDict,
                pt: ptDict,
                br: ptDict,
                it: itDict,
                nl: nlDict,
                ru: ruDict,
                tr: trDict,
                th: thDict,
                vn: vnDict,
                ph: phDict,
                in: hiDict
            };

            const languageSelect = document.getElementById('languageSelect');
            const tabButtons = document.querySelectorAll('.tab-btn');
            const tabPanels = document.querySelectorAll('.tab-panel');
            const stickyNav = document.getElementById('stickyNav');
            const jenjangSelect = document.getElementById('jenjangSelect');
            const jurusanInput = document.getElementById('jurusanInput');
            const displayPendidikan = document.getElementById('displayPendidikan');

            function getDict(lang) {
                return translations[lang] || baseEn;
            }

            function updatePendidikan() {
                const dict = getDict(languageSelect.value);
                const jenjang = jenjangSelect.value;
                const jurusan = jurusanInput.value.trim() || dict.default_jurusan;
                displayPendidikan.textContent = `${jenjang} - ${jurusan}`;
            }

            function applyLanguage(lang) {
                const dict = getDict(lang);
                document.documentElement.lang = lang;
                document.documentElement.dir = (lang === 'sa' || lang === 'ae') ? 'rtl' : 'ltr';
                document.title = dict.page_title;

                document.querySelectorAll('[data-i18n]').forEach(el => {
                    const key = el.getAttribute('data-i18n');
                    if (dict[key]) el.textContent = dict[key];
                });

                document.querySelectorAll('[data-i18n-placeholder]').forEach(el => {
                    const key = el.getAttribute('data-i18n-placeholder');
                    if (dict[key]) el.placeholder = dict[key];
                });

                document.querySelectorAll('[data-i18n-title]').forEach(el => {
                    const key = el.getAttribute('data-i18n-title');
                    if (dict[key]) el.title = dict[key];
                });

                updatePendidikan();
            }

            languageSelect.addEventListener('change', (e) => {
                applyLanguage(e.target.value);
            });

            tabButtons.forEach(button => {
                button.addEventListener('click', () => {
                    tabButtons.forEach(btn => {
                        btn.classList.remove('active');
                        btn.setAttribute('aria-selected', 'false');
                    });
                    tabPanels.forEach(panel => panel.classList.remove('active'));

                    button.classList.add('active');
                    button.setAttribute('aria-selected', 'true');
                    const targetId = button.getAttribute('data-target');
                    const targetPanel = document.getElementById(targetId);
                    if (targetPanel) {
                        targetPanel.classList.add('active');
                    }

                    const navTop = stickyNav.getBoundingClientRect().top;
                    if (navTop <= 0) {
                        window.scrollTo({
                            top: stickyNav.offsetTop,
                            behavior: 'smooth'
                        });
                    }
                });
            });

            jenjangSelect.addEventListener('change', updatePendidikan);
            jurusanInput.addEventListener('input', updatePendidikan);

            applyLanguage(languageSelect.value);
        });

        function getProjectUrlFromButton(btn) {
            const group = btn.closest('.link-input-group');
            const input = group ? group.querySelector('.generated-link') : null;
            return input ? input.value.trim() : '';
        }

        function lihatProjectLink(btn) {
            const url = getProjectUrlFromButton(btn);
            if (!url) return;
            window.open(url, '_blank', 'noopener,noreferrer');
        }

        function copyProjectLink(btn) {
            const url = getProjectUrlFromButton(btn);
            if (!url) return;

            const originalText = btn.textContent;
            if (navigator.clipboard && window.isSecureContext) {
                navigator.clipboard.writeText(url).then(() => {
                    btn.textContent = 'Tersalin';
                    setTimeout(() => {
                        btn.textContent = originalText;
                    }, 1500);
                });
                return;
            }

            const tempInput = document.createElement('input');
            tempInput.value = url;
            document.body.appendChild(tempInput);
            tempInput.select();
            document.execCommand('copy');
            document.body.removeChild(tempInput);

            btn.textContent = 'Tersalin';
            setTimeout(() => {
                btn.textContent = originalText;
            }, 1500);
        }

        function bagikanKeWhatsApp(btn, namaProject) {
            const url = getProjectUrlFromButton(btn);
            if (!url) return;

            const pesan = `Lihat project unggulan: ${namaProject || 'Project'} - ${url}`;
            const waUrl = `https://wa.me/?text=${encodeURIComponent(pesan)}`;
            window.open(waUrl, '_blank', 'noopener,noreferrer');
        }
    </script>
</body>

</html>