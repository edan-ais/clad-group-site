(function($) {
    $(document).ready(function() {
        toggleMenu();
    });

    function toggleMenu() {
        $('#menu-main-menu a').click(function() {
            closeMenu();
        });

        $('.hamburger-btn').click(function() {
            if(!$('.fp-header').hasClass('close-menu')) {
                if($('.fp-header').hasClass('open-menu')) {
                    closeMenu();
                } else {
                    openMenu();
                }
            }
        });

        $('.hamburger-btn').mouseenter(function() {
            if($('.fp-header').hasClass('reset-menu')) {
                $('.fp-header').removeClass('reset-menu');    
            }
        });
    }

    function closeMenu() {
        $('.fp-header').addClass('close-menu');
        $('.fp-header').removeClass('open-menu');
        $('.main-menu').fadeOut(300);

        setTimeout(function(){
            $('.fp-header').removeClass('close-menu');
            $('.fp-header').addClass('reset-menu');     
        }, 500);
    }

    function openMenu() {
        $('.fp-header').removeClass('reset-menu');
        $('.fp-header').addClass('open-menu');
        $('.main-menu').fadeIn(500);
    }
})(jQuery);