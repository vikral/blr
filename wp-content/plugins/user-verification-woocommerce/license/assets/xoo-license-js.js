jQuery(document).ready(function($){

	var LicenseHandler = {

		init: function(){
			$('form.xoo-license-form').on( 'submit', LicenseHandler.registerLicenseFormSubmit );
			$('.xoo-el-lic-popup-toggle').on( 'click', LicenseHandler.openPopup );
			$('.xoo-lic-popup-close').on( 'click', LicenseHandler.closePopup );
		},

		openPopup: function(e){
			e.preventDefault();
			var slug = $(this).attr('data-slug'),
				$popup = $('.xoo-license-popup[data-slug="'+slug+'"]');

			if( $popup.length ){
				$popup.toggleClass('xoo-license-popup-active');
			}
		},

		closePopup: function(){
			$('.xoo-license-popup').removeClass('xoo-license-popup-active');
		},

		registerLicenseFormSubmit: function(e){
			e.preventDefault();

			var $button 	= $(this).find('button[type="submit"]'),
				buttonText 	= $button.text(),
				$noticeCont = $(this).closest('.xoo-lic-cont').find('.xoo-lic-notices');

			$button.addClass('xoo-as-processing');

			$button.text('Please Wait....');

			$noticeCont.hide();

			var formData = $(this).serialize();
				formData += '&action=xoo_ff_license_register';

			$.ajax({
				url: xoo_license_params.adminurl,
				type: 'POST',
				data: formData,
				success: function(response){
					if( response.message ){
						$noticeCont.text(response.message);
						$noticeCont.show();
					}
					if( response.success ){
						$button.hide();
						setTimeout(function(){
							location.reload();
						}, 4000);
					}
				},
				complete: function(){
					$button.text(buttonText);
					$button.removeClass('xoo-as-processing');
				}
			});
		}

	}

	LicenseHandler.init();
})
