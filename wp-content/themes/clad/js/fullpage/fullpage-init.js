(function($) {
	let currentlyViewingIndex = 0;

	$(document).ready(function(){
		reconstructFooter();
		initializeSlick();
		setUpSlidesPagination();
	}); 

	$(window).resize(function(){
		setOverflowDivHeight();
	});


	$('.team-slider').on('beforeChange', function(event, slick, currentSlide, nextSlide){
		$('.team-dots .slick-active').removeClass('slick-active');
		$('.team-dots .slide-index-' + nextSlide).addClass('slick-active');
	});

	$('.team-slider').on('init', function(){
		initializeFullPage();
	});
    
	function initializeSlick() {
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

	}
        
	function initializeFullPage() {
		return new fullpage('#home-page-slider', {
			licenseKey: php_vars.fullpage_licenseKey,
			fixedElements: '.fp-header',
			scrollHorizontally: true,
			scrollHorizontallyKey: php_vars.fullpageScrollHorizontally_activationKey,
			fixedElements: '.fp-header',
			menu: '.fullpage-menu',
			continuousVertical: false,
			sectionSelector: '.home-section',
			scrollOverflow: true,
			credits: false,
			navigation: true, 
			beforeLeave: function(origin, destination, direction, trigger){
				const menuIsOpen = $('.header-menu').hasClass('open-menu');
				return !menuIsOpen;
			}, 
			afterRender: function(){
				$('#home-page-slider').fadeTo(500, 1);
				setOverflowDivHeight();
			}
		});
	}

	function setUpSlidesPagination() {
		$('.projects-prev').on('click', function(){ fullpage_api.moveSlideLeft(); });
		$('.projects-next').on('click', function(){ fullpage_api.moveSlideRight(); });
	}

	function reconstructFooter() {
		const footer = $('#page-container footer').html(); 

		$('#page-container footer').remove();
		$('.home-section').last().append('<footer>' + footer + '</footer>');
	}

	function setOverflowDivHeight() {
		$('.home-section-team .fp-overflow').each(function() {
			const overflow = $(this);
			const height = getChildrenHeight(overflow);

			overflow.height(Math.ceil(height));
		});
	}

	function getChildrenHeight(element) {
		let height = 0;

		element.children().each(function() {
			const childHeight = $(this).outerHeight();

			height += childHeight;
		});

		return height;
	}

})(jQuery);
