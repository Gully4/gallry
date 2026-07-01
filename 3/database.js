// ========================================================
// ONLINE DATABASE ENGINE (FETCH API) - weddinghamtar.com
// ========================================================

/**
 * 1. Mengambil semua data ucapan dari file ucapan.json di server.
 * Menggunakan anti-cache (?v=timestamp) agar browser selalu mengambil data real-time.
 */
function ambilSemuaUcapan() {
    return fetch('ucapan.json?v=' + Date.now())
        .then(response => {
            if (!response.ok) {
                throw new Error('Gagal memuat file ucapan.json dari server');
            }
            return response.json();
        })
        .catch(error => {
            console.error('Error Database Engine:', error);
            return []; // Kembalikan array kosong jika terjadi kesalahan
        });
}

/**
 * 2. Mengambil data langsung dari server lalu merendernya ke dalam elemen HTML secara dinamis.
 * @param {string} elementId - ID dari kontainer HTML tempat ucapan akan ditampilkan (misal: 'ucapanContainer')
 */
function muatUcapanDariFolder(elementId = 'ucapanContainer') {
    const container = document.getElementById(elementId);
    if (!container) return;

    // Tampilkan efek loading sederhana selagi mengambil data
    container.innerHTML = '<p style="text-align:center; opacity:0.6; font-size:0.9rem;">Menghubungkan ke server...</p>';

    ambilSemuaUcapan().then(listRSVP => {
        container.innerHTML = ''; // Bersihkan container dari teks loading

        if (!listRSVP || listRSVP.length === 0) {
            container.innerHTML = '<p style="text-align:center; opacity:0.5; font-style:italic; font-size:0.9rem; padding: 10px;">Belum ada ucapan. Yuk, jadi yang pertama memberikan doa restu!</p>';
            return;
        }

        // Urutkan data dari yang paling baru di atas agar estetik
        const dataTerbalik = [...listRSVP].reverse();

        dataTerbalik.forEach(data => {
            // Validasi data ucapan agar tidak merender baris kosong
            if (!data.ucapan || data.ucapan.trim() === '') return;
            
            // Set warna badge berdasarkan status konfirmasi kehadiran
            const badgeStyle = data.kehadiran === 'Hadir' 
                ? 'background: rgba(46, 204, 113, 0.15); color: #2ecc71; border: 1px solid rgba(46, 204, 113, 0.3);' 
                : 'background: rgba(231, 76, 60, 0.15); color: #e74c3c; border: 1px solid rgba(231, 76, 60, 0.3);';
            
            const statusText = data.kehadiran === 'Hadir' ? '✅ Hadir' : '❌ Absen';

            // Render komponen box ucapan tamu ke dalam halaman HTML
            container.innerHTML += `
                <div class="ucapan-item" style="background: rgba(255,255,255,0.04); padding: 16px; border-radius: 12px; margin-bottom: 15px; border: 1px solid rgba(212,175,55,0.15); text-align: left; box-shadow: 0 4px 10px rgba(0,0,0,0.15);">
                    <h4 style="color: #f6e7a0; margin: 0 0 6px 0; font-size: 0.95rem; display: flex; align-items: center; gap: 8px; font-weight: 600;">
                        <span>${escapeHtml(data.nama)}</span>
                        <span style="font-size: 0.75rem; padding: 2px 10px; border-radius: 20px; font-weight: 500; ${badgeStyle}">${statusText}</span>
                    </h4>
                    <p style="margin: 0 0 8px 0; font-size: 0.9rem; line-height: 1.5; color: #ffffff; opacity: 0.9; white-space: pre-wrap;">"${escapeHtml(data.ucapan)}"</p>
                    <small style="font-size: 0.75rem; color: #ffffff; opacity: 0.4; display: block; text-align: right;">${data.waktu || ''}</small>
                </div>
            `;
        });
    });
}

/**
 * Helper Fungsi Keamanan untuk mencegah aksi XSS (Script Injection) dari tamu iseng
 */
function escapeHtml(text) {
    if (!text) return '';
    return text
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;");
}
