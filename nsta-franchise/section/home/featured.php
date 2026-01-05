<?php
/**
 * Featured Section
 * 
 * @package Education_Center_Pro
 */

$feat_title     = get_theme_mod( 'courses_title', __( 'Pick a Course to get started', 'education-center-pro' ) );
$subtitle       = get_theme_mod( 'courses_subtitle', __( 'FEATURED COURSES', 'education-center-pro' ) );
$btn_lbl        = get_theme_mod( 'courses_btn_lbl', __( 'Enroll Now', 'education-center-pro' ) );
$courses_cat    = get_theme_mod( 'courses_cat_select' );
$courses_tab_label   = get_theme_mod( 'courses_tab_label' );
$courses_tab_link    = get_theme_mod( 'courses_tab_link' );
$courses_new_tab     = get_theme_mod( 'courses_new_tab' );
$new_tab             = ( $courses_new_tab ) ? 'target=_blank' : '';
if( is_tutor_lms_activated() ){?>
    <section class="f-course" id="featured-course">
        <div class="container">
            <?php if( $feat_title || $subtitle ){ ?>
                <div class="section-header section-header--center">
                    <?php if( $subtitle ) echo '<span class="section-header__info">' . esc_html( $subtitle ) . '</span>';
                    if( $feat_title ) echo '<h2 class="section-header__title">' . esc_html( $feat_title ). '</h2>'; ?>
                </div>
            <?php } ?>
            <div class="f-grid">
                <div class="filters filter-button-group">
                    <?php 
                        if( $courses_cat ){
                            $args = array(
                            'taxonomy'      => 'course-category',
                            'include'       => $courses_cat,
                            'orderby'       => 'include',
                            );
                            $terms = get_terms( $args );
                        }
                        if( $terms ) : ?>
                            <div id="filters" class="button-group">  
                                <?php
                                    foreach( $terms as $t ){
                                        echo '<button class="button" data-filter=".' . esc_attr( $t->slug ) .  '">' . esc_html( $t->name ) . '</button>';    
                                    } 
                                    if( $courses_tab_label && $courses_tab_link )echo '<button class="button"><a href="' . esc_url( $courses_tab_link ) . '"' . esc_attr( $new_tab ) . '>' . esc_html( $courses_tab_label ) . '</a></button>';
                                ?>
                            </div>
                        <?php endif;
                        $args = array(
                            'post_type' => 'courses', 
                            'post_status' => 'publish', 
                            'posts_per_page' => 12
                        );
                        if( $courses_cat ){
                            $args['tax_query'] = array(
                                array(
                                    'taxonomy' => 'course-category',
                                    'field' => 'term_id',
                                    'terms' => $courses_cat,
                                )
                            );
                        }
                        $course_qry = new WP_Query( $args );   
                        if( taxonomy_exists( 'course-category' ) && $course_qry->have_posts() ){ 
                            echo '<div class="grid">';
                            while( $course_qry->have_posts() ){
                                $course_qry->the_post();
                                $courseterms = get_the_terms( get_the_ID(), 'course-category' );
                                $term_slug   = '';
                                if ( $courseterms ){
                                    foreach ($courseterms as $term){
                                    $term_slug =  $term_slug . ' ' . $term->slug;  
                                    }
                                } 
                                $term_list   = get_the_term_list( get_the_ID(), 'course-category' ); 
                                $course_lvl  = get_post_meta( get_the_ID(), '_tutor_course_price_type', true ); ?>
                                <div class="f-wrap <?php if( ! empty( $terms ) ) echo esc_attr( $term_slug ); ?>" data-category="<?php if( ! empty( $terms ) ) echo esc_attr( $term_slug ); ?>">
                                    <div class="f-wrap__content">
                                        <div class="f-image">
                                            <?php if( has_post_thumbnail() ){
                                                the_post_thumbnail( 'education-center-pro-featured-posts', array( 'itemprop' => 'image' ) );
                                            }else{
                                                education_center_pro_get_fallback_svg( 'education-center-pro-featured-posts' );
                                            } ?>
                                        </div>
                                        <div class="f-info">
                                            <span class="category-list">
                                                <?php echo $term_list; ?>
                                            </span>
                                            <?php the_title( '<h3><a href="' . esc_url( get_permalink() ) . '">', '</a></h3>' ); ?>
                                            <span class="f-writer"><?php education_center_pro_posted_by(); ?></span>
                                        </div>
                                        <div class="f-wrap__bottom">
                                            <span class="f-wrap__price"><?php echo ( $course_lvl == 'paid' ) ? esc_html__( 'Paid','education-center-pro' ) : esc_html__( 'Free','education-center-pro' ); ?></span>
                                            <?php if( $btn_lbl ) echo '<a href="' . esc_url( get_permalink( get_the_ID() ) ) . '" class="btn-link">' . esc_html( $btn_lbl ) . '</a>'; ?>
                                        </div>
                                    </div>
                                </div>
                                <?php 
                            }
                            echo '</div>';
                            wp_reset_postdata();
                        } 
                    ?>
                </div>
            </div>
        </div>
    </section>
<?php }