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
    $('#contactForm, .contact form').on('submit', function(e) {
        e.preventDefault();
        var $form = $(this);
        var $btn = $form.find('button[type="submit"]');
        var originalBtnHtml = $btn.html();
        var actionUrl = $form.attr('action') || 'send_mail.php';

        // Clear previous alerts
        $form.find('.alert-feedback').remove();
        $('#contact-alert').empty();

        // Show loading state
        $btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i> Sending...');

        $.ajax({
            url: actionUrl,
            type: 'POST',
            data: $form.serialize(),
            dataType: 'json'
        })
        .done(function(response) {
            if (response && response.status === 'success') {
                var successHtml = '<div class="alert alert-success alert-feedback" role="alert" style="margin-bottom:20px;"><i class="fas fa-check-circle mr-2"></i> ' + response.message + '</div>';
                
                if ($('#contact-alert').length > 0) {
                    $('#contact-alert').html(successHtml);
                } else {
                    $form.prepend(successHtml);
                }
                
                $form[0].reset();

                // Auto hide message after 8 seconds
                setTimeout(function() {
                    $('.alert-feedback').fadeOut('slow', function() {
                        $(this).remove();
                    });
                }, 8000);
            } else {
                var errMsg = (response && response.message) ? response.message : 'An error occurred while sending your message. Please try again.';
                var errHtml = '<div class="alert alert-danger alert-feedback" role="alert" style="margin-bottom:20px;"><i class="fas fa-exclamation-triangle mr-2"></i> ' + errMsg + '</div>';
                
                if ($('#contact-alert').length > 0) {
                    $('#contact-alert').html(errHtml);
                } else {
                    $form.prepend(errHtml);
                }
            }
        })
        .fail(function(xhr) {
            var errMsg = 'Unable to send message at the moment. Please reach out to us at info@smartiqedutech.com or call (+91) 93537 63876.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                errMsg = xhr.responseJSON.message;
            }
            var errHtml = '<div class="alert alert-danger alert-feedback" role="alert" style="margin-bottom:20px;"><i class="fas fa-exclamation-triangle mr-2"></i> ' + errMsg + '</div>';
            
            if ($('#contact-alert').length > 0) {
                $('#contact-alert').html(errHtml);
            } else {
                $form.prepend(errHtml);
            }
        })
        .always(function() {
            $btn.prop('disabled', false).html(originalBtnHtml);
        });
    });

})(jQuery);
