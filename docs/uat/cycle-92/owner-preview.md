# Sandra — Cycle92 final visual polish

**LOCKED Visual Baseline V1 dipertahankan. Kandidat V0.11.3-dev siap review polish.** Owner telah menerima konsep visual Cycle91; perubahan berikut hanya lima area polish yang diizinkan. Public inference OFF, tidak ada request Groq, tidak ada redesign atau perubahan source Studio.

[Galeri offline](preview.html) · [Acceptance dan batas pengujian](../../acceptance-cycle-92.md) · [Checksum paket](../../evidence/cycle-92/package-integrity.json).

Before adalah screenshot aktual Cycle91 yang dipertahankan tanpa perubahan. After adalah screenshot aktual V0.11.3-dev pada QA existing. Isi percakapan pada state open/form dapat berbeda karena regresi FAQ; perbandingan ini menilai layout dan kontrol. Tidak ada retouch atau mockup gambar.

## desktop-closed

| Before — Cycle91 | After — Cycle92 |
|---|---|
| [![Before desktop-closed](../../evidence/cycle-91/desktop-closed.png)](../../evidence/cycle-91/desktop-closed.png) | [![After desktop-closed](../../evidence/cycle-92/after-desktop-closed.png)](../../evidence/cycle-92/after-desktop-closed.png) |

## desktop-open

| Before — Cycle91 | After — Cycle92 |
|---|---|
| [![Before desktop-open](../../evidence/cycle-91/desktop-open.png)](../../evidence/cycle-91/desktop-open.png) | [![After desktop-open](../../evidence/cycle-92/after-desktop-open.png)](../../evidence/cycle-92/after-desktop-open.png) |

## mobile-closed

| Before — Cycle91 | After — Cycle92 |
|---|---|
| [![Before mobile-closed](../../evidence/cycle-91/mobile-closed.png)](../../evidence/cycle-91/mobile-closed.png) | [![After mobile-closed](../../evidence/cycle-92/after-mobile-closed.png)](../../evidence/cycle-92/after-mobile-closed.png) |

## mobile-open

| Before — Cycle91 | After — Cycle92 |
|---|---|
| [![Before mobile-open](../../evidence/cycle-91/mobile-open.png)](../../evidence/cycle-91/mobile-open.png) | [![After mobile-open](../../evidence/cycle-92/after-mobile-open.png)](../../evidence/cycle-92/after-mobile-open.png) |

## mobile-order-form

| Before — Cycle91 | After — Cycle92 |
|---|---|
| [![Before mobile-order-form](../../evidence/cycle-91/mobile-order-form.png)](../../evidence/cycle-91/mobile-order-form.png) | [![After mobile-order-form](../../evidence/cycle-92/after-mobile-order-form.png)](../../evidence/cycle-92/after-mobile-order-form.png) |

## Viewport, keyboard dan Studio

Panel mobile outer height sekarang633px pada390×844 (tepat75%, sebelumnya635px). WhatsApp hit target36×36px; ikon24px. Launcher tetap50×50/radius14/offset15/dark. Form mobile bertumpuk, placeholder lengkap pada390px dan320px.

### after-mobile-narrow

[![after-mobile-narrow](../../evidence/cycle-92/after-mobile-narrow.png)](../../evidence/cycle-92/after-mobile-narrow.png)

### after-mobile-keyboard-insets

[![after-mobile-keyboard-insets](../../evidence/cycle-92/after-mobile-keyboard-insets.png)](../../evidence/cycle-92/after-mobile-keyboard-insets.png)

### after-mobile-editor-closed

[![after-mobile-editor-closed](../../evidence/cycle-92/after-mobile-editor-closed.png)](../../evidence/cycle-92/after-mobile-editor-closed.png)

### after-mobile-editor-open

[![after-mobile-editor-open](../../evidence/cycle-92/after-mobile-editor-open.png)](../../evidence/cycle-92/after-mobile-editor-open.png)

### after-landscape

[![after-landscape](../../evidence/cycle-92/after-landscape.png)](../../evidence/cycle-92/after-landscape.png)

## Batas review

Logo Sandra yang disetujui belum tersedia pada repository/media QA. Dipakai fallback vektor chat bawaan WordPress, bukan logo baru. Ikon WhatsApp juga vektor lokal bawaan WordPress; tidak membutuhkan font/provider.

Keyboard dan safe area adalah simulasi visualViewport/inset pada browser; toolbar70px adalah fixture sintetis, bukan SANRO Studio aktual. Kedua kontrol fixture dapat diklik dan launcher memiliki clearance15px di atas toolbar. Actual Studio tidak terpasang dan perangkat fisik tidak diuji. No source Studio changed. Halaman cart/checkout/account/admin dan aturan page visibility tetap dibatasi.

QA dipulihkan ke paket/settings semula dan seluruh listener ditutup. Preview ini berupa screenshot aktual, bukan chat aktif. Nomor WhatsApp dan seluruh contoh bisnis sintetis. Review polish/acceptance perangkat tetap keputusan Owner; tidak ada release/LIVE atau public inference otomatis.
