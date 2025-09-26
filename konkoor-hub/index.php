<?php
/**
 * The main template file
 *
 * @package Konkoor_Hub
 */

get_header(); ?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">

        <section class="homepage-search">
            <h2><?php esc_html_e( 'Search for Study Materials', 'konkoor-hub' ); ?></h2>
            <?php get_search_form(); ?>
        </section>

        <section class="featured-posts">
            <h2><?php esc_html_e( 'Featured Study Guides', 'konkoor-hub' ); ?></h2>
            <?php
            $featured_args = array(
                'post_type'      => 'post',
                'posts_per_page' => 5,
                'tag'            => 'featured', // Use 'featured' tag for featured posts
            );
            $featured_query = new WP_Query( $featured_args );

            if ( $featured_query->have_posts() ) :
                while ( $featured_query->have_posts() ) :
                    $featured_query->the_post();
                    get_template_part( 'template-parts/content', 'featured' );
                endwhile;
                wp_reset_postdata();
            else :
                echo '<p>' . esc_html__( 'No featured posts found.', 'konkoor-hub' ) . '</p>';
            endif;
            ?>
        </section>

        <section class="subject-categories">
            <h2><?php esc_html_e( 'Browse by Subject', 'konkoor-hub' ); ?></h2>
            <ul>
                <?php
                wp_list_categories(
                    array(
                        'title_li' => '',
                        'orderby'  => 'name',
                        'show_count' => true,
                    )
                );
                ?>
            </ul>
        </section>

        <section class="latest-posts">
            <h2><?php esc_html_e( 'Latest Uploads', 'konkoor-hub' ); ?></h2>
            <?php
            if ( have_posts() ) :
                while ( have_posts() ) :
                    the_post();
                    get_template_part( 'template-parts/content', get_post_format() );
                endwhile;
                the_posts_navigation();
            else :
                get_template_part( 'template-parts/content', 'none' );
            endif;
            ?>
        </section>

        <section class="latest-comments">
            <h2><?php esc_html_e( 'Recent Community Comments', 'konkoor-hub' ); ?></h2>
            <ul>
                <?php
                $comments = get_comments(
                    array(
						'number' => 5,
						'status' => 'approve',
						'post_status' => 'publish',
                    )
                );
                if ( $comments ) {
                    foreach ( (array) $comments as $comment ) {
                        echo '<li>';
                        echo '<a href="' . esc_url( get_comment_link( $comment ) ) . '">';
                        // translators: 1: comment author, 2: post title
                        printf(
                            esc_html__( '%1$s on %2$s', 'konkoor-hub' ),
                            '<strong>' . get_comment_author() . '</strong>',
                            '&ldquo;' . get_the_title( $comment->comment_post_ID ) . '&rdquo;'
                        );
                        echo '</a>';
                        echo '</li>';
                    }
                } else {
                    echo '<li>' . esc_html__( 'No comments yet.', 'konkoor-hub' ) . '</li>';
                }
                ?>
            </ul>
        </section>

    </main><!-- #main -->
</div><!-- #primary -->

<?php get_sidebar(); ?>
<?php get_footer(); ?>