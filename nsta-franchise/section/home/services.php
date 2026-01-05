<?php

/**
 * Blocks Section
 *
 * @package Education_Center_Pro
 */

$title          = get_theme_mod('services_title');
$subtitle       = get_theme_mod('services_subtitle');
$repeater       = get_theme_mod('services_repeater');
?>
<section class="banner-boxes" id="service-section">
    <div class="container">
        <div class="blocks__wrap">
            <?php if ($title || $subtitle || $repeater) { ?>
                <div class="service-head">
                    <div class="blocks_intro">
                        <?php if ($title || $subtitle) { ?>
                            <div class="section-header">
                                <?php if ($subtitle) echo '<span class="section-header__info">' . esc_html($subtitle) . '</span>';
                                if ($title) echo '<h2 class="section-header__title">' . esc_html($title) . '</h2>'; ?>
                            </div>
                        <?php } ?>
                    </div>
                </div>
                <div class="services-wrapper">
                    <?php foreach ($repeater as $service) {
                        $image          = (isset($service['image']) && $service['image']) ? $service['image'] : '';
                        $service_title  = (isset($service['title']) && $service['title']) ? $service['title'] : '';
                        $content        = (isset($service['content']) && $service['content']) ? $service['content'] : '';
                        $btn_lbl        = (isset($service['label']) && $service['label']) ? $service['label'] : '';
                        $btn_link       = (isset($service['link']) && $service['link']) ? $service['link'] : '';
                        if ($image || $service_title || $content) { ?>
                            <div class="col">
                                <div class="icon-box">
                                    <?php if ($image) { ?>
                                        <div class="icon-wrap">
                                            <?php echo wp_get_attachment_image($image, 'medium', false, array('itemprop' => 'image')); ?>
                                        </div>
                                    <?php }
                                    if ($service_title || $content) { ?>
                                        <div class="icon-text">
                                            <?php
                                            if ($service_title) echo '<h2>' . esc_html($service_title) . '</h2>';
                                            if ($content) echo '<p>' . wp_kses_post($content) . '</p>';
                                            ?>
                                        </div>
                                    <?php }
                                    if ($btn_lbl && $btn_link) echo '<a href="' . esc_url($btn_link) . '" class="btn-link">' . esc_html($btn_lbl) . '</a>'; ?>
                                </div>
                            </div>
                    <?php }
                    } ?>
                </div>

            <?php } ?>
        </div>
    </div>
</section>