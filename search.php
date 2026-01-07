<?php
/**
 * The template for displaying search results pages
 *
 * @package SekoutiFoundation
 */

get_header();
?>

<main id="primary" class="site-main container py-lg">

    <?php if (have_posts()): ?>

        <header class="page-header" style="margin-bottom: var(--spacing-lg);">
            <h1 class="page-title">
                <?php
                /* translators: %s: search query. */
                printf(esc_html__('Search Results for: %s', 'sekouti-foundation'), '<span>' . get_search_query() . '</span>');
                ?>
            </h1>
        </header>

        <div class="search-results-list">
            <?php
            while (have_posts()):
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="margin-bottom: var(--spacing-md);
            padding-bottom: var(--spacing-md); border-bottom: 1px solid var(--color-border);">
                    <header class="entry-header">
                        <?php the_title('<h2 class="entry-title" style="font-size: 1.25rem;"><a href="' . esc_url(get_permalink()) . '">', '</a></h2>'); ?>

                        <?php if ('post' === get_post_type()): ?>
                            <div class="entry-meta" style="font-size: 0.875rem; color: var(--color-text-muted);">
                                <?php echo get_the_date(); ?>
                            </div>
                        <?php endif; ?>
                    </header>

                    <div class="entry-summary">
                        <?php the_excerpt(); ?>
                    </div>
                </article>
                <?php
            endwhile;
            ?>
        </div>

        <div class="pagination" style="margin-top: var(--spacing-lg);">
            <?php the_posts_pagination(); ?>
        </div>

    <?php else: ?>
        <section class="no-results not-found text-center">
            <header class="page-header">
                <h1 class="page-title">Nothing Found</h1>
            </header>
            <div class="page-content">
                <p>Sorry, but nothing matched your search terms. Please try again with some different keywords.</p>
                <div style="max-width: 400px; margin: 0 auto var(--spacing-lg);">
                    <?php get_search_form(); ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

</main>

<?php
get_footer();
