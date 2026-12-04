<?php
// Local test server only. TLS terminates at the loopback proxy with a pinned certificate.
$root = '/home/sanro/sanro-ai-qa';
if (($_SERVER['REMOTE_ADDR'] ?? '') !== '127.0.0.1') { http_response_code(403); exit; }
$secret = getenv('SANRO_QA85_PROXY_TOKEN');
$tls = is_string($secret) && strlen($secret) === 64 && hash_equals($secret, $_SERVER['HTTP_X_SANRO_QA85_TLS'] ?? '');
$_SERVER['HTTPS'] = $tls ? 'on' : 'off';
$_SERVER['SERVER_PORT'] = $tls ? getenv('SANRO_QA85_TLS_PORT') : getenv('SANRO_QA85_HTTP_PORT');
$origin = ($tls ? 'https' : 'http').'://127.0.0.1:'.$_SERVER['SERVER_PORT'].'/wordpress';
define('WP_HOME', $origin); define('WP_SITEURL', $origin);
define('DISABLE_WP_CRON', true);
define('SANRO_AI_GUEST_QA', true); define('SANRO_AI_LOGIN_QA', true); define('SANRO_AI_CONVERSATION_QA', true);
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$file = is_string($path) ? realpath($root.rawurldecode($path)) : false;
if ($file && str_starts_with($file, $root.'/wordpress/') && is_file($file)) return false;
if (!is_string($path) || !str_starts_with($path, '/wordpress/')) { http_response_code(404); exit; }
require $root.'/wordpress/index.php';
