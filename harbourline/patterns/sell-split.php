<?php
/**
 * Title: Sell with us
 * Slug: harbourline/sell-split
 * Categories: harb-sections
 */
?>
<!-- wp:group {"align":"full","className":"section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section"><!-- wp:columns {"verticalAlignment":"center","align":"wide","className":"story"} -->
<div class="wp-block-columns are-vertically-aligned-center alignwide story"><!-- wp:column {"verticalAlignment":"center"} -->
<div class="wp-block-column is-vertically-aligned-center">
<?php
echo cw_image_block(
	'about',
	'The Harbourline Realty office on Trafalgar Road',
	array(
		'class' => 'rounded reveal',
		'size'  => 'large',
		'align' => '',
	)
);
?>
</div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","className":"story__copy"} -->
<div class="wp-block-column is-vertically-aligned-center story__copy"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">For sellers and landlords</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">We sell homes the way we'd want ours sold</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Professional photographs, a video walk-through and a listing that reaches buyers at home and overseas. One agent handles everything, from the first valuation to handing over the keys.</p>
<!-- /wp:paragraph -->

<!-- wp:list {"className":"ticks"} -->
<ul class="ticks"><!-- wp:list-item -->
<li>Free valuation within a week</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Photos, floor plan and video included</li>
<!-- /wp:list-item --><!-- wp:list-item -->
<li>Viewings accompanied by your agent</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button -->
<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/sell/#valuation' ) ); ?>">Book a free valuation</a></div>
<!-- /wp:button --><!-- wp:button {"className":"is-style-outline"} -->
<div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( home_url( '/sell/' ) ); ?>">How it works</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->
