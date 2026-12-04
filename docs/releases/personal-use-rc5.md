# Personal Use RC5 — Cycle112

**RC5 READY untuk pembuktian fungsi Owner.** V0.11.15-dev, baseline Cycle111 `bb296a8e1a2954e00d1d2058645beed269df1586`. LIVE tetap RC4 berdasarkan laporan Owner; siklus ini tidak memasang ke LIVE.

[ZIP](../../dist/sanro-ai-assistant-0.11.15-dev-personal-use-rc5.zip) · [SHA256 manifest](../../dist/SHA256SUMS) · [Preview aktual](../evidence/cycle-112/README.md) · [Checkpoint](../checkpoints/native-cycle-112.md) · [Rollback](personal-use-rc5-rollback.md).

SHA256 `5b1e7159c76c4d64737f8b4c13b516f5381fc87063f249799d03811894ae5eda`.50 file, ZIP QA/RC5 identik dan reproducible; seluruh isi cocok dengan source yang diuji.

Administrator membuka AI Provider untuk memilih provider/model, memverifikasi privasi dan akses tanpa biaya, menetapkan batas, lalu mengizinkan AI privat atau publik secara terpisah. Chat Privat dapat memakai AI otomatis saat widget/inference publik OFF. Izin Test Connection tersendiri, credential tersimpan tidak berarti koneksi berhasil. Grant baru default OFF; setting existing tidak direset. Aktivasi widget publik tetap terpisah dari grant AI publik.

Buyer cukup mengetik dan Kirim. Sapaan/FAQ/produk/harga/stok/KB dijawab native sebelum AI. AI hanya membantu memilih sumber resmi jika diperlukan; jawaban adalah kutipan sumber tersebut. Tidak ada checkbox operasional per pertanyaan atau diagnostik provider di chat. Diagnostik tersedia pada panel administrator. Jika AI mati/gagal/kuota habis, layanan native dan WhatsApp tetap tersedia. Tidak ada fallback berbayar atau retry otomatis. Harga/stok/status/kebijakan tidak diciptakan AI.

Izin operasional administrator tidak menggantikan persetujuan pemrosesan data pelanggan. Review riwayat dan ringkasan WhatsApp mempertahankan persetujuan masing-masing. Bila kebijakan situs mewajibkan consent sebelum AI publik, aktifkan kebijakan admin yang terpisah: tanpa bukti tepercaya dari integrasi privasi server, AI publik menolak. Kontrak teknis di [checkpoint](../checkpoints/native-cycle-112.md). Tidak ada pernyataan hukum atau CMP yang otomatis tersedia.

Private Chat memakai capability+HTTPS+nonce+same-origin+POST+no-store. Jalur verifikasi kepemilikan pesanan tetap wajib; tidak ada bypass administrator. Payload provider hanya istilah tersaring/judul resmi; tidak mengirim chat mentah, OTP, credential atau transaksi. Vault, atomik quota/rate/circuit, Groq model/TLS/token/privacy/no-cost gates dipertahankan. CSS dan geometri visual Sandra LOCKED tidak diubah.

PASS:324 assertion dalam15 program targeted,105 lint/identity,78 runtime+5 orchestration+1 independent cleanup,80 Chromium desktop/mobile320/360/390 checks,12 screenshot. Tiga transport selector sintetis pada run final, request provider nyata0. QA original dipulihkan; budget day3/month3 dan circuit tetap persis, tanpa reset/refund. Upgrade mempertahankan Sandra/14KB/7FAQ/4actions/WhatsApp/vault dan rollback RC4 lulus.

Review Owner, pengujian Groq nyata baru dan perangkat fisik belum dilakukan. Jangan menganggap synthetic PASS atau Test Connection sebelumnya sebagai acceptance inference nyata. Tidak ada install LIVE/merge/perubahan plugin lain/hosting, biaya tambahan atau audit kosmetik WPCS. Lisensi komersial DEFERRED. Reuse evidence valid sebelumnya; berhenti pada RC5 READY.

Implementation/package/evidence commit: `0b1b560f0e1eff6f310506737a13b07dbc19f8d7` on develop; all64 uploaded Git blob hashes match local bytes and expected parent/ref verified. Hosted workflow [run47394773590](https://github.com/arioguswara-oss/SANRO-AI-Assistant/actions/runs/47394773590) / job145257279854 failed before test execution: runner_id0, steps empty. Exact service/account cause unverified; no hosted CI PASS or blind retry. [CI record](../evidence/cycle-112/github-ci.json). Targeted local/runtime/Chromium acceptance remains PASS.
