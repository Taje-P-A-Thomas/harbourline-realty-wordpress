<?php
/**
 * Title: Search hero
 * Slug: harbourline/hero
 * Categories: harb-sections
 */
?>
<!-- wp:group {"align":"full","className":"harb-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull harb-hero">
<?php
echo cw_image_block(
	'hero',
	'A modern home with a pool at dusk in the hills above Kingston',
	array(
		'class' => 'harb-hero__img',
		'size'  => 'full',
		'align' => '',
	)
);
?>

<!-- wp:group {"align":"wide","className":"harb-hero__copy","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignwide harb-hero__copy"><!-- wp:paragraph {"className":"eyebrow eyebrow--gold"} -->
<p class="eyebrow eyebrow--gold">Homes for sale and rent across Jamaica</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":1,"className":"harb-hero__title"} -->
<h1 class="wp-block-heading harb-hero__title">Find the place you'll <em>call home</em></h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"harb-hero__lede"} -->
<p class="harb-hero__lede">From city apartments to villas on the coast, with agents who know every neighbourhood and answer the phone.</p>
<!-- /wp:paragraph -->

<!-- wp:harb/search /--></div>
<!-- /wp:group --></div>
<!-- /wp:group -->
