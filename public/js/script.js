/**
 * WEBSITE: https://themefisher.com
 * TWITTER: https://twitter.com/themefisher
 * FACEBOOK: https://www.facebook.com/themefisher
 * GITHUB: https://github.com/themefisher/
 */

(function ($) {
  'use strict';

  // navbarDropdown
	if ($(window).width() < 992) {
		$('.navigation .dropdown-toggle').on('click', function () {
			$(this).siblings('.dropdown-menu').animate({
				height: 'toggle'
			}, 300);
		});
  }

  //  Count Up
  function counter() {
    var oTop;
    if ($('.counter').length !== 0) {
      oTop = $('.counter').offset().top - window.innerHeight;
    }
    if ($(window).scrollTop() > oTop) {
      $('.counter').each(function () {
        var $this = $(this),
          countTo = $this.attr('data-count');
        $({
          countNum: $this.text()
        }).animate({
          countNum: countTo
        }, {
          duration: 1000,
          easing: 'swing',
          step: function () {
            $this.text(Math.floor(this.countNum));
          },
          complete: function () {
            $this.text(this.countNum);
          }
        });
      });
    }
  }
  $(window).on('scroll', function () {
    counter();
		//.Scroll to top show/hide
    var scrollToTop = $('.scroll-top-to'),
      scroll = $(window).scrollTop();
    if (scroll >= 200) {
      scrollToTop.fadeIn(200);
    } else {
      scrollToTop.fadeOut(100);
    }
  });
	// scroll-to-top
  $('.scroll-top-to').on('click', function () {
    $('body,html').animate({
      scrollTop: 0
    }, 500);
    return false;
  });
    
  // -----------------------------
  //  Video Replace
  // -----------------------------
  $('.video-box').click(function () {
    var video = '<div class="embed-responsive embed-responsive-16by9 mb-4"><iframe class="embed-responsive-item" src="' + $(this).attr('data-video-url') + '" allowfullscreen></iframe></div>';
    $(this).parent('.video').replaceWith(video);
  });

  // Toasts (flash messages)
  // Close on ×; success/info toasts close themselves after data-autohide ms,
  // pausing while hovered or focused so they can be read.
  $('.lt-toast').each(function () {
    var $toast = $(this);
    var delay = parseInt($toast.data('autohide'), 10);
    var remaining = delay;
    var started;
    var timer;

    function close() {
      clearTimeout(timer);
      $toast.addClass('is-leaving');
      setTimeout(function () { $toast.remove(); }, 200);
    }

    function start() {
      clearTimeout(timer);
      started = Date.now();
      timer = setTimeout(close, remaining);
    }

    function pause() {
      clearTimeout(timer);
      remaining -= Date.now() - started;
    }

    $toast.find('.lt-toast__close').on('click', close);

    if (delay > 0) {
      $toast.find('.lt-toast__timer').css('animation-duration', delay + 'ms');
      $toast.on('mouseenter focusin', pause).on('mouseleave focusout', start);
      start();
    }
  });

  // Select2
  // Every <select> without the .ignore class becomes a Select2 dropdown.
  // Selects added later (e.g. AJAX-loaded sub-county, ward or term lists)
  // are picked up by the observer below, so pages need no extra calls.
  function initSelect2(context) {
    $(context).find('select:not(.ignore)').addBack('select:not(.ignore)').each(function () {
      var $select = $(this);
      if ($select.hasClass('select2-hidden-accessible')) {
        return;
      }
      var $placeholder = $select.find('option[value=""]').first();
      $select.select2({
        // Full width for form fields; inline filter selects keep their own width.
        width: $select.is('.form-control, .w-100') ? '100%' : 'resolve',
        placeholder: $placeholder.length ? $placeholder.text().trim() : undefined,
        allowClear: false,
        // Hide the search box for short lists (e.g. sort, yes/no).
        minimumResultsForSearch: 8,
        dropdownParent: $select.closest('.modal').length ? $select.closest('.modal') : $(document.body)
      });
      // Let form-field selects match the height and font of .form-control inputs.
      if ($select.hasClass('form-control')) {
        $select.next('.select2-container').addClass('select2-form-control');
      }
    });
  }
  window.initSelect2 = initSelect2;

  initSelect2(document);

  if (window.MutationObserver) {
    new MutationObserver(function (mutations) {
      mutations.forEach(function (mutation) {
        $(mutation.addedNodes).each(function () {
          if (this.nodeType === 1 && !$(this).closest('.select2-container').length) {
            initSelect2(this);
          }
        });
      });
    }).observe(document.body, { childList: true, subtree: true });
  }

  // blog post-slider
  $('.post-slider').slick({
    dots: false,
    arrows: false,
    slidesToShow: 1,
    slidesToScroll: 1,
    adaptiveHeight: true,
    autoplay: true,
    fade: true
  });

  // Client Slider 
  $('.category-slider').slick({
    dots: false,
    slidesToShow: 5,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 1500,
    nextArrow: '<i class="fa fa-chevron-right arrow-right"></i>',
    prevArrow: '<i class="fa fa-chevron-left arrow-left"></i>',
    responsive: [{
      breakpoint: 1024,
      settings: {
        slidesToShow: 4,
        slidesToScroll: 1,
        infinite: true,
        dots: false
      }
    },
    {
      breakpoint: 600,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 1
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 1,
        arrows: false
      }
    }
    // You can unslick at a given breakpoint now by adding:
    // settings: "unslick"
    // instead of a settings object
    ]
  });

  // trending-ads-slide 

  $('.trending-ads-slide').slick({
    dots: false,
    arrows: false,
    slidesToShow: 3,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 800,
    responsive: [{
      breakpoint: 1024,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1,
        infinite: true,
        dots: false
      }
    },
    {
      breakpoint: 600,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 1
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1
      }
    }
    // You can unslick at a given breakpoint now by adding:
    // settings: "unslick"
    // instead of a settings object
    ]
  });


  // product-slider
  $('.product-slider').slick({
    dots: true,
    arrows: true,
    slidesToShow: 1,
    slidesToScroll: 1,
    autoplay: false,
    autoplaySpeed: false,
    nextArrow: '<i class="fa fa-chevron-right arrow-right"></i>',
    prevArrow: '<i class="fa fa-chevron-left arrow-left"></i>',
    customPaging: function (slider, i) {
      var image = $(slider.$slides[i]).data('image');
      return '<img class="img-fluid" src="' + image + '" alt="product-img">';
    }
  });



  // tooltip
  $(function () {
    $('[data-toggle="tooltip"]').tooltip();
  });

  // bootstrap slider range
  $('.range-track').slider({});
  $('.range-track').on('slide', function (slideEvt) {
    $('.value').text('$' + slideEvt.value[0] + ' - ' + '$' + slideEvt.value[1]);
  });


})(jQuery);