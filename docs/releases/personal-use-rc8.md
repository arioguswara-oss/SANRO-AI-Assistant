# Personal Use RC8 — Cycle118

**RC8 READY untuk pembuktian fungsi Owner pada widget buyer setelah instalasi yang diotorisasi terpisah.** V0.11.18-dev; baseline develop `c0aa4950f13aef11e319d01ef009c5fe014c3e2a`. LIVE tetap RC7 sesuai laporan Owner; tidak diubah oleh siklus ini.

[ZIP RC8](../../dist/sanro-ai-assistant-0.11.18-dev-personal-use-rc8.zip) · [SHA256](../../dist/SHA256SUMS) · [Preview aktual](../evidence/cycle-118/README.md) · [Konfigurasi](../configuration-agent-intelligence.md) · [Checkpoint](../checkpoints/native-cycle-118.md) · [Rollback RC7](personal-use-rc8-rollback.md).

SHA256 `cb69d380d59c0ce694dfdb31d3a58f8bfcd0886a49adc15f626b1c884acb28e9`.54 file plugin; ZIP QA dan RC8 byte-identik, deterministic rebuild dan kesetaraan source diverifikasi.

Lima keluaran:
1. RAG lokal dari isi sumber publik yang disetujui (halaman/artikel/deskripsi produk/FAQ), paragraf dan tabel, relevansi konten/topik, cache fingerprint dan invalidasi saat sumber berubah/dihapus/unapproved/unpublish. Tidak ada embedding/vector service berbayar.
2. Komposisi Groq terpisah/default OFF: enum intent dan cuplikan publik tertinjau, tanpa pertanyaan/riwayat/PII/ukuran tubuh/transaksi/key. ID/span faktual harus cocok persis; model menyusun fakta, bukan membuat klaim baru. Low reasoning, temperature0,2, maksimum2.000 karakter/768 completion tokens, TLS/timeout/no retry dan native fallback.
3. Menu Instruksi & Perilaku AI: peran/gaya, instruksi lokal yang dikompilasi ke kontrol aman, panjang, konteks sesi, unknown/clarification dan persetujuan fingerprint cuplikan. Konteks FAQ ketik/tombol/quick action dipakai untuk follow-up; pertanyaan umum tentang cara mengikuti topik sebelumnya. Persistent Context OFF. Sandra visual LOCKED.
4. Kuota request/token atomik bersama pada tabel existing, dengan profil Groq Free Plan yang memerlukan persetujuan dan verifikasi kuota akun. Tidak otomatis memperbesar nilai existing atau mereset penghitung/circuit. Default request lama tetap efektif sampai disetujui. Remaining/actual/estimated usage, anti-spam dan HTTP429/reset-header pause; provider lain tidak mewarisi profil Groq. Envelope konservatif5.500 token dapat membatasi RPM efektif jauh di bawah preset nominal; kapasitas token bukan jaminan800 jawaban/hari.
5. Targeted unit/lint, WordPress/WooCommerce existing, concurrency empat proses, resource-specific token/request/rate admissions, buyer desktop/mobile320/360/390, admin form/nonce, upgrade dan rollback; screenshot, paket dan checkpoint terkonsolidasi.

Harga/stok dan transaksi tetap WooCommerce; ukuran memakai aturan RC7; ownership/OTP/tracking/vault tidak ditulis ulang. Mode publik/privat tetap terpisah dan tidak otomatis aktif. Persetujuan operasional administrator tidak menggantikan consent data pelanggan yang diwajibkan situs. Native dan WhatsApp tersedia saat AI diblokir/gagal/kuota habis.

Acceptance membuktikan kontrak generatif dan hasil sintetis, bukan kualitas jawaban model aktual. Instruksi bebas tidak dieksekusi: field instruksi lokal mendukung kontrol gaya yang didokumentasikan, sedangkan fakta/kebijakan harus berada di KB. Parafrase bebas tidak diterima tanpa pembuktian faktual. InnoDB diperlukan untuk admission multi-counter; QA tidak mempunyai persistent external object cache, jadi kompatibilitas cache server aktual/physical device/tema LIVE tetap batas uji. Notice Action Scheduler existing terlihat pada screenshot admin QA dan tidak diubah.

Tidak ada provider request aktual, email nyata, kurir, biaya tambahan, quota/circuit reset, sudo, port publik, audit kosmetik WPCS, perubahan plugin lain/hosting, merge atau deploy LIVE. Lisensi DEFERRED. Owner berikutnya menguji widget buyer, bukan Private Pilot; aktivasi/peninjauan sumber/kuota dilakukan manual pada dashboard setelah instalasi yang disetujui.
