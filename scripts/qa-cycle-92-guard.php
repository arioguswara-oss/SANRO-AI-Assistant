<?php
// Temporary MU include for the existing disposable QA only; not part of the plugin.
defined('ABSPATH') || exit;
$qa92_dir = getenv('SANRO_QA92_STATE');
if (DB_NAME !== 'sanro_ai_qa' || realpath(ABSPATH) !== '/home/sanro/sanro-ai-qa/wordpress' || !is_string($qa92_dir) || !str_starts_with($qa92_dir, '/tmp/sanro-qa92-') || !is_dir($qa92_dir)) {
    wp_die('Cycle 92 QA safety context required');
}
add_filter('pre_http_request', static function () use ($qa92_dir) {
    file_put_contents($qa92_dir.'/safety.jsonl', "{\"event\":\"http_blocked\"}\n", FILE_APPEND | LOCK_EX);
    return new WP_Error('qa92_http_blocked', 'All WordPress HTTP blocked in QA');
}, PHP_INT_MAX);
add_filter('pre_wp_mail', static function ($pre, $atts) use ($qa92_dir) {
    $synthetic = ($atts['to'] ?? '') === 'cycle92@example.test' && ($atts['subject'] ?? '') === 'Kode verifikasi pesanan' && preg_match('/Kode verifikasi: ([0-9]{6})/', $atts['message'] ?? '', $m);
    if ($synthetic) file_put_contents($qa92_dir.'/mail.json', json_encode(['otp'=>$m[1]]), LOCK_EX);
    file_put_contents($qa92_dir.'/safety.jsonl', json_encode(['event'=>$synthetic?'synthetic_otp_captured':'mail_blocked'])."\n", FILE_APPEND | LOCK_EX);
    // Both booleans short circuit PHPMailer; never fall through to real delivery.
    return (bool)$synthetic;
}, PHP_INT_MAX, 2);
