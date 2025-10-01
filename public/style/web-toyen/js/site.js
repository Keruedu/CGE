/*------------------------------------ Click Searchbox */
$('.ws-searchbox #show-searchbox-mobile, .block-header-bottom--searchbox #show-searchbox').on('click', function(e) {
    event.preventDefault();
    var windowWidth = $(window).width();
    $(this).closest('.block-header-bottom--searchbox').find('.block-searchbox-content').toggleClass('open');
    if (windowWidth <= 991) {
        $(this).closest('.ws-searchbox').find('.block-searchbox-content').toggleClass('open');
    }
});
/*------------------------------------ Show Language */
(function ($) {
    $('a.current-language').click(function(e) {
        e.preventDefault();
        if($(this).hasClass('active') || $(this).closest('.block-header-bottom--language').find('.option-select').hasClass('open') || $(this).closest('.wslanguage').find('.option-select').hasClass('open')){
            $(this).removeClass('active');
            $(this).closest('.block-header-bottom--language').find('.option-select').removeClass('open');
            $(this).closest('.wslanguage').find('.option-select').removeClass('open');
        }else{
            $(this).addClass('active');
            $(this).closest('.block-header-bottom--language').find('.option-select').addClass('open');
            $(this).closest('.wslanguage').find('.option-select').addClass('open');
        }
    });
})(jQuery);
/*------------------------------------ Rows Carousel */
$('.row-partner').slick({
    dots: false,
    arrows: false,
    infinite: false,
    speed: 1000,
    slidesToShow: 5,
    slidesToScroll: 1,
    autoplay: true,
    autoplaySpeed: 3000,
    responsive: [
    {
        breakpoint: 1025,
        settings: {
            slidesToShow: 5,
            slidesToScroll: 3,
            infinite: true,
        }
    },
    {
        breakpoint: 780,
        settings: {
            slidesToShow: 4,
            slidesToScroll: 2
        }
    },
    {
        breakpoint: 480,
        settings: {
            slidesToShow: 2,
            slidesToScroll: 1
        }
    }
// You can unslick at a given breakpoint now by adding:
// settings: "unslick"
// instead of a settings object
]
});
var mzOptions = {
    zoomMode:true,
    onExpandClose: function(){MagicZoom.refresh();}
};
/*------------------------------------ Click Type Product */
// $('.type-product-item ul li a').each(function(i) {
//     $(this).click(function(e){
//         e.preventDefault();
//         $(this).closest(".type-product-item").find("ul li a").removeClass("active");
//         $(this).addClass("active");
//         // $(this).toggleClass('active');
//     });
// });

// $('.type-product-item ul li a').click(function(e){
//   e.preventDefault();
//   $('.type-product-item ul li a').each(function(i) {
//     $(this).removeClass('active');
//   });
//   $(this).addClass('active');
// });
/*------------------------------------ Single Product */
(function ($) {
    $('.slider-thumbnail-navigation').slick({
        dots: false,
        infinite: false,
        speed: 300,
        slidesToShow: 4,
        slidesToScroll: 4,
        vertical: true,
        responsive: [
        {
            breakpoint: 480,
            settings: {
                vertical: false,
                slidesToShow: 4,
                slidesToScroll: 4
            }
        }
// You can unslick at a given breakpoint now by adding:
// settings: "unslick"
// instead of a settings object
]
});
})(jQuery);
$('.after-btn-single').bootstrapNumber();
/*------------------------------------ Cart Quality */
jQuery(document).ready(function($) {
    $('.minus-btn').on('click', function(e) {
        e.preventDefault();
        var $this = $(this);
        var $input = $this.closest('div').find('input');
        var value = parseInt($input.val());

        if (value > 1) {
            value = value - 1;
        } else {
            value = 0;
        }

        $input.val(value);

    });

    $('.plus-btn').on('click', function(e) {
        e.preventDefault();
        var $this = $(this);
        var $input = $this.closest('div').find('input');
        var value = parseInt($input.val());

        if (value < 100) {
            value = value + 1;
        } else {
            value =100;
        }

        $input.val(value);
    });
});
/*------------------------------------ Rows Collection */
$(document).ready(function() {
    var windowWidth = $(window).width();
    var gutterSize = 0;
    if (windowWidth >= 991) {
        gutterSize = 60;
    }else if (windowWidth <= 991) {
        gutterSize = 30;
    }

    $cl_row = $('.grid-row').isotope({
        itemSelector: '.grid-item',
        percentPosition: true,
        masonry: {
            columnWidth: '.grid-item-sizer',
            gutter: gutterSize
        }
    });

    $cl_row.imagesLoaded( function() {
        $cl_row.isotope('layout');
    });

});
