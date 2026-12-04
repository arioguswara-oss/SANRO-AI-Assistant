# Persiapan UAT visual buyer — Cycle 90

Status **READY FOR REVIEW / NOT EXECUTED**. Groq fixed synthetic admin runtime telah PASS pada Cycle 90; hal ini tidak menyatakan visual buyer, customer inference, atau release diterima. Versi kandidat V0.11.2-dev; widget tidak diubah. Benchmark **Aksita WhatsApp Bridge V1.3 / revision 3 LOCKED** tetap menjadi acuan. Aksita dan Click to Chat bukan dependensi runtime SANRO.

Buka [paket review offline](review.html), lalu isi [lembar hasil buyer](buyer-results.csv). Semua hasil awal PENDING. Simpan screenshot per kasus, perangkat/browser/tema, viewport dalam CSS px, tanggal dan reviewer. Jangan mengubah status menjadi PASS hanya karena evidence lama ada.

## Evidence yang tersedia

- [Desktop Cycle 85](../../evidence/cycle-85/theme-desktop.png) dan [mobile Cycle 85](../../evidence/cycle-85/theme-mobile.png): screenshot asli tema Twenty Twenty-Five pada V0.11.0-dev, dipakai kembali sebagai baseline historis. Bukan tangkapan baru V0.11.2 atau bukti visual parity dengan Aksita.
- Screenshot lama memakai sisi kanan dan tidak menunjukkan WhatsApp header; jangan menganggap preset kiri/logo/nomor WhatsApp buyer sudah diuji. Fixture historis belum membuktikan konfigurasi buyer.
- [Benchmark LOCKED](../../benchmarks/aksita-widget-v1.md) mencatat Owner menerima tampilan Android Chrome pada referensi V1.3. Bukti itu bukan acceptance native SANRO.
- [Hasil Groq Cycle 90](../../evidence/cycle-90/report-request.json): HTTP 200, pilihan sumber 2, 187 token, satu request; tidak perlu request provider lain selama UAT visual.

## Penyiapan sesi buyer berikutnya

Gunakan QA existing dan data sintetis. Jangan menjalankan ulang suite yang sudah valid. Kandidat ZIP tetap `dist/sanro-ai-assistant-0.11.2-dev-qa.zip`, SHA-256 `bac46a1ecaae7252e3e9114c82ee155d72add43abe7873bb7d8ee4cce5ce9447`. Runtime sudah dipulihkan ke V0.11.0-dev setelah tes provider; kandidat belum ditinggalkan aktif untuk buyer. Sebelum sesi visual baru, snapshot pengaturan, muat kandidat secara sementara pada QA, lalu restore paket/pengaturan/cron/HPOS setelah sesi tanpa mengembalikan budget atau circuit.

Aktifkan hanya pengaturan tampilan lokal yang diperlukan untuk sesi QA: preset kiri 50×50/radius14/offset15/dark, identitas/logo lokal yang sudah disetujui Owner, dan nomor WhatsApp Owner yang sudah diverifikasi. Jangan membuat logo baru atau menebak nomor tujuan. Jika aset/nomor belum tersedia, beri kasus terkait BLOCKED. Keamanan provider/public inference tetap OFF; semua HTTP eksternal dan email diblokir. Klik WhatsApp diperiksa dengan intercept navigasi atau inspeksi href tanpa membuka klien/mengirim pesan. Gunakan respons lokal deterministik atau simulasi kegagalan lokal; tidak ada request Groq tambahan. Daily allowance kini 3/3 terpakai; jangan menaikkan/reset cap.

Sediakan desktop Chrome/Firefox dan Android Chrome fisik; iOS Safari bila termasuk target buyer. Chromium emulasi lama tidak membuktikan keyboard/safe area perangkat fisik. Tema buyer/Flatsome dan SANRO Studio QA belum tersedia dalam evidence historis: tandai BLOCKED jika target tidak tersedia, tanpa menyentuh LIVE. Tidak membuka port publik atau memasang reference embed.

## Kasus untuk buyer

### VIS-01 — Satu launcher dan preset

Langkah: Desktop dan mobile, panel tertutup; scroll halaman.

Kriteria: Satu launcher; preset kiri bawah 50×50 px, radius 14 px, jarak sisi/bawah 15 px; tidak bergeser saat scroll. Nilai ini preset, bukan default global wajib.

Status: **PENDING**. Evidence/reviewer: belum diisi.

### VIS-02 — Identitas dan header

Langkah: Buka panel pada halaman toko.

Kriteria: Nama dan logo yang disetujui terlihat lengkap; WhatsApp di header sebelum tombol tutup; input dan footer Powered by Sanrotech.com terbaca.

Status: **PENDING**. Evidence/reviewer: belum diisi.

### VIS-03 — Viewport mobile V1.3

Langkah: Android Chrome fisik, portrait; buka panel.

Kriteria: Header, WhatsApp, tutup, input dan footer terlihat; target tinggi maksimum 75% viewport dinamis, margin atas aman 12 px; tidak terpotong.

Status: **PENDING**. Evidence/reviewer: belum diisi.

### VIS-04 — Keyboard dan orientasi

Langkah: Fokus input, buka/tutup keyboard, rotasi portrait/landscape; ulang pada iOS Safari.

Kriteria: Input dan header tetap terjangkau, tidak ada overflow horizontal; toolbar browser dan safe area tidak menutupi kontrol.

Status: **PENDING**. Evidence/reviewer: belum diisi.

### VIS-05 — Desktop dan sesi

Langkah: Buka, minimalkan, buka lagi; keyboard Tab/Enter/Escape dan scroll.

Kriteria: Isi percakapan tetap ada, fokus terlihat dan urutan kontrol masuk akal; tidak membuka otomatis atau mengirim request AI saat minimize/scroll.

Status: **PENDING**. Evidence/reviewer: belum diisi.

### VIS-06 — WhatsApp dan fallback

Langkah: Periksa URL dengan intercept navigasi; simulasikan widget/script gagal dan jawaban AI tidak tersedia secara lokal.

Kriteria: Tujuan wa.me sesuai nomor Owner yang diverifikasi; satu jalur bantuan manusia tetap terlihat dan dapat dijangkau. Jangan kirim pesan WhatsApp nyata atau panggil provider.

Status: **PENDING**. Evidence/reviewer: belum diisi.

### VIS-07 — Editor buyer

Langkah: Gunakan SANRO Studio QA jika tersedia; mobile lebar <=767 px; upload/desain tanpa mengirim pesanan.

Kriteria: Launcher/panel/fallback tidak menutup kontrol utama. Referensi editor memiliki jarak bawah 85 px; halaman biasa tetap 15 px. Catat bila strategi konfigurasi per halaman belum dapat dibuktikan.

Status: **PENDING**. Evidence/reviewer: belum diisi.

### VIS-08 — Pengaturan dan tema

Langkah: Preview desktop/mobile, simpan/reload; posisi kiri/kanan; halaman katalog/produk/cart/checkout.

Kriteria: Preview dan halaman tersimpan konsisten; kontrol utama toko tetap bisa dipakai; visibilitas halaman sesuai aturan. Tidak mengubah tema atau widget pihak ketiga.

Status: **PENDING**. Evidence/reviewer: belum diisi.

### VIS-09 — Reload dan cache

Langkah: Reload/Incognito pada tema buyer QA; cache topology yang tersedia saja.

Kriteria: Tampilan/preset konsisten, launcher tidak ganda; popup otomatis OFF; tidak ada request AI tambahan. Persistent cache tanpa backend diberi BLOCKED, bukan PASS.

Status: **PENDING**. Evidence/reviewer: belum diisi.

### VIS-10 — Keputusan buyer

Langkah: Bandingkan bukti setiap kasus dengan V1.3 LOCKED.

Kriteria: Buyer mengisi PASS/FAIL/BLOCKED dan catatan/screenshot; Owner menandatangani acceptance terpisah. Tidak ada perubahan desain atau release otomatis.

Status: **PENDING**. Evidence/reviewer: belum diisi.

## Gate keputusan

Paket ini mempersiapkan review; tidak mengeksekusi atau menandatangani UAT. Rekam defect konkret dahulu, jangan desain ulang widget tanpa persetujuan Owner. Acceptance visual, public-inference authorization, RC/release dan deployment LIVE adalah keputusan terpisah; semuanya tetap belum diberikan oleh hasil Groq ini.
