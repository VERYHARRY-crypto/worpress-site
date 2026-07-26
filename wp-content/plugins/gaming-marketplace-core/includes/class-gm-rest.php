<?php
if (!defined('ABSPATH')) { exit; }
final class GM_REST {
    public static function init(): void { add_action('rest_api_init',[self::class,'routes']); }
    public static function routes(): void {
        register_rest_route('gaming-marketplace/v1','/session',['methods'=>'GET','callback'=>[self::class,'session'],'permission_callback'=>'__return_true']);
        register_rest_route('gaming-marketplace/v1','/tickets',['methods'=>'GET','callback'=>[self::class,'tickets'],'permission_callback'=>static fn()=>is_user_logged_in()]);
        register_rest_route('gaming-marketplace/v1','/tickets',['methods'=>'POST','callback'=>[self::class,'create_ticket'],'permission_callback'=>static fn()=>is_user_logged_in()]);
    }
    public static function session(): WP_REST_Response {
        $user=wp_get_current_user();
        return new WP_REST_Response(['authenticated'=>is_user_logged_in(),'user'=>is_user_logged_in()?['id'=>$user->ID,'name'=>$user->display_name,'email'=>$user->user_email,'roles'=>$user->roles]:null,'loginUrl'=>wp_login_url(home_url('/')),'logoutUrl'=>is_user_logged_in()?wp_logout_url(home_url('/')):null]);
    }
    public static function tickets(WP_REST_Request $request): WP_REST_Response {
        $query=['post_type'=>'gm_ticket','post_status'=>['publish','private'],'posts_per_page'=>min(50,max(1,(int)$request->get_param('per_page')) ?: 20)];
        if (!current_user_can('edit_others_posts')) { $query['author']=get_current_user_id(); }
        $posts=get_posts($query); $data=array_map(static fn(WP_Post $post)=>['id'=>$post->ID,'title'=>$post->post_title,'content'=>$post->post_content,'status'=>get_post_meta($post->ID,'_gm_status',true) ?: 'open','created'=>get_post_time(DATE_ATOM,true,$post)],$posts);
        return new WP_REST_Response($data);
    }
    public static function create_ticket(WP_REST_Request $request): WP_REST_Response|WP_Error {
        $title=sanitize_text_field((string)$request->get_param('title')); $message=wp_kses_post((string)$request->get_param('message'));
        if ($title==='' || trim(wp_strip_all_tags($message))==='') { return new WP_Error('gm_invalid_ticket',__('Title and message are required.','gaming-marketplace-core'),['status'=>400]); }
        $id=wp_insert_post(['post_type'=>'gm_ticket','post_status'=>'private','post_title'=>$title,'post_content'=>$message,'post_author'=>get_current_user_id()],true);
        if (is_wp_error($id)) { return $id; } update_post_meta($id,'_gm_status','open');
        return new WP_REST_Response(['id'=>$id,'status'=>'open'],201);
    }
}
