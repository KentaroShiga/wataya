<?php get_header(); ?>

<main class="archive-main">
    <div class="container">
        <div class="archive-header">
            <h1 class="archive-title">
                <?php
                if (is_category()) {
                    echo 'カテゴリー';
					echo '<span class="archive-title-category">「';
                    single_cat_title();
                    echo '」</span>の記事一覧';
                } elseif (is_tax()) {
                    echo '<span class="archive-title-category">「';
                    single_term_title();
                    echo '」</span>の記事一覧';
                } else {
                    echo 'アーカイブ';
                }
                ?>
            </h1>
            <p class="archive-subtitle">
                <?php
                if (is_category()) {
					echo '<span class="archive-title-category">「';
                    single_cat_title();
                    echo '」</span>に関する記事一覧となります。';
                } elseif (is_tax()) {
                    echo '<span class="archive-title-category">「';
                    single_term_title();
                    echo '」</span>に関する記事一覧となります。';
                }
                ?>
            </p>
        </div>

        <div class="archive-grid">
            <?php if (have_posts()) : ?>
                <?php while (have_posts()) : the_post(); ?>
                    <article class="archive-item">
                        <a href="<?php the_permalink(); ?>" class="archive-item-link">
                            <div class="archive-item-thumbnail">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('medium'); ?>
                                <?php else : ?>
                                    <img src="<?php echo get_template_directory_uri(); ?>/img/no-image.jpg" alt="No Image">
                                <?php endif; ?>
                            </div>
                            <div class="archive-item-content">
                                <div class="archive-item-meta">
                                    <?php
                                    $terms = get_the_terms(get_the_ID(), 'category');
                                    if ($terms && !is_wp_error($terms)) :
                                        foreach ($terms as $term) :
                                    ?>
                                        <span class="archive-item-category"><?php echo esc_html($term->name); ?></span>
                                    <?php
                                        endforeach;
                                    endif;
                                    ?>
                                    <span class="archive-item-date">
                                        <i class="fas fa-clock"></i>
                                        <?php echo get_the_date(); ?>
                                    </span>
                                </div>
                                <h2 class="archive-item-title"><?php the_title(); ?></h2>
                            </div>
                        </a>
                    </article>
                <?php endwhile; ?>
            <?php else : ?>
                <p>投稿が見つかりませんでした。</p>
            <?php endif; ?>
        </div>

        <?php
        the_posts_pagination(array(
            'mid_size' => 2,
            'prev_text' => '前へ',
            'next_text' => '次へ',
            'screen_reader_text' => 'ページネーション',
        ));
        ?>
    </div>

    <?php get_sidebar(); ?>
</main>

<?php get_footer(); ?>
