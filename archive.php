<?php
/**
 * The template for displaying archive pages
 *
 * @package SekoutiFoundation
 */

get_header();
?>

<main id="primary" class="site-main container py-lg">

    <?php if (have_posts()): ?>

        <header class="page-header" style="margin-bottom: var(--spacing-lg);">
            <?php
            the_archive_title('<h1 class="page-title">', '</h1>');
            the_archive_description('<div class="archive-description">', '</div>');
            ?>
        </header>

        <div class="archive-posts-grid"
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: var(--spacing-md);">
            <?php
            while (have_posts()):
                the_post();
                ?>
                <article id="post-<?php the_ID(); ?>" <?php post_class('bg-alt'); ?> style="padding: var(--spacing-md);
            border-radius: var(--border-radius); border: 1px solid var(--color-border);">
                    <header class="entry-header">
                        <?php the_title('<h2 class="entry-title" style="font-size: 1.5rem;"><a href="' . esc_url(get_permalink()) . '">', '</a></h2>'); ?>
                        <div class="entry-meta"
                            style="font-size: 0.875rem; color: var(--color-text-muted); margin-bottom: var(--spacing-sm);">
                            <?php echo get_the_date(); ?>
                        </div>
                    </header>

                    <?php if (has_post_thumbnail()): ?>
                        <div class="post-thumbnail" style="margin-bottom: var(--spacing-sm);">
                            <a href="<?php the_permalink(); ?>">
                                <?php the_post_thumbnail('medium', array('style' => 'border-top-left-radius: var(--border-radius); border-top-right-radius: var(--border-radius);')); ?>
                            </a>
                        </div>
                    <?php endif; ?>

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
        <p>No content found.</p>
    <?php endif; ?>

</main>

<?php
get_footer();
