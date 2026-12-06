<?php
/**
 * Plugin Name: SANRO AI Assistant
 * Description: Native storefront assistant, deterministic actions and WhatsApp.
 * Version: 0.11.26-dev
 * Requires PHP: 8.0
 * Author: SANRO
 */
defined( 'ABSPATH' ) || exit;
define( 'SANRO_AI_FILE', __FILE__ );
define( 'SANRO_AI_VERSION', '0.11.26-dev' );
require_once __DIR__ . '/includes/settings.php';
require_once __DIR__ . '/includes/sizing.php';
require_once __DIR__ . '/includes/credential-vault.php';
require_once __DIR__ . '/includes/standalone.php';
require_once __DIR__ . '/includes/input.php';
require_once __DIR__ . '/includes/actions.php';
require_once __DIR__ . '/includes/catalog.php';
require_once __DIR__ . '/includes/providers.php';
require_once __DIR__ . '/includes/router.php';
require_once __DIR__ . '/includes/usage.php';
require_once __DIR__ . '/includes/quota.php';
require_once __DIR__ . '/includes/rag.php';
require_once __DIR__ . '/includes/intelligence.php';
require_once __DIR__ . '/includes/customer.php';
require_once __DIR__ . '/includes/knowledge.php';
require_once __DIR__ . '/includes/knowledge-url.php';
require_once __DIR__ . '/includes/metrics.php';
require_once __DIR__ . '/includes/grounding.php';
require_once __DIR__ . '/includes/dashboard.php';
require_once __DIR__ . '/includes/retrieval.php';
require_once __DIR__ . '/includes/response.php';
require_once __DIR__ . '/includes/gemini.php';
require_once __DIR__ . '/includes/review.php';
require_once __DIR__ . '/includes/license.php';
require_once __DIR__ . '/includes/feature-qa.php';
require_once __DIR__ . '/includes/experience.php';
require_once __DIR__ . '/includes/conversation.php';
require_once __DIR__ . '/includes/customer-session.php';
require_once __DIR__ . '/includes/writer-providers.php';
require_once __DIR__ . '/includes/groq-knowledge.php';
require_once __DIR__ . '/includes/provider-plan.php';
require_once __DIR__ . '/includes/schema.php';
require_once __DIR__ . '/includes/tracking-link.php';
require_once __DIR__ . '/includes/tracking-cache.php';
require_once __DIR__ . '/includes/tracking-engine.php';
require_once __DIR__ . '/includes/woocommerce.php';
require_once __DIR__ . '/includes/widget.php';
add_action( 'before_woocommerce_init', array( SANRO_AI_WooCommerce::class, 'declare_hpos_compatibility' ) );
register_activation_hook( __FILE__, array( SANRO_AI_Schema::class, 'setup' ) );
register_deactivation_hook(
	__FILE__,
	static function () {
		wp_clear_scheduled_hook( SANRO_AI_Conversation::CRON );
		wp_clear_scheduled_hook( SANRO_AI_RAG::SITEMAP_CRON );
	}
);
add_action( 'admin_init', array( SANRO_AI_Schema::class, 'setup' ) );
add_action( 'admin_notices', array( SANRO_AI_Schema::class, 'notice' ) );
add_action( SANRO_AI_Conversation::CRON, array( SANRO_AI_Conversation::class, 'cleanup' ) );
add_action( 'admin_post_sanro_ai_delete_conversation', array( SANRO_AI_Conversation::class, 'delete' ) );
add_action( 'wp_ajax_sanro_ai_session', array( SANRO_AI_Customer_Session::class, 'nonce' ) );
add_action( 'rest_api_init', array( SANRO_AI_Customer_Session::class, 'routes' ) );
require_once __DIR__ . '/includes/admin-ui.php';
require_once __DIR__ . '/includes/chat.php';
require_once __DIR__ . '/includes/private-chat.php';
add_action( 'admin_enqueue_scripts', array( SANRO_AI_Private_Chat::class, 'assets' ) );
add_action( 'wp_ajax_nopriv_sanro_ai_private_pilot', array( SANRO_AI_Private_Chat::class, 'ajax' ) );
add_action( 'admin_init', array( SANRO_AI_Admin_UI::class, 'privacy_headers' ) );
add_action( 'admin_post_sanro_ai_section', array( SANRO_AI_Admin_UI::class, 'save' ) );
add_action( 'admin_enqueue_scripts', array( SANRO_AI_Admin_UI::class, 'assets' ) );
add_action( 'admin_menu', array( SANRO_AI_Admin_UI::class, 'menu' ) );
add_action( 'admin_enqueue_scripts', array( SANRO_AI_Settings::class, 'admin_assets' ) );
add_action( 'admin_post_sanro_ai_import_urls', array( SANRO_AI_Dashboard::class, 'import_urls' ) );
add_action( 'admin_init', array( SANRO_AI_Settings::class, 'register' ) );
add_action( 'wp_ajax_sanro_ai_search_kb_pages', array( SANRO_AI_Settings::class, 'search_kb_pages' ) );
add_action( 'admin_post_sanro_ai_credential', array( SANRO_AI_Standalone::class, 'credential' ) );
add_action( 'admin_post_sanro_ai_connection_test', array( SANRO_AI_Standalone::class, 'connection_test' ) );
add_action( 'admin_post_sanro_ai_synthetic_configuration_test', array( SANRO_AI_Standalone::class, 'synthetic_configuration_test' ) );
add_action( 'wp_ajax_sanro_ai_private_pilot', array( SANRO_AI_Standalone::class, 'pilot' ) );
add_action( 'update_option_' . SANRO_AI_Settings::OPTION, array( SANRO_AI_Conversation::class, 'settings_updated' ), 10, 2 );
add_action( 'admin_post_sanro_ai_test', array( SANRO_AI_Providers::class, 'test' ) );
add_action( 'admin_post_sanro_ai_gemini_test', array( SANRO_AI_Gemini::class, 'admin_test' ) );
add_action( 'admin_post_sanro_ai_review', array( SANRO_AI_Review::class, 'save' ) );
add_action( 'rest_api_init', array( SANRO_AI_Actions::class, 'routes' ) );
add_action( 'rest_api_init', array( SANRO_AI_Catalog::class, 'routes' ) );
add_action( 'rest_api_init', array( SANRO_AI_Customer::class, 'routes' ) );
add_action( 'rest_api_init', array( SANRO_AI_Knowledge::class, 'routes' ) );
add_action( 'wp_enqueue_scripts', array( SANRO_AI_Widget::class, 'assets' ) );
add_action( 'wp_footer', array( SANRO_AI_Widget::class, 'render' ) );
add_filter( 'rest_post_dispatch', array( SANRO_AI_Actions::class, 'no_cache' ), 10, 3 );

add_action( 'save_post', array( SANRO_AI_RAG::class, 'invalidate' ) );
add_action( 'before_delete_post', array( SANRO_AI_RAG::class, 'deleted' ) );
add_action( 'update_option_' . SANRO_AI_Settings::OPTION, array( SANRO_AI_RAG::class, 'settings_updated' ), 20, 2 );
add_action( 'sanro_ai_sitemap_discovery', array( SANRO_AI_RAG::class, 'sitemap_discovery' ) );
