<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Absensi QR - Moro Jodho</title>
  <link rel="icon" type="image/jpeg" href="{{ asset('assets/logo-icon.jpg') }}">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --accent: #d4af62;
      --accent-bright: #f0cc7c;
      --bg: #0b0b0e;
      --surface: rgba(24, 24, 30, 0.8);
      --border: rgba(255, 255, 255, 0.08);
      --text: #f5f5f7;
      --muted: #9898a6;
      --success: #34d399;
      --danger: #f87171;
    }

    * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Plus Jakarta Sans', system-ui, sans-serif; }

    body {
      background-color: var(--bg);
      background-image: radial-gradient(circle at 50% 0%, rgba(212, 175, 98, 0.14), transparent 50%);
      color: var(--text);
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 20px;
    }

    .card {
      background: var(--surface);
      backdrop-filter: blur(20px);
      -webkit-backdrop-filter: blur(20px);
      border: 1px solid var(--border);
      border-radius: 22px;
      padding: 28px 24px;
      width: 100%;
      max-width: 400px;
      box-shadow: 0 24px 48px rgba(0, 0, 0, 0.5);
    }

    .card-head {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 20px;
    }

    .icon-badge {
      width: 44px;
      height: 44px;
      border-radius: 12px;
      background: rgba(212, 175, 98, 0.14);
      color: var(--accent-bright);
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.2rem;
    }

    h2 { font-size: 1.15rem; font-weight: 700; color: var(--text); }
    .sub { font-size: 0.78rem; color: var(--muted); }

    label { font-size: 0.8rem; font-weight: 600; color: var(--muted); display: block; margin-bottom: 6px; }
    input {
      background: rgba(255, 255, 255, 0.04);
      border: 1px solid var(--border);
      color: #fff;
      padding: 11px 14px;
      border-radius: 12px;
      width: 100%;
      margin-bottom: 14px;
      font-size: 0.92rem;
      outline: none;
      transition: border-color 0.2s;
    }
    input:focus { border-color: var(--accent); }

    .loc-pill {
      display: flex;
      align-items: center;
      gap: 8px;
      font-size: 0.8rem;
      color: var(--muted);
      background: rgba(255, 255, 255, 0.03);
      border: 1px solid var(--border);
      padding: 9px 12px;
      border-radius: 10px;
      margin-bottom: 16px;
    }

    .btn {
      background: linear-gradient(135deg, var(--accent-bright), var(--accent));
      color: #111;
      border: none;
      padding: 12px;
      border-radius: 12px;
      font-weight: 700;
      font-size: 0.92rem;
      width: 100%;
      cursor: pointer;
      transition: transform 0.2s, filter 0.2s;
    }
    .btn:hover { transform: translateY(-1px); filter: brightness(1.06); }
  </style>
</head>
<body>
  <div class="card">
    <div class="card-head">
      <div class="icon-badge"><i class="fa-solid fa-qrcode"></i></div>
      <div>
        <h2>Absen {{ $tipe === 'pulang' ? 'Pulang' : 'Masuk' }}</h2>
        <div class="sub">Moro Jodho Tobacco</div>
      </div>
    </div>

    @if (!$valid)
      <p style="color: var(--danger); font-size: 0.88rem;">QR Code sudah tidak berlaku.</p>
    @else
      <form onsubmit="submitQr(event)">
        <label>Nama Kasir</label>
        <input type="text" id="qr-karyawan" value="{{ $currentUser['username'] ?? '' }}" placeholder="Nama Anda" required>
        @if (($currentUser['role'] ?? '') !== 'kasir')
          <label>Kode Kasir</label>
          <input type="password" id="qr-code" placeholder="Kode masuk" required>
        @endif
        <div class="loc-pill" id="qr-loc-status">
          <i class="fa-solid fa-location-crosshairs"></i>
          <span>Mendeteksi lokasi...</span>
        </div>
        <button type="submit" class="btn">Kirim Absen {{ $tipe === 'pulang' ? 'Pulang' : 'Masuk' }}</button>
      </form>
    @endif
  </div>
  <script>
    const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    let coords = { latitude: null, longitude: null, akurasi: null };
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(p => {
        coords.latitude = Number(p.coords.latitude.toFixed(7));
        coords.longitude = Number(p.coords.longitude.toFixed(7));
        coords.akurasi = Math.round(p.coords.accuracy);
        document.getElementById('qr-loc-status').innerHTML = `<i class="fa-solid fa-circle-check" style="color:var(--success)"></i><span style="color:var(--success)">Lokasi terkunci (±${coords.akurasi}m)</span>`;
      }, () => {
        document.getElementById('qr-loc-status').innerHTML = '<i class="fa-solid fa-circle-exclamation"></i><span>Lokasi tidak terdeteksi</span>';
      }, { enableHighAccuracy: true, timeout: 10000 });
    }
    async function submitQr(e) {
      e.preventDefault();
      const res = await fetch('/pos-api/absen-qr', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': CSRF },
        body: JSON.stringify({
          tipe: @json($tipe),
          token: @json($token),
          karyawan: document.getElementById('qr-karyawan').value,
          kasir_code: document.getElementById('qr-code')?.value || null,
          ...coords
        })
      });
      const data = await res.json();
      alert(data.message);
    }
  </script>
</body>
</html>
