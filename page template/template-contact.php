<?php
get_template_part('template-parts/topbar');
// Template Name: Contact
get_header();
?>
<!-- SIDE CONTACT BAR -->
<div class="side-contact">


    <a href="https://wa.me/919876543210" target="_blank" class="icon whatsapp">
        <i class="fa-brands fa-square-whatsapp"></i>
    </a>


    <a href="tel:+919876543210" class="icon call">
        <i class="fa-solid fa-phone"></i>
    </a>


    <a href="mailto:info@pasdigitech.com" class="icon mail">
        <i class="fa-solid fa-envelope"></i>
    </a>

</div>
<!-- ===banner=== -->
<section class="contact-banner inner-page-banner">
    <div class="container">
        <div class="row">
            <div class="innerpage-heading">
                <?php the_content(); ?>
            </div>
        </div>
    </div>

</section>

<!-- ===contact us== -->
<section class="contactus">
    <div class="container">
        <div class="row">
            <div class="col-xl-6">
                <div class="heading">
                    <?php the_field('contact_heading', 10); ?>
                </div>
                <div class="contact-details">
                    <h6>Please fill the form to start your career</h6>
                    <?php echo do_shortcode('[contact-form-7 id="e2cf527" title="contact form from contact page"]'); ?>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="map">
                <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d3684.260455328006!2d88.431195!3d22.56936!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a0275adfab28d3f%3A0xa6158f942cea5e42!2sS.D.F.!5e0!3m2!1sen!2sin!4v1776337527413!5m2!1sen!2sin" width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>

    </div>
</section>
<?php get_footer(); ?>