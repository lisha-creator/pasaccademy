<?php
// disable gutenberg
add_filter('use_block_editor_for_post','__return_false');

add_theme_support('custom-header');
// ===menu==
include_once('inc/menu.php');
// ==css
include_once('inc/enqueue.php');
?>