# RC5 targeted rollback

LIVE tetap Owner-reported RC4; siklus ini tidak memasang atau rollback LIVE. Instalasi/rollback LIVE memerlukan otorisasi terpisah.

Sebelum instalasi yang diotorisasi, simpan ZIP RC4 terpin dan snapshot privat opsi SANRO `sanro_ai_settings_v1`, ciphertext `sanro_ai_credential_v1_*`, connection-result options dan salts WordPress existing. Jangan export plaintext key atau commit snapshot. RC5 tidak menambah schema/database migration; dua flag privat/consent baru memakai opsi existing. Quota/circuit terpisah tidak termasuk snapshot untuk di-restore.

Rollback paket: ganti hanya plugin SANRO dengan [RC4](../../dist/sanro-ai-assistant-0.11.14-dev-personal-use-rc4.zip), SHA256 `b9e028f5a562a6ae3af456b2d67a09bf5077ee48531e058112d46ecf070d77fb`. Pertahankan settings/vault/orders/budget/circuit terkini. RC4 membaca layout yang sama dan kembali ke checkbox operasional per pertanyaan lama; flag privat baru tidak mengotorisasi RC4. Jangan menganggap semantik izin RC5 tetap berlaku pada kode RC4. Public grant existing selalu diperiksa ulang sesuai state sebelum install.

Jika perlu rollback pengaturan, merge hanya field SANRO yang memang berubah dari snapshot privat, pertahankan perubahan toko lain. Jangan restore database lama di atas order baru, mengganti salts, mereset/refund quota/rate/circuit atau menyalakan gate. Verifikasi identitas/visual Sandra,14KB/7FAQ/4actions, WhatsApp, ciphertext dan state publik aktual.

QA aktual membuktikan RC4→RC5 preservasi raw settings/ciphertext; RC5→RC4 package rollback membaca data; targeted snapshot settings rollback; pemulihan paket/settings/vault/results/cron/HPOS/theme semula; wp-config/wrapper byte-identical; accounting sintetis dihapus dan diperiksa read-only. Tidak ada rollback database penuh, data pelanggan nyata atau deployment LIVE.
