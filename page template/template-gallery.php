<?php
get_template_part('template-parts/topbar');
// Template Name: Gallery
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
<section class="gallery-banner inner-page-banner">
    <div class="container">
        <div class="row">
            <div class="innerpage-heading">
                <?php the_content(); ?>
            </div>
        </div>
    </div>

</section>
<!-- ===gallery== -->
<section class="gallery">
    <div class="container">
        <div class="row g-3">
            <div class="heading text-center">
                <?php the_field('gallery_heading',16);?>
            </div>
            <?php $gallery= get_field('galleries',16);
            foreach($gallery as $key => $value) { ?>
            <div class="col-xl-4 col-md-6">
                <div class="gallery-img">
                    <img src="<?php echo $value['img'];?>" alt="">
                </div>
            </div>
            <?php } ?>
        </div>
    </div>
</section>
<?php get_footer(); ?>