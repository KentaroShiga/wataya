<?php
function register_banner_post_type() {
    register_post_type('banners', array(
        'labels'      => array(
            'name'          => 'バナー広告',
            'singular_name' => 'バナー'
        ),
        'public'      => true,
        'menu_position' => 5,
        'supports'    => array('title', 'thumbnail'),
        'has_archive' => false,
		'menu_icon' => 'dashicons-format-aside',
    ));
}
add_action('init', 'register_banner_post_type');

// バナーのカスタムフィールド（URL用）
function add_banner_meta_box() {
    add_meta_box('banner_meta', 'バナーリンク', 'banner_meta_callback', 'banners', 'normal', 'high');
}
add_action('add_meta_boxes', 'add_banner_meta_box');

function banner_meta_callback($post) {
    $banner_url = get_post_meta($post->ID, '_banner_url', true);
    ?>
    <label for="banner_url">バナーのリンク先URL:</label>
    <input type="text" id="banner_url" name="banner_url" value="<?php echo esc_url($banner_url); ?>" style="width:100%;" />
    <?php
}

function save_banner_meta($post_id) {
    if (isset($_POST['banner_url'])) {
        update_post_meta($post_id, '_banner_url', esc_url($_POST['banner_url']));
    }
}
add_action('save_post', 'save_banner_meta');