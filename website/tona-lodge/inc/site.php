<?php
if(!defined('ABSPATH')) exit;
function tona_option($key,$fallback=''){return get_option('tona_'.$key,$fallback);}
function tona_phone(){return preg_replace('/[^0-9+]/','',tona_option('phone','+12025550147'));}
function tona_url($path){return home_url('/'.$path.'/');}
function tona_picture($file,$alt,$class='',$eager=false){
 $path=get_template_directory().'/images/'.$file.'.svg';
 if(!is_file($path))return;
 echo '<img class="'.esc_attr($class).'" src="'.esc_url(get_template_directory_uri().'/images/'.$file.'.svg').'" alt="'.esc_attr($alt).'" width="1200" height="800" loading="'.($eager?'eager':'lazy').'" decoding="async">';
}
function tona_content($slug){$p=get_page_by_path($slug);if($p)echo apply_filters('the_content',$p->post_content);}
add_action('init',function(){
 register_post_type('tona_press',['labels'=>['name'=>'Press archive','singular_name'=>'Press item'],'public'=>true,'has_archive'=>'press','rewrite'=>['slug'=>'press'],'supports'=>['title','editor','thumbnail','excerpt'],'show_in_rest'=>true]);
 register_post_type('tona_enquiry',['labels'=>['name'=>'Stay enquiries','singular_name'=>'Stay enquiry'],'public'=>false,'show_ui'=>true,'supports'=>['title'],'capabilities'=>['create_posts'=>'do_not_allow'],'map_meta_cap'=>true]);
});
add_action('add_meta_boxes',function(){
 add_meta_box('tona_press_source','Original publication and attribution',function($post){
 wp_nonce_field('tona_press_meta','tona_press_nonce');
 foreach(['publisher'=>'Publisher','source_url'=>'Original source URL','original_date'=>'Original publication date (YYYY-MM-DD)','added_date'=>'Added to Tona archive (YYYY-MM-DD)'] as $key=>$label){echo '<p><label>'.esc_html($label).'<br><input style="width:100%" name="tona_'.$key.'" value="'.esc_attr(get_post_meta($post->ID,'tona_'.$key,true)).'"></label></p>';}
 },'tona_press');
 add_meta_box('tona_enquiry_details','Enquiry details',function($post){
 $data=get_post_meta($post->ID,'tona_details',true);if(!is_array($data))return;
 echo '<dl>';foreach($data as $k=>$v){echo '<dt><strong>'.esc_html(ucwords(str_replace('_',' ',$k))).'</strong></dt><dd style="white-space:pre-wrap">'.esc_html($v).'</dd>';}echo '</dl>';
 wp_nonce_field('tona_enquiry_meta','tona_enquiry_nonce');
 echo '<p><label>Follow-up status <select name="tona_status">';foreach(['New','Contacted','Confirmed','Closed'] as $v)echo '<option '.selected(get_post_meta($post->ID,'tona_status',true),$v,false).'>'.esc_html($v).'</option>';echo '</select></label></p>';
 },'tona_enquiry');
});
function tona_save_press($id){
 if(!isset($_POST['tona_press_nonce'])||!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['tona_press_nonce'])),'tona_press_meta')||!current_user_can('edit_post',$id))return;
 foreach(['publisher','source_url','original_date','added_date'] as $key){if(!isset($_POST['tona_'.$key]))continue;$v=wp_unslash($_POST['tona_'.$key]);$v=$key==='source_url'?esc_url_raw($v):sanitize_text_field($v);if(substr($key,-4)==='date'&&!tona_date_valid($v))continue;update_post_meta($id,'tona_'.$key,$v);}
 $date=get_post_meta($id,'tona_original_date',true);
 if(tona_date_valid($date)&&substr(get_post_field('post_date',$id),0,10)!==$date){remove_action('save_post_tona_press','tona_save_press');wp_update_post(['ID'=>$id,'post_date'=>$date.' 12:00:00','post_date_gmt'=>get_gmt_from_date($date.' 12:00:00')]);add_action('save_post_tona_press','tona_save_press');}
}
add_action('save_post_tona_press','tona_save_press');
add_action('save_post_tona_enquiry',function($id){if(isset($_POST['tona_enquiry_nonce'])&&wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['tona_enquiry_nonce'])),'tona_enquiry_meta')&&current_user_can('edit_post',$id)&&in_array($_POST['tona_status']??'',['New','Contacted','Confirmed','Closed'],true))update_post_meta($id,'tona_status',sanitize_text_field(wp_unslash($_POST['tona_status'])));});
add_action('admin_menu',function(){add_options_page('Tona Lodge','Tona Lodge','manage_options','tona-settings',function(){
 if(!current_user_can('manage_options'))return;echo '<div class="wrap"><h1>Tona Lodge contact settings</h1><p>Use confirmed lodge contacts. Email notifications require a working authenticated mail service. Enquiries remain saved in Stay enquiries even if notification fails.</p><form method="post" action="options.php">';settings_fields('tona_settings');
 foreach(['phone'=>'Booking phone (international format)','booking_email'=>'Verified booking email','entrance_map'=>'Verified entrance map URL'] as $key=>$label){echo '<p><label>'.esc_html($label).'<br><input class="regular-text" name="tona_'.$key.'" value="'.esc_attr(tona_option($key,$key==='phone'?'+12025550147':'')).'"></label></p>';}
 submit_button();echo '</form></div>';
 });});
add_action('admin_init',function(){
 register_setting('tona_settings','tona_phone',['sanitize_callback'=>function($v){return preg_match('/^\+[1-9][0-9]{7,14}$/',$v)?$v:tona_phone();}]);
 register_setting('tona_settings','tona_booking_email',['sanitize_callback'=>'sanitize_email']);
 register_setting('tona_settings','tona_entrance_map',['sanitize_callback'=>'esc_url_raw']);
});
function tona_date_valid($s){$d=DateTimeImmutable::createFromFormat('!Y-m-d',$s);return $d&&$d->format('Y-m-d')===$s;}
function tona_submit_enquiry(){
 if(!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['_wpnonce']??'')),'tona_enquiry'))wp_die('Please reload the enquiry form and try again.',403);
 $data=[];foreach(['name','email','phone','arrival','departure','guests','stay','message'] as $k)$data[$k]=sanitize_textarea_field(wp_unslash(is_scalar($_POST[$k]??'')?($_POST[$k]??''):''));
 $errors=[];
 if(mb_strlen($data['name'])<2||mb_strlen($data['name'])>100)$errors['name']='Enter your name (2–100 characters).';
 if($data['email']&&!is_email($data['email']))$errors['email']='Enter a valid email address.';
 if($data['phone']&&!preg_match('/^\+?[0-9 ()-]{7,25}$/',$data['phone']))$errors['phone']='Enter a valid phone number including country code.';
 if(!$data['email']&&!$data['phone'])$errors['email']='Please provide an email address or phone number.';
 if(!tona_date_valid($data['arrival'])||$data['arrival']<current_time('Y-m-d'))$errors['arrival']='Choose today or a later arrival date.';
 if(!tona_date_valid($data['departure'])||$data['departure']<=$data['arrival'])$errors['departure']='Departure must be after arrival.';
 if(!ctype_digit($data['guests'])||(int)$data['guests']<1||(int)$data['guests']>60)$errors['guests']='Enter 1–60 guests. Contact us for larger groups.';
 $data['stay']='Tona Lodge'; // One institution only; ignore outdated accommodation choices.
 if(mb_strlen($data['message'])>2000)$errors['message']='Keep your message within 2,000 characters.';
 if(empty($_POST['consent']))$errors['consent']='Please agree that we may contact you about this enquiry.';
 if(!empty($_POST['website']))wp_die('Unable to submit this enquiry.',400);
 $key=sanitize_key(wp_unslash(is_scalar($_POST['request_key']??'')?($_POST['request_key']??''):''));if(!preg_match('/^[a-f0-9-]{36}$/',$key))wp_die('Please reload the enquiry form.',400);
 if($errors){$token=wp_generate_password(32,false,false);set_transient('tona_form_'.$token,['data'=>$data,'errors'=>$errors],10*MINUTE_IN_SECONDS);wp_safe_redirect(add_query_arg('form',$token,tona_url('enquire')));exit;}
 $existing=get_posts(['post_type'=>'tona_enquiry','post_status'=>'private','meta_key'=>'tona_request_key','meta_value'=>$key,'fields'=>'ids','numberposts'=>1]);
 if($existing){$ref=get_post_meta($existing[0],'tona_reference',true);wp_safe_redirect(add_query_arg('received',$ref,tona_url('enquire')));exit;}
 $rate='tona_rate_'.hash_hmac('sha256',$_SERVER['REMOTE_ADDR']??'local',wp_salt());$count=(int)get_transient($rate);if($count>=5)wp_die('Too many enquiries. Please try again in 15 minutes or phone the lodge.',429);
 // A unique option prevents concurrent submission of the same form creating duplicates.
 if(!add_option('tona_lock_'.$key,time(),'','no'))wp_die('This request is already being processed. Please wait and reload.',409);
 $ref='TONA-'.strtoupper(substr(str_replace('-','',$key),0,10));
 $id=wp_insert_post(['post_type'=>'tona_enquiry','post_status'=>'private','post_title'=>$ref.' — '.$data['name']],true);
 if(is_wp_error($id)){delete_option('tona_lock_'.$key);wp_die('Unable to save. Please try again or contact the lodge.',500);}
 update_post_meta($id,'tona_details',$data);update_post_meta($id,'tona_request_key',$key);update_post_meta($id,'tona_reference',$ref);update_post_meta($id,'tona_status','New');
 delete_option('tona_lock_'.$key);set_transient($rate,$count+1,15*MINUTE_IN_SECONDS);
 $email=tona_option('booking_email');$sent=false;if(is_email($email))$sent=wp_mail($email,'Tona Lodge enquiry '.$ref,implode("\n",array_map(function($k,$v){return ucfirst($k).': '.$v;},array_keys($data),$data)));
 update_post_meta($id,'tona_notification',$sent?'Sent':'Pending — check email configuration');
 wp_safe_redirect(add_query_arg('received',$ref,tona_url('enquire')));exit;
}
add_action('admin_post_tona_enquiry','tona_submit_enquiry');add_action('admin_post_nopriv_tona_enquiry','tona_submit_enquiry');
add_filter('manage_tona_enquiry_posts_columns',function($cols){$cols['tona_status']='Follow-up';$cols['tona_mail']='Notification';return $cols;});
add_action('manage_tona_enquiry_posts_custom_column',function($col,$id){if($col==='tona_status')echo esc_html(get_post_meta($id,'tona_status',true));if($col==='tona_mail')echo esc_html(get_post_meta($id,'tona_notification',true));},10,2);
