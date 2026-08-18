(function($) {
    'use strict';

    //======================
    // Preloader - Robust dismiss with fallback
    //======================
    function hidePreloader() {
        $('#status').fadeOut(200);
        $('#preloader').fadeOut(300, function() {
            $(this).css('display', 'none');
        });
        $('body').css({'overflow':'visible'});
    }

    $(window).on('load', hidePreloader);
    $(document).ready(function() {
        setTimeout(hidePreloader, 500);
    });

    //======================
    // Mobile menu 
    //======================
    $('#mobile-menu-toggler').on('click', function(e) {
        e.preventDefault();
        $('nav.navbar > ul').slideToggle();
    });

    $('.has-menu-child').append('<i class="menu-dropdown ti-angle-down"></i>');
    
    if ($(window).width() <= 991) {
        $('.menu-dropdown').on('click', function() {
            $(this).prev().slideToggle('slow');
            $(this).toggleClass('ti-angle-down ti-angle-up');
        });
    }

    //======================
    // Partners carousel
    //======================
    if ($('.partners-caro').length > 0 && $.fn.owlCarousel) {
        $('.partners-caro').owlCarousel({
            autoplay: true,
            dots: false,
            items: 4,
            loop: true,
            margin: 15,
            nav: false,
            smartSpeed: 500,
            responsive: {
                0: { items: 2, margin: 10 },
                400: { items: 3, margin: 20 },
                768: { items: 4, margin: 30 }
            }
        });
    }

    //======================
    // Slider carousel
    //======================
    if ($('.slider-carousel').length > 0 && $.fn.owlCarousel) {
        $('.slider-carousel').owlCarousel({
            animateIn: 'fadeIn',
            animateOut: 'fadeOut',
            autoplay: true,
            dots: false,
            loop: true,
            nav: false,
            items: 1
        });
    }

    //======================
    // Testimonial
    //======================
    if ($('.test-caro').length > 0 && $.fn.owlCarousel) {
        $('.test-caro').owlCarousel({
            dots: false,
            items: 1,
            nav: true,
            navText: ['<i class="ti-arrow-left"></i>', '<i class="ti-arrow-right"></i>'],
            smartSpeed: 500
        });
    }

    //======================
    // Course carousel
    //======================
    if ($('.course-caro').length > 0 && $.fn.owlCarousel) {
        $('.course-caro').owlCarousel({
            autoplay: true,
            loop: true,
            dots: false,
            items: 3,
            nav: true,
            navText: ['<i class="ti-arrow-left"></i>', '<i class="ti-arrow-right"></i>'],
            smartSpeed: 500,
            responsive: {
                0: { items: 1, nav: false },
                768: { items: 2, nav: false },
                992: { items: 3 }
            }
        });
    }

    //======================
    // Nice Select
    //======================
    if ($.fn.niceSelect) {
        $('.search-form select').niceSelect();
    }

    //======================
    // Contact Form Handler
    //======================
    $('.contact form, .courses-page form, #contact-form').on('submit', function(e) {
        e.preventDefault();
        var $form = $(this);
        var $btn = $form.find('button[type="submit"]');
        var originalBtnText = $btn.text();

        $btn.prop('disabled', true).text('Sending...');

        setTimeout(function() {
            $form.find('.alert-feedback, #contact-alert').remove();
            $form.prepend('<div class="alert alert-success alert-feedback" role="alert" style="margin-top:15px;"><i class="fas fa-check-circle mr-2"></i> Thank you! Your message has been received. Our team will contact you shortly.</div>');
            $form[0].reset();
            $btn.prop('disabled', false).text(originalBtnText);

            setTimeout(function() {
                $form.find('.alert-feedback').fadeOut('slow', function() {
                    $(this).remove();
                });
            }, 6000);
        }, 600);
    });

})(jQuery);
