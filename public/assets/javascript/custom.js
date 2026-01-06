 $(document).on('ready', function() {



    jQuery('.responsive-button').on('click', function(){
      jQuery('.profileMenuSide').toggleClass('active');        
      if(jQuery('.profileMenuSide').hasClass('active')){
        jQuery('body').toggleClass('responsive-menu-open');
        jQuery('.profileMenuSide').toggleClass('active');
      }
      
    });

    jQuery('.menu-close-button').on('click', function(){
      jQuery('.profileMenuSide').toggleClass('active');
      if(jQuery('.profileMenuSide').hasClass('active')){
        jQuery('body').toggleClass('responsive-menu-open');       
        jQuery('.profileMenuSide').toggleClass('active');
      }
      
    });

    jQuery('.topNav .headMenuSideLink > ul > li.haveSubmenu > .caret').on('click', function(){
      if(jQuery(this).next('.submenu').is(':visible')){
        jQuery(this).next('.submenu').slideUp();
      }
      else{
        jQuery('.topNav .headMenuSideLink > ul > li.haveSubmenu > .submenu').slideUp();
        jQuery(this).next('.submenu').slideDown();
      }
      });


    $('.periodSwitch .switchBtn input').change(function() {
      if(this.checked) {
          $(this).closest('.priceBlockIn').find('.Price.monthly').addClass('d-none');
          $(this).closest('.priceBlockIn').find('.Price.yearly').removeClass('d-none');
      }
      else{
        $(this).closest('.priceBlockIn').find('.Price.monthly').removeClass('d-none');
        $(this).closest('.priceBlockIn').find('.Price.yearly').addClass('d-none');
      }
    });

      

   jQuery('.privatePropertySlider').slick({
    infinite:false,
    // vertical: true,
    slidesToShow: 3.5,
    slidesToScroll: 1,
    dots:false,
    arrows: false,
    autoplay: true,        // Enables auto play
    autoplaySpeed: 3000,
    // verticalSwiping: true,
    responsive: [
      {
      breakpoint: 1200,
      settings: {
        slidesToShow: 3.5,
        slidesToScroll: 1,
        dots:false
      }
    },
    {
      breakpoint: 992,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 1,
        dots:false
      }
    },
    {
      breakpoint: 768,
      settings: {
        slidesToShow: 2.5,
        slidesToScroll: 1,
        dots:false
      }
    },
    {
      breakpoint: 600,
      settings: {
        slidesToShow: 1,
        slidesToScroll: 1,
        dots:false
      }
    }
    // You can unslick at a given breakpoint now by adding:
    // settings: "unslick"
    // instead of a settings object
    ]
  });

   



 });

 $(function () {
    $('.selectpicker').selectpicker();
});

