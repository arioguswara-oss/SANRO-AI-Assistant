<?php
/**
 * One-fixture, opt-in actual-model evaluation for an isolated QA WordPress only.
 * It never changes settings, reads keys, persists prompts or retries requests.
 */
if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) { fwrite(STDERR,"Run with WP-CLI in an isolated SANRO QA installation.\n"); exit(2); }
if ( getenv('SANRO_AI_RC13_ISOLATED') !== '1' || getenv('SANRO_AI_RC13_ACTUAL') !== 'I_APPROVE_ONE_SYNTHETIC_QA_REQUEST' ) { WP_CLI::error('Actual inference is gated. Set both explicit QA-only environment approvals.'); }
$fixtures = array(
 'dtf' => 'Apa kelebihan sablon DTF dibanding sablon biasa, dan bagaimana ketahanannya jika sering dicuci?',
 'design' => 'Saya mau membuat kaos komunitas mancing tanpa desain dan ingin memesan satu dulu. Bagaimana bisa mulai?',
 'payment' => 'Setelah desain selesai, bagaimana cara memesan dan apakah tersedia QRIS?',
 'care' => 'Apa cara merawat hasil cetak agar tetap baik setelah dicuci berulang?',
 'comparison' => 'Apa perbedaan DTF dan sablon manual untuk desain dengan banyak warna?',
);
$id = getenv('SANRO_AI_RC13_FIXTURE');
if ( ! isset($fixtures[$id]) ) { WP_CLI::error('Set SANRO_AI_RC13_FIXTURE to one named synthetic fixture. Exactly one fixture runs.'); }
if ( ! class_exists('SANRO_AI_Chat') || ! class_exists('SANRO_AI_Intelligence') || ! class_exists('SANRO_AI_RAG') ) { WP_CLI::error('SANRO AI Assistant is not loaded.'); }
$query = $fixtures[$id];
$topics = SANRO_AI_RAG::topic($query);
$rows = SANRO_AI_RAG::retrieve($query,$topics);
$answer = SANRO_AI_Chat::public_answer($query,array());
$actual = SANRO_AI_Intelligence::$actualTokens;
$result = array(
 'fixture'=>$id,
 'runtime'=>defined('SANRO_AI_VERSION')?SANRO_AI_VERSION:'unknown',
 'retrieval'=>SANRO_AI_RAG::$last_retrieval,
 'selected_source_ids'=>array_slice(array_column($rows,'id'),0,8),
 'route'=>is_array($answer)?($answer['mode']??'unknown'):'unknown',
 'source'=>is_array($answer)?($answer['source']??null):null,
 'validation_reason'=>SANRO_AI_Intelligence::$validation_reason,
 'provider_reason'=>SANRO_AI_Intelligence::$reason,
 'request_count'=>SANRO_AI_Intelligence::$requestCount,
 'actual_tokens'=>$actual,
 'final_answer'=>is_array($answer)?($answer['answer']??''):'',
);
// Print a single synthetic-fixture result to the terminal only. Do not pipe this into persistent logs.
WP_CLI::log(wp_json_encode($result,JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES));
if ( SANRO_AI_Intelligence::$requestCount > 2 ) { WP_CLI::error('Bounded request invariant failed.'); }
