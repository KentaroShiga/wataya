<?php
/*
 * Template Name: 調査依頼
 */
get_header(); ?>

<div class="main-content">
	<div class="top-content inquiry-top">
<div class="street-intro">
  <h1 class="street-intro__title">お問い合わせ</h1>
  <p class="street-intro__description">
	  気になるお店やスポットを調べたい方へ。<br>
	  WATAYAでは、できる範囲で代わりに現地を訪れ、情報をお届けします。<br>
すべてのご要望にお応えできるわけではありませんが、お店の雰囲気や最新の様子など、あなたの代わりに見に行ってくることも可能です。<br>
「外に出られないけど、気になる場所がある」「実際の様子を知りたい」そんな時は、お気軽にご相談ください！<br>
</div>
	</div>
<!--l-wrapper-->
	<div class="l-wrapper">
		<div class="colored-article">
	<?php echo do_shortcode('[contact-form-7 id="00c1f9b" title="コンタクトフォーム 1"]'); ?>

					</div>
		 <?php if ( get_post_meta(get_the_ID(), 'column_layout', true) && get_post_meta(get_the_ID(), 'column_layout', true) != '0' ):?>
      <?php if ( get_post_meta(get_the_ID(), 'column_layout', true) == '2' ):?>
        <?php get_sidebar(); ?>
      <?php endif; ?>
    <?php else:?>
      <?php if ( get_option('fit_postLayout_column') != '1' ):?>
        <?php get_sidebar(); ?>
      <?php endif; ?>
	<?php endif; ?>
</div>
	
	<?php
get_footer();
?>