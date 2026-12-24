<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Owner - Moro Jodho Tobacco</title>
  <link rel="icon" type="image/jpeg" href="{{ asset('assets/logo-icon.jpg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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

    nav { display: flex; gap: 8px; align-items: center; flex-wrap: wrap; }
    nav a, nav button {
      background: rgba(255, 255, 255, 0.04);
      color: var(--text-light);
      border: 1px solid var(--card-border);
      padding: 8px 16px;
      border-radius: 999px;
      cursor: pointer;
      font-weight: 600;
      font-size: 0.85rem;
      text-decoration: none;
      transition: all 0.25s cubic-bezier(0.22, 1, 0.36, 1);
      display: inline-flex;
      align-items: center;
      gap: 7px;
    }
    nav a:hover, nav button:hover {
      background: rgba(255, 255, 255, 0.1);
      transform: translateY(-1px);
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
      border-bottom: 1px solid var(--card-border);
      padding-bottom: 14px;
      margin-bottom: 18px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
    }
    .card h2 i { color: var(--primary-accent); margin-right: 4px; }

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
      padding-bottom: 8px;
      margin-bottom: 18px;
      scrollbar-width: none;
    }
    .filter-bar::-webkit-scrollbar { display: none; }
    .filter-btn {
      background: rgba(255, 255, 255, 0.04);
      color: var(--text-muted);
      border: 1px solid var(--card-border);
      padding: 8px 16px;
      border-radius: 999px;
      cursor: pointer;
      font-size: 0.82rem;
      font-weight: 600;
      white-space: nowrap;
      transition: all 0.2s ease;
      display: inline-flex;
      align-items: center;
      gap: 7px;
    }
    .filter-btn:hover { background: rgba(255, 255, 255, 0.09); color: var(--text-light); }
    .filter-btn.active {
      background: linear-gradient(135deg, var(--gold-bright), var(--primary-accent));
      color: #111;
      font-weight: 700;
      border-color: transparent;
      box-shadow: 0 4px 14px rgba(212, 175, 98, 0.25);
    }

    .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; margin-bottom: 20px; }
    .stat-card {
      background: var(--surface-2);
      border: 1px solid var(--card-border);
      padding: 20px;
      border-radius: 18px;
      border-left: 3px solid var(--primary-accent);
      cursor: pointer;
      transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.25s, box-shadow 0.25s;
    }
    .stat-card:hover {
      transform: translateY(-3px);
      border-color: var(--border-gold);
      box-shadow: 0 12px 28px rgba(0, 0, 0, 0.4);
    }
    .stat-card h4 { font-size: 0.76rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.5px; }
    .stat-card p { font-size: 1.45rem; font-weight: 800; color: #fff; margin-top: 6px; }
    .stat-card small { display: inline-flex; align-items: center; gap: 5px; margin-top: 8px; font-size: 0.74rem; color: var(--gold-bright); }

    .date-filter-box {
      background: var(--surface-2);
      border: 1px solid var(--card-border);
      border-radius: 18px;
      padding: 16px 18px;
      margin-bottom: 20px;
      display: flex;
      gap: 12px;
      flex-wrap: wrap;
      align-items: flex-end;
      justify-content: space-between;
    }
    .date-inputs { display: flex; gap: 10px; flex-wrap: wrap; align-items: flex-end; flex: 1; }
    .date-inputs > div { min-width: 145px; flex: 1; max-width: 200px; }
    .date-inputs label { display: block; font-size: 0.75rem; color: var(--text-muted); margin-bottom: 4px; font-weight: 600; }
    .date-inputs input { margin-bottom: 0; }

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
    label.field-label { font-size: 0.78rem; color: var(--text-muted); font-weight: 600; display: block; margin-bottom: 5px; }

    .btn-add-cart {
      background: linear-gradient(135deg, var(--gold-bright), var(--primary-accent));
      color: #111;
      border: none;
      padding: 11px 16px;
      border-radius: 12px;
      font-weight: 700;
      cursor: pointer;
      width: 100%;
      font-size: 0.88rem;
      transition: transform 0.2s, filter 0.2s;
    }
    .btn-add-cart:hover { transform: translateY(-1px); filter: brightness(1.06); }

    .btn-secondary {
      background: rgba(255, 255, 255, 0.05);
      color: var(--text-light);
      border: 1px solid var(--card-border);
      padding: 9px 14px;
      border-radius: 11px;
      font-weight: 600;
      font-size: 0.82rem;
      cursor: pointer;
      transition: all 0.2s;
    }
    .btn-secondary:hover { background: rgba(255, 255, 255, 0.12); }

    .btn-excel {
      background: linear-gradient(135deg, #22c55e, #16a34a);
      color: #fff;
      border: none;
      padding: 10px 16px;
      border-radius: 11px;
      font-weight: 700;
      font-size: 0.83rem;
      cursor: pointer;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 7px;
      transition: transform 0.2s, filter 0.2s;
    }
    .btn-excel:hover { transform: translateY(-1px); filter: brightness(1.07); }

    .btn-restock {
      background: rgba(52, 211, 153, 0.18);
      color: var(--success);
      border: 1px solid rgba(52, 211, 153, 0.35);
      padding: 6px 10px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 700;
      font-size: 0.78rem;
    }
    .btn-restock:hover { background: var(--success); color: #091a12; }
    .btn-edit {
      background: rgba(212, 175, 98, 0.18);
      color: var(--gold-bright);
      border: 1px solid rgba(212, 175, 98, 0.35);
      padding: 6px 10px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
      font-size: 0.78rem;
    }
    .btn-edit:hover { background: var(--primary-accent); color: #111; }
    .btn-del {
      background: rgba(248, 113, 113, 0.16);
      color: var(--danger);
      border: 1px solid rgba(248, 113, 113, 0.35);
      padding: 6px 10px;
      border-radius: 8px;
      cursor: pointer;
      font-weight: 600;
      font-size: 0.78rem;
    }
    .btn-del:hover { background: var(--danger); color: #fff; }

    .pagination-bar {
      display: flex;
      justify-content: center;
      align-items: center;
      gap: 6px;
      margin-top: 18px;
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
    }
    .page-btn.active, .page-btn:hover:not(:disabled) {
      background: var(--primary-accent);
      color: #111;
      border-color: transparent;
    }
    .page-btn:disabled { opacity: 0.35; cursor: not-allowed; }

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

    table { width: 100%; border-collapse: collapse; margin-top: 8px; }
    table th, table td { border-bottom: 1px solid var(--card-border); padding: 11px 12px; text-align: left; font-size: 0.85rem; }
    table th { background: rgba(255, 255, 255, 0.03); color: var(--gold-bright); font-weight: 700; font-size: 0.76rem; text-transform: uppercase; letter-spacing: 0.4px; }
    table tbody tr:hover { background: rgba(255, 255, 255, 0.02); }

    .hidden { display: none !important; }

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
      max-width: 720px;
      max-height: 90vh;
      overflow-y: auto;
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
    .modal-header h3 { color: var(--gold-bright); font-size: 1.08rem; font-weight: 700; }
    .modal-close {
      background: rgba(255, 255, 255, 0.06);
      color: #fff;
      border: none;
      width: 32px;
      height: 32px;
      border-radius: 999px;
      cursor: pointer;
      font-size: 1rem;
    }
    .modal-close:hover { background: rgba(255, 255, 255, 0.14); }

    .upload-preview {
      width: 68px;
      height: 68px;
      border-radius: 12px;
      object-fit: cover;
      border: 1px solid var(--card-border);
      background: #111;
    }

    .btn-map {
      background: rgba(212, 175, 98, 0.12);
      color: var(--gold-bright);
      border: 1px solid rgba(212, 175, 98, 0.35);
      padding: 5px 10px;
      border-radius: 8px;
      cursor: pointer;
      font-size: 0.78rem;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      margin-top: 4px;
    }
    .btn-map:hover { background: var(--primary-accent); color: #111; }

    .link-forgot {
      background: none;
      border: none;
      color: var(--gold-bright);
      cursor: pointer;
      font-size: 0.82rem;
      text-decoration: underline;
      margin-top: 12px;
      display: inline-block;
    }

    @media (max-width: 600px) {
      header { padding: 10px 14px; }
      .brand-title h1 { font-size: 1rem; }
      .brand-logo-img { width: 36px; height: 36px; }
      nav a, nav button { padding: 6px 12px; font-size: 0.78rem; }
      .container { padding: 14px 12px; }
      .card { padding: 16px 14px; border-radius: 16px; }
      .stats-grid { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; }
      .stat-card { padding: 12px 10px; border-radius: 14px; }
      .stat-card h4 { font-size: 0.65rem; }
      .stat-card p { font-size: 0.95rem; }
      .stat-card small { font-size: 0.66rem; }
    }
  </style>
</head>
<body>

  <header>
    <a href="{{ route('home') }}" class="brand-logo-container">
      <img src="{{ asset('assets/logo-icon.jpg') }}" alt="Moro Jodho" class="brand-logo-img">
      <div class="brand-title">
        <h1>Moro Jodho &bull; Owner</h1>
      </div>
    </a>
    <nav>
      <a href="{{ route('pos.index') }}" target="_blank"><i class="fa-solid fa-store"></i> Katalog &amp; Kasir</a>
      <button onclick="logoutOwner()" id="btn-owner-logout" class="{{ ($currentUser['role'] ?? '') === 'owner' ? '' : 'hidden' }}" style="background: rgba(248, 113, 113, 0.16); color: var(--danger); border-color: rgba(248, 113, 113, 0.35);">
        <i class="fa-solid fa-right-from-bracket"></i> Keluar
      </button>
    </nav>
  </header>

  <div class="container">

    <!-- FORM MASUK OWNER -->
    <div id="owner-login-card" class="card {{ ($currentUser['role'] ?? '') === 'owner' ? 'hidden' : '' }}" style="max-width: 400px; margin: 40px auto;">
      <h2><i class="fa-solid fa-lock"></i> Masuk Owner</h2>
      <form onsubmit="handleOwnerLogin(event)">
        <label class="field-label">Gmail</label>
        <input type="text" id="owner-username" placeholder="email@gmail.com" required autocomplete="username">
        <label class="field-label">Kata Sandi</label>
        <div class="pin-wrapper">
          <input type="password" id="owner-password" placeholder="Kata sandi" required autocomplete="current-password">
          <button type="button" class="pin-toggle-btn" onclick="togglePin('owner-password', this)" title="Lihat / Sembunyikan">
            <i class="fa-solid fa-eye"></i>
          </button>
        </div>
        <button type="submit" class="btn-add-cart" style="margin-top: 6px;">Masuk</button>
      </form>
      <div style="text-align: center;">
        <button type="button" class="link-forgot" onclick="openForgotModal()">Lupa kata sandi?</button>
      </div>
    </div>

    <!-- DASHBOARD PEMILIK -->
    <div id="owner-dashboard" class="{{ ($currentUser['role'] ?? '') === 'owner' ? '' : 'hidden' }}">

      <div class="stats-grid">
        <div class="stat-card" onclick="openDetailModal('omset')">
          <h4>Omset</h4>
          <p id="stat-omset">Rp 0</p>
          <small>Rincian <i class="fa-solid fa-arrow-right"></i></small>
        </div>
        <div class="stat-card" onclick="openDetailModal('kulakan')">
          <h4>Kulakan</h4>
          <p id="stat-beli">Rp 0</p>
          <small>Rincian <i class="fa-solid fa-arrow-right"></i></small>
        </div>
        <div class="stat-card" onclick="openDetailModal('profit')">
          <h4>Laba Bersih</h4>
          <p id="stat-profit">Rp 0</p>
          <small>Rincian <i class="fa-solid fa-arrow-right"></i></small>
        </div>
      </div>

      <!-- SARING TANGGAL & UNDUH LAPORAN PILIHAN -->
      <div class="date-filter-box">
        <div class="date-inputs">
          <div>
            <label>Dari</label>
            <input type="date" id="filter-start-date" onchange="applyDateFilter(true)">
          </div>
          <div>
            <label>Sampai</label>
            <input type="date" id="filter-end-date" onchange="applyDateFilter(true)">
          </div>
          <div style="flex:0 0 auto; max-width:none; min-width:auto; display:flex; gap:6px; flex-wrap:wrap; align-items:center;">
            <button type="button" class="btn-secondary" onclick="setQuickDateRange('today')">Hari Ini</button>
            <button type="button" class="btn-secondary" onclick="setQuickDateRange('7days')">7 Hari</button>
            <button type="button" class="btn-secondary" onclick="setQuickDateRange('month')">Bulan Ini</button>
            <button type="button" class="btn-secondary" onclick="resetDateFilter()">Semua</button>
          </div>
        </div>
        <div style="display:flex; gap:8px; flex-wrap:wrap; align-items:flex-end;">
          <select id="export-section-select" onchange="updateExportHref()" style="margin-bottom:0; min-width:170px; width:auto;">
            <option value="all">Semua Laporan</option>
            <option value="penjualan">Penjualan</option>
            <option value="kulakan">Kulakan</option>
            <option value="absensi">Absensi</option>
            <option value="keuangan">Keuangan</option>
          </select>
          <a id="btn-export-excel" href="{{ route('owner.export') }}" class="btn-excel" style="white-space:nowrap;">
            <i class="fa-solid fa-file-excel"></i> Export
          </a>
        </div>
      </div>

      <!-- TAB MENU OWNER -->
      <div class="filter-bar">
        <button class="filter-btn active" onclick="switchOwnerTab('produk', this)"><i class="fa-solid fa-boxes-stacked"></i> Produk</button>
        <button class="filter-btn" onclick="switchOwnerTab('kulakan', this)"><i class="fa-solid fa-truck-ramp-box"></i> Kulakan</button>
        <button class="filter-btn" onclick="switchOwnerTab('penjualan', this)"><i class="fa-solid fa-receipt"></i> Penjualan</button>
        <button class="filter-btn" onclick="switchOwnerTab('absensi', this)"><i class="fa-solid fa-clipboard-user"></i> Absensi</button>
        <button class="filter-btn" onclick="switchOwnerTab('kodekasir', this)"><i class="fa-solid fa-key"></i> Pengaturan</button>
      </div>

      <!-- TAB 1: KELOLA PRODUK -->
      <div id="owner-tab-produk">
        <div class="card">
          <h2><i class="fa-solid fa-plus-circle"></i> Tambah Produk</h2>
          <form onsubmit="simpanProduk(event)">
            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
              <div style="flex: 2; min-width: 210px;">
                <label class="field-label">Nama Barang</label>
                <input type="text" id="prod-nama" placeholder="Tembakau Mole Madu" required>
              </div>
              <div style="flex: 1; min-width: 155px;">
                <label class="field-label">Kategori</label>
                <select id="prod-kategori" onchange="syncUnitByCategory('prod')">
                  <option value="tembakau original">Tembakau Original</option>
                  <option value="tembakau flavor">Tembakau Flavor</option>
                  <option value="tembakau racik rokok">Tembakau Racik Rokok</option>
                  <option value="alat linting">Alat Linting</option>
                  <option value="filter">Filter</option>
                  <option value="papir">Papir</option>
                  <option value="cengkeh">Cengkeh</option>
                  <option value="aksesoris">Aksesoris</option>
                  <option value="dll">Dll</option>
                </select>
              </div>
              <div style="flex: 1; min-width: 120px;">
                <label class="field-label">Satuan</label>
                <select id="prod-satuan">
                  <option value="gram">gram</option>
                  <option value="bungkus">bungkus</option>
                  <option value="pics">pics</option>
                  <option value="pack">pack</option>
                </select>
              </div>
            </div>

            <div style="display: flex; gap: 12px; flex-wrap: wrap;">
              <div style="flex: 1; min-width: 140px;">
                <label class="field-label" id="prod-stok-label">Stok Awal (gram)</label>
                <input type="number" id="prod-stok" min="1" placeholder="1000" required>
              </div>
              <div style="flex: 1; min-width: 160px;">
                <label class="field-label" id="prod-beli-label">Modal (1 Ons / 100g)</label>
                <input type="text" inputmode="numeric" id="prod-hargabeli" placeholder="45.000" required oninput="formatRibuanInput(this)">
              </div>
              <div style="flex: 1; min-width: 160px;">
                <label class="field-label" id="prod-jual-label">Jual 1 Ons (100g)</label>
                <input type="text" inputmode="numeric" id="prod-hargajual" placeholder="70.000" required oninput="formatRibuanInput(this)">
              </div>
              <div style="flex: 1; min-width: 160px;" id="prod-half-ons-wrap">
                <label class="field-label">Jual 1/2 Ons (50g)</label>
                <input type="text" inputmode="numeric" id="prod-hargasetengah" placeholder="35.000" oninput="formatRibuanInput(this)">
              </div>
            </div>

            <div style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap; margin-bottom: 12px;">
              <img id="add-preview" src="{{ asset('assets/logo-icon.jpg') }}" alt="Pratinjau" class="upload-preview">
              <div style="flex: 1; min-width: 220px;">
                <label class="field-label">Foto Produk</label>
                <input type="file" id="prod-gambar" accept="image/*" capture="environment" style="margin-bottom: 0;" onchange="previewFile(this, 'add-preview')">
              </div>
            </div>
            <button type="submit" class="btn-add-cart">Simpan Produk</button>
          </form>
        </div>

        <div class="card">
          <h2><i class="fa-solid fa-list"></i> Daftar Produk</h2>

          <div class="search-box">
            <i class="fa-solid fa-magnifying-glass"></i>
            <input type="text" id="owner-prod-search" placeholder="Cari produk..." oninput="ownerProdPage=1; renderOwnerProdukTable();">
          </div>

          <div style="overflow-x: auto;">
            <table>
              <thead>
                <tr>
                  <th>Foto</th>
                  <th>Nama</th>
                  <th>Kategori</th>
                  <th>Stok</th>
                  <th>Modal</th>
                  <th>Jual</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody id="table-owner-produk"></tbody>
            </table>
          </div>
          <div class="pagination-bar" id="owner-prod-pagination"></div>
        </div>
      </div>

      <!-- TAB 2: RIWAYAT KULAKAN -->
      <div id="owner-tab-kulakan" class="card hidden">
        <h2><i class="fa-solid fa-truck-ramp-box"></i> Riwayat Kulakan</h2>
        <div style="overflow-x: auto;">
          <table>
            <thead>
              <tr>
                <th>Tanggal</th>
                <th>Barang</th>
                <th>Jumlah</th>
                <th>Modal</th>
                <th>Total</th>
                <th>Catatan</th>
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody id="table-owner-kulakan"></tbody>
          </table>
        </div>
      </div>

      <!-- TAB 3: LAPORAN PENJUALAN -->
      <div id="owner-tab-penjualan" class="card hidden">
        <h2><i class="fa-solid fa-receipt"></i> Laporan Penjualan</h2>
        <div id="owner-penjualan-summary" style="display:flex; gap:12px; flex-wrap:wrap; margin-bottom:16px;"></div>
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
            <tbody id="table-owner-penjualan"></tbody>
          </table>
        </div>
      </div>

      <!-- TAB 4: ABSENSI & JADWAL KASIR -->
      <div id="owner-tab-absensi" class="card hidden">
        <h2><i class="fa-solid fa-clipboard-user"></i> Absensi Kasir</h2>
        <div class="date-filter-box" style="margin-bottom:16px;">
          <div class="date-inputs">
            <div>
              <label>Dari</label>
              <input type="date" id="absensi-start-date" onchange="renderOwnerAbsensi()">
            </div>
            <div>
              <label>Sampai</label>
              <input type="date" id="absensi-end-date" onchange="renderOwnerAbsensi()">
            </div>
            <div style="min-width:auto; flex:0;">
              <button type="button" class="btn-secondary" onclick="resetAbsensiFilter()">Semua</button>
            </div>
          </div>
          <div>
            <a id="btn-export-absensi" href="{{ route('owner.export', ['section' => 'absensi']) }}" class="btn-excel">
              <i class="fa-solid fa-file-excel"></i> Export (.xls)
            </a>
          </div>
        </div>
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
                <th>Aksi</th>
              </tr>
            </thead>
            <tbody id="table-owner-absensi"></tbody>
          </table>
        </div>
      </div>

      <!-- TAB 5: PENGATURAN KODE KASIR & AKUN PEMILIK -->
      <div id="owner-tab-kodekasir" class="hidden">
        <div class="card">
          <h2><i class="fa-solid fa-key"></i> Kode Kasir</h2>
          <form onsubmit="simpanKodeKasir(event)" style="max-width: 400px;">
            <label class="field-label">Kode Masuk Kasir (min. 4 karakter)</label>
            <div class="pin-wrapper">
              <input type="password" id="setting-kasir-code" minlength="4" placeholder="Kode baru..." required>
              <button type="button" class="pin-toggle-btn" onclick="togglePin('setting-kasir-code', this)" title="Lihat / Sembunyikan">
                <i class="fa-solid fa-eye"></i>
              </button>
            </div>
            <button type="submit" class="btn-add-cart" style="margin-top: 6px;">Simpan Kode</button>
          </form>
        </div>

        <div class="card">
          <h2><i class="fa-solid fa-user-shield"></i> Akun Owner</h2>
          <form onsubmit="simpanAkunOwner(event)" style="max-width: 400px;">
            <label class="field-label">Gmail (notifikasi stok habis)</label>
            <input type="email" id="setting-owner-email" placeholder="nama@gmail.com" required>
            <label class="field-label">Kata Sandi Baru (opsional)</label>
            <div class="pin-wrapper">
              <input type="password" id="setting-owner-password" minlength="8" placeholder="Min. 8 karakter">
              <button type="button" class="pin-toggle-btn" onclick="togglePin('setting-owner-password', this)" title="Lihat / Sembunyikan">
                <i class="fa-solid fa-eye"></i>
              </button>
            </div>
            <button type="submit" class="btn-add-cart" style="margin-top: 6px;">Simpan Akun</button>
          </form>
        </div>
      </div>

      <!-- DIAGRAM KEUANGAN (DI BAWAH) -->
      <div class="card">
        <h2><i class="fa-solid fa-chart-column"></i> Grafik Keuangan</h2>
        <div class="date-filter-box" style="margin-bottom:16px;">
          <div class="date-inputs">
            <div>
              <label>Dari</label>
              <input type="date" id="chart-start-date" onchange="renderOwnerChartFromFilter()">
            </div>
            <div>
              <label>Sampai</label>
              <input type="date" id="chart-end-date" onchange="renderOwnerChartFromFilter()">
            </div>
            <div style="min-width:auto; flex:0;">
              <button type="button" class="btn-secondary" onclick="resetChartFilter()">Semua</button>
            </div>
          </div>
        </div>
        <div style="height: 290px; position: relative;">
          <canvas id="financialChart"></canvas>
        </div>
      </div>

    </div>
  </div>

  <!-- MODAL LUPA KATA SANDI (LEWAT GMAIL) -->
  <div id="modal-forgot-password" class="modal-backdrop hidden">
    <div class="modal-box" style="max-width: 420px;">
      <div class="modal-header">
        <h3><i class="fa-solid fa-envelope"></i> Reset Kata Sandi</h3>
        <button class="modal-close" onclick="closeForgotModal()">&times;</button>
      </div>
      <div id="forgot-step-1">
        <p style="font-size: 0.84rem; color: var(--text-muted); margin-bottom: 12px;">
          Kode 6 digit akan dikirim ke Gmail terdaftar.
        </p>
        <form onsubmit="kirimKodeReset(event)">
          <label class="field-label">Gmail</label>
          <input type="email" id="forgot-email" placeholder="contoh@gmail.com" required>
          <button type="submit" class="btn-add-cart">Kirim Kode</button>
        </form>
      </div>
      <div id="forgot-step-2" class="hidden">
        <p style="font-size: 0.84rem; color: var(--success); margin-bottom: 12px;" id="forgot-info-msg"></p>
        <form onsubmit="simpanPasswordBaru(event)">
          <label class="field-label">Kode 6 Digit</label>
          <input type="text" id="reset-code" maxlength="6" placeholder="123456" required>
          <label class="field-label">Kata Sandi Baru (min. 8 karakter)</label>
          <div class="pin-wrapper">
            <input type="password" id="reset-new-password" minlength="8" placeholder="Kata sandi baru" required>
            <button type="button" class="pin-toggle-btn" onclick="togglePin('reset-new-password', this)">
              <i class="fa-solid fa-eye"></i>
            </button>
          </div>
          <button type="submit" class="btn-add-cart" style="margin-top: 8px;">Simpan</button>
        </form>
      </div>
    </div>
  </div>

  <!-- MODAL PETA LOKASI ABSENSI -->
  <div id="modal-peta-lokasi" class="modal-backdrop hidden">
    <div class="modal-box" style="max-width: 660px;">
      <div class="modal-header">
        <h3 id="map-modal-title"><i class="fa-solid fa-map-location-dot"></i> Lokasi Absensi</h3>
        <button class="modal-close" onclick="closeMapModal()">&times;</button>
      </div>
      <p id="map-modal-info" style="font-size: 0.84rem; color: var(--text-muted); margin-bottom: 12px;"></p>
      <iframe id="map-modal-iframe" style="width:100%; height:340px; border:1px solid var(--card-border); border-radius:12px;" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
      <div style="margin-top: 14px; text-align: right;">
        <a id="map-modal-external" href="#" target="_blank" class="btn-excel" style="background: var(--primary-accent); color: #111;">
          <i class="fa-solid fa-arrow-up-right-from-square"></i> Google Maps
        </a>
      </div>
    </div>
  </div>

  <!-- MODAL KULAKAN / RESTOCK BARANG LAMA -->
  <div id="modal-restock" class="modal-backdrop hidden">
    <div class="modal-box" style="max-width: 440px;">
      <div class="modal-header">
        <h3><i class="fa-solid fa-boxes-packing"></i> Tambah Stok</h3>
        <button class="modal-close" onclick="closeRestockModal()">&times;</button>
      </div>
      <form onsubmit="submitRestock(event)">
        <input type="hidden" id="restock-id">
        <p id="restock-nama" style="font-weight: 700; font-size: 1rem; margin-bottom: 12px; color: #fff;"></p>
        <label class="field-label" id="restock-jumlah-label">Jumlah Tambah</label>
        <input type="number" id="restock-jumlah" min="1" required>
        <label class="field-label" id="restock-harga-label">Harga Modal</label>
        <input type="text" inputmode="numeric" id="restock-harga" required oninput="formatRibuanInput(this)">
        <label class="field-label">Catatan (opsional)</label>
        <input type="text" id="restock-catatan" placeholder="Distributor...">
        <button type="submit" class="btn-add-cart">Simpan Stok</button>
      </form>
    </div>
  </div>

  <!-- MODAL EDIT PRODUK -->
  <div id="modal-edit-produk" class="modal-backdrop hidden">
    <div class="modal-box">
      <div class="modal-header">
        <h3><i class="fa-solid fa-pen-to-square"></i> Edit Produk</h3>
        <button class="modal-close" onclick="closeEditModal()">&times;</button>
      </div>
      <form onsubmit="submitEditProduk(event)">
        <input type="hidden" id="edit-id">
        <label class="field-label">Nama</label>
        <input type="text" id="edit-nama" required>

        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
          <div style="flex: 1; min-width: 155px;">
            <label class="field-label">Kategori</label>
            <select id="edit-kategori" onchange="syncUnitByCategory('edit')">
              <option value="tembakau original">Tembakau Original</option>
              <option value="tembakau flavor">Tembakau Flavor</option>
              <option value="tembakau racik rokok">Tembakau Racik Rokok</option>
              <option value="alat linting">Alat Linting</option>
              <option value="filter">Filter</option>
              <option value="papir">Papir</option>
              <option value="cengkeh">Cengkeh</option>
              <option value="aksesoris">Aksesoris</option>
              <option value="dll">Dll</option>
            </select>
          </div>
          <div style="flex: 1; min-width: 130px;">
            <label class="field-label">Satuan</label>
            <select id="edit-satuan">
              <option value="gram">gram</option>
              <option value="bungkus">bungkus</option>
              <option value="pics">pics</option>
              <option value="pack">pack</option>
            </select>
          </div>
        </div>

        <div style="display: flex; gap: 12px; flex-wrap: wrap;">
          <div style="flex: 1; min-width: 110px;">
            <label class="field-label" id="edit-stok-label">Stok</label>
            <input type="number" id="edit-stok" min="0" required>
          </div>
          <div style="flex: 1; min-width: 130px;">
            <label class="field-label" id="edit-beli-label">Modal</label>
            <input type="text" inputmode="numeric" id="edit-hargabeli" required oninput="formatRibuanInput(this)">
          </div>
          <div style="flex: 1; min-width: 130px;">
            <label class="field-label" id="edit-jual-label">Jual 1 Ons</label>
            <input type="text" inputmode="numeric" id="edit-hargajual" required oninput="formatRibuanInput(this)">
          </div>
          <div style="flex: 1; min-width: 130px;" id="edit-half-ons-wrap">
            <label class="field-label">Jual 1/2 Ons</label>
            <input type="text" inputmode="numeric" id="edit-hargasetengah" oninput="formatRibuanInput(this)">
          </div>
        </div>

        <div style="display: flex; gap: 14px; align-items: center; flex-wrap: wrap; margin-bottom: 16px;">
          <img id="edit-preview" src="{{ asset('assets/logo-icon.jpg') }}" alt="Foto Produk" class="upload-preview">
          <div style="flex: 1; min-width: 220px;">
            <label class="field-label">Ganti Foto</label>
            <input type="file" id="edit-gambar" accept="image/*" capture="environment" style="margin-bottom: 0;" onchange="previewFile(this, 'edit-preview')">
          </div>
        </div>

        <button type="submit" class="btn-add-cart">Simpan</button>
      </form>
    </div>
  </div>

  <!-- MODAL EDIT KULAKAN (OWNER) -->
  <div id="modal-edit-kulakan" class="modal-backdrop hidden">
    <div class="modal-box" style="max-width:440px;">
      <div class="modal-header">
        <h3><i class="fa-solid fa-truck-ramp-box"></i> Edit Kulakan</h3>
        <button class="modal-close" onclick="closeEditKulakanModal()">&times;</button>
      </div>
      <form onsubmit="submitEditKulakan(event)">
        <input type="hidden" id="edit-kulakan-id">
        <p id="edit-kulakan-nama" style="font-weight:700; color:#fff; margin-bottom:12px;"></p>
        <label class="field-label" id="edit-kulakan-jumlah-label">Jumlah</label>
        <input type="number" id="edit-kulakan-jumlah" min="1" required>
        <label class="field-label" id="edit-kulakan-harga-label">Modal (Rp)</label>
        <input type="text" inputmode="numeric" id="edit-kulakan-harga" required oninput="formatRibuanInput(this)">
        <label class="field-label">Catatan</label>
        <input type="text" id="edit-kulakan-catatan" placeholder="Catatan...">
        <button type="submit" class="btn-add-cart">Simpan</button>
      </form>
    </div>
  </div>

  <!-- MODAL EDIT PENJUALAN (OWNER) -->
  <div id="modal-edit-penjualan" class="modal-backdrop hidden">
    <div class="modal-box">
      <div class="modal-header">
        <h3><i class="fa-solid fa-pen-to-square"></i> Edit Penjualan</h3>
        <button class="modal-close" onclick="closeEditPenjualanModal()">&times;</button>
      </div>
      <form onsubmit="submitEditPenjualan(event)">
        <input type="hidden" id="edit-trx-id">
        <p id="edit-trx-kode" style="font-weight:700; color:#fff; margin-bottom:12px;"></p>
        <div style="display:flex; gap:12px; flex-wrap:wrap;">
          <div style="flex:1; min-width:160px;">
            <label class="field-label">Kasir</label>
            <input type="text" id="edit-trx-kasir" required>
          </div>
          <div style="flex:1; min-width:160px;">
            <label class="field-label">Waktu</label>
            <input type="text" id="edit-trx-waktu" required>
          </div>
        </div>
        <label class="field-label">Metode</label>
        <select id="edit-trx-metode" onchange="toggleEditTrxBayar()">
          <option value="Cash">Cash</option>
          <option value="QRIS">QRIS</option>
        </select>
        <label class="field-label">Item</label>
        <div id="edit-trx-items" style="margin-bottom:12px;"></div>
        <p style="font-weight:bold; margin-bottom:10px;">Total: <span id="edit-trx-total" style="color:var(--gold-bright);">Rp 0</span></p>
        <div id="edit-trx-bayar-wrap">
          <label class="field-label">Bayar (Rp)</label>
          <input type="text" inputmode="numeric" id="edit-trx-bayar" oninput="formatRibuanInput(this)">
        </div>
        <button type="submit" class="btn-add-cart">Simpan</button>
      </form>
    </div>
  </div>

  <!-- MODAL EDIT ABSENSI (OWNER) -->
  <div id="modal-edit-absensi" class="modal-backdrop hidden">
    <div class="modal-box" style="max-width:440px;">
      <div class="modal-header">
        <h3><i class="fa-solid fa-user-clock"></i> Edit Absensi</h3>
        <button class="modal-close" onclick="closeEditAbsensiModal()">&times;</button>
      </div>
      <form onsubmit="submitEditAbsensi(event)">
        <input type="hidden" id="edit-absen-id">
        <label class="field-label">Kasir</label>
        <input type="text" id="edit-absen-karyawan" required>
        <label class="field-label">Shift</label>
        <select id="edit-absen-shift" required>
          <option value="Shift 1 (09:00 - 12:00)">Shift 1 (09:00 - 12:00)</option>
          <option value="Shift 2 (12:00 - 21:00)">Shift 2 (12:00 - 21:00)</option>
          <option value="Full Day / Lembur (09:00 - 21:00)">Full Day (09:00 - 21:00)</option>
        </select>
        <label class="field-label">Status</label>
        <select id="edit-absen-status" required>
          <option value="Hadir">Hadir</option>
          <option value="Izin">Izin</option>
          <option value="Sakit">Sakit</option>
        </select>
        <label class="field-label">Waktu</label>
        <input type="text" id="edit-absen-waktu" required>
        <label class="field-label">Catatan</label>
        <input type="text" id="edit-absen-catatan" placeholder="Catatan...">
        <button type="submit" class="btn-add-cart">Simpan</button>
      </form>
    </div>
  </div>

  <!-- MODAL RINCIAN KEUANGAN -->
  <div id="modal-detail-keuangan" class="modal-backdrop hidden">
    <div class="modal-box">
      <div class="modal-header">
        <h3 id="detail-modal-title">Rincian</h3>
        <button class="modal-close" onclick="closeDetailModal()">&times;</button>
      </div>
      <div id="detail-modal-body"></div>
    </div>
  </div>

  <script>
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
    const OWNER_ITEMS_PER_PAGE = 9;
    let ownerProdPage = 1;
    let db = { produk: [], absensi: [], penjualan: [], pembelian: [], kasir_code: '', owner_email: '' };
    let currentUser = @json($currentUser);
    let financialChartInstance = null;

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

    function formatAngka(n) {
      return n !== null && n !== undefined && n !== '' ? Number(n).toLocaleString('id-ID') : '';
    }

    function parseAngka(val) {
      return Number(String(val || '').replace(/\D/g, '')) || 0;
    }

    function formatRupiah(n) {
      const num = Number(n) || 0;
      const prefix = num < 0 ? '-Rp ' : 'Rp ';
      return prefix + Math.abs(num).toLocaleString('id-ID');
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

    function previewFile(input, previewId) {
      const file = input.files && input.files[0];
      if (!file) return;
      const reader = new FileReader();
      reader.onload = e => {
        document.getElementById(previewId).src = e.target.result;
      };
      reader.readAsDataURL(file);
    }

    function syncUnitByCategory(prefix) {
      const kat = document.getElementById(`${prefix}-kategori`).value;
      const satuanEl = document.getElementById(`${prefix}-satuan`);
      const stokLabel = document.getElementById(`${prefix}-stok-label`);
      const beliLabel = document.getElementById(`${prefix}-beli-label`);
      const jualLabel = document.getElementById(`${prefix}-jual-label`);
      const halfWrap = document.getElementById(`${prefix}-half-ons-wrap`);

      if (isTobacco(kat)) {
        satuanEl.value = 'gram';
        satuanEl.disabled = true;
        stokLabel.innerText = prefix === 'prod' ? 'Jumlah Stok Beli (gram)' : 'Stok (gram)';
        beliLabel.innerText = 'Harga Modal (Per Ons / 100g)';
        jualLabel.innerText = 'Harga Jual 1 Ons (100g)';
        halfWrap.classList.remove('hidden');
      } else {
        satuanEl.disabled = false;
        if (kat === 'filter') {
          satuanEl.value = 'bungkus';
        } else if (kat === 'papir') {
          satuanEl.value = 'pack';
        } else if (kat === 'alat linting') {
          satuanEl.value = 'pics';
        }
        stokLabel.innerText = prefix === 'prod' ? 'Jumlah Stok Beli' : 'Stok';
        beliLabel.innerText = 'Harga Modal (Per Satuan)';
        jualLabel.innerText = 'Harga Jual (Per Satuan)';
        halfWrap.classList.add('hidden');
      }
    }

    async function apiJson(url, options = {}) {
      const headers = {
        'Accept': 'application/json',
        ...(options.body && !(options.body instanceof FormData)
          ? { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF_TOKEN }
          : { 'X-CSRF-TOKEN': CSRF_TOKEN }),
        ...(options.headers || {}),
      };
      const res = await fetch(url, { ...options, headers });
      const data = await res.json().catch(() => ({}));
      if (!res.ok) throw new Error(data.message || 'Terjadi kendala, silakan coba lagi.');
      return data;
    }

    async function handleOwnerLogin(e) {
      e.preventDefault();
      try {
        const res = await apiJson('/pos-api/login', {
          method: 'POST',
          body: JSON.stringify({
            username: document.getElementById('owner-username').value,
            password: document.getElementById('owner-password').value,
            role: 'owner',
          }),
        });
        currentUser = res.user;
        document.getElementById('owner-password').value = '';
        document.getElementById('owner-login-card').classList.add('hidden');
        document.getElementById('owner-dashboard').classList.remove('hidden');
        document.getElementById('btn-owner-logout').classList.remove('hidden');
        await loadOwnerData();
      } catch (err) {
        alert(err.message);
      }
    }

    async function logoutOwner() {
      try {
        await apiJson('/pos-api/logout', { method: 'POST', body: JSON.stringify({}) });
      } catch (e) {}
      currentUser = null;
      document.getElementById('owner-dashboard').classList.add('hidden');
      document.getElementById('btn-owner-logout').classList.add('hidden');
      document.getElementById('owner-login-card').classList.remove('hidden');
    }

    function openForgotModal() {
      document.getElementById('forgot-step-1').classList.remove('hidden');
      document.getElementById('forgot-step-2').classList.add('hidden');
      document.getElementById('modal-forgot-password').classList.remove('hidden');
    }

    function closeForgotModal() {
      document.getElementById('modal-forgot-password').classList.add('hidden');
    }

    async function kirimKodeReset(e) {
      e.preventDefault();
      try {
        const res = await apiJson('/pos-api/owner/forgot-password', {
          method: 'POST',
          body: JSON.stringify({ email: document.getElementById('forgot-email').value }),
        });
        document.getElementById('forgot-info-msg').innerText = res.message;
        document.getElementById('forgot-step-1').classList.add('hidden');
        document.getElementById('forgot-step-2').classList.remove('hidden');
      } catch (err) {
        alert(err.message);
      }
    }

    async function simpanPasswordBaru(e) {
      e.preventDefault();
      try {
        const res = await apiJson('/pos-api/owner/reset-password', {
          method: 'POST',
          body: JSON.stringify({
            email: document.getElementById('forgot-email').value,
            code: document.getElementById('reset-code').value,
            password: document.getElementById('reset-new-password').value,
          }),
        });
        alert(res.message);
        closeForgotModal();
      } catch (err) {
        alert(err.message);
      }
    }

    function switchOwnerTab(tab, btnEl) {
      document.querySelectorAll('#owner-dashboard .filter-btn').forEach(b => b.classList.remove('active'));
      if (btnEl) btnEl.classList.add('active');
      document.getElementById('owner-tab-produk').classList.toggle('hidden', tab !== 'produk');
      document.getElementById('owner-tab-kulakan').classList.toggle('hidden', tab !== 'kulakan');
      document.getElementById('owner-tab-penjualan').classList.toggle('hidden', tab !== 'penjualan');
      document.getElementById('owner-tab-absensi').classList.toggle('hidden', tab !== 'absensi');
      document.getElementById('owner-tab-kodekasir').classList.toggle('hidden', tab !== 'kodekasir');
    }

    function toJakartaDateString(isoStr) {
      if (!isoStr) return '';
      const d = new Date(isoStr);
      return d.toLocaleDateString('en-CA', { timeZone: 'Asia/Jakarta' });
    }

    function filterListByRange(list, start, end, useTanggalKerja = false) {
      return list.filter(item => {
        const dStr = (useTanggalKerja && item.tanggal_kerja)
          ? String(item.tanggal_kerja).slice(0, 10)
          : toJakartaDateString(item.created_at);
        if (!dStr) return true;
        if (start && dStr < start) return false;
        if (end && dStr > end) return false;
        return true;
      });
    }

    function getFilteredData() {
      const start = document.getElementById('filter-start-date').value;
      const end = document.getElementById('filter-end-date').value;

      return {
        penjualan: filterListByRange(db.penjualan, start, end),
        pembelian: filterListByRange(db.pembelian, start, end),
      };
    }

    function updateExportHref() {
      const start = document.getElementById('filter-start-date').value;
      const end = document.getElementById('filter-end-date').value;
      const section = document.getElementById('export-section-select').value;
      const params = new URLSearchParams();
      if (start) params.set('start_date', start);
      if (end) params.set('end_date', end);
      if (section && section !== 'all') params.set('section', section);
      const qs = params.toString();
      document.getElementById('btn-export-excel').href = `{{ route('owner.export') }}${qs ? '?' + qs : ''}`;
    }

    function applyDateFilter(syncSubFilters = false) {
      const start = document.getElementById('filter-start-date').value;
      const end = document.getElementById('filter-end-date').value;
      if (syncSubFilters) {
        document.getElementById('chart-start-date').value = start;
        document.getElementById('chart-end-date').value = end;
        document.getElementById('absensi-start-date').value = start;
        document.getElementById('absensi-end-date').value = end;
      }
      updateExportHref();
      renderOwnerDashboard();
    }

    function setQuickDateRange(preset) {
      const now = new Date();
      const today = now.toLocaleDateString('en-CA', { timeZone: 'Asia/Jakarta' });
      let start = today;
      if (preset === '7days') {
        const d = new Date(now.getTime() - 6 * 86400000);
        start = d.toLocaleDateString('en-CA', { timeZone: 'Asia/Jakarta' });
      } else if (preset === 'month') {
        start = today.slice(0, 8) + '01';
      }
      document.getElementById('filter-start-date').value = start;
      document.getElementById('filter-end-date').value = today;
      applyDateFilter(true);
    }

    function resetDateFilter() {
      document.getElementById('filter-start-date').value = '';
      document.getElementById('filter-end-date').value = '';
      applyDateFilter(true);
    }

    async function loadOwnerData() {
      try {
        db = await apiJson('/pos-api/all');
        if (db.kasir_code) {
          document.getElementById('setting-kasir-code').value = db.kasir_code;
        }
        if (db.owner_email) {
          document.getElementById('setting-owner-email').value = db.owner_email;
        }
        renderOwnerDashboard();
      } catch (e) {
        console.error(e);
      }
    }

    function goToOwnerProdPage(p) {
      ownerProdPage = p;
      renderOwnerProdukTable();
    }

    function renderOwnerProdukTable() {
      const q = (document.getElementById('owner-prod-search').value || '').trim().toLowerCase();
      const list = q
        ? db.produk.filter(p => p.nama.toLowerCase().includes(q) || p.kategori.toLowerCase().includes(q))
        : db.produk;

      const totalPages = Math.max(1, Math.ceil(list.length / OWNER_ITEMS_PER_PAGE));
      ownerProdPage = Math.min(Math.max(1, ownerProdPage), totalPages);
      const startIdx = (ownerProdPage - 1) * OWNER_ITEMS_PER_PAGE;
      const pageItems = list.slice(startIdx, startIdx + OWNER_ITEMS_PER_PAGE);

      document.getElementById('table-owner-produk').innerHTML = pageItems.map(p => {
        const tobacco = isTobacco(p.kategori);
        const unitNote = tobacco ? ' / ons' : ` / ${p.satuan}`;
        const halfText = tobacco ? `<br><small style="color:var(--text-muted)">1/2 ons: ${formatRupiah(p.harga_setengah_ons ?? Math.round(p.harga_jual / 2))}</small>` : '';
        return `
          <tr>
            <td><img src="${imgSrc(p.gambar)}" style="width:44px; height:44px; border-radius:6px; object-fit:cover;" onerror="this.src='${DEFAULT_IMG}'"></td>
            <td><b>${p.nama}</b></td>
            <td>${p.kategori}</td>
            <td><b>${p.stok}</b> ${p.satuan}</td>
            <td>${formatRupiah(p.harga_beli)}${unitNote}</td>
            <td><b>${formatRupiah(p.harga_jual)}${unitNote}</b>${halfText}</td>
            <td style="white-space: nowrap;">
              <button class="btn-restock" onclick="openRestockModal(${p.id})"><i class="fa-solid fa-plus"></i> Kulakan</button>
              <button class="btn-edit" onclick="openEditModal(${p.id})"><i class="fa-solid fa-pen"></i> Edit</button>
              <button class="btn-del" onclick="hapusProduk(${p.id}, '${p.nama.replace(/'/g, "\\'")}')"><i class="fa-solid fa-trash"></i> Hapus</button>
            </td>
          </tr>
        `;
      }).join('') || '<tr><td colspan="7" style="text-align:center; color:var(--text-muted);">Barang yang dicari tidak ditemukan.</td></tr>';

      const pagEl = document.getElementById('owner-prod-pagination');
      if (totalPages <= 1) {
        pagEl.innerHTML = '';
      } else {
        let btns = `<button class="page-btn" ${ownerProdPage <= 1 ? 'disabled' : ''} onclick="goToOwnerProdPage(${ownerProdPage - 1})">&laquo; Sebelumnya</button>`;
        for (let i = 1; i <= totalPages; i++) {
          btns += `<button class="page-btn ${i === ownerProdPage ? 'active' : ''}" onclick="goToOwnerProdPage(${i})">${i}</button>`;
        }
        btns += `<button class="page-btn" ${ownerProdPage >= totalPages ? 'disabled' : ''} onclick="goToOwnerProdPage(${ownerProdPage + 1})">Berikutnya &raquo;</button>`;
        pagEl.innerHTML = btns;
      }
    }

    function renderOwnerDashboard() {
      const filtered = getFilteredData();
      const omset = filtered.penjualan.reduce((a, t) => a + Number(t.total), 0);
      const kulakan = filtered.pembelian.reduce((a, b) => a + Number(b.total_harga ?? (b.harga_beli * b.jumlah)), 0);
      const profit = omset - kulakan;

      document.getElementById('stat-omset').innerText = formatRupiah(omset);
      document.getElementById('stat-beli').innerText = formatRupiah(kulakan);
      document.getElementById('stat-profit').innerText = formatRupiah(profit);

      renderOwnerChartFromFilter();
      renderOwnerProdukTable();

      const totalCash = filtered.penjualan.filter(t => (t.metode_pembayaran || 'Cash') === 'Cash').reduce((a, t) => a + Number(t.total), 0);
      const totalQris = filtered.penjualan.filter(t => t.metode_pembayaran === 'QRIS').reduce((a, t) => a + Number(t.total), 0);
      document.getElementById('owner-penjualan-summary').innerHTML = `
        <div style="flex:1; min-width:220px; background:#202020; border:1px solid var(--card-border); border-left:4px solid var(--success); border-radius:10px; padding:12px 16px;">
          <small style="color:var(--text-muted); display:block;">Total Gabungan (Buka - Tutup / Semua Shift)</small>
          <b style="font-size:1.2rem; color:var(--success);">${formatRupiah(omset)}</b>
          <span style="display:block; font-size:0.8rem; color:var(--text-muted);">${filtered.penjualan.length} transaksi · Cash: ${formatRupiah(totalCash)} | QRIS: ${formatRupiah(totalQris)}</span>
        </div>
      `;

      document.getElementById('table-owner-penjualan').innerHTML = filtered.penjualan.map(t => {
        const itemsText = (t.items || []).map(i => `${i.nama} (${i.qty} x ${i.satuan})`).join(', ');
        return `
          <tr>
            <td><b>${t.kode_transaksi}</b></td>
            <td>${t.waktu}</td>
            <td>${t.kasir}</td>
            <td><b>${t.metode_pembayaran || 'Cash'}</b></td>
            <td>${itemsText}</td>
            <td><b>${formatRupiah(t.total)}</b></td>
            <td>${formatRupiah(t.bayar)}</td>
            <td>${formatRupiah(t.kembali)}</td>
            <td style="white-space: nowrap;">
              <button class="btn-edit" onclick="openEditPenjualanModal(${t.id})"><i class="fa-solid fa-pen"></i> Edit</button>
              <button class="btn-del" onclick="hapusPenjualan(${t.id}, '${String(t.kode_transaksi || '').replace(/'/g, "\\'")}')"><i class="fa-solid fa-trash"></i> Hapus</button>
            </td>
          </tr>
        `;
      }).join('') || '<tr><td colspan="9" style="text-align:center; color:var(--text-muted);">Belum ada data penjualan pada rentang tanggal ini.</td></tr>';

      document.getElementById('table-owner-kulakan').innerHTML = filtered.pembelian.map(b => {
        const unitNote = b.produk && isTobacco(b.produk.kategori) ? ' / ons' : '';
        const tgl = toJakartaDateString(b.created_at) || '-';
        const namaProd = b.produk ? b.produk.nama : 'Produk #' + b.produk_id;
        return `
          <tr>
            <td>${tgl}</td>
            <td><b>${namaProd}</b></td>
            <td>${b.jumlah} ${b.produk ? b.produk.satuan : ''}</td>
            <td>${formatRupiah(b.harga_beli)}${unitNote}</td>
            <td><b>${formatRupiah(b.total_harga ?? (b.harga_beli * b.jumlah))}</b></td>
            <td>${b.catatan || '-'}</td>
            <td style="white-space: nowrap;">
              <button class="btn-edit" onclick="openEditKulakanModal(${b.id})"><i class="fa-solid fa-pen"></i> Edit</button>
              <button class="btn-del" onclick="hapusKulakan(${b.id}, '${namaProd.replace(/'/g, "\\'")}')"><i class="fa-solid fa-trash"></i> Hapus</button>
            </td>
          </tr>
        `;
      }).join('') || '<tr><td colspan="7" style="text-align:center; color:var(--text-muted);">Belum ada data kulakan pada rentang tanggal ini.</td></tr>';

      renderOwnerAbsensi();
    }

    function renderOwnerAbsensi() {
      const start = document.getElementById('absensi-start-date').value;
      const end = document.getElementById('absensi-end-date').value;
      const params = new URLSearchParams({ section: 'absensi' });
      if (start) params.set('start_date', start);
      if (end) params.set('end_date', end);
      document.getElementById('btn-export-absensi').href = `{{ route('owner.export') }}?${params.toString()}`;

      const list = filterListByRange(db.absensi, start, end, true);
      document.getElementById('table-owner-absensi').innerHTML = list.map(a => {
        let locHtml = '<span style="color:var(--text-muted);">Lokasi tidak tersedia</span>';
        if (a.latitude && a.longitude) {
          const accText = a.akurasi ? `Akurasi ±${a.akurasi} meter` : 'Lokasi aktif';
          locHtml = `${accText}<br><button type="button" class="btn-map" onclick="openMapModal('${a.karyawan.replace(/'/g, "\\'")}', ${a.latitude}, ${a.longitude}, ${a.akurasi ?? 'null'})"><i class="fa-solid fa-map-location-dot"></i> Lihat Peta</button>`;
        }
        return `
          <tr>
            <td>${a.waktu}</td>
            <td><b>${a.karyawan}</b></td>
            <td>${a.shift}</td>
            <td>${a.status}</td>
            <td>${locHtml}</td>
            <td>${a.catatan || '-'}</td>
            <td style="white-space: nowrap;">
              <button class="btn-edit" onclick="openEditAbsensiModal(${a.id})"><i class="fa-solid fa-pen"></i> Edit</button>
              <button class="btn-del" onclick="hapusAbsensi(${a.id}, '${a.karyawan.replace(/'/g, "\\'")}')"><i class="fa-solid fa-trash"></i> Hapus</button>
            </td>
          </tr>
        `;
      }).join('') || '<tr><td colspan="7" style="text-align:center; color:var(--text-muted);">Belum ada data jadwal/absensi pada rentang tanggal ini.</td></tr>';
    }

    function resetAbsensiFilter() {
      document.getElementById('absensi-start-date').value = '';
      document.getElementById('absensi-end-date').value = '';
      renderOwnerAbsensi();
    }

    function renderOwnerChartFromFilter() {
      const start = document.getElementById('chart-start-date').value;
      const end = document.getElementById('chart-end-date').value;
      const sales = filterListByRange(db.penjualan, start, end);
      const buys = filterListByRange(db.pembelian, start, end);
      const omset = sales.reduce((a, t) => a + Number(t.total), 0);
      const kulakan = buys.reduce((a, b) => a + Number(b.total_harga ?? (b.harga_beli * b.jumlah)), 0);
      renderFinancialChart(omset, kulakan, omset - kulakan);
    }

    function resetChartFilter() {
      document.getElementById('chart-start-date').value = '';
      document.getElementById('chart-end-date').value = '';
      renderOwnerChartFromFilter();
    }

    function openMapModal(nama, lat, lng, akurasi) {
      document.getElementById('map-modal-title').innerHTML = `<i class="fa-solid fa-map-location-dot"></i> Lokasi Absen: ${nama}`;
      document.getElementById('map-modal-info').innerText = `Titik lokasi: ${lat}, ${lng}` + (akurasi ? ` (Akurasi ±${akurasi} meter)` : '');
      document.getElementById('map-modal-iframe').src = `https://maps.google.com/maps?q=${lat},${lng}&z=16&output=embed`;
      document.getElementById('map-modal-external').href = `https://maps.google.com/?q=${lat},${lng}`;
      document.getElementById('modal-peta-lokasi').classList.remove('hidden');
    }

    function closeMapModal() {
      document.getElementById('modal-peta-lokasi').classList.add('hidden');
      document.getElementById('map-modal-iframe').src = '';
    }

    function renderFinancialChart(omset, kulakan, profit) {
      const ctx = document.getElementById('financialChart').getContext('2d');
      if (financialChartInstance) financialChartInstance.destroy();

      const actualValues = [omset, kulakan, profit];
      const plotValues = [omset, kulakan, Math.max(0, profit)];

      financialChartInstance = new Chart(ctx, {
        type: 'bar',
        data: {
          labels: ['Total Omset', 'Total Kulakan', 'Perkiraan Keuntungan'],
          datasets: [{
            data: plotValues,
            backgroundColor: ['#c6a052', '#e74c3c', profit >= 0 ? '#2ecc71' : '#e67e22'],
            borderRadius: 6,
          }]
        },
        options: {
          responsive: true,
          maintainAspectRatio: false,
          plugins: {
            legend: { display: false },
            tooltip: {
              callbacks: {
                label: (ctx) => ' ' + formatRupiah(actualValues[ctx.dataIndex])
              }
            }
          },
          scales: {
            y: {
              beginAtZero: true,
              min: 0,
              ticks: {
                color: '#a0a0a0',
                callback: (val) => formatRupiah(val)
              },
              grid: { color: 'rgba(255,255,255,0.06)' }
            },
            x: {
              ticks: { color: '#f0f0f0' },
              grid: { display: false }
            }
          }
        }
      });
    }

    async function simpanProduk(e) {
      e.preventDefault();
      const formData = new FormData();
      const kat = document.getElementById('prod-kategori').value;
      formData.append('nama', document.getElementById('prod-nama').value);
      formData.append('kategori', kat);
      formData.append('satuan', isTobacco(kat) ? 'gram' : document.getElementById('prod-satuan').value);
      formData.append('stok', document.getElementById('prod-stok').value);
      formData.append('harga_beli', parseAngka(document.getElementById('prod-hargabeli').value));
      formData.append('harga_jual', parseAngka(document.getElementById('prod-hargajual').value));
      const halfVal = parseAngka(document.getElementById('prod-hargasetengah').value);
      if (isTobacco(kat) && document.getElementById('prod-hargasetengah').value !== '') {
        formData.append('harga_setengah_ons', halfVal);
      }
      const fileInput = document.getElementById('prod-gambar');
      if (fileInput.files && fileInput.files[0]) {
        formData.append('gambar', fileInput.files[0]);
      }

      try {
        await apiJson('/pos-api/produk', { method: 'POST', body: formData });
        alert('Barang baru berhasil disimpan!');
        e.target.reset();
        document.getElementById('add-preview').src = DEFAULT_IMG;
        syncUnitByCategory('prod');
        await loadOwnerData();
      } catch (err) {
        alert(err.message);
      }
    }

    function openRestockModal(id) {
      const p = db.produk.find(item => item.id == id);
      if (!p) return;
      const tobacco = isTobacco(p.kategori);
      document.getElementById('restock-id').value = p.id;
      document.getElementById('restock-nama').innerText = `${p.nama} (Stok saat ini: ${p.stok} ${p.satuan})`;
      document.getElementById('restock-jumlah-label').innerText = `Jumlah Tambah Stok (${p.satuan})`;
      document.getElementById('restock-harga-label').innerText = tobacco ? 'Harga Modal (Per Ons / 100g)' : `Harga Modal (Per ${p.satuan})`;
      document.getElementById('restock-jumlah').value = '';
      document.getElementById('restock-harga').value = formatAngka(p.harga_beli);
      document.getElementById('restock-catatan').value = '';
      document.getElementById('modal-restock').classList.remove('hidden');
    }

    function closeRestockModal() {
      document.getElementById('modal-restock').classList.add('hidden');
    }

    async function submitRestock(e) {
      e.preventDefault();
      const id = document.getElementById('restock-id').value;
      try {
        await apiJson(`/pos-api/produk/${id}/restock`, {
          method: 'POST',
          body: JSON.stringify({
            jumlah: Number(document.getElementById('restock-jumlah').value),
            harga_beli: parseAngka(document.getElementById('restock-harga').value),
            catatan: document.getElementById('restock-catatan').value,
          }),
        });
        closeRestockModal();
        alert('Stok kulakan berhasil ditambahkan!');
        await loadOwnerData();
      } catch (err) {
        alert(err.message);
      }
    }

    function openEditModal(id) {
      const p = db.produk.find(item => item.id == id);
      if (!p) return;
      document.getElementById('edit-id').value = p.id;
      document.getElementById('edit-nama').value = p.nama;
      const normCat = CAT_ALIAS[(p.kategori || '').toLowerCase()] || p.kategori;
      document.getElementById('edit-kategori').value = normCat;
      document.getElementById('edit-satuan').value = p.satuan;
      document.getElementById('edit-stok').value = p.stok;
      document.getElementById('edit-hargabeli').value = formatAngka(p.harga_beli);
      document.getElementById('edit-hargajual').value = formatAngka(p.harga_jual);
      document.getElementById('edit-hargasetengah').value = formatAngka(p.harga_setengah_ons ?? Math.round(p.harga_jual / 2));
      document.getElementById('edit-gambar').value = '';
      document.getElementById('edit-preview').src = imgSrc(p.gambar);
      syncUnitByCategory('edit');
      document.getElementById('modal-edit-produk').classList.remove('hidden');
    }

    function closeEditModal() {
      document.getElementById('modal-edit-produk').classList.add('hidden');
    }

    async function submitEditProduk(e) {
      e.preventDefault();
      const id = document.getElementById('edit-id').value;
      const kat = document.getElementById('edit-kategori').value;
      const formData = new FormData();
      formData.append('nama', document.getElementById('edit-nama').value);
      formData.append('kategori', kat);
      formData.append('satuan', isTobacco(kat) ? 'gram' : document.getElementById('edit-satuan').value);
      formData.append('stok', document.getElementById('edit-stok').value);
      formData.append('harga_beli', parseAngka(document.getElementById('edit-hargabeli').value));
      formData.append('harga_jual', parseAngka(document.getElementById('edit-hargajual').value));
      if (isTobacco(kat) && document.getElementById('edit-hargasetengah').value !== '') {
        formData.append('harga_setengah_ons', parseAngka(document.getElementById('edit-hargasetengah').value));
      }
      const fileInput = document.getElementById('edit-gambar');
      if (fileInput.files && fileInput.files[0]) {
        formData.append('gambar', fileInput.files[0]);
      }

      try {
        await apiJson(`/pos-api/produk/${id}`, { method: 'POST', body: formData });
        closeEditModal();
        alert('Data produk berhasil diperbarui!');
        await loadOwnerData();
      } catch (err) {
        alert(err.message);
      }
    }

    async function hapusProduk(id, nama) {
      if (!confirm(`Yakin ingin menghapus "${nama}"?`)) return;
      try {
        await apiJson(`/pos-api/produk/${id}`, { method: 'DELETE' });
        alert('Produk berhasil dihapus!');
        await loadOwnerData();
      } catch (err) {
        alert(err.message);
      }
    }

    async function simpanKodeKasir(e) {
      e.preventDefault();
      const code = document.getElementById('setting-kasir-code').value;
      try {
        await apiJson('/pos-api/kasir-code', {
          method: 'POST',
          body: JSON.stringify({ kasir_code: code }),
        });
        alert('Kode masuk kasir berhasil diperbarui!');
      } catch (err) {
        alert(err.message);
      }
    }

    async function simpanAkunOwner(e) {
      e.preventDefault();
      try {
        const res = await apiJson('/pos-api/owner/account', {
          method: 'POST',
          body: JSON.stringify({
            email: document.getElementById('setting-owner-email').value,
            password: document.getElementById('setting-owner-password').value || null,
          }),
        });
        document.getElementById('setting-owner-password').value = '';
        alert(res.message);
      } catch (err) {
        alert(err.message);
      }
    }

    function openEditKulakanModal(id) {
      const b = db.pembelian.find(item => item.id == id);
      if (!b) return;
      const tobacco = b.produk && isTobacco(b.produk.kategori);
      const satuan = b.produk ? b.produk.satuan : '';
      document.getElementById('edit-kulakan-id').value = b.id;
      document.getElementById('edit-kulakan-nama').innerText = b.produk ? b.produk.nama : `Produk #${b.produk_id}`;
      document.getElementById('edit-kulakan-jumlah-label').innerText = `Jumlah Masuk (${satuan})`;
      document.getElementById('edit-kulakan-harga-label').innerText = tobacco ? 'Harga Modal (Per Ons / 100g)' : `Harga Modal (Per ${satuan})`;
      document.getElementById('edit-kulakan-jumlah').value = b.jumlah;
      document.getElementById('edit-kulakan-harga').value = formatAngka(b.harga_beli);
      document.getElementById('edit-kulakan-catatan').value = b.catatan || '';
      document.getElementById('modal-edit-kulakan').classList.remove('hidden');
    }

    function closeEditKulakanModal() {
      document.getElementById('modal-edit-kulakan').classList.add('hidden');
    }

    async function submitEditKulakan(e) {
      e.preventDefault();
      const id = document.getElementById('edit-kulakan-id').value;
      try {
        const res = await apiJson(`/pos-api/kulakan/${id}`, {
          method: 'POST',
          body: JSON.stringify({
            jumlah: Number(document.getElementById('edit-kulakan-jumlah').value),
            harga_beli: parseAngka(document.getElementById('edit-kulakan-harga').value),
            catatan: document.getElementById('edit-kulakan-catatan').value,
          }),
        });
        closeEditKulakanModal();
        alert(res.message);
        await loadOwnerData();
      } catch (err) {
        alert(err.message);
      }
    }

    async function hapusKulakan(id, nama) {
      if (!confirm(`Yakin ingin menghapus riwayat kulakan "${nama}"? Stok produk akan disesuaikan.`)) return;
      try {
        const res = await apiJson(`/pos-api/kulakan/${id}`, { method: 'DELETE' });
        alert(res.message);
        await loadOwnerData();
      } catch (err) {
        alert(err.message);
      }
    }

    function openEditPenjualanModal(id) {
      const t = db.penjualan.find(item => item.id == id);
      if (!t) return;
      document.getElementById('edit-trx-id').value = t.id;
      document.getElementById('edit-trx-kode').innerText = `Nota: ${t.kode_transaksi}`;
      document.getElementById('edit-trx-kasir').value = t.kasir || '';
      document.getElementById('edit-trx-waktu').value = t.waktu || '';
      document.getElementById('edit-trx-metode').value = t.metode_pembayaran || 'Cash';
      document.getElementById('edit-trx-bayar').value = formatAngka(t.bayar || 0);

      const itemsHtml = (t.items || []).map((item, idx) => `
        <div style="display:flex; gap:8px; align-items:center; margin-bottom:8px; background:#202020; padding:8px; border-radius:8px; border:1px solid var(--card-border);">
          <div style="flex:2; font-size:0.85rem;"><b>${item.nama}</b><br><small style="color:var(--text-muted);">${item.satuan}</small></div>
          <div style="flex:1;"><small style="color:var(--text-muted);">Qty</small><input type="number" class="edit-trx-qty" data-idx="${idx}" min="1" value="${item.qty}" oninput="recalcEditTrxTotal()" style="margin-bottom:0;"></div>
          <div style="flex:1.4;"><small style="color:var(--text-muted);">Harga (Rp)</small><input type="text" inputmode="numeric" class="edit-trx-harga" data-idx="${idx}" value="${formatAngka(item.harga_jual)}" oninput="formatRibuanInput(this); recalcEditTrxTotal();" style="margin-bottom:0;"></div>
        </div>
      `).join('');
      document.getElementById('edit-trx-items').innerHTML = itemsHtml;
      recalcEditTrxTotal();
      toggleEditTrxBayar();
      document.getElementById('modal-edit-penjualan').classList.remove('hidden');
    }

    function closeEditPenjualanModal() {
      document.getElementById('modal-edit-penjualan').classList.add('hidden');
    }

    function toggleEditTrxBayar() {
      const m = document.getElementById('edit-trx-metode').value;
      document.getElementById('edit-trx-bayar-wrap').classList.toggle('hidden', m === 'QRIS');
    }

    function recalcEditTrxTotal() {
      const qtys = document.querySelectorAll('.edit-trx-qty');
      const hargas = document.querySelectorAll('.edit-trx-harga');
      let total = 0;
      qtys.forEach((qEl, i) => {
        total += (Number(qEl.value) || 0) * parseAngka(hargas[i].value);
      });
      document.getElementById('edit-trx-total').innerText = formatRupiah(total);
      return total;
    }

    async function submitEditPenjualan(e) {
      e.preventDefault();
      const id = document.getElementById('edit-trx-id').value;
      const metode = document.getElementById('edit-trx-metode').value;
      const total = recalcEditTrxTotal();
      const bayar = metode === 'QRIS' ? total : parseAngka(document.getElementById('edit-trx-bayar').value);
      const qtys = document.querySelectorAll('.edit-trx-qty');
      const hargas = document.querySelectorAll('.edit-trx-harga');
      const items = Array.from(qtys).map((qEl, i) => ({
        qty: Number(qEl.value) || 1,
        harga_jual: parseAngka(hargas[i].value),
      }));

      try {
        await apiJson(`/pos-api/penjualan/${id}`, {
          method: 'POST',
          body: JSON.stringify({
            kasir: document.getElementById('edit-trx-kasir').value,
            waktu: document.getElementById('edit-trx-waktu').value,
            metode_pembayaran: metode,
            bayar: bayar,
            items: items,
          }),
        });
        closeEditPenjualanModal();
        alert('Riwayat penjualan berhasil diperbarui!');
        await loadOwnerData();
      } catch (err) {
        alert(err.message);
      }
    }

    function openEditAbsensiModal(id) {
      const a = db.absensi.find(item => item.id == id);
      if (!a) return;
      document.getElementById('edit-absen-id').value = a.id;
      document.getElementById('edit-absen-karyawan').value = a.karyawan || '';
      const shiftEl = document.getElementById('edit-absen-shift');
      if (!Array.from(shiftEl.options).some(o => o.value === a.shift)) {
        const opt = new Option(a.shift, a.shift);
        shiftEl.add(opt);
      }
      shiftEl.value = a.shift;
      document.getElementById('edit-absen-status').value = a.status || 'Hadir';
      document.getElementById('edit-absen-waktu').value = a.waktu || '';
      document.getElementById('edit-absen-catatan').value = a.catatan || '';
      document.getElementById('modal-edit-absensi').classList.remove('hidden');
    }

    function closeEditAbsensiModal() {
      document.getElementById('modal-edit-absensi').classList.add('hidden');
    }

    async function submitEditAbsensi(e) {
      e.preventDefault();
      const id = document.getElementById('edit-absen-id').value;
      try {
        await apiJson(`/pos-api/absensi/${id}`, {
          method: 'POST',
          body: JSON.stringify({
            karyawan: document.getElementById('edit-absen-karyawan').value,
            shift: document.getElementById('edit-absen-shift').value,
            status: document.getElementById('edit-absen-status').value,
            waktu: document.getElementById('edit-absen-waktu').value,
            catatan: document.getElementById('edit-absen-catatan').value,
          }),
        });
        closeEditAbsensiModal();
        alert('Data absensi berhasil diperbarui!');
        await loadOwnerData();
      } catch (err) {
        alert(err.message);
      }
    }

    async function hapusPenjualan(id, kode) {
      if (!confirm(`Yakin ingin menghapus riwayat penjualan "${kode}"? Stok barang akan dikembalikan.`)) return;
      try {
        const res = await apiJson(`/pos-api/penjualan/${id}`, { method: 'DELETE' });
        alert(res.message);
        await loadOwnerData();
      } catch (err) {
        alert(err.message);
      }
    }

    async function hapusAbsensi(id, nama) {
      if (!confirm(`Yakin ingin menghapus data absensi "${nama}"?`)) return;
      try {
        const res = await apiJson(`/pos-api/absensi/${id}`, { method: 'DELETE' });
        alert(res.message);
        await loadOwnerData();
      } catch (err) {
        alert(err.message);
      }
    }

    function openDetailModal(type) {
      const filtered = getFilteredData();
      const titleEl = document.getElementById('detail-modal-title');
      const bodyEl = document.getElementById('detail-modal-body');

      if (type === 'omset') {
        titleEl.innerText = 'Rincian Total Omset Penjualan';
        const rows = filtered.penjualan.map(t => `
          <tr>
            <td>${t.kode_transaksi}</td>
            <td>${t.waktu}</td>
            <td>${t.kasir}</td>
            <td>${t.metode_pembayaran || 'Cash'}</td>
            <td><b>${formatRupiah(t.total)}</b></td>
          </tr>
        `).join('') || '<tr><td colspan="5" style="text-align:center;">Belum ada transaksi penjualan.</td></tr>';
        bodyEl.innerHTML = `<table><thead><tr><th>Nomor Nota</th><th>Waktu</th><th>Kasir</th><th>Metode</th><th>Total</th></tr></thead><tbody>${rows}</tbody></table>`;
      } else if (type === 'kulakan') {
        titleEl.innerText = 'Rincian Total Pengeluaran Kulakan';
        const rows = filtered.pembelian.map(b => `
          <tr>
            <td>${b.produk ? b.produk.nama : 'Produk #' + b.produk_id}</td>
            <td>${b.jumlah} ${b.produk ? b.produk.satuan : ''}</td>
            <td>${formatRupiah(b.harga_beli)}</td>
            <td><b>${formatRupiah(b.total_harga ?? (b.harga_beli * b.jumlah))}</b></td>
          </tr>
        `).join('') || '<tr><td colspan="4" style="text-align:center;">Belum ada catatan kulakan.</td></tr>';
        bodyEl.innerHTML = `<table><thead><tr><th>Barang</th><th>Jumlah</th><th>Modal</th><th>Total</th></tr></thead><tbody>${rows}</tbody></table>`;
      } else {
        const omset = filtered.penjualan.reduce((a, t) => a + Number(t.total), 0);
        const kulakan = filtered.pembelian.reduce((a, b) => a + Number(b.total_harga ?? (b.harga_beli * b.jumlah)), 0);
        const profit = omset - kulakan;
        titleEl.innerText = 'Rincian Perkiraan Keuntungan Bersih';
        bodyEl.innerHTML = `
          <table>
            <tbody>
              <tr><td>Total Pemasukan Penjualan (Omset)</td><td><b>${formatRupiah(omset)}</b></td></tr>
              <tr><td>Total Pengeluaran Kulakan Barang</td><td><b>${formatRupiah(kulakan)}</b></td></tr>
              <tr><td><b>Selisih (Keuntungan Bersih)</b></td><td><b style="color:${profit >= 0 ? 'var(--success)' : 'var(--danger)'}">${formatRupiah(profit)}</b></td></tr>
            </tbody>
          </table>
        `;
      }

      document.getElementById('modal-detail-keuangan').classList.remove('hidden');
    }

    function closeDetailModal() {
      document.getElementById('modal-detail-keuangan').classList.add('hidden');
    }

    syncUnitByCategory('prod');
    if (currentUser && currentUser.role === 'owner') {
      loadOwnerData();
    }
  </script>
</body>
</html>
