<?php
/**
 * Plugin Name: VQ Airsoft Galería
 * Description: Galería compartida de portada y página de fotos, administrable desde Medios.
 * Version: 1.0.0
 */
if (!defined('ABSPATH')) exit;
add_action('admin_menu',function(){
 add_media_page('Galería VQ','Galería VQ','manage_options','vq-gallery','vq_gallery_admin');
});
add_action('admin_enqueue_scripts',function($hook){
 if($hook!=='media_page_vq-gallery')return;
 wp_enqueue_media();
 wp_enqueue_script('vq-gallery-admin',plugin_dir_url(__FILE__).'admin.js',['jquery','media-views'],'1.0',true);
});
function vq_gallery_admin(){
 $ids=get_option('vq_gallery_ids',[]);
 ?>
 <div class="wrap"><h1>Galería VQ Airsoft</h1><p>Selecciona varias fotos de Medios o súbelas juntas. Se mostrarán en la portada y en la página Galería.</p>
 <form method="post" action="options.php"><?php settings_fields('vq_gallery'); ?>
 <input type="hidden" id="vq-ids" name="vq_gallery_ids" value="<?php echo esc_attr(implode(',',array_map('intval',$ids))); ?>">
 <button type="button" class="button button-primary" id="vq-select">Agregar fotos</button>
 <div id="vq-thumbs" style="display:flex;flex-wrap:wrap;gap:12px;margin:20px 0">
 <?php foreach($ids as $id): ?><div data-id="<?php echo (int)$id; ?>"><?php echo wp_get_attachment_image($id,'thumbnail'); ?><br><button type="button" class="button vq-remove">Quitar</button></div><?php endforeach; ?>
 </div><?php submit_button('Guardar galería'); ?></form></div>
 <?php
}
add_action('admin_init',function(){
 register_setting('vq_gallery','vq_gallery_ids',['sanitize_callback'=>function($v){
  return array_values(array_unique(array_filter(array_map('absint',explode(',',is_array($v)?implode(',',$v):$v)))));
 }]);
});
function vq_gallery_render(){
 $ids=get_option('vq_gallery_ids',[]);
 if(!$ids)return '';
 $ids=array_values(array_filter(array_map('absint',$ids),function($id){return wp_attachment_is_image($id);}));
 if(!$ids)return '';
 $pages=array_chunk($ids,8); $out='<div class="vq-gallery-carousel" data-vq-carousel><div class="vq-gallery-pages">';
 foreach($pages as $index=>$page){
  $out.='<div class="vq-gallery-page" data-vq-page aria-hidden="'.($index===0?'false':'true').'"'.($index===0?'':' hidden').'>';
  foreach($page as $id){$url=wp_get_attachment_image_url($id,'full');if(!$url)continue;$out.='<a class="vq-photo-tile" href="'.esc_url($url).'" data-vq-photo>'.wp_get_attachment_image($id,'large').'</a>';}
  $out.='</div>';
 }
 $out.='</div>';
 if(count($pages)>1){$out.='<div class="vq-gallery-controls"><button type="button" data-vq-prev aria-label="Fotos anteriores" disabled>← Anterior</button><span data-vq-count>1 / '.count($pages).'</span><button type="button" data-vq-next aria-label="Más fotos">Siguiente →</button></div>';}
 return $out.'</div>';
}
add_shortcode('vq_galeria','vq_gallery_render');
add_action('wp_enqueue_scripts',function(){
 wp_enqueue_style('vq-gallery',plugin_dir_url(__FILE__).'gallery.css',[],filemtime(__DIR__.'/gallery.css'));
 wp_enqueue_script('vq-gallery',plugin_dir_url(__FILE__).'gallery.js',[],filemtime(__DIR__.'/gallery.js'),true);
});
