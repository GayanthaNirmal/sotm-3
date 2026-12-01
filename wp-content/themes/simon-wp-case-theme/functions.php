<?php
/**
 * Simon Case Portfolio WP - theme functions.
 */
if (!defined('ABSPATH')) exit;

function simon_case_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', array('search-form','comment-form','comment-list','gallery','caption','style','script'));
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'simon-case'),
    ));
}
add_action('after_setup_theme', 'simon_case_theme_setup');

function simon_case_enqueue_assets() {
    $uri = get_template_directory_uri();

    wp_enqueue_style('simon-webflow-shared', 'https://cdn.prod.website-files.com/6649cbdf19aa7125580e2ccb/css/simonholm-portfolio-v2.webflow.shared.08125b3d8.css', array(), null);
    wp_enqueue_style('simon-swiper', 'https://unpkg.com/swiper/swiper-bundle.min.css', array(), null);
    wp_enqueue_style('simon-style', $uri . '/assets/css/style.css', array('simon-webflow-shared'), '1.0.0');
    wp_enqueue_style('simon-birdie-extra', $uri . '/assets/css/birdie.css', array('simon-style'), '1.0.0');

    wp_enqueue_script('webfont', 'https://ajax.googleapis.com/ajax/libs/webfont/1.6.26/webfont.js', array(), null, false);
    wp_add_inline_script('webfont', 'WebFont.load({ google: { families: ["PT Serif:400,400italic,700,700italic"] }});', 'after');
    wp_enqueue_script('webflow-detect', $uri . '/assets/js/head.js', array(), '1.0.0', false);

    wp_enqueue_script('jquery-webflow', 'https://d3e54v103j8qbb.cloudfront.net/js/jquery-3.5.1.min.dc5e7f18c8.js?site=6649cbdf19aa7125580e2ccb', array(), null, true);
    wp_enqueue_script('webflow-schunk', 'https://cdn.prod.website-files.com/6649cbdf19aa7125580e2ccb/js/webflow.schunk.36b8fb49256177c8.js', array('jquery-webflow'), null, true);
    wp_enqueue_script('webflow-main', 'https://cdn.prod.website-files.com/6649cbdf19aa7125580e2ccb/js/webflow.fa0f9520.d1f461cb4bd4f842.js', array('webflow-schunk'), null, true);
    wp_enqueue_script('gsap', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.10.4/gsap.min.js', array(), null, true);
    wp_enqueue_script('gsap-observer', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.10.4/Observer.min.js', array('gsap'), null, true);
    wp_enqueue_script('lottie', 'https://cdnjs.cloudflare.com/ajax/libs/bodymovin/5.7.6/lottie.min.js', array(), null, true);
    wp_enqueue_script('barba', 'https://unpkg.com/@barba/core', array(), null, true);
    wp_enqueue_script('gsap-customease', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.10.4/CustomEase.min.js', array('gsap'), null, true);
    wp_enqueue_script('lenis', 'https://unpkg.com/@studio-freight/lenis@1.0.33/dist/lenis.min.js', array(), null, true);
    wp_enqueue_script('gsap-scrolltrigger', 'https://cdnjs.cloudflare.com/ajax/libs/gsap/3.9.1/ScrollTrigger.min.js', array('gsap'), null, true);
    wp_enqueue_script('swiper', 'https://unpkg.com/swiper/swiper-bundle.min.js', array(), null, true);

    $deps = array('jquery-webflow','gsap','gsap-observer','lottie','barba','gsap-customease','lenis','gsap-scrolltrigger','swiper');
    foreach (array('lenis-scroll','Frontpageslider-8','Pagetheme','Customcursor','btn','videolazyload','Lottie-animation','script','birdie') as $handle) {
        $path = '/assets/js/' . $handle . '.js';
        if (file_exists(get_template_directory() . $path)) {
            wp_enqueue_script('simon-' . strtolower($handle), $uri . $path, $deps, '1.0.0', true);
        }
    }
}
add_action('wp_enqueue_scripts', 'simon_case_enqueue_assets');

function simon_asset($path) {
    return esc_url(get_template_directory_uri() . '/' . ltrim($path, '/'));
}

function simon_page_url($slug = '') {
    if ($slug === '' || $slug === '/') return esc_url(home_url('/'));
    return esc_url(home_url('/' . trim($slug, '/') . '/'));
}

function simon_get_post_url_by_slug($slug) {
    $post = get_page_by_path($slug, OBJECT, 'post');
    if ($post) return esc_url(get_permalink($post));
    return esc_url(home_url('/' . trim($slug, '/') . '/'));
}

function simon_case_hero_image($post_id = null) {
    $post_id = $post_id ?: get_the_ID();
    $meta = get_post_meta($post_id, 'case_hero_image', true);
    if ($meta) return esc_url($meta);
    if (has_post_thumbnail($post_id)) return esc_url(get_the_post_thumbnail_url($post_id, 'full'));
    return esc_url('https://cdn.prod.website-files.com/6649cbdf19aa7125580e2dd6/68f9e088802b5ec348dac431_b-packagning-mood-4.webp');
}

function simon_case_meta($key, $fallback = '') {
    $value = get_post_meta(get_the_ID(), $key, true);
    return esc_html($value ?: $fallback);
}

function simon_case_excerpt($length = 42) {
    $text = get_the_excerpt();
    if (!$text) $text = wp_strip_all_tags(get_the_content());
    return esc_html(wp_trim_words($text, $length));
}

function simon_case_register_meta_box() {
    add_meta_box('simon_case_fields', 'Case Study Fields', 'simon_case_meta_box_html', 'post', 'normal', 'high');
}
add_action('add_meta_boxes', 'simon_case_register_meta_box');

function simon_case_meta_box_html($post) {
    wp_nonce_field('simon_case_save_fields', 'simon_case_nonce');
    $fields = array(
        'case_hero_image' => 'Hero Image URL',
        'case_agency' => 'Agency',
        'case_industry' => 'Industry',
        'case_category' => 'Category',
        'case_concept' => 'Concept / Second Text',
        'case_credit_1' => 'Credit 1',
        'case_credit_2' => 'Credit 2',
    );
    echo '<p>Add these fields to make every blog post use the Birdie-style case template.</p>';
    foreach ($fields as $key => $label) {
        $value = esc_attr(get_post_meta($post->ID, $key, true));
        echo '<p><label style="display:block;font-weight:600;margin-bottom:4px;" for="'.$key.'">'.esc_html($label).'</label>';
        echo '<input style="width:100%;" type="text" id="'.$key.'" name="'.$key.'" value="'.$value.'" /></p>';
    }
}

function simon_case_save_meta($post_id) {
    if (!isset($_POST['simon_case_nonce']) || !wp_verify_nonce($_POST['simon_case_nonce'], 'simon_case_save_fields')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;
    $fields = array('case_hero_image','case_agency','case_industry','case_category','case_concept','case_credit_1','case_credit_2');
    foreach ($fields as $field) {
        if (isset($_POST[$field])) update_post_meta($post_id, $field, sanitize_text_field($_POST[$field]));
    }
}
add_action('save_post', 'simon_case_save_meta');

function simon_create_sample_birdie_post() {
    if (get_option('simon_case_sample_created')) return;
    if (get_page_by_path('birdie', OBJECT, 'post')) { update_option('simon_case_sample_created', 1); return; }
    $post_id = wp_insert_post(array(
        'post_title' => 'Birdie',
        'post_name' => 'birdie',
        'post_status' => 'publish',
        'post_type' => 'post',
        'post_excerpt' => 'Birdie is a visual Fresh Air Monitor that helps people worldwide achieve a better indoor climate. When the bird dies, it is time to open your windows and bring it back to life.',
        'post_content' => 'Birdie is a visual Fresh Air Monitor that helps people worldwide achieve a better indoor climate. When the bird dies, it is time to open your windows and bring it back to life. This sample post uses the same WordPress single-post template. Edit this post or add new posts to create more case studies.',
    ));
    if ($post_id && !is_wp_error($post_id)) {
        update_post_meta($post_id, 'case_hero_image', 'https://cdn.prod.website-files.com/6649cbdf19aa7125580e2dd6/68f9e088802b5ec348dac431_b-packagning-mood-4.webp');
        update_post_meta($post_id, 'case_agency', 'Baseborn');
        update_post_meta($post_id, 'case_industry', 'Tech');
        update_post_meta($post_id, 'case_category', 'Brand Identity');
        update_post_meta($post_id, 'case_concept', 'The identity was built around one clear ambition: to bridge functional and modern tech with the decorative sensibility of Danish design.');
        update_post_meta($post_id, 'case_credit_1', 'Simon Holm Larsen — Lead Brand Designer');
        update_post_meta($post_id, 'case_credit_2', 'Tore Sebastian Bentsen — Lead Digital Designer');
    }
    update_option('simon_case_sample_created', 1);
}
add_action('after_switch_theme', 'simon_create_sample_birdie_post');
