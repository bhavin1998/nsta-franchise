<?php

/**
 * CTA Three Section
 *
 * @package Education_Center_Pro
 */

$cta_title        = get_theme_mod('cta_three_title');
$cta_content      = get_theme_mod('cta_three_content');
$cta_btn          = get_theme_mod('cta_three_btn_lbl', __('Enroll Now', 'education-center-pro'));
$cta_btn_link     = get_theme_mod('cta_three_btn_link', '#');
$open_new_tab     = get_theme_mod('cta_three_new_tab', false);
$new_tab = ($open_new_tab) ? 'target=_blank' : '';

if ($cta_title || $cta_subtitle || $cta_btn) { ?>
    <section id="cta-three-section" class="cta btm-cta-section btm-cta2-section">
        <div class="container">
            <div class="cta-wrap">
                <?php if ($cta_title || $cta_content) { ?>
                    <div class="cta__info">
                        <?php
                        if ($cta_title) echo '<h2 class="cta__title">' . esc_html($cta_title) . '</h2>';
                        if ($cta_content) echo '<span class="cta__text">' . wp_kses_post(wpautop($cta_content)) . '</span>';
                        ?>
                    </div>
                <?php }
                if ($cta_btn && $cta_btn_link) echo '<div class="cta__btn"><a href="' . esc_url($cta_btn_link) . '" class="btn btn-lg"' . esc_attr($new_tab) . '>' . esc_html($cta_btn) . '<span class="btn-arrow btn-arrow--dark"></span></a></div>'; ?>
            </div>
        </div>
    </section>
<?php }
