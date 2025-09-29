<?php
add_action('wp_enqueue_scripts', function () {
  wp_enqueue_script('tailwindcdn', 'https://cdn.tailwindcss.com', [], null, false);
  $tw_init = "tailwind.config = { theme: { extend: { container: { center: true, padding: '1rem' } } } }";
  wp_add_inline_script('tailwindcdn', $tw_init);
  wp_enqueue_style('last-call-style', get_stylesheet_uri(), [], wp_get_theme()->get('Version'));
  wp_enqueue_script('last-call-main', get_template_directory_uri() . '/assets/js/main.js', [], wp_get_theme()->get('Version'), true);
});
add_action('after_setup_theme', function () {
  add_theme_support('title-tag');
  add_theme_support('post-thumbnails');
  register_nav_menus(['primary'=>__('Primary Menu','last-call'),'footer'=>__('Footer Menu','last-call')]);
});
