<!-- footer -->
<footer class="footer">
    <div class="footer-container">

        <!-- Logo & Description -->
        <div class="footer-box logo-box">
            <div class="footer-logo">
                <img src="<?php echo get_template_directory_uri(); ?>/images/navlogo.png" alt="logo">

            </div>
            <p>
                We help organizations to achieve their dreams by empowering
                them to meet their short term and long term goals.
            </p>
            <div class="social-icons"><span>Social Icons:</span>
                <a href="" target="_blank"> <i class="fa-brands fa-facebook-f"></i></a>

                <a href="" target="_blank"> <i class="fa-brands fa-linkedin-in"></i></a>

            </div>
        </div>

        <!-- Useful Links -->
        <div class="footer-box">
            <h3>Quick Links</h3>


            <?php
            wp_nav_menu(array(
                'theme_location' => 'footer-menu1',
                'menu_class' => 'footer-list',
                'menu_id' => '',
                'container' => '',
            )); ?>
        </div>

        <!-- Quick Links -->
        <div class="footer-box">
            <h3>Quick Links</h3>

            <?php
            wp_nav_menu(array(
                'theme_location' => 'footer-menu2',
                'menu_class' => 'footer-list',
                'menu_id' => '',
                'container' => '',
            )); ?>
        </div>

        <!-- Contact -->
        <div class="footer-box">
            <h3>Contact Us</h3>
            <p>Call : <a href="tel:+91 9876543210">+91 9876543210</a></p>
            <p>Mail : <a href="mailto:info123@gmail.com">info123@gmail.com</a></p>
            <p>
                Location : SDF Building, Salt Lake, Sector V,
                Kolkata, 700091
            </p>
        </div>

    </div>

    <!-- Bottom Footer -->
    <div class="footer-bottom">
        © <?php echo the_date('Y'); ?> All Rights Reserved by PAS Digital Technology
    </div>
    <?php wp_footer(); ?>
</footer>

</body>


</html>