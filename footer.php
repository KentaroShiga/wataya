  <!--l-footerTop-->

  <div class="l-footerTop">
	  <?php
if (is_single()) : // 個別投稿ページの場合のみ表示
?>
	  <div class="colored-articles recommended">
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
                            <?php echo do_shortcode('[street_category post_id="' . $related_post_id . '"]'); ?>
																	 <img src="<?php echo $leisure_image_url ?>" alt="Leisure" class="leisure-icon">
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
	<?php
endif; // is_single() の終了
?>
	  <div class="colored-articles">
<div class="impression-text">公式アカウントをチェック</div>
		<ul class="p-snsIconList">
            <li>
                <a href="https://www.instagram.com/wataya97/" ><img class="ad-insta" src="<?php echo esc_url(get_stylesheet_directory_uri())?>/images/icon_insta.png" /></a>
            </li>
	</ul>
		</div>
    <div class="footer-content" style="display: none;">
    <div class="footer-left">
        <img src="<?php echo get_stylesheet_directory_uri(); ?>/images/kyoto_shape.png" alt="フッター画像" class="footer-image">
    </div>
    <div class="footer-right">
        <h3 class="footer-heading">通りで探す</h3>
        <div class="footer-underline"></div>
        <div class="footer-categories">
            <?php echo do_shortcode('[street_categories]'); ?>
        </div>
    </div>
</div>
	  <div class="footer-banners">
		  <h3 class="footer-heading"> スポンサー様一覧</h3>
		   <div class="footer-underline"></div>
    <?php
    $banner_query = new WP_Query(array(
        'post_type'      => 'banners',
        'posts_per_page' => 8, // 最大8個
        'orderby'        => 'date',
        'order'          => 'DESC'
    ));

    if ($banner_query->have_posts()) :
        echo '<div class="banner-grid">';
        while ($banner_query->have_posts()) : $banner_query->the_post();
            $banner_url = get_post_meta(get_the_ID(), '_banner_url', true);
            $banner_image = get_the_post_thumbnail_url(get_the_ID(), 'medium'); // 画像
            ?>
            <div class="banner-item">
                <a href="<?php echo esc_url($banner_url); ?>" target="_blank">
                    <img src="<?php echo esc_url($banner_image); ?>" alt="<?php the_title(); ?>">
                </a>
            </div>
        <?php endwhile;
        echo '</div>';
        wp_reset_postdata();
    endif;
    ?>
</div>
	  <!-- バナーの下に下線を引く -->
<div class="footer-divider"></div>

<!-- 左端に画像を配置するエリア -->
  </div>
  <!--/l-footerTop-->

  <!--l-footer-->
  <footer class="l-footer">
    <div class="container divider">
        <div class="widgetFooter">
            <div class="widgetFooter__box">
                <?php if ( is_active_sidebar( 'footer_left' ) ) : ?>
                    <?php dynamic_sidebar( 'footer_left' ); ?>
                <?php endif; ?>
            </div>
            <div class="footer-nav">
                <ul class="footer-menu">
                    <li><a href="<?php echo esc_url(home_url('/street')); ?>">通りで探す ></a></li>
                    <li><a href="<?php echo esc_url(home_url('/busstop')); ?>">バス停を調べる ></a></li>
                    <li><a href="<?php echo esc_url(home_url('/request')); ?>">調査依頼 ></a></li>
					<li><a href="<?php echo esc_url(home_url('/aboutwataya')); ?>">運営者について ></a></li>
                    <li><a href="<?php echo esc_url(home_url('/privacypolicy')); ?>">プライバシーポリシー ></a></li>
                    <li><a href="<?php echo esc_url(home_url('/sitepolicy')); ?>">サイトポリシー ></a></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="footer-copyright">
        <p>Copyright©WATAYA. All Rights Reserved. Powered by <a href="https://asakura-mie.com/" target="_blank" rel="noopener" style="
  text-decoration: none;
  transition: color 0.3s ease;">ASAKURA Inc.</a></p>
    </div>
  </footer>
  <!-- /l-footer -->

<?php
if (get_option('fit_seoHtml_press')){
  $compress = ob_get_clean();
  $compress = str_replace("\t", '', $compress);
  $compress = str_replace("\r", '', $compress);
  $compress = str_replace("\n", '', $compress);
  $compress = str_replace(array('   ', '    '), '', $compress);
  $compress = preg_replace('!/\*[^*]*\*+([^/][^*]*\*+)*/!', '', $compress );
  $compress = preg_replace('/<!--[\s\S]*?-->/', '', $compress);
  echo $compress;
}
?>

<?php wp_footer(); ?>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const backToTopBtn = document.getElementById('backToTopBtn');
    
    // スクロールイベントの監視
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            backToTopBtn.style.display = 'flex';
        } else {
            backToTopBtn.style.display = 'none';
        }
    });
    
    // クリックイベントの処理
    backToTopBtn.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
});
</script>
<button id="backToTopBtn" title="ページ上部へ">↑</button>
</body>
</html>

