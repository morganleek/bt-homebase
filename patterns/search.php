<?php
/**
 * Title: search
 * Slug: /search
 * Inserter: no
 */

$hb_search = function_exists( 'hb_search_page_params' ) ? hb_search_page_params() : [ 's' => get_search_query( false ), 'type' => '' ];
$hb_types  = [ '' => 'All', 'display' => 'Display', 'product' => 'Courses', 'page' => 'Page', 'post' => 'Blog' ];
$hb_options = '';
foreach ( $hb_types as $hb_value => $hb_label ) {
	$hb_options .= '<option value="' . esc_attr( $hb_value ) . '"' . selected( $hb_search['type'], $hb_value, false ) . '>' . esc_html( $hb_label ) . '</option>';
}
?>
<!-- wp:block {"ref":50982} /-->

<!-- wp:acf/site-notice {"name":"acf/site-notice","mode":"preview"} /-->

<!-- wp:template-part {"slug":"header","tagName":"header"} /-->

<!-- wp:group {"tagName":"main","className":"hb-search-page-main","style":{"spacing":{"margin":{"top":"0","bottom":"0"}}},"layout":{"type":"default"}} -->
<main class="wp-block-group hb-search-page-main" style="margin-top:0;margin-bottom:0"><!-- wp:cover {"url":"<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/eae871ac49d9365eb4298712fe25581e.jpg","dimRatio":50,"customOverlayColor":"#bcbfba","isUserOverlayColor":false,"contentPosition":"center center","isDark":false,"align":"full","style":{"spacing":{"padding":{"bottom":"var:preset|spacing|60"},"margin":{"top":"0","bottom":"0"}},"elements":{"link":{"color":{"text":"var:preset|color|white"}}}},"textColor":"white","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull is-light has-white-color has-text-color has-link-color" style="margin-top:0;margin-bottom:0;padding-bottom:var(--wp--preset--spacing--60)"><span aria-hidden="true" class="wp-block-cover__background has-background-dim" style="background-color:#bcbfba"></span><img class="wp-block-cover__image-background " alt="" src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/eae871ac49d9365eb4298712fe25581e.jpg" data-object-fit="cover"/><div class="wp-block-cover__inner-container"><!-- wp:group {"layout":{"type":"constrained","contentSize":"738px"}} -->
<div class="wp-block-group"><!-- wp:query-title {"type":"search","textAlign":"center"} /-->

<!-- wp:group {"layout":{"type":"constrained","contentSize":"544px"}} -->
<div class="wp-block-group"><!-- wp:home-base/search-block -->
<div class="wp-block-home-base-search-block"><div class="search-inner"><div class="select-wrapper"><select class="categories"><?php echo $hb_options; ?></select></div><input type="text" placeholder="Search for anything" value="<?php echo esc_attr( $hb_search['s'] ); ?>"/><button><svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M21 21L15.0001 15M17 10C17 13.866 13.866 17 10 17C6.13401 17 3 13.866 3 10C3 6.13401 6.13401 3 10 3C13.866 3 17 6.13401 17 10Z" stroke="#38332F" stroke-width="2" stroke-linecap="square"></path></svg></button></div></div>
<!-- /wp:home-base/search-block --></div>
<!-- /wp:group --></div>
<!-- /wp:group --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"align":"full","style":{"spacing":{"margin":{"top":"0","bottom":"0"},"padding":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|50"}}},"layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull" style="margin-top:0;margin-bottom:0;padding-top:var(--wp--preset--spacing--40);padding-bottom:var(--wp--preset--spacing--50)"><!-- wp:group {"align":"wide","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide"><!-- wp:bt-homebase/search-results /--></div>
<!-- /wp:group --></div>
<!-- /wp:group --></main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","tagName":"footer"} /-->
