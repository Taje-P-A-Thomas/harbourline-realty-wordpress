<?php
/**
 * Title: Homes to rent
 * Slug: harbourline/rentals
 * Categories: harb-sections
 */
?>
<!-- wp:group {"align":"full","className":"section section--alt","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section section--alt"><!-- wp:group {"align":"wide","className":"section-head section-head--row","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group alignwide section-head section-head--row"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">To rent</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Homes to rent now</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:harb/featured {"show":"rent","count":3,"align":"wide"} /-->

<!-- wp:paragraph {"className":"link-arrow section-more"} -->
<p class="link-arrow section-more"><a href="<?php echo esc_url( home_url( '/properties/?status=rent' ) ); ?>">See all rentals</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
