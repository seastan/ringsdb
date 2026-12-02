(function app_tip(tip, $) {

	var cards_zoom_regexp = /card\/(\d\d\d\d\d\d?)$/;
    var mode = 'text';
    var hide_event = 'mouseout';

	function display_card_on_element(card, element, event) {
		var content;

		if (mode == 'text') {
			var image = card.imagesrc ? '<div class="card-thumbnail card-thumbnail-' + (card.type_code === 'plot' ? 4 : 3) + 'x card-thumbnail-' + card.type_code + '" style="background-image:url(' + card.imagesrc + ')"></div>' : '';

			content = image
			+ '<h4 class="card-name">' + app.format.name(card) + '</h4>'
			+ '<div class="card-info">' + app.format.type_cost(card) + '</div>'
			+ '<div class="card-stats">' + app.format.stats(card) + '</div>'
			+ '<div class="card-traits">' + app.format.traits(card) + '</div>';

            if (card.has_errata) {
                content += '<div class="text-muted"><small>This card was errata\'d</small></div>';
            }

            if (card.errata_of_code) {
                content += '<div class="text-muted"><small><span class="label label-ftcl">FTCL</span> Free to Choose List version of ' + card.errata_of_name + '</small></div>';
            }

            content += '<div class="card-text">' + app.format.text(card) + '</div>'
			+ '<span class="card-sphere">' + app.format.sphere(card) + '</span>';
		} else {
			content = card.imagesrc ? '<img src="' + card.imagesrc + '">' : '';
		}

		var qtip = {
			content : {
				text : content
			},
			style : {
				classes : 'card-content qtip-bootstrap qtip-ringsdb qtip-ringsdb-' + mode
			},
			position : {
				my : mode == 'text' ? 'center left' : 'top left',
				at : mode == 'text' ? 'center right' : 'bottom right',
				viewport : $(window)
			},
			show : {
				event : event.type,
				ready : true,
				solo : true
			},
			hide: {
				event: hide_event
			}
		};

		$(element).qtip(qtip, event);
	}

	/**
	 * @memberOf tip
	 * @param event
	 */
	tip.display = function display(event) {
		var code = $(this).data('code');
		var card = app.data.cards.findById(code);
		if (!card) {
            return;
        }
		display_card_on_element(card, this, event);
	};

	/**
	 * @memberOf tip
	 * @param event
	 */
	tip.guess = function guess(event) {
		if ($(this).hasClass('no-popup')) {
			return;
		}

		var href = $(this).get(0).href;

        if (href && href.match(cards_zoom_regexp)) {
			var code = RegExp.$1;
			var generated_url = Routing.generate('cards_zoom', {card_code:code}, true);
			var card = app.data.cards.findById(code);
			if (card && href === generated_url) {
				display_card_on_element(card, this, event);
			}
		}
	};

	tip.set_mode = function set_mode(opt_mode) {
		if(opt_mode == 'text' || opt_mode == 'image') {
			mode = opt_mode;
		}
	};

	tip.set_hide_event = function set_hide_event(opt_hide_event) {
		if(opt_hide_event == 'mouseout' || opt_hide_event == 'unfocus') {
			hide_event = opt_hide_event;
		}
	};

	$(document).on('start.app', function () {
        if (/Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent)) {
            return;
        }

        $('body').on({
			mouseover: tip.display
		}, 'a.card-tip, li.card-tip, div.card-tip');

		$('body').on({
			mouseover: tip.guess
		}, 'a:not(.card-tip)');
	});

})(app.tip = {}, jQuery);
