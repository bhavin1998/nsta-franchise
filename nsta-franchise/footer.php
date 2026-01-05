<?php

/**
 * The template for displaying the footer
 *
 * Contains the closing of the #content div and all content after.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Education_Center_Pro
 */

?>
<footer id="colophon" class="site-footer" itemscope itemtype="https://schema.org/WPFooter">
    <?php education_center_pro_footer_top(); ?>
    <div class="footer-bottom">
        <div class="container">
            <div class="footer-div">
                <div class="left">
                    <?php
                    education_center_pro_footer_site_info();
                    ?>
                </div>
                <div class="right">
                    <span>Powered By</span>
                    <a href="https://ecommercesolutionhub.com.au/" target="_blank"><img src="<?php echo get_stylesheet_directory_uri() . '/assets/img/commerce.png'; ?>" alt=""></a>

                </div>
            </div>
        </div>
    </div>
</footer>
<div class="overlay"></div>
<?php education_center_pro_scroll_to_top(); ?>
</div><!-- #page -->

<?php wp_footer(); ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const courseTitleField = document.getElementById('course-title');
  if (courseTitleField) {
    const courseTitle = document.querySelector('h1')?.innerText || document.title;
    courseTitleField.value = courseTitle;
  }
});
</script>


</body>

</html>



<script>
document.addEventListener('DOMContentLoaded', function () {
  const titleEl =
    document.querySelector('h1.entry-title') ||   // WordPress default
    document.querySelector('.tutor-course-details-title') || // Tutor LMS
    document.querySelector('.course-title') ||    // fallback
    document.querySelector('h1');                 // last resort

  const hidden = document.querySelector('input[name="course-title"]');
  if (titleEl && hidden) {
    hidden.value = titleEl.textContent.trim();
  }
});
</script>
