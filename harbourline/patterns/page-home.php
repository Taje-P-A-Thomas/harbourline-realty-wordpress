<?php
/**
 * Title: Home page
 * Slug: harbourline/page-home
 * Categories: harb-pages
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

<!-- wp:group {"align":"full","className":"perks-wrap","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull perks-wrap"><!-- wp:group {"align":"wide","className":"perks","layout":{"type":"grid","minimumColumnWidth":"16rem"}} -->
<div class="wp-block-group alignwide perks"><!-- wp:paragraph {"className":"perk"} -->
<p class="perk"><strong>Local agents</strong> in Kingston, the north coast and the hills</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"perk"} -->
<p class="perk"><strong>Video viewings</strong> for buyers living overseas</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"perk"} -->
<p class="perk"><strong>Viewings six days</strong> a week, Saturday mornings too</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"perk"} -->
<p class="perk"><strong>Free valuations</strong> with no obligation</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section"><!-- wp:group {"align":"wide","className":"section-head section-head--row","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group alignwide section-head section-head--row"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Hand-picked</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Featured homes</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:harb/featured {"show":"featured","count":3,"align":"wide"} /-->

<!-- wp:paragraph {"className":"link-arrow section-more"} -->
<p class="link-arrow section-more"><a href="<?php echo esc_url( home_url( '/properties/' ) ); ?>">See all properties</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"section section--alt","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section section--alt"><!-- wp:group {"className":"section-head","layout":{"type":"constrained"}} -->
<div class="wp-block-group section-head"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Explore</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Where would you like to live?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"section-head__lede"} -->
<p class="section-head__lede">From the energy of the capital to the quiet of the south coast, every part of the island has its own pace.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:harb/areas {"align":"wide"} /--></div>
<!-- /wp:group -->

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

<!-- wp:group {"align":"full","className":"section section--navy","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section section--navy"><!-- wp:columns {"verticalAlignment":"center","align":"wide"} -->
<div class="wp-block-columns are-vertically-aligned-center alignwide"><!-- wp:column {"verticalAlignment":"center","width":"38%"} -->
<div class="wp-block-column is-vertically-aligned-center" style="flex-basis:38%"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Plan ahead</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">What could your monthly payment be?</h2>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Move the sliders to see how the deposit, the interest rate and the length of the loan change what you pay each month.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"fine-print"} -->
<p class="fine-print">It's an estimate to help you plan. When you're ready, we can introduce you to lenders who work with first-time and overseas buyers.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column {"verticalAlignment":"center","className":"panel"} -->
<div class="wp-block-column is-vertically-aligned-center panel"><!-- wp:harb/calculator {"price":450000} /--></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"section","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section"><!-- wp:group {"align":"wide","className":"section-head section-head--row","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group alignwide section-head section-head--row"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">The team</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Agents who know your street</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:harb/agents {"align":"wide"} /--></div>
<!-- /wp:group -->

<!-- wp:group {"align":"full","className":"section section--alt","layout":{"type":"constrained"}} -->
<div class="wp-block-group alignfull section section--alt"><!-- wp:group {"align":"wide","className":"section-head section-head--row","layout":{"type":"flex","orientation":"vertical"}} -->
<div class="wp-block-group alignwide section-head section-head--row"><!-- wp:paragraph {"className":"eyebrow"} -->
<p class="eyebrow">Insights</p>
<!-- /wp:paragraph -->

<!-- wp:heading -->
<h2 class="wp-block-heading">Notes and guides</h2>
<!-- /wp:heading --></div>
<!-- /wp:group -->

<!-- wp:harb/insights {"count":3,"align":"wide"} /-->

<!-- wp:paragraph {"className":"link-arrow section-more"} -->
<p class="link-arrow section-more"><a href="<?php echo esc_url( home_url( '/insights/' ) ); ?>">Read all insights</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->
