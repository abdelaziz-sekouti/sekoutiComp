<?php
/**
 * Template Name: Services Page
 *
 * @package SekoutiFoundation
 */

get_header();
?>

<main id="primary" class="site-main">

    <header class="page-header container py-lg text-center">
        <h1>
            <?php the_title(); ?>
        </h1>
        <p class="lead">Comprehensive solutions for the healthcare industry.</p>
    </header>

    <div class="container" style="padding-bottom: var(--spacing-xl);">
        <div
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: var(--spacing-lg);">

            <!-- Medical Supplies -->
            <div class="service-card"
                style="border: 1px solid var(--color-border); padding: var(--spacing-md); border-radius: var(--border-radius);">
                <h2 style="color: var(--color-primary);">Medical Supplies</h2>
                <p>High-quality, TGA-approved medical consumables and equipment for hospitals and clinics.</p>
                <ul style="padding-left: 20px; margin-bottom: var(--spacing-md);">
                    <li>PPE & Consumables</li>
                    <li>Diagnostic Equipment</li>
                    <li>Patient Care Essentials</li>
                </ul>
                <a href="#enquire-supplies" class="btn">Enquire Now</a>
            </div>

            <!-- Healthcare Staffing -->
            <div class="service-card"
                style="border: 1px solid var(--color-border); padding: var(--spacing-md); border-radius: var(--border-radius); background-color: var(--color-bg-alt);">
                <h2 style="color: var(--color-secondary);">Healthcare Staffing</h2>
                <p>Connecting talented professionals with leading healthcare providers.</p>
                <ul style="padding-left: 20px; margin-bottom: var(--spacing-md);">
                    <li>Nursing Staff</li>
                    <li>Allied Health Professionals</li>
                    <li>Locum Doctors</li>
                </ul>
                <a href="#register-staff" class="btn btn-outline">Find Talent</a>
            </div>

        </div>
    </div>

    <div class="container">
        <?php
        if (have_posts()):
            while (have_posts()):
                the_post();
                the_content();
            endwhile;
        endif;
        ?>
    </div>

</main>

<?php
get_footer();
