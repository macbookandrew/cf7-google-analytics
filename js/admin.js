/**
 * CF7 Google Analytics admin functions.
 */

/* global ajaxurl, cf7GaAdmin, jQuery */

'use strict';

(function($) {
	$(document).ready(function() {

		/** Handle dismissable notices */
		$(document).on('click', '.cf7-ga-notice .notice-dismiss', function(e) {
			var version = $(this).parents('.cf7-ga-notice').data('version');

			$.ajax({
				url: ajaxurl,
				type: 'POST',
				data: {
					action: 'cf7_ga_dismiss_notice_' + version,
					nonce: cf7GaAdmin.nonce
				}
			});

		});
	});
}(jQuery));
