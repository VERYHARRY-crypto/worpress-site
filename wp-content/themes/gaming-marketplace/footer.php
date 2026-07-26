</main>
<footer class="site-footer"><div class="shell footer-grid"><div><a class="brand" href="<?php echo esc_url(home_url('/')); ?>"><span class="brand-mark">G</span><?php bloginfo('name'); ?></a><p><?php bloginfo('description'); ?></p></div><nav><?php wp_nav_menu(['theme_location'=>'footer','container'=>false,'fallback_cb'=>false]); ?></nav><p>&copy; <?php echo esc_html(wp_date('Y')); ?> <?php bloginfo('name'); ?></p></div></footer>
<?php wp_footer(); ?></body></html>
