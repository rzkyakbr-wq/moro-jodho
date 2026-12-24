<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Moro Jodho Tobacco</title>
  <link rel="icon" type="image/jpeg" href="{{ asset('assets/logo-icon.jpg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --primary-accent: #d4af62;
      --gold-bright: #f0cc7c;
      --bg-dark: #0b0b0e;
      --card-bg: rgba(22, 22, 28, 0.85);
      --surface-2: rgba(32, 32, 40, 0.72);
      --card-border: rgba(255, 255, 255, 0.08);
      --border-gold: rgba(212, 175, 98, 0.32);
      --text-light: #f5f5f7;
      --text-muted: #9898a6;
      --success: #34d399;
      --danger: #f87171;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif; }
    body {
      background-color: var(--bg-dark);
      background-image:
        radial-gradient(circle at 12% 8%, rgba(212, 175, 98, 0.1), transparent 36%),
        radial-gradient(circle at 88% 82%, rgba(52, 211, 153, 0.05), transparent 35%);
      color: var(--text-light);
      line-height: 1.5;
      min-height: 100vh;
    }

    header {
      background: rgba(13, 13, 17, 0.78);
      backdrop-filter: blur(18px);
      -webkit-backdrop-filter: blur(18px);
      border-bottom: 1px solid var(--card-border);
      padding: 12px 28px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      position: sticky;
      top: 0;
      z-index: 1000;
      gap: 12px;
    }

    .brand-logo-container { display: flex; align-items: center; gap: 12px; text-decoration: none; }
    .brand-logo-img {
      width: 42px;
      height: 42px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid var(--primary-accent);
      box-shadow: 0 0 16px rgba(212, 175, 98, 0.25);
    }
    .brand-title h1 {
      font-family: 'Playfair Display', Georgia, serif;
      font-size: 1.2rem;
      font-weight: 800;
      color: var(--gold-bright);
      letter-spacing: 0.4px;
    }

    nav { display: flex; gap: 8px; flex-wrap: wrap; }
    nav button {
      background: rgba(255, 255, 255, 0.04);
      color: var(--text-light);
      border: 1px solid var(--card-border);
      padding: 8px 16px;
      border-radius: 999px;
      cursor: pointer;
      font-weight: 600;
      font-size: 0.85rem;
      transition: all 0.25s cubic-bezier(0.22, 1, 0.36, 1);
      display: inline-flex;
      align-items: center;
      gap: 7px;
    }
    nav button:hover {
      background: rgba(255, 255, 255, 0.09);
      transform: translateY(-1px);
    }
    nav button.active {
      background: linear-gradient(135deg, var(--gold-bright), var(--primary-accent));
      color: #111;
      border-color: transparent;
      box-shadow: 0 6px 18px rgba(212, 175, 98, 0.28);
    }

    .container { padding: 24px 20px; max-width: 1320px; margin: 0 auto; }

    .card {
      background: var(--card-bg);
      backdrop-filter: blur(16px);
      -webkit-backdrop-filter: blur(16px);
      border: 1px solid var(--card-border);
      border-radius: 20px;
      padding: 22px;
      margin-bottom: 22px;
      box-shadow: 0 14px 36px rgba(0, 0, 0, 0.35);
    }
    .card h2 {
      font-size: 1.08rem;
      font-weight: 700;
      color: var(--text-light);
      padding-bottom: 14px;
      margin-bottom: 18px;
      border-bottom: 1px solid var(--card-border);
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
    }
    .card h2 i { color: var(--primary-accent); margin-right: 4px; }

    .profile-hero-banner {
      background: linear-gradient(180deg, rgba(11, 11, 14, 0.25) 0%, rgba(11, 11, 14, 0.92) 100%),
                  url('{{ asset("assets/hero-bg.jpg") }}') center/cover no-repeat;
      border-radius: 22px;
      padding: 32px 28px;
      margin-bottom: 24px;
      border: 1px solid var(--border-gold);
      box-shadow: 0 18px 40px rgba(0, 0, 0, 0.5);
      display: flex;
      flex-direction: column;
      justify-content: flex-end;
      min-height: 175px;
    }
    .profile-hero-banner h2 {
      font-family: 'Playfair Display', Georgia, serif;
      font-size: clamp(1.6rem, 3vw, 2.1rem);
      color: var(--gold-bright);
      font-weight: 800;
      margin-bottom: 6px;
      text-shadow: 0 2px 16px rgba(0,0,0,0.85);
    }
    .profile-hero-banner p {
      color: #d6cbb5;
      font-size: 0.9rem;
      margin-bottom: 14px;
    }
    .profile-meta-tags { display: flex; gap: 8px; flex-wrap: wrap; }
    .meta-tag {
      background: rgba(15, 15, 20, 0.72);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(212, 175, 98, 0.35);
      color: var(--gold-bright);
      padding: 5px 13px;
      border-radius: 999px;
      font-size: 0.78rem;
      font-weight: 600;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: all 0.2s ease;
    }
    .meta-tag:hover { background: var(--primary-accent); color: #111; transform: translateY(-1px); }

    .search-box { position: relative; margin-bottom: 14px; }
    .search-box i {
      position: absolute;
      left: 15px;
      top: 50%;
      transform: translateY(-50%);
      color: var(--text-muted);
      font-size: 0.9rem;
    }
    .search-box input { padding-left: 42px; margin-bottom: 0; border-radius: 14px; }

    .filter-bar {
      display: flex;
      gap: 8px;
      overflow-x: auto;
      padding-bottom: 6px;
      margin-bottom: 12px;
      scrollbar-width: none;
    }
    .filter-bar::-webkit-scrollbar { display: none; }
    .filter-btn {
      background: rgba(255, 255, 255, 0.04);
      color: var(--text-muted);
      border: 1px solid var(--card-border);
      padding: 7px 15px;
      border-radius: 999px;
      cursor: pointer;
      font-size: 0.81rem;
      font-weight: 600;
      white-space: nowrap;
      transition: all 0.2s ease;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .filter-btn:hover { background: rgba(255, 255, 255, 0.09); color: var(--text-light); }
    .filter-btn.active {
      background: linear-gradient(135deg, var(--gold-bright), var(--primary-accent));
      color: #111;
      font-weight: 700;
      border-color: transparent;
      box-shadow: 0 4px 14px rgba(212, 175, 98, 0.25);
    }

    .product-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 16px;
      margin-top: 6px;
    }
    @media (max-width: 960px) { .product-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 600px) {
      header { padding: 10px 14px; }
      .brand-title h1 { font-size: 1.02rem; }
      .brand-logo-img { width: 36px; height: 36px; }
      nav button { padding: 6px 12px; font-size: 0.78rem; }
      .container { padding: 14px 12px; }
      .card { padding: 16px 14px; border-radius: 16px; }
      .product-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
      .product-img-wrapper { height: 118px; }
      .product-details { padding: 10px; gap: 8px; }
      .product-title { font-size: 0.85rem; }
      .product-price { font-size: 0.9rem; }
      .btn-add-cart, .btn-add-half, .btn-add-custom { padding: 7px 8px; font-size: 0.75rem; }
    }

    .product-card {
      background: var(--surface-2);
      border: 1px solid var(--card-border);
      border-radius: 18px;
      overflow: hidden;
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1), box-shadow 0.3s, border-color 0.3s;
    }
    .product-card:hover {
      transform: translateY(-4px);
      box-shadow: 0 16px 32px rgba(0, 0, 0, 0.45);
      border-color: var(--border-gold);
    }
    .product-img-wrapper {
      width: 100%;
      height: 150px;
      background: #141418;
      overflow: hidden;
      position: relative;
    }
    .product-img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s cubic-bezier(0.22, 1, 0.36, 1); }
    .product-card:hover .product-img { transform: scale(1.06); }
    .unit-badge {
      position: absolute;
      top: 10px;
      right: 10px;
      background: rgba(11, 11, 14, 0.72);
      backdrop-filter: blur(8px);
      color: var(--gold-bright);
      padding: 4px 10px;
      border-radius: 999px;
      font-size: 0.7rem;
      font-weight: 700;
      border: 1px solid rgba(212, 175, 98, 0.35);
    }
    .product-details {
      padding: 14px 15px 15px;
      display: flex;
      flex-direction: column;
      flex: 1;
      justify-content: space-between;
      gap: 10px;
    }
    .product-category { font-size: 0.7rem; color: var(--primary-accent); text-transform: uppercase; font-weight: 700; letter-spacing: 0.5px; margin-bottom: 3px; }
    .product-title { font-size: 0.95rem; font-weight: 700; color: var(--text-light); margin-bottom: 6px; line-height: 1.35; }
    .product-price { font-size: 1rem; font-weight: 800; color: #fff; margin-bottom: 4px; }
    .product-subprice { font-size: 0.78rem; color: var(--text-muted); font-weight: 500; display: block; margin-top: 2px; }
    .product-stock { font-size: 0.76rem; font-weight: 600; display: inline-flex; align-items: center; gap: 5px; }
    .stock-ok { color: var(--success); }
    .stock-empty { color: var(--danger); }

    .btn-row { display: flex; gap: 6px; flex-wrap: wrap; }
    .btn-add-cart {
      background: linear-gradient(135deg, var(--gold-bright), var(--primary-accent));
      color: #111;
      border: none;
      padding: 9px 12px;
      border-radius: 11px;
      font-weight: 700;
      cursor: pointer;
      flex: 1;
      transition: transform 0.2s, filter 0.2s;
      font-size: 0.81rem;
    }
    .btn-add-cart:hover:not(:disabled) { transform: translateY(-1px); filter: brightness(1.06); }
    .btn-add-cart:disabled { background: rgba(255,255,255,0.08); color: #666; cursor: not-allowed; }
    .btn-add-half {
      background: rgba(212, 175, 98, 0.1);
      color: var(--gold-bright);
      border: 1px solid rgba(212, 175, 98, 0.35);
      padding: 9px 10px;
      border-radius: 11px;
      font-weight: 700;
      cursor: pointer;
      flex: 1;
      font-size: 0.81rem;
      transition: all 0.2s;
    }
    .btn-add-half:hover:not(:disabled) { background: var(--primary-accent); color: #111; }
    .btn-add-half:disabled { border-color: rgba(255,255,255,0.08); color: #555; cursor: not-allowed; }
    .btn-add-custom {
      background: rgba(52, 211, 153, 0.12);
      color: var(--success);
      border: 1px solid rgba(52, 211, 153, 0.35);
      padding: 8px 10px;
      border-radius: 11px;
      font-weight: 700;
      cursor: pointer;
      width: 100%;
      margin-top: 6px;
      font-size: 0.8rem;
      transition: all 0.2s;
    }
    .btn-add-custom:hover:not(:disabled) { background: var(--success); color: #091a12; }
    .btn-add-custom:disabled { border-color: rgba(255,255,255,0.08); color: #555; background: transparent; cursor: not-allowed; }

    /* PAGINATION */
    .pagination-bar {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 6px;
      margin-top: 20px;
      flex-wrap: wrap;
    }
    .page-btn {
      background: rgba(255, 255, 255, 0.04);
      color: var(--text-light);
      border: 1px solid var(--card-border);
      padding: 7px 13px;
      border-radius: 10px;
      cursor: pointer;
      font-size: 0.82rem;
      font-weight: 600;
      transition: all 0.2s;
    }
    .page-btn.active, .page-btn:hover:not(:disabled) {
      background: var(--primary-accent);
      color: #111;
      border-color: transparent;
    }
    .page-btn:disabled { opacity: 0.35; cursor: not-allowed; }

    /* PAYMENT METHOD TOGGLE */
    .pay-method-group { display: flex; gap: 8px; margin-bottom: 14px; }
    .pay-method-btn {
      flex: 1;
      background: rgba(255, 255, 255, 0.04);
      color: var(--text-light);
      border: 1px solid var(--card-border);
      padding: 10px;
      border-radius: 12px;
      cursor: pointer;
      font-weight: 700;
      font-size: 0.85rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 8px;
      transition: all 0.2s;
    }
    .pay-method-btn.active {
      background: linear-gradient(135deg, var(--gold-bright), var(--primary-accent));
      color: #111;
      border-color: transparent;
    }

    /* NUSANTARA INTERACTIVE FLAVOR GUIDE */
    .nusantara-chips {
      display: flex;
      gap: 8px;
      flex-wrap: wrap;
      margin-bottom: 14px;
    }
    .nusantara-chip {
      background: rgba(255, 255, 255, 0.04);
      color: var(--text-muted);
      border: 1px solid var(--card-border);
      padding: 7px 14px;
      border-radius: 999px;
      font-size: 0.8rem;
      font-weight: 600;
      cursor: pointer;
      transition: all 0.2s;
    }
    .nusantara-chip:hover { color: var(--text-light); background: rgba(255, 255, 255, 0.08); }
    .nusantara-chip.active {
      background: rgba(212, 175, 98, 0.16);
      color: var(--gold-bright);
      border-color: var(--border-gold);
    }
    .nusantara-detail {
      background: var(--surface-2);
      border: 1px solid var(--card-border);
      border-left: 3px solid var(--primary-accent);
      border-radius: 14px;
      padding: 16px 18px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      flex-wrap: wrap;
    }
    .nusantara-detail h4 { color: var(--gold-bright); font-size: 1rem; margin-bottom: 2px; }
    .nusantara-detail small { color: var(--text-muted); font-size: 0.78rem; display: block; margin-bottom: 6px; }
    .nusantara-detail p { font-size: 0.86rem; color: var(--text-light); }
    .flavor-tags { display: flex; gap: 6px; flex-wrap: wrap; }
    .flavor-tag {
      background: rgba(212, 175, 98, 0.12);
      color: var(--gold-bright);
      padding: 4px 10px;
      border-radius: 999px;
      font-size: 0.74rem;
      font-weight: 600;
    }

    .btn-wa-order {
      background: linear-gradient(135deg, #25D366, #1fb858);
      color: #fff;
      border: none;
      padding: 13px;
      border-radius: 13px;
      font-size: 0.96rem;
      font-weight: 700;
      width: 100%;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 9px;
      transition: transform 0.2s, filter 0.2s;
      box-shadow: 0 8px 20px rgba(37, 211, 102, 0.22);
    }
    .btn-wa-order:hover { transform: translateY(-1px); filter: brightness(1.06); }

    .pin-wrapper { position: relative; margin-bottom: 12px; }
    .pin-wrapper input { margin-bottom: 0; padding-right: 44px; }
    .pin-toggle-btn {
      position: absolute;
      right: 12px;
      top: 50%;
      transform: translateY(-50%);
      background: transparent;
      border: none;
      color: var(--text-muted);
      cursor: pointer;
      font-size: 0.95rem;
      padding: 4px;
    }
    .pin-toggle-btn:hover { color: var(--primary-accent); }

    .gps-box {
      background: var(--surface-2);
      border: 1px solid var(--card-border);
      border-radius: 12px;
      padding: 11px 14px;
      margin-bottom: 12px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 10px;
      flex-wrap: wrap;
      font-size: 0.83rem;
    }
    .gps-map-preview {
      width: 100%;
      height: 200px;
      border: 1px solid var(--card-border);
      border-radius: 12px;
      margin-bottom: 12px;
    }

    .modal-backdrop {
      position: fixed;
      inset: 0;
      background: rgba(5, 5, 8, 0.72);
      backdrop-filter: blur(8px);
      -webkit-backdrop-filter: blur(8px);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 2000;
      padding: 20px;
    }
    .modal-box {
      background: #17171d;
      border: 1px solid var(--card-border);
      border-radius: 20px;
      padding: 24px;
      width: 100%;
      max-width: 440px;
      box-shadow: 0 24px 56px rgba(0, 0, 0, 0.6);
    }
    .modal-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      border-bottom: 1px solid var(--card-border);
      padding-bottom: 12px;
      margin-bottom: 16px;
    }
    .modal-header h3 { color: var(--gold-bright); font-size: 1.05rem; font-weight: 700; }
    .modal-close {
      background: rgba(255, 255, 255, 0.06);
      color: #fff;
      border: none;
      width: 32px;
      height: 32px;
      border-radius: 999px;
      cursor: pointer;
      font-size: 1rem;
      transition: background 0.2s;
    }
    .modal-close:hover { background: rgba(255, 255, 255, 0.14); }

    .hidden { display: none !important; }
    table { width: 100%; border-collapse: collapse; margin-top: 8px; }
    table th, table td { border-bottom: 1px solid var(--card-border); padding: 11px 12px; text-align: left; font-size: 0.85rem; }
    table th { background: rgba(255, 255, 255, 0.03); color: var(--gold-bright); font-weight: 700; font-size: 0.78rem; text-transform: uppercase; letter-spacing: 0.4px; }
    table tbody tr:hover { background: rgba(255, 255, 255, 0.02); }

    input, select, textarea {
      background: rgba(255, 255, 255, 0.04);
      border: 1px solid var(--card-border);
      color: #fff;
      padding: 10px 13px;
      border-radius: 12px;
      width: 100%;
      margin-bottom: 12px;
      font-size: 0.9rem;
      outline: none;
      transition: border-color 0.2s, background 0.2s;
    }
    input:focus, select:focus, textarea:focus {
      border-color: var(--primary-accent);
      background: rgba(255, 255, 255, 0.06);
    }
    select option { background: #18181f; color: #fff; }

    .btn-sm {
      background: rgba(255, 255, 255, 0.06);
      color: var(--text-light);
      border: 1px solid var(--card-border);
      padding: 6px 12px;
      border-radius: 999px;
      cursor: pointer;
      font-size: 0.78rem;
      font-weight: 600;
      transition: all 0.2s;
    }
    .btn-sm:hover { background: var(--primary-accent); color: #111; border-color: transparent; }

    /* PRINT NOTA TEPAT 1 HALAMAN */
    #receipt-print { display: none; }
    @media print {
      @page { margin: 5mm; size: auto; }
      html, body {
        background: #fff !important;
        color: #000 !important;
        margin: 0 !important;
        padding: 0 !important;
        height: auto !important;
      }
      header, .container, .modal-backdrop { display: none !important; }
      #receipt-print {
        display: block !important;
        position: static !important;
        width: 100%;
        max-width: 300px;
        margin: 0 auto;
        padding: 8px;
        font-family: monospace;
        color: #000;
        background: #fff;
      }
    }
  </style>
</head>
<body>

  <header>
    <a href="{{ route('home') }}" class="brand-logo-container">
      <img src="{{ asset('assets/logo-icon.jpg') }}" alt="Moro Jodho" class="brand-logo-img">
      <div class="brand-title">
        <h1>Moro Jodho</h1>
      </div>
    </a>
    <nav>
      <button onclick="switchRole('customer')" id="btn-customer" class="active"><i class="fa-solid fa-store"></i> Katalog</button>
      <button onclick="switchRole('kasir')" id="btn-kasir"><i class="fa-solid fa-cash-register"></i> Kasir</button>
      <button onclick="logout()" id="btn-logout" class="hidden" style="background: rgba(248, 113, 113, 0.16); color: var(--danger); border-color: rgba(248, 113, 113, 0.35);"><i class="fa-solid fa-right-from-bracket"></i> Keluar</button>
    </nav>
  </header>

  <div class="container">

    <!-- FORM MASUK KASIR -->
    <div id="section-login" class="card hidden" style="max-width: 400px; margin: 40px auto;">
      <h2><i class="fa-solid fa-lock"></i> Masuk Kasir</h2>
      <form onsubmit="handleLogin(event)">
        <label style="font-size: 0.8rem; color: var(--text-muted); display:block; margin-bottom:5px;">Nama Kasir</label>
        <input type="text" id="login-username" placeholder="Nama Anda" required>
        <label style="font-size: 0.8rem; color: var(--text-muted); display:block; margin-bottom:5px;">Kode Kasir</label>
        <div class="pin-wrapper">
          <input type="password" id="login-password" placeholder="Kode masuk" required>
          <button type="button" class="pin-toggle-btn" onclick="togglePin('login-password', this)" title="Lihat / Sembunyikan">
            <i class="fa-solid fa-eye"></i>
          </button>
        </div>
        <button type="submit" class="btn-add-cart" style="margin-top: 6px; width: 100%; padding: 11px;">Masuk</button>
      </form>
      <p style="font-size: 0.76rem; color: var(--text-muted); margin-top: 12px; text-align: center;">
        <i class="fa-solid fa-circle-check" style="color: var(--success);"></i> Absen hadir tercatat otomatis saat login.
      </p>
    </div>

    <!-- TAMPILAN PELANGGAN -->
    <div id="section-customer">

      <div class="profile-hero-banner">
        <h2>Moro Jodho Tobacco</h2>
        <p>Tembakau Racik &bull; Original &bull; Flavor &bull; Alat Linting</p>
        <div class="profile-meta-tags">
          <a href="https://maps.app.goo.gl/DZRpVj27LzvUehgQ6" target="_blank" class="meta-tag">
            <i class="fa-solid fa-location-dot"></i> Simongan, Semarang
          </a>
          <a href="https://wa.me/6285728040343" target="_blank" class="meta-tag">
            <i class="fa-brands fa-whatsapp"></i> WhatsApp
          </a>
          <span class="meta-tag"><i class="fa-solid fa-clock"></i> 09:00 – 21:00</span>
          <span class="meta-tag"><i class="fa-solid fa-qrcode"></i> Cash &amp; QRIS</span>
        </div>
      </div>

      <div style="display: flex; gap: 22px; flex-wrap: wrap;">

        <div style="flex: 2; min-width: 310px;">
          <div class="card">
            <h2><i class="fa-solid fa-boxes-stacked"></i> Katalog</h2>

            <div class="search-box">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input type="text" id="customer-search" placeholder="Cari produk..." oninput="setSearch('customer', this.value)">
            </div>

            <div class="filter-bar" id="customer-cat-bar">
              <button class="filter-btn active" onclick="filterKategori('customer', 'all', this)">Semua</button>
              <button class="filter-btn" onclick="filterKategori('customer', 'tembakau original', this)">Original</button>
              <button class="filter-btn" onclick="filterKategori('customer', 'tembakau flavor', this)">Flavor</button>
              <button class="filter-btn" onclick="filterKategori('customer', 'tembakau racik rokok', this)">Racik Rokok</button>
              <button class="filter-btn" onclick="filterKategori('customer', 'alat linting', this)">Alat Linting</button>
              <button class="filter-btn" onclick="filterKategori('customer', 'filter', this)">Filter</button>
              <button class="filter-btn" onclick="filterKategori('customer', 'papir', this)">Papir</button>
              <button class="filter-btn" onclick="filterKategori('customer', 'cengkeh', this)">Cengkeh</button>
              <button class="filter-btn" onclick="filterKategori('customer', 'aksesoris', this)">Aksesoris</button>
              <button class="filter-btn" onclick="filterKategori('customer', 'dll', this)">Dll</button>
            </div>

            <div class="filter-bar" id="customer-ons-bar">
              <button class="filter-btn active" onclick="filterOns('customer', 'all', this)">Semua Takaran</button>
              <button class="filter-btn" onclick="filterOns('customer', '1_ons', this)">1 Ons (100g)</button>
              <button class="filter-btn" onclick="filterOns('customer', 'setengah_ons', this)">1/2 Ons (50g)</button>
            </div>

            <div class="product-grid" id="customer-catalog-grid"></div>
            <div class="pagination-bar" id="customer-pagination"></div>
          </div>
        </div>

        <div style="flex: 1; min-width: 280px;">
          <div class="card" style="position: sticky; top: 82px;">
            <h2><i class="fa-solid fa-cart-shopping"></i> Keranjang</h2>
            <div id="wa-cart-list" style="margin-bottom: 14px;"></div>
            <hr style="border: none; border-top: 1px dashed var(--card-border); margin: 12px 0;">
            <p style="font-weight: 700; font-size: 1.05rem; display: flex; justify-content: space-between; margin-bottom: 14px;">
              Total <span id="wa-cart-total" style="color: var(--gold-bright);">Rp 0</span>
            </p>
            <button class="btn-wa-order" onclick="kirimPesananWA()">
              <i class="fa-brands fa-whatsapp"></i> Pesan via WhatsApp
            </button>
          </div>
        </div>

      </div>

      <!-- PETA RASA NUSANTARA (RINGKAS & INTERAKTIF) -->
      <div class="card">
        <h2><i class="fa-solid fa-leaf"></i> Peta Rasa Nusantara</h2>
        <div class="nusantara-chips" id="nusantara-chips">
          <button type="button" class="nusantara-chip active" onclick="selectNusantara('gayo', this)">Gayo</button>
          <button type="button" class="nusantara-chip" onclick="selectNusantara('deli', this)">Deli</button>
          <button type="button" class="nusantara-chip" onclick="selectNusantara('mole', this)">Mole</button>
          <button type="button" class="nusantara-chip" onclick="selectNusantara('vorstenlanden', this)">Vorstenlanden</button>
          <button type="button" class="nusantara-chip" onclick="selectNusantara('temanggung', this)">Temanggung</button>
          <button type="button" class="nusantara-chip" onclick="selectNusantara('madura', this)">Madura</button>
          <button type="button" class="nusantara-chip" onclick="selectNusantara('lombok', this)">Virginia Lombok</button>
          <button type="button" class="nusantara-chip" onclick="selectNusantara('bone', this)">Bone</button>
          <button type="button" class="nusantara-chip" onclick="selectNusantara('baliem', this)">Baliem</button>
        </div>
        <div class="nusantara-detail" id="nusantara-detail">
          <div>
            <h4>Tembakau Gayo</h4>
            <small>Dataran Tinggi Gayo, Aceh</small>
            <p>Aroma rempah pegunungan yang tajam dengan karakter kuat dan mantap.</p>
          </div>
          <div class="flavor-tags">
            <span class="flavor-tag">Bold</span>
            <span class="flavor-tag">Rempah</span>
            <span class="flavor-tag">Pekat</span>
          </div>
        </div>
      </div>

    </div>

    <!-- TAMPILAN KASIR -->
    <div id="section-kasir" class="hidden">

      <div class="filter-bar" id="kasir-nav-tabs" style="margin-bottom: 18px;">
        <button class="filter-btn active" onclick="switchKasirTab('transaksi', this)"><i class="fa-solid fa-cash-register"></i> Transaksi</button>
        <button class="filter-btn" onclick="switchKasirTab('laporan', this)"><i class="fa-solid fa-receipt"></i> Riwayat</button>
        <button class="filter-btn" onclick="switchKasirTab('absensi', this)"><i class="fa-solid fa-clipboard-user"></i> Absensi</button>
      </div>

      <!-- TAB 1: TRANSAKSI KASIR -->
      <div id="kasir-tab-transaksi" class="card">
        <h2><i class="fa-solid fa-cart-plus"></i> Kasir</h2>

        <div class="search-box">
          <i class="fa-solid fa-magnifying-glass"></i>
          <input type="text" id="kasir-search" placeholder="Cari produk..." oninput="setSearch('kasir', this.value)">
        </div>

        <div class="filter-bar" id="kasir-cat-bar">
          <button class="filter-btn active" onclick="filterKategori('kasir', 'all', this)">Semua</button>
          <button class="filter-btn" onclick="filterKategori('kasir', 'tembakau original', this)">Original</button>
          <button class="filter-btn" onclick="filterKategori('kasir', 'tembakau flavor', this)">Flavor</button>
          <button class="filter-btn" onclick="filterKategori('kasir', 'tembakau racik rokok', this)">Racik Rokok</button>
          <button class="filter-btn" onclick="filterKategori('kasir', 'alat linting', this)">Alat Linting</button>
          <button class="filter-btn" onclick="filterKategori('kasir', 'filter', this)">Filter</button>
          <button class="filter-btn" onclick="filterKategori('kasir', 'papir', this)">Papir</button>
          <button class="filter-btn" onclick="filterKategori('kasir', 'cengkeh', this)">Cengkeh</button>
          <button class="filter-btn" onclick="filterKategori('kasir', 'aksesoris', this)">Aksesoris</button>
          <button class="filter-btn" onclick="filterKategori('kasir', 'dll', this)">Dll</button>
        </div>

        <div class="filter-bar" id="kasir-ons-bar">
          <button class="filter-btn active" onclick="filterOns('kasir', 'all', this)">Semua</button>
          <button class="filter-btn" onclick="filterOns('kasir', '1_ons', this)">1 Ons</button>
          <button class="filter-btn" onclick="filterOns('kasir', 'setengah_ons', this)">1/2 Ons</button>
          <button class="filter-btn" onclick="filterOns('kasir', 'custom', this)">Beli Bebas</button>
        </div>

        <div style="display: flex; gap: 22px; flex-wrap: wrap;">
          <div style="flex: 2; min-width: 310px;">
            <div class="product-grid" id="kasir-catalog-grid"></div>
            <div class="pagination-bar" id="kasir-pagination"></div>
          </div>
          <div style="flex: 1; min-width: 290px; background: var(--surface-2); padding: 20px; border-radius: 18px; border: 1px solid var(--card-border); align-self: flex-start; position: sticky; top: 82px;">
            <h3 style="font-size: 1rem; color: var(--gold-bright);">Nota Belanja</h3>
            <div id="cart-pos-items" style="margin: 14px 0;"></div>
            <hr style="margin: 12px 0; border: none; border-top: 1px dashed var(--card-border);">
            <p style="font-weight: 700; font-size: 1.1rem; display: flex; justify-content: space-between; margin-bottom: 12px;">
              Total <span id="cart-pos-total" style="color: var(--gold-bright);">Rp 0</span>
            </p>

            <div class="pay-method-group">
              <button type="button" class="pay-method-btn active" id="pay-btn-cash" onclick="setPaymentMethod('Cash')">
                <i class="fa-solid fa-money-bill-wave"></i> Cash
              </button>
              <button type="button" class="pay-method-btn" id="pay-btn-qris" onclick="setPaymentMethod('QRIS')">
                <i class="fa-solid fa-qrcode"></i> QRIS
              </button>
            </div>

            <div id="cash-input-wrap">
              <label style="font-size: 0.8rem; color: var(--text-muted); display:block; margin-bottom:4px;">Uang Tunai (Rp)</label>
              <input type="text" inputmode="numeric" id="bayar-uang" placeholder="50.000" oninput="formatRibuanInput(this); hitungKembalian();">
              <p style="font-weight: 700; color: var(--danger); margin-bottom: 14px; font-size: 0.98rem;">
                Kembali: <span id="bayar-kembali">Rp 0</span>
              </p>
            </div>

            <div id="qris-info-wrap" class="hidden" style="background:rgba(52, 211, 153, 0.1); border:1px solid rgba(52, 211, 153, 0.35); border-radius:10px; padding:9px 12px; margin-bottom:14px; font-size:0.8rem; color:var(--success);">
              <i class="fa-solid fa-circle-check"></i> QRIS pas (Kembali Rp 0)
            </div>

            <button class="btn-add-cart" style="width:100%; padding: 11px;" onclick="prosesTransaksi()">Simpan &amp; Cetak</button>
          </div>
        </div>
      </div>

      <!-- TAB 2: LAPORAN PENJUALAN KASIR (HARI INI) -->
      <div id="kasir-tab-laporan" class="card hidden">
        <h2><i class="fa-solid fa-receipt"></i> Penjualan Hari Ini</h2>
        <div id="kasir-laporan-summary" style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:16px;"></div>
        <div style="overflow-x: auto;">
          <table>
            <thead>
              <tr>
                <th>No. Nota</th>
                <th>Waktu</th>
                <th>Kasir</th>
                <th>Metode</th>
                <th>Item</th>
                <th>Total</th>
                <th>Bayar</th>
                <th>Kembali</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody id="table-kasir-laporan"></tbody>
          </table>
        </div>
      </div>

      <!-- TAB 3: ABSENSI JAM KERJA KASIR + PETA LOKASI -->
      <div id="kasir-tab-absensi" class="card hidden">
        <h2><i class="fa-solid fa-clipboard-user"></i> Absensi Kasir</h2>
        <div style="background:rgba(52, 211, 153, 0.1); border:1px solid rgba(52, 211, 153, 0.35); border-radius:12px; padding:10px 14px; margin-bottom:16px; font-size:0.82rem; color:var(--success);">
          <i class="fa-solid fa-circle-check"></i> Absen masuk tercatat otomatis saat login. Isi form di bawah hanya untuk izin atau update lokasi.
        </div>
        <form onsubmit="simpanAbsensi(event)" style="margin-bottom: 22px;">
          <div style="display: flex; gap: 12px; flex-wrap: wrap;">
            <select id="absen-shift" required style="flex: 1;">
              <option value="Shift 1 (09:00 - 12:00)">Shift 1 (09:00 - 12:00)</option>
              <option value="Shift 2 (12:00 - 21:00)">Shift 2 (12:00 - 21:00)</option>
              <option value="Full Day / Lembur (09:00 - 21:00)">Full Day (09:00 - 21:00)</option>
            </select>
            <select id="absen-status" required style="flex: 1;">
              <option value="Hadir">Hadir</option>
              <option value="Izin">Izin</option>
              <option value="Sakit">Sakit</option>
            </select>
          </div>

          <div class="gps-box">
            <div>
              <i class="fa-solid fa-location-crosshairs" style="color: var(--primary-accent);"></i>
              <span id="gps-status-text">Lokasi belum dicek.</span>
            </div>
            <button type="button" class="btn-sm" onclick="ambilLokasiPeta()"><i class="fa-solid fa-location-dot"></i> Cek Lokasi</button>
          </div>

          <iframe id="kasir-gps-map" class="gps-map-preview hidden" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

          <input type="text" id="absen-catatan" placeholder="Catatan (Opsional)">
          <button type="submit" class="btn-add-cart" style="width: 100%; padding: 11px;">Simpan Absensi</button>
        </form>

        <h3 style="font-size: 0.95rem; color: var(--gold-bright); margin-bottom: 10px;">Riwayat Absensi</h3>
        <div style="overflow-x: auto;">
          <table>
            <thead>
              <tr>
                <th>Waktu</th>
                <th>Kasir</th>
                <th>Shift</th>
                <th>Status</th>
                <th>Lokasi</th>
                <th>Catatan</th>
              </tr>
            </thead>
            <tbody id="table-kasir-absensi"></tbody>
          </table>
        </div>
      </div>

    </div>

  </div>

  <!-- MODAL BELI BEBAS / ECERAN (NOMINAL UANG / GRAM) -->
  <div id="modal-custom-eceran" class="modal-backdrop hidden">
    <div class="modal-box">
      <div class="modal-header">
        <h3><i class="fa-solid fa-scale-balanced"></i> Beli Bebas</h3>
        <button class="modal-close" onclick="closeCustomModal()">&times;</button>
      </div>
      <form onsubmit="submitCustomEceran(event)">
        <input type="hidden" id="custom-prod-id">
        <p id="custom-prod-info" style="font-weight:700; color:#fff; margin-bottom:12px;"></p>

        <label style="font-size:0.8rem; color:var(--text-muted); display:block; margin-bottom:4px;">Nominal (Rp)</label>
        <input type="text" inputmode="numeric" id="custom-harga-input" placeholder="15.000" required oninput="formatRibuanInput(this); hitungGramDariNominal();">

        <label style="font-size:0.8rem; color:var(--text-muted); display:block; margin-bottom:4px;">Berat (gram)</label>
        <input type="number" id="custom-gram-input" min="1" required>
        <p id="custom-stok-hint" style="font-size:0.78rem; color:var(--text-muted); margin-bottom:14px;"></p>

        <button type="submit" class="btn-add-cart" style="width:100%; padding: 11px;">Tambah ke Nota</button>
      </form>
    </div>
  </div>

  <!-- MODAL EDIT RIWAYAT PENJUALAN (KASIR) -->
  <div id="modal-edit-kasir-penjualan" class="modal-backdrop hidden">
    <div class="modal-box" style="max-width:540px; max-height:90vh; overflow-y:auto;">
      <div class="modal-header">
        <h3><i class="fa-solid fa-pen-to-square"></i> Edit Penjualan</h3>
        <button class="modal-close" onclick="closeEditKasirPenjualan()">&times;</button>
      </div>
      <form onsubmit="submitEditKasirPenjualan(event)">
        <input type="hidden" id="kasir-edit-trx-id">
        <p id="kasir-edit-trx-kode" style="font-weight:700; color:#fff; margin-bottom:12px;"></p>
        <label style="font-size:0.8rem; color:var(--text-muted); display:block; margin-bottom:4px;">Metode</label>
        <select id="kasir-edit-trx-metode" onchange="toggleKasirEditBayar()">
          <option value="Cash">Cash</option>
          <option value="QRIS">QRIS</option>
        </select>
        <label style="font-size:0.8rem; color:var(--text-muted); display:block; margin-bottom:4px;">Item</label>
        <div id="kasir-edit-trx-items" style="margin-bottom:12px;"></div>
        <p style="font-weight:bold; margin-bottom:10px;">Total: <span id="kasir-edit-trx-total" style="color:var(--gold-bright);">Rp 0</span></p>
        <div id="kasir-edit-trx-bayar-wrap">
          <label style="font-size:0.8rem; color:var(--text-muted); display:block; margin-bottom:4px;">Bayar (Rp)</label>
          <input type="text" inputmode="numeric" id="kasir-edit-trx-bayar" oninput="formatRibuanInput(this)">
        </div>
        <button type="submit" class="btn-add-cart" style="width:100%; padding: 11px;">Simpan</button>
      </form>
    </div>
  </div>

  <!-- TEMPLATE NOTA PRINT -->
  <div id="receipt-print">
    <div style="text-align: center; margin-bottom: 8px;">
      <h3>MORO JODHO TOBACCO</h3>
      <p style="font-size: 10px;">Jl. Simongan, Semarang Barat</p>
      <p style="font-size: 10px;">WA: +62 857-2804-0343</p>
      <p>================================</p>
    </div>
    <div style="font-size: 11px;">
      <p>NO: <span id="print-id"></span></p>
      <p>WAKTU: <span id="print-waktu"></span></p>
      <p>KASIR: <b id="print-kasir"></b></p>
      <p>METODE: <b id="print-metode"></b></p>
    </div>
    <p>================================</p>
    <div id="print-items" style="font-size: 11px;"></div>
    <p>================================</p>
    <div style="font-size: 11px;">
      <p style="display: flex; justify-content: space-between;"><span>TOTAL:</span> <span id="print-total"></span></p>
      <p style="display: flex; justify-content: space-between;"><span>BAYAR:</span> <span id="print-bayar"></span></p>
      <p style="display: flex; justify-content: space-between;"><span>KEMBALI:</span> <span id="print-kembali"></span></p>
    </div>
    <p style="text-align: center; margin-top: 10px; font-size: 10px;">
      Matur Nuwun Sampun Belanja!
    </p>
  </div>

  <script>
    const NUSANTARA_DATA = {
      gayo: { nama: 'Tembakau Gayo', asal: 'Dataran Tinggi Gayo, Aceh', desc: 'Aroma rempah pegunungan yang tajam dengan karakter kuat dan mantap.', tags: ['Bold', 'Rempah', 'Pekat'] },
      deli: { nama: 'Tembakau Deli', asal: 'Deli Serdang, Sumatra Utara', desc: 'Daun tipis, elastis, berwarna cokelat cerah untuk pembalut cerutu.', tags: ['Elastis', 'Cerah', 'Halus'] },
      mole: { nama: 'Tembakau Mole', asal: 'Sumedang & Garut, Jawa Barat', desc: 'Tekstur lembut dengan rasa manis legit beraroma madu atau karamel.', tags: ['Manis', 'Lembut', 'Harum'] },
      vorstenlanden: { nama: 'Tembakau Vorstenlanden', asal: 'Klaten & Boyolali, Jawa Tengah', desc: 'Aroma sedap, gurih, dan halus untuk lintingan harian.', tags: ['Gurih', 'Halus', 'Seimbang'] },
      temanggung: { nama: 'Temanggung & Srinthil', asal: 'Lereng Sumbing & Sindoro', desc: 'Nikotin tinggi dengan aroma pekat khas dan rasa gurih legendaris.', tags: ['Nikotin Tinggi', 'Pekat', 'Gurih'] },
      madura: { nama: 'Madura & Besuki', asal: 'Pamekasan, Sumenep & Jember', desc: 'Harum menyengat, daya bakar baik, dan rasa gurih manis hangat.', tags: ['Hangat', 'Harum', 'Gurih'] },
      lombok: { nama: 'Virginia Lombok', asal: 'Lombok, NTB', desc: 'Kuning keemasan hasil oven, rasa ringan manis alami.', tags: ['Ringan', 'Manis Alami', 'Rata'] },
      bone: { nama: 'Bone / Soppeng', asal: 'Sulawesi Selatan', desc: 'Aroma kayu manis alami dengan rasa hangat dan pulen.', tags: ['Kayu Manis', 'Hangat', 'Pulen'] },
      baliem: { nama: 'Lembah Baliem', asal: 'Pegunungan Tengah, Papua', desc: 'Olahan tradisional alami tanpa tambahan, berkarakter earthy.', tags: ['Earthy', 'Alami', 'Murni'] },
    };

    function selectNusantara(key, btnEl) {
      const item = NUSANTARA_DATA[key];
      if (!item) return;
      document.querySelectorAll('#nusantara-chips .nusantara-chip').forEach(b => b.classList.remove('active'));
      if (btnEl) btnEl.classList.add('active');
      document.getElementById('nusantara-detail').innerHTML = `
        <div>
          <h4>${item.nama}</h4>
          <small>${item.asal}</small>
          <p>${item.desc}</p>
        </div>
        <div class="flavor-tags">${item.tags.map(t => `<span class="flavor-tag">${t}</span>`).join('')}</div>
      `;
    }

    const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const DEFAULT_IMG = @json(asset('assets/logo-icon.jpg'));
    const TOBACCO_CATS = ['tembakau original', 'tembakau flavor', 'tembakau racik rokok', 'tembako olahan', 'original', 'racik'];
    const CAT_ALIAS = {
      'original': 'tembakau original',
      'tembako olahan': 'tembakau flavor',
      'racik': 'tembakau racik rokok',
      'alat': 'alat linting',
      'filter rokok': 'filter',
    };
    const ITEMS_PER_PAGE = 9;

    let db = { produk: [], absensi: [], penjualan: [], pembelian: [] };
    let filters = {
      customer: { cat: 'all', ons: 'all', q: '', page: 1 },
      kasir: { cat: 'all', ons: 'all', q: '', page: 1 },
    };
    let waCart = [];
    let posCart = [];
    let paymentMethod = 'Cash';
    let currentUser = @json($currentUser);
    let gpsCoords = { latitude: null, longitude: null, akurasi: null };

    function isTobacco(kat) {
      return TOBACCO_CATS.includes((kat || '').toLowerCase());
    }

    function imgSrc(path) {
      if (!path) return DEFAULT_IMG;
      if (path.startsWith('http://') || path.startsWith('https://') || path.startsWith('/')) return path;
      return '/' + path;
    }

    function formatRibuanInput(el) {
      const digits = (el.value || '').replace(/\D/g, '');
      el.value = digits ? Number(digits).toLocaleString('id-ID') : '';
    }

    function parseAngka(val) {
      return Number(String(val || '').replace(/\D/g, '')) || 0;
    }

    function togglePin(inputId, btn) {
      const input = document.getElementById(inputId);
      const icon = btn.querySelector('i');
      if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
      } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
      }
    }

    async function apiRequest(url, options = {}) {
      const headers = {
        'Accept': 'application/json',
        ...(options.body ? { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN } : {}),
        ...(options.headers || {}),
      };
      const res = await fetch(url, { ...options, headers });
      const data = await res.json().catch(() => ({}));
      if (!res.ok) throw new Error(data.message || 'Terjadi kendala, silakan coba lagi.');
      return data;
    }

    async function loadData() {
      try {
        db = await apiRequest('/pos-api/all');
        renderCatalog('customer');
        if (currentUser && currentUser.role === 'kasir') {
          renderCatalog('kasir');
          renderKasirLaporan();
          renderKasirAbsensi();
        }
      } catch (e) {
        console.error(e);
      }
    }

    function formatRupiah(n) {
      return 'Rp ' + Number(n).toLocaleString('id-ID');
    }

    function setSearch(scope, query) {
      filters[scope].q = (query || '').trim().toLowerCase();
      filters[scope].page = 1;
      renderCatalog(scope);
    }

    function filterKategori(scope, kat, btnEl) {
      filters[scope].cat = kat;
      filters[scope].page = 1;
      document.querySelectorAll(`#${scope}-cat-bar .filter-btn`).forEach(b => b.classList.remove('active'));
      if (btnEl) btnEl.classList.add('active');
      renderCatalog(scope);
    }

    function filterOns(scope, ons, btnEl) {
      filters[scope].ons = ons;
      filters[scope].page = 1;
      document.querySelectorAll(`#${scope}-ons-bar .filter-btn`).forEach(b => b.classList.remove('active'));
      if (btnEl) btnEl.classList.add('active');
      renderCatalog(scope);
    }

    function goToPage(scope, page) {
      filters[scope].page = page;
      renderCatalog(scope);
    }

    function switchKasirTab(tab, btnEl) {
      document.querySelectorAll('#kasir-nav-tabs .filter-btn').forEach(btn => btn.classList.remove('active'));
      if (btnEl) btnEl.classList.add('active');
      document.getElementById('kasir-tab-transaksi').classList.toggle('hidden', tab !== 'transaksi');
      document.getElementById('kasir-tab-laporan').classList.toggle('hidden', tab !== 'laporan');
      document.getElementById('kasir-tab-absensi').classList.toggle('hidden', tab !== 'absensi');
      if (tab === 'laporan') renderKasirLaporan();
      if (tab === 'absensi') {
        renderKasirAbsensi();
        ambilLokasiPeta();
      }
    }

    function renderCatalog(scope) {
      const container = document.getElementById(scope === 'customer' ? 'customer-catalog-grid' : 'kasir-catalog-grid');
      const pagEl = document.getElementById(scope === 'customer' ? 'customer-pagination' : 'kasir-pagination');
      const { cat, ons, q, page } = filters[scope];

      const filtered = db.produk.filter(p => {
        const normCat = CAT_ALIAS[p.kategori.toLowerCase()] || p.kategori.toLowerCase();
        if (cat !== 'all' && normCat !== cat.toLowerCase()) return false;
        if (ons !== 'all' && !isTobacco(p.kategori)) return false;
        if (q && !p.nama.toLowerCase().includes(q) && !p.kategori.toLowerCase().includes(q)) return false;
        return true;
      });

      const totalPages = Math.max(1, Math.ceil(filtered.length / ITEMS_PER_PAGE));
      const safePage = Math.min(Math.max(1, page), totalPages);
      filters[scope].page = safePage;
      const startIdx = (safePage - 1) * ITEMS_PER_PAGE;
      const pageItems = filtered.slice(startIdx, startIdx + ITEMS_PER_PAGE);

      const addFn = scope === 'customer' ? 'addToWACart' : 'addToPOSCart';

      container.innerHTML = pageItems.map(p => {
        const tobacco = isTobacco(p.kategori);
        const halfPrice = p.harga_setengah_ons ?? Math.round(p.harga_jual / 2);
        const isHabis = Number(p.stok) <= 0;
        const disabledAttr = isHabis ? 'disabled' : '';

        let priceHtml = `<div class="product-price">${formatRupiah(p.harga_jual)} / ${p.satuan}</div>`;
        let buttonsHtml = `<button class="btn-add-cart" ${disabledAttr} onclick="${addFn}(${p.id}, 'satuan')">${isHabis ? 'Stok Habis' : '+ Tambah'}</button>`;

        if (tobacco) {
          if (ons === '1_ons') {
            priceHtml = `<div class="product-price">${formatRupiah(p.harga_jual)} <span class="product-subprice">Takaran 1 Ons (100 gram)</span></div>`;
            buttonsHtml = `<button class="btn-add-cart" ${disabledAttr} onclick="${addFn}(${p.id}, '1_ons')">+ 1 Ons (100g)</button>`;
          } else if (ons === 'setengah_ons') {
            priceHtml = `<div class="product-price">${formatRupiah(halfPrice)} <span class="product-subprice">Takaran 1/2 Ons (50 gram)</span></div>`;
            buttonsHtml = `<button class="btn-add-cart" ${disabledAttr} onclick="${addFn}(${p.id}, 'setengah_ons')">+ 1/2 Ons (50g)</button>`;
          } else if (ons === 'custom' && scope === 'kasir') {
            priceHtml = `<div class="product-price">${formatRupiah(p.harga_jual)} / 1 Ons <span class="product-subprice">Input nominal bebas</span></div>`;
            buttonsHtml = `<button class="btn-add-custom" style="margin-top:0;" ${disabledAttr} onclick="openCustomModal(${p.id})">+ Beli Bebas (Rp / gram)</button>`;
          } else {
            priceHtml = `
              <div class="product-price">
                ${formatRupiah(p.harga_jual)} / 1 Ons
                <span class="product-subprice">1/2 Ons (50g): ${formatRupiah(halfPrice)}</span>
              </div>`;
            buttonsHtml = `
              <div class="btn-row">
                <button class="btn-add-cart" ${disabledAttr} onclick="${addFn}(${p.id}, '1_ons')">+ 1 Ons</button>
                <button class="btn-add-half" ${disabledAttr} onclick="${addFn}(${p.id}, 'setengah_ons')">+ 1/2 Ons</button>
              </div>
              ${scope === 'kasir' ? `<button class="btn-add-custom" ${disabledAttr} onclick="openCustomModal(${p.id})">+ Beli Bebas (Rp)</button>` : ''}`;
          }
        }

        const stokHtml = isHabis
          ? `<div class="product-stock stock-empty">&bull; Habis</div>`
          : `<div class="product-stock stock-ok">&bull; Stok ${Number(p.stok).toLocaleString('id-ID')} ${p.satuan}</div>`;

        return `
          <div class="product-card">
            <div class="product-img-wrapper">
              <span class="unit-badge">${tobacco ? 'gram / ons' : p.satuan}</span>
              <img src="${imgSrc(p.gambar)}" alt="${p.nama}" class="product-img" onerror="this.src='${DEFAULT_IMG}'">
            </div>
            <div class="product-details">
              <div>
                <div class="product-category">${p.kategori}</div>
                <div class="product-title">${p.nama}</div>
                ${priceHtml}
                ${stokHtml}
              </div>
              <div>${buttonsHtml}</div>
            </div>
          </div>
        `;
      }).join('') || '<p style="color:var(--text-muted);">Barang yang dicari tidak ditemukan.</p>';

      if (totalPages <= 1) {
        pagEl.innerHTML = '';
      } else {
        let btns = `<button class="page-btn" ${safePage <= 1 ? 'disabled' : ''} onclick="goToPage('${scope}', ${safePage - 1})">&laquo; Sebelumnya</button>`;
        for (let i = 1; i <= totalPages; i++) {
          btns += `<button class="page-btn ${i === safePage ? 'active' : ''}" onclick="goToPage('${scope}', ${i})">${i}</button>`;
        }
        btns += `<button class="page-btn" ${safePage >= totalPages ? 'disabled' : ''} onclick="goToPage('${scope}', ${safePage + 1})">Berikutnya &raquo;</button>`;
        pagEl.innerHTML = btns;
      }
    }

    function buildCartItem(p, takaran) {
      if (takaran === '1_ons') {
        return { id: p.id, nama: p.nama, takaran: '1_ons', satuanLabel: '1 Ons (100g)', harga: p.harga_jual, qty: 1 };
      }
      if (takaran === 'setengah_ons') {
        const half = p.harga_setengah_ons ?? Math.round(p.harga_jual / 2);
        return { id: p.id, nama: p.nama, takaran: 'setengah_ons', satuanLabel: '1/2 Ons (50g)', harga: half, qty: 1 };
      }
      return { id: p.id, nama: p.nama, takaran: 'satuan', satuanLabel: p.satuan, harga: p.harga_jual, qty: 1 };
    }

    function addToWACart(id, takaran) {
      const p = db.produk.find(prod => prod.id == id);
      if (!p || p.stok <= 0) return;
      const existing = waCart.find(i => i.id == id && i.takaran === takaran);
      if (existing) existing.qty++;
      else waCart.push(buildCartItem(p, takaran));
      renderWACart();
    }

    function renderWACart() {
      const container = document.getElementById('wa-cart-list');
      let total = 0;
      container.innerHTML = waCart.map((i, idx) => {
        const sub = i.harga * i.qty;
        total += sub;
        return `
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px; font-size:0.85rem;">
            <div>
              <b>${i.nama}</b><br>
              <span style="color:var(--text-muted);">${i.qty} x ${i.satuanLabel} (${formatRupiah(i.harga)})</span>
            </div>
            <button style="background:var(--danger); color:#fff; border:none; padding:4px 8px; border-radius:4px; cursor:pointer;" onclick="waCart.splice(${idx},1); renderWACart();">x</button>
          </div>
        `;
      }).join('') || '<p style="color:var(--text-muted); font-size:0.85rem;">Keranjang belanja kosong.</p>';

      document.getElementById('wa-cart-total').innerText = formatRupiah(total);
    }

    function kirimPesananWA() {
      if (waCart.length === 0) return alert('Silakan pilih barang terlebih dahulu!');
      const noWA = "6285728040343";
      let pesan = "Halo Moro Jodho Tobacco, saya ingin memesan:\n\n";
      let total = 0;
      waCart.forEach((item, i) => {
        const sub = item.harga * item.qty;
        total += sub;
        pesan += `${i + 1}. ${item.nama} (${item.qty} x ${item.satuanLabel}) = ${formatRupiah(sub)}\n`;
      });
      pesan += `\n*Total Perkiraan: ${formatRupiah(total)}*\n\nMohon info ketersediaannya, terima kasih!`;
      window.open(`https://wa.me/${noWA}?text=${encodeURIComponent(pesan)}`, '_blank');
    }

    function switchRole(role) {
      if (role === 'customer') return renderRole('customer');
      if (currentUser && currentUser.role === 'kasir') return renderRole('kasir');

      document.getElementById('section-customer').classList.add('hidden');
      document.getElementById('section-kasir').classList.add('hidden');
      document.getElementById('section-login').classList.remove('hidden');
      ambilLokasiPeta();
    }

    async function handleLogin(e) {
      e.preventDefault();
      try {
        const res = await apiRequest('/pos-api/login', {
          method: 'POST',
          body: JSON.stringify({
            username: document.getElementById('login-username').value,
            password: document.getElementById('login-password').value,
            role: 'kasir',
            latitude: gpsCoords.latitude,
            longitude: gpsCoords.longitude,
            akurasi: gpsCoords.akurasi,
          }),
        });
        currentUser = res.user;
        document.getElementById('login-password').value = '';
        await loadData();
        renderRole('kasir');
      } catch (err) {
        alert(err.message);
      }
    }

    async function logout() {
      try {
        await apiRequest('/pos-api/logout', { method: 'POST', body: JSON.stringify({}) });
      } catch (e) {}
      currentUser = null;
      switchRole('customer');
    }

    function renderRole(role) {
      document.getElementById('section-login').classList.add('hidden');
      document.getElementById('section-customer').classList.toggle('hidden', role !== 'customer');
      document.getElementById('section-kasir').classList.toggle('hidden', role !== 'kasir');

      document.getElementById('btn-customer').classList.toggle('active', role === 'customer');
      document.getElementById('btn-kasir').classList.toggle('active', role === 'kasir');
      document.getElementById('btn-logout').classList.toggle('hidden', role === 'customer');

      if (role === 'kasir') {
        renderCatalog('kasir');
        renderKasirLaporan();
        renderKasirAbsensi();
      }
    }

    function addToPOSCart(id, takaran) {
      const p = db.produk.find(prod => prod.id == id);
      if (!p || p.stok <= 0) return;
      const existing = posCart.find(i => i.id == id && i.takaran === takaran);
      if (existing) existing.qty++;
      else posCart.push(buildCartItem(p, takaran));
      renderPOSCart();
    }

    function openCustomModal(id) {
      const p = db.produk.find(prod => prod.id == id);
      if (!p) return;
      document.getElementById('custom-prod-id').value = p.id;
      document.getElementById('custom-prod-info').innerText = `${p.nama} (${formatRupiah(p.harga_jual)} / 100 gram)`;
      document.getElementById('custom-stok-hint').innerText = `Stok tersedia saat ini: ${p.stok} ${p.satuan}`;
      document.getElementById('custom-harga-input').value = '';
      document.getElementById('custom-gram-input').value = '';
      document.getElementById('modal-custom-eceran').classList.remove('hidden');
    }

    function closeCustomModal() {
      document.getElementById('modal-custom-eceran').classList.add('hidden');
    }

    function hitungGramDariNominal() {
      const id = document.getElementById('custom-prod-id').value;
      const p = db.produk.find(prod => prod.id == id);
      if (!p || p.harga_jual <= 0) return;
      const nominal = parseAngka(document.getElementById('custom-harga-input').value);
      const gram = Math.max(1, Math.round((nominal / p.harga_jual) * 100));
      document.getElementById('custom-gram-input').value = nominal > 0 ? gram : '';
    }

    function submitCustomEceran(e) {
      e.preventDefault();
      const id = document.getElementById('custom-prod-id').value;
      const p = db.produk.find(prod => prod.id == id);
      if (!p) return;
      const nominal = parseAngka(document.getElementById('custom-harga-input').value);
      const gram = Number(document.getElementById('custom-gram-input').value) || 0;
      if (nominal < 100 || gram < 1) return alert('Masukkan nominal uang dan berat gram yang sesuai!');
      if (gram > p.stok) return alert(`Stok tidak mencukupi (sisa ${p.stok} ${p.satuan}).`);

      posCart.push({
        id: p.id,
        nama: p.nama,
        takaran: 'custom',
        satuanLabel: `${gram} gram (Eceran)`,
        harga: nominal,
        custom_gram: gram,
        custom_harga: nominal,
        qty: 1,
      });
      closeCustomModal();
      renderPOSCart();
    }

    function setPaymentMethod(method) {
      paymentMethod = method;
      document.getElementById('pay-btn-cash').classList.toggle('active', method === 'Cash');
      document.getElementById('pay-btn-qris').classList.toggle('active', method === 'QRIS');
      document.getElementById('cash-input-wrap').classList.toggle('hidden', method !== 'Cash');
      document.getElementById('qris-info-wrap').classList.toggle('hidden', method !== 'QRIS');
    }

    function renderPOSCart() {
      const container = document.getElementById('cart-pos-items');
      let total = 0;
      container.innerHTML = posCart.map((i, idx) => {
        const sub = i.harga * i.qty;
        total += sub;
        return `
          <div style="display:flex; justify-content:space-between; align-items:center; font-size:0.85rem; margin-bottom:6px;">
            <span>${i.nama} (${i.qty} x ${i.satuanLabel})</span>
            <span>
              ${formatRupiah(sub)}
              <button style="background:var(--danger); color:#fff; border:none; padding:2px 6px; border-radius:4px; cursor:pointer; margin-left:6px;" onclick="posCart.splice(${idx},1); renderPOSCart();">x</button>
            </span>
          </div>
        `;
      }).join('') || '<p style="color:var(--text-muted); font-size:0.85rem;">Belum ada barang dipilih.</p>';
      document.getElementById('cart-pos-total').innerText = formatRupiah(total);
      hitungKembalian();
    }

    function hitungKembalian() {
      const total = posCart.reduce((a, i) => a + (i.harga * i.qty), 0);
      const bayar = parseAngka(document.getElementById('bayar-uang').value);
      document.getElementById('bayar-kembali').innerText = formatRupiah(bayar > total ? bayar - total : 0);
    }

    async function prosesTransaksi() {
      const total = posCart.reduce((a, i) => a + (i.harga * i.qty), 0);
      const bayar = paymentMethod === 'QRIS' ? total : parseAngka(document.getElementById('bayar-uang').value);
      if (posCart.length === 0) return alert('Keranjang Kasir masih kosong!');
      if (paymentMethod === 'Cash' && bayar < total) return alert('Uang tunai pembeli kurang!');

      try {
        const res = await apiRequest('/pos-api/penjualan', {
          method: 'POST',
          body: JSON.stringify({
            items: posCart.map(i => ({
              id: i.id,
              qty: i.qty,
              takaran: i.takaran,
              ...(i.takaran === 'custom' ? { custom_gram: i.custom_gram, custom_harga: i.custom_harga } : {}),
            })),
            metode_pembayaran: paymentMethod,
            bayar: bayar,
          }),
        });

        cetakStruk(res.transaksi);
        posCart = [];
        document.getElementById('bayar-uang').value = '';
        renderPOSCart();
        await loadData();
      } catch (err) {
        alert(err.message);
      }
    }

    function toJakartaDateString(isoStr) {
      if (!isoStr) return '';
      return new Date(isoStr).toLocaleDateString('en-CA', { timeZone: 'Asia/Jakarta' });
    }

    function renderKasirLaporan() {
      const todayJkt = new Date().toLocaleDateString('en-CA', { timeZone: 'Asia/Jakarta' });
      const kasirName = currentUser ? currentUser.username : '';
      const todaySales = db.penjualan.filter(t => toJakartaDateString(t.created_at) === todayJkt);
      const kasirSales = kasirName ? todaySales.filter(t => t.kasir === kasirName) : todaySales;

      const totalOmset = todaySales.reduce((acc, t) => acc + Number(t.total || 0), 0);
      const totalCash = todaySales.filter(t => (t.metode_pembayaran || 'Cash') === 'Cash').reduce((acc, t) => acc + Number(t.total || 0), 0);
      const totalQris = todaySales.filter(t => t.metode_pembayaran === 'QRIS').reduce((acc, t) => acc + Number(t.total || 0), 0);
      const kasirOmset = kasirSales.reduce((acc, t) => acc + Number(t.total || 0), 0);

      document.getElementById('kasir-laporan-summary').innerHTML = `
        <div style="flex:1; min-width:210px; background:#202020; border:1px solid var(--card-border); border-left:4px solid var(--success); border-radius:10px; padding:14px;">
          <small style="color:var(--text-muted); display:block;">Total Penjualan Hari Ini (${todayJkt} · Buka - Tutup)</small>
          <b style="font-size:1.25rem; color:var(--success);">${formatRupiah(totalOmset)}</b>
          <span style="display:block; font-size:0.8rem; color:var(--text-muted);">${todaySales.length} transaksi (lanjutan dari shift awal) · Cash: ${formatRupiah(totalCash)} | QRIS: ${formatRupiah(totalQris)}</span>
        </div>
        <div style="flex:1; min-width:180px; background:#202020; border:1px solid var(--card-border); border-left:4px solid var(--primary-accent); border-radius:10px; padding:14px;">
          <small style="color:var(--text-muted); display:block;">Kasir Aktif: ${kasirName || '-'}</small>
          <b style="font-size:1.1rem; color:#fff;">${formatRupiah(kasirOmset)}</b>
          <span style="display:block; font-size:0.8rem; color:var(--primary-accent);">${kasirSales.length} transaksi oleh Anda</span>
        </div>
      `;

      const tbody = document.getElementById('table-kasir-laporan');
      tbody.innerHTML = todaySales.map((t) => {
        const idx = db.penjualan.indexOf(t);
        const itemsHtml = (t.items || []).map(i => `${i.nama} (${i.qty} x ${i.satuan})`).join(', ');
        return `
          <tr>
            <td><b>${t.kode_transaksi}</b></td>
            <td>${t.waktu}</td>
            <td>${t.kasir}</td>
            <td><b>${t.metode_pembayaran || 'Cash'}</b></td>
            <td>${itemsHtml}</td>
            <td><b>${formatRupiah(t.total)}</b></td>
            <td>${formatRupiah(t.bayar)}</td>
            <td>${formatRupiah(t.kembali)}</td>
            <td style="white-space:nowrap;">
              <button class="btn-sm" onclick="cetakStrukDariRiwayat(${idx})"><i class="fa-solid fa-print"></i> Cetak</button>
              <button class="btn-sm" style="background:var(--primary-accent); color:#000; font-weight:700; margin-left:4px;" onclick="openEditKasirPenjualan(${t.id})"><i class="fa-solid fa-pen"></i> Edit</button>
            </td>
          </tr>
        `;
      }).join('') || '<tr><td colspan="9" style="text-align:center; color:var(--text-muted);">Belum ada transaksi penjualan hari ini.</td></tr>';
    }

    function renderKasirAbsensi() {
      const tbody = document.getElementById('table-kasir-absensi');
      tbody.innerHTML = db.absensi.map(a => {
        const locText = (a.latitude && a.longitude)
          ? `Akurasi ±${a.akurasi ?? '-'} m<br><a href="https://maps.google.com/?q=${a.latitude},${a.longitude}" target="_blank" style="color:var(--primary-accent);">Buka Peta</a>`
          : 'Lokasi belum diambil';
        return `
          <tr>
            <td>${a.waktu}</td>
            <td><b>${a.karyawan}</b></td>
            <td>${a.shift}</td>
            <td>${a.status}</td>
            <td>${locText}</td>
            <td>${a.catatan || '-'}</td>
          </tr>
        `;
      }).join('') || '<tr><td colspan="6" style="text-align:center; color:var(--text-muted);">Belum ada catatan absensi.</td></tr>';
    }

    function ambilLokasiPeta() {
      const statusEl = document.getElementById('gps-status-text');
      const mapFrame = document.getElementById('kasir-gps-map');
      if (!navigator.geolocation) {
        statusEl.innerText = 'Perangkat ini tidak mendukung deteksi lokasi.';
        return;
      }
      statusEl.innerText = 'Sedang mencari titik lokasi Anda...';
      navigator.geolocation.getCurrentPosition(
        (pos) => {
          gpsCoords.latitude = Number(pos.coords.latitude.toFixed(7));
          gpsCoords.longitude = Number(pos.coords.longitude.toFixed(7));
          gpsCoords.akurasi = Math.round(pos.coords.accuracy);
          statusEl.innerHTML = `<span style="color:var(--success);">Lokasi ditemukan!</span> Akurasi ±${gpsCoords.akurasi} meter`;
          mapFrame.src = `https://maps.google.com/maps?q=${gpsCoords.latitude},${gpsCoords.longitude}&z=16&output=embed`;
          mapFrame.classList.remove('hidden');
        },
        () => {
          statusEl.innerHTML = `<span style="color:var(--danger);">Gagal mengambil lokasi. Pastikan izin lokasi diaktifkan.</span>`;
        },
        { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
      );
    }

    function openEditKasirPenjualan(id) {
      const t = db.penjualan.find(item => item.id == id);
      if (!t) return;
      document.getElementById('kasir-edit-trx-id').value = t.id;
      document.getElementById('kasir-edit-trx-kode').innerText = `Nota: ${t.kode_transaksi}`;
      document.getElementById('kasir-edit-trx-metode').value = t.metode_pembayaran || 'Cash';
      document.getElementById('kasir-edit-trx-bayar').value = t.bayar ? Number(t.bayar).toLocaleString('id-ID') : '';

      document.getElementById('kasir-edit-trx-items').innerHTML = (t.items || []).map((item, idx) => `
        <div style="display:flex; gap:8px; align-items:center; margin-bottom:8px; background:#202020; padding:8px; border-radius:8px; border:1px solid var(--card-border);">
          <div style="flex:2; font-size:0.85rem;"><b>${item.nama}</b><br><small style="color:var(--text-muted);">${item.satuan}</small></div>
          <div style="flex:1;"><small style="color:var(--text-muted);">Qty</small><input type="number" class="kasir-edit-qty" data-idx="${idx}" min="1" value="${item.qty}" oninput="recalcKasirEditTotal()" style="margin-bottom:0;"></div>
          <div style="flex:1.4;"><small style="color:var(--text-muted);">Harga (Rp)</small><input type="text" inputmode="numeric" class="kasir-edit-harga" data-idx="${idx}" value="${Number(item.harga_jual).toLocaleString('id-ID')}" oninput="formatRibuanInput(this); recalcKasirEditTotal();" style="margin-bottom:0;"></div>
        </div>
      `).join('');
      recalcKasirEditTotal();
      toggleKasirEditBayar();
      document.getElementById('modal-edit-kasir-penjualan').classList.remove('hidden');
    }

    function closeEditKasirPenjualan() {
      document.getElementById('modal-edit-kasir-penjualan').classList.add('hidden');
    }

    function toggleKasirEditBayar() {
      const m = document.getElementById('kasir-edit-trx-metode').value;
      document.getElementById('kasir-edit-trx-bayar-wrap').classList.toggle('hidden', m === 'QRIS');
    }

    function recalcKasirEditTotal() {
      const qtys = document.querySelectorAll('.kasir-edit-qty');
      const hargas = document.querySelectorAll('.kasir-edit-harga');
      let total = 0;
      qtys.forEach((qEl, i) => {
        total += (Number(qEl.value) || 0) * parseAngka(hargas[i].value);
      });
      document.getElementById('kasir-edit-trx-total').innerText = formatRupiah(total);
      return total;
    }

    async function submitEditKasirPenjualan(e) {
      e.preventDefault();
      const id = document.getElementById('kasir-edit-trx-id').value;
      const metode = document.getElementById('kasir-edit-trx-metode').value;
      const total = recalcKasirEditTotal();
      const bayar = metode === 'QRIS' ? total : parseAngka(document.getElementById('kasir-edit-trx-bayar').value);
      const qtys = document.querySelectorAll('.kasir-edit-qty');
      const hargas = document.querySelectorAll('.kasir-edit-harga');
      const items = Array.from(qtys).map((qEl, i) => ({
        qty: Number(qEl.value) || 1,
        harga_jual: parseAngka(hargas[i].value),
      }));

      try {
        await apiRequest(`/pos-api/penjualan/${id}`, {
          method: 'POST',
          body: JSON.stringify({
            metode_pembayaran: metode,
            bayar: bayar,
            items: items,
          }),
        });
        closeEditKasirPenjualan();
        alert('Riwayat penjualan berhasil diperbarui!');
        await loadData();
      } catch (err) {
        alert(err.message);
      }
    }

    function cetakStrukDariRiwayat(idx) {
      const t = db.penjualan[idx];
      if (!t) return;
      cetakStruk({
        id: t.kode_transaksi,
        waktu: t.waktu,
        kasir: t.kasir,
        metode_pembayaran: t.metode_pembayaran || 'Cash',
        items: t.items || [],
        total: t.total,
        bayar: t.bayar,
        kembali: t.kembali,
      });
    }

    function cetakStruk(trx) {
      document.getElementById('print-id').innerText = trx.id;
      document.getElementById('print-waktu').innerText = trx.waktu;
      document.getElementById('print-kasir').innerText = trx.kasir;
      document.getElementById('print-metode').innerText = trx.metode_pembayaran || 'Cash';
      document.getElementById('print-items').innerHTML = trx.items.map(i => `
        <div style="display:flex; justify-content:space-between;">
          <span>${i.nama} (${i.qty}x ${i.satuan})</span>
          <span>${formatRupiah(i.harga_jual * i.qty)}</span>
        </div>
      `).join('');
      document.getElementById('print-total').innerText = formatRupiah(trx.total);
      document.getElementById('print-bayar').innerText = formatRupiah(trx.bayar);
      document.getElementById('print-kembali').innerText = formatRupiah(trx.kembali);
      window.print();
    }

    async function simpanAbsensi(e) {
      e.preventDefault();
      try {
        await apiRequest('/pos-api/absensi', {
          method: 'POST',
          body: JSON.stringify({
            shift: document.getElementById('absen-shift').value,
            status: document.getElementById('absen-status').value,
            catatan: document.getElementById('absen-catatan').value || '-',
            latitude: gpsCoords.latitude,
            longitude: gpsCoords.longitude,
            akurasi: gpsCoords.akurasi,
          }),
        });
        alert('Absensi & lokasi berhasil disimpan!');
        document.getElementById('absen-catatan').value = '';
        await loadData();
      } catch (err) {
        alert(err.message);
      }
    }

    renderWACart();
    loadData();
  </script>
</body>
</html>
