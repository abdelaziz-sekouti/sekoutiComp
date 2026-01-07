<?php
/**
 * The template for displaying all pages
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
            </header>

            <div class="entry-content">
                <?php
                the_content();
                ?>
            </div>
        </article>
        <?php

    endwhile; // End of the loop.
    ?>

</main><!-- #main -->

<?php
get_footer();
