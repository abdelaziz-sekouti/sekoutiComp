<?php
/**
 * Template Name: Contact Page
 *
 * @package SekoutiFoundation
 */

get_header();
?>

<main id="primary" class="site-main container py-lg">

    <div style="max-width: 800px; margin: 0 auto;">
        <header class="page-header text-center" style="margin-bottom: var(--spacing-lg);">
            <h1>
                <?php the_title(); ?>
            </h1>
            <p>We're here to help. Reach out to our team via the form below.</p>
        </header>

        <div class="contact-content">
            <?php
            // The content will typically contain the [google_form_wrapper] shortcode
            if (have_posts()):
                while (have_posts()):
                    the_post();
                    the_content();
                endwhile;
            endif;
            ?>
        </div>

        <div class="contact-details bg-alt"
            style="margin-top: var(--spacing-lg); padding: var(--spacing-md); border-radius: var(--border-radius); text-align: center;">
            <h3>Direct Contact</h3>
            <p><strong>Email:</strong> contact@sekouticomp.com.au</p>
            <p><strong>Location:</strong> Sydney, Australia</p>
        </div>
    </div>

</main>

<?php
get_footer();
