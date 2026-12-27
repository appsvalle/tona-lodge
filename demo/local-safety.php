<?php
/** Optional local-demo safety plugin. Never required by the production theme. */
if (!defined('ABSPATH')) { exit; }
$host=wp_parse_url(home_url(),PHP_URL_HOST);
if (!in_array(wp_get_environment_type(),['local','development'],true) || !(in_array($host,['localhost','127.0.0.1','::1'],true) || preg_match('/\.(local|test|invalid)$/',(string)$host))) { return; }
add_filter('pre_wp_mail', '__return_false');
add_filter('pre_http_request', function(){ return new WP_Error('demo_network_disabled','External requests are disabled in this fictional demo.'); });
add_action('wp_body_open',function(){echo '<div style="background:#15352a;color:white;padding:12px;text-align:center;font:14px sans-serif">FICTIONAL DEMO · NO REAL BOOKINGS · EMAIL DISABLED</div>';});
