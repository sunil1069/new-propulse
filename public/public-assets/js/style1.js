(function($) {
    'use strict';


    var loop_style1_grid = $('.loop-style1-grid-slider'),
        tabs_init_slider = $('.tab-style1 .propPulse-property-nav button');



    function initializeSlick() {
        if (loop_style1_grid.length > 0) {
            loop_style1_grid.slick({
                dots: true,
                infinite: false,
                arrows: false,
                speed: 600,
                slidesToShow: 1,
                slidesToScroll: 1,
            });
        }
    }

    initializeSlick();
    tabs_init_slider.on('click', function() {
        loop_style1_grid.slick('unslick');
        setTimeout(function() {
            initializeSlick();
        }, 200);
    });




    $(document).on( 'mouseenter ' , '.loop-style1 .propPulse-post-quick-actions' , function(){
        $(this).closest('.propPulse-post-quick-actions').addClass('active');
    })
    $(document).on( 'mouseleave ' , '.loop-style1 .propPulse-post-quick-actions' , function(){
        $(this).closest('.propPulse-post-quick-actions').removeClass('active');
    })



     if($('.amentise_slider_wrap').length > 0) {
            $('.amentise_slider_wrap').slick({
                dots: false,
                infinite: false,
                arrows: true,
                speed: 600,
                slidesToShow: 2.3,
                slidesToScroll: 1,
                responsive: [
                {
                  breakpoint: 1024,
                  settings: {
                    slidesToShow: 1.2,
                    slidesToScroll: 1,
                    infinite: true
                  }
                },
                {
                  breakpoint: 767,
                  settings: {
                    arrows: false,
                    dots: true,
                    slidesToShow: 1.2,
                    slidesToScroll: 1
                  }
                },
                {
                  breakpoint: 600,
                  settings: {
                    arrows: false,
                    dots: true,
                    slidesToShow: 1,
                    slidesToScroll: 1
                  }
                },
                {
                  breakpoint: 480,
                  settings: {
                    arrows: false,
                    dots: true,
                    slidesToShow: 1,
                    slidesToScroll: 1
                  }
                }
                // You can unslick at a given breakpoint now by adding:
                // settings: "unslick"
                // instead of a settings object
              ]
            });
        }


        if($('.realestate-single-agency-reivews').length > 0) {
            $('.realestate-single-agency-reivews').slick({
              dots: false,
              infinite: false,
              speed: 300,
              slidesToShow: 2,
              slidesToScroll: 1,
              responsive: [
                {
                  breakpoint: 1024,
                  settings: {
                    slidesToShow: 2,
                    slidesToScroll: 1,
                    infinite: true
                  }
                },
                 {
                  breakpoint: 767,
                  settings: {
                    arrows: false,
                    dots: true,
                    slidesToShow: 1.2,
                    slidesToScroll: 1
                  }
                },
                {
                  breakpoint: 600,
                  settings: {
                    arrows: false,
                    dots: true,
                    slidesToShow: 1,
                    slidesToScroll: 1
                  }
                },
                {
                  breakpoint: 480,
                  settings: {
                    arrows: false,
                    dots: true,
                    slidesToShow: 1,
                    slidesToScroll: 1
                  }
                }
                // You can unslick at a given breakpoint now by adding:
                // settings: "unslick"
                // instead of a settings object
              ]
            });
        }


        if($('.brochure_Wrap').length > 0) {
            $('.brochure_Wrap').slick({
              dots: false,
              infinite: false,
              speed: 300,
              slidesToShow: 3,
              slidesToScroll: 1,
              responsive: [
                {
                  breakpoint: 1024,
                  settings: {
                    slidesToShow: 2.2,
                    slidesToScroll: 1,
                    infinite: true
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
        }




       $(document).on('click', '.realestate-faqs-accordians-list li', function () {
        if ($(this).hasClass('active')) {
            $(this).removeClass('active');
            $(this).find('.realestate-hide').slideUp();
        } else {
            $('.realestate-faqs-accordians-list li').removeClass('active');
            $(this).addClass('active');
            $('.realestate-faqs-accordians-list li .realestate-hide').slideUp();
            $(this).find('.realestate-hide').slideDown();
        }
    })

    


      $('#country-select').select2({
        dropdownCssClass: 'my-custom-dropdown',
        minimumResultsForSearch: Infinity,
    templateResult: formatCountryOption,
    templateSelection: formatCountrySelection
  });

  function formatCountryOption(state) {
    if (!state.id) return state.text;
    
    // Map phone codes to country names
    const countryNames = {
      "+1": "United States",
      "+44": "United Kingdom",
      "+91": "India",
      "+256": "Uganda"
    };

    return `${countryNames[state.id]} (${state.id})`;
  }

  function formatCountrySelection(state) {
    return state.id;  // Only show the country code when selected
  }

})(jQuery);