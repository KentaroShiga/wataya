<?php
function image_gallery_shortcode( $atts, $content = null ) {
    $atts = shortcode_atts( array(
        'images' => '', // 画像URLのカンマ区切りリスト
    ), $atts );

    $image_urls = explode( ',', $atts['images'] );
    $image_urls = array_map( 'trim', $image_urls ); // 前後の空白を削除
    $image_urls = array_filter( $image_urls ); // 空のURLを削除

    if ( empty( $image_urls ) ) {
        return '<p>画像が指定されていません。</p>';
    }

    // CSSとJavaScriptをenqueue
    wp_enqueue_script( 'image-gallery-script', get_template_directory_uri() . '/image-gallery.js', array( 'jquery' ), '1.0', true );

    $output = '<div class="image-gallery-container">';
    $output .= '<div class="main-image">';
    $output .= '<img src="' . esc_url( $image_urls[0] ) . '" alt="" data-url="' . esc_attr( $image_urls[0] ) . '">';
    $output .= '</div>';
    $output .= '<div class="thumbnail-container">';
    foreach ( $image_urls as $image_url ) {
        // サムネイル画像の生成 (URLから)
        $output .= '<img src="' . esc_url( $image_url ) . '" alt="" data-url="' . esc_attr( $image_url ) . '" class="thumbnail">';
    }
    $output .= '</div>';
    $output .= '</div>';

    return $output;
}
add_shortcode( 'image_gallery', 'image_gallery_shortcode' );


// AJAX handler function
function get_full_image_url_callback() {
    $image_id = intval($_POST['image_id']); // Sanitize image ID
    $image_url = wp_get_attachment_image_src( $image_id, 'large' )[0]; // Get full size image URL
    echo $image_url; // Echo the URL
    wp_die(); // Required to terminate immediately and return a proper response
}
add_action( 'wp_ajax_get_full_image_url', 'get_full_image_url_callback' );
add_action( 'wp_ajax_nopriv_get_full_image_url', 'get_full_image_url_callback' ); // For non-logged in users

function facility_info_shortcode( $atts ) {
  $atts = shortcode_atts( array(
    'name'    => '',
    'address' => '',
    'access'  => '',
    'hp'      => '',
    'tel'     => '',
    'fax'     => '',
    'button_url' => '#',
    'button_text' => '施設情報をもっと見る', // 固定文言を追加
  ), $atts );

  $output = '<div class="facility-info">';
  $output .= '<div class="facility-name">' . esc_html( $atts['name'] ) . '</div>';
  $output .= '<p>住所: ' . esc_html( $atts['address'] ) . '</p>';
  $output .= '<p>アクセス: ' . esc_html( $atts['access'] ) . '</p>';
  $output .= '<p>公式HP: <a href="' . esc_url( $atts['hp'] ) . '" target="_blank" rel="noopener">' . esc_html( $atts['hp'] ) . '</a></p>';
  $output .= '<p>TEL: ' . esc_html( $atts['tel'] ) . '</p>';
  $output .= '<p>FAX: ' . esc_html( $atts['fax'] ) . '</p>';
  $output .= '<a href="' . esc_url( $atts['button_url'] ) . '" class="facility-button">' . esc_html( $atts['button_text'] ) . '</a>'; // button_text を使う
  $output .= '</div>';

  return $output;
}
add_shortcode( 'facility_info', 'facility_info_shortcode' );

function quote_text_shortcode( $atts, $content = null ) {
  // デフォルトの属性
  $atts = shortcode_atts(
    array(
      'text' => 'ここに引用文を入力してください', // デフォルトの引用文
    ),
    $atts,
    'rectangular_quote'
  );

  $output = '<div class="rectangular-quote">';
 $output .=   '<div class="rectangular-quote__icon">”</div>'; // 全角のダブルクォーテーション
  $output .=   '<div class="rectangular-quote__text">' . esc_html( $atts['text'] ) . '</div>';
  $output .= '</div>';

  return $output;
}
add_shortcode( 'quote_text', 'quote_text_shortcode' );

// ギャラリー切り替え機能のショートコード
function gallery_switch_shortcode($atts) {
    // 属性を抽出
    $atts = shortcode_atts(array(
        'image1' => '',
        'image2' => '',
        'image3' => '',
        'image4' => '',
        'image5' => '',
        'image6' => '',
    ), $atts);

    // 空でない画像のみを配列に格納
    $images = array_filter($atts, function($url) {
        return !empty($url);
    });

    if (empty($images)) {
        return ''; // 画像が設定されていない場合は何も表示しない
    }

    // JavaScriptを読み込む
    wp_enqueue_script('gallery-switch-js', get_stylesheet_directory_uri() . '/js/gallery-switch.js', array('jquery'), '1.0', true);

    // HTMLを構築
    $output = '<div class="gallery-switch">';
    
    // メイン画像エリア
    $output .= '<div class="gallery-main">';
    $output .= '<img src="' . esc_url($images['image1']) . '" alt="" class="gallery-main-image">';
    $output .= '</div>';

    // サムネイルエリア
    $output .= '<div class="gallery-thumbnails">';
    foreach ($images as $key => $url) {
        $active_class = ($key === 'image1') ? ' active' : '';
        $output .= sprintf(
            '<div class="gallery-thumbnail%s" data-image="%s"><img src="%s" alt=""></div>',
            $active_class,
            esc_url($url),
            esc_url($url)
        );
    }
    $output .= '</div>';
    
    $output .= '</div>';

    return $output;
}
add_shortcode('gallery_switch', 'gallery_switch_shortcode');

// 画像とテキストを横並びにするショートコード（左寄せ）
function image_text_left_shortcode($atts, $content = null) {
    $atts = shortcode_atts(array(
        'image' => '',
        'title' => '',
    ), $atts);

    if (empty($atts['image']) || empty($atts['title'])) {
        return '';
    }

    $output = '<div class="image-text-container image-text-left">';
    $output .= '<div class="image-text-image">';
    $output .= '<img src="' . esc_url($atts['image']) . '" alt="' . esc_attr($atts['title']) . '">';
    $output .= '</div>';
    $output .= '<div class="image-text-content">';
    $output .= '<div class="image-text-title">' . esc_html($atts['title']) . '</div>';
    $output .= '<div class="image-text-description">' . do_shortcode($content) . '</div>';
    $output .= '</div>';
    $output .= '</div>';

    return $output;
}
add_shortcode('image_text_left', 'image_text_left_shortcode');

// 画像とテキストを横並びにするショートコード（右寄せ）
function image_text_right_shortcode($atts, $content = null) {
    $atts = shortcode_atts(array(
        'image' => '',
        'title' => '',
    ), $atts);

    if (empty($atts['image']) || empty($atts['title'])) {
        return '';
    }

    $output = '<div class="image-text-container image-text-right">';
    $output .= '<div class="image-text-content">';
    $output .= '<div class="image-text-title">' . esc_html($atts['title']) . '</div>';
    $output .= '<div class="image-text-description">' . do_shortcode($content) . '</div>';
    $output .= '</div>';
    $output .= '<div class="image-text-image">';
    $output .= '<img src="' . esc_url($atts['image']) . '" alt="' . esc_attr($atts['title']) . '">';
    $output .= '</div>';
    $output .= '</div>';

    return $output;
}
add_shortcode('image_text_right', 'image_text_right_shortcode');
