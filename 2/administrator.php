<?php
// ==============================================================================
// APEX CONFIGURATION MASTER
// ==============================================================================
$FILE_DATABASE = 'ucapan.json'; 
$PASSWORD_ADMIN = 'tarisanursalsabilah';   
$KUOTA_MAKSIMAL_KATERING = 500; 

session_start();
$pesan = ''; $status = '';

// Security: Session Protection & Anti-Session Hijacking
if (isset($_SESSION['admin_logged_in'])) {
    if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > 1200)) {
        unset($_SESSION['admin_logged_in']);
        header("Location: administrator.php?msg=timeout"); exit;
    }
    $_SESSION['last_activity'] = time();
}

// 1. PROSES AUTHORIZATION LOGIN
if (isset($_POST['action_login'])) {
    if (($_POST['password'] ?? '') === $PASSWORD_ADMIN) {
        $_SESSION['admin_logged_in'] = true;
        $_SESSION['admin_ip'] = $_SERVER['REMOTE_ADDR'];
        $_SESSION['last_activity'] = time();
    } else {
        $pesan = "SECURITY ALERT: Enkripsi Kunci Salah!"; $status = "danger";
    }
}

// 2. PROSES LOGOUT
if (isset($_GET['logout'])) {
    unset($_SESSION['admin_logged_in']);
    header("Location: administrator.php"); exit;
}

// Load Data Stream
$daftar_ucapan = [];
if (file_exists($FILE_DATABASE)) {
    $daftar_ucapan = json_decode(file_get_contents($FILE_DATABASE), true) ?? [];
}

// 3. EXPORT KE CSV ADVANCED
if (isset($_GET['export']) && isset($_SESSION['admin_logged_in'])) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=Apex_Report_Hamtar_Wedding.csv');
    $output = fopen('php://output');
    fputcsv($output, ['No', 'Nama Tamu', 'Status RSVP', 'Jumlah Pax', 'Log Waktu', 'Ucapan Doa', 'Deteksi IP Device']);
    $no = 1;
    foreach ($daftar_ucapan as $item) {
        fputcsv($output, [
            $no++, $item['nama']??'-', $item['status']??'Hadir', $item['jumlah']??'1', 
            $item['waktu']??'-', $item['ucapan']??'-', $item['ip_address']??'Hidden'
        ]);
    }
    fclose($output); exit;
}

// 4. ACTION CONTROLLER: DELETE & PIN SYSTEM
if (isset($_GET['hapus_id']) && isset($_SESSION['admin_logged_in'])) {
    array_splice($daftar_ucapan, (int)$_GET['hapus_id'], 1);
    file_put_contents($FILE_DATABASE, json_encode(array_values($daftar_ucapan)));
    header("Location: administrator.php?msg=deleted"); exit;
}
if (isset($_GET['pin_id']) && isset($_SESSION['admin_logged_in'])) {
    $idx = (int)$_GET['pin_id'];
    $daftar_ucapan[$idx]['is_pinned'] = !($daftar_ucapan[$idx]['is_pinned'] ?? false);
    file_put_contents($FILE_DATABASE, json_encode(array_values($daftar_ucapan)));
    header("Location: administrator.php?msg=pinned"); exit;
}

// 5. ATOMIC SYSTEM WIPE OUT
if (isset($_POST['action_reset_all']) && isset($_SESSION['admin_logged_in'])) {
    if ($_POST['confirm_text'] === "HAPUS SEMUA") {
        file_put_contents($FILE_DATABASE, json_encode([]));
        header("Location: administrator.php?msg=reset_complete"); exit;
    } else {
        $pesan = "Aksi Dibatalkan! Kode Verifikasi Salah."; $status = "danger";
    }
}

// System Message Factory
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'deleted') { $pesan = "Record tamu berhasil dihapus dari memori server. 🗑️"; $status = "success"; }
    if ($_GET['msg'] === 'pinned') { $pesan = "Urutan VIP / Pinned updated successfully! 📌"; $status = "success"; }
    if ($_GET['msg'] === 'reset_complete') { $pesan = "Sistem dibersihkan total! Berkas database ucapan.json kembali nol. ✨"; $status = "warning"; }
    if ($_GET['msg'] === 'timeout') { $pesan = "Sesi enkripsi habis demi keamanan. Silakan re-otorisasi."; $status = "info"; }
}

// 6. BUSINESS LOGIC & ANALYTICS DATA ENGINE
$total_hadir = 0; $total_absen = 0; $total_pax = 0;
foreach ($daftar_ucapan as $item) {
    if (($item['status'] ?? '') === "Tidak Hadir") { $total_absen++; } 
    else { $total_hadir++; $total_pax += (int)($item['jumlah'] ?? 1); }
}
$total_ucapan = count($daftar_ucapan);
$conversion_rate = $total_ucapan > 0 ? round(($total_hadir / $total_ucapan) * 100) : 0;
$katering_persen = $KUOTA_MAKSIMAL_KATERING > 0 ? round(($total_pax / $KUOTA_MAKSIMAL_KATERING) * 100) : 0;
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apex Ultimate Command Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root { --bg-panel: #080c14; --bg-surface: #0f1626; --line-border: #1e293b; --text-primary: #f8fafc; }
        [data-theme="light"] { --bg-panel: #f8fafc; --bg-surface: #ffffff; --line-border: #e2e8f0; --text-primary: #0f172a; }
        
        body { background-color: var(--bg-panel); color: var(--text-primary); font-family: 'Inter', system-ui, sans-serif; min-height: 100vh; }
        .apex-card { background-color: var(--bg-surface); border: 1px solid var(--line-border); border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.15); }
        .login-screen { background: radial-gradient(circle at top right, #1e1b4b, #090d16); min-height: 100vh; display: flex; align-items: center; justify-content: center; }
        .grid-box { background: rgba(15, 22, 38, 0.6); border: 1px solid var(--line-border); border-radius: 12px; padding: 20px; transition: transform 0.2s; }
        .grid-box:hover { transform: translateY(-2px); }
        .data-row { background-color: var(--bg-surface); border: 1px solid var(--line-border); border-radius: 14px; transition: all 0.2s; }
        .data-row:hover { border-color: #3b82f6; box-shadow: 0 8px 24px rgba(59,130,246,0.1); }
        .vip-border { border-left: 6px solid #eab308 !important; background: linear-gradient(90deg, rgba(234,179,8,0.04) 0%, rgba(0,0,0,0) 100%); }
        .badge-custom { font-size: 10px; font-weight: 700; padding: 4px 8px; border-radius: 6px; text-uppercase: true; }
        @media print { .no-print { display: none !important; } body { background: white; color: black; } .data-row { border: 1px solid #cbd5e1 !important; } }
    </style>
</head>
<body>

<audio id="notifSound" src="https://assets.mixkit.co/active_storage/sfx/2869/2869-600.wav" preload="auto"></audio>

<!-- 1. INTERFACE LOG IN DENGAN EFEK GLASSMORPHISM -->
<?php if (!isset($_SESSION['admin_logged_in'])): ?>
<div class="login-screen px-3">
    <div class="card apex-card p-4 w-100" style="max-width: 400px; background: rgba(15, 22, 38, 0.7); backdrop-filter: blur(16px);">
        <div class="text-center mb-4">
            <div class="d-inline-flex p-3 bg-primary bg-opacity-10 text-primary rounded-circle mb-3 fs-2"><i class="bi bi-shield-lock"></i></div>
            <h4 class="fw-bold text-white mb-1">Terminal Keamanan</h4>
            <p class="text-muted small">Masukkan master token administrator</p>
        </div>
        <?php if ($pesan != ''): ?>
            <div class="alert alert-danger p-2 small text-center fw-bold"><?php echo $pesan; ?></div>
        <?php endif; ?>
        <form action="" method="POST">
            <div class="mb-3">
                <input type="password" class="form-control form-control-lg bg-dark text-white text-center border-secondary" name="password" placeholder="••••••••" required autofocus>
            </div>
            <button type="submit" name="action_login" class="btn btn-primary w-100 btn-lg fw-bold fs-6">Buka Akses Kontrol</button>
        </form>
    </div>
</div>

<!-- 2. MAIN COMPONENT INDUSTRIAL-GRADE COMMAND CENTER -->
<?php else: ?>
<div class="container-xl py-5">
    
    <!-- Top System Management Header -->
    <div class="d-flex justify-content-between align-items-center mb-4 p-3 apex-card no-print flex-wrap gap-3">
        <div>
            <h4 class="fw-bold mb-0 text-gradient"><i class="bi bi-cpu-fill text-primary"></i> Control Station v4.5</h4>
            <small class="text-muted">Analis Tamu & Generator Undangan Digital Otomatis</small>
        </div>
        <div class="d-flex gap-2">
            <select id="themeEngine" class="form-select form-select-sm bg-transparent text-muted border-secondary w-auto fw-bold">
                <option value="dark">🌙 Dark Slate</option>
                <option value="light">☀️ Light Minimalist</option>
            </select>
            <button onclick="window.print()" class="btn btn-sm btn-outline-secondary fw-bold px-3"><i class="bi bi-printer"></i> PDF</button>
            <a href="administrator.php?export=1" class="btn btn-sm btn-success fw-bold px-3"><i class="bi bi-file-earmark-spreadsheet"></i> Rekap Excel</a>
            <a href="administrator.php?logout=1" class="btn btn-sm btn-danger px-3"><i class="bi bi-power"></i> Keluar</a>
        </div>
    </div>

    <?php if ($pesan != ''): ?>
        <div class="alert alert-<?php echo $status; ?> alert-dismissible fade show mb-4 fw-bold no-print" role="alert">
            <i class="bi bi-info-circle-fill me-2"></i> <?php echo $pesan; ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- SYSTEM MULTI-DIMENSIONAL DATA MATRIKS -->
    <div class="row g-3 mb-4">
        <div class="col-md-3 col-6"><div class="grid-box text-center"><small class="text-muted d-block fw-bold mb-1" style="font-size:0.7rem;">TOTAL SUBMISSION</small><h2 class="fw-bold text-primary mb-0"><?php echo $total_ucapan; ?></h2></div></div>
        <div class="col-md-3 col-6"><div class="grid-box text-center"><small class="text-muted d-block fw-bold mb-1" style="font-size:0.7rem;">KONFIRMASI HADIR</small><h2 class="fw-bold text-success mb-0">✨ <?php echo $total_hadir; ?></h2></div></div>
        <div class="col-md-3 col-6"><div class="grid-box text-center"><small class="text-muted d-block fw-bold mb-1" style="font-size:0.7rem;">BERHALANGAN ABSEN</small><h2 class="fw-bold text-danger mb-0">❌ <?php echo $total_absen; ?></h2></div></div>
        <div class="col-md-3 col-6"><div class="grid-box text-center"><small class="text-muted d-block fw-bold mb-1" style="font-size:0.7rem;">RASIO KONVERSI RSVP</small><h2 class="fw-bold text-info mb-0">📈 <?php echo $conversion_rate; ?>%</h2></div></div>
        
        <!-- Live Progress Status Logistik Konsumsi/Katering -->
        <div class="col-12">
            <div class="apex-card p-3">
                <div class="d-flex justify-content-between text-muted small mb-1 fw-bold">
                    <span><i class="bi bi-basket3-fill"></i> Monitor Alokasi Logistik Porsi Katering</span>
                    <span><?php echo $total_pax; ?> / <?php echo $KUOTA_MAKSIMAL_KATERING; ?> Porsi Terpakai (<?php echo $katering_persen; ?>%)</span>
                </div>
                <div class="progress" style="height: 8px; background: rgba(0,0,0,0.2);">
                    <div class="progress-bar progress-bar-striped progress-bar-animated <?php echo $katering_persen > 85 ? 'bg-danger' : ($katering_persen > 60 ? 'bg-warning' : 'bg-success'); ?>" role="progressbar" style="width: <?php echo $katering_persen; ?>%"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- WHATSAPP AUTOMATION LINK ENGINE PRO -->
    <div class="card apex-card p-4 mb-4 no-print">
        <h5 class="fw-bold text-primary mb-2"><i class="bi bi-send-fill"></i> Auto WhatsApp Invitation & Link Generator</h5>
        <p class="text-muted small">Sistem cerdas pembuat tautan tujuan khusus untuk calon tamu undangan.</p>
        <div class="row g-2">
            <div class="col-md-9"><input type="text" id="targetNama" class="form-control bg-dark text-white border-secondary" placeholder="Tulis nama tamu... (Contoh: Ahmad Fauzi & Rekan)"></div>
            <div class="col-md-3"><button onclick="generateApexLink()" class="btn btn-primary w-100 fw-bold"><i class="bi bi-cpu"></i> Ambil Tautan WA</button></div>
        </div>
        <div id="outputBox" class="mt-3 p-3 bg-dark rounded border border-secondary d-none">
            <div class="small mb-2 text-truncate"><strong>Link Generated:</strong> <span id="linkSpan" class="text-info"></span></div>
            <a id="waButton" href="#" target="_blank" class="btn btn-sm btn-success fw-bold"><i class="bi bi-whatsapp"></i> Blast Teks via WhatsApp</a>
        </div>
    </div>

    <!-- ADVANCED REALTIME CONTROLLER & FILTERS -->
    <div class="row g-2 mb-4 no-print">
        <div class="col-md-5"><input type="text" id="adminSearch" class="form-control bg-transparent border-secondary" placeholder="🔍 Cari nama pengirim ucapan di sini..."></div>
        <div class="col-md-4">
            <select id="adminFilter" class="form-select bg-transparent text-muted border-secondary">
                <option value="all">📁 Semua Klasifikasi Kehadiran</option>
                <option value="Hadir">🟢 Status: Konfirmasi Hadir</option>
                <option value="Tidak Hadir">🔴 Status: Berhalangan Absen</option>
                <option value="pinned">📌 Status: Prioritas VIP (Pinned)</option>
            </select>
        </div>
        <div class="col-md-3">
            <select id="adminSorter" class="form-select bg-transparent text-muted border-secondary fw-semibold">
                <option value="desc">🕒 Waktu: Paling Baru</option>
                <option value="asc">⏳ Waktu: Paling Lama</option>
                <option value="pax">🍗 Porsi Pax: Terbanyak</option>
            </select>
        </div>
    </div>

    <!-- GUEST SUBMISSION RECORDS MATRIX -->
    <div id="apex-container" class="d-flex flex-column gap-3">
        <?php if(empty($daftar_ucapan)): ?>
            <div class="text-center p-5 apex-card"><i class="bi bi-folder-x text-muted fs-1 mb-2 d-block"></i><h5 class="text-muted">Data Kosong. Belum ada ucapan dari web utama.</h5></div>
        <?php else: ?>
            <?php foreach($daftar_ucapan as $idx => $item): 
                $pinned = isset($item['is_pinned']) && $item['is_pinned'] === true;
                $pax_num = (int)($item['jumlah'] ?? 1);
                $wish = $item['ucapan'] ?? '';
                $sender = $item['nama'] ?? 'Guest';
                
                // --- CORE ALGORITMA LOCAL AI SENTIMENT & TAGGING ENGINE ---
                $text_lc = strtolower($wish);
                if(str_contains($text_lc, 'kantor') || str_contains($text_lc, 'kerja') || str_contains($text_lc, 'pt')) {
                    $tag = '<span class="badge bg-info text-dark badge-custom">🏢 Rekan Kerja</span>';
                } elseif(str_contains($text_lc, 'keluarga') || str_contains($text_lc, 'om') || str_contains($text_lc, 'tante')) {
                    $tag = '<span class="badge bg-primary badge-custom">👨‍👩‍👦 Keluarga</span>';
                } elseif(str_contains($text_lc, 'sahabat') || str_contains($text_lc, 'teman') || str_contains($text_lc, 'bro') || str_contains($text_lc, 'sist')) {
                    $tag = '<span class="badge bg-purple bg-opacity-50 badge-custom" style="background-color:#a855f7;">✨ Sahabat / Teman</span>';
                } else {
                    $tag = '<span class="badge bg-secondary badge-custom">🕊️ Umum</span>';
                }

                $sentiment_score = 0;
                $words = ['selamat', 'bahagia', 'lancar', 'barokah', 'sakinah', 'mawaddah', 'warahmah', 'amin', 'aamiin', 'langgeng'];
                foreach($words as $w) { if(str_contains($text_lc, $w)) $sentiment_score++; }
                
                $mood = $sentiment_score >= 2 ? '<span class="text-success small fw-bold"><i class="bi bi-heart-fill"></i> Penuh Doa</span>' : '<span class="text-muted small">🕊️ Netral</span>';
                
                // Link Whatsapp API Auto Reply Thankyou
                $wa_reply_url = "https://api.whatsapp.com/send?text=" . urlencode("Halo *$sender*, Terima kasih banyak ya atas doa restu dan ucapan indahnya untuk pernikahan kami (Ilham & Tarisa). Kehadiran serta doa tulusmu sangat berarti buat kami berdua. 🙏✨");
            ?>
            <div class="card data-row p-3 <?php echo $pinned ? 'vip-border' : ''; ?>" 
                 data-idx="<?php echo $idx; ?>" 
                 data-nama="<?php echo strtolower(htmlspecialchars($sender)); ?>" 
                 data-status="<?php echo htmlspecialchars($item['status']??'Hadir'); ?>" 
                 data-pax="<?php echo $pax_num; ?>" 
                 data-pinned="<?php echo $pinned ? 'true' : 'false'; ?>">
                 
                 <div class="d-flex justify-content-between align-items-start gap-2 flex-wrap flex-md-nowrap">
                     <div class="flex-grow-1">
                         <div class="d-flex align-items-center gap-2 flex-wrap">
                             <h5 class="fw-bold mb-0" style="font-size:1.02rem;">
                                 <?php if($pinned): ?><i class="bi bi-pin-angle-fill text-warning me-1"></i><?php endif; ?>
                                 <?php echo htmlspecialchars($sender); ?>
                             </h5>
                             <span class="badge <?php echo (($item['status']??'')==='Tidak Hadir')?'bg-danger':'bg-success'; ?> rounded-pill" style="font-size:10px;">
                                 <?php echo htmlspecialchars($item['status']??'Hadir'); ?> (<?php echo $pax_num; ?> Pax)
                             </span>
                             <?php echo $tag; ?>
                             <?php echo $mood; ?>
                         </div>
                         <small class="text-muted d-block mt-1" style="font-size: 11px;"><i class="bi bi-cpu"></i> Record System: <?php echo htmlspecialchars($item['waktu']??'-'); ?></small>
                         <p class="mt-2.5 mb-0 text-secondary-custom" style="font-size:0.92rem; line-height:1.5; white-space:pre-line;"><?php echo htmlspecialchars($wish); ?></p>
                     </div>
                     <div class="d-flex gap-1 no-print ms-auto mt-2 mt-md-0">
                         <a href="<?php echo $wa_reply_url; ?>" target="_blank" class="btn btn-sm btn-outline-success px-2.5" title="Kirim Pesan Terima Kasih"><i class="bi bi-whatsapp"></i></a>
                         <a href="administrator.php?pin_id=<?php echo $idx; ?>" class="btn btn-sm <?php echo $pinned ? 'btn-warning text-dark' : 'btn-outline-warning'; ?> px-2.5"><i class="bi bi-pin-angle"></i></a>
                         <a href="administrator.php?hapus_id=<?php echo $idx; ?>" onclick="return confirm('Hapus permanen data pengirim ini?');" class="btn btn-sm btn-outline-danger px-2.5"><i class="bi bi-trash3"></i></a>
                     </div>
                 </div>
            </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>

      <!-- HIGH PROTECTION ZONA DESTRUKTIF MASSAL -->
    <div class="card apex-card p-4 mt-5 border-danger no-print" style="background: linear-gradient(135deg, rgba(220,53,69,0.04) 0%, rgba(0,0,0,0) 100%);">
        <h5 class="text-danger fw-bold"><i class="bi bi-shield-alert"></i> Cyber Nuclear Destruction Zone</h5>
        <p class="text-muted small">Tindakan ini akan mengosongkan berkas log ucapan secara total dan permanen.</p>
        <form action="" method="POST" class="row g-2" onsubmit="return confirm('PERINGATAN! File yang dihapus tidak bisa dikembalikan. Lanjutkan?');">
            <div class="col-md-9"><input type="text" name="confirm_text" class="form-control border-danger bg-dark text-white fw-bold text-center" placeholder="Ketik kata 'HAPUS SEMUA' untuk melepaskan barikade sistem pengaman" required></div>
            <div class="col-md-3"><button type="submit" name="action_reset_all" class="btn btn-danger w-100 fw-bold"><i class="bi bi-trash-fill"></i> Wipe Out Records</button></div>
        </form>
    </div>
</div>
<?php endif; ?>

<script>
    let internalDataLength = <?php echo isset($total_ucapan) ? $total_ucapan : 0; ?>;

    function generateApexLink() {
        const name = document.getElementById('targetNama').value.trim();
        if(!name) { alert('Harap isi nama target tamunya dulu, bro!'); return; }
        const webRoot = window.location.href.substring(0, window.location.href.lastIndexOf('/'));
        const finalUrl = webRoot + "/index.html?to=" + encodeURIComponent(name);
        
        const textTemplate = `Assalamu'alaikum Warahmatullahi Wabarakatuh.\n\nSalam sejahtera bagi kita semua.\n\nKepada Sahabat/Kerabat yang kami sayangi:\n*${name}*\n\nCinta bukan hanya tentang menyatukan dua insan, melainkan tentang perjalanan panjang membangun ibadah bersama di bawah ridho-Nya. Waktu berjalan membawa kami pada sebuah titik pelabuhan komitmen untuk mengikat janji suci dalam mahligai pernikahan.\n\nDalam momen yang penuh dengan rasa syukur dan kebahagiaan ini, kami ingin membagikan kabar bahagia ini bersamamu. Kami mengundangmu untuk menjadi bagian dari saksi perjalanan cinta kami yang akan kami abadikan melalui lembaran undangan digital berikut:\n\n✨ *Buka Undangan Kami di Sini:* \n👉 ${finalUrl}\n\nKami sangat berharap kamu bisa hadir untuk merayakan kebahagiaan, berbagi tawa, dan memberikan energi positif serta doa restu yang tulus agar langkah baru yang kami tempuh ini senantiasa dipenuhi keberkahan.\n\nApabila jarak atau waktu belum mengizinkan kita untuk bertatap muka langsung, untaian doa yang dikirimkan melalui halaman RSVP di dalam website sudah menjadi hadiah yang sangat luar biasa bagi kami.\n\nTerima kasih banyak atas persahabatan, dukungan, dan ketulusan yang selalu menemani perjalanan kami hingga hari bahagia ini tiba.\n\nWassalamu'alaikum Warahmatullahi Wabarakatuh.\n\nDengan penuh rasa cinta,\n— *Ilham & Tarisa*`;
      
        document.getElementById('linkSpan').innerText = finalUrl;
        document.getElementById('waButton').href = "https://api.whatsapp.com/send?text=" + encodeURIComponent(textTemplate);
        document.getElementById('outputBox').classList.remove('d-none');
    }

    document.addEventListener("DOMContentLoaded", function() {
        // Theme Config Engine
        const themeEngine = document.getElementById('themeEngine');
        const defaultTheme = localStorage.getItem('apex-theme') || 'dark';
        document.documentElement.setAttribute('data-theme', defaultTheme);
        if(themeEngine) {
            themeEngine.value = defaultTheme;
            themeEngine.addEventListener('change', function() {
                document.documentElement.setAttribute('data-theme', this.value);
                localStorage.setItem('apex-theme', this.value);
            });
        }

        // Realtime Search, Filter & Multi-Sorting Logic
        const inputSearch = document.getElementById('adminSearch');
        const inputFilter = document.getElementById('adminFilter');
        const inputSorter = document.getElementById('adminSorter');
        const wrapper = document.getElementById('apex-container');

        function runSystemEngine() {
            const query = inputSearch ? inputSearch.value.toLowerCase().trim() : '';
            const fVal = inputFilter ? inputFilter.value : 'all';
            const sVal = inputSorter ? inputSorter.value : 'desc';

            let items = Array.from(document.querySelectorAll('.data-row'));

            items.forEach(el => {
                const name = el.getAttribute('data-nama');
                const status = el.getAttribute('data-status');
                const isPinned = el.getAttribute('data-pinned') === 'true';

                const matchedSearch = name.includes(query);
                const matchedFilter = (fVal === 'all') || (fVal === 'pinned' && isPinned) || (status === fVal);

                if (matchedSearch && matchedFilter) {
                    el.style.setProperty('display', 'block', 'important');
                } else {
                    el.style.setProperty('display', 'none', 'important');
                }
            });

            items.sort((a, b) => {
                const pA = a.getAttribute('data-pinned') === 'true';
                const pB = b.getAttribute('data-pinned') === 'true';
                if (pA && !pB) return -1;
                if (!pA && pB) return 1;

                if (sVal === 'desc') return parseInt(b.getAttribute('data-idx')) - parseInt(a.getAttribute('data-idx'));
                if (sVal === 'asc') return parseInt(a.getAttribute('data-idx')) - parseInt(b.getAttribute('data-idx'));
                if (sVal === 'pax') return parseInt(b.getAttribute('data-pax')) - parseInt(a.getAttribute('data-pax'));
                return 0;
            });

            items.forEach(el => wrapper.appendChild(el));
        }

        if(inputSearch) inputSearch.addEventListener('input', runSystemEngine);
        if(inputFilter) inputFilter.addEventListener('change', runSystemEngine);
        if(inputSorter) inputSorter.addEventListener('change', runSystemEngine);

        // Long Polling System Check (Interval Suara Ding 7 Detik)
        setInterval(function() {
            if(internalDataLength === 0) return;
            fetch(window.location.href)
            .then(res => res.text())
            .then(html => {
                let p = new DOMParser(); let doc = p.parseFromString(html, 'text/html');
                let rows = doc.querySelectorAll('.data-row');
                if(rows.length > internalDataLength) {
                    document.getElementById('notifSound').play().catch(()=>{});
                    setTimeout(() => { window.location.reload(); }, 1000);
                }
            });
        }, 7000);
    });
</script>
</body>
</html>