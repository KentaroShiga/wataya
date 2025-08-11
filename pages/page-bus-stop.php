<?php
/*
 * Template Name: バス停
 */
get_header(); ?>

<div class="main-content">
	<div class="top-content street-top">
<div class="street-intro">
  <h1 class="street-intro__title">京都のバス停で探す</h1>
  <p class="street-intro__description">
	  京都観光や街歩きに欠かせない市バス。<br>
主要な観光地や穴場スポットへスムーズに移動するためには、バス停の位置や路線を知っておくことが大切です。<br>
このページでは、目的地に近いバス停を探しやすいように整理し、快適な京都巡りをサポートします。<br>
効率よく移動して、京都の魅力を存分に楽しみましょう！<br>
  </p>
</div>
	</div>
<div class="busstop-busstop">
	

 <div class="main-heading-container">
<div class="main-heading">
	<?php echo do_shortcode('[bus_icon]') ?>
	京都のバス停</div>
	</div>
	<div class="sub-heading">
<p>京都の移動手段として便利な市バス。</p>
<p>そのルートは複雑で、どのバスに乗れば目的地へスムーズに行けるのか迷うことも。</p>
<p>こちらのマップを使えば、主要な観光地や街歩きスポットに近いバス停をすぐにチェックできます。</p>
<p>効率よく移動して、京都の魅力を存分に楽しみましょう！</p>
		
</div>
	<?php echo do_shortcode('[bus_stop_map]');?>
	</div>
<!--/l-wrapper-->
	<div class="latest-articles">
    <div class="main-heading">
        <?php echo do_shortcode('[new_icon]') ?>バス停の最新記事
    </div>
    <div class="sub-heading">京都の街を巡るのに欠かせない市バス。
最新の記事では、便利なバス停の情報や乗りこなしのコツ、観光スポットへのアクセス方法などを紹介しています。</div>

    <?php
    $args = array(
        'post_type'      => 'post',
        'posts_per_page' => 10,
        'orderby'        => 'date',
        'order'          => 'DESC',
        'tax_query'      => array(
            array(
                'taxonomy' => 'bus_stop',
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
    // street_categoryがついている投稿のIDを取得
    $args = array(
        'post_type' => 'post',
        'tax_query' => array(
            array(
                'taxonomy' => 'bus_stop',
                'operator' => 'EXISTS'
            )
        ),
        'fields' => 'ids'
    );
    $street_posts = get_posts($args);

    // 取得した投稿のタグを収集
    $all_tags = array();
    foreach ($street_posts as $post_id) {
        $post_tags = get_the_tags($post_id);
        if ($post_tags) {
            $all_tags = array_merge($all_tags, $post_tags);
        }
    }

// 重複を削除し、ユニークなタグのみを表示
    $unique_tags = array_unique($all_tags, SORT_REGULAR);
    foreach ($unique_tags as $tag) {
        $tag_link = get_tag_link( $tag->term_id );  // タグのリンクを取得
        echo '<a href="' . esc_url( $tag_link ) . '" class="tag">#' . esc_html( $tag->name ) . '</a>';
    }
    ?>
</div>

<?php
get_footer();
?>
