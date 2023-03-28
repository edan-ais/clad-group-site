(function($) {

    $(document).ready(function() {
        $('.team-slider').on('beforeChange', function(event, slick, currentSlide, nextSlide){
            $('.team-dots .slick-active').removeClass('slick-active');
            $('.team-dots .slide-index-' + nextSlide).addClass('slick-active');
        });

        // $('.team-slider').on('init', function(){
        //     console.log('loaded');
        //     // left
        //   });
          
        $('.team-slider').slick({
            infinite: true,
            slidesToShow: 1,
            slidesToScroll: 1,
            arrows: true,
            dots: true,
            draggable: false,
            prevArrow: '.team-prev',
            nextArrow: '.team-next',
            appendDots: '.team-dots',
            customPaging: function( slick, index ) {
                return `<span class="slide-index-${index} ${slick.currentSlide === index ? 'slick-active' : ''}">${index}</span>`;
            },
            slide: '.team-slide'
          });
    });

})(jQuery);