<?php
/** Fictional demo content only. Run with wp eval-file demo/seed.php on a disposable local site. */
if (!defined('ABSPATH')) { exit; }
$host = wp_parse_url(home_url(), PHP_URL_HOST);
$local = in_array($host, ['localhost', '127.0.0.1', '::1'], true) || preg_match('/\.(local|test|invalid)$/', (string)$host);
if (!in_array(wp_get_environment_type(), ['local', 'development'], true) || !$local) {
    throw new RuntimeException('Demo seeding is restricted to a disposable local/development site.');
}
$pages = [
    'our-story' => ['Our story', '<p>Fictional demo: a small lodge connecting visitors with local guides, landscape and community stories. This sample makes no claim about real operations.</p>'],
    'founder' => ['Meet our founder', '<p>Demo Host is a fictional hospitality professional used to demonstrate an editable founder profile. This is not a real biography.</p>'],
    'old-tona' => ['Stay at Tona Lodge', '<p>Fictional demo accommodation page. Ask the host to confirm current facilities and a quotation before making any booking.</p>'],
    'walking-experiences' => ['Walk the highlands', '<p>Fictional demo experience. Confirm route, access and guide arrangements before travelling.</p>'],
    'cultural-visits' => ['Meet local hosts', '<p>Fictional demo experience showing how respectful community visits may be described.</p>'],
    'pare-heritage' => ['Explore heritage', '<p>Fictional demo experience: replace this with verified local visitor information.</p>'],
    'getting-here' => ['Getting here', '<p>Fictional demo directions. No precise entrance coordinates are supplied. Confirm directions directly before travel.</p>'],
    'privacy-and-booking' => ['Privacy and booking', '<p>Local fictional demo only. No reservations or payments are taken. Email delivery is disabled by the demo safety plugin. Review your own privacy and booking terms before production use.</p>'],
    'enquire' => ['Plan your stay', '<p>Fictional demo form. Use invented information only; this does not create a real booking.</p>'],
    'karibu-tona' => ['Karibu — mfano wa majaribio', '<p>Huu ni mfano wa majaribio tu. Tumia taarifa za kubuni; hakuna nafasi halisi inayohifadhiwa.</p>'],
];
foreach ($pages as $slug => [$title, $content]) {
    $page = get_page_by_path($slug);
    if ($page && !get_post_meta($page->ID, '_tona_fictional_demo', true)) {
        throw new RuntimeException('Refusing to overwrite existing page: ' . $slug);
    }
    $data = ['post_type'=>'page', 'post_status'=>'publish', 'post_name'=>$slug, 'post_title'=>$title, 'post_content'=>$content];
    if ($page) { $data['ID'] = $page->ID; }
    $id = wp_insert_post($data, true);
    if (is_wp_error($id)) { throw new RuntimeException($id->get_error_message()); }
    update_post_meta($id, '_tona_fictional_demo', 1);
    if (substr($slug, -11) === 'experiences' || in_array($slug, ['cultural-visits','pare-heritage'], true)) {
        wp_update_post(['ID'=>$id,'post_excerpt'=>'Fictional demo experience. Replace with verified visitor information.']);
    }
}
$slug = 'fictional-visitor-journal';
$page = get_page_by_path($slug, OBJECT, 'tona_press');
if ($page && !get_post_meta($page->ID, '_tona_fictional_demo', true)) { throw new RuntimeException('Refusing to overwrite existing press record.'); }
$data = ['post_type'=>'tona_press','post_status'=>'publish','post_name'=>$slug,'post_title'=>'An example visitor story','post_content'=>'<p>Fictional press summary for demonstration only. No real publisher or visitor is represented.</p>','post_date'=>'2025-06-15 12:00:00','post_date_gmt'=>'2025-06-15 12:00:00'];
if ($page) { $data['ID']=$page->ID; }
$id=wp_insert_post($data,true);
if (is_wp_error($id)) { throw new RuntimeException($id->get_error_message()); }
update_post_meta($id,'_tona_fictional_demo',1);
foreach (['publisher'=>'Example Visitor Journal (fictional)','source_url'=>'https://example.invalid/fictional-story','original_date'=>'2025-06-15','added_date'=>'2026-12-27'] as $key=>$value) { update_post_meta($id,'tona_'.$key,$value); }
update_option('tona_booking_email','bookings@example.invalid');
update_option('tona_phone','+12025550147'); // Reserved fictional 555-01xx number.
update_option('permalink_structure','/%postname%/');
flush_rewrite_rules();
echo "Fictional demo content prepared. No live records imported.\n";
