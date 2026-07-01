===================================================================
DOKUMENTASI SISTEM LIVE STREAM & PHOTOBOOTH — ILHAM & TARISA
===================================================================

1. AKSES UTAMA PANITIA / ADMIN:
   - URL Login: weddnghmtr.host.adellya.my.id/gallery/login.php
   - Password Bawaan: wedding2026
   
2. PANEL UTAMA SINKRONISASI PHOTOBOOTH TAMU:
   - URL: weddnghmtr.host.adellya.my.id/gallery/sync_gallery.php
   - Fungsi: Menampilkan 3 foto terakhir tamu untuk dicocokkan.
   - Proteksi: Wajib login session.

3. PANEL LIVE STREAM FOTOGRAFER WO:
   - URL Tampilan Layar/Projector: weddnghmtr.host.adellya.my.id/gallery/gallery_photographer.php
     (Layar ini otomatis refresh setiap 30 detik, biarkan standby di proyektor).
     
4. LINK CEPAT UPLOAD FOTOGRAFER (BYPASS LOGIN):
   - URL: weddnghmtr.host.adellya.my.id/gallery/upload_photographer.php?token=pasukan_dewa
   - Fungsi: Bagikan link ini ke WhatsApp asisten fotografer. Mereka 
     bisa langsung upload banyak foto sekaligus tanpa perlu ketik password.

5. DIAGNOSTIK SERVER (SEBELUM HARI-H):
   - URL: weddnghmtr.host.adellya.my.id/gallery/test_connection.php
   - Fungsi: Memastikan folder uploads/ dan uploads_photographer/ 
     sudah bisa ditulis (writable) oleh server.

6. MAINTENANCE:
   - Jika ada file gagal upload berukuran 0 Byte, bersihkan manual 
     lewat URL: weddnghmtr.host.adellya.my.id/gallery/cron_cleanup.php
===================================================================
