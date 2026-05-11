        <!DOCTYPE html>
        <html lang="pt-BR">
        <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Benfa — Conectando quem quer ajudar com quem precisa</title>
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800;900&family=Nunito+Sans:wght@400;600;700&display=swap" rel="stylesheet">
        <style>
          /* ===== RESET & BASE ===== */
          *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

          :root {
            --blue: #1A56DB;
            --blue-light: #3B82F6;
            --blue-dark: #1E40AF;
            --blue-bg: #EFF6FF;
            --blue-hero: #1A56DB;
            --white: #FFFFFF;
            --gray-50: #F9FAFB;
            --gray-100: #F3F4F6;
            --gray-200: #E5E7EB;
            --gray-400: #9CA3AF;
            --gray-600: #4B5563;
            --gray-800: #1F2937;
            --accent: #F59E0B;
            --green: #10B981;
            --radius: 14px;
            --radius-lg: 20px;
            --shadow: 0 4px 24px rgba(26,86,219,0.10);
            --shadow-lg: 0 8px 40px rgba(26,86,219,0.18);
            --transition: 0.22s cubic-bezier(.4,0,.2,1);
          }

          html { scroll-behavior: smooth; }

          body {
            font-family: 'Nunito Sans', sans-serif;
            background: var(--gray-50);
            color: var(--gray-800);
            min-height: 100vh;
            overflow-x: hidden;
          }

          /* ===== PAGES ===== */
          .page { display: none; min-height: 100vh; flex-direction: column; animation: fadeIn .32s ease; }
          .page.active { display: flex; }
          @keyframes fadeIn { from { opacity: 0; transform: translateY(12px); } to { opacity: 1; transform: translateY(0); } }

          /* ===== NAVBAR ===== */
          .navbar {
            background: var(--white);
            padding: 0 20px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            box-shadow: 0 1px 0 var(--gray-200);
            position: sticky;
            top: 0;
            z-index: 100;
          }

          .navbar-brand {
            font-family: 'Nunito', sans-serif;
            font-weight: 900;
            font-size: 1.5rem;
            color: var(--blue);
            cursor: pointer;
            letter-spacing: -0.5px;
          }

          .navbar-links {
            display: flex;
            gap: 6px;
            align-items: center;
          }

          .nav-btn {
            background: none;
            border: none;
            cursor: pointer;
            font-family: 'Nunito Sans', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--gray-600);
            padding: 8px 14px;
            border-radius: 8px;
            transition: background var(--transition), color var(--transition);
          }

          .nav-btn:hover, .nav-btn.active {
            background: var(--blue-bg);
            color: var(--blue);
          }

          .nav-btn.active { color: var(--blue); font-weight: 700; }

          .nav-login-btn {
            background: var(--blue);
            color: var(--white) !important;
            border-radius: 8px;
            padding: 8px 16px;
          }

          .nav-login-btn:hover { background: var(--blue-dark) !important; color: var(--white) !important; }

          /* ===== HAMBURGER (mobile) ===== */
          .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            cursor: pointer;
            padding: 6px;
            border: none;
            background: none;
          }

          .hamburger span {
            display: block;
            width: 22px;
            height: 2px;
            background: var(--gray-800);
            border-radius: 2px;
            transition: var(--transition);
          }

          .mobile-menu {
            display: none;
            position: fixed;
            top: 60px;
            left: 0; right: 0;
            background: var(--white);
            border-bottom: 1px solid var(--gray-200);
            z-index: 99;
            padding: 12px 16px;
            flex-direction: column;
            gap: 4px;
            box-shadow: var(--shadow);
          }

          .mobile-menu.open { display: flex; animation: fadeIn .2s ease; }

          .mobile-menu .nav-btn {
            width: 100%;
            text-align: left;
            padding: 12px 16px;
            font-size: 1rem;
          }

          /* ===== HERO (HOME) ===== */
          .hero {
            background: linear-gradient(160deg, var(--blue) 0%, var(--blue-light) 100%);
            padding: 48px 24px 56px;
            text-align: center;
            position: relative;
            overflow: hidden;
          }

          .hero::before {
            content: '';
            position: absolute;
            top: -80px; right: -80px;
            width: 280px; height: 280px;
            background: rgba(255,255,255,0.06);
            border-radius: 50%;
          }

          .hero::after {
            content: '';
            position: absolute;
            bottom: -60px; left: -60px;
            width: 200px; height: 200px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
          }

          .hero-tag {
            display: inline-block;
            background: rgba(255,255,255,0.18);
            color: #fff;
            font-size: 0.78rem;
            font-weight: 700;
            letter-spacing: 1.2px;
            text-transform: uppercase;
            padding: 5px 14px;
            border-radius: 20px;
            margin-bottom: 18px;
          }

          .hero h1 {
            font-family: 'Nunito', sans-serif;
            font-weight: 900;
            font-size: clamp(1.7rem, 5vw, 2.6rem);
            color: var(--white);
            line-height: 1.2;
            margin-bottom: 12px;
            position: relative;
            z-index: 1;
          }

          .hero p {
            color: rgba(255,255,255,0.85);
            font-size: 1rem;
            margin-bottom: 32px;
            position: relative;
            z-index: 1;
          }

          .hero-buttons {
            display: flex;
            gap: 14px;
            justify-content: center;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
          }

          .btn-primary {
            background: var(--white);
            color: var(--blue);
            border: none;
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            font-size: 1rem;
            padding: 14px 28px;
            border-radius: 12px;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(0,0,0,0.15);
            transition: transform var(--transition), box-shadow var(--transition);
            min-width: 160px;
          }

          .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(0,0,0,0.2);
          }

          .btn-outline {
            background: transparent;
            color: var(--white);
            border: 2px solid rgba(255,255,255,0.7);
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            font-size: 1rem;
            padding: 12px 28px;
            border-radius: 12px;
            cursor: pointer;
            transition: background var(--transition), border-color var(--transition), transform var(--transition);
            min-width: 160px;
          }

          .btn-outline:hover {
            background: rgba(255,255,255,0.15);
            border-color: var(--white);
            transform: translateY(-2px);
          }

          /* ===== STATS BAR ===== */
          .stats-bar {
            background: var(--white);
            display: flex;
            justify-content: center;
            gap: 0;
            padding: 0;
            border-bottom: 1px solid var(--gray-200);
          }

          .stat-item {
            flex: 1;
            max-width: 140px;
            text-align: center;
            padding: 16px 8px;
            border-right: 1px solid var(--gray-200);
          }

          .stat-item:last-child { border-right: none; }

          .stat-num {
            font-family: 'Nunito', sans-serif;
            font-weight: 900;
            font-size: 1.4rem;
            color: var(--blue);
            display: block;
          }

          .stat-label {
            font-size: 0.72rem;
            color: var(--gray-400);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
          }

          /* ===== SECTION ===== */
          .section {
            padding: 32px 20px;
            max-width: 600px;
            margin: 0 auto;
            width: 100%;
          }

          .section-title {
            font-family: 'Nunito', sans-serif;
            font-weight: 900;
            font-size: 1.3rem;
            color: var(--gray-800);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
          }

          .section-title-dot {
            width: 8px;
            height: 8px;
            background: var(--blue);
            border-radius: 50%;
            display: inline-block;
          }

          /* ===== DONATION CARDS (Recent) ===== */
          .cards-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 14px;
          }

          .donation-card {
            background: var(--white);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            cursor: pointer;
            transition: transform var(--transition), box-shadow var(--transition);
            border: 1.5px solid var(--gray-200);
          }

          .donation-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
            border-color: var(--blue-light);
          }

          .card-img {
            width: 100%;
            aspect-ratio: 4/3;
            object-fit: cover;
            background: var(--gray-100);
            display: block;
          }

          .card-img-placeholder {
            width: 100%;
            aspect-ratio: 4/3;
            background: linear-gradient(135deg, var(--blue-bg) 0%, #DBEAFE 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.4rem;
          }

          .card-body {
            padding: 12px;
          }

          .card-title {
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            font-size: 0.88rem;
            color: var(--gray-800);
            margin-bottom: 4px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
          }

          .card-loc {
            font-size: 0.75rem;
            color: var(--gray-400);
            display: flex;
            align-items: center;
            gap: 3px;
            margin-bottom: 8px;
          }

          .card-tag {
            display: inline-block;
            background: var(--blue-bg);
            color: var(--blue);
            font-size: 0.7rem;
            font-weight: 700;
            padding: 3px 10px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
          }

          .btn-ver-mais {
            display: block;
            width: 100%;
            margin-top: 8px;
            background: var(--blue-bg);
            color: var(--blue);
            border: none;
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            font-size: 0.78rem;
            padding: 7px;
            border-radius: 8px;
            cursor: pointer;
            transition: background var(--transition);
            text-align: center;
          }

          .btn-ver-mais:hover { background: #BFDBFE; }

          /* ===== HOW IT WORKS ===== */
          .how-it-works {
            background: var(--white);
            padding: 28px 20px;
            border-top: 1px solid var(--gray-200);
            border-bottom: 1px solid var(--gray-200);
          }

          .steps-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 18px;
            max-width: 560px;
            margin: 0 auto;
          }

          .step-item {
            display: flex;
            align-items: flex-start;
            gap: 16px;
          }

          .step-icon {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            background: var(--blue-bg);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.3rem;
            flex-shrink: 0;
          }

          .step-text h3 {
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            font-size: 0.95rem;
            color: var(--gray-800);
            margin-bottom: 3px;
          }

          .step-text p {
            font-size: 0.85rem;
            color: var(--gray-400);
            line-height: 1.5;
          }

          /* ===== FIND PAGE ===== */
          .find-header {
            background: var(--white);
            padding: 16px 20px;
            border-bottom: 1px solid var(--gray-200);
            position: sticky;
            top: 60px;
            z-index: 50;
          }

          .search-row {
            display: flex;
            gap: 10px;
            max-width: 600px;
            margin: 0 auto;
          }

          .search-input-wrap {
            position: relative;
            flex: 1;
          }

          .search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-400);
            font-size: 1rem;
            pointer-events: none;
          }

          .search-input {
            width: 100%;
            padding: 11px 14px 11px 40px;
            border: 1.5px solid var(--gray-200);
            border-radius: 10px;
            font-family: 'Nunito Sans', sans-serif;
            font-size: 0.9rem;
            background: var(--gray-50);
            transition: border-color var(--transition), box-shadow var(--transition);
            outline: none;
          }

          .search-input:focus {
            border-color: var(--blue);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(26,86,219,0.1);
          }

          .filter-btn {
            background: var(--gray-100);
            border: 1.5px solid var(--gray-200);
            border-radius: 10px;
            padding: 10px 16px;
            font-family: 'Nunito Sans', sans-serif;
            font-weight: 600;
            font-size: 0.85rem;
            color: var(--gray-600);
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: background var(--transition), border-color var(--transition);
            white-space: nowrap;
          }

          .filter-btn:hover, .filter-btn.active {
            background: var(--blue-bg);
            border-color: var(--blue);
            color: var(--blue);
          }

          /* Filter dropdown */
          .filter-dropdown {
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            background: var(--white);
            border: 1.5px solid var(--gray-200);
            border-radius: var(--radius);
            box-shadow: var(--shadow-lg);
            min-width: 180px;
            overflow: hidden;
            z-index: 200;
            display: none;
          }

          .filter-dropdown.open { display: block; animation: fadeIn .15s ease; }

          .filter-option {
            padding: 11px 18px;
            font-size: 0.9rem;
            cursor: pointer;
            transition: background var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--gray-800);
          }

          .filter-option:hover, .filter-option.selected {
            background: var(--blue-bg);
            color: var(--blue);
            font-weight: 700;
          }

          .find-content {
            flex: 1;
            padding: 20px;
            max-width: 640px;
            margin: 0 auto;
            width: 100%;
          }

          .find-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 14px;
          }

          @media (min-width: 480px) {
            .find-grid { grid-template-columns: repeat(3, 1fr); }
          }

          .find-card {
            background: var(--white);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            cursor: pointer;
            transition: transform var(--transition), box-shadow var(--transition);
            border: 1.5px solid var(--gray-200);
            animation: fadeIn .3s ease;
          }

          .find-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-lg);
            border-color: var(--blue-light);
          }

          /* ===== DETAIL VIEW ===== */
          #page-detail {
            background: var(--gray-50);
          }

          .detail-header {
            background: var(--white);
            padding: 0 16px;
            height: 56px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid var(--gray-200);
            position: sticky;
            top: 60px;
            z-index: 50;
          }

          .back-btn {
            background: none;
            border: none;
            cursor: pointer;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--blue);
            font-size: 1.2rem;
            transition: background var(--transition);
          }

          .back-btn:hover { background: var(--blue-bg); }

          .detail-brand {
            font-family: 'Nunito', sans-serif;
            font-weight: 900;
            font-size: 1.2rem;
            color: var(--blue);
          }

          .detail-share {
            background: none;
            border: none;
            cursor: pointer;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--gray-600);
            font-size: 1rem;
            transition: background var(--transition);
          }

          .detail-share:hover { background: var(--gray-100); }

          .detail-content {
            max-width: 600px;
            margin: 0 auto;
            padding: 0 0 40px;
          }

          .detail-img-wrap {
            background: var(--gray-100);
            width: 100%;
            aspect-ratio: 4/3;
            max-height: 320px;
            overflow: hidden;
          }

          .detail-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
          }

          .detail-img-placeholder {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--blue-bg) 0%, #BFDBFE 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 5rem;
            min-height: 240px;
          }

          .detail-card {
            background: var(--white);
            border-radius: var(--radius-lg) var(--radius-lg) 0 0;
            margin-top: -20px;
            position: relative;
            z-index: 2;
            padding: 24px 20px 28px;
            box-shadow: 0 -4px 20px rgba(0,0,0,0.06);
          }

          .detail-tag {
            display: inline-block;
            background: var(--blue-bg);
            color: var(--blue);
            font-size: 0.78rem;
            font-weight: 700;
            padding: 4px 14px;
            border-radius: 20px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 12px;
          }

          .detail-title {
            font-family: 'Nunito', sans-serif;
            font-weight: 900;
            font-size: 1.5rem;
            color: var(--gray-800);
            margin-bottom: 12px;
            line-height: 1.2;
          }

          .detail-desc {
            font-size: 0.95rem;
            color: var(--gray-600);
            line-height: 1.6;
            margin-bottom: 20px;
          }

          .detail-divider {
            height: 1px;
            background: var(--gray-200);
            margin: 20px 0;
          }

          .detail-meta {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 0.9rem;
            color: var(--gray-600);
            margin-bottom: 10px;
          }

          .detail-meta svg, .detail-meta span.icon { color: var(--blue); }

          .detail-donor-row {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 16px;
            background: var(--gray-50);
            border-radius: var(--radius);
            margin-bottom: 20px;
            border: 1px solid var(--gray-200);
          }

          .donor-avatar {
            width: 44px;
            height: 44px;
            border-radius: 50%;
            background: var(--blue);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            font-size: 1.1rem;
            color: var(--white);
            flex-shrink: 0;
          }

          .donor-info h4 {
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            font-size: 0.95rem;
            color: var(--gray-800);
          }

          .donor-info p { font-size: 0.8rem; color: var(--gray-400); }

          .btn-contact {
            display: block;
            width: 100%;
            background: var(--blue);
            color: var(--white);
            border: none;
            font-family: 'Nunito', sans-serif;
            font-weight: 800;
            font-size: 1rem;
            padding: 16px;
            border-radius: 14px;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(26,86,219,0.3);
            transition: transform var(--transition), box-shadow var(--transition), background var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
          }

          .btn-contact:hover {
            background: var(--blue-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(26,86,219,0.4);
          }

          /* ===== DONATE PAGE ===== */
          .donate-header {
            background: linear-gradient(135deg, var(--blue) 0%, var(--blue-light) 100%);
            padding: 28px 20px 36px;
            text-align: center;
          }

          .donate-header h2 {
            font-family: 'Nunito', sans-serif;
            font-weight: 900;
            font-size: 1.4rem;
            color: var(--white);
            margin-bottom: 6px;
          }

          .donate-header p {
            font-size: 0.88rem;
            color: rgba(255,255,255,0.8);
          }

          .donate-form-wrap {
            background: var(--white);
            border-radius: var(--radius-lg) var(--radius-lg) 0 0;
            margin-top: -20px;
            padding: 28px 20px 40px;
            flex: 1;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            width: 100%;
            box-shadow: 0 -4px 20px rgba(0,0,0,0.05);
          }

          .form-group {
            margin-bottom: 20px;
          }

          .form-label {
            display: block;
            font-family: 'Nunito', sans-serif;
            font-weight: 700;
            font-size: 0.88rem;
            color: var(--gray-800);
            margin-bottom: 7px;
          }

          .form-label span.required { color: var(--blue); margin-left: 2px; }

          .form-input, .form-textarea, .form-select {
            width: 100%;
            padding: 12px 16px;
            border: 1.5px solid var(--gray-200);
            border-radius: 10px;
            font-family: 'Nunito Sans', sans-serif;
            font-size: 0.93rem;
            color: var(--gray-800);
            background: var(--gray-50);
            transition: border-color var(--transition), box-shadow var(--transition), background var(--transition);
            outline: none;
            appearance: none;
          }

          .form-input:focus, .form-textarea:focus, .form-select:focus {
            border-color: var(--blue);
            background: var(--white);
            box-shadow: 0 0 0 3px rgba(26,86,219,0.1);
          }

          .form-textarea { resize: vertical; min-height: 100px; }

          .form-select-wrap { position: relative; }

          .form-select-wrap::after {
            content: '▾';
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray-400);
            pointer-events: none;
          }

          /* Location info */
          .location-info {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--blue-bg);
            border-radius: 8px;
            padding: 10px 14px;
            margin-top: 8px;
          }

          .location-info p { font-size: 0.8rem; color: var(--blue); font-weight: 600; }

          /* Photo upload */
          .photo-upload-area {
            border: 2px dashed var(--gray-200);
            border-radius: var(--radius);
            padding: 28px 20px;
            text-align: center;
            cursor: pointer;
            transition: border-color var(--transition), background var(--transition);
            background: var(--gray-50);
            position: relative;
          }

          .photo-upload-area:hover {
            border-color: var(--blue);
            background: var(--blue-bg);
          }

          .photo-upload-area.has-photo {
            border-style: solid;
            border-color: var(--blue);
            background: var(--blue-bg);
            padding: 0;
            overflow: hidden;
          }

          .photo-upload-area input[type="file"] {
            position: absolute;
            inset: 0;
            opacity: 0;
            cursor: pointer;
            width: 100%;
            height: 100%;
          }

          .upload-icon { font-size: 2rem; margin-bottom: 10px; }

          .upload-label {
            font-family: 'Nunito', sans-serif;
            font-weight: 700;
            font-size: 0.9rem;
            color: var(--gray-600);
          }

          .upload-sub { font-size: 0.78rem; color: var(--gray-400); margin-top: 4px; }

          .preview-img {
            width: 100%;
            max-height: 200px;
            object-fit: cover;
            display: block;
            border-radius: calc(var(--radius) - 2px);
          }

          .btn-publish {
            display: block;
            width: 100%;
            background: var(--blue);
            color: var(--white);
            border: none;
            font-family: 'Nunito', sans-serif;
            font-weight: 900;
            font-size: 1.05rem;
            padding: 16px;
            border-radius: 14px;
            cursor: pointer;
            box-shadow: 0 4px 20px rgba(26,86,219,0.3);
            transition: transform var(--transition), box-shadow var(--transition), background var(--transition);
            margin-top: 10px;
          }

          .btn-publish:hover {
            background: var(--blue-dark);
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(26,86,219,0.4);
          }

          .btn-publish:disabled {
            background: var(--gray-400);
            box-shadow: none;
            transform: none;
            cursor: not-allowed;
          }

          /* Two-col form row */
          .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
          }

          @media (max-width: 400px) { .form-row { grid-template-columns: 1fr; } }

          /* ===== LOGIN PAGE ===== */
                .login-wrap {
                            flex: 1;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            padding: 24px 20px;
                            background: linear-gradient(160deg, var(--blue-bg) 0%, var(--white) 60%);
                          }

                          .login-card {
                            background: var(--white);
                            border-radius: var(--radius-lg);
                            padding: 36px 28px 32px;
                            width: 100%;
                            max-width: 400px;
                            box-shadow: var(--shadow-lg);
                            border: 1px solid var(--gray-200);
                          }

                          .login-logo {
                            text-align: center;
                            margin-bottom: 6px;
                          }

                          .login-logo-text {
                            font-family: 'Nunito', sans-serif;
                            font-weight: 900;
                            font-size: 2rem;
                            color: var(--blue);
                            letter-spacing: -1px;
                          }

                          .login-title {
                            font-family: 'Nunito', sans-serif;
                            font-weight: 900;
                            font-size: 1.3rem;
                            color: var(--gray-800);
                            text-align: center;
                            margin-bottom: 6px;
                          }

                          .login-sub {
                            text-align: center;
                            font-size: 0.88rem;
                            color: var(--gray-400);
                            margin-bottom: 28px;
                          }

                          .login-tabs {
                            display: flex;
                            background: var(--gray-100);
                            border-radius: 10px;
                            padding: 4px;
                            margin-bottom: 24px;
                            gap: 4px;
                          }

                          .login-tab {
                            flex: 1;
                            padding: 9px;
                            border: none;
                            background: none;
                            border-radius: 8px;
                            font-family: 'Nunito', sans-serif;
                            font-weight: 700;
                            font-size: 0.9rem;
                            color: var(--gray-400);
                            cursor: pointer;
                            transition: background var(--transition), color var(--transition), box-shadow var(--transition);
                          }

                          .login-tab.active {
                            background: var(--white);
                            color: var(--blue);
                            box-shadow: 0 1px 6px rgba(0,0,0,0.1);
                          }

                          .login-form-section { display: none; }
                          .login-form-section.active { display: block; animation: fadeIn .2s ease; }

                          .input-group {
                            position: relative;
                            margin-bottom: 14px;
                          }

                          .input-icon {
                            position: absolute;
                            left: 14px;
                            top: 50%;
                            transform: translateY(-50%);
                            color: var(--gray-400);
                            font-size: 1rem;
                            pointer-events: none;
                          }

                          .login-input {
                            width: 100%;
                            padding: 13px 16px 13px 42px;
                            border: 1.5px solid var(--gray-200);
                            border-radius: 10px;
                            font-family: 'Nunito Sans', sans-serif;
                            font-size: 0.93rem;
                            color: var(--gray-800);
                            background: var(--gray-50);
                            transition: border-color var(--transition), box-shadow var(--transition);
                            outline: none;
                          }

                          .login-input:focus {
                            border-color: var(--blue);
                            background: var(--white);
                            box-shadow: 0 0 0 3px rgba(26,86,219,0.1);
                          }

                          .forgot-link {
                            display: block;
                            text-align: right;
                            font-size: 0.82rem;
                            color: var(--blue);
                            font-weight: 600;
                            cursor: pointer;
                            margin-bottom: 20px;
                            text-decoration: none;
                          }

                          .btn-login {
                            display: block;
                            width: 100%;
                            background: var(--blue);
                            color: var(--white);
                            border: none;
                            font-family: 'Nunito', sans-serif;
                            font-weight: 900;
                            font-size: 1rem;
                            padding: 14px;
                            border-radius: 12px;
                            cursor: pointer;
                            box-shadow: 0 4px 16px rgba(26,86,219,0.3);
                            transition: background var(--transition), transform var(--transition), box-shadow var(--transition);
                            margin-bottom: 16px;
                          }

                          .btn-login:hover {
                            background: var(--blue-dark);
                            transform: translateY(-2px);
                            box-shadow: 0 6px 24px rgba(26,86,219,0.4);
                          }

                          .login-divider {
                            text-align: center;
                            position: relative;
                            margin-bottom: 16px;
                          }

                          .login-divider::before {
                            content: '';
                            position: absolute;
                            top: 50%;
                            left: 0; right: 0;
                            height: 1px;
                            background: var(--gray-200);
                          }

                          .login-divider span {
                            background: var(--white);
                            padding: 0 12px;
                            font-size: 0.8rem;
                            color: var(--gray-400);
                            position: relative;
                          }

                          .btn-whatsapp {
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            gap: 8px;
                            width: 100%;
                            background: #25D366;
                            color: var(--white);
                            border: none;
                            font-family: 'Nunito', sans-serif;
                            font-weight: 700;
                            font-size: 0.93rem;
                            padding: 12px;
                            border-radius: 12px;
                            cursor: pointer;
                            transition: background var(--transition), transform var(--transition);
                          }

                          .btn-whatsapp:hover { background: #128C7E; transform: translateY(-1px); }

                /* ===== TOAST ===== */
                          .toast {
                            position: fixed;
                            bottom: 28px;
                            left: 50%;
                            transform: translateX(-50%) translateY(80px);
                            background: var(--gray-800);
                            color: var(--white);
                            padding: 13px 24px;
                            border-radius: 12px;
                            font-family: 'Nunito', sans-serif;
                            font-weight: 700;
                            font-size: 0.9rem;
                            box-shadow: var(--shadow-lg);
                            z-index: 9999;
                            transition: transform .35s cubic-bezier(.4,0,.2,1);
                            white-space: nowrap;
                            display: flex;
                            align-items: center;
                            gap: 8px;
                          }

                          .toast.show { transform: translateX(-50%) translateY(0); }

                          .toast.success { background: var(--green); }
                          .toast.error { background: #EF4444; }

                          /* ===== EMPTY STATE ===== */
                          .empty-state {
                            text-align: center;
                            padding: 60px 20px;
                            color: var(--gray-400);
                          }

                          .empty-state .icon { font-size: 3.5rem; margin-bottom: 16px; }

                          .empty-state h3 {
                            font-family: 'Nunito', sans-serif;
                            font-weight: 800;
                            font-size: 1.1rem;
                            color: var(--gray-600);
                            margin-bottom: 8px;
                          }

                          .empty-state p { font-size: 0.88rem; line-height: 1.5; }

                          /* ===== FOOTER ===== */
                          .footer {
                            background: var(--white);
                            border-top: 1px solid var(--gray-200);
                            padding: 20px;
                            text-align: center;
                            font-size: 0.8rem;
                            color: var(--gray-400);
                          }

                          .footer strong { color: var(--blue); font-weight: 800; }

                          /* ===== MODAL ===== */
                          .modal-overlay {
                            position: fixed;
                            inset: 0;
                            background: rgba(0,0,0,0.55);
                            z-index: 999;
                            display: none;
                            align-items: flex-end;
                            justify-content: center;
                            backdrop-filter: blur(3px);
                          }

                          .modal-overlay.open {
                            display: flex;
                            animation: fadeIn .2s ease;
                          }

                          .modal-content {
                            background: var(--white);
                            border-radius: var(--radius-lg) var(--radius-lg) 0 0;
                            padding: 28px 24px 40px;
                            width: 100%;
                            max-width: 500px;
                            animation: slideUp .28s cubic-bezier(.4,0,.2,1);
                          }

                          @keyframes slideUp {
                            from { transform: translateY(40px); opacity: 0; }
                            to { transform: translateY(0); opacity: 1; }
                          }

                          .modal-handle {
                            width: 40px;
                            height: 4px;
                            background: var(--gray-200);
                            border-radius: 2px;
                            margin: 0 auto 20px;
                          }

                          .modal-title {
                            font-family: 'Nunito', sans-serif;
                            font-weight: 900;
                            font-size: 1.2rem;
                            color: var(--gray-800);
                            margin-bottom: 16px;
                          }

                          .contact-option {
                            display: flex;
                            align-items: center;
                            gap: 14px;
                            padding: 14px 16px;
                            border: 1.5px solid var(--gray-200);
                            border-radius: var(--radius);
                            margin-bottom: 10px;
                            cursor: pointer;
                            transition: border-color var(--transition), background var(--transition);
                          }

                          .contact-option:hover { border-color: var(--blue); background: var(--blue-bg); }

                          .contact-icon {
                            width: 42px; height: 42px;
                            border-radius: 12px;
                            display: flex; align-items: center; justify-content: center;
                            font-size: 1.3rem;
                            flex-shrink: 0;
                          }

                          .contact-text h4 {
                            font-family: 'Nunito', sans-serif;
                            font-weight: 800;
                            font-size: 0.93rem;
                            color: var(--gray-800);
                          }

                          .contact-text p { font-size: 0.8rem; color: var(--gray-400); }

                /* ===== RESPONSIVE ===== */
                          @media (max-width: 520px) {
                            .cards-grid { grid-template-columns: 1fr; gap: 12px; }
                            .navbar-links { display: none; }
                            .hamburger { display: flex; }
                            .find-grid { grid-template-columns: 1fr 1fr; }
                            .hero { padding: 36px 20px 44px; }
                            .hero h1 { font-size: 1.6rem; }
                            .btn-primary, .btn-outline { min-width: 140px; font-size: 0.95rem; padding: 13px 20px; }
                          }

                          @media (min-width: 521px) and (max-width: 768px) {
                            .cards-grid { grid-template-columns: repeat(3, 1fr); }
                          }

                          /* ===== LOADING SPINNER ===== */
                          .spinner {
                            display: inline-block;
                            width: 20px; height: 20px;
                            border: 2px solid rgba(255,255,255,0.4);
                            border-top-color: white;
                            border-radius: 50%;
                            animation: spin .7s linear infinite;
                          }

                          @keyframes spin { to { transform: rotate(360deg); } }

                          /* ===== CATEGORY PILLS (find page) ===== */
                          .category-pills {
                            display: flex;
                            gap: 8px;
                            overflow-x: auto;
                            padding: 12px 20px;
                            background: var(--white);
                            border-bottom: 1px solid var(--gray-200);
                            scrollbar-width: none;
                            -ms-overflow-style: none;
                          }

                          .category-pills::-webkit-scrollbar { display: none; }

                          .pill {
                            background: var(--gray-100);
                            color: var(--gray-600);
                            border: 1.5px solid var(--gray-200);
                            border-radius: 20px;
                            padding: 6px 16px;
                            font-family: 'Nunito', sans-serif;
                            font-weight: 700;
                            font-size: 0.8rem;
                            white-space: nowrap;
                            cursor: pointer;
                            transition: background var(--transition), color var(--transition), border-color var(--transition);
                          }

                          .pill:hover, .pill.active {
                            background: var(--blue);
                            color: var(--white);
                            border-color: var(--blue);
                          }

                          /* ===== SUCCESS OVERLAY ===== */
                          .success-overlay {
                            position: fixed;
                            inset: 0;
                            background: rgba(255,255,255,0.96);
                            z-index: 9000;
                            display: none;
                            flex-direction: column;
                            align-items: center;
                            justify-content: center;
                            text-align: center;
                            padding: 32px;
                            animation: fadeIn .3s ease;
                          }

                          .success-overlay.show { display: flex; }

                          .success-icon-wrap {
                            width: 80px; height: 80px;
                            background: var(--green);
                            border-radius: 50%;
                            display: flex;
                            align-items: center;
                            justify-content: center;
                            font-size: 2.4rem;
                            margin-bottom: 24px;
                            animation: popIn .4s cubic-bezier(.175,.885,.32,1.275);
                          }

                          @keyframes popIn {
                            from { transform: scale(0); opacity: 0; }
                            to { transform: scale(1); opacity: 1; }
                          }

                          .success-overlay h2 {
                            font-family: 'Nunito', sans-serif;
                            font-weight: 900;
                            font-size: 1.6rem;
                            color: var(--gray-800);
                            margin-bottom: 10px;
                          }

                          .success-overlay p {
                            font-size: 0.95rem;
                            color: var(--gray-400);
                            margin-bottom: 32px;
                            max-width: 280px;
                            line-height: 1.6;
                          }

                          .badge-available {
                            display: inline-flex;
                            align-items: center;
                            gap: 5px;
                            background: #D1FAE5;
                            color: #065F46;
                            font-size: 0.72rem;
                            font-weight: 700;
                            padding: 3px 10px;
                            border-radius: 20px;
                            text-transform: uppercase;
                            letter-spacing: 0.5px;
                            margin-left: 8px;
                          }

                          .badge-dot {
                            width: 6px; height: 6px;
                            background: var(--green);
                            border-radius: 50%;
                            display: inline-block;
                          }
                        </style>
                        </head>
                        <body>

        <!-- ===== NAVBAR ===== -->
        <nav class="navbar">
          <span class="navbar-brand" onclick="goTo('home')">Benfa</span>
          <div class="navbar-links" id="navLinks">
            <button class="nav-btn active" id="nav-home" onclick="goTo('home')">Início</button>
            <button class="nav-btn" id="nav-donate" onclick="goTo('donate')">Doar</button>
            <button class="nav-btn" id="nav-find" onclick="goTo('find')">Encontrar</button>
            <button class="nav-btn nav-login-btn" id="nav-login" onclick="goTo('login')">Login</button>
          </div>
          <button class="hamburger" id="hamburgerBtn" onclick="toggleMenu()" aria-label="Menu">
            <span></span><span></span><span></span>
          </button>
        </nav>

        <div class="mobile-menu" id="mobileMenu">
          <button class="nav-btn" onclick="goTo('home');toggleMenu()">🏠 Início</button>
          <button class="nav-btn" onclick="goTo('donate');toggleMenu()">🎁 Doar</button>
          <button class="nav-btn" onclick="goTo('find');toggleMenu()">🔍 Encontrar</button>
          <button class="nav-btn nav-login-btn" onclick="goTo('login');toggleMenu()">👤 Login / Cadastro</button>
        </div>

        <!-- ===== PAGE: HOME ===== -->
        <div class="page active" id="page-home">
          <div class="hero">
            <div class="hero-tag">📍 Cascavel, PR</div>
            <h1>Conectando quem quer ajudar com quem precisa.</h1>
            <p>Doações locais de forma simples, rápida e segura.</p>
            <div class="hero-buttons">
              <button class="btn-primary" onclick="goTo('donate')">🎁 Quero Doar</button>
              <button class="btn-outline" onclick="goTo('find')">🔍 Preciso de Doação</button>
            </div>
          </div>

          <div class="stats-bar">
            <div class="stat-item">
              <span class="stat-num" id="statDoacoes">47</span>
              <span class="stat-label">Doações</span>
            </div>
            <div class="stat-item">
              <span class="stat-num" id="statFamilias">38</span>
              <span class="stat-label">Famílias</span>
            </div>
            <div class="stat-item">
              <span class="stat-num" id="statBairros">12</span>
              <span class="stat-label">Bairros</span>
            </div>
          </div>

          <div class="section">
            <div class="section-title">
              <span class="section-title-dot"></span>
              Doações Recentes
            </div>
            <div class="cards-grid" id="recentCards">
              <!-- Filled by JS -->
            </div>
          </div>

          <div class="how-it-works">
            <div class="section-title" style="max-width:560px;margin:0 auto 20px;">
              <span class="section-title-dot"></span>
              Como funciona?
            </div>
            <ul class="steps-list">
              <li class="step-item">
                <div class="step-icon">📸</div>
                <div class="step-text">
                  <h3>Cadastre sua doação</h3>
                  <p>Tire uma foto, descreva o item e publique em segundos.</p>
                </div>
              </li>
              <li class="step-item">
                <div class="step-icon">🔍</div>
                <div class="step-text">
                  <h3>Encontre o que precisa</h3>
                  <p>Navegue pelas doações disponíveis no seu bairro ou cidade.</p>
                </div>
              </li>
              <li class="step-item">
                <div class="step-icon">🤝</div>
                <div class="step-text">
                  <h3>Entre em contato</h3>
                  <p>Fale diretamente com o doador e combine a retirada.</p>
                </div>
              </li>
            </ul>
          </div>

          <footer class="footer">
            <strong>Benfa</strong> &mdash; Feito com ❤️ em Cascavel, PR
          </footer>
        </div>

        <!-- ===== PAGE: FIND ===== -->
        <div class="page" id="page-find">
          <div class="find-header">
            <div class="search-row">
              <div class="search-input-wrap">
                <span class="search-icon">🔍</span>
                <input type="text" class="search-input" id="searchInput" placeholder="Buscar doações..." oninput="filterDonations()">
              </div>
              <div style="position:relative">
                <button class="filter-btn" id="filterBtn" onclick="toggleFilter()">
                  ≡ <span id="filterLabel">Categoria</span> ▾
                </button>
                <div class="filter-dropdown" id="filterDropdown">
                  <div class="filter-option selected" onclick="selectFilter('Todas')">🏷️ Todas</div>
                  <div class="filter-option" onclick="selectFilter('Roupas')">👕 Roupas</div>
                  <div class="filter-option" onclick="selectFilter('Brinquedos')">🧸 Brinquedos</div>
                  <div class="filter-option" onclick="selectFilter('Alimentos')">🍎 Alimentos</div>
                  <div class="filter-option" onclick="selectFilter('Móveis')">🪑 Móveis</div>
                  <div class="filter-option" onclick="selectFilter('Eletrônicos')">📱 Eletrônicos</div>
                  <div class="filter-option" onclick="selectFilter('Outros')">📦 Outros</div>
                </div>
              </div>
            </div>
          </div>

          <div class="category-pills" id="categoryPills">
            <span class="pill active" onclick="pillFilter(this,'Todas')">🏷️ Todas</span>
            <span class="pill" onclick="pillFilter(this,'Roupas')">👕 Roupas</span>
            <span class="pill" onclick="pillFilter(this,'Brinquedos')">🧸 Brinquedos</span>
            <span class="pill" onclick="pillFilter(this,'Alimentos')">🍎 Alimentos</span>
            <span class="pill" onclick="pillFilter(this,'Móveis')">🪑 Móveis</span>
            <span class="pill" onclick="pillFilter(this,'Eletrônicos')">📱 Eletrônicos</span>
            <span class="pill" onclick="pillFilter(this,'Outros')">📦 Outros</span>
          </div>

          <div class="find-content">
            <div class="find-grid" id="findGrid">
              <!-- Filled by JS -->
            </div>
            <div id="emptyState" class="empty-state" style="display:none">
              <div class="icon">🔍</div>
              <h3>Nenhuma doação encontrada</h3>
              <p>Tente outra categoria ou termo de busca.</p>
            </div>
          </div>

          <footer class="footer">
            <strong>Benfa</strong> &mdash; Feito com ❤️ em Cascavel, PR
          </footer>
        </div>

        <!-- ===== PAGE: DETAIL ===== -->
        <div class="page" id="page-detail">
          <div class="detail-header">
            <button class="back-btn" id="backBtn" onclick="goBack()">←</button>
            <span class="detail-brand">Benfa</span>
            <button class="detail-share" onclick="shareItem()">📤</button>
          </div>

          <div class="detail-content">
            <div class="detail-img-wrap" id="detailImgWrap">
              <div class="detail-img-placeholder" id="detailImgPlaceholder"></div>
            </div>

            <div class="detail-card">
              <div>
                <span class="detail-tag" id="detailTag"></span>
                <span class="badge-available"><span class="badge-dot"></span>Disponível</span>
              </div>
              <h2 class="detail-title" id="detailTitle"></h2>
              <p class="detail-desc" id="detailDesc"></p>
              <div class="detail-divider"></div>
              <div class="detail-meta">
                <span>📍</span>
                <span id="detailLocation"></span>
              </div>
              <div class="detail-meta">
                <span>📅</span>
                <span id="detailDate"></span>
              </div>
              <div class="detail-divider"></div>
              <div class="detail-donor-row">
                <div class="donor-avatar" id="donorAvatar"></div>
                <div class="donor-info">
                  <h4 id="donorName"></h4>
                  <p id="donorSince"></p>
                </div>
              </div>
              <button class="btn-contact" onclick="openContactModal()">
                📲 Entrar em contato
              </button>
            </div>
          </div>

          <footer class="footer">
            <strong>Benfa</strong> &mdash; Feito com ❤️ em Cascavel, PR
          </footer>
        </div>

        <!-- ===== PAGE: DONATE ===== -->
        <div class="page" id="page-donate">
          <div class="donate-header">
            <h2>Cadastrar Doação</h2>
            <p>Ajude alguém em Cascavel. É rápido e gratuito.</p>
          </div>

          <div class="donate-form-wrap">
            <form id="donateForm" onsubmit="submitDonation(event)">
              <div class="form-row">
                <div class="form-group">
                  <label class="form-label">Nome do item <span class="required">*</span></label>
                  <input type="text" class="form-input" id="itemName" placeholder="Ex: Bicicleta infantil" required>
                </div>
                <div class="form-group">
                  <label class="form-label">Categoria <span class="required">*</span></label>
                  <div class="form-select-wrap">
                    <select class="form-select" id="itemCategory" required>
                      <option value="" disabled selected>Selecione</option>
                      <option value="Roupas">👕 Roupas</option>
                      <option value="Brinquedos">🧸 Brinquedos</option>
                      <option value="Alimentos">🍎 Alimentos</option>
                      <option value="Móveis">🪑 Móveis</option>
                      <option value="Eletrônicos">📱 Eletrônicos</option>
                      <option value="Outros">📦 Outros</option>
                    </select>
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label class="form-label">Descrição <span class="required">*</span></label>
                <textarea class="form-textarea" id="itemDesc" placeholder="Descreva o estado do item, tamanho, cor, etc." required></textarea>
              </div>

              <div class="form-group">
                <label class="form-label">Seu nome <span class="required">*</span></label>
                <input type="text" class="form-input" id="donorNameInput" placeholder="Como prefere ser chamado(a)" required>
              </div>

              <div class="form-group">
                <label class="form-label">Bairro em Cascavel <span class="required">*</span></label>
                <div class="form-select-wrap">
                  <select class="form-select" id="itemBairro" required>
                    <option value="" disabled selected>Selecione seu bairro</option>
                    <option>Centro</option>
                    <option>Neva</option>
                    <option>Floresta</option>
                    <option>Alto Alegre</option>
                    <option>Santa Cruz</option>
                    <option>São Cristóvão</option>
                    <option>Maria Luiza</option>
                    <option>Parque Verde</option>
                    <option>Brasmadeira</option>
                    <option>Cancelli</option>
                    <option>Cascavel Velho</option>
                    <option>Periolo</option>
                    <option>Outro bairro</option>
                  </select>
                </div>
                <div class="location-info">
                  <span>📍</span>
                  <p>Somente doações em Cascavel, PR são aceitas nesta plataforma.</p>
                </div>
              </div>

              <div class="form-group">
                <label class="form-label">Foto do item</label>
                <div class="photo-upload-area" id="photoArea">
                  <input type="file" accept="image/*" id="photoInput" onchange="previewPhoto(event)">
                  <div id="uploadPlaceholder">
                    <div class="upload-icon">📷</div>
                    <div class="upload-label">Adicionar foto</div>
                    <div class="upload-sub">JPG, PNG ou WEBP · até 10MB</div>
                  </div>
                  <img id="previewImg" class="preview-img" style="display:none" alt="Preview">
                </div>
              </div>

              <button type="submit" class="btn-publish" id="publishBtn">
                🚀 Publicar doação
              </button>
            </form>
          </div>

          <footer class="footer">
            <strong>Benfa</strong> &mdash; Feito com ❤️ em Cascavel, PR
          </footer>
        </div>

        <!-- ===== PAGE: LOGIN ===== -->
        <div class="page" id="page-login">
          <div class="login-wrap">
            <div class="login-card">
              <div class="login-logo">
                <span class="login-logo-text">Benfa</span>
              </div>
              <h2 class="login-title">Bem-vindo(a)!</h2>
              <p class="login-sub">Conectando Cascavel com solidariedade.</p>

              <div class="login-tabs">
                <button class="login-tab active" id="tab-login" onclick="switchTab('login')">Entrar</button>
                <button class="login-tab" id="tab-register" onclick="switchTab('register')">Criar Conta</button>
              </div>

              <!-- Login Form -->
              <div class="login-form-section active" id="form-login">
                <div class="input-group">
                  <span class="input-icon">✉️</span>
                  <input type="email" class="login-input" id="loginEmail" placeholder="Seu e-mail">
                </div>
                <div class="input-group">
                  <span class="input-icon">🔒</span>
                  <input type="password" class="login-input" id="loginPassword" placeholder="Sua senha">
                </div>
                <a class="forgot-link" onclick="showToast('📧 E-mail de recuperação enviado!','success')">Esqueci minha senha</a>
                <button class="btn-login" onclick="doLogin()">Entrar</button>
                <div class="login-divider"><span>ou continue com</span></div>
                <button class="btn-whatsapp" onclick="showToast('📱 Login com WhatsApp em breve!','')">
                  📱 WhatsApp
                </button>
              </div>

              <!-- Register Form -->
              <div class="login-form-section" id="form-register">
                <div class="input-group">
                  <span class="input-icon">👤</span>
                  <input type="text" class="login-input" id="regName" placeholder="Seu nome completo">
                </div>
                <div class="input-group">
                  <span class="input-icon">✉️</span>
                  <input type="email" class="login-input" id="regEmail" placeholder="Seu e-mail">
                </div>
                <div class="input-group">
                  <span class="input-icon">🔒</span>
                  <input type="password" class="login-input" id="regPassword" placeholder="Crie uma senha">
                </div>
                <div class="input-group" style="margin-bottom:20px">
                  <span class="input-icon">📍</span>
                  <input type="text" class="login-input" id="regBairro" placeholder="Bairro em Cascavel, PR">
                </div>
                <button class="btn-login" onclick="doRegister()">Criar Conta</button>
                <div class="login-divider"><span>ou continue com</span></div>
                <button class="btn-whatsapp" onclick="showToast('📱 Cadastro com WhatsApp em breve!','')">
                  📱 WhatsApp
                </button>
              </div>
            </div>
          </div>
        </div>

        <!-- ===== CONTACT MODAL ===== -->
        <div class="modal-overlay" id="contactModal" onclick="closeModal(event)">
          <div class="modal-content">
            <div class="modal-handle"></div>
            <h3 class="modal-title">Entrar em contato</h3>
            <div class="contact-option" onclick="contactAction('whatsapp')">
              <div class="contact-icon" style="background:#D1FAE5">📱</div>
              <div class="contact-text">
                <h4>WhatsApp</h4>
                <p>Envie uma mensagem direta ao doador</p>
              </div>
            </div>
            <div class="contact-option" onclick="contactAction('chat')">
              <div class="contact-icon" style="background:#EFF6FF">💬</div>
              <div class="contact-text">
                <h4>Chat Benfa</h4>
                <p>Converse pelo aplicativo com segurança</p>
              </div>
            </div>
            <div class="contact-option" onclick="contactAction('phone')">
              <div class="contact-icon" style="background:#FEF3C7">📞</div>
              <div class="contact-text">
                <h4>Ligar</h4>
                <p>Fale por telefone com o doador</p>
              </div>
            </div>
          </div>
        </div>

        <!-- ===== SUCCESS OVERLAY ===== -->
        <div class="success-overlay" id="successOverlay">
          <div class="success-icon-wrap">✅</div>
          <h2>Doação publicada!</h2>
          <p>Sua doação já está visível para quem precisa em Cascavel. Obrigado por fazer a diferença! ❤️</p>
          <button class="btn-primary" style="background:var(--blue);color:white;box-shadow:0 4px 20px rgba(26,86,219,0.3)" onclick="afterPublish()">
            Ver minhas doações
          </button>
        </div>

        <!-- ===== TOAST ===== -->
        <div class="toast" id="toast"></div>

        <script>
        // ===== DATA =====
        const donations = [
          { id: 1, title: 'Roupas de Inverno', desc: 'Conjunto de roupas de inverno em bom estado. Tamanhos variados para adultos e crianças.', category: 'Roupas', bairro: 'Maria Luiza', donor: 'Ana P.', emoji: '👕', date: 'Publicado há 2 dias', img: null },
          { id: 2, title: 'Brinquedos Infantis', desc: 'Coleção de brinquedos educativos e recreativos para crianças de 3 a 8 anos. Todos em ótimo estado.', category: 'Brinquedos', bairro: 'Floresta', donor: 'Carlos M.', emoji: '🧸', date: 'Publicado há 3 dias', img: null },
          { id: 3, title: 'Pacotes de Fralda', desc: 'Dois pacotes de fraldas tamanho P ainda lacrados. Validade até 2026.', category: 'Outros', bairro: 'Neva', donor: 'Fernanda S.', emoji: '👶', date: 'Publicado hoje', img: null },
          { id: 4, title: 'Bicicleta Infantil', desc: 'Bicicleta infantil azul e preta, em perfeito estado. Ideal para crianças de 6 a 12 anos.', category: 'Brinquedos', bairro: 'Neva', donor: 'Roberto L.', emoji: '🚲', date: 'Publicado ontem', img: null },
          { id: 5, title: 'Cesta Básica', desc: 'Cesta básica completa com arroz, feijão, óleo, farinha e macarrão para família.', category: 'Alimentos', bairro: 'Centro', donor: 'Luciana T.', emoji: '🍎', date: 'Publicado há 1 hora', img: null },
          { id: 6, title: 'Sofá 2 Lugares', desc: 'Sofá de 2 lugares cor bege, com pequenos desgastes normais de uso. Retirar no local.', category: 'Móveis', bairro: 'Alto Alegre', donor: 'Jorge F.', emoji: '🛋️', date: 'Publicado há 5 dias', img: null },
          { id: 7, title: 'Notebook Antigo', desc: 'Notebook Dell com Windows 10, funciona bem, ideal para uso básico e estudos.', category: 'Eletrônicos', bairro: 'Santa Cruz', donor: 'Mariana K.', emoji: '💻', date: 'Publicado há 1 semana', img: null },
          { id: 8, title: 'Livros Didáticos', desc: 'Coleção de livros didáticos do ensino médio, anos 2021/2022. Em bom estado.', category: 'Outros', bairro: 'Centro', donor: 'Pedro A.', emoji: '📚', date: 'Publicado há 4 dias', img: null },
          { id: 9, title: 'Agasalho Infantil', desc: 'Agasalho de moletom azul tamanho 8, usado poucas vezes. Bom estado.', category: 'Roupas', bairro: 'Parque Verde', donor: 'Joana B.', emoji: '🧥', date: 'Publicado há 2 dias', img: null },
        ];

        let currentFilter = 'Todas';
        let currentDonation = null;
        let prevPage = 'find';

        // ===== NAVIGATION =====
        function goTo(page) {
          document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
          document.getElementById('page-' + page).classList.add('active');

          document.querySelectorAll('.nav-btn').forEach(b => b.classList.remove('active'));
          const btn = document.getElementById('nav-' + page);
          if (btn) btn.classList.add('active');

          window.scrollTo(0, 0);
          closeFilterDropdown();

          if (page === 'home') renderRecentCards();
          if (page === 'find') renderFindGrid();
        }

        function goBack() {
          goTo(prevPage || 'find');
        }

        // ===== MOBILE MENU =====
        function toggleMenu() {
          document.getElementById('mobileMenu').classList.toggle('open');
        }

        document.addEventListener('click', (e) => {
          const menu = document.getElementById('mobileMenu');
          const btn = document.getElementById('hamburgerBtn');
          if (!menu.contains(e.target) && !btn.contains(e.target)) {
            menu.classList.remove('open');
          }
        });

        // ===== RENDER CARDS =====
        function cardHTML(d, big = false) {
          const cls = big ? 'find-card' : 'donation-card';
          return `
            <div class="${cls}" onclick="openDetail(${d.id})">
              <div class="card-img-placeholder">${d.emoji}</div>
              <div class="card-body">
                <div class="card-title">${d.title}</div>
                <div class="card-loc">📍 ${d.bairro}, Cascavel</div>
                <span class="card-tag">${d.category}</span>
                ${!big ? `<button class="btn-ver-mais" onclick="event.stopPropagation();openDetail(${d.id})">Ver mais</button>` : ''}
              </div>
            </div>`;
        }

        function renderRecentCards() {
          const recent = donations.slice(0, 3);
          document.getElementById('recentCards').innerHTML = recent.map(d => cardHTML(d)).join('');
        }

        function renderFindGrid(data) {
          const list = data || donations;
          const grid = document.getElementById('findGrid');
          const empty = document.getElementById('emptyState');
          if (!list.length) {
            grid.innerHTML = '';
            empty.style.display = 'block';
          } else {
            empty.style.display = 'none';
            grid.innerHTML = list.map(d => cardHTML(d, true)).join('');
          }
        }

        function filterDonations() {
          const q = document.getElementById('searchInput').value.toLowerCase();
          let list = donations;
          if (currentFilter !== 'Todas') list = list.filter(d => d.category === currentFilter);
          if (q) list = list.filter(d => d.title.toLowerCase().includes(q) || d.bairro.toLowerCase().includes(q) || d.desc.toLowerCase().includes(q));
          renderFindGrid(list);
        }

        // ===== FILTER =====
        function toggleFilter() {
          document.getElementById('filterDropdown').classList.toggle('open');
          document.getElementById('filterBtn').classList.toggle('active');
        }

        function closeFilterDropdown() {
          document.getElementById('filterDropdown').classList.remove('open');
          document.getElementById('filterBtn').classList.remove('active');
        }

        function selectFilter(cat) {
          currentFilter = cat;
          document.getElementById('filterLabel').textContent = cat;
          document.querySelectorAll('.filter-option').forEach(o => {
            o.classList.toggle('selected', o.textContent.includes(cat));
          });
          // Sync pills
          document.querySelectorAll('.pill').forEach(p => {
            p.classList.toggle('active', p.textContent.includes(cat));
          });
          closeFilterDropdown();
          filterDonations();
        }

        function pillFilter(el, cat) {
          currentFilter = cat;
          document.querySelectorAll('.pill').forEach(p => p.classList.remove('active'));
          el.classList.add('active');
          document.getElementById('filterLabel').textContent = cat;
          filterDonations();
        }

        document.addEventListener('click', (e) => {
          const dd = document.getElementById('filterDropdown');
          const btn = document.getElementById('filterBtn');
          if (dd && !dd.contains(e.target) && !btn.contains(e.target)) closeFilterDropdown();
        });

        // ===== DETAIL =====
        function openDetail(id) {
          const d = donations.find(x => x.id === id);
          if (!d) return;
          currentDonation = d;
          prevPage = document.querySelector('.page.active').id.replace('page-','');

          document.getElementById('detailTitle').textContent = d.title;
          document.getElementById('detailDesc').textContent = d.desc;
          document.getElementById('detailTag').textContent = d.category;
          document.getElementById('detailLocation').textContent = d.bairro + ', Cascavel — PR';
          document.getElementById('detailDate').textContent = d.date;
          document.getElementById('donorName').textContent = d.donor;
          document.getElementById('donorSince').textContent = 'Membro Benfa';
          document.getElementById('donorAvatar').textContent = d.donor[0];
          document.getElementById('detailImgPlaceholder').textContent = d.emoji;
          document.getElementById('detailImgPlaceholder').style.fontSize = '6rem';

          goTo('detail');
        }

        function shareItem() {
          if (navigator.share && currentDonation) {
            navigator.share({ title: currentDonation.title, text: `Veja essa doação no Benfa: ${currentDonation.title} em ${currentDonation.bairro}, Cascavel.` })
              .catch(() => {});
          } else {
            showToast('🔗 Link copiado!', 'success');
          }
        }

        // ===== CONTACT MODAL =====
        function openContactModal() {
          document.getElementById('contactModal').classList.add('open');
        }

        function closeModal(e) {
          if (e.target === document.getElementById('contactModal')) {
            document.getElementById('contactModal').classList.remove('open');
          }
        }

        function contactAction(type) {
          document.getElementById('contactModal').classList.remove('open');
          const msgs = {
            whatsapp: '📱 Abrindo WhatsApp do doador...',
            chat: '💬 Chat em breve disponível!',
            phone: '📞 Número disponível após cadastro!'
          };
          showToast(msgs[type] || 'Em breve!', 'success');
        }

        // ===== DONATE FORM =====
        function previewPhoto(e) {
          const file = e.target.files[0];
          if (!file) return;
          const reader = new FileReader();
          reader.onload = (ev) => {
            const img = document.getElementById('previewImg');
            img.src = ev.target.result;
            img.style.display = 'block';
            document.getElementById('uploadPlaceholder').style.display = 'none';
            document.getElementById('photoArea').classList.add('has-photo');
          };
          reader.readAsDataURL(file);
        }

        function submitDonation(e) {
          e.preventDefault();
          const btn = document.getElementById('publishBtn');
          btn.disabled = true;
          btn.innerHTML = '<span class="spinner"></span> Publicando...';

          // Simulate network
          setTimeout(() => {
            const name = document.getElementById('itemName').value;
            const category = document.getElementById('itemCategory').value;
            const desc = document.getElementById('itemDesc').value;
            const bairro = document.getElementById('itemBairro').value;
            const donor = document.getElementById('donorNameInput').value;

            const emojis = { Roupas:'👕', Brinquedos:'🧸', Alimentos:'🍎', Móveis:'🪑', Eletrônicos:'📱', Outros:'📦' };

            donations.unshift({
              id: Date.now(),
              title: name,
              desc,
              category,
              bairro,
              donor,
              emoji: emojis[category] || '📦',
              date: 'Publicado agora'
            });

            // Update stats
            const el = document.getElementById('statDoacoes');
            if (el) el.textContent = parseInt(el.textContent) + 1;

            btn.disabled = false;
            btn.innerHTML = '🚀 Publicar doação';
            e.target.reset();
            document.getElementById('previewImg').style.display = 'none';
            document.getElementById('uploadPlaceholder').style.display = 'block';
            document.getElementById('photoArea').classList.remove('has-photo');

            document.getElementById('successOverlay').classList.add('show');
          }, 1400);
        }

        function afterPublish() {
          document.getElementById('successOverlay').classList.remove('show');
          goTo('find');
        }

        // ===== LOGIN =====
        function switchTab(tab) {
          document.querySelectorAll('.login-tab').forEach(t => t.classList.remove('active'));
          document.querySelectorAll('.login-form-section').forEach(f => f.classList.remove('active'));
          document.getElementById('tab-' + tab).classList.add('active');
          document.getElementById('form-' + tab).classList.add('active');
        }

        function doLogin() {
          const email = document.getElementById('loginEmail').value;
          const pass = document.getElementById('loginPassword').value;
          if (!email || !pass) { showToast('⚠️ Preencha e-mail e senha', 'error'); return; }
          showToast('✅ Login realizado com sucesso!', 'success');
          setTimeout(() => goTo('home'), 800);
        }

        function doRegister() {
          const name = document.getElementById('regName').value;
          const email = document.getElementById('regEmail').value;
          const pass = document.getElementById('regPassword').value;
          if (!name || !email || !pass) { showToast('⚠️ Preencha todos os campos', 'error'); return; }
          showToast('🎉 Conta criada! Bem-vindo(a) ao Benfa!', 'success');
          setTimeout(() => goTo('home'), 800);
        }

        // ===== TOAST =====
        function showToast(msg, type = '') {
          const t = document.getElementById('toast');
          t.textContent = msg;
          t.className = 'toast' + (type ? ' ' + type : '') + ' show';
          setTimeout(() => t.classList.remove('show'), 3000);
        }

        // ===== INIT =====
        renderRecentCards();
        renderFindGrid();
        </script>
        </body>
        </html>