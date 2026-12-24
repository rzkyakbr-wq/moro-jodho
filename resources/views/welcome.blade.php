<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Moro Jodho Tobacco</title>
  <link rel="icon" type="image/jpeg" href="{{ asset('assets/logo-icon.jpg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --accent: #d4af62;
      --accent-bright: #f0cc7c;
      --bg: #0b0b0e;
      --surface: rgba(24, 24, 30, 0.72);
      --border: rgba(255, 255, 255, 0.08);
      --border-gold: rgba(212, 175, 98, 0.35);
      --text: #f5f5f7;
      --muted: #9898a6;
      --green: #34d399;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: 'Plus Jakarta Sans', system-ui, sans-serif;
      background-color: var(--bg);
      background-image:
        radial-gradient(circle at 20% 15%, rgba(212, 175, 98, 0.14), transparent 42%),
        radial-gradient(circle at 80% 85%, rgba(52, 211, 153, 0.08), transparent 40%);
      color: var(--text);
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      padding: 32px 20px;
      overflow-x: hidden;
    }

    .brand {
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 14px;
      margin-bottom: 44px;
      animation: fadeUp 0.6s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    .brand-ring {
      padding: 4px;
      border-radius: 50%;
      background: linear-gradient(135deg, var(--accent-bright), rgba(212, 175, 98, 0.15));
      box-shadow: 0 12px 40px rgba(212, 175, 98, 0.25);
    }

    .brand img {
      width: 96px;
      height: 96px;
      border-radius: 50%;
      object-fit: cover;
      display: block;
      border: 3px solid var(--bg);
    }

    .brand h1 {
      font-family: 'Playfair Display', Georgia, serif;
      font-size: clamp(1.75rem, 4vw, 2.35rem);
      font-weight: 800;
      letter-spacing: 0.5px;
      background: linear-gradient(135deg, #fff 20%, var(--accent-bright) 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      text-align: center;
    }

    .brand-loc {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      font-size: 0.82rem;
      color: var(--muted);
      background: rgba(255, 255, 255, 0.04);
      border: 1px solid var(--border);
      padding: 5px 14px;
      border-radius: 999px;
    }

    .cards {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 20px;
      width: 100%;
      max-width: 640px;
      animation: fadeUp 0.7s 0.1s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    @media (max-width: 600px) {
      .cards { gap: 12px; }
      .link-card { padding: 22px 14px; border-radius: 18px; }
      .icon-circle { width: 52px; height: 52px; font-size: 1.3rem; }
      .link-card h2 { font-size: 1rem; }
      .link-card p { font-size: 0.76rem; }
    }

    .link-card {
      position: relative;
      background: var(--surface);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid var(--border);
      border-radius: 22px;
      padding: 32px 24px;
      display: flex;
      flex-direction: column;
      align-items: center;
      gap: 14px;
      text-decoration: none;
      color: var(--text);
      transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1), border-color 0.3s, box-shadow 0.35s;
    }

    .link-card:hover {
      transform: translateY(-6px);
      border-color: var(--border-gold);
      box-shadow: 0 20px 44px rgba(0, 0, 0, 0.55), 0 0 28px rgba(212, 175, 98, 0.12);
    }

    .link-card.owner:hover {
      border-color: rgba(52, 211, 153, 0.4);
      box-shadow: 0 20px 44px rgba(0, 0, 0, 0.55), 0 0 28px rgba(52, 211, 153, 0.12);
    }

    .icon-circle {
      width: 64px;
      height: 64px;
      border-radius: 18px;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.6rem;
      transition: transform 0.3s ease;
    }

    .link-card:hover .icon-circle {
      transform: scale(1.08) rotate(-3deg);
    }

    .icon-customer {
      background: linear-gradient(135deg, rgba(212, 175, 98, 0.2), rgba(212, 175, 98, 0.05));
      color: var(--accent-bright);
      border: 1px solid rgba(212, 175, 98, 0.25);
    }

    .icon-owner {
      background: linear-gradient(135deg, rgba(52, 211, 153, 0.18), rgba(52, 211, 153, 0.04));
      color: var(--green);
      border: 1px solid rgba(52, 211, 153, 0.25);
    }

    .link-card h2 {
      font-size: 1.15rem;
      font-weight: 700;
      letter-spacing: -0.2px;
    }

    .link-card p {
      font-size: 0.85rem;
      color: var(--muted);
      text-align: center;
    }

    .pill-go {
      margin-top: 6px;
      padding: 9px 22px;
      border-radius: 999px;
      font-weight: 700;
      font-size: 0.84rem;
      display: inline-flex;
      align-items: center;
      gap: 8px;
      transition: transform 0.2s, filter 0.2s;
    }

    .link-card:hover .pill-go { transform: translateX(2px); filter: brightness(1.06); }
    .pill-gold { background: linear-gradient(135deg, var(--accent-bright), var(--accent)); color: #111; }
    .pill-green { background: linear-gradient(135deg, #4ade80, var(--green)); color: #091a12; }

    footer {
      margin-top: 48px;
      font-size: 0.76rem;
      color: rgba(152, 152, 166, 0.65);
      animation: fadeUp 0.8s 0.2s cubic-bezier(0.22, 1, 0.36, 1) both;
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(16px); }
      to { opacity: 1; transform: translateY(0); }
    }
  </style>
</head>
<body>

  <div class="brand">
    <div class="brand-ring">
      <img src="{{ asset('assets/logo-icon.jpg') }}" alt="Moro Jodho Tobacco">
    </div>
    <h1>Moro Jodho Tobacco</h1>
    <span class="brand-loc"><i class="fa-solid fa-location-dot" style="color: var(--accent);"></i> Semarang</span>
  </div>

  <div class="cards">
    <a href="{{ route('pos.index') }}" class="link-card">
      <div class="icon-circle icon-customer">
        <i class="fa-solid fa-store"></i>
      </div>
      <h2>Katalog &amp; Kasir</h2>
      <p>Belanja &amp; transaksi toko</p>
      <span class="pill-go pill-gold">Masuk <i class="fa-solid fa-arrow-right"></i></span>
    </a>

    <a href="{{ route('owner.index') }}" class="link-card owner">
      <div class="icon-circle icon-owner">
        <i class="fa-solid fa-chart-pie"></i>
      </div>
      <h2>Owner</h2>
      <p>Stok, kulakan &amp; laporan</p>
      <span class="pill-go pill-green">Masuk <i class="fa-solid fa-arrow-right"></i></span>
    </a>
  </div>

  <footer>&copy; {{ date('Y') }} Moro Jodho Tobacco</footer>

</body>
</html>
