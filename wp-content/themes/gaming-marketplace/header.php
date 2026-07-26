<!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo('charset'); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<header class="site-header">
  <div class="shell header-inner">
    <a class="brand" href="<?php echo esc_url(home_url('/')); ?>"><span class="brand-mark">G</span><span><?php bloginfo('name'); ?></span></a>
    <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false"><?php esc_html_e('Menu', 'gaming-marketplace'); ?></button>
    <nav id="primary-menu" aria-label="<?php esc_attr_e('Primary navigation', 'gaming-marketplace'); ?>">
      <?php wp_nav_menu(['theme_location'=>'primary','container'=>false,'fallback_cb'=>'gm_fallback_menu']); ?>
    </nav>
    <a class="account-link" href="<?php echo esc_url(gm_account_url()); ?>"><?php echo is_user_logged_in() ? esc_html__('My WordPress account', 'gaming-marketplace') : esc_html__('Sign in', 'gaming-marketplace'); ?></a>
  </div>
</header>
<main id="main-content">
