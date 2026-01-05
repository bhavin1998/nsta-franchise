<?php

/* CUSTOMIZER SAFE MODE — neutralize minify/defer when the Customizer is open */
add_action('init', function () {
    if (is_customize_preview() || isset($_GET['customize_changeset_uuid'])) {
        remove_all_filters('script_loader_tag');
        remove_all_filters('style_loader_tag');
        remove_all_filters('script_loader_src');
        remove_all_filters('style_loader_src');
    }
}, 0);

/**
 * Education Center Pro Child Functions
 */

function education_center_pro_child_enqueue_styles()
{
    $my_theme = wp_get_theme();
    $version = $my_theme['Version'];

    wp_enqueue_style('education-center-pro-child-style', get_template_directory_uri() . '/style.css');
    wp_enqueue_style('education-center-pro-child-style', get_stylesheet_directory_uri() . '/style.css', array('education-center-pro-style'), $version);
    wp_enqueue_script('education-center-pro-child-custom', get_stylesheet_directory_uri() . '/assets/js/child-custom.js', array('jquery'), $version, true);
    wp_enqueue_style('education-center-pro-child-custom-style', get_stylesheet_directory_uri() . '/assets/css/custom-style.css', '', $version);
}
add_action('wp_enqueue_scripts', 'education_center_pro_child_enqueue_styles');

/**
 * Use parent theme setting in child theme without loosing already set options.
 * @link https://core.trac.wordpress.org/ticket/27177#comment:3
 */
if (get_stylesheet() !== get_template()) {
    add_filter('pre_update_option_theme_mods_' . get_stylesheet(), function ($value, $old_value) {
        update_option('theme_mods_' . get_template(), $value);
        return $old_value; // prevent update to child theme mods
    }, 10, 2);
    add_filter('pre_option_theme_mods_' . get_stylesheet(), function ($default) {
        return get_option('theme_mods_' . get_template(), $default);
    });
}

add_post_type_support('page', 'excerpt');

function nsta_franchise_customize_controls($wp_customize)
{
    // Remove the Colors -> Primary Color option.
    $wp_customize->remove_setting('about_featured_image');
    $wp_customize->remove_control('about_featured_image');
    $wp_customize->remove_setting('no_of_instructors');
    $wp_customize->remove_control('no_of_instructors');
    $wp_customize->remove_setting('team_slider_auto');
    $wp_customize->remove_control('team_slider_auto');
    $wp_customize->remove_setting('team_slider_loop');
    $wp_customize->remove_control('team_slider_loop');
    $wp_customize->remove_setting('team_slider_speed');
    $wp_customize->remove_control('team_slider_speed');
    $wp_customize->remove_setting('team_slider_speed');
    $wp_customize->remove_control('team_slider_speed');
}
add_action('customize_register', 'nsta_franchise_customize_controls', 1000);

/**
 * Register Custom Controls
 */
function education_center_pro_child_register_custom_controls($wp_customize)
{
    // Load our custom control.
    require_once get_template_directory() . '/inc/custom-controls/note/class-note-control.php';
    require_once get_template_directory() . '/inc/custom-controls/radiobtn/class-radio-buttonset-control.php';
    require_once get_template_directory() . '/inc/custom-controls/radioimg/class-radio-image-control.php';
    require_once get_template_directory() . '/inc/custom-controls/repeater/class-repeater-setting.php';
    require_once get_template_directory() . '/inc/custom-controls/repeater/class-control-repeater.php';
    require_once get_template_directory() . '/inc/custom-controls/select/class-select-control.php';
    require_once get_template_directory() . '/inc/custom-controls/slider/class-slider-control.php';
    require_once get_template_directory() . '/inc/custom-controls/sortable/class-sortable-control.php';
    require_once get_template_directory() . '/inc/custom-controls/toggle/class-toggle-control.php';
    require_once get_template_directory() . '/inc/custom-controls/typography/class-typography-control.php';

    // Register the control type.
    $wp_customize->register_control_type('Education_Center_Pro_Radio_Buttonset_Control');
    $wp_customize->register_control_type('Education_Center_Pro_Radio_Image_Control');
    $wp_customize->register_control_type('Education_Center_Pro_Select_Control');
    $wp_customize->register_control_type('Education_Center_Pro_Slider_Control');
    $wp_customize->register_control_type('Education_Center_Pro_Sortable_Control');
    $wp_customize->register_control_type('Education_Center_Pro_Toggle_Control');
    $wp_customize->register_control_type('Education_Center_Pro_Typography_Control');
}
add_action('customize_register', 'education_center_pro_child_register_custom_controls');

function nsta_franchise_customizer_register($wp_customize)
{

    /** About Featured Image */
    $wp_customize->add_setting(
        'home_abt_shortcode',
        array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field'
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'home_abt_shortcode',
            array(
                'label' => __('Please enter shortcode', 'education-center-pro'),
                'section' => 'about_section',
                'description' => __('Please generate the shortcode from contact form 7 widget', 'education-center-pro'),
                'type' => 'text'
            )
        )
    );

    /** Blocks Section Settings  */
    $wp_customize->add_section(
        'block_section',
        array(
            'title' => __('Blocks Section', 'education-center-pro'),
            'priority' => 100,
            'panel' => 'frontpage_settings',
        )
    );

    /** Title Text */
    $wp_customize->add_setting(
        'block_sec_title',
        array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'block_sec_title',
        array(
            'section' => 'block_section',
            'label' => __('Section Title', 'education-center-pro'),
            'type' => 'text',
        )
    );

    $wp_customize->add_setting(
        'block_sec_subtitle',
        array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'block_sec_subtitle',
        array(
            'section' => 'block_section',
            'label' => __('Section Subtitle', 'education-center-pro'),
            'type' => 'text',
        )
    );

    /** Content */
    $wp_customize->add_setting(
        'block_content',
        array(
            'default' => '',
            'sanitize_callback' => 'wp_kses_post',
        )
    );

    $wp_customize->add_control(
        'block_content',
        array(
            'section' => 'block_section',
            'label' => __('Section Description', 'education-center-pro'),
            'type' => 'textarea',
        )
    );

    /** View More Label */
    $wp_customize->add_setting(
        'block_viewmore_lbl',
        array(
            'default' => __('View More', 'education-center-pro'),
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'block_viewmore_lbl',
        array(
            'type' => 'text',
            'section' => 'block_section',
            'label' => __('View More Text', 'education-center-pro'),
        )
    );

    $wp_customize->add_setting(
        'block_viewmore_link',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_url_raw',
        )
    );

    $wp_customize->add_control(
        'block_viewmore_link',
        array(
            'label' => __('View More Link', 'education-center-pro'),
            'section' => 'block_section',
            'type' => 'text',
        )
    );

    $wp_customize->add_setting(
        'block_img_one',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_url_raw'
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'block_img_one',
            array(
                'label' => __('Upload first image', 'education-center-pro'),
                'section' => 'block_section',
            )
        )
    );

    $wp_customize->add_setting(
        'block_img_two',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_url_raw'
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'block_img_two',
            array(
                'label' => __('Upload second image', 'education-center-pro'),
                'section' => 'block_section',
            )
        )
    );

    $wp_customize->add_setting(
        'block_img_three',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_url_raw'
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'block_img_three',
            array(
                'label' => __('Upload third image', 'education-center-pro'),
                'section' => 'block_section',
            )
        )
    );

    /** Blocks Section Settings  */
    $wp_customize->add_section(
        'services_section',
        array(
            'title' => __('Services Section', 'education-center-pro'),
            'priority' => 100,
            'panel' => 'frontpage_settings',
        )
    );

    /** Title Text */
    $wp_customize->add_setting(
        'services_title',
        array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'services_title',
        array(
            'section' => 'services_section',
            'label' => __('Section Title', 'education-center-pro'),
            'type' => 'text',
        )
    );

    $wp_customize->add_setting(
        'services_subtitle',
        array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'services_subtitle',
        array(
            'section' => 'services_section',
            'label' => __('Section Subtitle', 'education-center-pro'),
            'type' => 'text',
        )
    );

    $wp_customize->add_setting(
        new Education_Center_Pro_Control_Repeater_Setting(
            $wp_customize,
            'services_repeater',
            array(
                'default' => '',
                'sanitize_callback' => array('Education_Center_Pro_Control_Repeater_Setting', 'sanitize_repeater_setting'),
            )
        )
    );

    $wp_customize->add_control(
        new Education_Center_Pro_Control_Repeater(
            $wp_customize,
            'services_repeater',
            array(
                'section' => 'services_section',
                'label' => __('Add Services', 'education-center-pro'),
                'fields' => array(
                    'image' => array(
                        'type' => 'image',
                        'label' => __('Upload/Select Image', 'education-center-pro'),
                    ),
                    'title' => array(
                        'type' => 'text',
                        'label' => __('Enter Title', 'education-center-pro'),
                    ),
                    'content' => array(
                        'type' => 'textarea',
                        'label' => __('Enter content', 'education-center-pro'),
                    ),
                    'label' => array(
                        'type' => 'text',
                        'label' => __('Enter Button Label', 'education-center-pro'),
                    ),
                    'link' => array(
                        'type' => 'text',
                        'label' => __('Enter Button link', 'education-center-pro'),
                    ),
                ),
                'row_label' => array(
                    'type' => 'field',
                    'value' => esc_html__('service', 'education-center-pro'),
                    'field' => 'title'
                ),
            )
        )
    );

    $wp_customize->add_section(
        'cta_two_section',
        array(
            'title' => __('CTA two Section', 'education-center-pro'),
            'priority' => 100,
            'panel' => 'frontpage_settings',
        )
    );

    /** Title Text */
    $wp_customize->add_setting(
        'cta_two_title',
        array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'cta_two_title',
        array(
            'section' => 'cta_two_section',
            'label' => __('Section Title', 'education-center-pro'),
            'type' => 'text',
        )
    );

    /** Content Text */
    $wp_customize->add_setting(
        'cta_two_content',
        array(
            'default' => '',
            'sanitize_callback' => 'wp_kses_post',
        )
    );

    $wp_customize->add_control(
        'cta_two_content',
        array(
            'section' => 'cta_two_section',
            'label' => __('Section Content', 'education-center-pro'),
            'type' => 'textarea',
        )
    );

    $wp_customize->add_setting(
        'cta_two_btn_lbl',
        array(
            'default' => __('Enroll Now', 'education-center-pro'),
            'sanitize_callback' => 'sanitize_text_field',
            'transport' => 'postMessage',
        )
    );

    $wp_customize->add_control(
        'cta_two_btn_lbl',
        array(
            'label' => __('Button Label', 'education-center-pro'),
            'section' => 'cta_two_section',
            'type' => 'text',
        )
    );

    $wp_customize->add_setting(
        'cta_two_btn_link',
        array(
            'default' => '#',
            'sanitize_callback' => 'esc_url_raw',
        )
    );

    $wp_customize->add_control(
        'cta_two_btn_link',
        array(
            'label' => __('Button Link', 'education-center-pro'),
            'section' => 'cta_two_section',
            'type' => 'text',
        )
    );

    $wp_customize->add_setting(
        'cta_two_new_tab',
        array(
            'default' => false,
            'sanitize_callback' => 'education_center_pro_sanitize_checkbox'
        )
    );

    $wp_customize->add_control(
        new Education_Center_Pro_Toggle_Control(
            $wp_customize,
            'cta_two_new_tab',
            array(
                'section' => 'cta_two_section',
                'label' => __('Enable to open link in a new tab', 'education-center-pro'),
            )
        )
    );

    $wp_customize->add_section(
        'cta_three_section',
        array(
            'title' => __('CTA three Section', 'education-center-pro'),
            'priority' => 100,
            'panel' => 'frontpage_settings',
        )
    );

    /** Title Text */
    $wp_customize->add_setting(
        'cta_three_title',
        array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'cta_three_title',
        array(
            'section' => 'cta_three_section',
            'label' => __('Section Title', 'education-center-pro'),
            'type' => 'text',
        )
    );

    /** Content Text */
    $wp_customize->add_setting(
        'cta_three_content',
        array(
            'default' => '',
            'sanitize_callback' => 'wp_kses_post',
        )
    );

    $wp_customize->add_control(
        'cta_three_content',
        array(
            'section' => 'cta_three_section',
            'label' => __('Section Content', 'education-center-pro'),
            'type' => 'textarea',
        )
    );

    $wp_customize->add_setting(
        'cta_three_btn_lbl',
        array(
            'default' => __('Enroll Now', 'education-center-pro'),
            'sanitize_callback' => 'sanitize_text_field',
            'transport' => 'postMessage',
        )
    );

    $wp_customize->add_control(
        'cta_three_btn_lbl',
        array(
            'label' => __('Button Label', 'education-center-pro'),
            'section' => 'cta_three_section',
            'type' => 'text',
        )
    );

    $wp_customize->add_setting(
        'cta_three_btn_link',
        array(
            'default' => '#',
            'sanitize_callback' => 'esc_url_raw',
        )
    );

    $wp_customize->add_control(
        'cta_three_btn_link',
        array(
            'label' => __('Button Link', 'education-center-pro'),
            'section' => 'cta_three_section',
            'type' => 'text',
        )
    );

    $wp_customize->add_setting(
        'cta_two_new_tab',
        array(
            'default' => false,
            'sanitize_callback' => 'education_center_pro_sanitize_checkbox'
        )
    );

    $wp_customize->add_control(
        new Education_Center_Pro_Toggle_Control(
            $wp_customize,
            'cta_two_new_tab',
            array(
                'section' => 'cta_three_section',
                'label' => __('Enable to open link in a new tab', 'education-center-pro'),
            )
        )
    );

    /** Featured Two Section Settings  */
    $wp_customize->add_section(
        'featured_two_section',
        array(
            'title' => __('Featured Two Section', 'education-center-pro'),
            'priority' => 120,
            'panel' => 'frontpage_settings',
        )
    );

    /** Title Text */
    $wp_customize->add_setting(
        'featured_two_title',
        array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'featured_two_title',
        array(
            'section' => 'featured_two_section',
            'label' => __('Section Title', 'education-center-pro'),
            'type' => 'text',
        )
    );

    /** Subtitle Text */
    $wp_customize->add_setting(
        'featured_two_subtitle',
        array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'featured_two_subtitle',
        array(
            'section' => 'featured_two_section',
            'label' => __('Section Subtitle', 'education-center-pro'),
            'type' => 'text',
        )
    );

    /** About Content */
    $wp_customize->add_setting(
        'featured_two_content',
        array(
            'default' => '',
            'sanitize_callback' => 'wp_kses_post',
        )
    );

    $wp_customize->add_control(
        'featured_two_content',
        array(
            'section' => 'featured_two_section',
            'label' => __('Section Description', 'education-center-pro'),
            'type' => 'textarea',
        )
    );

    $wp_customize->add_setting(
        'featured_two_img',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_url_raw'
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'featured_two_img',
            array(
                'label' => __('Upload an image', 'education-center-pro'),
                'section' => 'featured_two_section',
            )
        )
    );

    $wp_customize->add_setting(
        'featured_two_btn',
        array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'featured_two_btn',
        array(
            'type' => 'text',
            'section' => 'featured_two_section',
            'label' => __('View More Text', 'education-center-pro'),
        )
    );

    $wp_customize->add_setting(
        'featured_two_btn_link',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_url_raw',
        )
    );

    $wp_customize->add_control(
        'featured_two_btn_link',
        array(
            'label' => __('View More Link', 'education-center-pro'),
            'section' => 'featured_two_section',
            'type' => 'text',
        )
    );

    $wp_customize->add_setting(
        'featured_two_caption_align',
        array(
            'default' => 'right-align',
            'sanitize_callback' => 'education_center_pro_sanitize_radio',
        )
    );

    $wp_customize->add_control(
        new Education_Center_Pro_Radio_Buttonset_Control(
            $wp_customize,
            'featured_two_caption_align',
            array(
                'label' => esc_html__('Image Alignment', 'education-center-pro'),
                'section' => 'featured_two_section',
                'choices' => array(
                    'left-align' => esc_html__('Left', 'education-center-pro'),
                    'right-align' => esc_html__('Right', 'education-center-pro')
                ),
            )
        )
    );

    $wp_customize->add_setting(
        'instructor_select',
        array(
            'default' => '',
            'sanitize_callback' => 'education_center_pro_sanitize_select'
        )
    );

    $wp_customize->add_control(
        new Education_Center_Pro_Select_Control(
            $wp_customize,
            'instructor_select',
            array(
                'label' => esc_html__('Select Instructors', 'education-center-pro'),
                'description' => esc_html__('Maximum number of instructors to be shown is 4', 'education-center-pro'),
                'section' => 'instructors_section',
                'choices' => education_center_pro_get_posts('ecp-team', false),
                'multiple' => 4,
            )
        )
    );

    $wp_customize->add_setting(
        'instructor_btn_lbl',
        array(
            'default' => __('Learn More', 'education-center-pro'),
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'instructor_btn_lbl',
        array(
            'type' => 'text',
            'section' => 'instructors_section',
            'label' => __('Learn More Text', 'education-center-pro'),
        )
    );

    $wp_customize->add_setting(
        'instructor_btn_link',
        array(
            'default' => '#',
            'sanitize_callback' => 'esc_url_raw',
        )
    );

    $wp_customize->add_control(
        'instructor_btn_link',
        array(
            'label' => __('Learn More Link', 'education-center-pro'),
            'section' => 'instructors_section',
            'type' => 'text',
        )
    );

    /** About Content */
    $wp_customize->add_setting(
        'instructor_content',
        array(
            'default' => '',
            'sanitize_callback' => 'wp_kses_post',
        )
    );

    $wp_customize->add_control(
        'instructor_content',
        array(
            'section' => 'instructors_section',
            'label' => __('Section Description', 'education-center-pro'),
            'type' => 'textarea',
        )
    );

    $wp_customize->add_setting(
        'post_page_image',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_url_raw'
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'post_page_image',
            array(
                'label' => __('Upload Featured image for posts page', 'education-center-pro'),
                'description' => __('This section is for post page section', 'education-center-pro'),
                'section' => 'misc_settings',
            )
        )
    );

    $wp_customize->add_setting(
        'archive_page_image',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_url_raw'
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'archive_page_image',
            array(
                'label' => __('Upload Featured image for author page', 'education-center-pro'),
                'description' => __('This section is for author section', 'education-center-pro'),
                'section' => 'misc_settings',
            )
        )
    );

    $wp_customize->add_setting(
        'events_archive_image',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_url_raw'
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'events_archive_image',
            array(
                'label' => __('Upload Featured image for events archive page', 'education-center-pro'),
                'description' => __('This section is for events page section', 'education-center-pro'),
                'section' => 'misc_settings',
            )
        )
    );

    $wp_customize->add_setting(
        'search_page_img',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_url_raw'
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'search_page_img',
            array(
                'label' => __('Upload Featured image for search page', 'education-center-pro'),
                'description' => __('This section is for events page section', 'education-center-pro'),
                'section' => 'misc_settings',
            )
        )
    );

    // -----------------------------------Ayush--------------------------------------------------------------
    $wp_customize->add_setting(
        'course_archive_page_img',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_url_raw'
        )
    );

    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'course_archive_page_img',
            array(
                'label' => __('Upload Featured image', 'education-center-pro'),
                'description' => __('This section is for courses archive page section', 'education-center-pro'),
                'section' => 'misc_settings',
            )
        )
    );

    $wp_customize->add_setting(
        'courses_form_shortcode',
        array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'courses_form_shortcode',
        array(
            'section' => 'misc_settings',
            'label' => __('Courses Form Shortcode', 'education-center-pro'),
            'description' => __('Please generate the shortcode from contact form 7 widget', 'education-center-pro'),
            'type' => 'text',
        )
    );
    // -----------------------------------Ayush--------------------------------------------------------------

    /** Gallery Section */
    $wp_customize->add_section(
        'nsta_franchise_gallery_settings',
        array(
            'title' => __('Gallery Section', 'education-center-pro'),
            'priority' => 90,
            'panel' => 'frontpage_settings',
        )
    );

    /** Gallery Post */
    $wp_customize->add_setting(
        'nsta_franchise_gallery_post',
        array(
            'default' => '',
            'sanitize_callback' => 'education_center_pro_sanitize_select'
        )
    );

    $wp_customize->add_control(
        new Education_Center_Pro_Select_Control(
            $wp_customize,
            'nsta_franchise_gallery_post',
            array(
                'label' => __('Select Gallery Post/Page', 'education-center-pro'),
                'description' => __('To create a gallery, create a post or page. Add a gallery in the text editor by clicking on Add Media. Select the created post or page from the dropdown below.', 'education-center-pro'),
                'section' => 'nsta_franchise_gallery_settings',
                'choices' => education_center_pro_get_posts(array('post', 'page')),
            )
        )
    );

    /** Enable/Disable Gallery as Slider */
    $wp_customize->add_setting(
        'nsta_franchise_gallery_as_slider',
        array(
            'default' => true,
            'sanitize_callback' => 'education_center_pro_sanitize_checkbox',
        )
    );

    $wp_customize->add_control(
        new Education_Center_Pro_Toggle_Control(
            $wp_customize,
            'nsta_franchise_gallery_as_slider',
            array(
                'section' => 'nsta_franchise_gallery_settings',
                'label' => __('Gallery as slider?', 'education-center-pro'),
                'description' => __('Enable to make slider gallery same as in free theme.', 'education-center-pro'),
            )
        )
    );
    /** Gallery Section Ends */

    // Partner Section 2
    $wp_customize->add_section(
        'partner_two_sec_home',
        array(
            'title' => esc_html__('Partner Two Section', 'education-center-pro'),
            'priority' => 150,
            'panel' => 'frontpage_settings'
        )
    );

    $wp_customize->add_setting(
        'partner_two_title_home',
        array(
            'default' => __('Our Trusted Partners', 'education-center-pro'),
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'partner_two_title_home',
        array(
            'section' => 'partner_two_sec_home',
            'label' => __('Section Title', 'education-center-pro'),
            'type' => 'text',
        )
    );

    $wp_customize->add_setting(
        'partner_two_subtitle_home',
        array(
            'default' => __('PARTNERS', 'education-center-pro'),
            'sanitize_callback' => 'sanitize_text_field',
        )
    );

    $wp_customize->add_control(
        'partner_two_subtitle_home',
        array(
            'section' => 'partner_two_sec_home',
            'label' => __('Section Subtitle', 'education-center-pro'),
            'type' => 'text',
        )
    );

    $wp_customize->add_setting(
        new Education_Center_Pro_Control_Repeater_Setting(
            $wp_customize,
            'partner_two_repeater_home',
            array(
                'default' => '',
                'sanitize_callback' => array('Education_Center_Pro_Control_Repeater_Setting', 'sanitize_repeater_setting'),
            )
        )
    );

    $wp_customize->add_control(
        new Education_Center_Pro_Control_Repeater(
            $wp_customize,
            'partner_two_repeater_home',
            array(
                'section' => 'partner_two_sec_home',
                'label' => __('Sponsors', 'education-center-pro'),
                'fields' => array(
                    'image' => array(
                        'type' => 'image',
                        'label' => __('Select Image', 'education-center-pro'),
                    ),
                    'link' => array(
                        'type' => 'url',
                        'label' => __('Link', 'education-center-pro'),
                        'description' => __('Example: https://facebook.com', 'education-center-pro'),
                    ),
                    'new_tab' => array(
                        'type' => 'checkbox',
                        'label' => __('Enable to open link in a new tab', 'education-center-pro'),
                    ),
                ),
                'row_label' => array(
                    'type' => 'field',
                    'value' => __('links', 'education-center-pro'),
                    'field' => 'link'
                ),
            )
        )
    );

    $wp_customize->add_setting(
        'courses_tab_label',
        array(
            'default' => '',
            'sanitize_callback' => 'sanitize_text_field',
            'transport' => 'postMessage',
        )
    );

    $wp_customize->add_control(
        'courses_tab_label',
        array(
            'type' => 'text',
            'section' => 'featured_courses_section',
            'label' => __('Courses Tab Label', 'education-center-pro'),
            'priority' => 20
        )
    );

    $wp_customize->add_setting(
        'courses_tab_link',
        array(
            'default' => '',
            'sanitize_callback' => 'esc_url_raw',
        )
    );

    $wp_customize->add_control(
        'courses_tab_link',
        array(
            'label' => __('Courses Tab Link', 'education-center-pro'),
            'section' => 'featured_courses_section',
            'type' => 'text',
            'priority' => 25
        )
    );


    $wp_customize->add_setting(
        'courses_new_tab',
        array(
            'default' => false,
            'sanitize_callback' => 'education_center_pro_sanitize_checkbox'
        )
    );

    $wp_customize->add_control(
        new Education_Center_Pro_Toggle_Control(
            $wp_customize,
            'courses_new_tab',
            array(
                'section' => 'featured_courses_section',
                'label' => __('Enable to open link in a new tab', 'education-center-pro'),
                'priority' => 30
            )
        )
    );
}
add_action('customize_register', 'nsta_franchise_customizer_register');

/**
 * Breadcrumbs
 */
function education_center_pro_top_wrapper()
{
    $page_for_posts_id = get_option('page_for_posts');
    $page_for_posts_obj = get_post($page_for_posts_id);
    $current_category = get_queried_object();
    $archive_page_img = get_theme_mod('archive_page_image');
    $post_thumbnail_id = get_term_meta($current_category->term_id, 'category-image-id', true);
    $course_thumbnail_id = get_term_meta($current_category->term_id, 'thumbnail_id', true);
    $page = get_page_by_title($current_category->name);

    $archive_events_img = get_theme_mod('events_archive_image');
    $search_img = get_theme_mod('search_page_img');
    $course_img = get_theme_mod('course_archive_page_img');


    if (get_post_type() === 'courses' && !is_archive()) {
        $archive_img = get_the_post_thumbnail_url($page->ID);
    } elseif (get_post_type() === 'post') {
        $archive_img = wp_get_attachment_image_url($post_thumbnail_id, 'full');
    } elseif (get_post_type() === 'courses' && is_archive()) {
        $archive_img = wp_get_attachment_image_url($course_thumbnail_id, 'full');
    }
    ;

    $post_page_img = get_theme_mod('post_page_image');
    $banner_img = get_post_meta(get_the_ID(), 'post_banner_img', true);
    $banner_img = explode(',', $banner_img);
    $first_img = $banner_img[0];
    $classes = get_body_class();

    if (!empty($first_img) && is_singular()) {
        $ban_img = wp_get_attachment_url($first_img);
        $feat_image = 'style="background-image: url(' . esc_url($ban_img) . ')"';
    } elseif (is_home() && !is_front_page()) {
        $feat_image = 'style="background-image: url(' . esc_url($post_page_img) . ')"';
    } elseif (is_archive() && !(is_author() || is_date() || in_array('post-type-archive-tribe_events', $classes) || in_array('post-type-archive-courses', $classes))) {
        $feat_image = 'style="background-image: url(' . esc_url($archive_img) . ')"';
    } elseif (is_archive() && !(is_author() || is_date() || in_array('post-type-archive-tribe_events', $classes) || in_array('post-type-archive-courses', $classes))) {
        $feat_image = 'style="background-image: url(' . esc_url($archive_img) . ')"';
    } elseif (is_archive() && (is_author() || is_date())) {
        $feat_image = 'style="background-image: url(' . esc_url($archive_page_img) . ')"';
    } elseif (in_array('post-type-archive-tribe_events', $classes)) {
        $feat_image = 'style="background-image: url(' . esc_url($archive_events_img) . ')"';
    } elseif (is_search()) {
        $feat_image = 'style="background-image: url(' . esc_url($search_img) . ')"';
    } elseif (in_array('post-type-archive-courses', $classes)) {
        $feat_image = 'style="background-image: url(' . esc_url($course_img) . ')"';
    } else {
        $feat_image = '';
    }

    if ((is_archive() || is_search() || is_404() || is_singular() || is_home()) && !is_front_page()) { ?>
        <div class="breadcrumb-wrapper" <?php echo $feat_image; ?>>
            <div class="container">
                <?php if (is_search()) { ?>
                    <header class="entry-header">
                        <h1 class="page-title">
                            <?php printf(esc_html('Search Results For %s', 'education_center_pro'), get_search_query()); ?>
                        </h1>
                    </header>
                    <?php
                } elseif (is_archive()) {
                    if (is_author() || is_category() || is_archive('courses')) {
                        the_archive_title('<h1 class="page-title">', '</h1>');
                    }
                } elseif (is_singular()) {
                    if (is_page('team') || is_page_template()) {
                        the_title('<h1 class="page-title">', '</h1>');
                    } elseif (is_single() && 'post' != get_post_type()) {
                        the_title('<span class="page-title">', '</span>');
                    } else {
                        the_title('<span class="page-title">', '</span>');
                    }
                } elseif (is_404()) { ?>
                    <header class="entry-header">
                        <span class="page-title"><?php esc_html_e('Error page', 'education-center-pro'); ?></span>
                    </header>
                <?php } elseif (is_home() && !is_front_page()) { ?>
                    <header class="entry-header">
                        <span class="page-title"><?php single_post_title(); ?></span>
                    </header>
                <?php }
                education_center_pro_breadcrumb();
                if (is_home() && !is_front_page()) {
                    echo apply_filters('the_content', $page_for_posts_obj->post_content);
                } elseif (is_category() || (get_post_type() === 'courses' && is_archive())) {
                    echo category_description($current_category->term_id);
                } else {
                    the_excerpt();
                } ?>
            </div>
        </div>
    <?php }
}

function education_center_pro_instructor_section($title, $subtitle, $instructor_no)
{
    $instructor_btn = get_theme_mod('instructor_btn_lbl', __('Learn More', 'education-center-pro'));
    $instructor_link = get_theme_mod('instructor_btn_link', '#');
    $content = get_theme_mod('instructor_content');
    $instructors = get_theme_mod('instructor_select');
    ?>
    <section class="team" id="instructor-section">
        <div class="container">
            <?php if ($title || $subtitle) { ?>
                <div class="team-wrapper">
                    <div class="team-left">
                        <div class="section-header">
                            <?php if ($subtitle)
                                echo '<span class="section-header__info">' . esc_html($subtitle) . '</span>';
                            if ($title)
                                echo '<h2 class="section-header__title">' . esc_html($title) . '</h2>';
                            if ($content)
                                echo '<span class="content">' . wp_kses_post(wpautop($content)) . '</span>'; ?>
                        </div>
                        <?php if ($instructor_btn && $instructor_link)
                            echo '<a href="' . esc_url($instructor_link) . '" class="btn btn-lg btn-primary">' . esc_html($instructor_btn) . '<span class="btn-arrow"></span></a>'; ?>
                    </div>
                <?php }
            if ($instructors) {
                $args = array(
                    'post_type' => 'ecp-team',
                    'post_status' => 'publish',
                    'posts_per_page' => 4,
                    'include' => $instructors
                );
                $inst_qry = new WP_Query($args);
                if ($inst_qry->have_posts()) { ?>
                        <div class="team-right">
                            <?php
                            while ($inst_qry->have_posts()) {
                                $inst_qry->the_post();
                                $socials = get_post_meta(get_the_ID(), '_education_center_pro_social', true); //Getting the ID inside the loop
                                $designation = get_post_meta(get_the_ID(), '_education_center_pro_designation', true);
                                ?>
                                <div class="team-single">
                                    <div class="post-thumbnail">
                                        <a href="<?php the_permalink(); ?>">
                                            <?php if (has_post_thumbnail()) {
                                                the_post_thumbnail('education-center-pro-child-instructors', array('itemprop' => 'image'));
                                            } else {
                                                education_center_pro_get_fallback_svg('education-center-pro-child-instructors');
                                            } ?>
                                        </a>
                                        <div class="social-wrapper">
                                            <div class="share">
                                                <!-- <img src="<?php echo get_stylesheet_directory_uri() . '/assets/img/share.png'; ?>" alt=""> -->
                                                <?php if ($socials)
                                                    education_center_pro_social_profiles($socials); ?>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="teams-details">
                                        <?php
                                        the_title('<a href="' . esc_url(get_permalink()) . '"> <h3 class="team-title">', '</a></h3>');
                                        ?>
                                        <div class="team-exp">
                                            <?php if ($designation)
                                                echo esc_html($designation); ?>
                                        </div>
                                    </div>
                                </div>
                            <?php }
                            wp_reset_query();
                            ?>
                        </div>
                    </div>
                    <?php
                }
            } ?>
        </div>
    </section>
<?php }

function education_center_pro_customize_register_home_sort($wp_customize)
{

    /** Social Settings */
    $wp_customize->add_section(
        'sort_home_sections',
        array(
            'title' => __('Sort Section', 'education-center-pro'),
            'priority' => 150,
            'panel' => 'frontpage_settings',
        )
    );

    /** Sort Front Page Section Section */
    $wp_customize->add_setting(
        'home_sort',
        array(
            'default' => array('banner', 'banner-box', 'about', 'counter', 'course-feature', 'featured', 'blocks', 'franchise', 'cta', 'instructor', 'event', 'blog', 'services', 'cta2', 'featured2', 'cta3', 'faq', 'video', 'testimonial', 'partner', 'partner2'),
            'sanitize_callback' => 'education_center_pro_sanitize_sortable',
        )
    );

    $wp_customize->add_control(
        new Education_Center_Pro_Sortable_Control(
            $wp_customize,
            'home_sort',
            array(
                'section' => 'sort_home_sections',
                'label' => __('Sort Sections', 'education-center-pro'),
                'description' => __('Sort or toggle Default Homepage page sections.', 'education-center-pro'),
                'choices' => array(
                    'banner' => __('Banner Section', 'education-center-pro'),
                    'banner-box' => __('Banner Box Section', 'education-center-pro'),
                    'about' => __('About Section', 'education-center-pro'),
                    'counter' => __('Counter Section', 'education-center-pro'),
                    'course-feature' => __('Course Feature Section', 'education-center-pro'),
                    'featured' => __('Featured Section', 'education-center-pro'),
                    'blocks' => __('Blocks Section', 'education-center-pro'),
                    'franchise' => __('Franchise Section', 'education-center-pro'),
                    'cta' => __('CTA Section', 'education-center-pro'),
                    'instructor' => __('Instructors Section', 'education-center-pro'),
                    'event' => __('Events Section', 'education-center-pro'),
                    'blog' => __('Blog Section', 'education-center-pro'),
                    'services' => __('Services Section', 'education-center-pro'),
                    'cta2' => __('CTA Two Section', 'education-center-pro'),
                    'featured2' => __('Featured Two Section', 'education-center-pro'),
                    'cta3' => __('CTA Three Section', 'education-center-pro'),
                    'faq' => __('FAQ Section', 'education-center-pro'),
                    'video' => __('Featured Video Section', 'education-center-pro'),
                    'testimonial' => __('Testimonial Section', 'education-center-pro'),
                    'partner' => __('Partner Section', 'education-center-pro'),
                    'partner2' => __('Partner Two Section', 'education-center-pro'),
                ),
            )
        )
    );
}
// ================================

// =================================
function education_center_pro_social_icons_svg_list($social)
{

    if (!$social) {
        return;
    }
    switch ($social) {
        case 'facebook':
            return '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M14.1667 2.91671C14.1667 2.8062 14.1228 2.70022 14.0446 2.62208C13.9665 2.54394 13.8605 2.50004 13.75 2.50004H11.6667C10.6176 2.44779 9.5905 2.81287 8.80977 3.51553C8.02904 4.21818 7.55815 5.20129 7.5 6.25004V8.50004H5.41667C5.30616 8.50004 5.20018 8.54394 5.12204 8.62208C5.0439 8.70022 5 8.8062 5 8.91671V11.0834C5 11.1939 5.0439 11.2999 5.12204 11.378C5.20018 11.4561 5.30616 11.5 5.41667 11.5H7.5V17.0834C7.5 17.1939 7.5439 17.2999 7.62204 17.378C7.70018 17.4561 7.80616 17.5 7.91667 17.5H10.4167C10.5272 17.5 10.6332 17.4561 10.7113 17.378C10.7894 17.2999 10.8333 17.1939 10.8333 17.0834V11.5H13.0167C13.1093 11.5014 13.1998 11.4718 13.2737 11.4159C13.3477 11.3601 13.4009 11.2812 13.425 11.1917L14.025 9.02504C14.0416 8.96348 14.0438 8.89893 14.0315 8.83637C14.0192 8.77381 13.9927 8.7149 13.9541 8.66419C13.9155 8.61347 13.8657 8.5723 13.8086 8.54384C13.7516 8.51539 13.6888 8.5004 13.625 8.50004H10.8333V6.25004C10.8541 6.04377 10.9509 5.85264 11.105 5.71396C11.2591 5.57527 11.4594 5.49901 11.6667 5.50004H13.75C13.8605 5.50004 13.9665 5.45615 14.0446 5.37801C14.1228 5.29987 14.1667 5.19388 14.1667 5.08338V2.91671Z" />
            </svg>';
            break;

        case 'twitter':
            return '<svg
            class="st-icon"
            width="15px"
            height="15px"
            viewBox="0 0 20 20"
            aria-label="Twitter Icon">
                <path d="M20,3.8c-0.7,0.3-1.5,0.5-2.4,0.6c0.8-0.5,1.5-1.3,1.8-2.3c-0.8,0.5-1.7,0.8-2.6,1c-0.7-0.8-1.8-1.3-3-1.3c-2.3,0-4.1,1.8-4.1,4.1c0,0.3,0,0.6,0.1,0.9C6.4,6.7,3.4,5.1,1.4,2.6C1,3.2,0.8,3.9,0.8,4.7c0,1.4,0.7,2.7,1.8,3.4C2,8.1,1.4,7.9,0.8,7.6c0,0,0,0,0,0.1c0,2,1.4,3.6,3.3,4c-0.3,0.1-0.7,0.1-1.1,0.1c-0.3,0-0.5,0-0.8-0.1c0.5,1.6,2,2.8,3.8,2.8c-1.4,1.1-3.2,1.8-5.1,1.8c-0.3,0-0.7,0-1-0.1c1.8,1.2,4,1.8,6.3,1.8c7.5,0,11.7-6.3,11.7-11.7c0-0.2,0-0.4,0-0.5C18.8,5.3,19.4,4.6,20,3.8z" />
            </svg>';
            break;

        case 'instagram':
            return '<svg width="15px" height="15px" viewBox="0 0 256 256" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" preserveAspectRatio="xMidYMid" aria-label="Instagram Icon">
            <g>
                <path d="M127.999746,23.06353 C162.177385,23.06353 166.225393,23.1936027 179.722476,23.8094161 C192.20235,24.3789926 198.979853,26.4642218 203.490736,28.2166477 C209.464938,30.5386501 213.729395,33.3128586 218.208268,37.7917319 C222.687141,42.2706052 225.46135,46.5350617 227.782844,52.5092638 C229.535778,57.0201472 231.621007,63.7976504 232.190584,76.277016 C232.806397,89.7746075 232.93647,93.8226147 232.93647,128.000254 C232.93647,162.177893 232.806397,166.225901 232.190584,179.722984 C231.621007,192.202858 229.535778,198.980361 227.782844,203.491244 C225.46135,209.465446 222.687141,213.729903 218.208268,218.208776 C213.729395,222.687649 209.464938,225.461858 203.490736,227.783352 C198.979853,229.536286 192.20235,231.621516 179.722476,232.191092 C166.227425,232.806905 162.179418,232.936978 127.999746,232.936978 C93.8200742,232.936978 89.772067,232.806905 76.277016,232.191092 C63.7971424,231.621516 57.0196391,229.536286 52.5092638,227.783352 C46.5345536,225.461858 42.2700971,222.687649 37.7912238,218.208776 C33.3123505,213.729903 30.538142,209.465446 28.2166477,203.491244 C26.4637138,198.980361 24.3784845,192.202858 23.808908,179.723492 C23.1930946,166.225901 23.0630219,162.177893 23.0630219,128.000254 C23.0630219,93.8226147 23.1930946,89.7746075 23.808908,76.2775241 C24.3784845,63.7976504 26.4637138,57.0201472 28.2166477,52.5092638 C30.538142,46.5350617 33.3123505,42.2706052 37.7912238,37.7917319 C42.2700971,33.3128586 46.5345536,30.5386501 52.5092638,28.2166477 C57.0196391,26.4642218 63.7971424,24.3789926 76.2765079,23.8094161 C89.7740994,23.1936027 93.8221066,23.06353 127.999746,23.06353 M127.999746,0 C93.2367791,0 88.8783247,0.147348072 75.2257637,0.770274749 C61.601148,1.39218523 52.2968794,3.55566141 44.1546281,6.72008828 C35.7374966,9.99121548 28.5992446,14.3679613 21.4833489,21.483857 C14.3674532,28.5997527 9.99070739,35.7380046 6.71958019,44.1551362 C3.55515331,52.2973875 1.39167714,61.6016561 0.769766653,75.2262718 C0.146839975,88.8783247 0,93.2372872 0,128.000254 C0,162.763221 0.146839975,167.122183 0.769766653,180.774236 C1.39167714,194.398852 3.55515331,203.703121 6.71958019,211.845372 C9.99070739,220.261995 14.3674532,227.400755 21.4833489,234.516651 C28.5992446,241.632547 35.7374966,246.009293 44.1546281,249.28042 C52.2968794,252.444847 61.601148,254.608323 75.2257637,255.230233 C88.8783247,255.85316 93.2367791,256 127.999746,256 C162.762713,256 167.121675,255.85316 180.773728,255.230233 C194.398344,254.608323 203.702613,252.444847 211.844864,249.28042 C220.261995,246.009293 227.400247,241.632547 234.516143,234.516651 C241.632039,227.400755 246.008785,220.262503 249.279912,211.845372 C252.444339,203.703121 254.607815,194.398852 255.229725,180.774236 C255.852652,167.122183 256,162.763221 256,128.000254 C256,93.2372872 255.852652,88.8783247 255.229725,75.2262718 C254.607815,61.6016561 252.444339,52.2973875 249.279912,44.1551362 C246.008785,35.7380046 241.632039,28.5997527 234.516143,21.483857 C227.400247,14.3679613 220.261995,9.99121548 211.844864,6.72008828 C203.702613,3.55566141 194.398344,1.39218523 180.773728,0.770274749 C167.121675,0.147348072 162.762713,0 127.999746,0 Z M127.999746,62.2703115 C91.698262,62.2703115 62.2698034,91.69877 62.2698034,128.000254 C62.2698034,164.301738 91.698262,193.730197 127.999746,193.730197 C164.30123,193.730197 193.729689,164.301738 193.729689,128.000254 C193.729689,91.69877 164.30123,62.2703115 127.999746,62.2703115 Z M127.999746,170.667175 C104.435741,170.667175 85.3328252,151.564259 85.3328252,128.000254 C85.3328252,104.436249 104.435741,85.3333333 127.999746,85.3333333 C151.563751,85.3333333 170.666667,104.436249 170.666667,128.000254 C170.666667,151.564259 151.563751,170.667175 127.999746,170.667175 Z M211.686338,59.6734287 C211.686338,68.1566129 204.809755,75.0337031 196.326571,75.0337031 C187.843387,75.0337031 180.966297,68.1566129 180.966297,59.6734287 C180.966297,51.1902445 187.843387,44.3136624 196.326571,44.3136624 C204.809755,44.3136624 211.686338,51.1902445 211.686338,59.6734287 Z" ></path>
            </g>
            </svg>';
            break;

        case 'pinterest':
            return '<svg
            class="st-icon"
            width="20px"
            height="20px"
            viewBox="0 0 20 20"
            aria-label="Pinterest Icon">
                <path d="M10,0C4.5,0,0,4.5,0,10c0,4.1,2.5,7.6,6,9.2c0-0.7,0-1.5,0.2-2.3c0.2-0.8,1.3-5.4,1.3-5.4s-0.3-0.6-0.3-1.6c0-1.5,0.9-2.6,1.9-2.6c0.9,0,1.3,0.7,1.3,1.5c0,0.9-0.6,2.3-0.9,3.5c-0.3,1.1,0.5,1.9,1.6,1.9c1.9,0,3.2-2.4,3.2-5.3c0-2.2-1.5-3.8-4.2-3.8c-3,0-4.9,2.3-4.9,4.8c0,0.9,0.3,1.5,0.7,2C6,12,6.1,12.1,6,12.4c0,0.2-0.2,0.6-0.2,0.8c-0.1,0.3-0.3,0.3-0.5,0.3c-1.4-0.6-2-2.1-2-3.8c0-2.8,2.4-6.2,7.1-6.2c3.8,0,6.3,2.8,6.3,5.7c0,3.9-2.2,6.9-5.4,6.9c-1.1,0-2.1-0.6-2.4-1.2c0,0-0.6,2.3-0.7,2.7c-0.2,0.8-0.6,1.5-1,2.1C8.1,19.9,9,20,10,20c5.5,0,10-4.5,10-10C20,4.5,15.5,0,10,0z"/>
            </svg>';
            break;

        case 'digg':
            return '<svg
            class="st-icon"
            width="20px"
            height="20px"
            aria-label="Digg Icon"
            viewBox="0 0 512 512" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M81.7 172.3H0V346.7H132.7V96H81.7V172.3V172.3ZM81.7 305.7H50.9V213.4H81.7V305.7ZM378.9 172.3V346.7H460.7V375.2H378.9V416H512V172.3H378.9V172.3ZM460.7 305.7H429.9V213.4H460.7V305.7ZM225.1 346.7H307.2V375.2H225.1V416H358.4V172.3H225.1V346.7ZM276.3 213.4H307.1V305.7H276.3V213.4ZM153.3 96H204.6V147H153.3V96ZM153.3 172.3H204.6V346.7H153.3V172.3Z" fill="black"/>
            </svg>';
            break;

        case 'telegram':
            return '<svg
            width="20px"
            height="20px"
            aria-label="Telegram Icon"
            viewBox="0 0 448 512" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M446.7 98.6L379.1 417.4C374 439.9 360.7 445.5 341.8 434.9L238.8 359L189.1 406.8C183.6 412.3 179 416.9 168.4 416.9L175.8 312L366.7 139.5C375 132.1 364.9 128 353.8 135.4L117.8 284L16.1998 252.2C-5.90022 245.3 -6.30022 230.1 20.7998 219.5L418.2 66.4C436.6 59.5 452.7 70.5 446.7 98.6V98.6Z" fill="black"/>
            </svg>';
            break;

        case 'getpocket':
            return '<svg
            width="20px"
            height="20px"
            aria-label="GetPocket Icon"
            viewBox="0 0 448 512" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M407.6 64H40.6C18.5 64 0 82.5 0 104.6V239.8C0 364.5 99.7 464 224.2 464C348.2 464 448 364.5 448 239.8V104.6C448 82.2 430.3 64 407.6 64V64ZM245.6 332.5C233.2 344.3 214.2 343.6 203.2 332.5C89.5 223.6 88.3 227.4 88.3 209.3C88.3 192.4 102.1 178.6 119 178.6C136 178.6 135.1 182.4 224.2 267.9C314.8 181 312.8 178.6 329.7 178.6C346.6 178.6 360.4 192.4 360.4 209.3C360.4 227.1 357.5 225 245.6 332.5V332.5Z" fill="black"/>
            </svg>';
            break;

        case 'dribbble':
            return '<svg
            class="st-icon"
            width="20"
            height="20"
            viewBox="0 0 20 20"
            aria-label="Dribbble Icon">
                <path d="M10,0C4.5,0,0,4.5,0,10c0,5.5,4.5,10,10,10c5.5,0,10-4.5,10-10C20,4.5,15.5,0,10,0 M16.1,5.2c1,1.2,1.6,2.8,1.7,4.4c-1.1-0.2-2.2-0.4-3.2-0.4v0h0c-0.8,0-1.6,0.1-2.3,0.2c-0.2-0.4-0.3-0.8-0.5-1.2C13.4,7.6,14.9,6.6,16.1,5.2 M10,2.2c1.8,0,3.5,0.6,4.9,1.7c-1,1.2-2.4,2.1-3.8,2.7c-1-2-2-3.4-2.7-4.3C8.9,2.3,9.4,2.2,10,2.2 M6.6,3c0.5,0.6,1.6,2,2.8,4.2C7,8,4.6,8.1,3.2,8.1c0,0-0.1,0-0.1,0h0c-0.2,0-0.4,0-0.6,0C3,5.9,4.5,4,6.6,3 M2.2,10c0,0,0-0.1,0-0.1c0.2,0,0.5,0,0.9,0h0c1.6,0,4.3-0.1,7.1-1c0.2,0.3,0.3,0.7,0.4,1c-1.9,0.6-3.3,1.6-4.4,2.6c-1,0.9-1.7,1.9-2.2,2.5C2.9,13.7,2.2,11.9,2.2,10 M10,17.8c-1.7,0-3.3-0.6-4.6-1.5c0.3-0.5,0.9-1.3,1.8-2.2c1-0.9,2.3-1.9,4.1-2.5c0.6,1.7,1.1,3.6,1.5,5.7C11.9,17.6,11,17.8,10,17.8M14.4,16.4c-0.4-1.9-0.9-3.7-1.4-5.2c0.5-0.1,1-0.1,1.6-0.1h0h0h0c0.9,0,2,0.1,3.1,0.4C17.3,13.5,16.1,15.3,14.4,16.4"/>
            </svg>';
            break;

        case 'behance':
            return '<svg
            class="st-icon"
            width="20"
            height="20"
            viewBox="0 0 20 20"
            aria-label="Behance Icon">
                <path d="M15.2,10.3h-2.7c0,0,0.2-1.3,1.5-1.3C15.2,9,15.2,10.3,15.2,10.3z M7.7,10.3H5.3v2.2h2.2c0,0,0.1,0,0.2,0c0.3,0,1-0.1,1-1.1C8.6,10.3,7.7,10.3,7.7,10.3zM20,10c0,5.5-4.5,10-10,10C4.5,20,0,15.5,0,10S4.5,0,10,0C15.5,0,20,4.5,20,10zM12.1,7.2h3.4v-1h-3.4V7.2z M8.8,9.5c0,0,1.3-0.1,1.3-1.6S9,5.7,7.7,5.7H5.3H5.2H3.4V14h1.8h0.1h2.4c0,0,2.6,0.1,2.6-2.5C10.4,11.5,10.5,9.5,8.8,9.5zM13.9,7.8c-3.2,0-3.2,3.2-3.2,3.2s-0.2,3.2,3.2,3.2c0,0,2.9,0.2,2.9-2.2h-1.5c0,0,0,0.9-1.3,0.9c0,0-1.5,0.1-1.5-1.5h4.3C16.8,11.4,17.3,7.8,13.9,7.8z M8.3,8c0-0.9-0.6-0.9-0.6-0.9H7.4H5.3V9h2.3C8,9,8.3,8.9,8.3,8z"/>
            </svg>';
            break;

        case 'unsplash':
            return '<svg
            class="st-icon"
            width="20"
            height="20"
            viewBox="0 0 20 20"
            aria-label="Unsplash Icon">
                <path d="M6.2 5.6V0h7.5v5.6H6.2zm7.6 3.2H20V20H0V8.8h6.2v5.6h7.5V8.8z"/>
            </svg>';
            break;

        case 'five-hundred-px':
            return '<svg
            class="st-icon"
            width="20"
            height="20"
            viewBox="0 0 20 20"
            aria-label="500PX Icon">
                <path d="M17.7 17.3c-.9.9-1.9 1.6-3 2-1.1.5-2.3.7-3.5.7-1.2 0-2.4-.2-3.5-.7-1.1-.5-2.1-1.1-2.9-2-.8-.8-1.5-1.8-2-2.9-.3-.8-.5-1.5-.6-2.1 0-.2.1-.3.5-.4.4-.1.6 0 .6.2.1.7.3 1.3.5 1.8.4.9.9 1.8 1.7 2.5.7.7 1.6 1.3 2.5 1.7 1 .4 2 .6 3.1.6s2.1-.2 3.1-.6c1-.4 1.8-1 2.5-1.7l.1-.1c.1-.1.2-.1.3-.1.1 0 .2.1.4.2.3.5.3.7.2.9zm-5.3-6.9l-.7.7.7.7c.2.2.1.3-.1.5-.1.1-.2.2-.4.2-.1 0-.1 0-.2-.1l-.7-.7-.7.7s-.1.1-.2.1-.2-.1-.3-.2c-.1-.1-.2-.2-.2-.3 0-.1 0-.1.1-.2l.7-.7-.7-.7c-.1-.1-.1-.3.2-.5.1-.1.2-.2.3-.2 0 0 .1 0 .1.1l.7.7.7-.7c.1-.1.3-.1.5.1.3.2.4.4.2.5zm5.3.6c0 .9-.2 1.7-.5 2.5s-.8 1.5-1.4 2.1c-.6.6-1.3 1.1-2.1 1.4-.8.3-1.6.5-2.5.5-.9 0-1.7-.2-2.5-.5s-1.5-.8-2.1-1.4c-.6-.6-1.1-1.3-1.4-2.1l-.2-.4c-.1-.2.1-.4.5-.5.4-.1.6-.1.7.1.3.7.6 1.4 1.1 1.9v-3.8c0-1 .4-1.9 1.1-2.6.8-.8 1.7-1.1 2.8-1.1 1.1 0 2 .4 2.8 1.1.8.8 1.2 1.7 1.2 2.8 0 1.1-.4 2-1.2 2.8-.8.8-1.7 1.2-2.8 1.2-.4 0-.8-.1-1.2-.2-.2-.1-.3-.3-.1-.7.1-.4.3-.5.5-.5h.2c.1 0 .2 0 .4.1s.3 0 .3 0c.8 0 1.4-.3 2-.8.5-.5.8-1.2.8-1.9 0-.8-.3-1.4-.8-1.9s-1.2-.8-2-.8-1.5.3-2 .9c-.7.6-.9 1.2-.9 1.8v4.6c.8.5 1.7.7 2.7.7.7 0 1.4-.1 2.1-.4.7-.3 1.2-.7 1.7-1.2s.9-1.1 1.2-1.7c.3-.7.4-1.3.4-2 0-1.5-.5-2.7-1.6-3.8-1-1-2.3-1.6-3.8-1.6s-2.8.5-3.8 1.6c-.4.4-.7.8-.8 1l-.2.2s-.1.1-.2.1h-.4c-.2 0-.3-.1-.4-.2S5 8.1 5 8V.4c0-.1 0-.2.1-.3s.2-.1.4-.1h9.8c.2 0 .3.2.3.6s-.1.6-.3.6H6.2v5.4c.3-.3.7-.6 1.2-.9.4-.3.8-.6 1.2-.7.8-.3 1.7-.5 2.6-.5.9 0 1.7.2 2.5.5s1.5.8 2.1 1.4c.6.6 1.1 1.3 1.4 2.1.3.8.5 1.7.5 2.5zm-.4-6.4c.1.1.1.1.1.2s0 .1-.1.2l-.2.2c-.2.2-.3.3-.4.3-.1 0-.1 0-.2-.1-.8-.7-1.6-1.2-2.3-1.5-1-.4-2-.6-3.1-.6-1 0-2 .2-2.9.5-.1.1-.3 0-.4-.4-.1-.2-.1-.3-.1-.4 0-.1.1-.2.2-.2 1-.4 2.1-.6 3.3-.6 1.2 0 2.4.2 3.5.7 1 .4 1.9 1 2.6 1.7z"/>
            </svg>';
            break;

        case 'linkedin':
            return '<svg
            class="st-icon"
            width="20px"
            height="20px"
            viewBox="0 0 20 20"
            aria-label="LinkedIn Icon">
                <path d="M18.6,0H1.4C0.6,0,0,0.6,0,1.4v17.1C0,19.4,0.6,20,1.4,20h17.1c0.8,0,1.4-0.6,1.4-1.4V1.4C20,0.6,19.4,0,18.6,0z M6,17.1h-3V7.6h3L6,17.1L6,17.1zM4.6,6.3c-1,0-1.7-0.8-1.7-1.7s0.8-1.7,1.7-1.7c0.9,0,1.7,0.8,1.7,1.7C6.3,5.5,5.5,6.3,4.6,6.3z M17.2,17.1h-3v-4.6c0-1.1,0-2.5-1.5-2.5c-1.5,0-1.8,1.2-1.8,2.5v4.7h-3V7.6h2.8v1.3h0c0.4-0.8,1.4-1.5,2.8-1.5c3,0,3.6,2,3.6,4.5V17.1z"/>
            </svg>';
            break;

        case 'wordpress':
            return '<svg
            class="st-icon"
            width="20px"
            height="20px"
            viewBox="0 0 20 20"
            aria-label="WordPress Icon">
                <path d="M1.9 4.1C3.7 1.6 6.7 0 10 0c2.4 0 4.6.9 6.3 2.3-.7.2-1.2 1-1.2 1.7 0 .9.5 1.6 1 2.4.5.7.9 1.6.9 2.9 0 .9-.3 2-.8 3.4l-1 3.5-3.8-11.3c.6 0 1.2-.1 1.2-.1.6 0 .5-.8 0-.8 0 0-1.7.1-2.8.1-1 0-2.7-.1-2.7-.1-.6 0-.7.8-.1.8 0 0 .5.1 1.1.1l1.6 4.4-2.3 6.8L3.7 4.9c.6 0 1.2-.1 1.2-.1.5 0 .4-.8-.1-.8 0 0-1.7.1-2.9.1.1 0 .1 0 0 0zM.8 6.2C.3 7.4 0 8.6 0 10c0 3.9 2.2 7.2 5.4 8.9L.8 6.2zm9.4 4.5l-3 8.9c.9.3 1.8.4 2.8.4 1.2 0 2.3-.2 3.4-.6l-3.2-8.7zm9-4.6c0 1-.2 2.2-.8 3.6l-3 8.8c2.8-1.8 4.6-4.9 4.6-8.4 0-1.5-.3-2.8-.8-4z"/>
            </svg>';
            break;

        case 'parler':
            return '<svg
            class="st-icon"
            width="20px"
            height="20px"
            viewBox="0 0 20 20"
            aria-label="Parler Icon">
                <path d="M11.7,16.7h-5V15c0-0.9,0.7-1.6,1.6-1.6h3.4c2.8,0,5-2.2,5-5s-2.2-5-5-5h0l-1.1,0H0C0,1.5,1.5,0,3.3,0h7.3l1.1,0C16.3,0,20,3.8,20,8.4S16.3,16.7,11.7,16.7z M3.3,20C1.5,20,0,18.5,0,16.7V9.9c0-1.8,1.4-3.2,3.2-3.2h8.4c0.9,0,1.7,0.7,1.7,1.7c0,0.9-0.7,1.7-1.7,1.7H5c-0.9,0-1.6,0.7-1.6,1.6V20z"/>
            </svg>';
            break;

        case 'mastodon':
            return '<svg
            class="st-icon"
            width="20px"
            height="20px"
            viewBox="0 0 20 20"
            aria-label="Mastodon Icon">
                <path d="M19.3 6.6c0-4.3-2.8-5.6-2.8-5.6C13.7-.3 6.3-.3 3.5 1 3.5 1 .7 2.3.7 6.6c0 5.2-.3 11.6 4.7 12.9 1.8.5 3.4.6 4.6.5 2.3-.1 3.5-.8 3.5-.8l-.1-1.6s-1.6.5-3.4.5c-1.8-.1-3.7-.2-4-2.4v-.6c3.8.9 7.1.4 8 .3 2.5-.3 4.7-1.8 5-3.3.4-2.3.3-5.5.3-5.5zM16 12.2h-2.1V7.1c0-2.2-2.9-2.3-2.9.3v2.8H9V7.4c0-2.6-2.9-2.5-2.9-.3v5.1H4c0-5.4-.2-6.6.8-7.8C6 3.1 8.4 3 9.5 4.6l.5.9.5-.9c1.1-1.6 3.5-1.5 4.7-.3 1 1.3.8 2.4.8 7.9z"/>
            </svg>';
            break;

        case 'medium':
            return '<svg
            class="st-icon"
            width="20"
            height="20"
            viewBox="0 0 20 20"
            aria-label="Medium Icon">
                <path d="M2.4,5.3c0-0.2-0.1-0.5-0.3-0.7L0.3,2.4V2.1H6l4.5,9.8l3.9-9.8H20v0.3l-1.6,1.5c-0.1,0.1-0.2,0.3-0.2,0.4v11.2c0,0.2,0,0.3,0.2,0.4l1.6,1.5v0.3h-7.8v-0.3l1.6-1.6c0.2-0.2,0.2-0.2,0.2-0.4V6.5L9.4,17.9H8.8L3.6,6.5v7.6c0,0.3,0.1,0.6,0.3,0.9L6,17.6v0.3H0v-0.3L2.1,15c0.2-0.2,0.3-0.6,0.3-0.9V5.3z"/>
            </svg>';
            break;

        case 'slack':
            return '<svg
            class="st-icon"
            width="20"
            height="20"
            viewBox="0 0 20 20"
            aria-label="Slack Icon">
                <path d="M7.4,0C6.2,0,5.2,1,5.2,2.2s1,2.2,2.2,2.2h2.2V2.2C9.6,1,8.6,0,7.4,0zM12.6,0c-1.2,0-2.2,1-2.2,2.2v5.2c0,1.2,1,2.2,2.2,2.2s2.2-1,2.2-2.2V2.2C14.8,1,13.8,0,12.6,0z M2.2,5.2C1,5.2,0,6.2,0,7.4s1,2.2,2.2,2.2h5.2c1.2,0,2.2-1,2.2-2.2s-1-2.2-2.2-2.2H2.2zM17.8,5.2c-1.2,0-2.2,1-2.2,2.2v2.2h2.2c1.2,0,2.2-1,2.2-2.2S19,5.2,17.8,5.2z M2.2,10.4c-1.2,0-2.2,1-2.2,2.2s1,2.2,2.2,2.2s2.2-1,2.2-2.2v-2.2H2.2zM7.4,10.4c-1.2,0-2.2,1-2.2,2.2v5.2c0,1.2,1,2.2,2.2,2.2s2.2-1,2.2-2.2v-5.2C9.6,11.4,8.6,10.4,7.4,10.4z M12.6,10.4c-1.2,0-2.2,1-2.2,2.2s1,2.2,2.2,2.2h5.2c1.2,0,2.2-1,2.2-2.2s-1-2.2-2.2-2.2H12.6zM10.4,15.7v2.2c0,1.2,1,2.2,2.2,2.2s2.2-1,2.2-2.2c0-1.2-1-2.2-2.2-2.2H10.4z"/>
            </svg>';
            break;

        case 'codepen':
            return '<svg
            class="st-icon"
            width="20"
            height="20"
            viewBox="0 0 20 20"
            aria-label="CodePen Icon">
                <path d="M10,0L0,6.4v7.3L10,20l10-6.4V6.4L10,0z M10,12l-2.8-2L10,8.1l2.8,1.9L10,12z M11,6.5V2.8l6.4,4.1l-2.9,2L11,6.5z M9,6.5L5.5,8.9l-2.9-2L9,2.8V6.5z M3.9,10l-1.9,1.3V8.7L3.9,10z M5.5,11.2L9,13.6v3.5l-6.4-4.1L5.5,11.2z M11,13.6l3.5-2.5l2.8,1.9L11,17.2V13.6z M16.1,10l1.9-1.4v2.7L16.1,10z"/>
            </svg>';
            break;

        case 'reddit':
            return '<svg
            class="st-icon"
            width="20px"
            height="20px"
            viewBox="0 0 20 20"
            aria-label="Reddit Icon">
                <path d="M11.7,0.9c-0.9,0-2,0.7-2.1,3.9c0.1,0,0.3,0,0.4,0c0.2,0,0.3,0,0.5,0c0.1-1.9,0.6-3.1,1.3-3.1c0.3,0,0.5,0.2,0.8,0.5c0.4,0.4,0.9,0.9,1.8,1.1c0-0.1,0-0.2,0-0.4c0-0.2,0-0.4,0.1-0.5c-0.6-0.2-0.9-0.5-1.2-0.8C12.8,1.3,12.4,0.9,11.7,0.9z M16.9,1.3c-1,0-1.7,0.8-1.7,1.7s0.8,1.7,1.7,1.7s1.7-0.8,1.7-1.7S17.9,1.3,16.9,1.3z M10,5.7c-5.3,0-9.5,2.7-9.5,6.5s4.3,6.9,9.5,6.9s9.5-3.1,9.5-6.9S15.3,5.7,10,5.7z M2.4,6.1c-0.6,0-1.2,0.3-1.7,0.7C0,7.5-0.2,8.6,0.2,9.5C0.9,8.2,2,7.1,3.5,6.3C3.1,6.2,2.8,6.1,2.4,6.1z M17.6,6.1c-0.4,0-0.7,0.1-1.1,0.3c1.5,0.8,2.6,1.9,3.2,3.2c0.4-0.9,0.3-2-0.5-2.7C18.8,6.3,18.2,6.1,17.6,6.1z M6.5,9.6c0.7,0,1.3,0.6,1.3,1.3s-0.6,1.3-1.3,1.3s-1.3-0.6-1.3-1.3S5.8,9.6,6.5,9.6z M13.5,9.6c0.7,0,1.3,0.6,1.3,1.3s-0.6,1.3-1.3,1.3s-1.3-0.6-1.3-1.3S12.8,9.6,13.5,9.6z M6.1,14.3c0.1,0,0.2,0.1,0.3,0.2c0,0.1,1.1,1.4,3.6,1.4c2.6,0,3.6-1.4,3.6-1.4c0.1-0.2,0.4-0.2,0.6-0.1c0.2,0.1,0.2,0.4,0.1,0.6c-0.1,0.1-1.3,1.8-4.3,1.8c-3,0-4.2-1.7-4.3-1.8c-0.1-0.2-0.1-0.5,0.1-0.6C5.9,14.4,6,14.3,6.1,14.3z"/>
            </svg>';
            break;

        case 'twitch':
            return '<svg
            class="st-icon"
            width="20px"
            height="20px"
            viewBox="0 0 20 20"
            aria-label="Twitch Icon">
                <path d="M1.5,0L0,4.1v12.8h4.6V20h2.1l3.8-3.1h4.1l5.4-5.8V0H1.5zM3.1,1.5h15.4v8.8l-3.3,3.5H9.5l-3.4,2.9v-2.9H3.1V1.5z M7.7,4.6v6.2h1.5V4.6H7.7z M12.3,4.6v6.2h1.5V4.6H12.3z"/>
            </svg>';
            break;

        case 'tiktok':
            return '<svg
            class="st-icon"
            width="20px"
            height="20px"
            viewBox="0 0 20 20"
            aria-label="TikTok Icon">
                <path d="M18.2 4.5c-2.3-.2-4.1-1.9-4.4-4.2V0h-3.4v13.8c0 1.4-1.2 2.6-2.8 2.6-1.4 0-2.6-1.1-2.6-2.6s1.1-2.6 2.6-2.6h.2l.5.1V7.5h-.7c-3.4 0-6.2 2.8-6.2 6.2S4.2 20 7.7 20s6.2-2.8 6.2-6.2v-7c1.1 1.1 2.4 1.6 3.9 1.6h.8V4.6l-.4-.1z"/>
            </svg>';
            break;

        case 'snapchat':
            return '<svg
            class="st-icon"
            width="20px"
            height="20px"
            viewBox="0 0 20 20"
            aria-label="Snapchat Icon">
                <path d="M10,0.5c-6,0-6,6-6,6v1c0,0,0,0-0.1,0C3.6,7.5,2,7.6,2,8.9c0,1.5,1.7,1.6,2,1.6c0,0,0,0,0,0c0,1-1.7,2.2-2.7,2.4C0.3,13.3,0,14,0,14.5c0,0.3,0.1,0.5,0.1,0.6c0.4,0.9,1.5,1.3,2.6,1.3c0,1.4,1.1,2,1.8,2c0.8,0,1.6-0.4,1.6-0.4c0,0,1.3,1.4,3.9,1.4s3.9-1.4,3.9-1.4c0,0,0.8,0.4,1.6,0.4c0.7,0,1.7-0.6,1.8-2c1.1,0,2.2-0.5,2.6-1.3c0-0.1,0.1-0.3,0.1-0.6c0-0.5-0.3-1.2-1.3-1.6c-1.1-0.3-2.7-1.4-2.7-2.4c0,0,0,0,0,0c0.3,0,2-0.1,2-1.6c0-1.3-1.6-1.4-1.9-1.4c0,0-0.1,0-0.1,0v-1C16,6.5,16,0.5,10,0.5L10,0.5z"/>
            </svg>';
            break;

        case 'spotify':
            return '<svg
            class="st-icon"
            width="20px"
            height="20px"
            viewBox="0 0 20 20"
            aria-label="Spotify Icon">
                <path d="M10,0C4.5,0,0,4.5,0,10s4.5,10,10,10s10-4.5,10-10S15.5,0,10,0z M14.2,14.5c-0.1,0.2-0.3,0.3-0.5,0.3c-0.1,0-0.2,0-0.4-0.1c-1.1-0.7-2.9-1.2-4.4-1.2c-1.6,0-2.8,0.4-2.8,0.4c-0.3,0.1-0.7-0.1-0.8-0.4c-0.1-0.3,0.1-0.7,0.4-0.8c0.1,0,1.4-0.5,3.2-0.5c1.5,0,3.6,0.4,5.1,1.4C14.4,13.8,14.4,14.2,14.2,14.5z M15.5,11.8c-0.1,0.2-0.4,0.4-0.6,0.4c-0.1,0-0.3,0-0.4-0.1c-1.9-1.2-4-1.5-5.7-1.5c-1.9,0-3.5,0.4-3.5,0.4c-0.4,0.1-0.8-0.1-0.9-0.5c-0.1-0.4,0.1-0.8,0.5-0.9c0.1,0,1.7-0.4,3.8-0.4c1.9,0,4.4,0.3,6.6,1.7C15.6,11,15.8,11.5,15.5,11.8z M16.8,8.7c-0.2,0.3-0.5,0.4-0.8,0.4c-0.1,0-0.3,0-0.4-0.1c-2.3-1.3-5-1.6-6.9-1.6c0,0,0,0,0,0c-2.3,0-4.1,0.4-4.1,0.4c-0.5,0.1-0.9-0.2-1-0.6c-0.1-0.5,0.2-0.9,0.6-1c0.1,0,2-0.5,4.5-0.5c0,0,0,0,0,0c2.1,0,5.2,0.3,7.8,1.9C16.9,7.8,17.1,8.3,16.8,8.7z"/>
            </svg>';
            break;

        case 'soundcloud':
            return '<svg
            class="st-icon"
            width="20px"
            height="20px"
            viewBox="0 0 20 20"
            aria-label="SoundCloud Icon">
                <path d="M20 12.7c0 1.5-1.2 2.7-2.7 2.7h-6c-.4 0-.7-.3-.7-.7V5.3c0-.4.3-.7.7-.7h.7c3.3 0 6 2.7 4.7 5.3h.7c1.4.1 2.6 1.3 2.6 2.8zM.7 9.9c-.4 0-.7.3-.7.7v4.1c0 .4.3.7.7.7.4 0 .7-.3.7-.7v-4.1c-.1-.4-.4-.7-.7-.7zM6 5.3c-.4 0-.7.3-.7.7v8.7c0 .4.3.7.7.7s.7-.3.7-.7V6c0-.4-.3-.7-.7-.7zm2.7 2c-.4 0-.7.3-.7.7v6.7c0 .4.3.7.7.7.4 0 .7-.3.7-.7V8c-.1-.4-.4-.7-.7-.7zM3.3 8c-.3 0-.6.3-.6.7v6c0 .4.3.7.7.7.3-.1.6-.4.6-.7v-6c0-.4-.3-.7-.7-.7z"/>
            </svg>';
            break;

        case 'apple_podcast':
            return '<svg
            class="st-icon"
            width="20px"
            height="20px"
            viewBox="0 0 20 20"
            aria-label="Apple Podcasts Icon">
                <path d="M10 0C5.1 0 1.1 4 1.1 8.9c0 2.9 1.4 5.5 3.6 7.1.3.2.5.4.8.5.3.2.8.1 1-.2.2-.3.1-.8-.2-1-.2-.1-.5-.3-.7-.5-1.8-1.4-3-3.6-3-6 0-4.2 3.4-7.5 7.5-7.5s7.5 3.4 7.5 7.5c0 2.5-1.2 4.7-3 6-.2.2-.5.3-.7.5-.3.2-.5.6-.3 1 .2.3.6.5 1 .3.3-.2.6-.4.8-.6 2.2-1.6 3.6-4.2 3.6-7.2C18.9 4 14.9 0 10 0zm0 2.8c-3.4 0-6.1 2.7-6.1 6.1 0 1.7.7 3.2 1.8 4.3.3.3.7.3 1 0s.3-.7 0-1c-.9-.9-1.4-2-1.4-3.3 0-2.6 2.1-4.7 4.7-4.7s4.7 2.1 4.7 4.7c0 1.3-.5 2.5-1.4 3.3-.3.3-.3.7 0 1 .3.3.7.3 1 0 1.1-1.1 1.8-2.6 1.8-4.3 0-3.3-2.7-6.1-6.1-6.1zm0 3.8C8.7 6.6 7.6 7.7 7.6 9s1.1 2.4 2.4 2.4 2.4-1.1 2.4-2.4-1.1-2.4-2.4-2.4zm0 5.6c-1.3 0-2.4 1.1-2.4 2.4v.5l.9 3.7c.2.7.8 1.2 1.5 1.2s1.3-.5 1.4-1.1l.9-3.7v-.1-.4c.1-1.4-1-2.5-2.3-2.5z"/>
            </svg>';
            break;


        case 'patreon':
            return '<svg
            class="st-icon"
            width="20"
            height="20"
            viewBox="0 0 20 20"
            aria-label="Patreon Icon">
                <path d="M20,7.6c0,4-3.2,7.2-7.2,7.2c-4,0-7.2-3.2-7.2-7.2c0-4,3.2-7.2,7.2-7.2C16.8,0.4,20,3.6,20,7.6z M0,19.6h3.5V0.4H0V19.6z"/>
            </svg>';
            break;

        case 'alignable':
            return '<svg
            class="st-icon"
            width="20"
            height="20"
            viewBox="0 0 20 20"
            aria-label="Alignable Icon">
                <path d="M19.5 6.7C18.1 2.8 14.3 0 9.9 0c-.7 0-1.4.1-2.1.3L6.6.6c.1.1.1.3.2.4.2.8.5 1.6.7 2.4.2.4.4.9.5 1.4.5 1.5 1.1 2.8 1.7 3.8.2.4.5.8.8 1.1.4.4.8.7 1.3.7.7 0 1.3-.6 1.9-1.4.5 1 1.1 2.3 1.5 3.5-.9.8-2 1.3-3.3 1.3-1 0-1.8-.3-2.6-.8-.3-.2-.7-.5-1-.8-1-.9-1.7-2.2-2.4-3.6-.3-.5-.5-1-.7-1.6C4.5 5.5 4 3.9 3.6 2.3c-.4.2-.7.6-1 .9C1 5 0 7.4 0 10c0 2.3.7 4.4 2 6.1.2.4.6.8.9 1.1.3-1.1.7-2.1 1-3.1.4-1.3.8-2.6 1.3-3.9.7 1.3 1.5 2.5 2.5 3.3-.2.6-.4 1.2-.6 1.7-.5 1.3-.9 2.7-1.4 4 .4.1.8.3 1.2.4 1 .3 2 .4 3 .4 2.7 0 5.2-1.1 7-2.8.4-.4.7-.7 1-1.1-.1-.3-.2-.7-.3-1-.3-.7-.5-1.5-.8-2.3-.2-.5-.3-.9-.5-1.4-.5-1.5-1.1-2.8-1.7-3.8-.2-.4-.5-.8-.8-1.1l-.3-.3c-.3-.3-.7-.4-1-.4-.7 0-1.3.6-1.9 1.4-.6-1-1.2-2.3-1.6-3.5.1-.1.2-.2.4-.3.9-.6 1.9-1 3-1 1 0 1.8.3 2.6.8.3.2.7.5 1 .8.9.9 1.7 2.2 2.3 3.5.3.5.5 1.1.7 1.6.3.7.6 1.4.8 2.1.2-.4.2-.8.2-1.2 0-1.1-.2-2.2-.5-3.3z"/>
            </svg>';
            break;


        case 'skype':
            return '<svg
            class="st-icon"
            width="20"
            height="20"
            viewBox="0 0 20 20"
            aria-label="Skype Icon">
                <path d="M5.7 0C2.6 0 0 2.5 0 5.6c0 1 .2 1.9.7 2.7-.1.6-.2 1.2-.2 1.8 0 5.2 4.3 9.4 9.6 9.4.5 0 1.1 0 1.6-.1.8.4 1.7.6 2.6.6 3.1 0 5.7-2.5 5.7-5.6 0-.8-.2-1.6-.5-2.4.1-.6.2-1.2.2-1.9 0-5.2-4.3-9.4-9.6-9.4-.5 0-1 0-1.5.1C7.7.3 6.7 0 5.7 0zM10 3.8c.8 0 1.5.1 2.1.3.6.2 1.1.4 1.5.7.4.3.7.6.9 1 .2.3.3.7.3 1 0 .3-.1.6-.4.9s-.5.3-.8.3c-.3 0-.6-.1-.8-.2-.2-.2-.4-.4-.6-.7-.2-.4-.5-.8-.8-1-.3-.2-.8-.3-1.5-.3s-1.2.1-1.6.4c-.4.2-.6.5-.6.8 0 .2.1.4.2.5.1.2.3.3.5.4.3.1.5.2.8.3.3.1.7.2 1.3.3.7.2 1.4.3 2 .5.6.2 1.1.4 1.6.7.4.3.8.6 1 1.1s.4 1 .4 1.6c0 .7-.2 1.4-.6 2-.4.6-1.1 1.1-1.9 1.4-.8.3-1.8.5-2.9.5-1.3 0-2.4-.2-3.3-.7-.6-.3-1.1-.8-1.5-1.3-.4-.6-.6-1.1-.6-1.6 0-.3.1-.6.4-.9.3-.2.6-.3.9-.3.3 0 .6.1.8.3.2.2.4.4.5.8.2.4.3.7.5.9.2.2.4.4.8.6.3.2.8.2 1.3.2.8 0 1.4-.2 1.8-.5.5-.3.7-.7.7-1.1 0-.4-.1-.6-.4-.9-.2-.2-.6-.4-1-.5-.4-.1-1-.3-1.7-.4-.9-.2-1.8-.4-2.4-.7-.4-.3-1-.7-1.3-1.2-.4-.5-.7-1.1-.7-1.8s.2-1.3.6-1.8c.4-.5 1-.9 1.8-1.2.8-.3 1.7-.4 2.7-.4z"/>
            </svg>';
            break;

        case 'github':
            return '<svg
            class="st-icon"
            width="20"
            height="20"
            viewBox="0 0 20 20"
            aria-label="GitHub Icon">
                <path d="M8.9,0.4C4.3,0.9,0.6,4.6,0.1,9.1c-0.5,4.7,2.2,8.9,6.3,10.5C6.7,19.7,7,19.5,7,19.1v-1.6c0,0-0.4,0.1-0.9,0.1c-1.4,0-2-1.2-2.1-1.9c-0.1-0.4-0.3-0.7-0.6-1C3.1,14.6,3,14.6,3,14.5c0-0.2,0.3-0.2,0.4-0.2c0.6,0,1.1,0.7,1.3,1c0.5,0.8,1.1,1,1.4,1c0.4,0,0.7-0.1,0.9-0.2c0.1-0.7,0.4-1.4,1-1.8c-2.3-0.5-4-1.8-4-4c0-1.1,0.5-2.2,1.2-3C5.1,7.1,5,6.6,5,5.9c0-0.4,0-1,0.3-1.6c0,0,1.4,0,2.8,1.3C8.6,5.4,9.3,5.3,10,5.3s1.4,0.1,2,0.3c1.3-1.3,2.8-1.3,2.8-1.3C15,4.9,15,5.5,15,5.9c0,0.8-0.1,1.2-0.2,1.4c0.7,0.8,1.2,1.8,1.2,3c0,2.2-1.7,3.5-4,4c0.6,0.5,1,1.4,1,2.3v2.6c0,0.3,0.3,0.6,0.7,0.5c3.7-1.5,6.3-5.1,6.3-9.3C20,4.4,14.9-0.3,8.9,0.4z"/>
            </svg>';
            break;

        case 'gitlab':
            return '<svg
            class="st-icon"
            width="20"
            height="20"
            viewBox="0 0 20 20"
            aria-label="GitLab Icon">
                <path d="M15.7.9c-.2 0-.4.1-.4.3l-2.2 6.7H6.9L4.8 1.2C4.7 1 4.5.9 4.4.9c-.2 0-.4.1-.5.3l-2.6 7L0 11.6c0 .2 0 .4.2.5l9.6 7h.1l9.6-7c.5-.1.5-.3.5-.5l-1.3-3.5-2.6-7c-.1-.1-.3-.2-.4-.2zM2.6 8.7h3.7l2.5 7.8-6.2-7.8zm11.1 0h3.7l-6.2 7.8 2.5-7.8zm-11.8.4l5.8 7.3L1 11.6l.9-2.5zm16.2 0l.9 2.4-6.7 4.9 5.8-7.3z"/>
            </svg>';
            break;


        case 'youtube':
            return '<svg
            class="st-icon"
            width="20"
            height="20"
            viewbox="0 0 20 20"
            aria-label="YouTube Icon">
                <path d="M15,0H5C2.2,0,0,2.2,0,5v10c0,2.8,2.2,5,5,5h10c2.8,0,5-2.2,5-5V5C20,2.2,17.8,0,15,0z M14.5,10.9l-6.8,3.8c-0.1,0.1-0.3,0.1-0.5,0.1c-0.5,0-1-0.4-1-1l0,0V6.2c0-0.5,0.4-1,1-1c0.2,0,0.3,0,0.5,0.1l6.8,3.8c0.5,0.3,0.7,0.8,0.4,1.3C14.8,10.6,14.6,10.8,14.5,10.9z"/>
            </svg>';
            break;

        case 'vimeo':
            return '<svg
            class="st-icon"
            width="20"
            height="20"
            viewBox="0 0 20 20"
            aria-label="Vimeo Icon">
                <path d="M20,5.3c-0.1,1.9-1.4,4.6-4.1,8c-2.7,3.5-5,5.3-6.9,5.3c-1.2,0-2.2-1.1-3-3.2C4.5,9.7,3.8,6.3,2.5,6.3c-0.2,0-0.7,0.3-1.6,0.9L0,6c2.3-2,4.5-4.3,5.9-4.4c1.6-0.2,2.5,0.9,2.9,3.2c1.3,8.1,1.8,9.3,4.2,5.7c0.8-1.3,1.3-2.3,1.3-3c0.2-2-1.6-1.9-2.8-1.4c1-3.2,2.9-4.8,5.6-4.7C19.1,1.4,20.1,2.7,20,5.3L20,5.3z"/>
            </svg>';
            break;

        case 'dtube':
            return '<svg
            class="st-icon"
            width="20"
            height="20"
            viewBox="0 0 20 20"
            aria-label="DTube Icon">
                <path d="M18.2,6c-0.4-1.2-1.1-2.3-1.9-3.2c-0.8-0.9-1.8-1.6-2.9-2C12.3,0.2,11,0,9.6,0H1.1v20h8.2c1.3,0,2.4-0.2,3.4-0.5c1-0.3,1.9-0.8,2.7-1.4c1.1-0.9,2-2,2.6-3.3c0.6-1.4,0.9-2.9,0.9-4.7C18.9,8.6,18.7,7.2,18.2,6z M6.1,14.5v-9l7.8,4.5L6.1,14.5z"/>
            </svg>';
            break;

        case 'vk':
            return '<svg
            class="st-icon"
            width="20px"
            height="20px"
            viewBox="0 0 20 20"
            aria-label="VKontakte Icon">
                <path d="M19.2,4.8H16c-0.3,0-0.5,0.1-0.6,0.4c0,0-1.3,2.4-1.7,3.2c-1.1,2.2-1.8,1.5-1.8,0.5V5.4c0-0.6-0.5-1.1-1.1-1.1H8.2C7.6,4.3,6.9,4.6,6.5,5.1c0,0,1.2-0.2,1.2,1.5c0,0.4,0,1.6,0,2.6c0,0.4-0.3,0.7-0.7,0.7c-0.2,0-0.4-0.1-0.6-0.2c-1-1.4-1.8-2.9-2.5-4.5C4,5,3.7,4.8,3.5,4.8c-0.7,0-2.1,0-2.9,0C0.2,4.8,0,5,0,5.3c0,0.1,0,0.1,0,0.2C0.9,8,4.8,15.7,9.2,15.7H11c0.4,0,0.7-0.3,0.7-0.7v-1.1c0-0.4,0.3-0.7,0.7-0.7c0.2,0,0.4,0.1,0.5,0.2l2.2,2.1c0.2,0.2,0.5,0.3,0.7,0.3h2.9c1.4,0,1.4-1,0.6-1.7c-0.5-0.5-2.5-2.6-2.5-2.6c-0.3-0.4-0.4-0.9-0.1-1.3c0.6-0.8,1.7-2.2,2.1-2.8C19.6,6.5,20.7,4.8,19.2,4.8z"/>
            </svg>';
            break;

        case 'ok':
            return '<svg
            class="st-icon"
            width="20px"
            height="20px"
            viewBox="0 0 20 20"
            aria-label="Odnoklassniki Icon">
                <path d="M8.2,6.5c0-1,0.8-1.8,1.8-1.8s1.8,0.8,1.8,1.8c0,1-0.8,1.8-1.8,1.8S8.2,7.5,8.2,6.5L8.2,6.5z M20,2.1v15.7c0,1.2-1,2.1-2.1,2.1H2.1C1,20,0,19,0,17.9V2.1C0,1,1,0,2.1,0h15.7C19,0,20,1,20,2.1z M6.4,6.5c0,2,1.6,3.6,3.6,3.6s3.6-1.6,3.6-3.6c0-2-1.6-3.6-3.6-3.6S6.4,4.5,6.4,6.5z M14.2,10.5c-0.2-0.4-0.8-0.8-1.5-0.2c0,0-1,0.8-2.6,0.8s-2.6-0.8-2.6-0.8C6.6,9.8,6,10.1,5.8,10.5c-0.4,0.7,0,1.1,1,1.7c0.8,0.5,1.8,0.7,2.5,0.8l-0.6,0.6c-0.8,0.8-1.6,1.6-2.1,2.1c-0.8,0.8,0.5,2,1.3,1.3l2.1-2.1c0.8,0.8,1.6,1.6,2.1,2.1c0.8,0.8,2.1-0.5,1.3-1.3l-2.1-2.1l-0.6-0.6c0.7-0.1,1.7-0.3,2.5-0.8C14.1,11.6,14.5,11.2,14.2,10.5z"/>
            </svg>';
            break;

        case 'rss':
            return '<svg
            class="st-icon"
            width="20"
            height="20"
            viewBox="0 0 20 20"
            aria-label="RSS Icon">
                <path d="M17.9,0H2.1C1,0,0,1,0,2.1v15.7C0,19,1,20,2.1,20h15.7c1.2,0,2.1-1,2.1-2.1V2.1C20,1,19,0,17.9,0z M5,17.1c-1.2,0-2.1-1-2.1-2.1s1-2.1,2.1-2.1s2.1,1,2.1,2.1S6.2,17.1,5,17.1z M12,17.1h-1.5c-0.3,0-0.5-0.2-0.5-0.5c-0.2-3.6-3.1-6.4-6.7-6.7c-0.3,0-0.5-0.2-0.5-0.5V8c0-0.3,0.2-0.5,0.5-0.5c4.9,0.3,8.9,4.2,9.2,9.2C12.6,16.9,12.3,17.1,12,17.1L12,17.1z M16.6,17.1h-1.5c-0.3,0-0.5-0.2-0.5-0.5c-0.2-6.1-5.1-11-11.2-11.2c-0.3,0-0.5-0.2-0.5-0.5V3.4c0-0.3,0.2-0.5,0.5-0.5c7.5,0.3,13.5,6.3,13.8,13.8C17.2,16.9,16.9,17.1,16.6,17.1L16.6,17.1z"/>
            </svg>';
            break;

        case 'facebook_group':
            return '<svg
            class="st-icon"
            width="20px"
            height="20px"
            viewBox="0 0 20 20"
            aria-label="Facebook Group Icon">
                <path d="M3.3,18.4c-0.2-0.5,0.3-2.8,0.7-3.7c0.5-1.1,1.6-2,2.5-2.3c0.6-0.2,0.7-0.2,2.1,0.5l1.4,0.7l1.4-0.7c0.8-0.4,1.5-0.7,1.8-0.7c0.5,0,1.8,0.9,2.4,1.6c0.6,0.9,1.1,2.3,1.2,3.7l0,1.1l-6.7,0C4,18.7,3.4,18.6,3.3,18.4z M0.1,12.8c-0.4-0.9,0.6-3.4,1.6-4.1c0.8-0.5,1.5-0.5,2.5,0.1c0.6,0.4,0.9,0.5,1.1,0.3C5.6,9,5.7,9,5.9,9.3c0.2,0.2,0.6,0.6,0.9,1c0.6,0.6,0.6,0.7-0.4,1.1c-0.4,0.1-1.1,0.5-1.6,1l-0.9,0.7H2.1C0.5,13.1,0.2,13,0.1,12.8z M15.3,12.4c-0.4-0.4-1.1-0.8-1.5-1c-1.1-0.4-1.1-0.5-0.5-1.1c0.3-0.3,0.7-0.7,0.9-1C14.4,9,14.5,9,14.8,9.1c0.2,0.1,0.5,0,1.1-0.3c0.5-0.3,1.1-0.5,1.4-0.5c1.3,0,2.6,1.8,2.7,3.7l0,1l-2,0l-2,0L15.3,12.4z M8.4,10.6C7,9.9,6,8.4,6,6.9c0-2.1,2-4.1,4.1-4.1s4.1,2,4.1,4.1S12.1,11,10,11C9.6,11,8.9,10.8,8.4,10.6z M3.5,6.8c-1.7-1-1.9-3.5-0.4-4.7c1.1-0.9,2.5-1,3.6-0.2c1,0.7,1,0.9,0.2,1.6c-0.8,0.7-1.4,1.8-1.5,3C5.2,7.2,5.2,7.3,4.7,7.3C4.4,7.3,3.9,7.1,3.5,6.8z M14.8,6.5c-0.2-1.2-0.7-2.3-1.5-3c-0.8-0.7-0.8-0.9,0.2-1.6C15.4,0.6,18,2,18,4.3c0,1.5-1.4,3-2.7,3C14.9,7.3,14.9,7.2,14.8,6.5z"/>
            </svg>';
            break;

        case 'discord':
            return '<svg
            class="st-icon"
            width="20px"
            height="20px"
            viewBox="0 0 20 20"
            aria-label="Discord Icon">
                <path d="M17.2,4.2c-1.7-1.4-4.5-1.6-4.6-1.6c-0.2,0-0.4,0.1-0.4,0.3c0,0-0.1,0.1-0.1,0.4c1.1,0.2,2.6,0.6,3.8,1.4C16.1,4.7,16.2,5,16,5.2c-0.1,0.1-0.2,0.2-0.4,0.2c-0.1,0-0.2,0-0.2-0.1C13.3,4,10.5,3.9,10,3.9S6.7,4,4.6,5.3C4.4,5.5,4.1,5.4,4,5.2C3.8,5,3.9,4.7,4.1,4.6c1.3-0.8,2.7-1.2,3.8-1.4C7.9,3,7.8,2.9,7.8,2.9C7.7,2.7,7.5,2.6,7.4,2.6c-0.1,0-2.9,0.2-4.6,1.7C1.8,5.1,0,10.1,0,14.3c0,0.1,0,0.2,0.1,0.2c1.3,2.2,4.7,2.8,5.5,2.8c0,0,0,0,0,0c0.1,0,0.3-0.1,0.4-0.2l0.8-1.1c-2.1-0.6-3.2-1.5-3.3-1.6c-0.2-0.2-0.2-0.4,0-0.6c0.2-0.2,0.4-0.2,0.6,0c0,0,2,1.7,6,1.7c4,0,6-1.7,6-1.7c0.2-0.2,0.5-0.1,0.6,0c0.2,0.2,0.1,0.5,0,0.6c-0.1,0.1-1.2,1-3.3,1.6l0.8,1.1c0.1,0.1,0.2,0.2,0.4,0.2c0,0,0,0,0,0c0.8,0,4.2-0.6,5.5-2.8c0-0.1,0.1-0.1,0.1-0.2C20,10.1,18.2,5.1,17.2,4.2z M7.2,12.6c-0.8,0-1.5-0.8-1.5-1.7s0.7-1.7,1.5-1.7c0.8,0,1.5,0.8,1.5,1.7S8,12.6,7.2,12.6z M12.8,12.6c-0.8,0-1.5-0.8-1.5-1.7s0.7-1.7,1.5-1.7c0.8,0,1.5,0.8,1.5,1.7S13.7,12.6,12.8,12.6z"/>
            </svg>';
            break;

        case 'tripadvisor':
            return '<svg
            class="st-icon"
            width="20px"
            height="20px"
            viewBox="0 0 20 20"
            aria-label="TripAdvisor Icon">
                <path d="M5.9 10.7c0 .4-.4.8-.8.8s-.8-.4-.8-.8.4-.8.8-.8.8.3.8.8zm1.7 0c0 1.3-1.1 2.4-2.4 2.4S2.7 12 2.7 10.7c0-1.3 1.1-2.4 2.4-2.4s2.5 1 2.5 2.4zm-.9 0c0-.9-.7-1.6-1.6-1.6-.9 0-1.6.7-1.6 1.6 0 .9.7 1.6 1.6 1.6.9 0 1.6-.7 1.6-1.6zm8.2-.8c-.4 0-.8.4-.8.8s.4.8.8.8.8-.4.8-.8c0-.5-.4-.8-.8-.8zm2.4.8c0 1.3-1.1 2.4-2.4 2.4s-2.4-1.1-2.4-2.4c0-1.3 1.1-2.4 2.4-2.4s2.4 1 2.4 2.4zm-.8 0c0-.9-.7-1.6-1.6-1.6-.9 0-1.6.7-1.6 1.6 0 .9.7 1.6 1.6 1.6.9 0 1.6-.7 1.6-1.6zm1.6 4.1c-2.1 1.7-5.2 1.3-6.9-.8l-.9 1.5c0 .1-.1.1-.1.1-.2.1-.4.1-.6-.1L8.7 14c-1.7 2.1-4.7 2.5-6.9.8-2-1.7-2.4-4.8-.8-6.9-.1-.5-.4-1-.7-1.4 0-.1-.1-.2-.1-.3 0-.2.2-.4.4-.4h3.1c3.9-2.2 8.7-2.2 12.6 0h3.1c.1 0 .2 0 .3.1.2.1.2.4 0 .6-.3.4-.6.9-.8 1.4 1.7 2.1 1.3 5.2-.8 6.9zm-8.9-4.1c0-2.2-1.8-4.1-4.1-4.1h-1C2.3 7.1 1 8.8 1 10.7c0 2.2 1.9 4 4.1 4 2.3.1 4.1-1.8 4.1-4zm6.6-4h-.2c-.2 0-.5-.1-.7-.1-2.2 0-4 1.7-4.1 3.9 0 .7.2 1.4.5 2.1.1.1.1.2.2.3.8 1.1 2 1.8 3.4 1.8 1.9 0 3.5-1.3 3.9-3.1.5-2.1-.8-4.3-3-4.9z"/>
            </svg>';
            break;

        case 'foursquare':
            return '<svg
            class="st-icon"
            width="20px"
            height="20px"
            viewBox="0 0 20 20"
            aria-label="Foursquare Icon">
                <path d="M14.8 2.9l-.4 2.3c-.1.3-.4.5-.7.5H9.5c-.5 0-.8.4-.8.8V7c0 .5.3.8.8.8H13c.3 0 .7.4.6.7l-.4 2.3c0 .2-.3.5-.7.5H9.6c-.5 0-.7.1-1 .5-.3.4-3.5 4.2-3.5 4.2H5V2.8c0-.3.3-.6.6-.6h8.6c.4 0 .7.3.6.7zm.3 9.1c.1-.5 1.5-7.3 1.9-9.5M15.4 0H4.7C3.3 0 2.8 1.1 2.8 1.8v16.9c0 .8.4 1.1.7 1.2.2.1.9.2 1.3-.3 0 0 5-5.8 5.1-5.9.1-.1.1-.1.3-.1h3.3c1.4 0 1.6-1 1.7-1.5.1-.5 1.5-7.3 1.9-9.5C17.4.9 17 0 15.4 0z"/>
            </svg>';
            break;

        case 'yelp':
            return '<svg
            class="st-icon"
            width="20px"
            height="20px"
            viewBox="0 0 20 20"
            aria-label="Yelp Icon">
                <path d="M18.8 14.4c0 .4-.3.8-.3.9l-2.1 2.9-.1.1c-.1 0-.5.3-1 .3s-1-.6-1.1-.7l-2.7-4.2c-.3-.3-.3-1 .1-1.5.3-.3.5-.3.9-.3h.3l5 1.5c.3.1 1 .3 1 1zm-6.1-3.3l5-1.4c.2-.1.9-.3 1-.9.2-.5-.1-1-.2-1 0 0 0-.1-.1-.1L16 5.2c0-.1-.3-.5-1-.5s-1 .6-1 .7l-2.8 4.2c-.2.3-.3.8 0 1.2.3.2.6.3 1.1.3h.4zM9.9.2C9.3 0 8.9 0 8.6.1L4.4 1.4c-.1 0-.5.2-.9.6-.4.8.4 1.6.4 1.6l4.4 5.5c.1.1.4.4 1 .4h.3c.7-.2 1-.9 1-1.3V1.6c-.1-.2-.2-1.1-.7-1.4zM8 12.6c.3-.1.7-.3.7-1.1s-.8-1.1-.9-1.2L3.4 8.2c-.1 0-1-.3-1.3-.1-.2.1-.7.5-.7.9l-.3 3.3c0 .2 0 .7.2 1 .1.2.3.4.8.4.3 0 .6-.1.6-.1l5.1-1c.2.1.2 0 .2 0zm1.8.3c-.2-.1-.3-.1-.4-.1-.5 0-1 .3-1 .4l-3.5 3.6c-.1.2-.5.8-.3 1.3.2.4.3.7.8.9l3.5 1h.4c.2 0 .3 0 .4-.1.5-.2.7-.8.7-1.2l.1-4.9c0-.2-.2-.7-.7-.9z"/>
            </svg>';
            break;

        case 'hacker_news':
            return '<svg
            class="st-icon"
            width="20px"
            height="20px"
            viewBox="0 0 20 20"
            aria-label="Hacker News Icon">
                <path d="M0,0v20h20V0H0z M11.2,11.8v4.7H8.8v-4.7L4.7,4.1h1.9l3.4,6l3.4-6h1.9L11.2,11.8z"/>
            </svg>';
            break;

        case 'xing':
            return '<svg
            class="st-icon"
            width="20"
            height="20"
            viewBox="0 0 20 20"
            aria-label="Xing Icon">
                <path d="M16.8,0H3.2C1.4,0,0,1.4,0,3.2v13.6C0,18.6,1.4,20,3.2,20h13.6c1.8,0,3.2-1.4,3.2-3.2V3.2C20,1.4,18.6,0,16.8,0z M6.2,13.3H3.8c-0.2,0-0.3-0.3-0.3-0.4L6,8.4c0.1-0.1,0.1-0.2,0-0.3L4.5,5.4C4.4,5.3,4.5,5,4.7,5H7c0.1,0,0.2,0.1,0.3,0.2L9,8.2c0.1,0.1,0.1,0.2,0,0.3l-2.6,4.7C6.4,13.2,6.2,13.3,6.2,13.3z M16.3,2.9l-4.7,8.6c-0.1,0.1-0.1,0.2,0,0.3l3,5.3c0.1,0.2,0,0.4-0.3,0.4h-2.3c-0.1,0-0.2-0.1-0.3-0.2l-3.2-5.6c-0.1-0.1-0.1-0.2,0-0.3l4.8-8.9c0.1,0,0.3-0.1,0.3-0.1h2.3C16.3,2.5,16.4,2.8,16.3,2.9z"/>
            </svg>';
            break;

        case 'whatsapp':
            return '<svg
            class="st-icon"
            width="20px"
            height="20px"
            viewBox="0 0 20 20"
            aria-label="WhatsApp Icon">
                <path d="M10,0C4.5,0,0,4.5,0,10c0,1.9,0.5,3.6,1.4,5.1L0.1,20l5-1.3C6.5,19.5,8.2,20,10,20c5.5,0,10-4.5,10-10S15.5,0,10,0zM6.6,5.3c0.2,0,0.3,0,0.5,0c0.2,0,0.4,0,0.6,0.4c0.2,0.5,0.7,1.7,0.8,1.8c0.1,0.1,0.1,0.3,0,0.4C8.3,8.2,8.3,8.3,8.1,8.5C8,8.6,7.9,8.8,7.8,8.9C7.7,9,7.5,9.1,7.7,9.4c0.1,0.2,0.6,1.1,1.4,1.7c0.9,0.8,1.7,1.1,2,1.2c0.2,0.1,0.4,0.1,0.5-0.1c0.1-0.2,0.6-0.7,0.8-1c0.2-0.2,0.3-0.2,0.6-0.1c0.2,0.1,1.4,0.7,1.7,0.8s0.4,0.2,0.5,0.3c0.1,0.1,0.1,0.6-0.1,1.2c-0.2,0.6-1.2,1.1-1.7,1.2c-0.5,0-0.9,0.2-3-0.6c-2.5-1-4.1-3.6-4.2-3.7c-0.1-0.2-1-1.3-1-2.6c0-1.2,0.6-1.8,0.9-2.1C6.1,5.4,6.4,5.3,6.6,5.3z"/>
            </svg>';
            break;

        case 'flipboard':
            return '<svg
            class="st-icon"
            width="20px"
            height="20px"
            viewBox="0 0 20 20"
            aria-label="Flipboard Icon">
                <path d="M0 0v20h20V0H0zm16 8h-4v4H8v4H4V4h12v4z"/>
            </svg>';
            break;

        case 'viber':
            return '<svg
            class="st-icon"
            width="20px"
            height="20px"
            viewBox="0 0 20 20"
            aria-label="Viber Icon">
                <path d="M18.6,4.4c-0.3-1.2-1-2.2-2-2.9c-1.2-0.9-2.7-1.2-3.9-1.4C11,0,9.4-0.1,8,0.1C6.6,0.3,5.5,0.6,4.6,1c-1.9,0.9-3,2.2-3.3,4.1C1.1,6,1,6.9,0.9,7.6c-0.2,1.8,0,3.4,0.4,4.9c0.4,1.5,1.2,2.5,2.2,3.2c0.3,0.2,0.6,0.3,1,0.4c0.2,0.1,0.3,0.1,0.5,0.2v2.9C5,19.7,5.3,20,5.7,20l0,0c0.2,0,0.4-0.1,0.5-0.2l2.7-2.6C9,17,9,17,9.1,17c0.9,0,1.9-0.1,2.8-0.1c1.1-0.1,2.5-0.2,3.7-0.7c1.1-0.5,2-1.2,2.5-2.2c0.5-1.1,0.8-2.2,0.9-3.5C19.3,8.2,19.1,6.2,18.6,4.4z M13.9,13.1c-0.3,0.4-0.7,0.8-1.2,1c-0.4,0.1-0.7,0.1-1.1,0C8.8,12.8,6.5,10.9,5,8.1C4.7,7.5,4.5,6.9,4.2,6.3C4.2,6.2,4.2,6,4.2,5.9c0-1,0.8-1.5,1.5-1.7c0.3-0.1,0.5,0,0.8,0.2c0.6,0.6,1.1,1.2,1.4,2C8,6.7,8,7,7.7,7.2C7.6,7.3,7.6,7.3,7.5,7.4C6.9,7.8,6.8,8.2,7.2,8.9c0.5,1.2,1.5,1.9,2.6,2.4c0.3,0.1,0.6,0.1,0.8-0.2c0,0,0.1-0.1,0.1-0.1c0.5-0.8,1.1-0.7,1.8-0.3c0.4,0.3,0.8,0.6,1.2,0.9C14.3,12.1,14.3,12.5,13.9,13.1z M10.4,5.1c-0.2,0-0.3,0-0.5,0C9.7,5.2,9.5,5,9.4,4.8c0-0.3,0.1-0.5,0.4-0.5c0.2,0,0.4-0.1,0.6-0.1c2.1,0,3.7,1.7,3.7,3.7c0,0.2,0,0.4-0.1,0.6c0,0.2-0.2,0.4-0.5,0.4c0,0-0.1,0-0.1,0c-0.3,0-0.4-0.3-0.4-0.5c0-0.2,0-0.3,0-0.5C13.2,6.4,12,5.1,10.4,5.1z M12.5,8.2c0,0.3-0.2,0.5-0.5,0.5s-0.5-0.2-0.5-0.5c0-0.8-0.6-1.4-1.4-1.4c-0.3,0-0.5-0.2-0.5-0.5c0-0.3,0.2-0.5,0.5-0.5C11.4,5.8,12.5,6.9,12.5,8.2zM15.7,8.8c-0.1,0.2-0.2,0.4-0.5,0.4c0,0-0.1,0-0.1,0c-0.3-0.1-0.4-0.3-0.4-0.6c0.1-0.3,0.1-0.6,0.1-0.9c0-2.3-1.9-4.2-4.2-4.2c-0.3,0-0.6,0-0.9,0.1C9.5,3.6,9.2,3.5,9.2,3.2C9.1,2.9,9.3,2.7,9.5,2.6c0.4-0.1,0.8-0.1,1.1-0.1c2.8,0,5.2,2.3,5.2,5.2C15.8,8,15.8,8.4,15.7,8.8z"/>
            </svg>';
            break;

        case 'line':
            return '<svg
            class="st-icon"
            width="20px"
            height="20px"
            viewBox="0 0 20 20"
            aria-label="Line Icon">
                <path d="M16.1 8.2c.3 0 .5.2.5.5s-.2.5-.5.5h-1.5v.9h1.5c.3 0 .5.2.5.5s-.2.5-.5.5h-2c-.3 0-.5-.2-.5-.5v-4c0-.3.2-.5.5-.5h2c.3 0 .5.2.5.5s-.2.5-.5.5h-1.5V8h1.5zm-3.2 2.5c0 .2-.1.4-.4.5h-.2c-.2 0-.3-.1-.4-.2l-2-2.8v2.5c0 .3-.2.5-.5.5s-.5-.2-.5-.5v-4c0-.2.1-.4.4-.5h.2c.2 0 .3.1.4.2L12 9.2V6.8c0-.3.2-.5.5-.5s.5.2.5.5v3.9zm-4.8 0c0 .3-.2.5-.5.5s-.5-.2-.5-.5v-4c0-.3.2-.5.5-.5s.5.2.5.5v4zm-2 .6h-2c-.3 0-.5-.2-.5-.5v-4c0-.3.2-.5.5-.5s.5.2.5.5v3.5h1.5c.3 0 .5.2.5.5 0 .2-.2.5-.5.5M20 8.6C20 4.1 15.5.5 10 .5S0 4.1 0 8.6c0 4 3.6 7.4 8.4 8 .3.1.8.2.9.5.1.3.1.6 0 .9l-.1.9c0 .3-.2 1 .9.5 1.1-.4 5.8-3.4 7.9-5.8 1.3-1.6 2-3.2 2-5"/>
            </svg>';
            break;

        case 'weibo':
            return '<svg
            class="st-icon"
            width="20"
            height="20"
            viewBox="0 0 20 20"
            aria-label="Weibo Icon">
                <path d="M15.9,7.6c0.3-0.9-0.5-1.8-1.5-1.6c-0.9,0.2-1.1-1.1-0.3-1.3c2-0.4,3.6,1.4,3,3.3C16.9,8.8,15.6,8.4,15.9,7.6z M8.4,18.1c-4.2,0-8.4-2-8.4-5.3C0,11,1.1,9,3,7.2c3.9-3.9,7.9-3.9,6.8-0.2c-0.2,0.5,0.5,0.2,0.5,0.2c3.1-1.3,5.5-0.7,4.5,2c-0.1,0.4,0,0.4,0.3,0.5C20.3,11.3,16.4,18.1,8.4,18.1L8.4,18.1zM14,12.4c-0.2-2.2-3.1-3.7-6.4-3.3C4.3,9.4,1.8,11.4,2,13.6s3.1,3.7,6.4,3.3C11.7,16.6,14.2,14.6,14,12.4zM13.6,2c-1,0.2-0.7,1.7,0.3,1.5c2.8-0.6,5.3,2.1,4.4,4.8c-0.3,0.9,1.1,1.4,1.5,0.5C21,4.9,17.6,1.2,13.6,2L13.6,2z M10.5,14.2c-0.7,1.5-2.6,2.3-4.3,1.8c-1.6-0.5-2.3-2.1-1.6-3.5c0.7-1.4,2.5-2.2,4-1.8C10.4,11.1,11.2,12.7,10.5,14.2zM7.2,13c-0.5-0.2-1.2,0-1.5,0.5C5.3,14,5.5,14.6,6,14.8c0.5,0.2,1.2,0,1.5-0.5C7.8,13.8,7.7,13.2,7.2,13zM8.4,12.5c-0.2-0.1-0.4,0-0.6,0.2c-0.1,0.2-0.1,0.4,0.1,0.5c0.2,0.1,0.5,0,0.6-0.2C8.7,12.8,8.6,12.6,8.4,12.5z"/>
            </svg>';
            break;

        case 'tumblr':
            return '<svg
            class="st-icon"
            width="20"
            height="20"
            viewBox="0 0 20 20"
            aria-label="Tumblr Icon">
                <path d="M18,0H2C0.9,0,0,0.9,0,2v16c0,1.1,0.9,2,2,2h16c1.1,0,2-0.9,2-2V2C20,0.9,19.1,0,18,0z M15,15.9c0,0,0,0.1-0.1,0.1c0,0-1.4,1-3.9,1c-3,0-3-3.6-3-4V9H6.2C6.1,9,6,8.9,6,8.8V7.2C6,7.1,6,7,6.1,7C6.1,7,9,5.7,9,3.2C9,3.1,9.1,3,9.2,3h1.7C10.9,3,11,3.1,11,3.2V7h2.8C13.9,7,14,7.1,14,7.2v1.7C14,8.9,13.9,9,13.8,9H11v4c0,0.1-0.1,1.3,1.2,1.3c1.1,0,2.5-0.3,2.5-0.3c0.1,0,0.1,0,0.2,0c0.1,0,0.1,0.1,0.1,0.2V15.9z"/>
            </svg>';
            break;

        case 'qq':
            return '<svg
            class="st-icon"
            width="20"
            height="20"
            viewBox="0 0 20 20"
            aria-label="QQ Icon">
                <path d="M18.2,16.4c-0.5,0.1-1.8-2.1-1.8-2.1c0,1.2-0.6,2.8-2,4c0.7,0.2,2.1,0.7,1.8,1.3C16,20.2,11.3,20,10,19.8c-1.3,0.2-5.9,0.3-6.2-0.2c-0.4-0.6,1.1-1.1,1.8-1.3c-1.4-1.2-2-2.8-2-4c0,0-1.3,2.1-1.8,2.1c-0.2,0-0.5-1.2,0.4-3.9c0.4-1.3,0.9-2.4,1.6-4.1C3.6,3.8,5.5,0,10,0c4.4,0,6.4,3.8,6.3,8.4c0.7,1.8,1.2,2.8,1.6,4.1C18.7,15.3,18.4,16.4,18.2,16.4L18.2,16.4z"/>
            </svg>';
            break;

        case 'wechat':
            return '<svg
            class="st-icon"
            width="20"
            height="20"
            viewBox="0 0 20 20"
            aria-label="WeChat Icon">
                <path d="M13.5,6.8c0.2,0,0.5,0,0.7,0c-0.6-2.9-3.7-5-7.1-5C3.2,1.9,0,4.5,0,7.9c0,1.9,1.1,3.5,2.8,4.8l-0.7,2.1l2.5-1.2c0.9,0.2,1.6,0.4,2.5,0.4c0.2,0,0.4,0,0.7,0c-0.1-0.5-0.2-1-0.2-1.5C7.5,9.3,10.2,6.8,13.5,6.8L13.5,6.8zM9.7,4.9c0.5,0,0.9,0.4,0.9,0.9c0,0.5-0.4,0.9-0.9,0.9c-0.5,0-1.1-0.4-1.1-0.9C8.7,5.2,9.2,4.9,9.7,4.9zM4.8,6.6c-0.5,0-1.1-0.4-1.1-0.9c0-0.5,0.5-0.9,1.1-0.9c0.5,0,0.9,0.4,0.9,0.9C5.7,6.3,5.3,6.6,4.8,6.6z M20,12.3c0-2.8-2.8-5.1-6-5.1c-3.4,0-6,2.3-6,5.1s2.6,5.1,6,5.1c0.7,0,1.4-0.2,2.1-0.4l1.9,1.1l-0.5-1.8C18.9,15.3,20,13.9,20,12.3zM12,11.4c-0.4,0-0.7-0.4-0.7-0.7c0-0.4,0.4-0.7,0.7-0.7c0.5,0,0.9,0.4,0.9,0.7C12.9,11.1,12.6,11.4,12,11.4zM15.9,11.4c-0.4,0-0.7-0.4-0.7-0.7c0-0.4,0.4-0.7,0.7-0.7c0.5,0,0.9,0.4,0.9,0.7C16.8,11.1,16.5,11.4,15.9,11.4z"/>
            </svg>';
            break;

        case 'strava':
            return '<svg
            class="st-icon"
            width="20"
            height="20"
            viewBox="0 0 20 20"
            aria-label="Strava Icon">
                <path d="M12.3,13.9l-1.4-2.7h2.8L12.3,13.9z M20,3v14c0,1.7-1.3,3-3,3H3c-1.7,0-3-1.3-3-3V3c0-1.7,1.3-3,3-3h14C18.7,0,20,1.3,20,3zM15.8,11.1h-2.1L9,2l-4.7,9.1H7L9,7.5l1.9,3.6H8.8l3.5,6.9L15.8,11.1z"/>
            </svg>';
            break;

        case 'flickr':
            return '<svg
            class="st-icon"
            width="20"
            height="20"
            viewBox="0 0 20 20"
            aria-label="Flickr Icon">
                <path d="M4.7 14.7C2.1 14.8 0 12.6 0 10c0-2.5 2.1-4.7 4.8-4.7 2.6 0 4.7 2.1 4.7 4.8 0 2.6-2.2 4.7-4.8 4.6z"/>
                <path d="M15.3 5.3C18 5.3 20 7.5 20 10c0 2.6-2.1 4.7-4.7 4.7-2.5 0-4.7-2-4.7-4.7-.1-2.6 2-4.7 4.7-4.7z"/>
            </svg>';
            break;

        case 'phone':
            return '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M19.6324 15.6665L15.0688 11.5171C14.8531 11.321 14.5696 11.2165 14.2782 11.2255C13.9868 11.2345 13.7104 11.3564 13.5071 11.5654L10.8206 14.3283C10.1739 14.2048 8.87389 13.7995 7.53567 12.4646C6.19745 11.1253 5.79217 9.82189 5.67204 9.17972L8.43268 6.49205C8.64196 6.28899 8.76402 6.01247 8.77303 5.72101C8.78204 5.42955 8.6773 5.14601 8.48096 4.93042L4.3327 0.36789C4.13628 0.151615 3.86328 0.0204285 3.5717 0.00219121C3.28011 -0.016046 2.9929 0.0801029 2.77106 0.270218L0.334872 2.3595C0.140775 2.5543 0.024925 2.81357 0.0092979 3.08812C-0.00754213 3.36878 -0.328625 10.0172 4.82667 15.1748C9.32408 19.6711 14.9576 20 16.5092 20C16.7359 20 16.8752 19.9933 16.9122 19.991C17.1867 19.9757 17.4458 19.8593 17.6397 19.6643L19.7279 17.227C19.9187 17.0059 20.0156 16.7189 19.9978 16.4273C19.9799 16.1358 19.8488 15.8627 19.6324 15.6665Z" fill="#F7F7F7"/>
                    </svg>';
            break;

        case 'clock':
            return '<svg width="20" height="20" viewBox="0 0 20 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M10 0C4.486 0 0 4.486 0 10C0 15.514 4.486 20 10 20C15.514 20 20 15.514 20 10C20 4.486 15.514 0 10 0ZM13.293 14.707L9 10.414V4H11V9.586L14.707 13.293L13.293 14.707Z" fill="#F7F7F7"></path>
                    </svg>';
            break;

        case 'email':
            return '<svg width="19" height="20" viewBox="0 0 19 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M0.597539 9.91691L4.0498 11.428L13.9986 6.00061L7.9981 13.0011L16.5988 16.9174C16.7458 16.9819 16.9063 17.0099 17.0665 16.9992C17.2267 16.9886 17.382 16.9394 17.5193 16.8561C17.6565 16.7727 17.7716 16.6575 17.8549 16.5202C17.9382 16.3829 17.9873 16.2276 17.9979 16.0674L18.9979 1.06624C19.0091 0.892608 18.9748 0.71907 18.8985 0.5627C18.8222 0.40633 18.7066 0.272517 18.5629 0.174429C18.4192 0.0763408 18.2524 0.0173578 18.079 0.00328408C17.9056 -0.0107897 17.7315 0.0205308 17.5738 0.0941635L0.572538 8.09477C0.399114 8.17705 0.252971 8.30741 0.15149 8.47035C0.0500092 8.63328 -0.00253922 8.82193 9.43511e-05 9.01387C0.00272792 9.2058 0.0604325 9.39294 0.166346 9.55303C0.272259 9.71312 0.421923 9.83942 0.597539 9.91691ZM5.99795 19.0016L10.7743 16.6854L5.99795 14.4573V19.0016Z" fill="#F7F7F7"/>
                    </svg>';
            break;

        case 'location':
            return '<svg width="16" height="20" viewBox="0 0 16 20" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M7.85715 0C5.77406 0.00245748 3.77699 0.831051 2.30403 2.30402C0.831059 3.77699 0.00246584 5.77405 8.3592e-06 7.85714C-0.00248656 9.55945 0.553566 11.2156 1.58287 12.5714C1.58287 12.5714 1.79715 12.8536 1.83215 12.8943L7.85715 20L13.885 12.8907C13.9164 12.8529 14.1314 12.5714 14.1314 12.5714L14.1322 12.5693C15.1609 11.214 15.7167 9.55866 15.7143 7.85714C15.7118 5.77405 14.8832 3.77699 13.4103 2.30402C11.9373 0.831051 9.94024 0.00245748 7.85715 0ZM7.85715 10.7143C7.29206 10.7143 6.73966 10.5467 6.26981 10.2328C5.79995 9.91882 5.43375 9.4726 5.2175 8.95052C5.00125 8.42845 4.94466 7.85397 5.05491 7.29974C5.16515 6.74551 5.43727 6.23642 5.83685 5.83684C6.23642 5.43726 6.74552 5.16514 7.29975 5.0549C7.85398 4.94466 8.42846 5.00124 8.95053 5.21749C9.47261 5.43374 9.91883 5.79994 10.2328 6.2698C10.5467 6.73965 10.7143 7.29205 10.7143 7.85714C10.7133 8.61461 10.412 9.34079 9.87641 9.8764C9.3408 10.412 8.61462 10.7133 7.85715 10.7143Z" fill="#F7F7F7"/>
                    </svg>';
            break;

        default:
            # code...
            break;
    }
}

// Add Meta Box to post
add_action('add_meta_boxes', 'multi_media_uploader_meta_box');

function multi_media_uploader_meta_box()
{
    add_meta_box('my-post-box', 'Media Field', 'multi_media_uploader_meta_box_func', array('post', 'page', 'ecp-franchise', 'ecp-portfolio', 'ecp-testimonial', 'ecp-team', 'ecp-event', 'courses', 'tribe_events'), 'normal', 'high');
}

function multi_media_uploader_meta_box_func($post)
{
    $banner_img = get_post_meta($post->ID, 'post_banner_img', true);
    ?>
    <style type="text/css">
        .multi-upload-medias ul li .delete-img {
            position: absolute;
            right: 3px;
            top: 2px;
            background: aliceblue;
            border-radius: 50%;
            cursor: pointer;
            font-size: 14px;
            line-height: 20px;
            color: red;
        }

        .multi-upload-medias ul li {
            width: 120px;
            display: inline-block;
            vertical-align: middle;
            margin: 5px;
            position: relative;
        }

        .multi-upload-medias ul li img {
            width: 100%;
        }
    </style>

    <table cellspacing="10" cellpadding="10">
        <tr>
            <td><?php echo esc_html__('Banner Image', 'nsta-main'); ?></td>
            <td>
                <?php echo multi_media_uploader_field('post_banner_img', $banner_img); ?>
            </td>
        </tr>
    </table>

    <script type="text/javascript">
        jQuery(function ($) {

            $('body').on('click', '.wc_multi_upload_image_button', function (e) {
                e.preventDefault();

                var button = $(this),
                    custom_uploader = wp.media({
                        title: 'Insert image',
                        button: { text: 'Use this image' },
                        multiple: true
                    }).on('select', function () {

                        var attachments = custom_uploader.state().get('selection'),
                            attachment_ids = [],
                            i = 0,
                            attech_ids = '';

                        attachments.each(function (attachment) {
                            attachment_ids[i] = attachment['id'];
                            attech_ids += ',' + attachment['id'];

                            if (attachment.attributes.type === 'image') {
                                $(button).siblings('ul').append(
                                    '<li data-attechment-id="' + attachment['id'] + '"><a href="' + attachment.attributes.url + '" target="_blank"><img class="true_pre_image" src="' + attachment.attributes.url + '" /></a><i class=" dashicons dashicons-no delete-img"></i></li>'
                                );
                            } else {
                                $(button).siblings('ul').append(
                                    '<li data-attechment-id="' + attachment['id'] + '"><a href="' + attachment.attributes.url + '" target="_blank"><img class="true_pre_image" src="' + attachment.attributes.icon + '" /></a><i class=" dashicons dashicons-no delete-img"></i></li>'
                                );
                            }
                            i++;
                        });


                        var ids = $(button).siblings('.attechments-ids').val();
                        if (ids) {
                            ids = ids + attech_ids;
                            $(button).siblings('.attechments-ids').val(ids);
                        } else {
                            $(button).siblings('.attechments-ids').val(attachment_ids);
                        }

                        $(button).siblings('.wc_multi_remove_image_button').show();
                    })
                        .open();
            });

            $('body').on('click', '.wc_multi_remove_image_button', function () {
                $(this).hide().prev().val('').prev().addClass('button').html('Add Media');
                $(this).parent().find('ul').empty();
                return false;
            });

        });

        jQuery(document).ready(function ($) {
            $(document).on('click', '.multi-upload-medias ul li i.delete-img', function () {
                var ids = [];
                $(this).parent().remove();

                $('.multi-upload-medias ul li').each(function () {
                    ids.push($(this).attr('data-attechment-id'));
                });

                $('.multi-upload-medias').find('input[type="hidden"]').val(ids);
            });
        });
    </script>

    <?php
}


function multi_media_uploader_field($name, $value = '')
{
    $image = '">Add Media';
    $image_str = '';
    $image_size = 'full';
    $display = 'none';
    $value = explode(',', $value);

    if (!empty($value)) {
        foreach ($value as $values) {
            if ($image_attributes = wp_get_attachment_image_src($values, $image_size)) {
                $image_str .= '<li data-attechment-id=' . $values . '><a href="' . $image_attributes[0] . '" target="_blank"><img src="' . $image_attributes[0] . '" /></a><i class="dashicons dashicons-no delete-img"></i></li>';
            }
        }
    }

    if ($image_str) {
        $display = 'inline-block';
    }

    return '<div class="multi-upload-medias"><ul>' . $image_str . '</ul><a href="#" class="wc_multi_upload_image_button button' . $image . '</a><input type="hidden" class="attechments-ids ' . $name . '" name="' . $name . '" id="' . $name . '" value="' . esc_attr(implode(',', $value)) . '" /><a href="#" class="wc_multi_remove_image_button button" style="display:inline-block;display:' . $display . '">Remove media</a></div>';
}

// Save Meta Box values.
add_action('save_post', 'wc_meta_box_save');

function wc_meta_box_save($post_id)
{
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }
    if (isset($_POST['post_banner_img'])) {
        update_post_meta($post_id, 'post_banner_img', sanitize_text_field($_POST['post_banner_img']));
    }
}

if (!function_exists('education_center_pro_add_category_image')):
    /**
     * Adding category image
     */
    function education_center_pro_add_category_image($taxonomy)
    { ?>
        <div class="form-field term-group">
            <label for="category-image-id"><?php esc_html_e('Image', 'education-center-pro'); ?></label>
            <input type="hidden" id="category-image-id" name="category-image-id" class="custom_media_url" value="">
            <div id="category-image-wrapper"></div>
            <p>
                <input type="button" class="button button-secondary ct_tax_media_button" id="ct_tax_media_button"
                    name="ct_tax_media_button" value="<?php esc_attr_e('Add Image', 'education-center-pro'); ?>" />
                <input type="button" class="button button-secondary ct_tax_media_remove" id="ct_tax_media_remove"
                    name="ct_tax_media_remove" value="<?php esc_attr_e('Remove Image', 'education-center-pro'); ?>" />
            </p>
        </div>
        <?php
    }
endif;
add_action('category_add_form_fields', 'education_center_pro_add_category_image');

if (!function_exists('education_center_pro_save_category_image')):
    /*
     * Save the form field
     * @since 1.0.0
     */
    function education_center_pro_save_category_image($term_id, $tt_id)
    {
        if (isset($_POST['category-image-id']) && '' !== $_POST['category-image-id']) {
            $image = $_POST['category-image-id'];
            add_term_meta($term_id, 'category-image-id', $image, true);
        }
    }
endif;
add_action('created_category', 'education_center_pro_save_category_image', 10, 2);

if (!function_exists('education_center_pro_update_category_image')):
    /*
     * Edit the form field
     * @since 1.0.0
     */
    function education_center_pro_update_category_image($term, $taxonomy)
    { ?>
        <tr class="form-field term-group-wrap">
            <th scope="row">
                <label for="category-image-id"><?php esc_html_e('Image', 'education-center-pro'); ?></label>
            </th>
            <td>
                <?php $image_id = get_term_meta($term->term_id, 'category-image-id', true); ?>
                <input type="hidden" id="category-image-id" name="category-image-id" value="<?php echo esc_attr($image_id); ?>">
                <div id="category-image-wrapper">
                    <?php if ($image_id) { ?>
                        <?php echo wp_get_attachment_image($image_id, 'thumbnail', false, array('itemprop' => 'image')); ?>
                    <?php } ?>
                </div>
                <p>
                    <input type="button" class="button button-secondary ct_tax_media_button" id="ct_tax_media_button"
                        name="ct_tax_media_button" value="<?php esc_attr_e('Add Image', 'education-center-pro'); ?>" />
                    <input type="button" class="button button-secondary ct_tax_media_remove" id="ct_tax_media_remove"
                        name="ct_tax_media_remove" value="<?php esc_attr_e('Remove Image', 'education-center-pro'); ?>" />
                </p>
            </td>
        </tr>
    <?php }
endif;
add_action('category_edit_form_fields', 'education_center_pro_update_category_image', 10, 2);

if (!function_exists('education_center_pro_updated_category_image')):
    /**
     * Updating category image
     */
    function education_center_pro_updated_category_image($term_id, $tt_id)
    {
        if (isset($_POST['category-image-id']) && '' !== $_POST['category-image-id']) {
            $image = $_POST['category-image-id'];
            update_term_meta($term_id, 'category-image-id', $image);
        } else {
            update_term_meta($term_id, 'category-image-id', '');
        }
    }
endif;
add_action('edited_category', 'education_center_pro_updated_category_image', 10, 2);

if (!function_exists('good_looking_blog_pro_load_media')):
    /**
     * Enqueue admin css
     */
    function good_looking_blog_pro_load_media()
    {
        wp_enqueue_media();
    }
endif;
add_action('admin_enqueue_scripts', 'good_looking_blog_pro_load_media');

if (!function_exists('good_looking_blog_pro_category_image_uploader_script')):
    /**
     * Enqueue image uploader
     */
    function good_looking_blog_pro_category_image_uploader_script()
    {
        wp_enqueue_script('uploader', get_stylesheet_directory_uri() . '/assets/js/upload.js', array('jquery'), EDUCATION_CENTER_PRO_THEME_VERSION, true);
    }
endif;
add_action('admin_footer', 'good_looking_blog_pro_category_image_uploader_script');

/**
 * Team Single Information
 */
function education_center_pro_team_info()
{
    $designation = get_post_meta(get_the_ID(), '_education_center_pro_designation', true);
    $experience = get_post_meta(get_the_ID(), '_education_center_pro_experience', true);
    $email = get_post_meta(get_the_ID(), '_education_center_pro_email', true);
    $website = get_post_meta(get_the_ID(), '_education_center_pro_website', true);
    $phone = get_post_meta(get_the_ID(), '_education_center_pro_phone', true);

    if ($designation || $experience || $email || $website || $phone) {
        $designation_e = (isset($designation) && $designation) ? $designation : '';
        $experience_e = (isset($experience) && $experience) ? $experience : '';
        $email_e = (isset($email) && $email) ? $email : '';
        $website_e = (isset($website) && $website) ? $website : '';
        $phone_e = (isset($phone) && $phone) ? $phone : ''; ?>
        <ul>
            <?php
            if ($designation_e)
                echo '<li>' . esc_html__('Role: ', 'education-center-pro') . esc_html($designation_e) . '</li>';
            if ($experience_e)
                echo '<li>' . esc_html__('Experience: ', 'education-center-pro') . esc_html($experience_e) . '</li>';
            if ($email_e)
                echo '<li><a href="' . esc_url('mailto:' . sanitize_email($email_e)) . '">' . esc_html__('Email: ', 'education-center-pro') . esc_html($email_e) . '</a></li>';
            if ($website_e)
                echo '<li><a href="' . esc_url($website_e) . '">' . esc_html__('Website: ', 'education-center-pro') . esc_html($website_e) . '</a></li>';
            if ($phone_e)
                echo '<li><a href="' . esc_url('tel:' . preg_replace('/[^\d+]/', '', $phone_e)) . '">' . esc_html__('Phone: ', 'education-center-pro') . esc_html($phone_e) . '</a></li>';
            ?>
        </ul>
    <?php }
}

// ------------------------------------Ayush---------------------------------------------------------------
// ------------------------------------Ayush---------------------------------------------------------------
// ------------------------------------Ayush---------------------------------------------------------------
// ------------------------------------Ayush---------------------------------------------------------------
// ------------------------------------Ayush---------------------------------------------------------------
// ------------------------------------Ayush---------------------------------------------------------------
// ------------------------------------Ayush---------------------------------------------------------------


add_action('add_meta_boxes', 'nsta_main_courses_shortcode_metabox');

function nsta_main_courses_shortcode_metabox()
{

    add_meta_box(
        'nsta_main_courses_shortcode_details', // $id
        __('Additional Info', 'education-center-pro'), // $title
        'nsta_main_courses_shortcode_details_callback', // $callback
        'courses', // $post_type
        'side', // $context
        'high' // $priority
    );
}

function nsta_main_courses_shortcode_details_callback()
{
    global $post;
    wp_nonce_field(basename(__FILE__), 'nsta_main_courses_shortcode_details_nonce');

    $short_code = get_post_meta($post->ID, '_nsta_main_courses_shortcode', true);

    ?>

    <div class="clearfix">
        <label class="bold-label float-left input_label"
            for="nm_course_shortcode"><?php esc_html_e('Courses Form Shortcode', 'education-center-pro'); ?></label>
        <div class="below_row_input float-left"><input type="text" id="nm_course_shortcode" name="nm_course_shortcode"
                value="<?php echo esc_attr($short_code); ?>" /></div>
    </div>

    <?php
}

function nsta_main_courses_save_meta($post_id)
{
    // Check if our nonce is set.
    if (!isset($_POST['nsta_main_courses_shortcode_details_nonce']) || !wp_verify_nonce($_POST['nsta_main_courses_shortcode_details_nonce'], basename(__FILE__))) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (isset($_POST['post_type'])) {
        if (!current_user_can('edit_post', $post_id))
            return;
    }

    if (!isset($_POST['nm_course_shortcode']))
        return;

    // Sanitize user input.
    $course_shortcode = isset($_POST['nm_course_shortcode']) ? sanitize_text_field($_POST['nm_course_shortcode']) : '';

    // Update the meta field in the database.
    update_post_meta($post_id, '_nsta_main_courses_shortcode', $course_shortcode);
}
add_action('save_post', 'nsta_main_courses_save_meta');

function nsta_main_courses_shortcode()
{
    $shortcode = get_theme_mod('courses_form_shortcode');
    $short_code = get_post_meta(get_the_ID(), '_nsta_main_courses_shortcode', true);
    if ($short_code) {
        echo do_shortcode($short_code);
    } else {
        if ($shortcode)
            echo do_shortcode($shortcode);
    }
}
add_action('tutor_course/single/after/sidebar', 'nsta_main_courses_shortcode');

function nsta_main_tutor_lms_social_share()
{
    $icons = array(
        'facebook' => array('share_class' => 's_facebook', 'icon_html' => '<i class="tutor-icon-facebook"></i>'),
        'twitter' => array('share_class' => 's_twitter', 'icon_html' => '<i class="tutor-icon-twitter"></i>'),
        'linkedin' => array('share_class' => 's_linkedin', 'icon_html' => '<i class="tutor-icon-linkedin"></i>'),
        'gmail' => array('share_class' => 's_gmail', 'icon_html' => '<i class="tutor-icon-gmail"></i>'),
    );
    return $icons;
}
add_filter('tutor_social_share_icons', 'nsta_main_tutor_lms_social_share');

function custom_translation_callback($translated_text, $text, $domain)
{
    if ($text === 'Start Learning' && $domain === 'tutor') {
        $translated_text = 'Read more';
    }
    if ($text === 'Enroll Course' && $domain === 'tutor') {
        $translated_text = 'Read more';
    }
    return $translated_text;
}
add_filter('gettext', 'custom_translation_callback', 10, 3);



// Load jQuery early on the frontend
add_action('wp_enqueue_scripts', function () {
    if (!is_admin()) {
        wp_enqueue_script('jquery');
    }
}, 1);

// Accessibility fixes: aria-labels, alt text, link names
add_action('wp_footer', function () { ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const set = (sel, label) =>
                document.querySelectorAll(sel).forEach(el => {
                    if (!el.getAttribute('aria-label')) el.setAttribute('aria-label', label);
                });

            // Header controls
            set('button.search', 'Open site search');
            set('button.close', 'Close search');
            set('button.menu-toggle, button.menu-toggle-btn, .menu-toggle', 'Toggle menu');

            // Fallback alt text (only where truly missing)
            document.querySelectorAll('img:not([alt])').forEach(img => {
                const title = img.getAttribute('title') || '';
                if (title.trim()) { img.setAttribute('alt', title.trim()); }
                else {
                    const src = (img.getAttribute('data-src') || img.getAttribute('src') || '').split('/').pop();
                    const guess = src.replace(/\.[a-z0-9]+$/i, '').replace(/[-_]+/g, ' ').trim();
                    img.setAttribute('alt', guess || 'Image');
                }
            });

            // Links without discernible text (social icons, “#” links, thumbnails)
            document.querySelectorAll('a[href]').forEach(link => {
                const hasText = link.textContent.trim().length > 0;
                const hasAria = !!link.getAttribute('aria-label');
                if (!hasText && !hasAria) {
                    const img = link.querySelector('img[alt]');
                    if (img && img.alt.trim()) { link.setAttribute('aria-label', img.alt.trim()); return; }

                    const href = link.href;
                    if (/facebook\.com/i.test(href)) link.setAttribute('aria-label', 'Visit us on Facebook');
                    else if (/instagram\.com/i.test(href)) link.setAttribute('aria-label', 'Visit us on Instagram');
                    else if (/linkedin\.com/i.test(href)) link.setAttribute('aria-label', 'Visit us on LinkedIn');
                    else if (/(^|\/\/)x\.com/i.test(href) || /twitter\.com/i.test(href)) link.setAttribute('aria-label', 'Visit us on Twitter/X');
                    else if (/vimeo\.com/i.test(href)) link.setAttribute('aria-label', 'Play video');
                    else if (href === '#' || href.endsWith('/#')) link.setAttribute('aria-label', 'Open link');
                    else {
                        try {
                            const u = new URL(href);
                            const slug = (u.pathname.split('/').filter(Boolean).pop() || '').replace(/[-_]+/g, ' ').trim();
                            if (slug) link.setAttribute('aria-label', slug.charAt(0).toUpperCase() + slug.slice(1));
                        } catch (e) { }
                    }
                }
            });
        });
    </script>
<?php }, 99);

// Add aria-labels to social links automatically
add_filter('walker_nav_menu_start_el', function ($item_output, $item, $depth, $args) {
    if (strpos($item_output, 'facebook.com') !== false) {
        $item_output = str_replace('<a ', '<a aria-label="Visit us on Facebook" ', $item_output);
    }
    if (strpos($item_output, 'instagram.com') !== false) {
        $item_output = str_replace('<a ', '<a aria-label="Visit us on Instagram" ', $item_output);
    }
    if (strpos($item_output, 'linkedin.com') !== false) {
        $item_output = str_replace('<a ', '<a aria-label="Visit us on LinkedIn" ', $item_output);
    }
    if (strpos($item_output, 'x.com') !== false) {
        $item_output = str_replace('<a ', '<a aria-label="Visit us on Twitter/X" ', $item_output);
    }
    return $item_output;
}, 10, 4);


// functions.php
function nsta_accessibility_fixes()
{
    ?>
    <script>
        (function () {
            function applyA11yLabels() {
                var isMobile = window.matchMedia('(max-width: 991px)').matches;

                var btnMain = document.querySelector('button.toggle-btn.toggle-main');
                var btnOff = document.querySelector('button.toggle-btn.toggle-off');

                if (btnMain) {
                    if (isMobile) {
                        var menu = document.querySelector('#primary-menu');
                        if (menu && !btnMain.getAttribute('aria-controls')) {
                            btnMain.setAttribute('aria-controls', 'primary-menu');
                        }
                        btnMain.setAttribute('aria-label', 'Open menu');
                        btnMain.setAttribute('aria-expanded', 'false');
                    } else {
                        btnMain.removeAttribute('aria-label');
                        btnMain.removeAttribute('aria-expanded');
                        btnMain.removeAttribute('aria-controls');
                    }
                }

                if (btnOff) {
                    if (isMobile) {
                        btnOff.setAttribute('aria-label', 'Close menu');
                        btnOff.setAttribute('aria-expanded', 'true');
                    } else {
                        btnOff.removeAttribute('aria-label');
                        btnOff.removeAttribute('aria-expanded');
                    }
                }

                document.querySelectorAll('ul#primary-menu li.menu-item > button.angle-down').forEach(function (btn, idx) {
                    if (isMobile) {
                        var sub = btn.closest('li.menu-item')?.querySelector('ul.sub-menu');
                        if (sub) {
                            var id = sub.id || ('submenu-' + idx);
                            sub.id = id;
                            btn.setAttribute('aria-controls', id);
                        }
                        btn.setAttribute('aria-label', 'Expand submenu');
                        if (!btn.hasAttribute('aria-expanded')) btn.setAttribute('aria-expanded', 'false');
                    } else {
                        btn.removeAttribute('aria-label');
                        btn.removeAttribute('aria-controls');
                        btn.removeAttribute('aria-expanded');
                    }
                });

                var footerLink = document.querySelector('div.container div.footer-div div.right > a[href^="https://ecommercesolutionhub.com"]');
                if (footerLink) {
                    if (isMobile) {
                        footerLink.setAttribute('aria-label', 'Visit eCommerce Solution Hub (opens in new tab)');
                        footerLink.setAttribute('rel', 'noopener');
                    }
                }
            }

            function wireToggles() {
                ['button.toggle-btn.toggle-main', 'button.toggle-btn.toggle-off',
                    'ul#primary-menu li.menu-item > button.angle-down'
                ].forEach(function (sel) {
                    document.querySelectorAll(sel).forEach(function (btn) {
                        btn.addEventListener('click', function () {
                            if (window.matchMedia('(max-width: 991px)').matches) {
                                var expanded = btn.getAttribute('aria-expanded');
                                if (expanded !== null) {
                                    btn.setAttribute('aria-expanded', expanded === 'true' ? 'false' : 'true');
                                }
                            }
                        }, { passive: true });
                    });
                });
            }

            document.addEventListener('DOMContentLoaded', function () {
                applyA11yLabels();
                wireToggles();
            });
            window.addEventListener('resize', applyA11yLabels);
        })();
    </script>
    <?php
}
add_action('wp_footer', 'nsta_accessibility_fixes');  // ✅ loads in footer, async-safe

// --- Defer almost all JS to cut TBT (Central only) ---
add_filter('script_loader_tag', function ($tag, $handle, $src) {
    if (is_admin())
        return $tag;
    $exclude = [
        'jquery',
        'jquery-core',
        'jquery-migrate', // keep base jQuery in order
        'gtm',
        'gtag',
        'google-gtagjs',
        'monsterinsights-frontend', // analytics
        'recaptcha',
        'google-recaptcha',
        'wpcf7-recaptcha',
        'contact-form-7',
        'wpcf7',
        'wpforms', // forms/captcha
        'moment'
    ];
    foreach ($exclude as $needle) {
        if (stripos($handle, $needle) !== false)
            return $tag;
    }
    if (strpos($tag, ' defer ') === false)
        $tag = str_replace(' src', ' defer src', $tag);
    return $tag;
}, 10, 3);

// Kill classic WP bloat
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
add_action('init', function () {
    remove_action('wp_head', 'wp_oembed_add_discovery_links');
    remove_action('wp_head', 'rest_output_link_wp_head');
    remove_action('wp_head', 'wlwmanifest_link');
    remove_action('wp_head', 'rsd_link');
});

// Drop jQuery Migrate (faster parse). Re-enable if anything breaks.
add_action('wp_default_scripts', function ($s) {
    if (!is_admin() && isset($s->registered['jquery'])) {
        $s->registered['jquery']->deps = array_diff($s->registered['jquery']->deps, ['jquery-migrate']);
    }
});




/* CENTRAL — Home hero LCP + CLS (covers <img> and CSS bg) */

function _central_only_host_guard()
{
    $host = wp_parse_url(home_url(), PHP_URL_HOST);
    return (strpos($host, 'central.nsta.edu.au') !== false);
}

/** A) Preload hero (works even if hero is CSS background) + reserve space */
add_action('wp_head', function () {
    if (!_central_only_host_guard() || !is_front_page())
        return;

    // Home hero image (provided)
    $hero_url = 'https://central.nsta.edu.au/wp-content/uploads/2025/08/NSTA-Central-About-us-page-Banner-.png';

    printf('<link rel="preload" as="image" href="%s">', esc_url($hero_url));

    // Reserve aspect-ratio to stop CLS for both img and background heroes
    echo '<style>
    .home .wp-custom-header img,
    .home .header-hero img,
    .home .hero img,
    .home .banner img { aspect-ratio: 16/9; height: auto; }
   
  </style>';
}, 1);

/** B) If hero is an <img>, mark it as high priority + skip lazy */
add_filter('wp_get_attachment_image_attributes', function ($attr, $att, $size) {
    if (!_central_only_host_guard() || !is_front_page())
        return $attr;

    $classes = isset($attr['class']) ? $attr['class'] : '';
    if (preg_match('/(hero|banner|header|wp-custom-header)/i', $classes)) {
        $attr['loading'] = 'eager';
        $attr['fetchpriority'] = 'high';
        $attr['decoding'] = 'async';
        $attr['class'] = trim($classes . ' skip-lazy');
        $attr['data-no-lazy'] = '1'; // many lazyload plugins respect this
    }
    return $attr;
}, 10, 3);

/** A) Hero image from Custom Header – make it LCP-friendly on home */
add_filter('get_header_image_tag', function ($html) {
    if (!function_exists('_central_only_host_guard') || !_central_only_host_guard())
        return $html; // safety
    if (!is_front_page())
        return $html; // only homepage
    if (strpos($html, 'fetchpriority') === false) {
        // add exactly once, to the first <img ...>
        $html = preg_replace(
            '/<img\b/',
            '<img loading="eager" fetchpriority="high" decoding="async" class="skip-lazy" data-no-lazy="1"',
            $html,
            1
        );
    }
    return $html;
}, 10, 1);

/** B) Preconnect for Google Fonts (single copy) */
add_action('wp_head', function () {
    if (!function_exists('_central_only_host_guard') || !_central_only_host_guard())
        return; // safety
    echo '<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>' . "\n";
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">' . "\n";
    // tiny bonus: cheap fallbacks for older browsers/DNS
    echo '<link rel="dns-prefetch" href="https://fonts.gstatic.com">' . "\n";
    echo '<link rel="dns-prefetch" href="https://fonts.googleapis.com">' . "\n";
}, 0);

/** C) Force display=swap on all Google Fonts requests */
add_filter('style_loader_src', function ($src) {
    if (!function_exists('_central_only_host_guard') || !_central_only_host_guard())
        return $src; // safety
    if (strpos($src, 'fonts.googleapis.com') !== false && strpos($src, 'display=swap') === false) {
        $src .= (strpos($src, '?') === false ? '?' : '&') . 'display=swap';
    }
    return $src;
}, 10);

/**
 * Normalize schema.org itemtype attributes (fix &quot; in nav wrapper etc.)
 */
add_action('template_redirect', function () {
    ob_start(function ($html) {
        // Fix SiteNavigationElement variants
        $html = str_replace(
            [
                'itemtype=&quot;https://schema.org/SiteNavigationElement&quot;',
                'itemtype=&quot;http://schema.org/SiteNavigationElement&quot;',
                'itemtype="&quot;https://schema.org/SiteNavigationElement&quot;"',
                'itemtype="&quot;http://schema.org/SiteNavigationElement&quot;"',
                "itemtype='&quot;https://schema.org/SiteNavigationElement&quot;'",
                "itemtype='&quot;http://schema.org/SiteNavigationElement&quot;'",
            ],
            'itemtype="https://schema.org/SiteNavigationElement"',
            $html
        );

        // Generic: convert any itemtype=&quot;https?://schema.org/Thing&quot; to proper quotes
        $html = preg_replace(
            '#itemtype=&quot;(https?://schema\.org/[A-Za-z0-9]+)&quot;#',
            'itemtype="$1"',
            $html
        );

        return $html;
    });
});

/**
 * Fix "moment is not defined" error in wp-admin
 */
function nsta_enqueue_moment_admin()
{
    wp_enqueue_script('moment');
}
add_action('admin_enqueue_scripts', 'nsta_enqueue_moment_admin');