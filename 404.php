<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @package SekoutiFoundation
 */

get_header();
?>

<main id="primary" class="site-main container py-xl text-center">

    <section class="error-404 not-found">
        <header class="page-header">
            <h1 class="page-title" style="font-size: 4rem; color: var(--color-primary);">404</h1>
            <p style="font-size: 1.5rem; margin-bottom: var(--spacing-lg);">Oops! That page can't be found.</p>
        </header>

        <div class="page-content">
            <p>It looks like nothing was found at this location. Maybe try a search?</p>
            <div style="max-width: 400px; margin: 0 auto var(--spacing-lg);">
                <?php get_search_form(); ?>
            </div>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="btn">Return Home</a>
        </div>
    </section>

</main>

<?php
get_footer();
