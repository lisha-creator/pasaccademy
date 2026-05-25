<?php
get_template_part('template-parts/topbar');
// Template Name: Home
get_header();
?>

<!-- SIDE CONTACT BAR -->
<div class="side-contact">


    <a href="#" target="_blank" class="icon whatsapp">
        <i class="fa-brands fa-square-whatsapp"></i>
    </a>


    <a href="tel:+919876543210" class="icon call">
        <i class="fa-solid fa-phone"></i>
    </a>


    <a href="mailto:info@pasdigitech.com" class="icon mail">
        <i class="fa-solid fa-envelope"></i>
    </a>

</div>
<!-- ===herosection== -->
<section class="hero-section">

    <div class="hero-content">

        <div class="hero-text">

            <h1>
                Build Your Future in <span>Digital Skills</span>, Start Your Journey Today
            </h1>

            <p>Gain real-world digital skills with expert-led training. Build a career that stands out in today’s
                competitive market.</p>

            <div class="hero-buttons">
                  <a href="#" class="popmake-271"><button class="learn-btn">Enroll Now<span><img src="<?php echo get_template_directory_uri()?>/images/next.png" alt=""></span></button></a>
                  <a href="#" class="popmake-271"><button class="discover-btn">Book A Free Demo Class</button></a>
            </div>

        </div>

    </div>

</section>


<!-- ===logo slider== -->
<section class="logo-section">
    <div class="container">


        <div class="heading">
            <?php the_field('logo_heading', 10); ?>
        </div>
        <div class="swiper logoSwiper">

            <div class="swiper-wrapper">
                <?php $logo = get_field('brands');
                foreach ($logo as $Key => $value) { ?>
                    <div class="swiper-slide">
                        <img src="<?php echo $value['logo_img']; ?>" alt="">
                    </div>
                <?php } ?>

            </div>

        </div>

    </div>
</section>
<!-- ==institute== -->
<section class="institute-section">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-md-6">
                <div class="row g-3">
                    <div class="col-md-6">
                        <div class="trainee-img">
                            <img src="<?php the_field('institute_img1', 10); ?>" alt="Trainee 1" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="trainee-img">
                            <img src="<?php the_field('institute_img2', 10); ?>" alt="Trainee 1" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="trainee-img">
                            <img src="<?php the_field('institute_img3', 10); ?>" alt="Trainee 1" />
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="trainee-img">
                            <img src="<?php the_field('institute_img4', 10); ?>" alt="Trainee 1" />
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-6 col-md-6">
                <div class="heading">
                    <?php the_field('institute_heading', 10); ?>
                </div>
                <div class="instotute-content">
                    <?php the_field('institute_content', 10); ?>
                    <a href="<?php the_permalink(12);?>"><button class="learn-btn my-2">
                        Learn More
                        <span><img src="images/next.png" alt="" /></span></button></a>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ==certificate== -->
<section class="certificate">
    <div class="container">
        <div class="row g-3 align-center">
            <div class="col-xl-8 col-md-6">
                <div class="heading">
                    <?php the_field('certificate_heading', 10); ?>
                </div>
            </div>
            <div class="col-xl-4 col-md-6">
                <div class="certificate-img">
                    <img src="<?php the_field('certificate_img', 10); ?>" alt="Certificate">
                </div>
            </div>

            <div class="col-xl-5">
                <div class="intern-img">
                    <img src="<?php the_field('intern_img1', 10); ?>" alt="">
                </div>
            </div>
            <div class="col-xl-7 d-flex flex-column justify-content-center">
                <div class="heading">
                    <?php the_field('intern_heading', 10); ?>

                </div>
                <div class="evaluation">
                    <?php the_field('intern_content', 10); ?>
                </div>
            </div>


            <div class="col-xl-7 d-flex flex-column justify-content-center">
                <div class="heading">
                    <?php the_field('intern_heading2', 10); ?>

                </div>
                <div class="evaluation">
                    <?php the_field('intern_content2', 10); ?>

                </div>
            </div>

            <div class="col-xl-5">
                <div class="intern-img">
                    <img src="<?php the_field('intern_img2', 10); ?>" alt="">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ===course== -->
<section class="course">
    <div class="container blog-section">
        <div class="heading">
            <?php the_field('course_heading', 10); ?>
        </div>

        <div class="row g-3 g-md-4 d-flex">

            <?php
            $query = new WP_Query(array(
                'post_type' => 'course',
                'posts_per_page' => 4,
                'orderby' => 'date',
                'order' => 'ASC',
                'post_status' => 'publish'

            ));
            ?>
            <?php

            while ($query->have_posts()) {
                $query->the_post();

            ?>
                <div class="col-lg-3 col-md-6 col-12 d-flex">
                    <div class="course-card">
                        <img src="<?php the_field('course_img'); ?>">

                        <div class="course-card-body">
                            <h5><?php the_title(); ?></h5>
                            <?php the_excerpt(); ?>

                            <div class="course-info-bar">




                                <?php
                                $tags = get_the_tags();

                                if (!empty($tags) && !is_wp_error($tags)) {
                                    $count = 0;

                                    foreach ($tags as $tag) {
                                        if ($count == 3) break;
                                ?>
                                        <span>
                                            <img src="<?php echo get_template_directory_uri(); ?>/images/tag.svg">
                                            <?php echo esc_html($tag->name); ?>
                                        </span>
                                    <?php
                                        $count++;
                                    }
                                } else {
                                    ?>
                                    <span>No Tags</span>
                                <?php } ?>

                            </div>

                            <a href="<?php the_permalink(); ?>">Explore Course <span><img src="<?php echo get_template_directory_uri() ?>/images/right-arrow.png" alt=""></span></a>
                        </div>
                    </div>
                </div>

            <?php } ?>
        </div>
    </div>
</section>

<!-- ===journey=== -->

<section class="journey-section">
    <div class="container">
        <div class="heading text-center">
            <?php the_field('journey_heading', 10); ?>
        </div>
        <!-- Row 1 -->
        <div class="row justify-content-center g-4">
            <?php $journey =  get_field('journey_steps', 10);
            foreach ($journey as $key => $value) { ?>
                <div class="col-12 col-sm-6 col-lg-4 journey-col">
                    <div class="journey-circle">
                        <div class="journey-icon">
                            <span class="journey-badge"><?php echo $key + 1 ?></span>
                            <img src="<?php echo $value['icon']; ?>" />
                        </div>
                        <p class="journey-card-title"><?php echo $value['title']; ?></p>
                        <p class="journey-card-desc"><?php echo $value['content']; ?>
                        </p>
                    </div>
                </div>
            <?php } ?>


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
                    <?php echo do_shortcode('[contact-form-7 id="9f12442" title="Contact form for home page"]'); ?>
                </div>
            </div>
            <div class="col-xl-6">
                <div class="contact-img">
                    <img src="<?php the_field('contact_img', 10); ?>" alt="">
                </div>
            </div>
        </div>

    </div>
</section>

<!-- ==video testimonial=== -->
<section class="video-section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="heading">
                <?php the_field('videotestimonial_heading', 10); ?>
            </div>
            <div class="col-md-8">
                <div class="swiper videoSwiper">
                    <div class="swiper-wrapper">

                        <div class="swiper-slide">
                            <div class="video-box">
                                <iframe src="https://www.youtube.com/embed/tgbNymZ7vqY" allowfullscreen></iframe>
                            </div>
                        </div>

                        <div class="swiper-slide">
                            <div class="video-box">
                                <iframe src="https://www.youtube.com/embed/ysz5S6PUM-U" allowfullscreen></iframe>
                            </div>
                        </div>

                        <div class="swiper-slide">
                            <div class="video-box">
                                <iframe src="https://www.youtube.com/embed/jNQXAC9IVRw" allowfullscreen></iframe>
                            </div>
                        </div>

                    </div>

                    <div class="swiper-pagination video-pagination"></div>
                </div>
            </div>

        </div>
    </div>
</section>
<!-- ===placement== -->
<section class="placement">
    <div class="heading">
        <?php the_field('placement_heading', 10); ?>
    </div>
    <div class="swiper  placementSwiper">
        <div class="swiper-wrapper">
            <?php $placement = get_field('placement', 10);
            foreach ($placement as $key => $value) { ?>
                <div class="swiper-slide">
                    <div class="placement-card">
                        <div class="bg-block"></div>
                        <img src="<?php echo $value['img']; ?>">
                        <div class="overlay">
                            <div class="name mb-1"><?php echo $value['name']; ?></div>
                            <div class="role"><?php echo $value['role']; ?></div>
                        </div>
                    </div>
                </div>
            <?php } ?>



        </div>
    </div>
</section>
<!-- ==testimonial== -->
<section class="testimonial-section">
   <div class="heading">
    <?php the_field('testimomnial-heading',10);?>
   </div>
 <div class="swiper testimonial-slider">
      <div class="swiper-wrapper">
<?php $testimonial= get_field('testimonials',10);
foreach($testimonial as $key =>$value) { ?>
        <div class="swiper-slide">
          <div class="testimonial-box">
            <div class="testimonial-avatar">
              <img src="<?php echo $value['img']?>" alt="">
            </div>
            <div class="quote-left">“</div>
            <div class="quote-right">”</div>
            <p class="testimonial-text">
             <?php echo $value['speech']?>
            </p>
            <div class="testimonial-name"><?php echo $value['name']?></div>
          </div>
        </div>
<?php } ?>

      </div>

      <!-- PAGINATION -->
      <div class="swiper-pagination"></div>
    </div>
   
</section>
<?php get_footer(); ?>