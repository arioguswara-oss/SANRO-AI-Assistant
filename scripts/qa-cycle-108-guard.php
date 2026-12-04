<?php
// Temporary MU include for the existing disposable QA only; not part of the plugin.
defined('ABSPATH') || exit;
$qa108_dir = getenv('SANRO_QA108_STATE');
if (DB_NAME !== 'sanro_ai_qa' || realpath(ABSPATH) !== '/home/sanro/sanro-ai-qa/wordpress' || !is_string($qa108_dir) || !str_starts_with($qa108_dir, '/tmp/sanro-qa108-') || !is_dir($qa108_dir)) {
    wp_die('Cycle 108 QA safety context required');
}
add_filter('pre_http_request', static function () use ($qa108_dir) {
    file_put_contents($qa108_dir.'/safety.jsonl', "{\"event\":\"http_blocked\"}\n", FILE_APPEND | LOCK_EX);
    return new WP_Error('qa108_http_blocked', 'All WordPress HTTP blocked in QA');
}, PHP_INT_MAX);
add_filter('pre_wp_mail', static function ($pre, $atts) use ($qa108_dir) {
    $synthetic = ($atts['to'] ?? '') === 'cycle108@example.test' && ($atts['subject'] ?? '') === 'Kode verifikasi pesanan' && preg_match('/Kode verifikasi: ([0-9]{6})/', $atts['message'] ?? '', $m);
    if ($synthetic) file_put_contents($qa108_dir.'/mail.json', json_encode(['otp'=>$m[1]]), LOCK_EX);
    file_put_contents($qa108_dir.'/safety.jsonl', json_encode(['event'=>$synthetic?'synthetic_otp_captured':'mail_blocked'])."\n", FILE_APPEND | LOCK_EX);
    // Both booleans short circuit PHPMailer; never fall through to real delivery.
    return (bool)$synthetic;
}, PHP_INT_MAX, 2);
