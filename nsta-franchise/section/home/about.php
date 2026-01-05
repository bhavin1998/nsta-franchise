<?php
/**
 * About Section
 * 
 * @package Education_Center_Pro
 */

$title          = get_theme_mod( 'about_title', __( 'Learn something new, and Grow your skills.', 'education-center-pro' ) );
$subtitle       = get_theme_mod( 'about_subtitle', __( 'WHY SCU', 'education-center-pro' ) );
$content        = get_theme_mod( 'about_content' );
$abt_shortcode  = get_theme_mod( 'home_abt_shortcode' );
$viewmore_lbl   = get_theme_mod( 'viewmore_lbl', __( 'View More', 'education-center-pro' ) );
$viewmore_link  = get_theme_mod( 'viewmore_link' );
$image_align    = get_theme_mod( 'featured_caption_home', 'right-align' );

if( $title || $subtitle || $content || $abt_shortcode || ( $viewmore_lbl && $viewmore_link ) ){ ?>
    <section class="about <?php echo ( $image_align ); ?>" id="about-section">
        <div class="container">
            <div class="about__wrap">
                <?php if( $title || $subtitle || $content || ( $viewmore_lbl && $viewmore_link ) ){ ?>
                    <div class="about__intro">
                        <?php if( $title || $subtitle ){ ?>
                            <div class="section-header">
                                <?php if( $subtitle ) echo '<span class="section-header__info">' . esc_html( $subtitle ) . '</span>';
                                if( $title ) echo '<h2 class="section-header__title">' . esc_html( $title ) . '</h2>'; ?>
                            </div>
                        <?php } 
                        if( $content ) echo wp_kses_post( wpautop( $content ) );
                        if( $viewmore_lbl && $viewmore_link ) echo '<a href="' . esc_url( $viewmore_link ) . '" class="btn btn-lg btn-primary">' . esc_html( $viewmore_lbl ) . '<span class="btn-arrow"></span></a>'; ?>
                    </div>
                <?php }
                if( $abt_shortcode ) echo do_shortcode( $abt_shortcode );?>
            </div>
        </div>
    </section>
<?php }