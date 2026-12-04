<?php
// Temporary MU include for the existing disposable QA only; not part of the plugin.
defined('ABSPATH') || exit;
$qa91_dir = getenv('SANRO_QA91_STATE');
if (DB_NAME !== 'sanro_ai_qa' || realpath(ABSPATH) !== '/home/sanro/sanro-ai-qa/wordpress' || !is_string($qa91_dir) || !str_starts_with($qa91_dir, '/tmp/sanro-qa91-') || !is_dir($qa91_dir)) {
    wp_die('Cycle 91 QA safety context required');
}
add_filter('pre_http_request', static function () use ($qa91_dir) {
    file_put_contents($qa91_dir.'/safety.jsonl', "{\"event\":\"http_blocked\"}\n", FILE_APPEND | LOCK_EX);
    return new WP_Error('qa91_http_blocked', 'All WordPress HTTP blocked in QA');
}, PHP_INT_MAX);
add_filter('pre_wp_mail', static function ($pre, $atts) use ($qa91_dir) {
    $synthetic = ($atts['to'] ?? '') === 'cycle91@example.test' && ($atts['subject'] ?? '') === 'Kode verifikasi pesanan' && preg_match('/Kode verifikasi: ([0-9]{6})/', $atts['message'] ?? '', $m);
    if ($synthetic) file_put_contents($qa91_dir.'/mail.json', json_encode(['otp'=>$m[1]]), LOCK_EX);
    file_put_contents($qa91_dir.'/safety.jsonl', json_encode(['event'=>$synthetic?'synthetic_otp_captured':'mail_blocked'])."\n", FILE_APPEND | LOCK_EX);
    // Both booleans short circuit PHPMailer; never fall through to real delivery.
    return (bool)$synthetic;
}, PHP_INT_MAX, 2);
