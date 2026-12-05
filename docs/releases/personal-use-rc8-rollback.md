# Rollback Personal Use RC8

Tidak ada deploy/rollback LIVE dalam Cycle118. Prosedur berikut disiapkan untuk upgrade terotorisasi terpisah.

1. Simpan backup paket plugin saat ini, database dan konfigurasi SANRO/vault melalui mekanisme backup server yang aman; jangan menaruh API key atau database di repository. Catat penggunaan/circuit saat backup. Jangan mengekspor key ke browser/log.
2. Nonaktifkan izin inference publik/privat jika diperlukan, lalu ganti **hanya paket SANRO AI Assistant** dengan [RC7](../../dist/sanro-ai-assistant-0.11.17-dev-personal-use-rc7.zip). SHA256 RC7: `eca4492c9c2ab04576d5813eea449dc794bde78bd7f534cf1801f7536a7c5893`. Pertahankan raw option/vault dan tabel rate existing; jangan menjalankan uninstall atau menghapus tabel.
3. RC8 tidak mengubah schema versi1 atau identitas HMAC budget hari/bulan. RC7 mengabaikan field baru dan memakai batas konservatif lamanya. Receipt/token rows baru tetap boleh kedaluwarsa melalui retensi existing; jangan menghapus/reset accounting/circuit agar bisa mencoba lagi. Counter request yang sudah dipakai tetap terpakai.
4. Jika restore database sungguh diperlukan, lakukan hanya pada scope backup SANRO yang disetujui; pertahankan accounting dan circuit paling mutakhir, jangan mengganti transaksi WooCommerce/customer atau mengembalikan budget ke snapshot lama. Restore database LIVE menyeluruh tidak diuji/diotorisasi oleh siklus ini. Restore schema tidak diperlukan untuk RC8→RC7.
5. Verifikasi identitas Sandra, seluruh KB/FAQ/actions/WhatsApp, credential vault, gate, ownership, schema/cron/HPOS dan counter sebelum mengizinkan penggunaan lagi. Mengaktifkan AI/preset tetap keputusan administrator, tanpa Test Connection otomatis.

QA membuktikan upgrade RC7→RC8 mempertahankan raw option/vault; RC8→RC7 package rollback mempertahankan seluruh konfigurasi baru/lama, vault dan request yang telah dikonsumsi. Fixture database/settings kemudian dikembalikan ke snapshot QA awal dengan accounting/circuit nyata tetap sama. Paket QA asli juga dipulihkan byte-identik. Ini bukan uji restore database production.
