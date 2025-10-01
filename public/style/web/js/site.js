$(document).ready(function() {
  function responsiveSVG(){
    var windowWidth = $(window).width();
    if(windowWidth <= 480){
      $('.block-cover-pencil>svg').attr('viewBox', '0 0 579.476 212.575');
    }else{
      $('.block-cover-pencil>svg').attr('viewBox', '-35 0 579.476 212.575');
    }
  }
  responsiveSVG();
  $(window).resize(function(e) {
    responsiveSVG();
  });

  function toggleReadMore(){
    $('.box-environment-pages .block-content').slideUp('400');
    $('.box-environment-pages a.btn-readmore').on('click', function(e) {
      e.preventDefault();
      $('.box-environment-pages .block-content').slideToggle('400');
    });
  }
  toggleReadMore();
});
//------------------------------------ Rows Carousel
$('.row-study-environment').slick({
  dots: true,
  infinite: false,
  speed: 1000,
  slidesToShow: 3,
  slidesToScroll: 1,
  // autoplay: true,
  // autoplaySpeed: 3000,
  responsive: [
    {
      breakpoint: 1025,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 1,
        infinite: true,
      }
    },
    {
      breakpoint: 780,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 1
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
//------------------------------------ Row Study Environment
$('.rows-environment-pages').slick({
  dots: true,
  infinite: false,
  speed: 1000,
  slidesToShow: 3,
  slidesToScroll: 3,
  rows: 2,
  // autoplay: true,
  // autoplaySpeed: 3000,
  responsive: [
    {
      breakpoint: 1025,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 3,
        infinite: true,
      }
    },
    {
      breakpoint: 780,
      settings: {
        slidesToShow: 3,
        slidesToScroll: 3
      }
    },
    {
      breakpoint: 480,
      settings: {
        slidesToShow: 2,
        slidesToScroll: 2,
        rows: 1,
      }
    }
    // You can unslick at a given breakpoint now by adding:
    // settings: "unslick"
    // instead of a settings object
  ]
});
//------------------------------------ Row Video  Pages
$('.rows-video-pages').slick({
  dots: true,
  infinite: true,
  speed: 300,
  slidesToShow: 1,
  adaptiveHeight: true
});
