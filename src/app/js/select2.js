/**
 * Select2 (WooCommerce's selectWoo) dropdowns for the select fields inside the
 * Meet the Designer block. selectWoo + its stylesheet are enqueued by
 * template-parts/blocks/meet-the-designer.php.
 *
 * Variation selects (table.variations) are skipped: they're hidden and driven by
 * the .mc-variation-radios instead.
 *
 * select2 keeps the real <select> in the form and fires jQuery `change` on it, so
 * WooCommerce and Extra Product Options (conditional fields etc.) keep working.
 */

const SELECTOR = '.wp-block-meet-the-designer select:not(table.variations select)';

export const initSelect2 = () => {
	const $ = window.jQuery;
	if ( ! $ || ! $.fn.selectWoo ) {
		return;
	}

	$( SELECTOR ).each( function () {
		const $select = $( this );
		if ( $select.hasClass( 'select2-hidden-accessible' ) ) {
			return; // Already initialised.
		}

		const placeholder = $select.find( 'option[value=""]' ).first().text();

		$select.selectWoo( {
			width: '100%',
			placeholder: placeholder || undefined,
			// Only offer the search box on long lists.
			minimumResultsForSearch: 10,
			dropdownCssClass: 'hb-select2-dropdown',
		} );
	} );
};
