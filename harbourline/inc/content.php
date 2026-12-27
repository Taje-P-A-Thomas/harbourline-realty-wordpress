<?php
/**
 * Everything the theme builds on first activation: the agency's details, agents, listings,
 * market insights, pages and the header menu. Edit any of it afterwards in the dashboard.
 *
 * The twelve sample listings are in inc/content/demo-listings.php.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require CW_DIR . '/inc/content/demo-listings.php';

function harb_demo_agents() {
	return array(
		'shanice-campbell'   => array(
			'Shanice Campbell',
			'Principal broker',
			'agent-1',
			'(876) 555-0164',
			'shanice@harbourline.example',
			'kingston',
			'English, Spanish',
			2011,
			'Shanice founded Harbourline after twelve years selling homes in Kingston, and still handles our larger family homes and villas herself.',
			array( 'Shanice grew up in Mona and has sold homes across Kingston and St. Andrew for over fifteen years. She founded Harbourline to give buyers and sellers straight answers and a single point of contact from the first viewing to the handing over of keys.', 'She looks after our larger homes in the hills above the city and works with many buyers moving home from overseas.' ),
		),
		'andre-whyte'        => array(
			'Andre Whyte',
			'Rentals manager',
			'agent-2',
			'(876) 555-0165',
			'andre@harbourline.example',
			'kingston',
			'English',
			2017,
			'Andre runs our rentals in Kingston, from studios near the university to family homes in the hills.',
			array( 'Andre matches tenants and landlords across Kingston and St. Andrew. He checks every rental in person before it goes online, and he handles references, leases and inventories so both sides know where they stand.', 'Before joining Harbourline he managed apartment buildings in New Kingston for six years.' ),
		),
		'kerry-ann-morrison' => array(
			'Kerry-Ann Morrison',
			'North coast agent',
			'agent-3',
			'(876) 555-0166',
			'kerryann@harbourline.example',
			'north-coast',
			'English, French',
			2015,
			'Kerry-Ann covers the north coast from Montego Bay to Ocho Rios, including holiday homes and rental investments.',
			array( 'Based in Ocho Rios, Kerry-Ann sells homes and apartments along the north coast, from Montego Bay to Port Maria. Many of her buyers are looking for holiday homes or rental investments, and she can introduce them to local managers and lawyers.', 'She speaks French and English and has lived on the north coast all her life.' ),
		),
		'damion-reid'        => array(
			'Damion Reid',
			'Country homes and land',
			'agent-4',
			'(876) 555-0167',
			'damion@harbourline.example',
			'hills, south-coast, portland',
			'English',
			2019,
			'Damion looks after country homes and land in Manchester, St. Elizabeth and Portland.',
			array( 'Damion specialises in homes with land and in building lots outside the main towns. He knows the questions to ask about titles, surveys, water and road access, and walks every parcel before it is listed.', 'He covers Mandeville and the hills, the south coast and Portland.' ),
		),
	);
}

function harb_demo_posts() {
	return array(
		'kingston-market-notes' => array(
			'Kingston market notes: what we saw this year',
			'market',
			'post-market',
			'2026-12-05',
			'Townhouses moved fastest, rentals near the business district stayed in demand, and buyers from overseas came back in numbers.',
			array( 'This is an illustrative article for a concept website. It shows how an agency could share what it sees on the ground each year.', '## Townhouses moved fastest', 'Smaller homes in gated complexes were our quickest sales, often within a few weeks of listing. Buyers told us they wanted security, a shared generator and less garden to look after.', '## Rentals near the business district', 'Furnished one and two-bedroom apartments in New Kingston rarely stayed empty for long. Landlords who included internet and kept to fair rents found tenants first.', '## What it means for you', 'If you are selling, good photographs and a fair asking price matter more than ever. If you are buying, be ready to move quickly on the homes you like, with your finance agreed before you view.' ),
		),
		'buying-from-overseas'  => array(
			'Buying a home in Jamaica from overseas: a step-by-step guide',
			'guides',
			'post-diaspora',
			'2026-11-20',
			'How viewings, offers, lawyers and payments usually work when you\'re buying from abroad.',
			array( 'This is an illustrative guide for a concept website. Always take advice from a lawyer and a lender before you buy.', '## 1. Decide how you will pay', 'Speak to a lender early if you need a mortgage. Some lenders in Jamaica offer loans to buyers living abroad, but they will want proof of income and a larger deposit.', '## 2. View, in person or by video', 'Many of our overseas buyers start with a live video viewing. We walk through the home, answer questions and show you the street and neighbourhood.', '## 3. Make an offer and appoint a lawyer', 'Once an offer is agreed, both sides appoint lawyers who draw up the sale agreement, check the title and handle the deposit.', '## 4. Complete the sale', 'Completion usually takes two to four months. Your lawyer registers the transfer, and we hand over the keys, in person or to someone you trust.' ),
		),
		'first-home-costs'      => array(
			'Your first home: the costs beyond the price',
			'guides',
			'post-keys',
			'2026-10-28',
			'Deposit, legal fees, stamp duty and the small costs that add up. Plan for them early.',
			array( 'This is an illustrative article for a concept website. The costs named here are examples; your lawyer will confirm the real figures.', '## The deposit', 'Most lenders ask for a deposit of between five and twenty percent of the price. Our mortgage calculator shows how the deposit changes your monthly payment.', '## Legal and government fees', 'Buyers usually pay their own lawyer\'s fees, a share of the transfer costs and registration fees. Ask your lawyer for a written estimate before you make an offer.', '## Moving in', 'Budget for connecting utilities, insurance, a few repairs and the furniture you will need. It is always more than you expect.' ),
		),
	);
}

function cw_site_data() {
	$hours = array(
		'mon' => array(
			'open'   => '09:00',
			'close'  => '17:00',
			'closed' => false,
		),
		'tue' => array(
			'open'   => '09:00',
			'close'  => '17:00',
			'closed' => false,
		),
		'wed' => array(
			'open'   => '09:00',
			'close'  => '17:00',
			'closed' => false,
		),
		'thu' => array(
			'open'   => '09:00',
			'close'  => '17:00',
			'closed' => false,
		),
		'fri' => array(
			'open'   => '09:00',
			'close'  => '17:00',
			'closed' => false,
		),
		'sat' => array(
			'open'   => '09:00',
			'close'  => '13:00',
			'closed' => false,
		),
		'sun' => array(
			'open'   => '09:00',
			'close'  => '13:00',
			'closed' => true,
		),
	);

	$images = array(
		'hero'          => 'A modern home with a pool at dusk in the hills above Kingston',
		'about'         => 'The Harbourline Realty office on Trafalgar Road',
		'area-kingston' => 'Kingston and the harbour from the hills',
		'area-north'    => 'A beach on the north coast',
		'area-south'    => 'The quiet south coast at Treasure Beach',
		'area-hills'    => 'Green hills around Mandeville',
		'view-sea'      => 'Sea view from a terrace',
		'view-hills'    => 'View across the hills',
		'int-living-1'  => 'Bright open-plan living room',
		'int-living-2'  => 'Living room with a sofa and plants',
		'int-living-3'  => 'Living room opening onto a balcony',
		'int-kitchen-1' => 'Kitchen with an island',
		'int-kitchen-2' => 'Compact modern kitchen',
		'int-bed-1'     => 'Bedroom with a view',
		'int-bed-2'     => 'Calm bedroom with wooden furniture',
		'post-market'   => 'Chart and house keys on a desk',
		'post-diaspora' => 'A suitcase and house keys',
		'post-keys'     => 'Keys to a new home',
	);

	$items = array();
	foreach ( harb_demo_agents() as $slug => $a ) {
		list( $name, $role, $img, $phone, $email, $areas, $langs, $since, $excerpt, $bio ) = $a;
		$images[ $img ] = 'Portrait of ' . $name;
		$items[]        = array(
			'type'    => 'harb_agent',
			'title'   => $name,
			'slug'    => $slug,
			'excerpt' => $excerpt,
			'content' => harb_p( $bio ),
			'image'   => $img,
			'meta'    => array(
				'role'      => $role,
				'phone'     => $phone,
				'email'     => $email,
				'areas'     => $areas,
				'languages' => $langs,
				'since'     => $since,
			),
		);
	}
	foreach ( harb_demo_listings() as $slug => $l ) {
		list( $title, $status, $price, $type, $area, $address, $beds, $baths, $size, $lot, $year, $parking, $features, $label, $featured, $agent, $lat, $lng, $date, $gallery, $excerpt, $desc ) = $l;
		$key            = 'l-' . $slug;
		$images[ $key ] = $title;
		$items[]        = array(
			'type'    => 'harb_property',
			'title'   => $title,
			'slug'    => $slug,
			'excerpt' => $excerpt,
			'content' => harb_p( $desc ),
			'image'   => $key,
			'gallery' => array_merge( array( $key ), $gallery ),
			'date'    => $date . ' 10:00:00',
			'terms'   => array(
				'harb_type' => $type,
				'harb_area' => $area,
			),
			'meta'    => array(
				'status'   => $status,
				'price'    => $price,
				'label'    => $label,
				'featured' => $featured ? '1' : '',
				'ref'      => 'HL-' . ( 1100 + count( $items ) ),
				'address'  => $address,
				'beds'     => $beds ? $beds : '',
				'baths'    => $baths ? $baths : '',
				'size'     => $size ? $size : '',
				'lot'      => $lot,
				'year'     => $year ? $year : '',
				'parking'  => $parking ? $parking : '',
				'features' => $features,
				'lat'      => (string) $lat,
				'lng'      => (string) $lng,
				'agent'    => '@item:' . $agent,
			),
		);
	}
	foreach ( harb_demo_posts() as $slug => $p ) {
		list( $title, $cat, $img, $date, $excerpt, $body ) = $p;
		$items[] = array(
			'type'    => 'post',
			'title'   => $title,
			'slug'    => $slug,
			'excerpt' => $excerpt,
			'content' => harb_p( $body ),
			'image'   => $img,
			'date'    => $date . ' 09:00:00',
			'terms'   => array( 'category' => $cat ),
		);
	}

	return array(
		'name'     => 'Harbourline Realty',
		'tagline'  => 'Homes for sale and rent across Jamaica',
		'timezone' => 'America/Jamaica',
		'biz'      => array(
			'name'            => 'Harbourline Realty',
			'phone'           => '(876) 555-0163',
			'whatsapp'        => '18765550163',
			'email'           => 'hello@harbourline.example',
			'address'         => '22 Trafalgar Road',
			'city'            => 'Kingston 10',
			'country'         => 'Jamaica',
			'currency_symbol' => 'US$',
			'currency_code'   => 'USD',
			'instagram'       => 'https://instagram.com/',
			'facebook'        => 'https://facebook.com/',
			'hours'           => $hours,
			'hours_note'      => 'Viewings by appointment, including Saturday mornings.',
		),
		'images'   => $images,
		'terms'    => array(
			'harb_type' => array(
				'house'     => 'House',
				'apartment' => 'Apartment',
				'townhouse' => 'Townhouse',
				'villa'     => 'Villa',
				'land'      => 'Land',
			),
			'harb_area' => array(
				'kingston'    => 'Kingston & St. Andrew',
				'north-coast' => 'North coast',
				'south-coast' => 'South coast',
				'hills'       => 'Mandeville & the hills',
				'portland'    => 'Portland',
			),
			'category'  => array(
				'market' => 'Market notes',
				'guides' => 'Guides',
			),
		),
		'items'    => $items,
		'pages'    => array(
			'home'       => array(
				'title'    => 'Home',
				'pattern'  => 'page-home',
				'template' => 'page-full',
				'excerpt'  => 'Homes for sale and rent across Jamaica, with agents who know every neighbourhood.',
			),
			'properties' => array(
				'title'    => 'Properties',
				'pattern'  => 'page-properties',
				'template' => 'page-full',
				'excerpt'  => 'Search homes, apartments and land for sale and rent across Jamaica, with a live map.',
			),
			'sell'       => array(
				'title'    => 'Sell or let',
				'pattern'  => 'page-sell',
				'template' => 'page-full',
				'excerpt'  => 'Book a free valuation and see how we market homes for sale and rent.',
			),
			'agents'     => array(
				'title'    => 'Our agents',
				'pattern'  => 'page-agents',
				'template' => 'page-full',
				'excerpt'  => 'Meet the agents who look after Kingston, the north coast and the countryside.',
			),
			'insights'   => array(
				'title'    => 'Insights',
				'pattern'  => 'page-insights',
				'template' => 'page-full',
				'excerpt'  => 'Market notes and guides for buyers, sellers, landlords and tenants.',
			),
			'saved'      => array(
				'title'    => 'Saved homes',
				'pattern'  => 'page-saved',
				'template' => 'page-full',
				'excerpt'  => 'The homes you have saved on this device.',
			),
		),
		'front'    => 'home',
		'menu'     => array(
			array( 'Buy', '/properties/?status=sale' ),
			array( 'Rent', '/properties/?status=rent' ),
			array( 'Sell', 'sell' ),
			array( 'Agents', 'agents' ),
			array( 'Insights', 'insights' ),
		),
	);
}

/* After setup: give each area its tile picture and remove WordPress's sample category. */
function cw_site_after_setup( $page_ids, $item_ids ) { // phpcs:ignore Generic.CodeAnalysis.UnusedFunctionParameter -- the theme set-up passes both; this site needs neither.
	$tiles = array(
		'kingston'    => 'area-kingston',
		'north-coast' => 'area-north',
		'south-coast' => 'area-south',
		'hills'       => 'area-hills',
		'portland'    => 'l-portland-land',
	);
	foreach ( $tiles as $slug => $img ) {
		$t = get_term_by( 'slug', $slug, 'harb_area' );
		if ( $t && cw_img_id( $img ) ) {
			update_term_meta( $t->term_id, 'harb_image', cw_img_id( $img ) );
		}
	}
	$uncat = get_term_by( 'slug', 'uncategorized', 'category' );
	if ( $uncat && 0 === (int) $uncat->count ) {
		wp_update_term(
			$uncat->term_id,
			'category',
			array(
				'name' => 'News',
				'slug' => 'news',
			)
		);
	}
}
