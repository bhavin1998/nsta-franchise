<?php

/**
 * Blocks Section
 *
 * @package Education_Center_Pro
 */

$title          = get_theme_mod('block_sec_title');
$subtitle       = get_theme_mod('block_sec_subtitle');
$content        = get_theme_mod('block_content');
$viewmore_lbl   = get_theme_mod('block_viewmore_lbl', __('View More', 'education-center-pro'));
$viewmore_link  = get_theme_mod('block_viewmore_link');
$img_one        = get_theme_mod('block_img_one');
$img_two        = get_theme_mod('block_img_two');
$img_three      = get_theme_mod('block_img_three');
?>
<section class="blocks" id="blocks-section">
    <div class="container">
        <div class="blocks__wrap">
            <?php if ($title || $subtitle || $content || ($viewmore_lbl && $viewmore_link)) { ?>
                <?php if ($img_one || $img_two || $image_three) { ?>
                    <div class="block-wrapper">
                        <div class="second-row blocks-2">
                            <div class="col">
                                <div class="card">
                                    <?php if ($img_three) { ?>
                                        <div class="block-icon">
                                            <img src="<?php echo esc_url($img_three); ?>">
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        <div class="first-row blocks-2">
                            <div class="col first-img">
                                <div class="card ">
                                    <?php if ($img_one) { ?>
                                        <div class="block-icon">
                                            <img src="<?php echo esc_url($img_one); ?>">
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                            <div class="col">
                                <div class="card">
                                    <?php if ($img_two) { ?>
                                        <div class="block-icon">
                                            <img src="<?php echo esc_url($img_two); ?>">
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>


                    </div>
                <?php } ?>
                <div class="block-head">
                    <div class="blocks_intro">
                        <?php if ($title || $subtitle) { ?>
                            <div class="section-header">
                                <?php if ($subtitle) echo '<span class="section-header__info">' . esc_html($subtitle) . '</span>';
                                if ($title) echo '<h2 class="section-header__title">' . esc_html($title) . '</h2>'; ?>
                            </div>
                        <?php }
                        if ($content) echo wp_kses_post(wpautop($content)); ?>
                    <?php }
                if ($viewmore_lbl && $viewmore_link) echo '<a href="' . esc_url($viewmore_link) . '" class="btn btn-lg btn-primary">' . esc_html($viewmore_lbl) . '<span class="btn-arrow"></span></a>'; ?>
                    </div>
                </div>

        </div>
    </div>
</section>