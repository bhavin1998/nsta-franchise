<?php
/**
 * Partner Two Section
 * 
 * @package Education_Center_Pro
 */

$partner_title  = get_theme_mod( 'partner_two_title_home', __( 'Our Trusted Partners', 'education-center-pro' ) );
$subtitle       = get_theme_mod( 'partner_two_subtitle_home', __( 'PARTNERS', 'education-center-pro' ) );
$partners       = get_theme_mod( 'partner_two_repeater_home' );

if( $partner_title || $subtitle || $partners ) education_center_pro_partner_section( $partner_title, $subtitle, $partners, '' );