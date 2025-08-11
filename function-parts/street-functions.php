<?php 
function register_street_category_taxonomy() {
    register_taxonomy(
        'street_category', // カスタムタクソノミー名
        'post', // 対象の投稿タイプ（カスタム投稿タイプなら 'street' など）
        [
            'label'        => '通り',
            'rewrite'      => ['slug' => 'street-category'],
            'hierarchical' => true, // 親子関係を持たせる
            'show_admin_column' => true, // 管理画面の一覧で表示
			'show_ui' => true, // 通常のUIを表示
            'show_tagcloud' => false, // タグクラウドに表示しない
            'meta_box_cb' => 'post_categories_meta_box', // メタボックスをチェックボックスに変更
     
        ]
    );
}
add_action('init', 'register_street_category_taxonomy');

// 投稿編集画面にカテゴリ選択を追加
function add_street_category_meta_box() {
    add_meta_box(
        'street_category_meta_box',
        '通り',
        'display_street_category_meta_box',
        'post', // 投稿タイプ（'post'）
        'side', // メタボックスの表示位置
        'high' // 優先度
    );
}
add_action('add_meta_boxes', 'add_street_category_meta_box');

// メタボックス内にカテゴリチェックボックスを表示
function display_street_category_meta_box($post) {
    // 既存のカテゴリ（親子）を取得
    $selected_categories = wp_get_post_terms($post->ID, 'street_category', array('fields' => 'ids'));
    
    // すべての親カテゴリとその子カテゴリを取得
    $categories = get_terms(array(
        'taxonomy' => 'street_category',
        'hide_empty' => false,
        'parent' => 0 // 親カテゴリのみ取得
    ));

    echo '<div>';
    foreach ($categories as $category) {
        // 親カテゴリごとに子カテゴリを取得
        $child_categories = get_terms(array(
            'taxonomy' => 'street_category',
            'hide_empty' => false,
            'parent' => $category->term_id // 親カテゴリに属する子カテゴリ
        ));

        // 親カテゴリのチェックボックス
        $checked = in_array($category->term_id, $selected_categories) ? 'checked' : '';
        echo '<label><input type="checkbox" name="street_category[]" value="' . $category->term_id . '" ' . $checked . '> ' . $category->name . '</label><br>';

        // 子カテゴリのチェックボックス
        foreach ($child_categories as $child) {
            $checked = in_array($child->term_id, $selected_categories) ? 'checked' : '';
            echo '&nbsp;&nbsp;&nbsp;<label><input type="checkbox" name="street_category[]" value="' . $child->term_id . '" ' . $checked . '> ' . $child->name . '</label><br>';
        }
    }
    echo '</div>';
}

// 投稿保存時にカテゴリを保存
function save_street_category_meta($post_id) {
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    // チェックされたカテゴリを取得して保存
    if (isset($_POST['street_category'])) {
        $categories = array_map('intval', $_POST['street_category']);
        wp_set_post_terms($post_id, $categories, 'street_category');
    }
}
add_action('save_post', 'save_street_category_meta');

function display_parent_street_categories() {
    $categories = get_categories(array(
        'taxonomy'   => 'street_category',
        'parent'     => 0,
        'hide_empty' => false,
    ));

    if (!$categories) {
        return '';
    }

    $output = '<div class="footer-categories">';
    foreach ($categories as $category) {
        $category_link = get_term_link($category);
        if (!is_wp_error($category_link)) {
            $output .= '<span class="parent-category">';
            $output .= '<a href="' . esc_url($category_link) . '">' . esc_html($category->name) . '</a>';
            $output .= '</span>';
        }
    }
    $output .= '</div>';

    return $output;
}
add_shortcode('street_categories', 'display_parent_street_categories');


function get_street_category_shortcode($atts) {
    $atts = shortcode_atts(array(
        'post_id' => get_the_ID()
    ), $atts);

    $post_id = intval($atts['post_id']);

    // 静的キャッシュ
    static $terms_cache = array();
    if (isset($terms_cache[$post_id])) {
        $terms = $terms_cache[$post_id];
    } else {
        $terms = get_the_terms($post_id, 'street_category');
        $terms_cache[$post_id] = $terms;
    }

    $parent_category = '';
    $child_category = '';

    if (!empty($terms) && !is_wp_error($terms)) {
        foreach ($terms as $term) {
            if ($term->parent == 0) {
                $parent_category = $term->name;
            } else {
                $child_category = $term->name;
            }
        }
    }

    if ($parent_category || $child_category) {
        return '<div class="street-category">' . esc_html($parent_category) .
            ($child_category ? ' / ' . esc_html($child_category) : '') . '</div>';
    }
    return '';
}
add_shortcode('street_category', 'get_street_category_shortcode');