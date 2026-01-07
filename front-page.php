<?php
/**
 * The template for displaying the front page
 *
 * @package SekoutiFoundation
 */

get_header();
?>

<main id="primary" class="site-main">

    <!-- Hero Section -->
    <section class="hero"
        style="background: url('<?php echo get_template_directory_uri(); ?>/assets/images/hero-banner.png'); background-size: cover; background-position: center; padding: var(--spacing-xl) 0; position: relative; overflow: hidden;">
        <div class="hero-overlay"
            style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(180deg, rgba(0,0,0,0.4) 0%, rgba(0,0,0,0.6) 100%); z-index: 1;">
        </div>
        <div class="container" style="position: relative; z-index: 2;">
            <div class="hero-content" style="max-width: 850px; margin: 0 auto; text-align: center;">
                <h1
                    style="color: #ffffff; font-size: clamp(2.5rem, 5vw, 4.5rem); line-height: 1.1; margin-bottom: var(--spacing-md); letter-spacing: -1.5px; text-shadow: 0 2px 4px rgba(0,0,0,0.3);">
                    Next-Gen Reliability in <br><span style="color: var(--color-secondary);">AV Healthcare</span>
                </h1>
                <p
                    style="font-size: 1.35rem; margin-bottom: var(--spacing-lg); color: rgba(255,255,255,0.95); line-height: 1.6; max-width: 720px; margin-left: auto; margin-right: auto; text-shadow: 0 1px 2px rgba(0,0,0,0.2);">
                    Providing high-performance medical supplies and premium staffing solutions tailored for the evolving
                    Australian healthcare landscape.
                </p>
                <div class="cta-buttons"
                    style="display: flex; gap: var(--spacing-md); justify-content: center; flex-wrap: wrap;">
                    <a href="<?php echo esc_url(home_url('/medical-supplies')); ?>" class="btn btn-primary-premium">
                        Medical Supplies
                    </a>
                    <a href="<?php echo esc_url(home_url('/healthcare-staffing')); ?>" class="btn btn-outline-premium">
                        Healthcare Staffing
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Trust Signals -->
    <section class="trust-signals"
        style="background-color: var(--color-primary-dark); color: white; padding: var(--spacing-md) 0; box-shadow: inset 0 2px 4px rgba(0,0,0,0.1);">
        <div class="container"
            style="display: flex; justify-content: space-around; flex-wrap: wrap; gap: var(--spacing-md); text-align: center;">
            <div class="signal" style="display: flex; align-items: center; gap: 12px;">
                <span style="font-size: 1.75rem;">🇦🇺</span>
                <div style="text-align: left;">
                    <strong
                        style="display: block; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1.5px; opacity: 0.8;">Origin</strong>
                    <span style="font-family: var(--font-heading); font-weight: 600;">Australian Owned</span>
                </div>
            </div>
            <div class="signal" style="display: flex; align-items: center; gap: 12px;">
                <span style="font-size: 1.75rem;">🛡️</span>
                <div style="text-align: left;">
                    <strong
                        style="display: block; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1.5px; opacity: 0.8;">Security</strong>
                    <span style="font-family: var(--font-heading); font-weight: 600;">TGA Compliant</span>
                </div>
            </div>
            <div class="signal" style="display: flex; align-items: center; gap: 12px;">
                <span style="font-size: 1.75rem;">⚡</span>
                <div style="text-align: left;">
                    <strong
                        style="display: block; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1.5px; opacity: 0.8;">Speed</strong>
                    <span style="font-family: var(--font-heading); font-weight: 600;">Reliable Logistics</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Content Area -->
    <div class="container py-lg">
        <?php
        if (have_posts()):
            while (have_posts()):
                the_post();
                the_content();
            endwhile;
        endif;
        ?>
    </div>

</main><!-- #main -->

<?php
get_footer();
