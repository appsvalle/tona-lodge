<?php
$ref=sanitize_text_field(wp_unslash($_GET['received']??''));
if(preg_match('/^TONA-[A-F0-9]{10}$/',$ref)){
 echo '<div class="receipt" role="status"><h2>Thank you. Your enquiry has been saved.</h2><p>Reference: <strong>'.esc_html($ref).'</strong></p><p>This is an enquiry, not a confirmed booking. The lodge will need to confirm availability, facilities and your quotation. For time-sensitive travel, please call the lodge.</p><a class="btn btn-out" href="'.esc_url(home_url('/')).'">Back to Tona Lodge</a></div>';return;
}
$token=sanitize_key(wp_unslash($_GET['form']??''));$old=$token?get_transient('tona_form_'.$token):false;$values=$old['data']??[];$errors=$old['errors']??[];
if($errors){echo '<div class="error-summary" role="alert" tabindex="-1"><h2>Please check your enquiry</h2><ul>';foreach($errors as $k=>$v)echo '<li><a href="#field-'.esc_attr($k).'">'.esc_html($v).'</a></li>';echo '</ul></div>';}
function tona_field($key,$label,$type='text',$attrs=''){
 global $tona_values,$tona_errors;$v=$tona_values[$key]??'';$e=$tona_errors[$key]??'';
 echo '<div class="field"><label for="field-'.esc_attr($key).'">'.esc_html($label).'</label><input id="field-'.esc_attr($key).'" name="'.esc_attr($key).'" type="'.esc_attr($type).'" value="'.esc_attr($v).'" '.$attrs.($e?' aria-invalid="true" aria-describedby="error-'.esc_attr($key).'"':'').'>'.($e?'<p class="field-error" id="error-'.esc_attr($key).'">'.esc_html($e).'</p>':'').'</div>';
}
$GLOBALS['tona_values']=$values;$GLOBALS['tona_errors']=$errors;
?>
<form class="enquiry-form" action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="post">
<input type="hidden" name="action" value="tona_enquiry"><input type="hidden" name="request_key" value="<?php echo esc_attr(wp_generate_uuid4()); ?>"><?php wp_nonce_field('tona_enquiry'); ?>
<div class="trap" aria-hidden="true"><label>Leave this empty<input name="website" tabindex="-1" autocomplete="off"></label></div>
<p>Fields marked * are required. Provide at least one way for us to reply.</p><div class="form-grid">
<?php tona_field('name','Your name *','text','required maxlength="100" autocomplete="name"');tona_field('email','Email address','email','autocomplete="email"');tona_field('phone','Phone or WhatsApp number','tel','autocomplete="tel" placeholder="+255…"');tona_field('guests','Number of guests *','number','required min="1" max="60"');tona_field('arrival','Arrival *','date','required min="'.esc_attr(current_time('Y-m-d')).'"');tona_field('departure','Departure *','date','required min="'.esc_attr(current_time('Y-m-d')).'"'); ?>
<input type="hidden" name="stay" value="Tona Lodge"><p class="field full">Accommodation: Tona Lodge. Tell us your room preferences in the message below.</p>
<div class="field full"><label for="field-message">Interests, access needs or questions</label><textarea id="field-message" name="message" rows="5" maxlength="2000"><?php echo esc_textarea($values['message']??sanitize_text_field(wp_unslash($_GET['interest']??''))); ?></textarea><?php if(isset($errors['message']))echo '<p class="field-error">'.esc_html($errors['message']).'</p>'; ?></div></div>
<label class="consent" for="field-consent"><input id="field-consent" type="checkbox" name="consent" value="1" required> I agree that Tona Lodge may use these details to respond to my enquiry. *</label><?php if(isset($errors['consent']))echo '<p class="field-error">'.esc_html($errors['consent']).'</p>'; ?>
<p class="small-note">Your details are used for this enquiry. <a href="<?php echo esc_url(tona_url('privacy-and-booking')); ?>">Privacy and booking information</a>.</p><button class="btn btn-solid" type="submit">Send my enquiry</button><p class="small-note">Prefer a conversation? <a href="<?php echo esc_url('https://wa.me/'.ltrim(tona_phone(),'+').'?text='.rawurlencode('Hello Tona Lodge, I would like to enquire about a stay.')); ?>" target="_blank" rel="noopener">Open WhatsApp</a> or <a href="tel:<?php echo esc_attr(tona_phone()); ?>">call the lodge</a>.</p></form>
