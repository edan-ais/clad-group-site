(function($) {
    $(document).ready(function() {
        toggleMenu();
        toggleBio();
        setHeight();
    });

    $(window).resize(function(){
        fixHeightCarousel();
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

    function toggleBio() {
        $('.bio-toggle').click(function(e) {
            e.preventDefault();

            const bioContainer = $(this).closest('.person-bio-container');

            if(bioContainer.hasClass('expanded')) {
                $(this).text('Read Bio');
                bioContainer.removeClass('expanded');
                bioContainer.find('.person-bio-wrap').height(0);
            } else {
                const bioHeight = bioContainer.find('.person-bio').height();
                
                $(this).text('Hide Bio');
                bioContainer.addClass('expanded');
                bioContainer.find('.person-bio-wrap').height(bioHeight);
            }
        });
    }

    function setHeight() {
        let vh = window.innerHeight * 0.01;
        document.documentElement.style.setProperty('--vh', `${vh}px`);
        // if($(window).width() <= 980) {
        //     const height = $(window).height();
    
        //     $('.team-slide').each(function() {
        //         $(this).height(height);
        //     });
        // }
    }
})(jQuery);