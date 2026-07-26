<?php
if (!defined('ABSPATH')) { exit; }
final class GM_Admin {
    public static function init(): void {
        add_action('admin_menu',[self::class,'menu']);
        add_action('add_meta_boxes',[self::class,'meta_boxes']);
        add_action('save_post_gm_product',[self::class,'save_product']);
        add_action('admin_init',[self::class,'settings']);
        add_action('admin_notices',[self::class,'theme_notice']);
    }
    public static function menu(): void {
        add_menu_page(__('Marketplace','gaming-marketplace-core'),__('Marketplace','gaming-marketplace-core'),'edit_posts','gm-marketplace',[self::class,'dashboard'],'dashicons-store',25);
        add_submenu_page('gm-marketplace',__('Overview','gaming-marketplace-core'),__('Overview','gaming-marketplace-core'),'edit_posts','gm-marketplace',[self::class,'dashboard']);
        add_submenu_page('gm-marketplace',__('Products','gaming-marketplace-core'),__('Products','gaming-marketplace-core'),'edit_posts','edit.php?post_type=gm_product');
        add_submenu_page('gm-marketplace',__('News','gaming-marketplace-core'),__('News','gaming-marketplace-core'),'edit_posts','edit.php?post_type=gm_news');
        add_submenu_page('gm-marketplace',__('Support','gaming-marketplace-core'),__('Support','gaming-marketplace-core'),'edit_others_posts','edit.php?post_type=gm_ticket');
        add_submenu_page('gm-marketplace',__('Settings','gaming-marketplace-core'),__('Settings','gaming-marketplace-core'),'manage_options','gm-settings',[self::class,'settings_page']);
    }
    public static function dashboard(): void {
        if (!current_user_can('edit_posts')) { wp_die(esc_html__('Access denied.','gaming-marketplace-core')); }
        $counts=[]; foreach (['gm_product','gm_news','gm_ticket'] as $type) { $count=wp_count_posts($type); $counts[$type]=(int)($count->publish ?? 0)+(int)($count->private ?? 0); }
        echo '<div class="wrap"><h1>'.esc_html__('Gaming Marketplace','gaming-marketplace-core').'</h1><p>'.esc_html__('The storefront now uses the active WordPress theme, users, media library and plugin system.','gaming-marketplace-core').'</p><div style="display:grid;grid-template-columns:repeat(3,minmax(180px,260px));gap:16px;margin:24px 0">';
        foreach ([['gm_product',__('Products','gaming-marketplace-core'),'edit.php?post_type=gm_product'],['gm_news',__('News','gaming-marketplace-core'),'edit.php?post_type=gm_news'],['gm_ticket',__('Tickets','gaming-marketplace-core'),'edit.php?post_type=gm_ticket']] as [$key,$label,$url]) { echo '<a href="'.esc_url(admin_url($url)).'" style="background:#fff;border:1px solid #dcdcde;border-radius:4px;padding:22px;text-decoration:none"><strong style="font-size:30px;display:block">'.esc_html((string)$counts[$key]).'</strong>'.esc_html($label).'</a>'; }
        echo '</div><p><a class="button button-primary" href="'.esc_url(home_url('/')).'">'.esc_html__('Open storefront','gaming-marketplace-core').'</a> <a class="button" href="'.esc_url(admin_url('theme-install.php?browse=upload')).'">'.esc_html__('Upload theme','gaming-marketplace-core').'</a> <a class="button" href="'.esc_url(admin_url('plugin-install.php?tab=upload')).'">'.esc_html__('Upload plugin','gaming-marketplace-core').'</a></p></div>';
    }
    public static function meta_boxes(): void { add_meta_box('gm-product-data',__('Offer details','gaming-marketplace-core'),[self::class,'product_box'],'gm_product','side','high'); }
    public static function product_box(WP_Post $post): void {
        wp_nonce_field('gm_save_product','gm_product_nonce');
        $fields=['price'=>['_gm_price',__('Price (EUR)','gaming-marketplace-core'),'number'],'platform'=>['_gm_platform',__('Platform','gaming-marketplace-core'),'text'],'woocommerce'=>['_gm_woocommerce_product_id',__('WooCommerce product ID','gaming-marketplace-core'),'number']];
        foreach ($fields as [$key,$label,$type]) { echo '<p><label for="'.esc_attr($key).'"><strong>'.esc_html($label).'</strong></label><br><input class="widefat" type="'.esc_attr($type).'" step="'.($key==='price'?'0.01':'1').'" id="'.esc_attr($key).'" name="'.esc_attr($key).'" value="'.esc_attr((string)get_post_meta($post->ID,$key,true)).'"></p>'; }
        echo '<p><label><input type="checkbox" name="featured" value="1" '.checked(get_post_meta($post->ID,'_gm_featured',true),'1',false).'> '.esc_html__('Featured on homepage','gaming-marketplace-core').'</label></p>';
    }
    public static function save_product(int $post_id): void {
        if (!isset($_POST['gm_product_nonce']) || !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['gm_product_nonce'])),'gm_save_product') || !current_user_can('edit_post',$post_id) || wp_is_post_autosave($post_id)) { return; }
        update_post_meta($post_id,'_gm_price',isset($_POST['price'])?(float)$_POST['price']:0);
        update_post_meta($post_id,'_gm_platform',isset($_POST['platform'])?sanitize_text_field(wp_unslash($_POST['platform'])):'');
        update_post_meta($post_id,'_gm_woocommerce_product_id',isset($_POST['woocommerce'])?absint($_POST['woocommerce']):0);
        update_post_meta($post_id,'_gm_featured',isset($_POST['featured'])?'1':'0');
    }
    public static function settings(): void {
        register_setting('gm_settings','gm_support_email',['type'=>'string','sanitize_callback'=>'sanitize_email','default'=>get_option('admin_email')]);
        register_setting('gm_settings','gm_require_login',['type'=>'boolean','sanitize_callback'=>static fn($v)=>(bool)$v,'default'=>true]);
    }
    public static function settings_page(): void {
        if (!current_user_can('manage_options')) { return; }
        echo '<div class="wrap"><h1>'.esc_html__('Marketplace settings','gaming-marketplace-core').'</h1><form method="post" action="options.php">'; settings_fields('gm_settings');
        echo '<table class="form-table"><tr><th><label for="gm_support_email">'.esc_html__('Support email','gaming-marketplace-core').'</label></th><td><input class="regular-text" type="email" id="gm_support_email" name="gm_support_email" value="'.esc_attr((string)get_option('gm_support_email',get_option('admin_email'))).'" required></td></tr><tr><th>'.esc_html__('Customer accounts','gaming-marketplace-core').'</th><td><label><input type="checkbox" name="gm_require_login" value="1" '.checked((bool)get_option('gm_require_login',true),true,false).'> '.esc_html__('Require a WordPress account for support requests','gaming-marketplace-core').'</label></td></tr></table>'; submit_button(); echo '</form></div>';
    }
    public static function theme_notice(): void { if (get_stylesheet()!=='gaming-marketplace' && current_user_can('switch_themes')) { echo '<div class="notice notice-info"><p>'.wp_kses_post(__('Gaming Marketplace Core is active. Activate the <strong>Gaming Marketplace</strong> theme for the complete storefront.','gaming-marketplace-core')).'</p></div>'; } }
}
