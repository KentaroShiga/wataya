<!DOCTYPE html>

<html <?php language_attributes(); ?> prefix="og: http://ogp.me/ns#" class="t-html 
<?php if (get_option('fit_bsStyle_fontSize') && get_option('fit_bsStyle_fontSize') != 'off' ) : ?><?php echo get_option('fit_bsStyle_fontSize');?> <?php endif; ?>
<?php if (get_option('fit_bsStyle_fontSizePc') && get_option('fit_bsStyle_fontSizePc') != 'off' ) : ?><?php echo get_option('fit_bsStyle_fontSizePc');?><?php endif; ?>">

<head prefix="og: http://ogp.me/ns# fb: http://ogp.me/ns/fb# article: http://ogp.me/ns/article#">
<meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=no">

<meta charset="<?php bloginfo('charset'); ?>">
	<?php
remove_action('wp_head', '_wp_render_title_tag', 1);
?>
<?php wp_head(); ?>
<?php fit_seo_meta();?>
<?php fit_ogp_date();?>
	<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-RC23PDB6QS"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-RC23PDB6QS');
</script>
<meta name="google-site-verification" content="wTXVgHd9pUxUfx7n-O_8C7kxwBlcsRmdDIbdFFVFJaU" />
<?php
$ogp_image_url = esc_url( get_stylesheet_directory_uri() . '/images/WATAYA_logo_author.png' );
?>

<?php if (is_page_template('pages/page-sitepolicy.php')): ?>
<!-- OGP -->
<meta property="og:type" content="website">
<meta property="og:title" content="サイトポリシー｜WATAYA">
<meta property="og:description" content="WATAYAのサイト利用に関するルール・注意点などを明記したページです。">
<meta property="og:url" content="https://wataya-avenue.com/sitepolicy/">
<meta property="og:image" content="<?php echo $ogp_image_url; ?>">
<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="サイトポリシー｜WATAYA">
<meta name="twitter:description" content="免責事項・著作権・リンク規定などをまとめています。ご利用前にご確認ください。">
<!-- Canonical -->
<link rel="canonical" href="https://wataya-avenue.com/sitepolicy/">
<!-- Schema.org構造化データ -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "サイトポリシー",
  "description": "当サイトをご利用いただくにあたり、免責事項・著作権・リンク等に関する方針をまとめています。",
  "url": "https://wataya-avenue.com/sitepolicy/",
  "publisher": {
    "@type": "Organization",
    "name": "WATAYA",
    "url": "https://wataya-avenue.com"
  }
}
</script>
<?php endif; ?>
	
<?php if (is_page('privacypolicy')): ?>
<title>プライバシーポリシー｜WATAYA - 京都の通り歩き情報サイト</title>
<meta name="description" content="WATAYAでは、お客様の個人情報を適切に取り扱い、安心してご利用いただけるよう努めています。プライバシーポリシーをご確認ください。">
<meta name="robots" content="noindex, follow">
<meta property="og:type" content="website">
<meta property="og:title" content="プライバシーポリシー｜WATAYA">
<meta property="og:description" content="個人情報保護方針やお問い合わせ時の取り扱いについて記載しています。">
<meta property="og:url" content="https://wataya-avenue.com/privacypolicy/">
<meta property="og:image" content="<?php echo $ogp_image_url; ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="プライバシーポリシー｜WATAYA">
<meta name="twitter:description" content="WATAYAの個人情報保護方針はこちらをご確認ください。">
<link rel="canonical" href="https://wataya-avenue.com/privacypolicy/">
<!-- Schema.org構造化データ -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "プライバシーポリシー",
  "description": "WATAYAでは、お客様の個人情報を適切に取り扱い、安心してご利用いただけるよう努めています。",
  "url": "https://wataya-avenue.com/privacypolicy/",
  "publisher": {
    "@type": "Organization",
    "name": "WATAYA",
    "url": "https://wataya-avenue.com"
  }
}
	</script>
<?php endif; ?>
	
<?php if (is_page('request')): ?>
    <title>通りやバス停の調査依頼｜WATAYA - 京都の通り歩き ご依頼BOX</title>
    <meta name="description" content="京都の通りやバス停に関する情報提供・現地調査・取材のご依頼はこちら。WATAYAが地元目線で丁寧に対応します。">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="index, follow">

    <!-- OGP -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="通りやバス停の調査依頼｜WATAYA - ご依頼BOX">
    <meta property="og:description" content="京都の通りやバス停について知りたいこと、調査してほしい場所があればWATAYAまでご依頼ください。">
    <meta property="og:url" content="https://wataya-avenue.com/request/">
    <meta property="og:image" content="<?php echo $ogp_image_url; ?>">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="通りやバス停の調査依頼｜WATAYA">
    <meta name="twitter:description" content="WATAYAでは、京都の通り・バス停に関する取材・情報調査のご相談を受け付けています。お気軽にご連絡ください。">

    <!-- Canonical -->
    <link rel="canonical" href="https://wataya-avenue.com/request/">

    <!-- 構造化データ（ContactPage） -->
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "ContactPage",
      "name": "通り・バス停の調査依頼フォーム",
      "description": "京都の通りやバス停に関する現地調査・記事リクエスト・取材のご依頼を受け付けています。WATAYA編集部が丁寧に対応します。",
      "url": "https://wataya-avenue.com/request/",
      "publisher": {
        "@type": "Organization",
        "name": "WATAYA",
        "url": "https://wataya-avenue.com"
      }
    }
    </script>
<?php endif; ?>

<?php if (is_page_template('pages/page-bus-stop.php')): ?>
<title>京都のバス停一覧と検索｜WATAYA - 京都通り歩きとバス停ガイド</title>
<meta name="description" content="京都市内の主要なバス停情報をエリアや通りから検索可能。観光や通り歩きに便利な停留所をまとめたローカルガイドです。">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="index, follow">

<!-- OGP -->
<meta property="og:type" content="website">
<meta property="og:title" content="京都のバス停一覧と検索｜WATAYA">
<meta property="og:description" content="京都市のバス停情報を五十音・エリア・通り別で紹介。目的地に近いバス停を見つけて快適に街歩きを。">
<meta property="og:url" content="https://wataya-avenue.com/busstop/">
<meta property="og:image" content="<?php echo $ogp_image_url; ?>">

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="京都のバス停一覧と検索｜WATAYA">
<meta name="twitter:description" content="WATAYAでは通りとバス停から京都を巡るローカルガイドを発信中。観光・日常・乗り換えの参考に。">

<!-- Canonical -->
<link rel="canonical" href="https://wataya-avenue.com/busstop/">

<!-- 構造化データ（WebPage） -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "京都のバス停一覧と検索",
  "description": "京都市内に点在するバス停を一覧化し、エリア・通り・キーワードから検索可能。観光にも日常移動にも役立つバス停ガイドページ。",
  "url": "https://wataya-avenue.com/busstop/",
  "publisher": {
    "@type": "Organization",
    "name": "WATAYA",
    "url": "https://wataya-avenue.com"
  }
}
</script>
<?php endif; ?>
	
<?php if (is_page_template('pages/page-street.php')): ?>
<title>京都の通り一覧と検索｜WATAYA - 京都の通り歩き総合ガイド</title>
<meta name="description" content="京都全体に広がる通りの情報を一覧で紹介。キーワード検索やエリア選択で、お好みの通りや観光ルートを見つけましょう。">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="index, follow">

<!-- OGP -->
<meta property="og:type" content="website">
<meta property="og:title" content="京都の通り一覧と検索｜WATAYA">
<meta property="og:description" content="通り名から京都の魅力を発見。地元民目線で選んだ通り歩きルートや観光スポットが探せます。">
<meta property="og:url" content="https://wataya-avenue.com/street/">
<meta property="og:image" content="<?php echo $ogp_image_url; ?>">

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="京都の通り一覧と検索｜WATAYA">
<meta name="twitter:description" content="WATAYAでは、京都中の通りを通して街を深く知る楽しみ方を提案。観光にも暮らしにも役立つローカルガイド。">

<!-- Canonical -->
<link rel="canonical" href="https://wataya-avenue.com/street/">

<!-- 構造化データ -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebPage",
  "name": "京都の通り一覧と検索",
  "description": "京都中に点在する通りを網羅。検索や五十音順・エリア分類で、目的の通りページ（タグページ）に素早くアクセスできます。",
  "url": "https://wataya-avenue.com/streets/",
  "publisher": {
    "@type": "Organization",
    "name": "WATAYA",
    "url": "https://wataya-avenue.com"
  }
}
</script>
<?php endif; ?>

<?php if (is_front_page()): ?>
	<title>WATAYA - 京都の通り歩き｜140以上の通りとバス停から街を発見しよう</title>
<meta name="description" content="京都の通りとバス停の魅力を伝える散策ガイド。通りの歴史・文化・おすすめスポット、地元ならではの視点で紹介します。">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="index, follow">
<meta property="og:type" content="website">
<meta property="og:title" content="WATAYA - 京都の通り歩き">
<meta property="og:description" content="京都140以上の通りを紹介。地元目線の観光案内とバス停マップで、街の魅力を再発見。">
<meta property="og:url" content="https://wataya-avenue.com/">
<meta property="og:image" content="<?php echo $ogp_image_url; ?>">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="WATAYA - 京都の通り歩き">
<meta name="twitter:description" content="京都の通りとバス停の魅力を伝える散策ガイド。">
<link rel="icon" href="/favicon.ico">
<link rel="canonical" href="https://wataya-avenue.com/">
<html lang="ja">

<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "WebSite",
  "name": "WATAYA - 京都の通り歩き",
  "url": "https://wataya-avenue.com",
  "publisher": {
    "@type": "Organization",
    "name": "WATAYA",
    "url": "https://wataya-avenue.com/about",
    "logo": {
      "@type": "ImageObject",
      "url": "<?php echo $ogp_image_url; ?>"
    }
  },
  "potentialAction": {
    "@type": "SearchAction",
    "target": "https://wataya-avenue.com/search?q={search_term_string}",
    "query-input": "required name=search_term_string"
  }
}
</script>

	<?php endif; ?>
	
<?php if (is_category()): ?>
<?php
  $cat = get_queried_object();
  $category_name = esc_html($cat->name);
  $category_url = esc_url(get_category_link($cat->term_id));
?>
<title><?php echo $category_name; ?>の特集一覧｜WATAYA - 京都の通り歩き</title>
<meta name="description" content="京都の<?php echo $category_name; ?>に関連するスポットやテーマを厳選紹介。地元の目線で歴史や文化、街歩きの魅力をガイドします。">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="index, follow">

<!-- OGP -->
<meta property="og:type" content="website">
<meta property="og:title" content="<?php echo $category_name; ?>の特集一覧｜WATAYA">
<meta property="og:description" content="京都の<?php echo $category_name; ?>を通して街を歩く楽しさを発信。観光にも暮らしにも役立つローカルガイド。">
<meta property="og:url" content="<?php echo $category_url; ?>">
<meta property="og:image" content="<?php echo $ogp_image_url; ?>">

<!-- Twitter -->
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="<?php echo $category_name; ?>の特集一覧｜WATAYA">
<meta name="twitter:description" content="<?php echo $category_name; ?>に関する情報を一覧で紹介。京都の魅力が詰まったローカルガイド。">

<!-- Canonical -->
<link rel="canonical" href="<?php echo $category_url; ?>">

<!-- 構造化データ -->
<script type="application/ld+json">
{
  "@context": "https://schema.org",
  "@type": "CollectionPage",
  "name": "<?php echo $category_name; ?>の特集一覧",
  "description": "京都の<?php echo $category_name; ?>に関連するスポットやテーマを厳選紹介。地元の目線で歴史や文化、街歩きの魅力をガイドします。",
  "url": "<?php echo $category_url; ?>"
}
</script>
<?php endif; ?>

<?php if (get_option('fit_bsAdvanced_header')): ?>
<?php echo get_option('fit_bsAdvanced_header'); ?>
<?php endif; ?>

</head>
<body <?php body_class(); ?> id="top">
<?php
if (get_option('fit_seoHtml_press')){
  ob_start();
}
?>


  <!--l-header-->
  <header class="l-header<?php if (get_option('fit_conHeader_divide') && get_option('fit_conHeader_divide') != 'off' ) : ?> l-header-<?php echo get_option('fit_conHeader_divide');	?><?php endif; ?>">
    <div class="container container-header">
<header class="site-header">
    <div class="container">
            <a href="<?php echo esc_url(home_url('/')); ?>"><div class="site-logo"></div>
            </a>
    </div>
  <!--logo-->
<h1 class="siteTitle">
<a class="siteTitle__link" href="<?php echo home_url() ?>">
<?php
if (get_fit_logo()):
$logo = get_fit_logo();
$image_id = attachment_url_to_postid($logo);
$image = wp_get_attachment_image_src( $image_id, 'full' );
$src = "";
$width = "";
$height = "";
if ( $image ) {
$src = $image[0]; //url
$width = $image[1]; //横幅
$height = $image[2]; //高さ
}
?>
<img class="siteTitle__logo" src="<?php echo $src ?>" alt="<?php bloginfo('name') ?>" width="<?php echo $width ?>" height="<?php echo $height ?>" >
<?php else : ?>
<div class="siteTitle_text">
巡ろう、回ろう、京都。
</div>

<?php endif; ?>
	</a>
</h1>
</header>
      <!--/logo-->

      <?php if(get_option('fit_conHeader_gnavi') && get_option('fit_conHeader_gnavi') != 'off' && has_nav_menu('header_menu')): ?>
				<!--globalNavi-->
				<nav class="globalNavi<?php if(get_option('fit_conHeader_gnavi') != 'on'): ?> <?php echo get_option('fit_conHeader_gnavi'); ?><?php endif ?>">
					<div class="globalNavi__inner">
            <?php wp_nav_menu(array(
              'theme_location' => 'header_menu',
              'items_wrap' => '<ul class="globalNavi__list">%3$s</ul>',
              'container' => false,
              'depth' => 2,
            ));?>
					</div>
				</nav>
				<!--/globalNavi-->
			<?php endif; ?>


			<?php if(get_option('fit_conHeader_subnavi') != 'value2'): ?>
				<!--subNavi-->
				<nav class="subNavi">
	        <?php $opt = get_option('fit_snsFollow'); ?>
	        <?php if (
						!empty(get_option('fit_conHeader_btnText')) && !empty(get_option('fit_conHeader_btnUrl')) ||
						!empty($opt['FBFollowH']) && !empty($opt['FBPage']) ||
						!empty($opt['twitterFollowH']) && !empty($opt['twitterId']) ||
						!empty($opt['instaFollowH']) && !empty($opt['insta']) ||
						!empty($opt['googleFollowH']) && !empty($opt['googleUrl']) ||
						!empty($opt['youtubeFollowH']) && !empty($opt['youtubeUrl']) ||
						!empty($opt['linkedinFollowH']) && !empty($opt['linkedinUrl']) ||
						!empty($opt['pinterestFollowH']) && !empty($opt['pinterestUrl']) ||
						!empty($opt['rssFollowH'])
					):?>
						<ul class="subNavi__list">
							<?php if (!empty(get_option('fit_conHeader_btnText')) && !empty(get_option('fit_conHeader_btnUrl'))):?>
								<li class="subNavi__item"><a class="subNavi__link subNavi__link-pickup" href="<?php echo get_option('fit_conHeader_btnUrl'); ?>"><?php echo get_option('fit_conHeader_btnText'); ?></a></li>
							<?php endif; if (!empty($opt['FBFollowH']) && !empty($opt['FBPage']) ):?>
								<li class="subNavi__item"><a class="subNavi__link icon-facebook2" href="https://www.facebook.com/<?php echo $opt['FBPage']; ?>"></a></li>
							<?php endif; if (!empty($opt['twitterFollowH']) && !empty($opt['twitterId']) ) :?>
								<li class="subNavi__item"><a class="subNavi__link icon-twitter" href="https://twitter.com/<?php echo $opt['twitterId']; ?>"></a></li>
							<?php endif; if (!empty($opt['instaFollowH']) && !empty($opt['insta']) ) :?>
								<li class="subNavi__item"><a class="subNavi__link icon-instagram" href="http://instagram.com/<?php echo $opt['insta']; ?>"></a></li>
							<?php endif; if (!empty($opt['googleFollowH']) && !empty($opt['googleUrl']) ) :?>
								<li class="subNavi__item"><a class="subNavi__link icon-google-plus2" href="https://plus.google.com/<?php echo $opt['googleUrl']; ?>"></a></li>
							<?php endif; if (!empty($opt['youtubeFollowH']) && !empty($opt['youtubeUrl']) ) :?>
								<li class="subNavi__item"><a class="subNavi__link icon-youtube" href="https://www.youtube.com/channel/<?php echo $opt['youtubeUrl']; ?>"></a></li>
							<?php endif; if (!empty($opt['linkedinFollowH']) && !empty($opt['linkedinUrl']) ) :?>
								<li class="subNavi__item"><a class="subNavi__link icon-linkedin" href="http://ca.linkedin.com/in/<?php echo $opt['linkedinUrl']; ?>"></a></li>
							<?php endif; if (!empty($opt['pinterestFollowH']) && !empty($opt['pinterestUrl']) ) :?>
								<li class="subNavi__item"><a class="subNavi__link icon-pinterest" href="https://www.pinterest.jp/<?php echo $opt['pinterestUrl']; ?>"></a></li>
							<?php endif; if (!empty($opt['rssFollowH'])):?>
								<?php if (!empty($opt['rssUrl'])): ?>
									<li class="subNavi__item"><a class="subNavi__link icon-rss" href="<?php echo $opt['rssUrl']; ?>"></a></li>
								<?php else : ?>
									<li class="subNavi__item"><a class="subNavi__link icon-rss" href="<?php bloginfo('rss2_url'); ?>"></a></li>
								<?php endif; ?>
							<?php endif; ?>
						</ul>
					<?php endif; ?>
				</nav>
				<!--/subNavi-->
			<?php endif; ?>


      <?php if(get_option('fit_conHeader_searchPanel_switch') != 'off'): ?>
      <!--searchBtn-->
			<div class="searchBtn<?php if(get_option('fit_conHeader_subnavi') == 'value2'): ?> searchBtn-right<?php endif; ?><?php if(get_option('fit_conHeader_menuPanel_switch') == 'off' || get_option('fit_conHeader_menuPanel_switch') == 'u-none-sp'): ?> searchBtn-zero<?php endif; ?> <?php echo ( get_option( 'fit_conHeader_searchPanel_switch' ) !== 'on' ) ? get_option( 'fit_conHeader_searchPanel_switch' ) : ''; ?>">
        <input class="searchBtn__checkbox" id="searchBtn-checkbox" type="checkbox">
        <label class="searchBtn__link searchBtn__link-text icon-search" for="searchBtn-checkbox"></label>
        <label class="searchBtn__unshown" for="searchBtn-checkbox"></label>

        <div class="searchBtn__content">
          <div class="searchBtn__scroll">
            <label class="searchBtn__close" for="searchBtn-checkbox"><i class="icon-close"></i>CLOSE</label>
            <div class="searchBtn__contentInner">
              <?php fit_search_panel();?>
            </div>
          </div>
        </div>
      </div>
			<!--/searchBtn-->
      <?php endif; ?>


      <?php if(get_option('fit_conHeader_menuPanel_switch') != 'off'): ?>
      <!--menuBtn-->
			<div class="menuBtn<?php if(get_option('fit_conHeader_subnavi') == 'value2' && ( get_option('fit_conHeader_searchPanel_switch') == 'off' || get_option('fit_conHeader_searchPanel_switch') == 'u-none-pc' ) ) : ?> menuBtn-right<?php endif; ?> <?php echo ( get_option( 'fit_conHeader_menuPanel_switch' ) !== 'on' ) ? get_option( 'fit_conHeader_menuPanel_switch' ) : ''; ?>">
        <input class="menuBtn__checkbox" id="menuBtn-checkbox" type="checkbox">
        <label class="menuBtn__link menuBtn__link-text icon-menu" for="menuBtn-checkbox"></label>
        <label class="menuBtn__unshown" for="menuBtn-checkbox"></label>
        <div class="menuBtn__content">
          <div class="menuBtn__scroll">
            <label class="menuBtn__close" for="menuBtn-checkbox"><i class="icon-close"></i>CLOSE</label>
            <div class="menuBtn__contentInner">
							<?php $opt = get_option('fit_snsFollow');
							if (
								!empty(get_option('fit_conHeader_btnText')) && !empty(get_option('fit_conHeader_btnUrl')) ||
								!empty($opt['FBFollowH']) && !empty($opt['FBPage']) ||
								!empty($opt['twitterFollowH']) && !empty($opt['twitterId']) ||
								!empty($opt['instaFollowH']) && !empty($opt['insta']) ||
								!empty($opt['googleFollowH']) && !empty($opt['googleUrl']) ||
								!empty($opt['youtubeFollowH']) && !empty($opt['youtubeUrl']) ||
								!empty($opt['linkedinFollowH']) && !empty($opt['linkedinUrl']) ||
								!empty($opt['pinterestFollowH']) && !empty($opt['pinterestUrl']) ||
								!empty($opt['rssFollowH'])
	            ):?>
								<nav class="menuBtn__navi<?php if(get_option('fit_conHeader_subnavi') != 'value2'): ?> u-none-pc<?php endif; ?>">
	              	<?php if (!empty(get_option('fit_conHeader_btnText')) && !empty(get_option('fit_conHeader_btnUrl'))):?>
	                	<div class="btn btn-center"><a class="btn__link btn__link-normal" href="<?php echo get_option('fit_conHeader_btnUrl'); ?>"><?php echo get_option('fit_conHeader_btnText'); ?></a></div>
									<?php endif; ?>
	                <ul class="menuBtn__naviList">
										<?php if (!empty($opt['FBFollowH']) && !empty($opt['FBPage']) ):?>
											<li class="menuBtn__naviItem"><a class="menuBtn__naviLink icon-facebook" href="https://www.facebook.com/<?php echo $opt['FBPage']; ?>"></a></li>
										<?php endif; if (!empty($opt['twitterFollowH']) && !empty($opt['twitterId']) ) :?>
											<li class="menuBtn__naviItem"><a class="menuBtn__naviLink icon-twitter" href="https://twitter.com/<?php echo $opt['twitterId']; ?>"></a></li>
										<?php endif; if (!empty($opt['instaFollowH']) && !empty($opt['insta']) ) :?>
											<li class="menuBtn__naviItem"><a class="menuBtn__naviLink icon-instagram" href="http://instagram.com/<?php echo $opt['insta']; ?>"></a></li>
										<?php endif; if (!empty($opt['googleFollowH']) && !empty($opt['googleUrl']) ) :?>
											<li class="menuBtn__naviItem"><a class="menuBtn__naviLink icon-google-plus" href="https://plus.google.com/<?php echo $opt['googleUrl']; ?>"></a></li>
										<?php endif; if (!empty($opt['youtubeFollowH']) && !empty($opt['youtubeUrl']) ) :?>
											<li class="menuBtn__naviItem"><a class="menuBtn__naviLink icon-youtube" href="https://www.youtube.com/channel/<?php echo $opt['youtubeUrl']; ?>"></a></li>
										<?php endif; if (!empty($opt['linkedinFollowH']) && !empty($opt['linkedinUrl']) ) :?>
											<li class="menuBtn__naviItem"><a class="menuBtn__naviLink icon-linkedin" href="http://ca.linkedin.com/in/<?php echo $opt['linkedinUrl']; ?>"></a></li>
										<?php endif; if (!empty($opt['pinterestFollowH']) && !empty($opt['pinterestUrl']) ) :?>
											<li class="menuBtn__naviItem"><a class="menuBtn__naviLink icon-pinterest" href="https://www.pinterest.jp/<?php echo $opt['pinterestUrl']; ?>"></a></li>
										<?php endif; if (!empty($opt['rssFollowH'])):?>
											<?php if (!empty($opt['rssUrl'])): ?>
												<li class="menuBtn__naviItem"><a class="menuBtn__naviLink icon-rss" href="<?php echo $opt['rssUrl']; ?>"></a></li>
											<?php else : ?>
												<li class="menuBtn__naviItem"><a class="menuBtn__naviLink icon-rss" href="<?php bloginfo('rss2_url'); ?>"></a></li>
											<?php endif; ?>
										<?php endif; ?>
	                </ul>
								</nav>
	              <?php endif; ?>
								<?php if ( has_nav_menu('menuPanel_menu') && is_mobile() ) ://メニューセット有
									wp_nav_menu(array(
										'theme_location' => 'menuPanel_menu',
										'items_wrap' => '<aside class="widget widget_nav_menu u-none-pc"><ul class="menu">%3$s</ul></aside>',
										'container' => false,
										'depth' => 3,
									));
								?>
							<?php endif; ?>
							<?php if ( is_active_sidebar( 'menu_panel' ) ) : ?>
								<?php dynamic_sidebar( 'menu_panel' ); ?>
							<?php endif; ?>
            </div>
          </div>
        </div>
			</div>
			<!--/menuBtn-->
      <?php endif; ?>

    </div>
  </header>
  <!--/l-header-->


  <!--l-headerBottom-->
  <div class="l-headerBottom">

    <?php if(get_option('fit_conHeadBottom_switchSearch') == 'on'): ?>
			<!--searchHead-->
			<div class="searchHead">

				<div class="container container-searchHead">
					<?php if(get_option('fit_conHeadBottom_keyword') == 'on'): ?>
						<div class="searchHead__keyword<?php if(get_option('fit_conHeadBottom_keywordSp')): ?> u-none-sp<?php endif; ?>">
							<span class="searchHead__title">
								<?php if(get_option('fit_conHeadBottom_keywordTitle')): ?>
									<?php echo get_option('fit_conHeadBottom_keywordTitle') ?>
								<?php else : ?>
									注目キーワード
								<?php endif; ?>
							</span>
							<?php if(get_option('fit_bsSearch_pickup1') || get_option('fit_bsSearch_pickup2') || get_option('fit_bsSearch_pickup3') || get_option('fit_bsSearch_pickup4') || get_option('fit_bsSearch_pickup5')): ?>
								<ol class="searchHead__keywordList">
									<?php if(get_option('fit_bsSearch_pickup1')): ?>
										<li class="searchHead__keywordItem"><a href="<?php echo esc_url(home_url()); ?>?s=<?php echo get_option('fit_bsSearch_pickup1'); ?>"><?php echo get_option('fit_bsSearch_pickup1'); ?></a></li>
									<?php endif; ?>
									<?php if(get_option('fit_bsSearch_pickup2')): ?>
										<li class="searchHead__keywordItem"><a href="<?php echo esc_url(home_url()); ?>?s=<?php echo get_option('fit_bsSearch_pickup2'); ?>"><?php echo get_option('fit_bsSearch_pickup2'); ?></a></li>
									<?php endif; ?>
									<?php if(get_option('fit_bsSearch_pickup3')): ?>
										<li class="searchHead__keywordItem"><a href="<?php echo esc_url(home_url()); ?>?s=<?php echo get_option('fit_bsSearch_pickup3'); ?>"><?php echo get_option('fit_bsSearch_pickup3'); ?></a></li>
									<?php endif; ?>
									<?php if(get_option('fit_bsSearch_pickup4')): ?>
										<li class="searchHead__keywordItem"><a href="<?php echo esc_url(home_url()); ?>?s=<?php echo get_option('fit_bsSearch_pickup4'); ?>"><?php echo get_option('fit_bsSearch_pickup4'); ?></a></li>
									<?php endif; ?>
									<?php if(get_option('fit_bsSearch_pickup5')): ?>
										<li class="searchHead__keywordItem"><a href="<?php echo esc_url(home_url()); ?>?s=<?php echo get_option('fit_bsSearch_pickup5'); ?>"><?php echo get_option('fit_bsSearch_pickup5'); ?></a></li>
									<?php endif; ?>
								</ol>
							<?php endif; ?>
						</div>
					<?php endif; ?>
					
					<div class="searchHead__search <?php if(get_option('fit_conHeadBottom_keyword') != 'on'): ?>searchHead__search-100<?php endif; ?>">
						<div class="header-below">
                <a href="https://www.instagram.com/wataya97/" ><img class="ad-insta" src="<?php echo esc_url(get_stylesheet_directory_uri())?>/images/icon_insta.png" /></a>
	</div>
						<form class="searchHead__form" method="get" target="_top" action="<?php echo home_url( '/' ); ?>">
	            <input class="searchHead__input" type="text" maxlength="50" name="s" placeholder="キーワードを入力" value="<?php if( get_search_query() ){ echo get_search_query();} ?>">
	            <button class="searchHead__submit icon-search" type="submit" value="search"></button>
	          </form>
					</div>
				</div>
			</div>
			<!--/searchHead-->
    <?php endif; ?>

		<?php if(get_option('fit_conHeadBottom_switch') == 'on'): ?>
	    <div class="wider">
	      <!--infoHead-->
	      <div class="infoHead">
	        <?php if(get_option('fit_conHeadBottom_url')): ?><a class="infoHead__text" href="<?php echo get_option('fit_conHeadBottom_url') ?>"><?php else:?><span class="infoHead__text"><?php endif; ?>
	          <?php if(get_option('fit_conHeadBottom_contents')): ?><?php echo get_option('fit_conHeadBottom_contents') ?><?php endif; ?>
	        <?php if(get_option('fit_conHeadBottom_url')): ?></a><?php else:?></span><?php endif; ?>
	      </div>
	      <!--/infoHead-->
	    </div>
	  <?php endif; ?>

	  <?php if(!is_front_page() && !is_singular()): ?>
	    <div class="wider">
				<!--breadcrum-->
	      <?php fit_breadcrumb(); ?>
				<!--/breadcrum-->
	    </div>
	  <?php endif; ?>

  </div>

  <!--l-headerBottom-->
