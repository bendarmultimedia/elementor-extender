// JavaScript Document
jQuery.noConflict();
function runJS(sParam)
{
	console.log(sParam)
}

(function($) {
	$( document ).ready(function() {
		runJS('StarterPlugin is active!');
	});
	
	
})(jQuery);