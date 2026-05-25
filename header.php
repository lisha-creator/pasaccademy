<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Navbar with Topbar</title>



    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>


    <!-- NAVBAR -->
    <nav class="navbar">

        <div class="logo">
            <?php $logoimg = get_header_image(); ?>

            <a href="<?php echo home_url(); ?>"><img src="<?php echo $logoimg; ?>"></a>
        </div>

        <!-- <ul class="nav-links">
            <li><a href="#">Home</a></li>

            <li class="menu-item-has-children">
                <a href="#">Services <span class="toggle-icon">+</span></a>
                <ul class="sub-menu">
                    <li><a href="#">Web Development</a></li>
                    <li><a href="#">App Development</a></li>
                </ul>
            </li>

            <li class="menu-item-has-children">
                <a href="#">Products <span class="toggle-icon">+</span></a>
                <ul class="sub-menu">
                    <li><a href="#">Product 1</a></li>
                </ul>
            </li>

            <li><a href="#">Contact</a></li>
        </ul> -->

        <?php
        wp_nav_menu(
            array(
                'theme_location' => 'primary-menu',
                'menu_class' => 'nav-links',
                'menu_id' => 'navLinks',
                'container' => '',
                'container_class' => '',
                'container_id' => ''
            )
        );
        ?>
        <div class="nav-buttons">
           <a href="#" class="popmake-271"><button>ENQUIRE NOW</button></a>
  
        </div>

        <!-- CSS Hamburger -->
        <button class="menu-toggle">
            <span></span>
            <span></span>
            <span></span>
        </button>

    </nav>