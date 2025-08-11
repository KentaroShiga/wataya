<?php
function enqueue_slider_scripts() {
    // Swiper CSS
    wp_enqueue_style('swiper-css', 'https://unpkg.com/swiper@8/swiper-bundle.min.css', array(), '8.0.0');

    // SwiperのJSを読み込む
    wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@8/swiper-bundle.min.js', array(), null, true);
}
add_action('wp_enqueue_scripts', 'enqueue_slider_scripts');

function remove_cta_menu() {
    remove_menu_page('edit.php?post_type=cta'); // 'cta' のメニューを削除
	remove_menu_page( 'edit.php?post_type=aftag' );
  remove_menu_page( 'edit.php?post_type=afranking' );
}
add_action('admin_menu', 'remove_cta_menu', 100);

function remove_default_category_metabox() {
    remove_meta_box('categorydiv', 'post', 'side'); // 投稿編集画面からカテゴリを削除
}
add_action('admin_menu', 'remove_default_category_metabox');

function remove_category_meta_box() {
    remove_meta_box('categorydiv', 'post', 'side'); // 通常のカテゴリーを削除
}
add_action('admin_menu', 'remove_category_meta_box');

function remove_category_from_quick_edit($columns) {
    if (isset($columns['categories'])) {
        unset($columns['categories']); // カテゴリー列を削除
    }
    return $columns;
}
add_filter('manage_edit-post_columns', 'remove_category_from_quick_edit');

function enqueue_conveyor_js() {
    if (is_front_page() || is_page()) {
        wp_enqueue_script(
            'conveyor-js',
            get_template_directory_uri() . '/js/conveyor.js',
            array(),
            filemtime(get_template_directory() . '/js/conveyor.js'),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'enqueue_conveyor_js');

function enqueue_gallery_js() {
    if (is_front_page()) {
        wp_enqueue_script(
            'image-gallery-js',
            get_template_directory_uri() . '/js/image-gallery.js',
            array(),
            filemtime(get_template_directory() . '/js/image-gallery.js'),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'enqueue_gallery_js');

function enqueue_theme_styles_child() {
    // style-child.css を全ページで読み込む
    wp_enqueue_style(
        'child-style',
        get_stylesheet_directory_uri() . '/style-child.css',
        array(),
        filemtime(get_stylesheet_directory() . '/style-child.css')
    );
    // header.css を全ページで読み込む
    wp_enqueue_style(
        'header-style',
        get_stylesheet_directory_uri() . '/css/header.css',
        array(),
        filemtime(get_stylesheet_directory() . '/css/header.css')
    );

    // footer.css を全ページで読み込む
    wp_enqueue_style(
        'footer-style',
        get_stylesheet_directory_uri() . '/css/footer.css',
        array(),
        filemtime(get_stylesheet_directory() . '/css/footer.css')
    );
    
    // street.css を全ページで読み込む
    wp_enqueue_style(
        'street-style',
        get_stylesheet_directory_uri() . '/css/street.css',
        array(),
        filemtime(get_stylesheet_directory() . '/css/street.css')
    );

	    // image-text.css を全ページで読み込む
    wp_enqueue_style(
        'image-text-style',
        get_stylesheet_directory_uri() . '/css/image-text.css',
        array(),
        filemtime(get_stylesheet_directory() . '/css/image-text.css')
    );
	
    // フロントページのみ追加のCSSを読み込む
    if (is_front_page()) {
        wp_enqueue_style(
            'front-page-style',
            get_stylesheet_directory_uri() . '/css/front-page.css',
            array(),
            filemtime(get_stylesheet_directory() . '/css/front-page.css')
        );

        wp_enqueue_style(
            'slider-style',
            get_stylesheet_directory_uri() . '/css/slider.css',
            array(),
            filemtime(get_stylesheet_directory() . '/css/slider.css')
        );
    }

    if (is_single() || is_page_template('pages/page-aboutwataya.php') ) {
        wp_enqueue_style(
            'single-style',
            get_stylesheet_directory_uri() . '/css/single.css',
            array(),
            filemtime(get_stylesheet_directory() . '/css/single.css')
        );
    }

    if (is_archive()) {
        wp_enqueue_style('archive-style', get_stylesheet_directory_uri() . '/css/archive.css', 
                         array(), 
                         filemtime(get_stylesheet_directory() . '/css/archive.css')
        );
    }

    if (is_page_template('pages/page-street.php') || is_page_template('pages/page-bus-stop.php') || is_page_template('pages/page-request.php')) {
        wp_enqueue_style('page-street-style', get_stylesheet_directory_uri() . '/css/page-bus-street.css', 
                         array(), 
                         filemtime(get_stylesheet_directory() . '/css/page-bus-street.css')
        );
    }

    if (is_page_template('pages/page-sitepolicy.php')
       || is_page_template('pages/page-privacypolicy.php')
       || is_page_template('pages/page-request.php')) {
        wp_enqueue_style('page-style', get_stylesheet_directory_uri() . '/css/page.css', 
                         array(), 
                         filemtime(get_stylesheet_directory() . '/css/page.css')
        );
    }

    if (!is_front_page()) {
        wp_enqueue_style(
            'sidebar-style',
            get_stylesheet_directory_uri() . '/css/sidebar.css',
            array(),
            filemtime(get_stylesheet_directory() . '/css/sidebar.css')
        );
    }
}
add_action('wp_enqueue_scripts', 'enqueue_theme_styles_child');

// オススメ記事のカスタム投稿タイプを作成
function create_recommended_post_type() {
    register_post_type('recommended', 
        array(
            'labels' => array(
                'name'          => 'オススメ記事',
                'singular_name' => 'オススメ記事',
                'add_new'       => '新規追加',
                'add_new_item'  => '新しいオススメ記事を追加',
                'edit_item'     => 'オススメ記事を編集',
                'new_item'      => '新しいオススメ記事',
                'view_item'     => 'オススメ記事を見る',
                'search_items'  => 'オススメ記事を検索',
                'not_found'     => 'オススメ記事は見つかりませんでした',
                'not_found_in_trash' => 'ゴミ箱にオススメ記事はありません',
                'all_items'     => 'すべてのオススメ記事',
            ),
            'public'      => true,
            'menu_position' => 6,
			'menu_icon' => 'dashicons-star-filled',
            'supports'    => array('title', 'editor'),
            'has_archive' => false,
        )
    );
}
add_action('init', 'create_recommended_post_type');

// 関連投稿を選択するカスタムフィールド
function add_recommended_meta_box() {
    add_meta_box(
        'recommended_related_post',
        '関連する投稿を選択',
        'render_recommended_meta_box',
        'recommended', // カスタム投稿タイプ「recommended」
        'side',
        'default'
    );
}
add_action('add_meta_boxes', 'add_recommended_meta_box');

// メタボックスに表示する内容
function render_recommended_meta_box($post) {
    $selected_post_id = get_post_meta($post->ID, '_recommended_related_post', true);

    $args = array(
        'post_type'      => 'post', // 通常の投稿を対象
        'posts_per_page' => -1, // 全ての投稿を表示
    );
    $posts = get_posts($args);
    ?>

    <select name="recommended_related_post" style="width: 100%;">
        <option value="">投稿を選択</option>
        <?php foreach ($posts as $p) : ?>
            <option value="<?php echo esc_attr($p->ID); ?>" <?php selected($selected_post_id, $p->ID); ?>>
                <?php echo esc_html($p->post_title); ?>
            </option>
        <?php endforeach; ?>
    </select>

    <?php
}

// 保存処理
function save_recommended_meta_box($post_id) {
    if (isset($_POST['recommended_related_post'])) {
        update_post_meta($post_id, '_recommended_related_post', sanitize_text_field($_POST['recommended_related_post']));
    }
}
add_action('save_post', 'save_recommended_meta_box');

// メディアアップローダー用スクリプトを読み込み
function enqueue_admin_scripts($hook) {
    global $typenow;
    
    if (($hook === 'post.php' || $hook === 'post-new.php') && $typenow === 'slider') {
        wp_enqueue_media(); // メディアアップローダーを有効化
        wp_enqueue_script(
            'slider-image-uploader',
            get_stylesheet_directory_uri() . '/js/slider-image-register.js',
            array('jquery'),
            null,
            true
        );
    }
}
add_action('admin_enqueue_scripts', 'enqueue_admin_scripts');

function enqueue_admin_styles($hook) {
    // 投稿編集ページまたはフロントページでCSSを読み込む
    if ((('post.php' === $hook || 'post-new.php' === $hook) && 'slider' === get_post_type()) || is_front_page()) {
        wp_enqueue_style('slider-admin-styles', get_stylesheet_directory_uri() . '/css/slider.css');
    }
}
add_action('admin_enqueue_scripts', 'enqueue_admin_styles');

function register_my_menus() {
    register_nav_menus(array(
        'header-menu' => 'ヘッダーメニュー', // 'header-menu' を指定
    ));
}
add_action('after_setup_theme', 'register_my_menus');

// Include the slider functions
require get_stylesheet_directory() . '/function-parts/slider-functions.php';
require get_stylesheet_directory() . '/function-parts/street-functions.php';
require get_stylesheet_directory() . '/function-parts/bus-stop-functions.php';
require get_stylesheet_directory() . '/function-parts/banner-functions.php';
require get_stylesheet_directory() . '/function-parts/sidebar-functions.php';
require get_stylesheet_directory() . '/function-parts/post-functions.php';
require get_stylesheet_directory() . '/function-parts/icon-functions.php';

function enqueue_gallery_switch_assets() {
    if (is_single()) {
        wp_enqueue_style(
            'gallery-switch-style',
            get_stylesheet_directory_uri() . '/css/gallery-switch.css',
            array(),
            filemtime(get_stylesheet_directory() . '/css/gallery-switch.css')
        );

        wp_enqueue_script(
            'gallery-switch-js',
            get_stylesheet_directory_uri() . '/js/gallery-switch.js',
            array('jquery'),
            filemtime(get_stylesheet_directory() . '/js/gallery-switch.js'),
            true
        );
    }
}
add_action('wp_enqueue_scripts', 'enqueue_gallery_switch_assets');

// コメント機能を無効化
function disable_comments() {
    // 管理画面のコメントメニューを非表示
    remove_menu_page('edit-comments.php');
    
    // 投稿一覧のコメントカラムを非表示
    add_filter('manage_posts_columns', function($columns) {
        unset($columns['comments']);
        return $columns;
    });
    
    // 固定ページ一覧のコメントカラムを非表示
    add_filter('manage_pages_columns', function($columns) {
        unset($columns['comments']);
        return $columns;
    });
    
    // コメント投稿を無効化
    add_filter('comments_open', '__return_false');
    add_filter('pings_open', '__return_false');
    
    // コメントフィードを無効化
    add_filter('feed_links_show_comments_feed', '__return_false');
    
    // コメント関連のREST APIを無効化
    add_filter('rest_endpoints', function($endpoints) {
        if (isset($endpoints['/wp/v2/comments'])) {
            unset($endpoints['/wp/v2/comments']);
        }
        return $endpoints;
    });
}
add_action('admin_init', 'disable_comments');

// 投稿一覧にカテゴリカラムを追加
function add_category_column($columns) {
    $columns['category'] = 'カテゴリ';
    return $columns;
}
add_filter('manage_posts_columns', 'add_category_column');

// カテゴリカラムの内容を表示
function display_category_column($column, $post_id) {
    if ($column === 'category') {
        $categories = get_the_category($post_id);
        if ($categories) {
            $output = array();
            foreach ($categories as $category) {
                $output[] = '<a href="' . esc_url(get_edit_term_link($category->term_id, 'category')) . '">' . esc_html($category->name) . '</a>';
            }
            echo implode(', ', $output);
        }
    }
}
add_action('manage_posts_custom_column', 'display_category_column', 10, 2);