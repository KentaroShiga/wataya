<?php
// カスタム投稿タイプ「スライダー」を作成
function create_slider_post_type() {
    register_post_type('slider',
        array(
            'labels'      => array(
                'name'          => 'スライダー',
                'singular_name' => 'スライダー',
            ),
            'public'      => true,
            'menu_position' => 2,
			'menu_icon' =>  'dashicons-image-flip-horizontal',
            'supports'    => array('title', 'editor', 'thumbnail'),
            'has_archive' => false,
        )
    );
}
add_action('init', 'create_slider_post_type');

// 関連する投稿を選択するメタボックスを追加
function add_slider_meta_box() {
    add_meta_box(
        'slider_related_post',
        '関連する投稿を選択',
        'render_slider_meta_box',
        'slider',
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'add_slider_meta_box');

// 関連投稿メタボックスの表示内容
function render_slider_meta_box($post) {
    // 保存された値を取得
    $selected_post_id = get_post_meta($post->ID, '_slider_related_post', true);

    // 投稿一覧を取得
    $args = array(
        'post_type'      => 'post', // 通常の投稿のみ対象
        'posts_per_page' => -1,
    );
    $posts = get_posts($args);
    
    // ドロップダウンメニューの表示
    wp_nonce_field('save_slider_meta_box_nonce', 'slider_meta_box_nonce'); // nonceフィールド追加
    ?>
    <select name="slider_related_post">
        <option value="">投稿を選択</option>
        <?php foreach ($posts as $p) : ?>
            <option value="<?php echo esc_attr($p->ID); ?>" <?php selected($selected_post_id, $p->ID); ?>>
                <?php echo esc_html($p->post_title); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <?php
}

// 関連投稿メタデータの保存
function save_slider_meta_box($post_id) {
    // 自動保存の場合や権限がない場合は終了
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!isset($_POST['slider_meta_box_nonce']) || !wp_verify_nonce($_POST['slider_meta_box_nonce'], 'save_slider_meta_box_nonce')) return;
    if (!current_user_can('edit_post', $post_id)) return;

    // 保存するメタデータが存在する場合のみ保存
    if (isset($_POST['slider_related_post'])) {
        update_post_meta($post_id, '_slider_related_post', sanitize_text_field($_POST['slider_related_post']));
    }
}
add_action('save_post', 'save_slider_meta_box');

function add_slider_image_meta_box() {
    add_meta_box(
        'slider_image_meta_box',
        'スライダー画像',
        'render_slider_image_meta_box',
        'slider',
        'normal', // メインコンテンツ領域に配置
        'high'
    );
}
add_action('add_meta_boxes', 'add_slider_image_meta_box');

function render_slider_image_meta_box($post) {
    // 既存の画像URLを取得
    $slider_image = get_post_meta($post->ID, '_slider_image', true);
    ?>
    <div>
		<?php wp_nonce_field('save_slider_image_meta_box_nonce', 'slider_image_meta_box_nonce'); ?>
        <input type="text" id="admin_slider_image" name="admin_slider_image" value="<?php echo esc_attr($slider_image); ?>" style="width: 100%;" readonly>
        <button type="button" class="button" id="admin_upload_slider_image">画像を選択</button>
    </div>
    <div>
        <img id="admin_slider_image_preview" src="<?php echo esc_url($slider_image); ?>" style="max-width:100%; display:<?php echo $slider_image ? 'block' : 'none'; ?>;">
    </div>
    <?php
}

// スライダー画像メタデータの保存
function save_slider_image_meta_box($post_id) {
    // 自動保存の場合や権限がない場合は終了
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!isset($_POST['slider_image_meta_box_nonce']) || !wp_verify_nonce($_POST['slider_image_meta_box_nonce'], 'save_slider_image_meta_box_nonce')) return;
    if (!current_user_can('edit_post', $post_id)) return;

    // 画像URLが送信されている場合のみ保存
    if (isset($_POST['admin_slider_image'])) {
        update_post_meta($post_id, '_slider_image', esc_url_raw($_POST['admin_slider_image']));
	}
}
add_action('save_post', 'save_slider_image_meta_box');


