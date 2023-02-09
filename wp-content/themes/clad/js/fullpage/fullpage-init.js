(function($) {
	let currentlyViewingIndex = 0;

	$(document).ready(function(){
		reconstructFooter();
		initializeFullPage();
		setUpSlidesPagination();
	}); 

	function initializeFullPage() {
		return new fullpage('#home-page-slider', {
			licenseKey: php_vars.fullpage_licenseKey,
			fixedElements: '.fp-header',
			scrollHorizontally: true,
			scrollHorizontallyKey: php_vars.fullpageScrollHorizontally_activationKey,
			autoScrolling:true,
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

})(jQuery);
