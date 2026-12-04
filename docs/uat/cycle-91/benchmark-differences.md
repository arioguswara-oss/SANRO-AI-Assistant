# Cycle 91 — perbedaan terhadap Aksita V1.3 LOCKED

Status **UAT READY, Owner visual acceptance PENDING**. Tidak ada CSS/JS/PHP plugin atau desain widget yang diubah. Acuan [benchmark revision 3](../../benchmarks/aksita-widget-v1.md); lihat [screenshot aktual](owner-preview.md).

| Area | Kandidat aktual V0.11.2-dev | Perbedaan / batas acceptance |
|---|---|---|
| Identitas | Header **Sandra Kaoscetak.id**, greeting Sandra | Nama diterapkan lewat pengaturan; bukan klaim persona/aset visual final sudah diterima. |
| Preset launcher | Kiri bawah, 50×50 px, radius14, offset sisi/bawah15, #1a1a1a | Ukuran/posisi sesuai preset. Pengukuran mobile completion: x15, y779, bottom829 pada viewport390×844 (jarak bawah15). |
| Ikon/logo | Avatar attachment belum tersedia; ikon native default | Pada capture Chromium ikon tampil sebagai glyph kosong/kotak. Tidak sama dengan ikon apparel kuning/putih reference. Tidak dibuat atau diganti tanpa aset/persetujuan Owner. |
| Header WhatsApp | Link teks **WhatsApp** sebelum tombol tutup, terlihat pada desktop/mobile | Reference memakai kontrol ikon36×36; kandidat berupa teks. Ukuran aktual mobile sekitar78.64×28.30 px. Tidak diubah menjadi ikon. |
| Tujuan WhatsApp | Fixture sintetis `6280000000000`; tidak diklik/dihubungi | Bukan nomor CS Owner yang diverifikasi. Capture membuktikan kontrol terlihat, bukan handover ke akun WhatsApp aktual. |
| Viewport mobile | Panel x15,y134,width362,height635 pada390×844; header/input/footer terlihat, overflow horizontal false pada completion | Target75% viewport=633 px; outer box aktual635 px termasuk border (lebih2 px). Margin atas134 px melebihi12 px. Catat selisih, tidak mengubah CSS untuk menyamakan. |
| Panel/greeting | Header, tombol tutup, input dan footer terlihat; welcome/FAQ/KB/katalog/pesanan berhasil ditampilkan | Spasi, tipografi, label tombol, susunan quick action dan consent adalah implementasi native SANRO saat ini; belum disetujui sebagai parity pixel dengan reference. |
| Form pesanan mobile | Form native terbuka dan OTP dapat diselesaikan; screenshot form menunjukkan placeholder nomor/email terpotong pada field yang sempit | Layout baris perlu review kegunaan Owner. Tidak dilebarkan, ditumpuk ulang atau didesain ulang dalam siklus ini. |
| Toko/tema | Twenty Twenty-Five pada QA existing | Bukan Flatsome/tema buyer LIVE. Identitas halaman diberi label QA dan seluruh contoh bisnis sintetis. |
| Editor Studio | Kebijakan source saat ini mengecualikan URL `sanro_studio_editor`; tidak diubah atau dicapture sebagai Studio aktual | Reference mobile editor memiliki offset85 px. Clearance toolbar/editor native belum dibuktikan; preset regular pada capture tetap15 px. |
| Perangkat | Chromium desktop1440×1000 dan viewport mobile390×844 | Belum Android Chrome/iOS fisik, keyboard terbuka, orientation/safe-area acceptance. Screenshot Owner atas Aksita tetap evidence reference, bukan native SANRO. |
| Fallback/handover | WhatsApp tersedia di header; provider OFF selama native demo | Tidak mengulang fallback/script-outage suite atau mengirim pesan nyata. Destination dan fallback regresi penuh tetap belum diterima dalam Cycle91. |
| Data dan AI | FAQ native, ukuran dari KB, katalog/order WooCommerce sintetis; OTP ditangkap privat | Tidak ada customer data, Groq test atau inference baru. Harga/ukuran bukan penawaran/ukuran Kaoscetak.id aktual. |

Tidak ada perubahan desain yang disimpulkan dari daftar ini. Owner menilai galeri terlebih dahulu; keputusan perubahan dan acceptance visual dicatat setelah review. Release/public inference tetap OFF dan tidak ada merge/deploy LIVE.
