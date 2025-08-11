<?php
/*
 * Template Name: 全ての投稿
 */
get_header(); ?>

<div class="l-wrapper">
    <?php
    //フレーム設定
    $frame = '';
    if (get_option('fit_conMain_frame') && get_option('fit_conMain_frame') != 'off' ){$frame = ' '.get_option('fit_conMain_frame');}

    //ページ横幅のオプション設定
    $width_archive = '';
    if (get_option('fit_archiveLayout_width') && get_option('fit_archiveLayout_width') != 'off'){$width_archive = get_option('fit_archiveLayout_width'); }

    //レイアウト設定
    $layout = '';
    if ( get_option('fit_archiveLayout_column') == '1' ){$layout = ' l-main-wide'.$width_archive;}
    if ( get_option('fit_archiveLayout_column') != '1' && get_option('fit_archiveLayout_side') == 'left'  ){$layout = ' l-main-right';}
    ?>
    <main class="l-main<?php echo $frame.$layout; ?>">
        <div class="dividerBottom">
            <div class="archiveHead">
                <div class="archiveHead__contents">
                    <h1 class="heading heading-primary">全ての記事</h1>
                </div>
            </div>
        </div>

        <div class="dividerBottom">
            <?php
            $args = array(
                'post_type'      => 'post',
                'posts_per_page' => -1,  // 全ての投稿を表示
                'orderby'        => 'date',
                'order'          => 'DESC'
            );

            $all_posts = new WP_Query($args);
            
            if ($all_posts->have_posts()) : ?>
                <div class="archive">
                    <?php 
                    $count = 1;
                    while ($all_posts->have_posts()) : $all_posts->the_post(); 
                        get_template_part('loop');
                        
                        if(get_option('fit_adInfeed_first')){
                            if(!is_paged()){
                                $number1 = '1';
                                if(get_option('fit_adInfeed_number')){$number1 = get_option('fit_adInfeed_number');}
                                if($count == $number1){ echo fit_infeed(); }

                                $number2 = '';
                                if(get_option('fit_adInfeed_number2')){$number2 = get_option('fit_adInfeed_number2');}
                                if($count == $number2){ echo fit_infeed();}
                            }
                        }else{
                            $number1 = '1';
                            if(get_option('fit_adInfeed_number')){$number1 = get_option('fit_adInfeed_number');}
                            if($count == $number1){ echo fit_infeed(); }

                            $number2 = '';
                            if(get_option('fit_adInfeed_number2')){$number2 = get_option('fit_adInfeed_number2');}
                            if($count == $number2){ echo fit_infeed();}
                        }
                        $count = $count + 1;
                    endwhile; 
                    ?>
                </div>
                <?php wp_reset_postdata(); ?>
            <?php else : ?>
                <div class="archive">
                    <div class="archive__item archive__item-none">
                        <p class="phrase phrase-primary">投稿が1件も見つかりませんでした。</p>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <?php if ( get_option('fit_archiveLayout_column') != '1' ):?>
        <?php get_sidebar(); ?>
    <?php endif; ?>
</div>

<?php get_footer(); ?>
