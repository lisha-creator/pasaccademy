<?php
function custom_styles_scripts() {
    // CSS
//  wp_enqueue_style('bootstrap-css','https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.1/css/bootstrap-grid.min.css',array(),null,'all');
wp_enqueue_style(
  'bootstrap-css',
  'https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css',
  array(),
  null,
  'all'
);
 wp_enqueue_style('fontawesome-css','https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css',array(),null,'all');
 wp_enqueue_style('main-style',get_template_directory_uri().'/css/style.css',array(),null,'all');
  wp_enqueue_style('rsponsive-style',get_template_directory_uri().'/css/responsive.css',array(),null,'all');
	 wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', [], null);


  // JS

    wp_enqueue_script('bootstrap-js','https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.0.1/js/bootstrap.min.js',array(),null,true);
    wp_enqueue_script('main-js',get_template_directory_uri().'/js/script.js',array(),null,true);
    //  wp_enqueue_script('main-js2',get_template_directory_uri().'/js/main.js',array(),null,true);
       wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', [], null, true);
    }
add_action('wp_enqueue_scripts','custom_styles_scripts');
?>

