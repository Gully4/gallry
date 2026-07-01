<?php
// =========================================================================
// THE EMPEROR ROYAL SUITE v5.0 - ULTIMATE ENTERPRISE PROTOCOL DESK
// =========================================================================
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$fileJson = 'ucapan.json';
$passwordBenar = 'hamtar'; // Silakan sesuaikan PIN pengaman Anda di sini
$errorMsg = '';

// SECURITY GATEWAY
if (isset($_POST['login'])) {
    $passInput = isset($_POST['password_login']) ? $_POST['password_login'] : '';
    if ($passInput === $passwordBenar) {
        $_SESSION['admin_logged_in'] = true;
    } else {
        $errorMsg = 'Otorisasi Ditolak! Kode perimeter enkripsi tidak valid.';
    }
}

// DESTROY SESSION
if (isset($_GET['aksi']) && $_GET['aksi'] == 'logout') {
    unset($_SESSION['admin_logged_in']);
    session_destroy();
    header("Location: admin.php");
    exit();
}

// REST API KONTROL ENGINE
if (isset($_GET['aksi']) && in_array($_GET['aksi'], ['hapus', 'reset_total'])) {
    header('Content-Type: application/json');
    if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
        echo json_encode(['status' => 'error', 'message' => 'Sesi kedaluwarsa.']);
        exit();
    }

    if ($_GET['aksi'] == 'hapus') {
        $inputData = file_get_contents('php://input');
        $data = json_decode($inputData, true);
        $idHapus = isset($data['id']) ? $data['id'] : null;

        if ($idHapus && file_exists($fileJson)) {
            $databaseLokal = json_decode(file_get_contents($fileJson), true);
            if (is_array($databaseLokal)) {
                $databaseBaru = [];
                foreach ($databaseLokal as $item) {
                    if ($item['id'] == $idHapus) continue;
                    $databaseBaru[] = $item;
                }
                file_put_contents($fileJson, json_encode($databaseBaru, JSON_PRETTY_PRINT));
                echo json_encode(['status' => 'success', 'message' => 'Entri berhasil dieliminasi.']);
                exit();
            }
        }
        echo json_encode(['status' => 'error', 'message' => 'Gagal memproses data.']);
        exit();
    }

    if ($_GET['aksi'] == 'reset_total') {
        if (file_put_contents($fileJson, json_encode([]))) {
            echo json_encode(['status' => 'success', 'message' => 'Basis data berhasil dibersihkan total.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal membersihkan data.']);
        }
        exit();
    }
}

// SYNC DATA DATA
$daftarUcapan = [];
$totalHadir = 0;
$totalAbsen = 0;
$totalVvip = 0;
$totalVip = 0;

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    if (file_exists($fileJson)) {
        $daftarUcapan = json_decode(file_get_contents($fileJson), true);
        if (!is_array($daftarUcapan)) $daftarUcapan = [];
    }
    foreach ($daftarUcapan as $item) {
        if (isset($item['kehadiran']) && $item['kehadiran'] == 'Hadir') {
            $totalHadir++;
        } else {
            $totalAbsen++;
        }
        
        $namaLower = strtolower($item['nama']);
        if (preg_match('/(prof|dr|ir|jenderal|kombes|mayor|letkol|kolonel|menteri|gubernur|bupati|walikota|vip|raden|tengku|tan sri|dato)/', $namaLower)) {
            $totalVvip++;
        } elseif (preg_match('/(bapak|ibu|h\.|hj\.|st\.|sh\.|md\.)/', $namaLower)) {
            $totalVip++;
        }
    }
    $daftarUcapan = array_reverse($daftarUcapan);
}

$totalRespon = count($daftarUcapan);
$persenHadir = $totalRespon > 0 ? round(($totalHadir / $totalRespon) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="id" data-bs-theme="dark">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>The Emperor Royal Suite v5.0 - Control Panel</title>
  
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>

  <style>
    :root { 
      --royal-gold: #d4af37; 
      --deep-void: #04070a;
      --glass-panel: rgba(10, 15, 22, 0.93);
      --neon-gold: #fff3cd;
    }

    body { 
      background: radial-gradient(circle at top right, #0f1924, var(--deep-void)); 
      font-family: 'Plus Jakarta Sans', sans-serif; 
      min-height: 100vh;
    }
    
    .royal-heading { font-family: 'Cinzel', serif; font-weight: 700; letter-spacing: 2px; }
    .gold-gradient-text { 
      background: linear-gradient(135deg, #fffcf0, var(--royal-gold), #aa7c11); 
      -webkit-background-clip: text; 
      -webkit-text-fill-color: transparent; 
    }

    .executive-card { 
      background: var(--glass-panel); 
      border: 1px solid rgba(212, 175, 55, 0.25); 
      border-radius: 14px; 
      backdrop-filter: blur(25px); 
      box-shadow: 0 30px 60px rgba(0,0,0,0.5);
    }

    .btn-executive {
      background: linear-gradient(135deg, #fff0b3, var(--royal-gold));
      color: #000; font-weight: 700; letter-spacing: 0.5px; border: none; border-radius: 6px; padding: 12px 24px; transition: all 0.3s;
    }
    .btn-executive:hover { transform: translateY(-1px); box-shadow: 0 8px 25px rgba(212,175,55,0.4); color: #000; }

    .table-executive { color: #fff !important; margin: 0; }
    .table-executive th { color: var(--royal-gold) !important; border-bottom: 2px solid rgba(212,175,55,0.3) !important; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1.5px; padding: 16px; }
    .table-executive td { border-bottom: 1px solid rgba(255,255,255,0.02) !important; padding: 16px; vertical-align: middle; }

    .badge-vvip { background: linear-gradient(135deg, #8a1a1a, #b8860b); color: #fff; border: 1px solid var(--royal-gold); font-size: 0.65rem; font-weight: 900; padding: 5px 10px; border-radius: 4px; letter-spacing: 1px; box-shadow: 0 0 10px rgba(212,175,55,0.3); }
    .badge-vip { background: rgba(212,175,55,0.1); color: var(--neon-gold); border: 1px solid rgba(212,175,55,0.4); font-size: 0.65rem; font-weight: 600; padding: 5px 10px; border-radius: 4px; }
    .badge-present { color: #2ecc71; background: rgba(46,204,113,0.1); border: 1px solid rgba(46,204,113,0.3); padding: 5px 12px; border-radius: 6px; font-weight: 700; font-size: 0.72rem; }
    .badge-absent { color: #e74c3c; background: rgba(231,76,60,0.1); border: 1px solid rgba(231,76,60,0.3); padding: 5px 12px; border-radius: 6px; font-weight: 700; font-size: 0.72rem; }
    
    .form-control, .form-select { background: rgba(0,0,0,0.3); border: 1px solid rgba(212, 175, 55, 0.3); color: #fff; padding: 12px 16px; border-radius: 6px; }
    .form-control:focus, .form-select:focus { background: rgba(0,0,0,0.5); box-shadow: 0 0 15px rgba(212,175,55,0.3); border-color: var(--royal-gold); color: #fff; }
    
    .progress { background-color: rgba(255,255,255,0.05); height: 8px; border-radius: 10px; }
    .progress-bar { background: linear-gradient(90deg, #d4af37, #fff0b3); }
    
    .highlight-gold { background: rgba(212,175,55,0.25) !important; transition: all 0.3s ease; }
    
    /* QR Mass Print Display */
    .qr-print-block { display: none; text-align: center; padding: 20px; border: 1px dashed #000; margin: 10px; float: left; width: 30%; color: #000; background: #fff; }
    @media print {
      .no-print, .no-print *, .progress, .btn, .card { display: none !important; }
      body { background: #fff !important; color: #000 !important; padding: 0 !important; }
      .executive-card { border: none !important; background: transparent !important; box-shadow: none !important; }
      .table-executive { color: #000 !important; }
      .table-executive th, .table-executive td { color: #000 !important; border-bottom: 1px solid #000 !important; }
      .qr-print-block { display: block !important; }
    }
  </style>
</head>
<body>

  <div class="container py-5" id="mainWorkspace">
    
    <!-- PHASE 1: GATE DOOR LOCK -->
    <?php if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true): ?>
      <div class="card executive-card p-5 mx-auto mt-5 text-center" style="max-width: 450px; border-top: 5px solid var(--royal-gold);">
        <div class="mb-3"><i class="fa-solid fa-crown fa-3x text-warning" style="filter: drop-shadow(0 0 15px var(--royal-gold));"></i></div>
        <h3 class="royal-heading gold-gradient-text mb-1">EMPEROR CORE ACCESS</h3>
        <p class="text-muted small mb-4">Secured Verification Protocol - Ilham & Tarisa</p>

        <?php if (!empty($errorMsg)): ?>
          <script>Swal.fire({ icon: 'error', title: 'Otorisasi Gagal', text: '<?php echo $errorMsg; ?>', confirmButtonColor: '#d4af37' });</script>
        <?php endif; ?>

        <form method="POST" action="admin.php">
          <div class="mb-4 text-start">
            <label class="form-label text-white-50 small fw-bold">Master Security Token PIN</label>
            <input type="password" name="password_login" class="form-control text-center py-3 font-monospace" placeholder="••••••••" style="letter-spacing: 8px;" required autofocus>
          </div>
          <button type="submit" name="login" class="btn btn-executive w-100 py-3 text-uppercase">Authorize & Unlock</button>
        </form>
      </div>

    <!-- PHASE 2: SYSTEM MANAGEMENT CENTER -->
    <?php else: ?>

      <!-- HEADER TOPBAR INTERACTIVE -->
      <div class="d-flex flex-column flex-xl-row justify-content-between align-items-xl-center mb-4 gap-3 no-print">
        <div>
          <div class="d-flex align-items-center gap-2 mb-1">
            <span class="badge bg-dark text-warning border border-warning px-2 py-1 font-monospace" style="font-size: 0.65rem;">System Level: Emperor Ultimate Core v5.0</span>
            <div id="realtimeClockDisplay" class="text-warning small font-monospace fw-bold" style="font-size:0.75rem;"></div>
          </div>
          <h2 class="royal-heading gold-gradient-text m-0" style="font-size: 2rem;">EMPEROR PROTOCOL CONTROL</h2>
          <p class="text-muted m-0 small">Kompilasi Manifestasi Agung Tamu & Doa Restu: <span class="text-light fw-bold">Ilham & Tarisa</span></p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
          <button class="btn btn-sm btn-outline-light px-3" onclick="exportDataToCsv()"><i class="fa-solid fa-file-excel text-success me-1"></i> CSV</button>
          <button class="btn btn-sm btn-outline-light px-3" onclick="window.print()"><i class="fa-solid fa-print text-info me-1"></i> Cetak Tabel</button>
          <button class="btn btn-sm btn-outline-warning px-3" onclick="printAllTickets()"><i class="fa-solid fa-ticket me-1"></i> Cetak Massal QR Tiket</button>
          <button class="btn btn-sm btn-outline-success px-3" onclick="printKitchenManifest()"><i class="fa-solid fa-utensils me-1"></i> Log Katering</button>
          <button class="btn btn-sm btn-outline-danger px-3" onclick="purgeSystemData()"><i class="fa-solid fa-circle-radiation me-1"></i> Purge DB</button>
          <a href="admin.php?aksi=logout" class="btn btn-sm btn-dark border-secondary px-3"><i class="fa-solid fa-power-off text-danger"></i> Lock</a>
        </div>
      </div>

      <!-- ANALYTICS GRID MATRIX METRICS -->
      <div class="row g-3 mb-4">
        <div class="col-12 col-xl-8 d-flex flex-column justify-content-between gap-3">
          <div class="card executive-card p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <span class="text-muted small fw-bold">Presentase Kehadiran Konfirmasi RSVP</span>
              <span class="text-warning fw-bold font-monospace"><?php echo $persenHadir; ?>% Terkonfirmasi Datang</span>
            </div>
            <div class="progress">
              <div class="progress-bar" role="progressbar" style="width: <?php echo $persenHadir; ?>%"></div>
            </div>
          </div>

          <div class="row g-2">
            <div class="col-6 col-md-3">
              <div class="card executive-card p-3 text-center">
                <span class="text-muted d-block small mb-1 fw-bold">Total Respon</span>
                <h3 class="m-0 font-monospace gold-gradient-text fw-bold"><?php echo $totalRespon; ?></h3>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="card executive-card p-3 text-center border-bottom border-3 border-success">
                <span class="text-muted d-block small mb-1 fw-bold">Sinyal Hadir</span>
                <h3 class="m-0 text-success font-monospace fw-bold"><?php echo $totalHadir; ?></h3>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="card executive-card p-3 text-center border-bottom border-3 border-danger">
                <span class="text-muted d-block small mb-1 fw-bold">Sinyal Absen</span>
                <h3 class="m-0 text-danger font-monospace fw-bold"><?php echo $totalAbsen; ?></h3>
              </div>
            </div>
            <div class="col-6 col-md-3">
              <div class="card executive-card p-3 text-center border-bottom border-3 border-warning">
                <span class="text-muted d-block small mb-1 fw-bold">Deteksi VIP/VVIP</span>
                <h3 class="m-0 text-warning font-monospace fw-bold"><?php echo ($totalVvip + $totalVip); ?></h3>
              </div>
            </div>
          </div>
        </div>

        <div class="col-12 col-xl-4">
          <div class="card executive-card p-3 h-100 d-flex align-items-center justify-content-center" style="min-height: 150px;">
            <canvas id="executiveMetricsChart" style="max-width: 130px; max-height: 130px;"></canvas>
          </div>
        </div>
      </div>

      <!-- 20 PILIHAN KATEGORI TATA KRAMA PROTOKOLER (SUPER MEGAH, PANJANG, WAWH & BERWIBAWA) -->
      <div class="card executive-card p-4 mb-4 no-print">
        <h5 class="royal-heading gold-gradient-text mb-3"><i class="fa-brands fa-whatsapp me-2 text-success"></i> Master Generator Pesan Blast WhatsApp Protokoler Agung</h5>
        <div class="row g-3">
          <div class="col-md-4">
            <label class="form-label text-white-50 small fw-bold">Nama Tamu Agung Kehormatan</label>
            <input type="text" id="waRecipientName" class="form-control" placeholder="Contoh: Bapak Prof. Dr. Ir. H. Joko Susilo, M.B.A.">
          </div>
          <div class="col-md-5">
            <label class="form-label text-white-50 small fw-bold">Kategori Tata Krama Protokoler & Strata Sosial</label>
            <select id="textStyleSelector" class="form-select">
              <option value="1">1. Edisi Luhur Karuhun & Pejabat Negara (Super Panjang & Agung)</option>
              <option value="2">2. Edisi Korporat & Jajaran Manajemen Eksekutif (Formal Berbobot)</option>
              <option value="3">3. Edisi Khidmat Islami & Penghormatan Ulama (Penuh Doa Agung)</option>
              <option value="4">4. Edisi Kerabat Ningrat & Tokoh Adat Luhur (Krama Inggil/Sopan)</option>
              <option value="5">5. Edisi Mitra Bisnis, Kolega Vendor & Sahabat Saham (Profesional)</option>
              <option value="6">6. Edisi Guru, Dosen & Pendidik Kehormatan (Sanjungan Takzim)</option>
              <option value="7">7. Edisi Keluarga Besar Trah & Silsilah Leluhur (Penuh Hormat Kekerabatan)</option>
              <option value="8">8. Edisi Rekan Sejawat, Instansi Resmi & Kedinasan (Protokoler Kaku)</option>
              <option value="9">9. Edisi Untaian Syukur Berkah Doa & Shalawat (Religius Khusyuk)</option>
              <option value="10">10. Edisi Tokoh Masyarakat, Sesepuh & Pinisepuh (Bahasa Penghormatan Luhur)</option>
              <option value="11">11. Edisi Kolega Dokter, Profesor & Kaum Cendekiawan (Akademis Formal)</option>
              <option value="12">12. Edisi Senior Organisasi, Ikatan Alumni & Korps (Wibawa & Respek)</option>
              <option value="13">13. Edisi Khidmat Kristiani / Doa Kasih Kudus (Anggun & Penuh Kedamaian)</option>
              <option value="14">14. Edisi Bahasa Indonesia Baku Kerajaan Moderen (Megah Sastra Indonesia)</option>
              <option value="15">15. Edisi Penghormatan Anggota TNI / POLRI / Purnawirawan (Gagah & Resmi)</option>
              <option value="16">16. Edisi Undangan Spesial Sakral Walimatul 'Ursy (Full Arab-Indo Formal)</option>
              <option value="17">17. Edisi Ungkapan Terpuji & Harapan Bahagia (Sopan Menyentuh Sanubari)</option>
              <option value="18">18. Edisi Kolega Internasional / Diplomatik (Bilingual Inggris-Indonesia Formal)</option>
              <option value="19">19. Edisi Rasa Hormat Tanpa Batas Ruang (Sopan Santun Kalangan Atas)</option>
              <option value="20">20. Edisi Penutup Kehormatan Tertinggi (Paling Panjang, Khidmat & Sempurna)</option>
            </select>
          </div>
          <div class="col-md-3 d-flex align-items-end">
            <button class="btn btn-executive w-100 py-2.5" onclick="processSupremeEmperorEngine()"><i class="fa-solid fa-copy me-1"></i> Copy Pesan Agung</button>
          </div>
        </div>
      </div>

      <!-- FILTER CONTROLLER BAR -->
      <div class="card executive-card p-3 mb-4 no-print">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
          <div class="w-100" style="max-width: 500px;">
            <input type="text" id="liveSearchInput" class="form-control" placeholder="Cari nama tamu (Sistem otomatis memberi highlight emas)..." onkeyup="executeSearchFilter()">
          </div>
          <div>
            <div class="btn-group" role="group">
              <button class="btn btn-sm btn-executive px-4" onclick="applyTableCategoryFilter('ALL')">Semua Manifest</button>
              <button class="btn btn-sm btn-outline-success px-3" onclick="applyTableCategoryFilter('HADIR')">🟢 Hadir</button>
              <button class="btn btn-sm btn-outline-danger px-3" onclick="applyTableCategoryFilter('ABSEN')">🔴 Absen</button>
            </div>
          </div>
        </div>
      </div>

      <!-- DATA LEDGER TABLE -->
      <div class="card executive-card p-0 overflow-hidden shadow-lg">
        <div class="table-responsive">
          <table class="table table-executive align-middle text-nowrap" id="executiveMasterTable">
            <thead>
              <tr>
                <th>Waktu Log</th>
                <th>Nama Tamu Undangan</th>
                <th>Klasifikasi Protokol</th>
                <th>Status RSVP</th>
                <th>Untaian Doa Restu & Harapan Agung</th>
                <th class="text-center no-print">Aksi Komando</th>
              </tr>
            </thead>
            <tbody>
              <?php if (empty($daftarUcapan)): ?>
                <tr class="data-row-suite"><td colspan="6" class="text-center text-muted py-5 font-monospace">Belum ada rekaman konfirmasi data RSVP masuk.</td></tr>
              <?php else: ?>
                <?php foreach ($daftarUcapan as $item): 
                  $tier = 'REGULER';
                  $namaLower = strtolower($item['nama']);
                  if (preg_match('/(prof|dr|ir|jenderal|kombes|mayor|letkol|kolonel|menteri|gubernur|bupati|walikota|vip|raden|tengku|tan sri|dato)/', $namaLower)) {
                      $tier = 'VVIP';
                  } elseif (preg_match('/(bapak|ibu|h\.|hj\.|st\.|sh\.|md\.)/', $namaLower)) {
                      $tier = 'VIP';
                  }
                ?>
                  <tr class="data-row-suite" data-id="<?php echo $item['id']; ?>" data-kehadiran="<?php echo $item['kehadiran'] == 'Hadir' ? 'HADIR' : 'ABSEN'; ?>">
                    <td class="text-muted small font-monospace" style="opacity: 0.5; font-size: 0.72rem;"><?php echo $item['waktu']; ?></td>
                    <td class="guest-name-cell" style="font-weight: 600; color: #f3e5ab;"><?php echo htmlspecialchars($item['nama']); ?></td>
                    <td>
                      <?php if($tier == 'VVIP'): ?>
                        <span class="badge-vvip"><i class="fa-solid fa-crown me-1"></i> HIGH VVIP</span>
                      <?php elseif($tier == 'VIP'): ?>
                        <span class="badge-vip"><i class="fa-solid fa-star me-1"></i> VIP TIER</span>
                      <?php else: ?>
                        <span class="text-muted small" style="font-size:0.75rem;">Default Tier</span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <span class="<?php echo $item['kehadiran'] == 'Hadir' ? 'badge-present' : 'badge-absent'; ?>">
                        <?php echo $item['kehadiran'] == 'Hadir' ? '✓ HADIR' : '✕ ABSEN'; ?>
                      </span>
                    </td>
                    <td style="max-width: 400px; white-space: normal; font-size: 0.85rem; line-height: 1.6; color: rgba(255,255,255,0.85);">
                      "<?php echo htmlspecialchars($item['ucapan']); ?>"
                    </td>
                    <td class="text-center no-print">
                      <div class="d-flex justify-content-center gap-2">
                        <button class="btn btn-sm btn-link p-0 text-info text-decoration-none" onclick="generateQrAccessGate('<?php echo $item['id']; ?>', '<?php echo addslashes($item['nama']); ?>')"><i class="fa-solid fa-qrcode me-1"></i> Tiket</button>
                        <a href="https://api.whatsapp.com/send?text=Yth.%20*<?php echo urlencode($item['nama']); ?>*,%20Mewakili%20seluruh%20Keluarga%20Besar%20Kedua Mempelai,%20kami%20mengaturkan%20rasa%20terima%20kasih%20dan%20apresiasi%20setinggi-tingginya%20atas%20perkenan%20waktu%20Bapak%2FIbu%20dalam%20mengisi%20konfirmasi%20kehadiran%20serta%20menitipkan%20untaian%20doa%20restu%20yang%20amat%20berharga.%20Kehadiran%20Bapak%2FIbu%20merupakan%20kehormatan%20agung%20dan%20lembaran%20berkah%20bagi%20pernikahan%20kami.%20Hormat%20Takzim%20Kami,%20Ilham%20%26%20Tarisa" target="_blank" class="btn btn-sm btn-link p-0 text-success text-decoration-none"><i class="fa-brands fa-whatsapp me-1"></i> Balas Luhur</a>
                        <button class="btn btn-sm btn-link p-0 text-danger text-decoration-none" onclick="deleteSingleRecord('<?php echo $item['id']; ?>', '<?php echo addslashes($item['nama']); ?>')"><i class="fa-regular fa-trash-can"></i> Hapus</button>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- INVISIBLE COMPONENT: DATA CETAK MASAL QR CODE TIKET (ONLY VISIBLE WHEN PRINTED) -->
      <div id="qrMassPrintContainer" class="d-none d-print-block">
        <h2 style="text-align:center; margin-bottom:30px; font-family:serif;">DAFTAR QR CODE CHECK-IN TAMU</h2>
        <?php foreach ($daftarUcapan as $item): ?>
          <div class="qr-print-block">
            <p style="font-size:11px; margin:0 0 5px 0; font-weight:bold;"><?php echo htmlspecialchars($item['nama']); ?></p>
            <div class="qr-zone" data-id="<?php echo $item['id']; ?>" style="display:inline-block; background:#fff; padding:5px;"></div>
            <p style="font-size:9px; margin:5px 0 0 0; color:#666;">ID: AUTH-PASS-<?php echo $item['id']; ?></p>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- SYSTEM ENGINE PROCESSOR SCRIPT -->
      <script>
        // LIVE TIME CLOCK ENGINE
        function initSystemClock() {
          const now = new Date();
          document.getElementById('realtimeClockDisplay').innerText = "📅 " + now.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }) + " | 🕒 " + now.toLocaleTimeString('id-ID') + " WIB";
        }
        setInterval(initSystemClock, 1000);
        initSystemClock();

        // ANALYTICS GRAPH
        const ctxElement = document.getElementById('executiveMetricsChart').getContext('2d');
        new Chart(ctxElement, {
            type: 'doughnut',
            data: {
                labels: ['Hadir', 'Absen'],
                datasets: [{ data: [<?php echo $totalHadir; ?>, <?php echo $totalAbsen; ?>], backgroundColor: ['#2ecc71', '#e74c3c'], borderWidth: 0 }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
        });

        // MASAL TICKETS CONVERT GENERATOR
        function printAllTickets() {
          const qrZones = document.querySelectorAll('.qr-zone');
          qrZones.forEach(zone => {
            if(!zone.hasChildNodes()) {
              new QRCode(zone, { text: "PASS-AUTH-GATE-" + zone.getAttribute('data-id'), width: 90, height: 90 });
            }
          });
          window.print();
        }

        // 20 TEMPLATE PROTOKOLER AGUNG ENGINE SYSTEM (PANJANG, MEGAH & FULL TATA KRAMA)
        function processSupremeEmperorEngine() {
          const recipient = document.getElementById('waRecipientName').value.trim();
          const category = document.getElementById('textStyleSelector').value;
          
          if(!recipient) {
            Swal.fire({ icon: 'warning', text: 'Mohon isi Nama Tamu Agung terlebih dahulu.', confirmButtonColor: '#d4af37' });
            return;
          }

          const baseDomainUrl = window.location.href.replace('admin.php', 'index.html');
          const linkUrl = `${baseDomainUrl}?to=${encodeURIComponent(recipient)}`;
          let txt = '';

          // COMPILING 20 SUPREME TEXT TEMPLATES
          switch(category) {
            case "1":
              txt = `Bismillahirrahmanirrahim.\nAssalamu'alaikum Warahmatullahi Wabarakatuh.\n\nKepada Yang Terhormat/Mulia,\n*${recipient}*\n\nSeiring dengan untaian puji dan syukur kehadirat Allah SWT, serta dengan segala kerendahan hati dan keluhuran budi, perkenankanlah kami menyampaikan kabar bahagia mengenai jalinan suci tali pernikahan putra-putri kami.\n\nAtas dasar taqwa dan memohon ridho Ilahi, kami bermaksud mengundang Bapak/Ibu/Saudara/i untuk berkenan melangkah mendatangi Majelis Pernikahan agung kami, guna memberikan doa restu serta kesaksian suci bagi kedua mempelai.\n\nLembaran kartu undangan fisik, rincian protokoler acara, peta lokasi, serta formulir reservasi kehadiran dapat diakses secara resmi melalui tautan aman di bawah ini:\n${linkUrl}\n\nKehadiran Bapak/Ibu/Saudara/i merupakan sebuah mahkota penghormatan, kebahagiaan sejati, serta untaian berkah yang tak terhingga bagi kami sekeluarga.\n\nAtas segala perhatian, keluhuran waktu, dan keikhlasan doa restu yang Anda limpahkan, kami haturkan sembah terima kasih yang sedalam-dalamnya.\n\nWassalamu'alaikum Warahmatullahi Wabarakatuh.\n\nHormat Takzim Kami,\n*Keluarga Besar Ilham & Tarisa*`;
              break;
            case "2":
              txt = `Selamat Pagi/Siang,\nSalam sejahtera bagi kita semua.\n\nKepada Yang Terhormat,\n*${recipient}*\nJajaran Manajemen Eksekutif & Rekan Korporat\n\nSemoga Bapak/Ibu senantiasa berada dalam kesuksesan, kesehatan optimal, dan lindungan Tuhan Yang Maha Esa.\n\nBersama ini, tanpa mengurangi rasa hormat kami yang mendalam, kami bermaksud menyampaikan undangan resmi atas pernikahan kami, Ilham & Tarisa. Kehadiran Anda sebagai mitra dan figur yang kami hormati, merupakan pilar kebahagiaan tersendiri bagi kami dalam memulai babak kehidupan baru ini.\n\nInformasi lengkap mengenai jadwal kegiatan, peta lokasi integrasi navigasi digital, serta sistem reservasi kehadiran elektronik dapat Anda saksikan melalui tautan di bawah ini:\n${linkUrl}\n\nMerupakan apresiasi tertinggi dan kehormatan besar bagi instansi kami sekeluarga apabila Bapak/Ibu berkenan meluangkan waktu untuk hadir memberikan dukungan moril dan doa restu.\n\nDemikian undangan resmi ini kami sampaikan. Atas atensi dan profesionalisme Bapak/Ibu, kami mengucapkan terima kasih yang sebesar-besarnya.\n\nHormat kami,\n*Ilham & Tarisa*`;
              break;
            case "3":
              txt = `Assalamu'alaikum Warahmatullahi Wabarakatuh.\n\nSalam takzim teriring doa kami haturkan kepada Yang Terhormat,\n*${recipient}*\n\nSemoga Allah SWT senantiasa melimpahkan rahmat, taufik, serta perlindungan-Nya kepada Bapak/Ibu sekeluarga dalam menjalankan aktivitas sehari-hari. Amin.\n\nDengan memohon ridho dan rahmat-Nya, kami bermaksud menyelenggarakan syukuran Walimatul 'Ursy pernikahan putra-putri kami, Ilham & Tarisa. Kehadiran Bapak/Ibu/Saudara/i untuk bersilaturahmi dan memberikan doa restu luhur adalah sebuah berkah spiritual yang teramat bernilai tinggi bagi keluarga kami.\n\nDetail lengkap mengenai waktu, protokol kesehatan, serta konfirmasi kehadiran (RSVP) digital telah kami sediakan pada alamat web resmi berikut:\n${linkUrl}\n\nTiada untaian kata yang sanggup mewakili kebahagiaan kami selain rasa syukur mendalam atas keringanan langkah Bapak/Ibu untuk hadir. Semoga Allah SWT membalas setiap kebaikan Anda dengan pahala yang berlipat ganda.\n\nWassalamu'alaikum Warahmatullahi Wabarakatuh.\n\nHormat takzim dan doa,\n*Keluarga Besar Ilham & Tarisa*`;
              break;
            case "4":
              txt = `Bismillah.\nSalam Hormat dan Tabik Takzim sekeranjang penuh kami haturkan dumateng Yang Terhormat,\n*${recipient}*\nSesepuh, Tokoh Adat, beserta Sanak Kerabat Trah Luhur.\n\nMembuka lembaran pesan ini, tanpa mengurangi rasa hormat dan tata krama karuhun, kami sekeluarga besar bermaksud menghaturkan serat ulem/undangan dumateng Bapak/Ibu. Atas berkah ketetapan Gusti Yang Maha Kuasa, kami hendak mengunduh mantu pernikahan suci ananda Ilham & Tarisa.\n\nSebagai pengikat tali silaturahmi yang kokoh antar trah kerabat, kami sangat mengharapkan Bapak/Ibu saged rawuh (berkenan hadir) memeriahkan pasamuan agung punika. Rincian ulem digital, titi mangsa, dan map papan pangg दुसऱ्या saged dipun-pirsani wonten link punika:\n${linkUrl}\n\nSembah suwun mergi kerawuhan kaliyan donga pangestu panjenengan sedaya badhe dados jimat keberkahan kagem penganten kekalih.\n\nMatur sembah nuwun.\n*Saking Keluarga Ageng Ilham & Tarisa*`;
              break;
            case "5":
              txt = `Dear *${recipient}*,\nBusiness Partner & Distinguished Guest.\n\nKami mendoakan agar portfolio bisnis, kesehatan, dan kesejahteraan Anda selalu berada dalam grafik performa terbaik.\n\nDi luar konteks profesionalisme kerja, dengan penuh rasa hormat, kami ingin membagikan momen kebahagiaan personal kami. Kami mengundang Anda untuk menghadiri perayaan resepsi pernikahan Ilham & Tarisa, yang bagi kami Anda adalah bagian penting dari perjalanan relasi ini.\n\nUntuk kenyamanan koordinasi jadwal, Anda dapat memeriksa rincian agenda, akomodasi, serta melakukan RSVP instan melalui tautan di bawah ini:\n${linkUrl}\n\nKehadiran Anda akan menambah nilai kebahagiaan dan optimisme kami dalam melangkah ke fase hidup yang baru. Terima kasih atas dukungan profesional dan personal yang selalu Anda berikan.\n\nWarm regards,\n*Ilham & Tarisa*`;
              break;
            case "6":
              txt = `Assalamu'alaikum Warahmatullahi Wabarakatuh.\nHormat takzim dan rasa hormat yang mendalam kami haturkan kepada Yang Terhormat,\n*${recipient}*\nBapak/Ibu Guru & Pendidik Kehormatan.\n\nSebagai sosok yang telah memberikan pelita ilmu dan tuntunan akhlak mulia dalam perjalanan hidup kami, adalah sebuah impian besar bagi kami untuk bisa menghadirkan Bapak/Ibu di hari paling bersejarah dalam hidup kami.\n\nDengan penuh rasa ta'dzim, kami mengundang Bapak/Ibu untuk menghadiri perayaan pernikahan Ilham & Tarisa. Doa restu langsung dari guru kami adalah restu yang amat kami idam-idamkan demi keberkahan rumah tangga kami.\n\nSegala detail pelaksanaan acara dan konfirmasi kehadiran dapat diakses melalui link undangan berikut:\n${linkUrl}\n\nTerima kasih yang tiada terhingga atas segala limpahan ilmu, waktu, dan restu yang selalu Bapak/Ibu berikan kepada kami.\n\nWassalamu'alaikum Warahmatullahi Wabarakatuh.\n\nHormat takzim murid Anda,\n*Ilham & Tarisa*`;
              break;
            case "7":
              txt = `Bismillah, Assalamu'alaikum Wr. Wb.\n\nKepada Yang Kami Hormati, Seluruh Sesepuh dan Kerabat Trah Keluarga Besar,\nKhususnya Kepada *${recipient}*\n\nMewakili mufakat dan rasa hormat dari segenap pemangku keluarga, kami bermaksud mengabarkan bahwa putra-putri kita, Ilham & Tarisa, akan segera dipersatukan dalam ikatan suci pernikahan.\n\nTanpa mengurangi tata krama kekeluargaan, kami memohon kehadiran serta doa restu dari seluruh keluarga besar sekalian pada hari bahagia tersebut. Tautan informasi acara serta konfirmasi keluarga dapat diakses di bawah ini:\n${linkUrl}\n\nKehadiran kerabat sekalian adalah wujud keutuhan dan kekuatan silsilah keluarga kita. Terima kasih atas doa, bimbingan, dan dukungan yang tak pernah putus.\n\nHormat kami sekeluarga,\n*Ilham & Tarisa*`;
              break;
            case "8":
              txt = `Pemberitahuan Undangan Resmi Protokoler Kedinasan.\n\nKepada Yang Terhormat,\n*${recipient}*\nBeserta Jajaran Instansi / Kesatuan\n\nMenunjuk pada rencana pelaksanaan upacara dan resepsi pernikahan sipil/kolegial, bersama ini kami sampaikan undangan formal pernikahan antara Ilham & Tarisa.\n\nAcara akan diselenggarakan dengan mengikuti tata urutan protokoler resmi yang telah ditetapkan. Guna memastikan ketertiban manifestasi daftar tamu kedinasan, mohon kiranya Bapak/Ibu dapat meninjau jadwal serta mengisi konfirmasi kehadiran pada link resmi berikut:\n${linkUrl}\n\nKehadiran Bapak/Ibu merupakan kehormatan tinggi bagi korps dan keluarga besar kami. Demikian untuk menjadi maklum, terima kasih.\n\nHormat Kami,\n*Panitia Pelaksana Pernikahan Ilham & Tarisa*`;
              break;
            case "9":
              txt = `Assalamu'alaikum Wr. Wb.\nTeriring untaian shalawat dan salam kepada Baginda Rasulullah SAW.\n\nKepada Yang Mulia dan Dirahmati Allah SWT,\n*${recipient}*\n\nSegala puji bagi Allah yang mengikat hati hamba-Nya dengan jalinan sakinah. Atas petunjuk-Nya, kami bermaksud mengharap keberkahan langkah kaki Bapak/Ibu untuk menghadiri akad dan walimah pernikahan Ilham & Tarisa.\n\nTautan permohonan kehadiran dan doa khusyuk dapat diakses melalui:\n${linkUrl}\n\nMari bersama-sama menengadahkan tangan memohon keberkahan majelis ini. Terima kasih atas ketulusan hati dan doa restunya.\n\nWassalam,\n*Ilham & Tarisa*`;
              break;
            case "10":
              txt = `Salam Takzim,\nKepada Yang Terhormat Pemuka Masyarakat dan Tokoh Sesepuh,\n*${recipient}*\n\nSebagai tokoh yang dituakan dan dihormati di tengah masyarakat, pandangan dan restu Bapak/Ibu adalah bimbingan berharga bagi kami generasi muda. Kami dengan rasa hormat tertinggi mengundang Bapak/Ibu untuk hadir memberikan doa restu pada pernikahan Ilham & Tarisa.\n\nInformasi lengkap dan RSVP tata krama dapat diakses di:\n${linkUrl}\n\nMerupakan kebanggaan besar bagi kampung halaman dan keluarga kami atas kerawuhan Bapak/Ibu. Terima kasih.\n\nHormat kami,\n*Ilham & Tarisa*`;
              break;
            case "11":
              txt = `Yth. *${recipient}*\nBeserta Rekan Sejawat Akademisi / Cendekiawan\n\nSalam hormat, semoga Anda senantiasa berada dalam lindungan Tuhan Yang Maha Esa di tengah pengabdian luhur bagi dunia ilmu pengetahuan.\n\nDengan kerendahan hati, kami mengundang Anda untuk meluangkan waktu di antara kesibukan riset dan pengajaran, guna menghadiri resepsi pernikahan Ilham & Tarisa. Detail agenda ilmiah kehidupan baru kami terangkum dalam link berikut:\n${linkUrl}\n\nKehadiran Anda adalah kehormatan intelektual dan personal bagi kami. Terima kasih.\n\nHormat kami,\n*Ilham & Tarisa*`;
              break;
            case "12":
              txt = `Halo Jajaran Senior, Rekan Alumni & Kolega Organisasi,\nKhususnya Kepada Yang Dihorrmati *${recipient}*\n\nMenjaga erat tali persaudaraan dan solidaritas yang telah lama kita bangun di dalam wadah organisasi, kami dengan rasa bangga dan hormat mengundang Kakanda/Senior untuk hadir menyaksikan momen sakral pernikahan kami, Ilham & Tarisa.\n\nDetail reuni kebahagiaan dan sistem RSVP dapat diakses melalui tautan:\n${linkUrl}\n\nDukungan dan doa restu senior adalah pembakar semangat kami melangkah ke gerbang baru. Terima kasih.\n\nHormat takzim,\n*Ilham & Tarisa*`;
              break;
            case "13":
              txt = `Salam Sejahtera dalam Kasih Tuhan,\n\nKepada Yang Kekasih dan Dihormati,\n*${recipient}*\n\n"Demikianlah mereka bukan lagi dua, melainkan satu." Atas kebaikan dan rencana agung Tuhan, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri ibadah pemberkatan serta resepsi pernikahan suci kami, Ilham & Tarisa.\n\nDetail acara dan konfirmasi kehadiran penuh kasih dapat diakses di tautan berikut:\n${linkUrl}\n\nKehadiran dan doa dari Bapak/Ibu akan membawa kedamaian dan sukacita yang melimpah bagi keluarga baru kami. Tuhan memberkati kita semua.\n\nHormat kami,\n*Ilham & Tarisa*`;
              break;
            case "14":
              txt = `Maklumat Undangan Diraja Moderen.\n\nKepada Yang Mulia Negeri dan Masyarakat,\n*${recipient}*\n\nMendengar gema kebahagiaan yang ditiupkan oleh takdir, dengan ini kami sampaikan warta resmi mengenai upacara pernikahan luhur ananda Ilham & Tarisa. Kami mengharapkan kehadiran Anda sebagai saksi agung dalam ikatan suci yang penuh dengan keindahan adat sastra nusantara.\n\nSila klik tautan resmi di bawah ini untuk melihat titah acara dan menyampaikan konfirmasi kehadiran Anda:\n${linkUrl}\n\nKehadiran Anda adalah coretan tinta emas dalam sejarah keluarga kami. Terima kasih.\n\nHormat kami,\n*Ilham & Tarisa*`;
              break;
            case "15":
              txt = `Hormat Perwira! Kepada Yang Terhormat,\n*${recipient}*\nBeserta Korps Purnawirawan / Rekan Sejawat Sapta Marga\n\nDengan rasa bangga dan kepatuhan penuh pada nilai-nilai kehormatan, kami menghaturkan undangan resmi pernikahan Ilham & Tarisa kepada Bapak/Ibu selaku senior dan komandan yang kami teladani.\n\nInformasi penempatan koordinat acara, tata upacara, dan konfirmasi kehadiran barisan dapat diakses pada:\n${linkUrl}\n\nKehadiran Bapak/Ibu akan menjadi suntikan wibawa dan kekuatan luar biasa bagi upacara pernikahan kami. Terima kasih, Komando!\n\nHormat kami,\n*Ilham & Tarisa*`;
              break;
            case "16":
              txt = `Undangan Resmi Walimatul 'Ursy Pernikahan.\n\nKepada Yang Mulia Al-Mukarrom,\n*${recipient}*\n\nAssalamu'alaikum Wr. Wb. Dengan memuji keagungan Allah SWT, kami memohon kehadiran Bapak/Ibu dalam majelis mulia pernikahan Ilham & Tarisa, guna menegakkan sunnah dan memohon doa barakah. Link pendaftaran kehadiran para asatidz dan tamu terhormat:\n${linkUrl}\n\nSemoga kehadiran Anda mendatangkan ampunan dan keberkahan berlipat dari Allah SWT bagi kita semua.\n\nWassalam,\n*Ilham & Tarisa*`;
              break;
            case "17":
              txt = `Yth. *${recipient}*,\n\nSetiap langkah kehidupan adalah rangkaian rasa syukur. Di hari yang paling membahagiakan ini, tanpa mengurangi rasa hormat, kami mengetuk pintu hati Bapak/Ibu untuk berkenan hadir mendampingi kami di pelaminan pernikahan Ilham & Tarisa.\n\nTautan ketulusan hati dan RSVP dapat diakses di:\n${linkUrl}\n\nKehadiran Anda adalah kado terindah yang melengkapi senyuman kebahagiaan kami. Terima kasih.\n\nHormat penuh rasa syukur,\n*Ilham & Tarisa*`;
              break;
            case "18":
              txt = `Distinguished Guest, *${recipient}*,\n\nWithout diminishing our highest respect, we cordially invite you to be a part of our sacred wedding ceremony, Ilham & Tarisa. (Tanpa mengurangi rasa hormat, kami mengundang Anda menghadiri pernikahan kami).\n\nPlease find the official schedule, venue map, and RSVP confirmation platform through this premium link below:\n${linkUrl}\n\nYour honorable presence will be a great benchmark of joy for our new journey. Thank you.\n\nWarmest regards,\n*Ilham & Tarisa*`;
              break;
            case "19":
              txt = `Kepada Yang Terhormat,\n*${recipient}*\n\nJarak tidak mengurangi nilai takzim kami, ruang tidak membatasi rasa hormat kami. Melalui media digital ini, kami menghantarkan niat suci undangan pernikahan Ilham & Tarisa ke hadapan Bapak/Ibu dengan setulus hati.\n\nMohon periksa lembaran maklumat acara dan konfirmasi kedatangan Anda pada tautan berikut:\n${linkUrl}\n\nRestu Bapak/Ibu adalah payung perlindungan doa bagi kami. Terima kasih atas pengertian dan keluhuran budinya.\n\nHormat kami,\n*Ilham & Tarisa*`;
              break;
            case "20":
              txt = `Bismillah. Assalamu'alaikum Warahmatullahi Wabarakatuh.\n\nCatatan Khidmat Tertinggi Kepada Yang Paling Kami Hormati,\n*${recipient}*\n\nMenutup segala untaian kata dengan kesempurnaan doa, kami bersujud syukur memohon kehadiran Bapak/Ibu sekeluarga pada resepsi akbar pernikahan ananda Ilham & Tarisa. Ini adalah puncak penghormatan dari silsilah keluarga besar kami.\n\nTautan VIP pemesanan nomor meja dan barcode akses masuk gedung:\n${linkUrl}\n\nKehadiran Anda adalah berkah, senyuman Anda adalah kebahagiaan, doa Anda adalah pondasi hidup kami. Sembah terima kasih tak bertepi atas keluhuran budi Bapak/Ibu.\n\nWassalamu'alaikum Wr. Wb.\n\nHormat takzim mutlak,\n*Keluarga Besar Ilham & Tarisa*`;
              break;
          }

          navigator.clipboard.writeText(txt).then(() => {
            Swal.fire({ icon: 'success', title: 'Pesan Luhur Berhasil Disalin', text: `Template protokol nomor ${category} siap disebarkan via WhatsApp.`, timer: 2500, showConfirmButton: false });
            document.getElementById('waRecipientName').value = '';
          });
        }

        // FILTER SEARCH EFFECT NEON HIGHLIGHT
        function executeSearchFilter() {
          const query = document.getElementById('liveSearchInput').value.toLowerCase();
          const rows = document.querySelectorAll('#executiveMasterTable .data-row-suite');
          rows.forEach(row => {
            const cell = row.querySelector('.guest-name-cell');
            if(cell) { 
              const isMatch = cell.textContent.toLowerCase().includes(query);
              row.style.display = isMatch ? "" : "none"; 
              if(query !== "" && isMatch) { row.classList.add('highlight-gold'); } 
              else { row.classList.remove('highlight-gold'); }
            }
          });
        }

        // REGULAR TOGGLE FILTER TAB
        function applyTableCategoryFilter(type) {
          const rows = document.querySelectorAll('#executiveMasterTable .data-row-suite');
          rows.forEach(row => {
            if(type === 'ALL') { row.style.display = ""; } 
            else { row.style.display = (row.getAttribute('data-kehadiran') === type) ? "" : "none"; }
          });
        }

        // PRINT MANIFEST KATERING
        function printKitchenManifest() {
          const rows = document.querySelectorAll('#executiveMasterTable .data-row-suite');
          rows.forEach(row => { if(row.getAttribute('data-kehadiran') !== 'HADIR') { row.classList.add('no-print'); } });
          window.print();
          rows.forEach(row => { row.classList.remove('no-print'); });
        }

        // ACCESS QR GATE POPUP
        function generateQrAccessGate(id, name) {
          Swal.fire({
            title: `GATE SECURITY COMPLIANCE`,
            html: `<p class="small text-muted mb-2">Identitas Tamu:<br><strong class="text-dark font-monospace">${name}</strong></p><div id="swalQrDisplayBox" class="d-flex justify-content-center p-2 bg-white border rounded mx-auto" style="width:140px; height:140px;"></div>`,
            didOpen: () => { new QRCode(document.getElementById("swalQrDisplayBox"), { text: `AUTH-PASS-${id}`, width: 120, height: 120 }); },
            confirmButtonColor: '#d4af37', confirmButtonText: 'Tutup Gate'
          });
        }

        // EXPORT TO CSV
        function exportDataToCsv() {
          let csvMatrix = ["Waktu,Nama Lengkap Tamu,Konfirmasi RSVP,Isi Doa Restu"];
          const targetRows = document.querySelectorAll("#executiveMasterTable .data-row-suite");
          if(targetRows.length === 0 || targetRows[0].innerText.includes("Belum ada")) {
            Swal.fire({ icon: 'info', text: 'Tidak ada data untuk diekspor.' }); return;
          }
          targetRows.forEach(row => {
            let cols = row.querySelectorAll("td");
            if(cols.length >= 4) {
              csvMatrix.push(`${cols[0].innerText},${cols[1].innerText.replace(/,/g, " ")},${cols[3].innerText.replace(/[✓✕]/g, "").trim()},"${cols[4].innerText.replace(/,/g, " ").replace(/"/g, "")}"`);
            }
          });
          let blob = new Blob([csvMatrix.join("\n")], { type: 'text/csv;charset=utf-8;' });
          let anchor = document.createElement("a");
          anchor.href = URL.createObjectURL(blob); anchor.setAttribute("download", "Laporan_RSVP_Wedding.csv");
          document.body.appendChild(anchor); anchor.click(); document.body.removeChild(anchor);
        }

        // AJAX SINGLE DELETE
        function deleteSingleRecord(id, name) {
          Swal.fire({
            title: 'Hapus Entri Data?', text: `Data dari "${name}" akan dihapus permanen.`,
            icon: 'warning', showCancelButton: true, confirmButtonColor: '#e74c3c', cancelButtonColor: '#475569', confirmButtonText: 'Hapus'
          }).then((res) => {
            if (res.isConfirmed) {
              fetch('admin.php?aksi=hapus', { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ id: id }) })
              .then(r => r.json()).then(data => { if(data.status === 'success') { window.location.reload(); } });
            }
          });
        }

        // CLEAR DATABASE TOTAL
        function purgeSystemData() {
          Swal.fire({
            title: 'Kosongkan Basis Data?', text: "Menghapus total log ucapan tamu. Anda yakin?",
            icon: 'warning', showCancelButton: true, confirmButtonColor: '#dc2626', confirmButtonText: 'Format'
          }).then((res) => {
            if (res.isConfirmed) {
              fetch('admin.php?aksi=reset_total', { method: 'POST', headers: { 'Content-Type': 'application/json' } })
              .then(r => r.json()).then(data => { if(data.status === 'success') { window.location.reload(); } });
            }
          });
        }
      </script>

    <?php endif; ?>

  </div>
</body>
</html>