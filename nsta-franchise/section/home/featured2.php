<?php

/**
 * Featured Second Section
 *
 * @package Education_Center_Pro
 */

$title          = get_theme_mod('featured_two_title');
$subtitle       = get_theme_mod('featured_two_subtitle');
$content        = get_theme_mod('featured_two_content');
$abt_img        = get_theme_mod('featured_two_img');
$viewmore_lbl   = get_theme_mod('featured_two_btn');
$viewmore_link  = get_theme_mod('featured_two_btn_link');
$image_align    = get_theme_mod('featured_two_caption_align', 'right-align');

if ($title || $subtitle || $content || $abt_img || ($viewmore_lbl && $viewmore_link)) { ?>
    <section class="featured <?php echo ($image_align); ?>" id="featured-section">
        <div class="container">
            <div class="featured__wrap">
                <?php if ($title || $subtitle || $content || ($viewmore_lbl && $viewmore_link)) { ?>
                <?php }
                if ($abt_img) echo '<div class="featured__img"><figure><img src="' . esc_url($abt_img) . '" alt=""></figure></div>'; ?>
                <div class="featured__intro">
                    <?php if ($title || $subtitle) { ?>
                        <div class="section-header">
                            <?php if ($subtitle) echo '<span class="section-header__info">' . esc_html($subtitle) . '</span>';
                            if ($title) echo '<h2 class="section-header__title">' . esc_html($title) . '</h2>'; ?>
                        </div>
                    <?php }
                    if ($content) echo wp_kses_post(wpautop($content));
                    if ($viewmore_lbl && $viewmore_link) echo '<a href="' . esc_url($viewmore_link) . '" class="btn btn-lg btn-primary">' . esc_html($viewmore_lbl) . '<span class="btn-arrow"></span></a>'; ?>
                </div>

            </div>
        </div>
    </section>
<?php }
