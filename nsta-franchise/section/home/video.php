<?php
/**
 * Video Section
 * 
 * @package Education_Center_Pro
 */

$title      = get_theme_mod( 'video_block_title', __( 'LET\'S HAVE A CAMPUS TOUR', 'education-center-pro' ) ); 
$content    = get_theme_mod( 'video_block_content', __( 'We provides always our best industrial solution for our clients and always try to achieve our client\'s trust and satisfaction.', 'education-center-pro' ) ); 
$video_url  = get_theme_mod( 'video_link' ); 
$bg_image   = get_theme_mod( 'video_block_img', get_template_directory_uri() . '/assets/img/banner-video.png' );
if( $bg_image ){
    $bg_style = 'style="background-image: url(' . esc_url( $bg_image ) . ') "';
}else{
    $bg_style = '';
}

if( $title || $content || $video_url ){ ?>
    <section class="video-block" id="video-block-section" <?php if ( $bg_image ) echo $bg_style; ?>>
        <div class="container">
            <div class="video-block__wrap">
                <?php if( $title || $content ){ ?>
                    <div class="video-block__text">
                        <?php if( $title ) echo '<h2>' . esc_html( $title ) . '</h2>';
                        if( $content ) echo wp_kses_post( wpautop( $content ) ); ?>
                    </div>
                <?php } 
                if( $video_url ){ ?>
                    <div class="video-block__icon">
                        <a data-fancybox href="<?php echo esc_url( $video_url ); ?>" class="video-control-btn">
                            <!-- <svg width="81" height="80" viewbox="0 0 81 80" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <circle cx="40.4707" cy="40" r="38.5" stroke="#F7F7F7" stroke-width="3" />
                                <path d="M51.5677 41.4351L33.8952 51.6892C32.3954 52.5585 30.4707 51.5059 30.4707 49.7533V29.2451C30.4707 27.4953 32.3927 26.4399 33.8952 27.312L51.5677 37.5662C51.9089 37.7609 52.1925 38.0424 52.3898 38.3822C52.587 38.7219 52.6909 39.1078 52.6909 39.5006C52.6909 39.8934 52.587 40.2793 52.3898 40.619C52.1925 40.9588 51.9089 41.2403 51.5677 41.4351Z" fill="#F7F7F7" />
                            </svg> -->
                            <svg width="85" height="60" viewBox="0 0 85 60" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <g clip-path="url(#clip0_1176:5834)">
                                <path d="M82.6023 9.55929C82.121 7.78063 81.1822 6.15907 79.8793 4.8561C78.5764 3.55313 76.9549 2.61421 75.1762 2.13283C68.6646 0.356934 42.4574 0.356934 42.4574 0.356934C42.4574 0.356934 16.249 0.410689 9.73735 2.18659C7.95867 2.668 6.33713 3.60697 5.03421 4.91C3.7313 6.21303 2.79247 7.83465 2.31122 9.61338C0.341602 21.1833 -0.422448 38.8131 2.3653 49.9202C2.8466 51.6989 3.78545 53.3204 5.08836 54.6234C6.39128 55.9264 8.01279 56.8653 9.79144 57.3467C16.3031 59.1226 42.5109 59.1226 42.5109 59.1226C42.5109 59.1226 68.7183 59.1226 75.2296 57.3467C77.0084 56.8653 78.6299 55.9264 79.9329 54.6235C81.2359 53.3205 82.1748 51.6989 82.6561 49.9202C84.7336 38.3339 85.3737 20.7152 82.6023 9.55962V9.55929Z" fill="#FF0000"/>
                                <path d="M34.1152 42.3321L55.8564 29.7395L34.1156 17.147L34.1152 42.3321Z" fill="white"/>
                                </g>
                                <defs>
                                <clipPath id="clip0_1176:5834">
                                <rect width="83.9111" height="59" fill="white" transform="translate(0.544434 0.356934)"/>
                                </clipPath>
                                </defs>
                            </svg>
                        </a>
                    </div>
                <?php } ?>
            </div>
        </div>
    </section>
<?php }