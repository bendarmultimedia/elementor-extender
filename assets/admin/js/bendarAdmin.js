// JavaScript Document
jQuery.noConflict();
function runJS(sParam)
{
	console.log(sParam)
}

(function($) {
	$( document ).ready(function() {
		runJS('MP Elementor Extender is active in admin!');
	});
	
	
})(jQuery);