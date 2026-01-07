<footer id="colophon" class="site-footer bg-alt py-lg" style="margin-top: var(--spacing-lg);">
    <div class="container">
        <div
            style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: var(--spacing-md);">
            <div class="footer-info">
                <h3>SekoutiComp</h3>
                <p>Trust & Reliability in Australian Healthcare.</p>
            </div>
            <div class="footer-contact">
                <h4>Contact Us</h4>
                <p>Sydney, Australia</p>
                <p><a href="mailto:contact@sekouticomp.com.au">contact@sekouticomp.com.au</a></p>
                <div class="social-links" style="display: flex; gap: 15px; margin-top: 15px;">
                    <a href="#" aria-label="LinkedIn" style="color: var(--color-primary); font-size: 1.25rem;"><i
                            class="fab fa-linkedin"></i></a>
                    <a href="#" aria-label="Facebook" style="color: var(--color-primary); font-size: 1.25rem;"><i
                            class="fab fa-facebook"></i></a>
                    <a href="#" aria-label="Twitter" style="color: var(--color-primary); font-size: 1.25rem;"><i
                            class="fab fa-twitter"></i></a>
                </div>
            </div>
            <div class="footer-nav">
                <?php
                wp_nav_menu(
                    array(
                        'theme_location' => 'footer',
                        'menu_id' => 'footer-menu',
                        'depth' => 1,
                        'container' => false,
                        'items_wrap' => '<ul id="%1$s" class="%2$s" style="list-style: none; padding: 0;">%3$s</ul>',
                    )
                );
                ?>
            </div>
        </div>

        <div class="site-info text-center"
            style="margin-top: var(--spacing-lg); padding-top: var(--spacing-sm); border-top: 1px solid var(--color-border); font-size: 0.875rem; color: var(--color-text-muted);">
            <p>&copy;
                <?php echo date('Y'); ?> SekoutiComp. All rights reserved. <span style="margin-left: 10px;">🇦🇺
                    Australian Owned</span>
            </p>
        </div><!-- .site-info -->
    </div>
</footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        var menuToggle = document.querySelector('.menu-toggle');
        var navMenu = document.querySelector('.nav-menu');

        if (menuToggle && navMenu) {
            menuToggle.addEventListener('click', function () {
                var expanded = menuToggle.getAttribute('aria-expanded') === 'true';
                menuToggle.setAttribute('aria-expanded', !expanded);
                navMenu.classList.toggle('is-active');
                menuToggle.classList.toggle('is-active');
            });

            document.addEventListener('click', function (event) {
                if (!menuToggle.contains(event.target) && !navMenu.contains(event.target)) {
                    navMenu.classList.remove('is-active');
                    menuToggle.classList.remove('is-active');
                    menuToggle.setAttribute('aria-expanded', 'false');
                }
            });
        }
    });
</script>

</body>

</html>