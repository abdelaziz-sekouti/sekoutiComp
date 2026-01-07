<?php
/**
 * The template for displaying all single posts
 *
 * @package SekoutiFoundation
 */

get_header();
?>

<main id="primary" class="site-main container py-lg">

    <?php
    while (have_posts()):
        the_post();
        ?>
        <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
            <header class="entry-header" style="margin-bottom: var(--spacing-md);">
                <?php the_title('<h1 class="entry-title">', '</h1>'); ?>

                <div class="entry-meta"
                    style="color: var(--color-text-muted); font-size: 0.875rem; margin-bottom: var(--spacing-sm);">
                    <span class="posted-on">
                        <?php echo get_the_date(); ?>
                    </span>
                    <?php if (has_category()): ?>
                        <span class="cat-links"> in
                            <?php the_category(', '); ?>
                        </span>
                    <?php endif; ?>
                </div>
            </header>

            <?php if (has_post_thumbnail()): ?>
                <div class="post-thumbnail" style="margin-bottom: var(--spacing-md);">
                    <?php the_post_thumbnail('large', array('style' => 'border-radius: var(--border-radius);')); ?>
                </div>
            <?php endif; ?>

            <div class="entry-content">
                <?php
                the_content();
                ?>
            </div>

            <footer class="entry-footer"
                style="margin-top: var(--spacing-lg); padding-top: var(--spacing-sm); border-top: 1px solid var(--color-border);">
                <?php the_tags('<span class="tags-links">Tags: ', ', ', '</span>'); ?>
            </footer>
        </article>

        <nav class="navigation post-navigation"
            style="margin-top: var(--spacing-lg); display: flex; justify-content: space-between;">
            <div class="nav-previous">
                <?php previous_post_link('%link', '&larr; %title'); ?>
            </div>
            <div class="nav-next">
                <?php next_post_link('%link', '%title &rarr;'); ?>
            </div>
        </nav>

    <?php endwhile; // End of the loop. ?>

</main>

<?php
get_footer();
