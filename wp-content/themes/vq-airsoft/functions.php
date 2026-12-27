<?php
function vq_social_icon($network){
 $icons=[
  'instagram'=>'<rect x="3" y="3" width="18" height="18" rx="6"/><circle cx="12" cy="12" r="4"/><circle cx="18" cy="6.5" r=".8" fill="currentColor" stroke="none"/>',
  'tiktok'=>'<path d="M14 3v11.2a4.3 4.3 0 1 1-3-4.1v3.3a1.2 1.2 0 1 0-.8 1.1V3h3.8c.2 2.5 1.5 4 3.8 4.3v3.4A8 8 0 0 1 14 9.2"/>',
  'youtube'=>'<rect x="2.5" y="5" width="19" height="14" rx="4"/><path d="m10 9 5 3-5 3z" fill="currentColor" stroke="none"/>'
 ];
 if(!isset($icons[$network]))return '';
 return '<svg class="social-icon social-icon-'.esc_attr($network).'" viewBox="0 0 24 24" aria-hidden="true" focusable="false">'.$icons[$network].'</svg>';
}
add_action('after_setup_theme',function(){add_theme_support('title-tag');add_theme_support('post-thumbnails');});
add_action('wp_enqueue_scripts',function(){
 foreach(['base.css','motion.css','studio.css','effects.css'] as $f)wp_enqueue_style('vq-'.$f,get_template_directory_uri().'/'.$f,[],filemtime(get_template_directory().'/'.$f));
 wp_enqueue_script('vq-effects',get_template_directory_uri().'/effects.js',[],filemtime(get_template_directory().'/effects.js'),true);
});
add_action('init',function(){
 register_nav_menus(['primary'=>'Menú principal']);
 register_post_type('vq_team_friend',[
  'labels'=>['name'=>'Teams amigos','singular_name'=>'Team amigo','add_new_item'=>'Agregar team amigo','edit_item'=>'Editar team amigo','menu_name'=>'Teams amigos'],
  'public'=>false,'show_ui'=>true,'show_in_menu'=>true,'show_in_rest'=>true,'menu_icon'=>'dashicons-groups',
  'supports'=>['title','thumbnail'],'capability_type'=>'post','map_meta_cap'=>true,
 ]);
});
// Keep the local WordPress URL intact while serving the temporary public tunnel.
foreach(['home','siteurl'] as $vq_url_option){add_filter('pre_option_'.$vq_url_option,function($pre){$host=strtolower(sanitize_text_field(wp_unslash($_SERVER['HTTP_HOST']??'')));if(preg_match('/^[a-z0-9-]+\.trycloudflare\.com$/',$host))return 'https://'.$host;return $pre;});}
add_action('template_redirect',function(){if(is_admin())return;$host=strtolower(sanitize_text_field(wp_unslash($_SERVER['HTTP_HOST']??'')));if(!preg_match('/^[a-z0-9-]+\.trycloudflare\.com$/',$host))return;ob_start(function($html)use($host){return str_ireplace(['http://localhost','https://localhost'],'https://'.$host,$html);});},0);
add_action('add_meta_boxes',function(){add_meta_box('vq_team_friend_instagram','Instagram del team',function($post){wp_nonce_field('vq_team_friend_save','vq_team_friend_nonce');$url=get_post_meta($post->ID,'_vq_team_friend_instagram',true);if(!$url)$url=get_post_meta($post->ID,'_vq_team_friend_url',true);echo '<p><label for="vq_team_friend_instagram">Enlace de Instagram del team</label></p><input id="vq_team_friend_instagram" name="vq_team_friend_instagram" type="url" class="widefat" value="'.esc_attr($url).'" placeholder="https://instagram.com/nombre_del_team">';},'vq_team_friend','normal','default');});
add_action('save_post_vq_team_friend',function($post_id){if(!isset($_POST['vq_team_friend_nonce'])||!wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['vq_team_friend_nonce'])),'vq_team_friend_save'))return;if(defined('DOING_AUTOSAVE')&&DOING_AUTOSAVE)return;if(!current_user_can('edit_post',$post_id))return;$url=isset($_POST['vq_team_friend_instagram'])?esc_url_raw(wp_unslash($_POST['vq_team_friend_instagram'])):'';if($url)update_post_meta($post_id,'_vq_team_friend_instagram',$url);else delete_post_meta($post_id,'_vq_team_friend_instagram');});
add_action('admin_init',function(){
 foreach(['instagram'=>'Instagram','tiktok'=>'TikTok','youtube'=>'YouTube'] as $key=>$label){
  register_setting('general','vq_'.$key,['type'=>'string','sanitize_callback'=>'esc_url_raw']);
  add_settings_field('vq_'.$key,$label,function()use($key){echo '<input type="url" class="regular-text" name="vq_'.esc_attr($key).'" value="'.esc_attr(get_option('vq_'.$key)).'">';},'general');
 }
 register_setting('general','vq_social_video',['type'=>'string','sanitize_callback'=>'esc_url_raw']);
 add_settings_field('vq_social_video','Video para redes',function(){echo '<input type="url" class="regular-text" name="vq_social_video" value="'.esc_attr(get_option('vq_social_video')).'" placeholder="https://...mp4 o enlace de YouTube"><p class="description">Se mostrará en la portada, dentro de Redes sociales.</p>';},'general');
 register_setting('general','vq_player_socials',['type'=>'array','sanitize_callback'=>function($rows){
  $clean=[]; foreach((array)$rows as $row){$name=sanitize_text_field($row['name']??'');$instagram=esc_url_raw($row['instagram']??'');$tiktok=esc_url_raw($row['tiktok']??'');$youtube=esc_url_raw($row['youtube']??'');if($name||$instagram||$tiktok||$youtube)$clean[]=['name'=>$name?:'Jugador','instagram'=>$instagram,'tiktok'=>$tiktok,'youtube'=>$youtube];}
  return array_slice($clean,0,8);
 }]);
 add_settings_field('vq_player_socials','Redes de jugadores',function(){
  $rows=get_option('vq_player_socials',[]); for($i=0;$i<8;$i++){$row=$rows[$i]??[]; echo '<fieldset style="margin:0 0 12px;padding:10px 12px;border:1px solid #ccd0d4;max-width:700px"><legend>Jugador '.($i+1).'</legend><p><label>Nombre <input type="text" class="regular-text" name="vq_player_socials['.$i.'][name]" value="'.esc_attr($row['name']??'').'" placeholder="Nombre del jugador"></label></p><p><label>Instagram <input type="url" class="regular-text" name="vq_player_socials['.$i.'][instagram]" value="'.esc_attr($row['instagram']??'').'" placeholder="https://instagram.com/..."></label></p><p><label>TikTok <input type="url" class="regular-text" name="vq_player_socials['.$i.'][tiktok]" value="'.esc_attr($row['tiktok']??'').'" placeholder="https://tiktok.com/@..."></label></p><p><label>YouTube <input type="url" class="regular-text" name="vq_player_socials['.$i.'][youtube]" value="'.esc_attr($row['youtube']??'').'" placeholder="https://youtube.com/@..."></label></p></fieldset>'; }
 },'general');
});
