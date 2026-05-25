<?php
get_template_part('template-parts/topbar');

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
<!-- ===herosection== -->
<section class="inner-page-banner innerpage-banner-titleandimage">

    <div class="innerpage-banner-content">

        <div class="innerpage-banner-heading">
            <div class="banner-text">
                <?php the_content(); ?>
            </div>
            <!-- <div class="innerpage-buttons">
                 <button class="learn-btn">SPEAK TO AN ADVISOR</button>
             </div> -->
            <div class="hero-buttons">
                <a href="#" class="popmake-271"><button class="learn-btn">SPEAK TO AN ADVISOR<span><img src="<?php echo get_template_directory_uri() ?>/images/next.png" alt=""></span></button></a>
                <?php $pdf = get_field('brochure_pdf'); ?>

                <?php if ($pdf): ?>
                    <a href="#"
                        class="popmake-271 discover-btn"
                        data-pdf="<?php echo esc_url($pdf); ?>">
                        Download Brochure
                    </a>
                <?php endif; ?>
                <!-- <a href=""> <button class="discover-btn">Download Brochure</button></a> -->
            </div>
        </div>

        <div class="innerpage-banner-img">
            <img src="<?php the_field('course_img'); ?>" alt="team meeting">

        </div>

    </div>

</section>
<!-- ==overview=== -->
<section class="overview" id="overview">
    <div class="container">
        <div class="row justify-content-center align-items-center">
            <div class="col-md-10">
                <div class="overview-content text-center">
                    <div class="heading">
                        <?php the_field('overview_heading'); ?>
                    </div>
                    <?php the_field('overview_content'); ?>
                </div>
            </div>
        </div>
    </div>
</section>
<!-- ===tools use=== -->

<section id="tools" class="tools">
    <div class="container">
        <div class="heading">
            <?php the_field('tools_heading'); ?>
        </div>
        <div class="row g-3">
            <?php $toolcard = get_field('toolcard');
            foreach ($toolcard as $key => $value) { ?>
                <div class="col-xl-3 col-md-6">
                    <div class="tools-card">
                        <div class="tools-icon">
                            <img src="<?php echo $value['icon']; ?>" alt="" />
                        </div>
                        <h3><?php echo $value['title']; ?></h3>
                    </div>
                </div>
            <?php } ?>

        </div>
    </div>
</section>
<!-- ===project=== -->
<section id="project" class="project">
    <div class="container">
        <div class="heading">
            <?php the_field('project_heading'); ?>
        </div>
        <div class="row g-3">
            <?php $project = get_field('projects');
            foreach ($project as $key => $value) { ?>
                <div class="col-xl-6">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="project-img">
                                <img src="<?php echo $value['img']; ?>" alt="" />
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="project-content">
                                <h4><?php echo $value['title']; ?></h4>
                                <p>
                                    <?php echo $value['content']; ?>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            <?php } ?>

            <!-- <div class="col-xl-6">
            <div class="row">
              <div class="col-md-6">
                <div class="project-img">
                  <img src="images/project1.png" alt="" />
                </div>
              </div>
              <div class="col-md-6">
                <div class="project-content">
                  <h4>Design and launch a paid campaign</h4>
                  <p>
                    Learn how to design and launch effective paid advertising
                    campaigns across various platforms.
                  </p>
                </div>
              </div>
            </div>
          </div>

            <div class="col-xl-6">
            <div class="row">
              <div class="col-md-6">
                <div class="project-img">
                  <img src="images/project1.png" alt="" />
                </div>
              </div>
              <div class="col-md-6">
                <div class="project-content">
                  <h4>Design and launch a paid campaign</h4>
                  <p>
                    Learn how to design and launch effective paid advertising
                    campaigns across various platforms.
                  </p>
                </div>
              </div>
            </div>
          </div>

            <div class="col-xl-6">
            <div class="row">
              <div class="col-md-6">
                <div class="project-img">
                  <img src="images/project1.png" alt="" />
                </div>
              </div>
              <div class="col-md-6">
                <div class="project-content">
                  <h4>Design and launch a paid campaign</h4>
                  <p>
                    Learn how to design and launch effective paid advertising
                    campaigns across various platforms.
                  </p>
                </div>
              </div>
            </div>
          </div> -->


        </div>
    </div>
</section>

<!-- ====offerings== -->
<!-- <section id="offerings" class="offerings">
    <div class="container">
        <div class="row g-3">
            <div class="heading">
                <?php the_field('offerings_heading'); ?>
            </div>
            <?php $offerings = get_field('offering_card');
            foreach ($offerings as $key => $value) { ?>
                <div class="col-xl-3 col-md-6 col-12">
                    <div class="flip-card">
                        <div class="flip-card-inner">


                            <div class="flip-card-front offerings-card">
                                <div class="offerings-icon">
                                    <img src="<?php echo $value['icon']; ?>" alt="" />
                                </div>
                                <h3><?php echo $value['title']; ?></h3>
                            </div>


                            <div class="flip-card-back">

                                <div class="flip-content">
                                    <?php echo $value['content']; ?>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            <?php } ?>

        </div>
    </div>
</section> -->

<?php 
$columns = get_field('columns_per_row');

// fallback
if (!$columns) {
    $columns = '4';
}

// bootstrap class
$col_class = ($columns == '3') 
    ? 'col-xl-4 col-md-6 col-12' 
    : 'col-xl-3 col-md-6 col-12';
?>

<section id="offerings" class="offerings">
    <div class="container">
        <div class="row g-3">

            <div class="heading">
                <?php the_field('offerings_heading'); ?>
            </div>

            <?php 
            $offerings = get_field('offering_card');

            if ($offerings) :
                foreach ($offerings as $value) : ?>

                    <div class="<?php echo $col_class; ?>">
                        <div class="flip-card">
                            <div class="flip-card-inner">

                                <div class="flip-card-front offerings-card">
                                    <div class="offerings-icon">
                                        <img src="<?php echo esc_url($value['icon']); ?>" alt="" />
                                    </div>
                                    <h3><?php echo esc_html($value['title']); ?></h3>
                                </div>

                                <div class="flip-card-back">
                                    <div class="flip-content">
                                        <?php echo wp_kses_post($value['content']); ?>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                <?php endforeach;
            endif; ?>

        </div>
    </div>
</section>

<!-- ====certificate=== -->
<section class="innerpage-certificate" id="certification">
    <div class="container">
        <div class="row">
            <div class="col-xl-7">
                <div class="heading">
                    <?php the_field('certificate_heading'); ?>
                </div>
                <div class="certificate-content">
                    <?php the_field('cerificate_content'); ?>
                </div>
            </div>
            <div class="col-xl-5">
                <div class="certificate-img">
                    <img src="<?php the_field('certificate_img'); ?>" alt="">
                </div>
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
                    <?php if (have_rows('innerpagefaq')) : ?>

                        <!-- <div class="accordion" id="accordionExample"> -->

                        <?php $i = 1; ?>
                        <?php while (have_rows('innerpagefaq')) : the_row(); ?>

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

<!-- BOTTOM NAVIGATION -->
<div class="bottom-nav text-center" style="margin-top:40px">
    <a href="#overview">Overview</a>
    <a href="#tools">Tools</a>
    <a href="#offerings">Offerings</a>
    <a href="#certification">Certification</a>
</div>
<?php get_footer(); ?>