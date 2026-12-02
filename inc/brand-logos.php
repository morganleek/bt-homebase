<?php
	/**
	 * Brand logos: show the logos in a random order on every page load.
	 *
	 * Applies to Group blocks with the anchor "our-brands" (homepage) or the class
	 * "brand-logos" (Our Brands page). The shuffle happens server-side, before the
	 * block is rendered, so there's no flash of logos reordering in the browser.
	 *
	 * Note: if a full-page cache is added to the site, each cached copy will keep the
	 * order it was generated with until the cache is cleared.
	 */
	function home_base_shuffle_brand_logos( $parsed_block ) {
		if ( 'core/group' !== ( $parsed_block['blockName'] ?? '' ) || empty( $parsed_block['innerBlocks'] ) ) {
			return $parsed_block;
		}

		$attrs   = $parsed_block['attrs'] ?? [];
		$classes = preg_split( '/\s+/', $attrs['className'] ?? '' );

		if ( 'our-brands' !== ( $attrs['anchor'] ?? '' ) && ! in_array( 'brand-logos', $classes, true ) ) {
			return $parsed_block;
		}

		// innerContent marks where each inner block goes (null placeholders, in order),
		// so shuffling innerBlocks alone reorders the logos and keeps the wrapper markup intact.
		shuffle( $parsed_block['innerBlocks'] );

		return $parsed_block;
	}
	add_filter( 'render_block_data', 'home_base_shuffle_brand_logos' );
