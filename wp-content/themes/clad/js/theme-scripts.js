(function($) {
    $(document).ready(function() {
        toggleMenu();
    });

    function toggleMenu() {
        $('#menu-main-menu a').click(function() {
            closeMenu();
        });

        $('.hamburger-btn').click(function() {
            if(!$('.header-menu').hasClass('close-menu')) {
                if($('.header-menu').hasClass('open-menu')) {
                    closeMenu();
                } else {
                    openMenu();
                }
            }
        });

        $('.hamburger-btn').mouseenter(function() {
            if($('.header-menu').hasClass('reset-menu')) {
                $('.header-menu').removeClass('reset-menu');    
            }
        });
    }

    function closeMenu() {
        $('.header-menu').addClass('close-menu');
        $('.header-menu').removeClass('open-menu');
        $('.main-menu').fadeOut(300);

        setTimeout(function(){
            $('.header-menu').removeClass('close-menu');
            $('.header-menu').addClass('reset-menu');     
        }, 500);
    }

    function openMenu() {
        $('.header-menu').removeClass('reset-menu');
        $('.header-menu').addClass('open-menu');
        $('.main-menu').fadeIn(500);
    }
})(jQuery);