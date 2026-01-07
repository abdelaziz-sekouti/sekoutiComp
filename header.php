<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>

    <div id="page" class="site">
        <a class="skip-link screen-reader-text" href="#primary">
            <?php esc_html_e('Skip to content', 'sekouti-foundation'); ?>
        </a>

        <header id="masthead" class="site-header">
            <div class="container"
                style="display: flex; justify-content: space-between; align-items: center; padding-top: var(--spacing-sm); padding-bottom: var(--spacing-sm);">
                <div class="site-branding">
                    <?php
                    if (has_custom_logo()):
                        the_custom_logo();
                    else:
                        if (is_front_page() && is_home()):
                            ?>
                            <h1 class="site-title"><a href="<?php echo esc_url(home_url('/')); ?>" rel="home">SekoutiComp</a>
                            </h1>
                            <?php
                        else:
                            ?>
                            <p class="site-title" style="font-size: 1.5rem; font-weight: 700; margin: 0;"><a
                                    href="<?php echo esc_url(home_url('/')); ?>" rel="home">SekoutiComp</a></p>
                            <?php
                        endif;
                    endif;
                    ?>
                </div><!-- .site-branding -->

                <nav id="site-navigation" class="main-navigation" style="position: relative;">
                    <button class="menu-toggle" aria-controls="primary-menu" aria-expanded="false"
                        aria-label="Toggle navigation">
                        <span class="menu-icon"></span>
                    </button>
                    <?php
                    wp_nav_menu(
                        array(
                            'theme_location' => 'primary',
                            'menu_id' => 'primary-menu',
                            'container' => false,
                            'menu_class' => 'nav-menu',
                            'items_wrap' => '<ul id="%1$s" class="%2$s" style="display: flex; list-style: none; gap: var(--spacing-sm); margin: 0; padding: 0;">%3$s</ul>',
                        )
                    );
                    ?>
                </nav><!-- #site-navigation -->
            </div>
        </header><!-- #masthead -->