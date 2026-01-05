<?php

/**
 * Front Page
 *
 * @package Education_Center_Pro
 */
// $home_sections = array('banner', 'banner-box', 'about', 'featured', 'franchise', 'cta', 'blocks', 'instructor', 'blog', 'counter', 'faq', 'testimonial', 'partner', 'entrusted', 'bottom-cta');
$home_sections = get_theme_mod( 'home_sort', array('banner', 'banner-box', 'about', 'counter', 'course-feature', 'featured', 'blocks', 'franchise', 'cta', 'instructor', 'event', 'blog', 'services', 'cta2', 'featured2', 'cta3', 'faq', 'video', 'testimonial', 'partner', 'partner2') );

if ($home_sections) {
    get_header();
    foreach ($home_sections as $section) {
        get_template_part('section/home/' . esc_attr($section));
    }
    get_footer();
} else {
    //If all section are disabled then show respective page template.
    include(get_page_template());
}