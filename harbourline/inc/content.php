<?php
/**
 * Everything the theme builds on first activation: the agency's details, agents, listings,
 * market insights, pages and the header menu. Edit any of it afterwards in the dashboard.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function harb_p( $paras ) {
	$out = '';
	foreach ( (array) $paras as $p ) {
		if ( 0 === strpos( $p, '## ' ) ) {
			$out .= "<!-- wp:heading -->\n<h2 class=\"wp-block-heading\">" . esc_html( substr( $p, 3 ) ) . "</h2>\n<!-- /wp:heading -->\n\n";
		} elseif ( 0 === strpos( $p, '- ' ) ) {
			$items = array_map( function ( $l ) {
				return '<li>' . esc_html( ltrim( $l, '- ' ) ) . '</li>';
			}, explode( "\n", $p ) );
			$out  .= "<!-- wp:list -->\n<ul>" . implode( '', $items ) . "</ul>\n<!-- /wp:list -->\n\n";
		} else {
			$out .= "<!-- wp:paragraph -->\n<p>" . esc_html( $p ) . "</p>\n<!-- /wp:paragraph -->\n\n";
		}
	}
	return trim( $out );
}

/** The demo listings: slug => details. */
function harb_demo_listings() {
	// title, status, price, type, area, address, beds, baths, size, lot, year, parking, features, label, featured, agent, lat, lng, date, gallery, excerpt, description
	return array(
		'cherry-gardens-villa'   => array( 'Modern villa with pool, Cherry Gardens', 'sale', 1250000, 'villa', 'kingston', 'Cherry Gardens, Kingston 8', 4, 4.5, 4200, '0.6 acre', 2019, 3, 'pool,gated,solar,generator,water,garden,ac', 'new', 1, 'shanice-campbell', 18.045, -76.781, '2026-12-08',
			array( 'int-living-1', 'int-kitchen-1', 'int-bed-1', 'view-hills', 'int-living-3' ),
			'A light-filled four-bedroom villa on a quiet cul-de-sac, with a 12-metre pool and views over the city to the harbour.',
			array( 'Set on a gated cul-de-sac in the hills above the city, this four-bedroom villa was built in 2019 around a long, open living space that slides open to the pool terrace. Evening breezes come straight up the hill, so the doors stay open most of the year.', 'The kitchen has an island for six, a walk-in pantry and a separate laundry. Every bedroom has its own bathroom, and the main suite takes the whole upper floor with a balcony facing the harbour. Solar panels, a backup generator and a 2,000-gallon water tank keep the house running through outages.' ) ),
		'norbrook-townhouse'     => array( 'Three-bed townhouse in a gated complex, Norbrook', 'sale', 395000, 'townhouse', 'kingston', 'Norbrook, Kingston 8', 3, 2.5, 1900, '', 2016, 2, 'gated,water,ac,generator', 'reduced', 0, 'shanice-campbell', 18.052, -76.795, '2026-11-12',
			array( 'int-living-2', 'int-kitchen-2', 'int-bed-2' ),
			'An end-unit townhouse in a small complex of twelve, with a private patio, two parking spaces and a shared generator.',
			array( 'An easy, low-maintenance home in one of Kingston\'s most popular neighbourhoods. The ground floor opens from the kitchen to a living room and a private, walled patio with space for a grill and a small garden.', 'Upstairs are three bedrooms, the main one with its own bathroom and a built-in closet. The complex has a guard at the gate day and night, a shared generator and a water tank, and the maintenance fee covers the grounds.' ) ),
		'new-kingston-apartment' => array( 'Furnished two-bed apartment, New Kingston', 'rent', 2400, 'apartment', 'kingston', 'New Kingston, Kingston 5', 2, 2, 1100, '', 2021, 1, 'furnished,ac,gated,generator,water', '', 1, 'andre-whyte', 18.012, -76.785, '2026-12-03',
			array( 'int-living-3', 'int-kitchen-2', 'int-bed-1' ),
			'A fully furnished apartment on the eighth floor, five minutes\' walk from the business district, with a gym and pool in the building.',
			array( 'Move in with your suitcase: this two-bedroom apartment comes furnished, with a stocked kitchen, air conditioning in every room and fast fibre internet already set up. The balcony looks north to the Blue Mountains.', 'The building has a 24-hour concierge, a pool and gym on the roof, one covered parking space and a full backup generator. Ideal for professionals on a one or two-year posting.' ) ),
		'ocho-rios-cottage'      => array( 'Sea-view cottage above Ocho Rios', 'sale', 285000, 'house', 'north-coast', 'Ocho Rios, St. Ann', 2, 2, 1250, '0.25 acre', 2004, 2, 'sea,garden,pets,water', 'new', 0, 'kerry-ann-morrison', 18.398, -77.108, '2026-12-10',
			array( 'view-sea', 'int-living-2', 'int-bed-2' ),
			'A two-bedroom cottage in a mature garden with views over the bay, ten minutes from town and the beach.',
			array( 'A charming, well-kept cottage on the hillside above Ocho Rios, with a wide verandah made for watching the cruise ships come and go. The garden is planted with mango, ackee and bougainvillea and is fully fenced, so pets are welcome.', 'Two bedrooms and two bathrooms, an open kitchen and living room and a separate studio space that could be a home office or a third bedroom. A good holiday home or a first rental property on the north coast.' ) ),
		'ironshore-family-home'  => array( 'Family home with pool, Ironshore', 'sale', 465000, 'house', 'north-coast', 'Ironshore, Montego Bay', 4, 3, 2600, '0.33 acre', 2012, 2, 'pool,gated,ac,water,garden', '', 1, 'kerry-ann-morrison', 18.502, -77.862, '2026-11-25',
			array( 'int-living-1', 'int-kitchen-1', 'int-bed-1', 'int-bed-2' ),
			'A four-bedroom home in a gated Ironshore community, close to schools, the airport and the beach.',
			array( 'Built for family life, this home has a big open kitchen at its centre, a family room and a separate formal living room, all opening onto a covered patio and pool. The garden is flat, fenced and easy to look after.', 'Four bedrooms upstairs share three bathrooms, and the main suite has a walk-in closet. The community has security at the gate and is a short drive from Sangster International Airport and the Montego Bay schools.' ) ),
		'mandeville-residence'   => array( 'Hillside residence on one acre, Mandeville', 'sale', 320000, 'house', 'hills', 'Mandeville, Manchester', 4, 3, 2800, '1 acre', 1998, 3, 'garden,water,solar,pets', '', 0, 'damion-reid', 18.042, -77.507, '2026-10-30',
			array( 'view-hills', 'int-living-2', 'int-kitchen-2', 'int-bed-2' ),
			'A spacious four-bedroom house on an acre of garden in cool, green Mandeville.',
			array( 'Mandeville is known for its cooler air, and this house makes the most of it, with high ceilings, wide windows and a long verandah looking across the hills. The acre of land includes citrus trees, a vegetable garden and a lawn big enough for a game of cricket.', 'Inside are four bedrooms, three bathrooms, a large kitchen with a breakfast nook and a study. Solar water heating and a 3,000-gallon tank come with it.' ) ),
		'liguanea-studio'        => array( 'Furnished studio near the university, Liguanea', 'rent', 950, 'apartment', 'kingston', 'Liguanea, Kingston 6', 1, 1, 520, '', 2018, 1, 'furnished,ac,water', '', 0, 'andre-whyte', 18.025, -76.765, '2026-11-18',
			array( 'int-bed-1', 'int-kitchen-2' ),
			'A neat studio apartment with its own entrance, close to the university, shops and buses.',
			array( 'A bright, furnished studio with a kitchenette, a shower room and a small private patio. It has its own entrance and parking space, and the landlord lives on site.', 'Walking distance to the university, the Liguanea shops and the bus routes into town. Water and internet are included in the rent; electricity is metered separately.' ) ),
		'portland-land'          => array( 'Sea-view land, 2.4 acres, near Port Antonio', 'sale', 180000, 'land', 'portland', 'Fairy Hill, Portland', 0, 0, 0, '2.4 acres', 0, 0, 'sea', '', 0, 'damion-reid', 18.172, -76.392, '2026-09-22',
			array( 'view-sea' ),
			'A gently sloping parcel with open views of the sea, power and water at the road, and an approved survey.',
			array( 'A rare chance to build on the Portland coast, close to Frenchman\'s Cove and the Blue Lagoon. The land slopes gently towards the sea and has views along the coastline from its highest point.', 'Electricity and water are available at the road, and the land has a recent survey and clear title. Suitable for a private home or a small guest villa, subject to planning approval.' ) ),
		'red-hills-house'        => array( 'Three-bed house with a view, Red Hills', 'rent', 3200, 'house', 'kingston', 'Red Hills, St. Andrew', 3, 2.5, 2100, '0.3 acre', 2008, 2, 'garden,pets,generator,water,sea', '', 0, 'andre-whyte', 18.062, -76.832, '2026-11-30',
			array( 'int-living-1', 'int-kitchen-1', 'int-bed-2', 'view-hills' ),
			'A cool, quiet family house in the hills with a large garden, unfurnished, available from January.',
			array( 'Twenty minutes from the city but a world away from the heat, this three-bedroom house sits in a large garden with views over Kingston to the sea. Pets are welcome, and the garden is fully fenced.', 'Unfurnished, with appliances in the kitchen and laundry. A backup generator and water tank are included, and the landlord covers garden maintenance.' ) ),
		'treasure-beach-villa'   => array( 'Beachfront villa, Treasure Beach', 'sale', 690000, 'villa', 'south-coast', 'Treasure Beach, St. Elizabeth', 3, 3, 2200, '0.5 acre', 2015, 2, 'pool,sea,solar,furnished,garden', 'sold', 0, 'damion-reid', 17.889, -77.758, '2026-08-15',
			array( 'view-sea', 'int-living-3', 'int-bed-1' ),
			'A three-bedroom villa a few steps from the sand on Jamaica\'s quiet south coast.',
			array( 'A relaxed, solar-powered villa set back from a small cove, with a plunge pool and outdoor shower in a walled garden. Sold furnished and run as a holiday rental by its owners.', 'Three en-suite bedrooms open to the garden, and a rooftop deck catches the sunset over the Pedro Bluff. Now sold; ask us about similar homes along the south coast.' ) ),
		'barbican-townhouse'     => array( 'Townhouse with garden, Barbican', 'rent', 2100, 'townhouse', 'kingston', 'Barbican, Kingston 6', 3, 2.5, 1700, '', 2014, 2, 'gated,ac,generator,water', 'offer', 0, 'andre-whyte', 18.034, -76.772, '2026-11-05',
			array( 'int-living-2', 'int-kitchen-1', 'int-bed-2' ),
			'A three-bedroom townhouse with a private garden in a small gated complex near Barbican Square.',
			array( 'A well-kept townhouse with three bedrooms, a family room upstairs and a private garden off the kitchen. Air conditioning in all bedrooms and a shared backup generator.', 'Close to Barbican Square, schools and supermarkets. An offer is being considered on this home; we can still show it to you in case it comes back.' ) ),
		'runaway-bay-apartment'  => array( 'Beachside apartment, Runaway Bay', 'sale', 245000, 'apartment', 'north-coast', 'Runaway Bay, St. Ann', 2, 2, 1050, '', 2010, 1, 'sea,pool,gated,furnished,ac', '', 1, 'kerry-ann-morrison', 18.458, -77.332, '2026-12-01',
			array( 'view-sea', 'int-living-3', 'int-bed-1', 'int-kitchen-2' ),
			'A furnished two-bedroom apartment with a sea-facing balcony, a pool and its own path to the beach.',
			array( 'Wake up to the sea from both bedrooms of this second-floor apartment. It comes furnished and ready to live in or rent out, with an open kitchen and a long balcony facing the water.', 'The complex has a pool, landscaped gardens, gated parking and a private path to a quiet beach. A popular holiday rental, with managers on site who can look after bookings.' ) ),
	);
}

function harb_demo_agents() {
	return array(
		'shanice-campbell'   => array( 'Shanice Campbell', 'Principal broker', 'agent-1', '(876) 555-0164', 'shanice@harbourline.example', 'kingston', 'English, Spanish', 2011,
			'Shanice founded Harbourline after twelve years selling homes in Kingston, and still handles our larger family homes and villas herself.',
			array( 'Shanice grew up in Mona and has sold homes across Kingston and St. Andrew for over fifteen years. She founded Harbourline to give buyers and sellers straight answers and a single point of contact from the first viewing to the handing over of keys.', 'She looks after our larger homes in the hills above the city and works with many buyers moving home from overseas.' ) ),
		'andre-whyte'        => array( 'Andre Whyte', 'Rentals manager', 'agent-2', '(876) 555-0165', 'andre@harbourline.example', 'kingston', 'English', 2017,
			'Andre runs our rentals in Kingston, from studios near the university to family homes in the hills.',
			array( 'Andre matches tenants and landlords across Kingston and St. Andrew. He checks every rental in person before it goes online, and he handles references, leases and inventories so both sides know where they stand.', 'Before joining Harbourline he managed apartment buildings in New Kingston for six years.' ) ),
		'kerry-ann-morrison' => array( 'Kerry-Ann Morrison', 'North coast agent', 'agent-3', '(876) 555-0166', 'kerryann@harbourline.example', 'north-coast', 'English, French', 2015,
			'Kerry-Ann covers the north coast from Montego Bay to Ocho Rios, including holiday homes and rental investments.',
			array( 'Based in Ocho Rios, Kerry-Ann sells homes and apartments along the north coast, from Montego Bay to Port Maria. Many of her buyers are looking for holiday homes or rental investments, and she can introduce them to local managers and lawyers.', 'She speaks French and English and has lived on the north coast all her life.' ) ),
		'damion-reid'        => array( 'Damion Reid', 'Country homes and land', 'agent-4', '(876) 555-0167', 'damion@harbourline.example', 'hills, south-coast, portland', 'English', 2019,
			'Damion looks after country homes and land in Manchester, St. Elizabeth and Portland.',
			array( 'Damion specialises in homes with land and in building lots outside the main towns. He knows the questions to ask about titles, surveys, water and road access, and walks every parcel before it is listed.', 'He covers Mandeville and the hills, the south coast and Portland.' ) ),
	);
}

function harb_demo_posts() {
	return array(
		'kingston-market-notes' => array( 'Kingston market notes: what we saw this year', 'market', 'post-market', '2026-12-05',
			'Townhouses moved fastest, rentals near the business district stayed in demand, and buyers from overseas came back in numbers.',
			array( 'This is an illustrative article for a concept website. It shows how an agency could share what it sees on the ground each year.', '## Townhouses moved fastest', 'Smaller homes in gated complexes were our quickest sales, often within a few weeks of listing. Buyers told us they wanted security, a shared generator and less garden to look after.', '## Rentals near the business district', 'Furnished one and two-bedroom apartments in New Kingston rarely stayed empty for long. Landlords who included internet and kept to fair rents found tenants first.', '## What it means for you', 'If you are selling, good photographs and a fair asking price matter more than ever. If you are buying, be ready to move quickly on the homes you like, with your finance agreed before you view.' ) ),
		'buying-from-overseas'  => array( 'Buying a home in Jamaica from overseas: a step-by-step guide', 'guides', 'post-diaspora', '2026-11-20',
			'How viewings, offers, lawyers and payments usually work when you\'re buying from abroad.',
			array( 'This is an illustrative guide for a concept website. Always take advice from a lawyer and a lender before you buy.', '## 1. Decide how you will pay', 'Speak to a lender early if you need a mortgage. Some lenders in Jamaica offer loans to buyers living abroad, but they will want proof of income and a larger deposit.', '## 2. View, in person or by video', 'Many of our overseas buyers start with a live video viewing. We walk through the home, answer questions and show you the street and neighbourhood.', '## 3. Make an offer and appoint a lawyer', 'Once an offer is agreed, both sides appoint lawyers who draw up the sale agreement, check the title and handle the deposit.', '## 4. Complete the sale', 'Completion usually takes two to four months. Your lawyer registers the transfer, and we hand over the keys, in person or to someone you trust.' ) ),
		'first-home-costs'      => array( 'Your first home: the costs beyond the price', 'guides', 'post-keys', '2026-10-28',
			'Deposit, legal fees, stamp duty and the small costs that add up. Plan for them early.',
			array( 'This is an illustrative article for a concept website. The costs named here are examples; your lawyer will confirm the real figures.', '## The deposit', 'Most lenders ask for a deposit of between five and twenty percent of the price. Our mortgage calculator shows how the deposit changes your monthly payment.', '## Legal and government fees', 'Buyers usually pay their own lawyer\'s fees, a share of the transfer costs and registration fees. Ask your lawyer for a written estimate before you make an offer.', '## Moving in', 'Budget for connecting utilities, insurance, a few repairs and the furniture you will need. It is always more than you expect.' ) ),
	);
}

function cw_site_data() {
	$hours = array(
		'mon' => array( 'open' => '09:00', 'close' => '17:00', 'closed' => false ),
		'tue' => array( 'open' => '09:00', 'close' => '17:00', 'closed' => false ),
		'wed' => array( 'open' => '09:00', 'close' => '17:00', 'closed' => false ),
		'thu' => array( 'open' => '09:00', 'close' => '17:00', 'closed' => false ),
		'fri' => array( 'open' => '09:00', 'close' => '17:00', 'closed' => false ),
		'sat' => array( 'open' => '09:00', 'close' => '13:00', 'closed' => false ),
		'sun' => array( 'open' => '09:00', 'close' => '13:00', 'closed' => true ),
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
			'meta'    => array( 'role' => $role, 'phone' => $phone, 'email' => $email, 'areas' => $areas, 'languages' => $langs, 'since' => $since ),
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
			'terms'   => array( 'harb_type' => $type, 'harb_area' => $area ),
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
			'harb_type' => array( 'house' => 'House', 'apartment' => 'Apartment', 'townhouse' => 'Townhouse', 'villa' => 'Villa', 'land' => 'Land' ),
			'harb_area' => array( 'kingston' => 'Kingston & St. Andrew', 'north-coast' => 'North coast', 'south-coast' => 'South coast', 'hills' => 'Mandeville & the hills', 'portland' => 'Portland' ),
			'category'  => array( 'market' => 'Market notes', 'guides' => 'Guides' ),
		),
		'items'    => $items,
		'pages'    => array(
			'home'       => array( 'title' => 'Home', 'pattern' => 'page-home', 'template' => 'page-full', 'excerpt' => 'Homes for sale and rent across Jamaica, with agents who know every neighbourhood.' ),
			'properties' => array( 'title' => 'Properties', 'pattern' => 'page-properties', 'template' => 'page-full', 'excerpt' => 'Search homes, apartments and land for sale and rent across Jamaica, with a live map.' ),
			'sell'       => array( 'title' => 'Sell or let', 'pattern' => 'page-sell', 'template' => 'page-full', 'excerpt' => 'Book a free valuation and see how we market homes for sale and rent.' ),
			'agents'     => array( 'title' => 'Our agents', 'pattern' => 'page-agents', 'template' => 'page-full', 'excerpt' => 'Meet the agents who look after Kingston, the north coast and the countryside.' ),
			'insights'   => array( 'title' => 'Insights', 'pattern' => 'page-insights', 'template' => 'page-full', 'excerpt' => 'Market notes and guides for buyers, sellers, landlords and tenants.' ),
			'saved'      => array( 'title' => 'Saved homes', 'pattern' => 'page-saved', 'template' => 'page-full', 'excerpt' => 'The homes you have saved on this device.' ),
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
function cw_site_after_setup( $page_ids, $item_ids ) {
	$tiles = array( 'kingston' => 'area-kingston', 'north-coast' => 'area-north', 'south-coast' => 'area-south', 'hills' => 'area-hills', 'portland' => 'l-portland-land' );
	foreach ( $tiles as $slug => $img ) {
		$t = get_term_by( 'slug', $slug, 'harb_area' );
		if ( $t && cw_img_id( $img ) ) {
			update_term_meta( $t->term_id, 'harb_image', cw_img_id( $img ) );
		}
	}
	$uncat = get_term_by( 'slug', 'uncategorized', 'category' );
	if ( $uncat && 0 === (int) $uncat->count ) {
		wp_update_term( $uncat->term_id, 'category', array( 'name' => 'News', 'slug' => 'news' ) );
	}
}
