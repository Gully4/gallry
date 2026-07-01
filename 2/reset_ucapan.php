<?php
// ==============================================================================
// CONFIGURATION (Sesuaikan Password & Nama File Database Lo di Sini, Bro!)
// ==============================================================================
$FILE_DATABASE = 'ucapan.json'; // Nama file penyimpanan ucapan lo
$PASSWORD_ADMIN = 'tarisanursalsabilah';   // Ganti dengan password login dashboard lo

session_start();
$pesan = '';
$status = '';

// 1. PROSES LOGIN ADMINISTRATOR
if (isset($_POST['action_login'])) {
    $input_password = $_POST['password'] ?? '';
    if ($input_password === $PASSWORD_ADMIN) {
        $_SESSION['admin_logged_in'] = true;
    } else {
        $pesan = "Password salah, bro! Akses ditolak.";
        $status = "danger";
    }
}

// 2. PROSES LOGOUT ADMINISTRATOR
if (isset($_GET['logout'])) {
    unset($_SESSION['admin_logged_in']);
    header("Location: reset_ucapan.php");
    exit;
}

// Ambil data ucapan asli dari file JSON
$daftar_ucapan = [];
if (file_exists($FILE_DATABASE)) {
    $json_data = file_get_contents($FILE_DATABASE);
    $daftar_ucapan = json_decode($json_data, true) ?? [];
}

// 3. FITUR EXPORT: CONVERT DATA KE EXCEL/CSV
if (isset($_GET['export']) && isset($_SESSION['admin_logged_in'])) {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename=Rekap_Tamu_Hamtar_Wedding.csv');
    $output = fopen('php://output');
    fputcsv($output, ['No', 'Nama Tamu', 'Status Kehadiran', 'Jumlah Pax (Porsi)', 'Waktu Kirim', 'Ucapan / Doa']);
    $no = 1;
    foreach ($daftar_ucapan as $item) {
        fputcsv($output, [
            $no++,
            $item['nama'] ?? '-',
            $item['status'] ?? 'Hadir',
            $item['jumlah'] ?? '1',
            $item['waktu'] ?? '-',
            $item['ucapan'] ?? '-'
        ]);
    }
    fclose($output);
    exit;
}

// 4. FITUR MANAJEMEN: HAPUS SATU UCAPAN TERPILIH
if (isset($_GET['hapus_id']) && isset($_SESSION['admin_logged_in'])) {
    $id_hapus = (int)$_GET['hapus_id'];
    if (isset($daftar_ucapan[$id_hapus])) {
        array_splice($daftar_ucapan, $id_hapus, 1);
        file_put_contents($FILE_DATABASE, json_encode(array_values($daftar_ucapan)));
        header("Location: reset_ucapan.php?msg=deleted");
        exit;
    }
}

// 5. FITUR PREMIUM: TOGGLE PIN/HIGHLIGHT UCAPAN AGAR DI ATAS
if (isset($_GET['pin_id']) && isset($_SESSION['admin_logged_in'])) {
    $id_pin = (int)$_GET['pin_id'];
    if (isset($daftar_ucapan[$id_pin])) {
        $daftar_ucapan[$id_pin]['is_pinned'] = !($daftar_ucapan[$id_pin]['is_pinned'] ?? false);
        file_put_contents($FILE_DATABASE, json_encode(array_values($daftar_ucapan)));
        header("Location: reset_ucapan.php?msg=pinned");
        exit;
    }
}

// 6. FITUR RISK: RESET TOTAL MASSAL (ZONA NUKLIR)
if (isset($_POST['action_reset_all']) && isset($_SESSION['admin_logged_in'])) {
    if ($_POST['confirm_text'] === "HAPUS SEMUA") {
        file_put_contents($FILE_DATABASE, json_encode([]));
        header("Location: reset_ucapan.php?msg=reset_complete");
        exit;
    } else {
        $pesan = "Gagal Reset Massal! Kata kunci konfirmasi salah.";
        $status = "danger";
    }
}

// Handle Notifikasi Banner Alert
if (isset($_GET['msg'])) {
    if ($_GET['msg'] === 'deleted') { $pesan = "Ucapan pilihan berhasil dibuang selamanya! 🗑️"; $status = "success"; }
    if ($_GET['msg'] === 'pinned') { $pesan = "Status pin/highlight ucapan berhasil diperbarui! 📌"; $status = "success"; }
    if ($_GET['msg'] === 'reset_complete') { $pesan = "BOM EXECUTED! Database dikosongkan total, data bersih kembali ✨"; $status = "warning"; }
}

// 7. ALGORITMA STATISTIK & ANALITIK REALTIME
$total_hadir = 0;
$total_absen = 0;
$total_pax_katering = 0;

foreach ($daftar_ucapan as $item) {
    if (($item['status'] ?? '') === "Tidak Hadir") {
        $total_absen++;
    } else {
        $total_hadir++;
        $pax = isset($item['jumlah']) ? (int)$item['jumlah'] : 1;
        $total_pax_katering += $pax;
    }
}
$total_ucapan = count($daftar_ucapan);
$persen_hadir = $total_ucapan > 0 ? round(($total_hadir / $total_ucapan) * 100) : 0;
$persen_absen = $total_ucapan > 0 ? (100 - $persen_hadir) : 0;
$rata_rata_pax = $total_hadir > 0 ? round($total_pax_katering / $total_hadir, 1) : 0;
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VIP Executive Command Center</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        :root { --bg-body: #f4f6f9; --bg-card: #ffffff; --text-color: #212529; --border-color: #dee2e6; }
        [data-theme="dark"] { --bg-body: #121214; --bg-card: #1e1e24; --text-color: #f8f9fa; --border-color: #343a40; }
        [data-theme="romantic"] { --bg-body: #fff5f8; --bg-card: #ffffff; --text-color: #495057; --border-color: #ffdae4; }

        body { background-color: var(--bg-body); color: var(--text-color); font-family: 'Segoe UI', system-ui, sans-serif; transition: all 0.3s ease; }
        .bg-card-custom { background-color: var(--bg-card) !important; border: 1px solid var(--border-color); }
        .login-card { max-width: 410px; margin: 120px auto; border: none; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.08); }
        .stat-card { border: none; border-radius: 14px; box-shadow: 0 4px 12px rgba(0,0,0,0.03); transition: all 0.3s; color: var(--text-color); }
        .stat-card:hover { transform: translateY(-3px); }
        .card-ucapan { border: none; border-radius: 14px; box-shadow: 0 2px 10px rgba(0,0,0,0.03); position: relative; transition: all 0.2s; color: var(--text-color); }
        .card-ucapan:hover { box-shadow: 0 5px 15px rgba(0,0,0,0.06); }
        .pinned-card { border-left: 6px solid #ffc107 !important; background-color: rgba(255, 193, 7, 0.08) !important; }
        .badge-status { font-size: 11px; padding: 5px 11px; border-radius: 20px; font-weight: 600; }
        .btn-pink { background-color: #f14e95; border-color: #f14e95; color: white; }
        .btn-pink:hover { background-color: #d13d7f; color: white; }
        
        /* CSS Chart Lingkaran */
        .donut-chart { width: 100px; height: 100px; border-radius: 50%; background: conic-gradient(#198754 0% <?php echo $persen_hadir; ?>%, #dc3545 <?php echo $persen_hadir; ?>% 100%); }
        .chart-center { width: 70px; height: 70px; border-radius: 50%; background-color: var(--bg-card); font-size: 14px; font-weight: bold; }

        @media print {
            body { background: white; color: black; }
            .no-print, .btn, .alert, form, select, input, .badge-status { display: none !important; }
            .card-ucapan { border: 1px solid #ccc !important; box-shadow: none !important; page-break-inside: avoid; margin-bottom: 15px !important; }
        }
    </style>
</head>
<body>

<audio id="notifSound" src="https://assets.mixkit.co/active_storage/sfx/2869/2869-600.wav" preload="auto"></audio>

<div class="container py-5">
    
    <?php if (!isset($_SESSION['admin_logged_in'])): ?>
        <div class="card login-card p-4 bg-card-custom">
            <div class="text-center mb-4">
                <div class="mb-3 text-danger" style="font-size: 2.5rem;"><i class="bi bi-shield-lock-fill"></i></div>
                <h4 class="fw-bold">Executive Control Room</h4>
                <p class="text-muted small">Silakan masukkan password master administrator</p>
            </div>
            <?php if ($pesan != ''): ?>
                <div class="alert alert-danger p-2 text-center small fw-semibold mb-3"><?php echo $pesan; ?></div>
            <?php endif; ?>
            <form action="" method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold text-secondary">Password Admin</label>
                    <input type="password" class="form-control form-control-lg" name="password" placeholder="••••••••" required>
                </div>
                <button type="submit" name="action_login" class="btn btn-pink w-100 btn-lg fw-bold fs-6">Authorize Entry</button>
            </form>
        </div>

    <?php else: ?>
        <div style="max-width: 950px; margin: 0 auto;">
            
            <div class="d-flex justify-content-between align-items-center mb-4 p-3 bg-card-custom rounded-3 shadow-sm flex-wrap gap-2 no-print">
                <div>
                    <h4 class="fw-bold mb-0"><i class="bi bi-crown-fill text-warning"></i> VIP Dashboard Executive</h4>
                    <span class="text-muted small">Undangan Digital Ilham & Tarisa Wedding</span>
                </div>
                <div class="d-flex gap-2 align-items-center">
                    <select id="themeSelector" class="form-select form-select-sm border-secondary w-auto fw-bold">
                        <option value="light">☀️ Light Theme</option>
                        <option value="dark">🌙 Dark Theme</option>
                        <option value="romantic">🌸 Romantic Pink</option>
                    </select>
                    <button onclick="window.print()" class="btn btn-sm btn-dark fw-bold px-3 py-2"><i class="bi bi-printer"></i> Cetak PDF</button>
                    <a href="reset_ucapan.php?export=1" class="btn btn-sm btn-success fw-bold px-3 py-2"><i class="bi bi-file-earmark-spreadsheet"></i> Excel</a>
                    <a href="reset_ucapan.php?logout=1" class="btn btn-sm btn-outline-danger px-2.5 py-2"><i class="bi bi-power"></i></a>
                </div>
            </div>

            <div class="card p-4 mb-4 border-0 shadow-sm rounded-3 bg-card-custom no-print">
                <h5 class="fw-bold text-primary mb-2"><i class="bi bi-send-check-fill"></i> WhatsApp Invitation Link Generator</h5>
                <p class="text-muted small">Ketik nama calon tamu untuk membuat tautan kustom beserta teks undangan WhatsApp otomatis.</p>
                <div class="row g-2">
                    <div class="col-md-7">
                        <input type="text" id="namaTamuUndangan" class="form-control" placeholder="Contoh: Kak Budi Utomo & Partner">
                    </div>
                    <div class="col-md-5">
                        <button onclick="buatLinkUndangan()" class="btn btn-primary w-100 fw-bold"><i class="bi bi-magic"></i> Generate & Kirim WA</button>
                    </div>
                </div>
                <div id="hasilLinkGenerator" class="mt-3 p-3 bg-light text-dark rounded-3 d-none border">
                    <div class="mb-2 text-wrap small"><strong>Link Undangan:</strong> <span id="linkHasil" class="text-break text-primary"></span></div>
                    <a id="btnKirimWA" href="#" target="_blank" class="btn btn-sm btn-success fw-bold"><i class="bi bi-whatsapp"></i> Kirim via WhatsApp</a>
                </div>
            </div>

            <div class="row mb-4 align-items-stretch">
                <div class="col-md-8">
                    <div class="row g-3 text-center h-100">
                        <div class="col-6">
                            <div class="card stat-card p-3 bg-card-custom border-start border-success border-4 h-100">
                                <small class="text-muted fw-bold text-uppercase d-block mb-1" style="font-size:0.7rem;">Tamu Hadir</small>
                                <h3 class="fw-bold text-success mb-0"><i class="bi bi-person-check-fill"></i> <?php echo $total_hadir; ?></h3>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card stat-card p-3 bg-card-custom border-start border-danger border-4 h-100">
                                <small class="text-muted fw-bold text-uppercase d-block mb-1" style="font-size:0.7rem;">Tamu Absen</small>
                                <h3 class="fw-bold text-danger mb-0"><i class="bi bi-person-x-fill"></i> <?php echo $total_absen; ?></h3>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card stat-card p-3 bg-card-custom border-start border-primary border-4 h-100">
                                <small class="text-muted fw-bold text-uppercase d-block mb-1" style="font-size:0.7rem;">Total Katering</small>
                                <h3 class="fw-bold text-primary mb-0"><i class="bi bi-cake2-fill"></i> <?php echo $total_pax_katering; ?> <span style="font-size:11px; font-weight:normal;">Pax</span></h3>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="card stat-card p-3 bg-card-custom border-start border-info border-4 h-100">
                                <small class="text-muted fw-bold text-uppercase d-block mb-1" style="font-size:0.7rem;">Rata-rata Pax</small>
                                <h3 class="fw-bold text-info mb-0"><i class="bi bi-people-fill"></i> <?php echo $rata_rata_pax; ?></h3>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mt-3 mt-md-0">
                    <div class="card stat-card p-3 bg-card-custom h-100 d-flex flex-column justify-content-center align-items-center text-center">
                        <small class="text-muted fw-bold mb-3 small text-uppercase">Visual Rasio RSVP</small>
                        <div class="donut-chart d-flex justify-content-center align-items-center">
                            <div class="chart-center d-flex justify-content-center align-items-center text-dark">
                                <?php echo $persen_hadir; ?>%
                            </div>
                        </div>
                        <div class="mt-2 small">
                            <span class="text-success">● Hadir (<?php echo $persen_hadir; ?>%)</span> | <span class="text-danger">● Absen (<?php echo $persen_absen; ?>%)</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card p-3 mb-4 border-0 shadow-sm rounded-3 bg-card-custom no-print">
                <div class="row g-2">
                    <div class="col-md-5">
                        <div class="input-group">
                            <span class="input-group-text bg-transparent border-end-0 text-muted"><i class="bi bi-search"></i></span>
                            <input type="text" id="searchAdmin" class="form-control border-start-0" placeholder="Cari nama pengirim...">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <select id="filterStatus" class="form-select">
                            <option value="all">🔍 Semua Status Kehadiran</option>
                            <option value="Hadir">🟢 Hanya Yang Hadir</option>
                            <option value="Tidak Hadir">🔴 Hanya Yang Absen</option>
                            <option value="pinned">📌 Khusus Pinned / VIP</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <select id="sorterEngine" class="form-select border-primary fw-semibold">
                            <option value="newest">🕒 Urutan: Paling Baru</option>
                            <option value="oldest">⏳ Urutan: Paling Lama</option>
                            <option value="pax-desc">🍖 Pax: Terbanyak</option>
                        </select>
                    </div>
                </div>
            </div>

            <?php if ($pesan != ''): ?>
                <div class="alert alert-<?php echo $status; ?> alert-dismissible fade show mb-4 shadow-sm fw-semibold no-print" role="alert">
                    <i class="bi bi-info-circle-fill me-2"></i> <?php echo $pesan; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div id="wrapper-ucapan" class="d-flex flex-column">
                <?php if (empty($daftar_ucapan)): ?>
                    <div class="text-center p-5 bg-card-custom rounded-3 shadow-sm">
                        <i class="bi bi-chat-left-dots-fill text-muted mb-3 d-block" style="font-size: 3.5rem;"></i>
                        <h5 class="fw-bold">Belum Ada Ucapan Masuk</h5>
                    </div>
                <?php else: ?>
                    <?php 
                    $total_data_sekarang = count($daftar_ucapan);
                    foreach ($daftar_ucapan as $index => $item): 
                        $check_pinned = isset($item['is_pinned']) && $item['is_pinned'] === true;
                        $warna_badge = (($item['status'] ?? '') === "Tidak Hadir") ? "bg-danger" : "bg-success";
                        $pax_count = isset($item['jumlah']) ? (int)$item['jumlah'] : 1;
                        
                        $nama_tamu = htmlspecialchars($item['nama']);
                        $text_wa = "Halo *$nama_tamu*, Terima kasih banyak ya sudah mengirimkan ucapan doa dan melakukan RSVP di undangan pernikahan kami (Ilham & Tarisa). Kehadiran dan doa tulusmu sangat berarti bagi kami berdua! 🙏✨";
                        $wa_link = "https://api.whatsapp.com/send?text=" . urlencode($text_wa);
                    ?>
                        <div class="card card-ucapan p-3 bg-card-custom mb-3 item-ucapan <?php echo $check_pinned ? 'pinned-card' : ''; ?>" 
                             data-index="<?php echo $index; ?>"
                             data-nama="<?php echo strtolower($nama_tamu); ?>" 
                             data-status="<?php echo htmlspecialchars($item['status'] ?? ''); ?>"
                             data-pax="<?php echo $pax_count; ?>"
                             data-pinned-status="<?php echo $check_pinned ? 'true' : 'false'; ?>">
                            
                            <div class="d-flex justify-content-between align-items-start gap-3">
                                <div class="w-75">
                                    <div class="d-flex align-items-center gap-2 flex-wrap">
                                        <h5 class="fw-bold mb-0" style="font-size: 1.1rem;">
                                            <?php if($check_pinned): ?><i class="bi bi-pin-angle-fill text-warning me-1"></i><?php endif; ?>
                                            <?php echo htmlspecialchars($item['nama']); ?>
                                        </h5>
                                        <span class="badge <?php echo $warna_badge; ?> badge-status">
                                            <?php echo htmlspecialchars($item['status'] ?? 'Hadir'); ?> (<?php echo $pax_count; ?> Pax)
                                        </span>
                                    </div>
                                    <small class="text-muted d-block mt-1" style="font-size: 0.8rem;"><i class="bi bi-clock-history"></i> Log Waktu: <?php echo htmlspecialchars($item['waktu'] ?? '-'); ?></small>
                                    <p class="mt-3 mb-0" style="font-size: 0.95rem; line-height: 1.6; white-space: pre-line;"><?php echo htmlspecialchars($item['ucapan']); ?></p>
                                </div>
                                
                                <div class="d-flex gap-1 no-print">
                                    <a href="<?php echo $wa_link; ?>" target="_blank" class="btn btn-sm btn-outline-success px-2.5 py-1.5 rounded-3" title="Balas Terima Kasih via WA">
                                        <i class="bi bi-whatsapp"></i>
                                    </a>
                                    <a href="reset_ucapan.php?pin_id=<?php echo $index; ?>" class="btn btn-sm <?php echo $check_pinned ? 'btn-warning text-white' : 'btn-outline-warning'; ?> px-2.5 py-1.5 rounded-3">
                                        <i class="bi bi-pin-angle"></i>
                                    </a>
                                    <a href="reset_ucapan.php?hapus_id=<?php echo $index; ?>" class="btn btn-sm btn-outline-danger px-2.5 py-1.5 rounded-3 fw-bold" onclick="return confirm('Yakin ingin membuang permanen ucapan ini?');">
                                        <i class="bi bi-trash3"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <div class="card p-4 border-2 border-danger rounded-3 bg-card-custom mt-5 shadow-sm no-print">
                <h5 class="text-danger fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill"></i> Danger Zone - Destruktif Reset Massal</h5>
                <p class="text-muted small mb-3">Tindakan menghapus seluruh database tamu secara permanen.</p>
                <form action="" method="POST" class="row g-2 align-items-center" onsubmit="return confirm('Apakah lo beneran yakin?');">
                    <div class="col-md-7">
                        <input type="text" name="confirm_text" class="form-control border-danger fw-bold" placeholder="Ketik kata 'HAPUS SEMUA' (Kapital) untuk membuka kunci" required>
                    </div>
                    <div class="col-md-5">
                        <button type="submit" name="action_reset_all" class="btn btn-danger w-100 fw-bold py-2"><i class="bi bi-lightning-charge-fill"></i> Eksekusi Hapus Semua Data</button>
                    </div>
                </form>
            </div>

        </div>
    <?php endif; ?>

</div>

<script>
    // Menyimpan Jumlah Data Saat ini Untuk Sistem Bunyi Bel Notifikasi
    let totalDataLokal = <?php echo isset($total_data_sekarang) ? $total_data_sekarang : 0; ?>;

    // Fungsi Generator Tautan WA Blast Undangan
    function buatLinkUndangan() {
        const inputNama = document.getElementById('namaTamuUndangan').value.trim();
        if(!inputNama) { alert('Ketik dulu nama tamunya, bro!'); return; }
        
        const slug = encodeURIComponent(inputNama);
        // Mendapatkan URL Protokol Lokasi File Saat Ini
        const baseUrl = window.location.href.substring(0, window.location.href.lastIndexOf('/'));
        const linkUndangan = baseUrl + "/index.html?to=" + slug;

        // Template Teks Undangan Elegan & Sopan
        const teksWA = `Tanpa mengurangi rasa hormat, izinkan kami mengundang Sekeluarga/Bapak/Ibu/Saudara/i *${inputNama}* untuk menghadiri acara pernikahan kami (Ilham & Tarisa).\n\nDetail informasi, rsvp, dan ucapan dapat diakses melalui tautan undangan digital berikut:\n👉 ${linkUndangan}\n\nMerupakan suatu kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu. Terima kasih banyak. 🙏✨`;
        
        document.getElementById('linkHasil').innerText = linkUndangan;
        document.getElementById('btnKirimWA').href = "https://api.whatsapp.com/send?text=" . concat(encodeURIComponent(teksWA));
        document.getElementById('hasilLinkGenerator').classList.remove('d-none');
    }

    document.addEventListener("DOMContentLoaded", function() {
        const themeSelector = document.getElementById('themeSelector');
        const searchInput = document.getElementById('searchAdmin');
        const filterSelect = document.getElementById('filterStatus');
        const sorterEngine = document.getElementById('sorterEngine');
        const wrapperUcapan = document.getElementById('wrapper-ucapan');

        // Theme Engine
        const savedTheme = localStorage.getItem('panel-vip-theme') || 'light';
        document.documentElement.setAttribute('data-theme', savedTheme);
        if(themeSelector) themeSelector.value = savedTheme;
        if(themeSelector) {
            themeSelector.addEventListener('change', function() {
                document.documentElement.setAttribute('data-theme', this.value);
                localStorage.setItem('panel-vip-theme', this.value);
            });
        }

        // Live Filter & Sort Engine
        function executeLiveFiltersAndSorting() {
            const query = searchInput ? searchInput.value.toLowerCase().trim() : '';
            const selectedStatus = filterSelect ? filterSelect.value : 'all';
            const currentSort = sorterEngine ? sorterEngine.value : 'newest';

            let items = Array.from(document.querySelectorAll('.item-ucapan'));

            items.forEach(item => {
                const nama = item.getAttribute('data-nama');
                const status = item.getAttribute('data-status');
                const isPinned = item.getAttribute('data-pinned-status') === 'true';

                const matchSearch = nama.includes(query);
                let matchFilter = (selectedStatus === 'all') || 
                                  (selectedStatus === 'pinned' && isPinned) || 
                                  (status === selectedStatus);

                if (matchSearch && matchFilter) {
                    item.style.setProperty('display', 'block', 'important');
                } else {
                    item.style.setProperty('display', 'none', 'important');
                }
            });

            items.sort((a, b) => {
                const pinA = a.getAttribute('data-pinned-status') === 'true';
                const pinB = b.getAttribute('data-pinned-status') === 'true';
                if (pinA && !pinB) return -1;
                if (!pinA && pinB) return 1;

                const indexA = parseInt(a.getAttribute('data-index'));
                const indexB = parseInt(b.getAttribute('data-index'));
                const paxA = parseInt(a.getAttribute('data-pax'));
                const paxB = parseInt(b.getAttribute('data-pax'));

                if (currentSort === 'newest') return indexB - indexA;
                if (currentSort === 'oldest') return indexA - indexB;
                if (currentSort === 'pax-desc') return paxB - paxA;
                return 0;
            });

            items.forEach(item => wrapperUcapan.appendChild(item));
        }

        if(searchInput) searchInput.addEventListener('input', executeLiveFiltersAndSorting);
        if(filterSelect) filterSelect.addEventListener('change', executeLiveFiltersAndSorting);
        if(sorterEngine) sorterEngine.addEventListener('change', executeLiveFiltersAndSorting);
        if(wrapperUcapan) executeLiveFiltersAndSorting();

        // Fitur Pemantau Data Realtime & Auto Sound Ringtone
        setInterval(function(){
            fetch(window.location.href)
            .then(response => response.text())
            .then(html => {
                let parser = new DOMParser();
                let doc = parser.parseFromString(html, 'text/html');
                let newItems = doc.querySelectorAll('.item-ucapan');
                if(newItems.length > totalDataLokal && totalDataLokal !== 0) {
                    document.getElementById('notifSound').play().catch(e => console.log('Audio played'));
                    setTimeout(() => { window.location.reload(); }, 1500);
                }
            });
        }, 8000); // Mengecek server otomatis setiap 8 detik sekali
    });
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
