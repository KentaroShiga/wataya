<?php
// 記事のアクセス数をカウントする関数
function set_post_views( $post_id ) {
    $count_key = 'post_views_count';
    $count = get_post_meta( $post_id, $count_key, true );
    if ( $count == '' ) {
        $count = 0;
        delete_post_meta( $post_id, $count_key );
        add_post_meta( $post_id, $count_key, '0' );
    } else {
        $count++;
        update_post_meta( $post_id, $count_key, $count );
    }
}

// 記事ページでのみアクセス数をカウント
function track_post_views( $post_id ) {
    if ( !is_single() ) return;
    if ( empty ( $post_id) ) {
        global $post;
        $post_id = $post->ID;
    }
    set_post_views( $post_id );
}
add_action( 'wp_head', 'track_post_views' );

// アクセス数を表示する関数
function get_post_views( $post_id ){
    $count_key = 'post_views_count';
    $count = get_post_meta( $post_id, $count_key, true );
    if ( $count == '' ) {
        delete_post_meta( $post_id, $count_key );
        add_post_meta( $post_id, $count_key, '0' );
        return "0 View";
    }
    return $count . ' View';
}

// 人気記事ランキングを表示する関数
function popular_posts_by_views( $num = 5 ) {
    $args = array(
        'post_type' => 'post',
        'posts_per_page' => $num,
        'meta_key' => 'post_views_count',
        'orderby' => 'meta_value_num',
        'order' => 'DESC'
    );
    $popular_posts = new WP_Query( $args );

    if ( $popular_posts->have_posts() ) : ?>
        <div class="popular-posts">
			<div class="popular-posts-texts">
            <div class="popular-posts-title">人気記事ランキング </div>
				<div class="popular-posts-ranking">
				RANKING
				</div>
			</div>
            <ul>
                <?php while ( $popular_posts->have_posts() ) : $popular_posts->the_post(); ?>
                    <li class="popular-posts-item">
                        <a href="<?php the_permalink(); ?>">
                            <div class="popular-posts-image">
                                <?php if ( has_post_thumbnail() ) : ?>
                                    <img src="<?php the_post_thumbnail_url('thumbnail'); ?>" alt="<?php the_title_attribute(); ?>">
                                <?php endif; ?>
                            </div>
                            <div class="popular-posts-content">
                                <time class="popular-posts-date"><?php the_time('Y-m-d'); ?></time>
                                <h3 class="popular-posts-text"><?php the_title(); ?></h3>
                                <span class="post-views"><?php echo get_post_views(get_the_ID()); ?></span>
                            </div>
                        </a>
                    </li>
                <?php endwhile; ?>
            </ul>
        </div>
        <?php wp_reset_postdata(); ?>
    <?php endif;
}

// ウィジェットとして登録
add_action( 'widgets_init', function(){
    register_widget( 'Popular_Posts_Views_Widget' );
});

class Popular_Posts_Views_Widget extends WP_Widget {

    function __construct() {
        parent::__construct(
            'popular_posts_views_widget', // Base ID
            __( '人気記事（アクセス数）', 'textdomain' ), // Name
            array( 'description' => __( 'アクセス数による人気記事を表示します', 'textdomain' ), ) // Args
        );
    }

    public function widget( $args, $instance ) {
        echo $args['before_widget'];
        if ( ! empty( $instance['title'] ) ) {
            echo $args['before_title'] . apply_filters( 'widget_title', $instance['title'] ) . $args['after_title'];
        }
        popular_posts_by_views(5); // 表示する記事数
        echo $args['after_widget'];
    }

    public function form( $instance ) {
        $title = ! empty( $instance['title'] ) ? $instance['title'] : __( '人気記事', 'textdomain' );
        ?>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php _e( 'タイトル:', 'textdomain' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>
        <?php
    }

    public function update( $new_instance, $old_instance ) {
        $instance = array();
        $instance['title'] = ( ! empty( $new_instance['title'] ) ) ? sanitize_text_field( $new_instance['title'] ) : '';
        return $instance;
    }
}

// WATAYAについてウィジェット
class About_Wataya_Widget extends WP_Widget {

    function __construct() {
        parent::__construct(
            'about_wataya_widget', // Base ID
            __( 'WATAYAについて', 'textdomain' ), // Name
            array( 'description' => __( 'WATAYAについての情報を表示します', 'textdomain' ), ) // Args
        );
    }

    public function widget( $args, $instance ) {
        echo $args['before_widget'];
        if ( ! empty( $instance['title'] ) ) {
            echo $args['before_title'] . apply_filters( 'widget_title', $instance['title'] ) . $args['after_title'];
        }
        ?>
        <div class="about-wataya-sidebar">
            <div class="about-wataya-sidebar-content">
                <div class="site-logo"></div>
                <div class="about-wataya-sidebar-text">
                    京都を旅する際はWATAYA。<br/>京都市内を散策する際の観光スポットなどを通りごとに紹介していきます。また、バスの乗り降りも皆さんが簡単にできるように細かく紹介していきます。
                </div>
            </div>

            <div class="about-wataya-sidebar-line">
                <div class="about-wataya-sidebar-line-inner"></div>
                <div class="about-wataya-sidebar-line-white"></div>
            </div>

            <div class="about-wataya-sidebar-footer">
                <div class="about-wataya-sidebar-footer-text">
					<div class="impression-text">
						公式アカウントをチェック
					</div>
				</div>
                <a href="https://www.instagram.com/wataya97/" ><img class="ad-insta" src="<?php echo esc_url(get_stylesheet_directory_uri())?>/images/icon_insta.png" /></a>
            </div>
        </div>
        <?php
        echo $args['after_widget'];
    }

    public function form( $instance ) {
        $title = ! empty( $instance['title'] ) ? $instance['title'] : __( 'WATAYAについて', 'textdomain' );
        ?>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php _e( 'タイトル:', 'textdomain' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>
        <?php
    }

    public function update( $new_instance, $old_instance ) {
        $instance = array();
        $instance['title'] = ( ! empty( $new_instance['title'] ) ) ? sanitize_text_field( $new_instance['title'] ) : '';
        return $instance;
    }
}

// ウィジェットを登録
add_action( 'widgets_init', function(){
    register_widget( 'About_Wataya_Widget' );
});

// タグとカテゴリーをまとめて表示する関数
function display_tags_and_categories_combined() {
    ?>
    <div class="tags-and-categories">
        <div class="tags-and-categories-title">タグ・カテゴリー 
		<div class="popular-posts-ranking">
			CATEGORY
			</div></div>
        <ul class="tags-categories-list">
            <?php
            $tags = get_tags();
            $categories = get_categories();
            $terms = array_merge( $tags, $categories );

            if ( $terms ) {
                foreach ( $terms as $term ) {
                    $link = ( $term instanceof WP_Term && $term->taxonomy === 'post_tag' ) ? get_tag_link( $term->term_id ) : get_category_link( $term->term_id );
                    echo '<li class="tag-category-item"><a href="' . $link . '"><span class="term-name">' . $term->name . '</span> (' . $term->count . ')</a></li>';
                }
            } else {
                echo '<li class="tag-category-item">タグとカテゴリーがありません</li>';
            }
            ?>
        </ul>
    </div>
    <?php
}

// ウィジェットとして登録
add_action( 'widgets_init', function(){
    register_widget( 'Tags_And_Categories_Combined_Widget' );
});

class Tags_And_Categories_Combined_Widget extends WP_Widget {

    function __construct() {
        parent::__construct(
            'tags_and_categories_combined_widget', // Base ID
            __( 'タグとカテゴリー一覧（結合）', 'textdomain' ), // Name
            array( 'description' => __( 'タグとカテゴリーの一覧をまとめて表示します', 'textdomain' ), ) // Args
        );
    }

    public function widget( $args, $instance ) {
        echo $args['before_widget'];
        if ( ! empty( $instance['title'] ) ) {
            echo $args['before_title'] . apply_filters( 'widget_title', $instance['title'] ) . $args['after_title'];
        }
        display_tags_and_categories_combined();
        echo $args['after_widget'];
    }

    public function form( $instance ) {
        $title = ! empty( $instance['title'] ) ? $instance['title'] : __( 'タグとカテゴリー', 'textdomain' );
        ?>
        <p>
            <label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>"><?php _e( 'タイトル:', 'textdomain' ); ?></label>
            <input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $title ); ?>">
        </p>
        <?php
    }

    public function update( $new_instance, $old_instance ) {
        $instance = array();
        $instance['title'] = ( ! empty( $new_instance['title'] ) ) ? sanitize_text_field( $new_instance['title'] ) : '';
        return $instance;
    }
}
