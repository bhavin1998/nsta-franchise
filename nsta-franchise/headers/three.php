<?php
/**
 * Header Three
 * 
 * @package Education_Center_Pro
 */

$phone              = get_theme_mod( 'phone', __( '(704) 555-0127', 'education-center-pro' ) ); 
$email              = get_theme_mod( 'email', __( 'willie.jennings@example.com', 'education-center-pro' ) ); 
$top_menu_btn       = get_theme_mod( 'top_header_btn_lbl', __( 'Log In', 'education-center-pro' ) ); 
$top_menu_link      = get_theme_mod( 'top_header_btn_link','#' ); 
$top_menu_btn_two   = get_theme_mod( 'top_header_btn_two_lbl', __( 'Register', 'education-center-pro' ) ); 
$top_menu_two_link  = get_theme_mod( 'top_header_btn_two_link','#' );?>

<header id="masthead" class="site-header style-three">
    <div class="header-top header-top--light">
        <div class="container">
            <?php if( $phone || $email ){ ?>
                <div class="info">
                    <?php 
                        if( $phone ) echo '<a href="' . esc_url( 'tel:' . preg_replace( '/[^\d+]/', '', $phone ) ) . '" class="tel-link"><svg width="16" height="16" viewbox="0 0 16 16" fill="#F7F7F7" xmlns="http://www.w3.org/2000/svg"><path d="M15.6643 12.2499L12.2415 9.13784C12.0797 8.99078 11.8671 8.91235 11.6486 8.91911C11.4301 8.92587 11.2227 9.01728 11.0703 9.17404L9.05539 11.2462C8.5704 11.1536 7.59536 10.8496 6.59169 9.84849C5.58803 8.84398 5.28407 7.86641 5.19397 7.38479L7.26445 5.36904C7.42141 5.21674 7.51296 5.00935 7.51972 4.79076C7.52647 4.57216 7.44791 4.35951 7.30066 4.19781L4.18946 0.775917C4.04215 0.613711 3.8374 0.515321 3.61871 0.501643C3.40002 0.487965 3.18462 0.560077 3.01824 0.702663L1.1911 2.26963C1.04552 2.41573 0.958635 2.61018 0.946915 2.81609C0.934285 3.02659 0.693472 8.01292 4.55994 11.8811C7.933 15.2533 12.1582 15.5 13.3218 15.5C13.4919 15.5 13.5963 15.4949 13.6241 15.4933C13.83 15.4817 14.0243 15.3945 14.1697 15.2482L15.7358 13.4203C15.879 13.2544 15.9516 13.0392 15.9383 12.8205C15.9249 12.6018 15.8266 12.397 15.6643 12.2499Z" /></svg>' . esc_html( $phone ) . '</a>';
                        if( $email ) echo '<a href="' . esc_url( 'mailto:' . sanitize_email( $email ) ) . '" class="email-link"><svg width="19" height="14" viewbox="0 0 19 14" fill="#F7F7F7" xmlns="http://www.w3.org/2000/svg"><path d="M17.9448 4.79271C18.0768 4.68776 18.2732 4.78594 18.2732 4.95182V11.875C18.2732 12.7721 17.5453 13.5 16.6482 13.5H2.56482C1.66768 13.5 0.939819 12.7721 0.939819 11.875V4.95521C0.939819 4.78594 1.13279 4.69115 1.2682 4.79609C2.02654 5.38516 3.03201 6.13333 6.48513 8.64193C7.19946 9.16328 8.40466 10.2602 9.60649 10.2534C10.8151 10.2635 12.044 9.14297 12.7312 8.64193C16.1844 6.13333 17.1864 5.38177 17.9448 4.79271ZM9.60649 9.16667C10.3919 9.18021 11.5226 8.17813 12.0914 7.7651C16.5838 4.50495 16.9258 4.22057 17.9617 3.40807C18.158 3.25573 18.2732 3.01875 18.2732 2.76823V2.125C18.2732 1.22786 17.5453 0.5 16.6482 0.5H2.56482C1.66768 0.5 0.939819 1.22786 0.939819 2.125V2.76823C0.939819 3.01875 1.05492 3.25234 1.25128 3.40807C2.28722 4.21719 2.62914 4.50495 7.12159 7.7651C7.69034 8.17813 8.82107 9.18021 9.60649 9.16667Z" /></svg>' . esc_html( $email ) . '</a>';
                    ?>
                </div>
            <?php } ?>
            <section class="social-wrap">
                <div class="login-links">
                    <?php if( ( $top_menu_btn && $top_menu_link ) || ( $top_menu_btn_two && $top_menu_two_link ) ){ ?>
                        <div class="login-links">
                            <ul>
                                <?php if( $top_menu_btn && $top_menu_link ) echo '<li><a href="' . esc_url( $top_menu_link ) . '" class="ecp-login">' .esc_html( $top_menu_btn ) . '</a></li>';
                                if( $top_menu_btn_two && $top_menu_two_link ) echo '<li><a href="' . esc_url( $top_menu_two_link ) . '" class="ecp-register">' . esc_html( $top_menu_btn_two ) . '</a></li>'; ?>
                            </ul>
                        </div>
                    <?php } ?>
                </div>
                <?php education_center_pro_social_links( true ); 
                education_center_pro_header_search(); ?>
            </section>
        </div>
    </div>
    <div class="desktop-header">
        <div class="header-bottom">
            <div class="container">
                <div class="header-wrapper">
                    <?php education_center_pro_site_branding(); ?>
                    <div class="nav-wrap">
                        <div class="header-left">
                            <?php education_center_pro_primary_navigation(); ?>
                        </div>
                        <div class="header-right">
                            <?php education_center_pro_header_button(); ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php 
        /**
         *  Mobile Navigation
         */
        education_center_pro_mobile_navigation();
    ?>
</header>