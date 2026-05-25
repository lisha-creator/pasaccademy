<?php
get_template_part('template-parts/topbar');
// Template Name: About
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
<section class="about-banner inner-page-banner">
    <div class="container">
        <div class="row">
            <div class="innerpage-heading">
                <?php the_content(); ?>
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
                    <?php the_field('about_content', 12); ?>

                </div>
            </div>
        </div>
    </div>
</section>
<!-- ====why choose pas== -->
<section class="pas-accademy">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-md-6">
                <div class="heading">
                    <?php the_field('accademy_heading', 12); ?>
                </div>
                <div class="accademy_content">
                    <?php the_field('accademy_content', 12); ?>
                </div>
                <div class="accademy-lists mt-3">
                    <?php $crmlists = get_field('accademy_list', 12);
                    foreach ($crmlists as $key => $value) { ?>
                        <div class="lists-item">
                            <img src="<?php echo $value['icon']; ?>" alt="">
                            <?php echo $value['lists']; ?>
                        </div>
                    <?php } ?>


                </div>
            </div>
            <div class="col-xl-6 col-md-6">
                <div class="accademy-img">
                    <img src="<?php the_field('accademy_img', 12); ?>" alt="">
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ==founder== -->
<section class="founder">
    <div class="container">
        <div class="row">
            <div class="col-xl-5 col-md-6">
                <div class="founder-img">
                    <img src="<?php the_field('founder_img', 12); ?>" alt="">
                </div>
            </div>
            <div class="col-xl-7 col-md-6">
                <div class="heading">

                </div>
            </div>
        </div>
    </div>
</section>
<!-- ====testimonial=== -->
<!-- ===faq=== -->
<section class="home-faq">
    <div class="container">
        <div class="row">
            <div class="col-xl-6 col-md-6">
                <div class="faq-img">
                    <img src="<?php the_field('faq_img', 12); ?>" alt="">
                </div>
            </div>
            <div class="col-xl-6 col-md-6">
                <div class="heading">
                    <?php the_field('faq_heading', 12); ?>
                </div>
                <div class="accordion" id="accordionExample">
                    <?php if (have_rows('faqs', 12)) : ?>

                        <!-- <div class="accordion" id="accordionExample"> -->

                        <?php $i = 1; ?>
                        <?php while (have_rows('faqs', 12)) : the_row(); ?>

                            <?php
                            $question = get_sub_field('question');
                            $answer = get_sub_field('answer');

                            if (!$question && !$answer) continue;
                            ?>

                            <div class="accordion-item">
                                <h2 class="accordion-header">
                                    <button class="accordion-button <?php echo ($i != 1) ? 'collapsed' : ''; ?>"
                                        data-bs-toggle="collapse"
                                        data-bs-target="#collapse<?php echo $i; ?>">

                                        <?php echo esc_html($question); ?>
                                    </button>
                                </h2>

                                <div id="collapse<?php echo $i; ?>"
                                    class="accordion-collapse collapse <?php echo ($i == 1) ? 'show' : ''; ?>"
                                    data-bs-parent="#accordionExample">

                                    <div class="accordion-body">
                                        <?php echo $answer; ?>
                                    </div>
                                </div>
                            </div>

                        <?php $i++;
                        endwhile; ?>

                </div>

            <?php else : ?>

                <p>No FAQs found</p>

            <?php endif; ?>

            </div>
            <!-- </div> -->
        </div>
    </div>
</section>
<?php get_footer(); ?>