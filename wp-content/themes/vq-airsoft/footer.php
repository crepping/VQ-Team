<footer class="site-footer">
 <div class="footer-main">
  <div class="footer-identity"><a class="footer-brand" href="<?php echo esc_url(home_url('/')); ?>"><img src="<?php echo esc_url(get_template_directory_uri().'/assets/vq-clan-logo.png'); ?>" alt="Escudo Escuadrón Viejas"><span>VQ AIRSOFT</span></a><p>Comunidad, respeto y pasión por el airsoft.</p></div>
  <div class="footer-column"><span class="footer-label">EXPLORA</span><a href="<?php echo esc_url(home_url('/')); ?>">Inicio</a>
   <?php foreach(['equipo'=>'El team','galeria'=>'Momentos de terreno','contacto'=>'Contacto'] as $slug=>$label): $page=get_page_by_path($slug); if($page): ?><a href="<?php echo esc_url(get_permalink($page)); ?>"><?php echo esc_html($label); ?></a><?php endif; endforeach; ?>
  </div>
  <div class="footer-column"><span class="footer-label">SÍGUENOS</span><div class="footer-socials">
   <?php foreach(['instagram'=>'Instagram','tiktok'=>'TikTok','youtube'=>'YouTube'] as $key=>$label): $url=get_option('vq_'.$key); if($url): ?><a class="social-button social-<?php echo esc_attr($key); ?>" href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer"><?php echo vq_social_icon($key); ?><span><?php echo esc_html($label); ?></span><span aria-hidden="true">↗</span></a><?php endif; endforeach; ?>
  </div></div>
 </div>
 <div class="footer-bottom"><span>© 2021–2026 VQ AIRSOFT. TODOS LOS DERECHOS RESERVADOS.</span><span>RESPETO · COMPAÑERISMO · JUEGO LIMPIO</span></div>
</footer><?php wp_footer(); ?></body></html>
