jQuery(document).ready(function($) {

    $('.gallery-slider .wp-block-gallery .blocks-gallery-grid').addClass('owl-carousel');
    $('.gallery-slider .wp-block-gallery .blocks-gallery-grid').owlCarousel({
        loop: true,
        nav: true,
        autoHeight: true,
        items: 3,
        margin: 50,
        dots: false,
        thumbImage: true,
        thumbCaption: true,
        thumbsPrerendered: true,
        thumbContainerClass: 'owl-thumbs',
        responsive:{
            0:{
                items:1,
            },
            992:{
                items:2,
            },
            1200:{
                margin: 50,
            }
        }
    });
    var header = $('#masthead');
	var scrollTrigger = 100;
  	//var stickyOffset = header.offset().top;

	$(window).on('scroll', function () {
		if ($(window).scrollTop() > scrollTrigger) {
		  	header.addClass('header-sticky');
		} else {
		  	header.removeClass('header-sticky');
		}
  	});
	$('.site-header .header-search button').on("click", function() {
	  	$('.header-search-inner').hide();
	});
});