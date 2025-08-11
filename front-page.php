<?php get_header(); ?>
<div class="main-content">
<?php
$slider_posts = new WP_Query(array(
    'post_type'      => 'slider',
    'posts_per_page' => -1,
    'orderby'        => 'date',
    'order'          => 'DESC',
));
if ($slider_posts->have_posts()) : ?>
    <div class="slider-container swiper-container slider-background">
        <div class="swiper-wrapper">
            <?php while ($slider_posts->have_posts()) : $slider_posts->the_post();
                // スライダー投稿自体から画像URLを取得
                $slider_image_url = get_post_meta(get_the_ID(), '_slider_image', true);
                $related_post_id = get_post_meta(get_the_ID(), '_slider_related_post', true);
                $related_post_url = $related_post_id ? get_permalink($related_post_id) : '#'; // 関連記事のURL取得
                $related_post_title = $related_post_id ? get_the_title($related_post_id) : get_the_title();
                
                if ($slider_image_url) : ?>
                    <div class="swiper-slide">
                        <a href="<?php echo esc_url($related_post_url); ?>" target="_blank" rel="noopener noreferrer">
                            <img src="<?php echo esc_url($slider_image_url); ?>" alt="<?php echo esc_attr($related_post_title); ?>">
                        </a>
                    </div>
                <?php endif;
            endwhile; ?>
        </div>

        <!-- ナビゲーションボタン -->
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>
    </div>
<?php endif; ?>

<?php wp_reset_postdata(); ?>

<div class="colored-articles">
    <div class="main-heading">
        <?php echo do_shortcode('[lightning_icon]') ?>
        オススメ記事
    </div>
    <?php
    // オススメ記事のカスタム投稿を取得
    $recommended_posts = new WP_Query(array(
        'post_type'      => 'recommended', // カスタム投稿タイプ
        'posts_per_page' => -1, // すべて取得
        'orderby'        => 'date',
        'order'          => 'DESC',
    ));

    if ($recommended_posts->have_posts()) :
	
	// ピンの画像のURLを取得（テーマディレクトリ内の images/pin.png を使用）
    $pin_image_url = esc_url(get_stylesheet_directory_uri() . '/images/pin.png');
	$leisure_image_url = esc_url(get_stylesheet_directory_uri() . '/images/leisure_icon.png');
		// アイコンのタイプを取得
        $selected_icon = get_post_meta(get_the_ID(), '_selected_icon', true);
	    ?>
        <div class="thumbnail-container">
			
            <?php while ($recommended_posts->have_posts()) : $recommended_posts->the_post();
                $related_post_id = get_post_meta(get_the_ID(), '_recommended_related_post', true);
                if ($related_post_id) :
                    $thumbnail_url = get_the_post_thumbnail_url($related_post_id, 'medium'); // 'medium' サイズを使用
                    ?>
                    <div class="thumbnail-item">
                        <a href="<?php echo get_permalink($related_post_id); ?>" class="thumbnail-link">
                            <img src="<?php echo esc_url($thumbnail_url); ?>" alt="<?php echo esc_attr(get_the_title($related_post_id)); ?>" class="thumbnail-img" />
                            <div class="thumbnail-content">

								<div class="street-category">	
									<img src="<?php echo $pin_image_url ?>" alt="Location Pin" class="street-pin-icon">
									<span class="street-name"><?php echo get_the_term_list($related_post_id, 'street_category', '', ''); ?></span><img src="<?php echo $leisure_image_url ?>" alt="Leisure" class="leisure-icon">
                        </div>
                                <div class="thumbnail-title"><?php echo esc_html(get_the_title($related_post_id)); ?></div>
                            </div>
                        </a>
                    </div>
                <?php endif;
            endwhile;
            wp_reset_postdata(); ?>
        </div>
    <?php endif; ?>
</div>
<div class="double-streets">
<div class="main-heading-container">
    <div class="main-heading">
        <?php echo do_shortcode('[walk_icon]') ?>
        京都の通りで探す（東西路）
    </div>
    <a href="<?php echo esc_url(get_permalink(get_page_by_path('street'))); ?>" class="main-heading-link">
        京都の通りについて詳しく見る ▸
    </a>
</div>
<div class="sub-heading">
    <p>京都を横に走る東西の通りには、歴史と風情が詰まっています。</p>
    <p>老舗が並ぶ賑やかな道、静かな町家の風景、個性豊かな通りを歩きながら、京都の魅力を感じてみませんか？</p>
</div>

<?php
// 大カテゴリ（東西路）を取得
$east_west_categories = get_terms([
    'taxonomy'   => 'street_category',
    'hide_empty' => false,
    'parent'     => 0,
    'description__like' => '東西路', // 説明に「東西路」を含むカテゴリのみ取得
    'orderby'    => 'description', // 並び替えの基準 (name, slug, term_group, count)
    'order'      => 'ASC',   // 昇順 (ASC) または 降順 (DESC)
]);

if (!empty($east_west_categories) && !is_wp_error($east_west_categories)) :
    ?>
    <div class="street-container">
        <?php foreach ($east_west_categories as $cat) :
            // 初期表示クラスを設定
            $initial_class = ($cat->name === '東西路') ? 'initial-active' : '';
            ?>
            <div class="large-container">
                <div class="street-large pink-button <?php echo esc_attr($initial_class); ?>" data-category="<?php echo esc_attr($cat->term_id); ?>">
                    <div><?php echo esc_html($cat->name); ?></div>
                </div>
                <div class="street-small-container" id="small-cat-<?php echo esc_attr($cat->term_id); ?>" style="display: none;">
                    <?php
                    $small_cats = get_terms([
                        'taxonomy'   => 'street_category',
                        'hide_empty' => false,
                        'parent'     => $cat->term_id,
                    ]);
                    if (!empty($small_cats)) :
                        foreach ($small_cats as $small_cat) :
                            ?>
                            <a href="<?php echo esc_url(get_term_link($small_cat)); ?>" class="category-link">
                                <div class="street-small"><?php echo esc_html($small_cat->name); ?></div>
                            </a>
                        <?php endforeach; endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<div class="main-heading">
    <?php echo do_shortcode('[walk_icon]') ?>
    京都の通りで探す（南北路）
</div>
<div class="sub-heading">
    <p>京都を縦に貫く南北の通り。</p>
    <p>それぞれに歴史や文化が息づき、格式ある神社仏閣や賑やかな商店街、静かな町並みが広がります。</p>
    <p>歩くごとに京都の表情が変わる、個性豊かな通りを巡ってみませんか？</p>
</div>

<?php
// 大カテゴリ（南北路）を取得
$north_south_categories = get_terms([
    'taxonomy'   => 'street_category',
    'hide_empty' => false,
    'parent'     => 0,
    'description__like' => '南北路', // 説明に「南北路」を含むカテゴリのみ取得
    'orderby'    => 'description', // 並び替えの基準 (name, slug, term_group, count)
    'order'      => 'ASC',   // 昇順 (ASC) または 降順 (DESC)
]);

if (!empty($north_south_categories) && !is_wp_error($north_south_categories)) :
    ?>
    <div class="street-container">
        <?php foreach ($north_south_categories as $cat) : ?>
            <div class="large-container">
                <div class="street-large green-button" data-category="<?php echo esc_attr($cat->term_id); ?>">
                    <div><?php echo esc_html($cat->name); ?></div>
                </div>
                <div class="street-small-container" id="small-cat-<?php echo esc_attr($cat->term_id); ?>" style="display: none;">
                    <?php
                    $small_cats = get_terms([
                        'taxonomy'   => 'street_category',
                        'hide_empty' => false,
                        'parent'     => $cat->term_id,
                    ]);
                    if (!empty($small_cats)) :
                        foreach ($small_cats as $small_cat) :
                            ?>
                            <a href="<?php echo esc_url(get_term_link($small_cat)); ?>" class="category-link">
                                <div class="street-small small-green"><?php echo esc_html($small_cat->name); ?></div>
                            </a>
                        <?php endforeach; endif; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
	</div>
<div class="latest-articles">
	<div class="city-fixed-bg"></div>
    <div class="main-heading">
		<?php echo do_shortcode('[new_icon]') ?>
		最新記事</div>
    <div class="sub-heading">WATAYA掲載中の最新記事をお届け。</div>

    <?php
    $args = array(
        'post_type'      => 'post', // 通常の投稿
        'posts_per_page' => 10,     // 最大10件表示
        'orderby'        => 'date', // 日付順
        'order'          => 'DESC', // 新しい順
    );

    $recent_posts = new WP_Query($args);
	
    if ($recent_posts->have_posts()) : ?>
        <div class="latest-articles-scroll-container">
            <div class="latest-articles-container">
                <?php while ($recent_posts->have_posts()) : $recent_posts->the_post(); ?>
                    <div class="latest-article-item">
                        <a href="<?php the_permalink(); ?>" class="latest-article-link">
							                            <div class="latest-article-content">
                                <div class="latest-article-title"><?php the_title(); ?></div>
                                <div class="latest-article-excerpt">
                                    <?php echo wp_trim_words(get_the_excerpt(), 50, '...'); ?>
                                </div>							
                            </div>
                            <div class="latest-article-img-container">
                                <?php if (has_post_thumbnail()) : ?>
                                    <img src="<?php echo get_the_post_thumbnail_url(get_the_ID(), 'medium'); ?>" 
                                         alt="<?php the_title_attribute(); ?>" class="latest-article-img" />
                                <?php else : ?>
                                    <img src="<?php echo esc_url(get_template_directory_uri() . '/img/no-image.png'); ?>" 
                                         alt="No Image" class="latest-article-img" />
								
                                <?php endif; ?>
                            </div>

                        </a>
						<div class="latest-article-date">更新日: <?php echo get_the_modified_date('Y-m-d'); ?></div>
						<?php $recent_post_id = get_post_meta(get_the_ID(), '_recent_post', true); ?>
						<div class="latest-articles-street-category">
									<?php echo do_shortcode('[street_category post_id="' . $recent_post_id . '"]'); ?>
						</div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
        <div class="check-latest-button">
                     <a href="<?php echo esc_url(home_url('/all-posts')); ?>" class="btn">最新記事をチェック</a>
       </div>
        <?php wp_reset_postdata(); ?>
    <?php endif; ?>
</div>
	<div class="main-heading-container">
<div class="main-heading">
	<?php echo do_shortcode('[bus_icon]') ?>
	京都のバス停</div>
	<a href="<?php echo esc_url(get_permalink(get_page_by_path('busstop'))); ?>" class="main-heading-link">
    バス停を探す ▸
</a>
	</div>
	<div class="sub-heading">
<p>京都の移動手段として便利な市バス。</p>
<p>そのルートは複雑で、どのバスに乗れば目的地へスムーズに行けるのか迷うことも。</p>
<p>こちらのマップを使えば、主要な観光地や街歩きスポットに近いバス停をすぐにチェックできます。</p>
<p>効率よく移動して、京都の魅力を存分に楽しみましょう！</p>
		
</div>
	<?php echo do_shortcode('[bus_stop_map]');?>

<?php
// JavaScriptを読み込む
wp_enqueue_script('street-toggle', get_stylesheet_directory_uri() . '/js/street-toggle.js', array(), null, true);
wp_enqueue_script('slider', get_stylesheet_directory_uri() . '/js/slider.js', array(), null, true);
?>

<?php get_footer(); ?>
