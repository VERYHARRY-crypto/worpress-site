<?php
if (!defined('ABSPATH')) { exit; }
final class GM_Content {
    public static function init(): void {
        add_action('init', [self::class, 'register_content']);
        add_action('init', [self::class, 'register_meta']);
    }
    public static function activate(): void { self::register_content(); self::register_meta(); flush_rewrite_rules(); }
    public static function register_content(): void {
        register_post_type('gm_product', self::post_type(__('Products','gaming-marketplace-core'), __('Product','gaming-marketplace-core'), 'dashicons-games', 'products', ['title','editor','excerpt','thumbnail','revisions']));
        register_post_type('gm_news', self::post_type(__('News','gaming-marketplace-core'), __('News item','gaming-marketplace-core'), 'dashicons-megaphone', 'news', ['title','editor','excerpt','thumbnail','author','revisions']));
        register_post_type('gm_ticket', self::post_type(__('Support tickets','gaming-marketplace-core'), __('Support ticket','gaming-marketplace-core'), 'dashicons-sos', false, ['title','editor','author','comments'], false));
        register_taxonomy('gm_platform', ['gm_product'], ['label'=>__('Platforms','gaming-marketplace-core'),'public'=>true,'show_in_rest'=>true,'hierarchical'=>true,'rewrite'=>['slug'=>'platform']]);
    }
    private static function post_type(string $plural,string $single,string $icon,string|false $slug,array $supports,bool $public=true): array {
        return ['labels'=>['name'=>$plural,'singular_name'=>$single,'add_new_item'=>sprintf(__('Add %s','gaming-marketplace-core'),$single),'edit_item'=>sprintf(__('Edit %s','gaming-marketplace-core'),$single)],'public'=>$public,'show_ui'=>true,'show_in_menu'=>false,'show_in_rest'=>true,'has_archive'=>$slug ?: false,'rewrite'=>$slug ? ['slug'=>$slug] : false,'menu_icon'=>$icon,'supports'=>$supports,'map_meta_cap'=>true];
    }
    public static function register_meta(): void {
        foreach (['_gm_price'=>'number','_gm_platform'=>'string','_gm_woocommerce_product_id'=>'integer','_gm_featured'=>'boolean'] as $key=>$type) {
            register_post_meta('gm_product',$key,['type'=>$type,'single'=>true,'show_in_rest'=>true,'sanitize_callback'=>$type==='string'?'sanitize_text_field':null,'auth_callback'=>static fn()=>current_user_can('edit_posts')]);
        }
        register_post_meta('gm_ticket','_gm_status',['type'=>'string','single'=>true,'default'=>'open','show_in_rest'=>true,'sanitize_callback'=>[self::class,'status'],'auth_callback'=>static fn()=>current_user_can('edit_post',get_the_ID())]);
    }
    public static function status(mixed $value): string { return in_array($value,['open','pending','closed'],true) ? $value : 'open'; }
}
