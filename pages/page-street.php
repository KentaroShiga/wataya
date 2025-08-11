<?php
/*
 * Template Name: 通り
 */
get_header(); ?>
<div class="main-content">
<div class="top-content bus-stop-top">
<div class="street-intro">
  <h1 class="street-intro__title">京都の通りで探す</h1>
  <p class="street-intro__description">
    京都の街は、東西・南北に走る通りが碁盤の目のように整然と広がり、それぞれに歴史や風情が息づいています。<br/>
    東西の通りは、格式ある神社仏閣や老舗が軒を連ねる道が多く、昔ながらの京都らしい景色が広がります。一方、南北の通りは、賑やかな商店街や静かな町家の路地など、歩くごとに表情が変わるのが魅力です。<br/>
    このページでは、通りごとの特色や見どころを紹介し、あなたにぴったりの京都の道を見つけるお手伝いをします。街歩きをもっと楽しく、もっと奥深く。さあ、京都の通りを巡る旅に出かけましょう。
  </p>
</div>
</div>
<div class="street-street">

<div class="main-heading">
    <?php echo do_shortcode('[walk_icon]') ?>
    京都の通りで探す（東西路）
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
    'description__like' => '東西路',
    'orderby'    => 'description',
    'order'      => 'ASC',
]);

if (!empty($east_west_categories) && !is_wp_error($east_west_categories)) :
?>
    <div class="street-container">
        <?php foreach ($east_west_categories as $cat) :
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
                    <?php 
                        endforeach; 
                    endif; 
                    ?>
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
    'description__like' => '南北路',
    'orderby'    => 'description',
    'order'      => 'ASC',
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
                    <?php 
                        endforeach; 
                    endif; 
                    ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
	
	</div>
<div class="latest-articles">
    <div class="main-heading">
        <?php echo do_shortcode('[new_icon]') ?>
        通りの最新記事
    </div>
    <div class="sub-heading">最新の記事では、京都の通りの魅力を深掘りし、訪れるたびに新しい視点を提供します。</div>

    <?php
    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => 10,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'tax_query'      => array(
            array(
                'taxonomy' => 'street_category',
                'operator' => 'EXISTS'
            )
        )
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
            <a href="<?php echo esc_url(home_url('/all')); ?>" class="btn">最新記事をチェック</a>
        </div>
        <?php wp_reset_postdata(); ?>
    <?php else : ?>
        <p>該当する記事がありません。</p>
    <?php endif; ?>
</div>

<div class="attetions main-heading"><?php echo do_shortcode('[attention_icon]') ?>注目ワードで探す</div>
<div class="attetions sub-heading">気になるワードをクリックすると関連する記事が表示されます。</div>
<div class="attetions tag-container">
<?php
// 全投稿のIDを取得
$args = array(
    'post_type'      => 'post',
    'fields'         => 'ids',
    'posts_per_page' => -1
);
$all_posts = get_posts($args);

// 取得した投稿のタグを収集
$all_tags = array();
foreach ($all_posts as $post_id) {
    $post_tags = get_the_tags($post_id);
    if ($post_tags) {
        $all_tags = array_merge($all_tags, $post_tags);
    }
}

// 重複を削除し、ユニークなタグのみを表示
$unique_tags = array();
foreach ($all_tags as $tag) {
    $unique_tags[$tag->term_id] = $tag;
}
foreach ($unique_tags as $tag) {
    $tag_link = get_tag_link($tag->term_id);
    echo '<a href="' . esc_url($tag_link) . '" class="tag">#' . esc_html($tag->name) . '</a>';
}
?>
</div>
<?php
// JavaScriptを読み込む
wp_enqueue_script('street-toggle', get_stylesheet_directory_uri() . '/js/street-toggle.js', array(), null, true);
?>
<?php get_footer(); ?>