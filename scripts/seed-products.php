<?php
/**
 * Seed fake WooCommerce products for demo storefront.
 */

if ( ! class_exists( 'WooCommerce' ) ) {
	WP_CLI::error( 'WooCommerce must be active before seeding products.' );
}

$products = array(
	array(
		'sku'            => 'DEMO-TSHIRT-001',
		'name'           => 'Classic White T-Shirt',
		'regular_price'  => '1790',
		'sale_price'     => '1390',
		'description'    => 'Classic white cotton t-shirt that fits everyday style.',
		'short_desc'     => 'Soft basic t-shirt for daily wear.',
		'categories'     => array( 'Apparel', 'T-Shirts' ),
		'tags'           => array( 'basic', 'cotton' ),
		'image_seed'     => 'tshirt',
		'stock_quantity' => 120,
		'featured'       => true,
		'weight'         => '0.20',
		'dimensions'     => array( 'length' => '30', 'width' => '20', 'height' => '2' ),
	),
	array(
		'sku'            => 'DEMO-HOODIE-002',
		'name'           => 'Urban Black Hoodie',
		'regular_price'  => '3490',
		'sale_price'     => '2890',
		'description'    => 'Warm black hoodie with premium dense fabric and practical hood.',
		'short_desc'     => 'Comfortable hoodie for cool weather.',
		'categories'     => array( 'Apparel', 'Hoodies' ),
		'tags'           => array( 'urban', 'warm' ),
		'image_seed'     => 'hoodie',
		'stock_quantity' => 75,
		'featured'       => true,
		'weight'         => '0.60',
		'dimensions'     => array( 'length' => '35', 'width' => '25', 'height' => '6' ),
	),
	array(
		'sku'            => 'DEMO-JEANS-003',
		'name'           => 'Slim Fit Jeans',
		'regular_price'  => '3990',
		'sale_price'     => '3290',
		'description'    => 'Versatile slim-fit jeans with stretch for all-day comfort.',
		'short_desc'     => 'Smart-casual jeans with flexible fit.',
		'categories'     => array( 'Apparel', 'Jeans' ),
		'tags'           => array( 'denim', 'smart-casual' ),
		'image_seed'     => 'jeans',
		'stock_quantity' => 60,
		'featured'       => false,
		'weight'         => '0.55',
		'dimensions'     => array( 'length' => '40', 'width' => '30', 'height' => '4' ),
	),
	array(
		'sku'            => 'DEMO-SNEAKERS-004',
		'name'           => 'Street Sneakers',
		'regular_price'  => '5290',
		'sale_price'     => '4490',
		'description'    => 'Modern sneakers with cushioned sole and minimalist silhouette.',
		'short_desc'     => 'Lightweight sneakers for active city life.',
		'categories'     => array( 'Footwear', 'Sneakers' ),
		'tags'           => array( 'sport', 'street' ),
		'image_seed'     => 'sneakers',
		'stock_quantity' => 40,
		'featured'       => true,
		'weight'         => '0.85',
		'dimensions'     => array( 'length' => '33', 'width' => '20', 'height' => '12' ),
	),
	array(
		'sku'            => 'DEMO-BAG-005',
		'name'           => 'Canvas Tote Bag',
		'regular_price'  => '1390',
		'sale_price'     => '990',
		'description'    => 'Durable canvas tote bag suitable for shopping and commute.',
		'short_desc'     => 'Light and spacious everyday tote.',
		'categories'     => array( 'Accessories', 'Bags' ),
		'tags'           => array( 'eco', 'canvas' ),
		'image_seed'     => 'totebag',
		'stock_quantity' => 95,
		'featured'       => false,
		'weight'         => '0.25',
		'dimensions'     => array( 'length' => '38', 'width' => '12', 'height' => '42' ),
	),
	array(
		'sku'            => 'DEMO-CAP-006',
		'name'           => 'Minimal Cap',
		'regular_price'  => '1690',
		'sale_price'     => '1290',
		'description'    => 'Adjustable baseball cap that complements any casual outfit.',
		'short_desc'     => 'Minimalist cap for sunny days.',
		'categories'     => array( 'Accessories', 'Headwear' ),
		'tags'           => array( 'cap', 'summer' ),
		'image_seed'     => 'cap',
		'stock_quantity' => 85,
		'featured'       => false,
		'weight'         => '0.10',
		'dimensions'     => array( 'length' => '18', 'width' => '18', 'height' => '12' ),
	),
	array(
		'sku'            => 'DEMO-WATCH-007',
		'name'           => 'Chrono Lite Watch',
		'regular_price'  => '8990',
		'sale_price'     => '7990',
		'description'    => 'Elegant wristwatch with metal strap and clean dial.',
		'short_desc'     => 'Premium watch for everyday and formal wear.',
		'categories'     => array( 'Accessories', 'Watches' ),
		'tags'           => array( 'premium', 'chrono' ),
		'image_seed'     => 'watch',
		'stock_quantity' => 30,
		'featured'       => true,
		'weight'         => '0.15',
		'dimensions'     => array( 'length' => '4', 'width' => '4', 'height' => '1' ),
	),
	array(
		'sku'            => 'DEMO-BOTTLE-008',
		'name'           => 'Steel Water Bottle',
		'regular_price'  => '1990',
		'sale_price'     => '1490',
		'description'    => 'Insulated steel bottle that keeps drinks hot or cold for hours.',
		'short_desc'     => 'Thermal bottle for office and training.',
		'categories'     => array( 'Home & Sport', 'Hydration' ),
		'tags'           => array( 'hydration', 'steel' ),
		'image_seed'     => 'bottle',
		'stock_quantity' => 110,
		'featured'       => false,
		'weight'         => '0.30',
		'dimensions'     => array( 'length' => '8', 'width' => '8', 'height' => '26' ),
	),
	array(
		'sku'            => 'DEMO-LAMP-009',
		'name'           => 'Desk Smart Lamp',
		'regular_price'  => '4290',
		'sale_price'     => '3490',
		'description'    => 'Dimmable desk lamp with multiple color temperatures.',
		'short_desc'     => 'Modern lamp for focused work.',
		'categories'     => array( 'Home & Sport', 'Lighting' ),
		'tags'           => array( 'home', 'work' ),
		'image_seed'     => 'lamp',
		'stock_quantity' => 25,
		'featured'       => false,
		'weight'         => '0.90',
		'dimensions'     => array( 'length' => '35', 'width' => '15', 'height' => '42' ),
	),
	array(
		'sku'            => 'DEMO-HEADPHONES-010',
		'name'           => 'Noise Guard Headphones',
		'regular_price'  => '7990',
		'sale_price'     => '6590',
		'description'    => 'Wireless headphones with active noise cancelling and rich bass.',
		'short_desc'     => 'Comfortable headphones with long battery life.',
		'categories'     => array( 'Electronics', 'Audio' ),
		'tags'           => array( 'wireless', 'music' ),
		'image_seed'     => 'headphones',
		'stock_quantity' => 35,
		'featured'       => true,
		'weight'         => '0.32',
		'dimensions'     => array( 'length' => '18', 'width' => '9', 'height' => '20' ),
	),
);

function ensure_term_exists( $name, $taxonomy, $parent = 0 ) {
	$term = term_exists( $name, $taxonomy, $parent );

	if ( $term ) {
		return is_array( $term ) ? (int) $term['term_id'] : (int) $term;
	}

	$created = wp_insert_term(
		$name,
		$taxonomy,
		array(
			'parent' => $parent,
		)
	);

	if ( is_wp_error( $created ) ) {
		WP_CLI::warning( sprintf( 'Could not create term "%s": %s', $name, $created->get_error_message() ) );
		return 0;
	}

	return (int) $created['term_id'];
}

function fetch_image_to_media( $url, $post_id ) {
	$temp_file = download_url( $url );
	if ( is_wp_error( $temp_file ) ) {
		WP_CLI::warning( sprintf( 'Image download failed (%s): %s', $url, $temp_file->get_error_message() ) );
		return 0;
	}

	$file_array = array(
		'name'     => wp_basename( parse_url( $url, PHP_URL_PATH ) ?: 'product.jpg' ),
		'tmp_name' => $temp_file,
	);

	$attachment_id = media_handle_sideload( $file_array, $post_id );

	if ( is_wp_error( $attachment_id ) ) {
		@unlink( $temp_file );
		WP_CLI::warning( sprintf( 'Media sideload failed (%s): %s', $url, $attachment_id->get_error_message() ) );
		return 0;
	}

	return (int) $attachment_id;
}

foreach ( $products as $product_data ) {
	$existing_product_id = wc_get_product_id_by_sku( $product_data['sku'] );
	if ( $existing_product_id ) {
		WP_CLI::line( sprintf( 'Skipping existing product with SKU %s', $product_data['sku'] ) );
		continue;
	}

	$product = new WC_Product_Simple();
	$product->set_name( $product_data['name'] );
	$product->set_status( 'publish' );
	$product->set_catalog_visibility( 'visible' );
	$product->set_sku( $product_data['sku'] );
	$product->set_regular_price( $product_data['regular_price'] );
	$product->set_sale_price( $product_data['sale_price'] );
	$product->set_description( $product_data['description'] );
	$product->set_short_description( $product_data['short_desc'] );
	$product->set_manage_stock( true );
	$product->set_stock_quantity( (int) $product_data['stock_quantity'] );
	$product->set_stock_status( 'instock' );
	$product->set_weight( $product_data['weight'] );
	$product->set_length( $product_data['dimensions']['length'] );
	$product->set_width( $product_data['dimensions']['width'] );
	$product->set_height( $product_data['dimensions']['height'] );
	$product->set_featured( (bool) $product_data['featured'] );

	$category_ids = array();
	foreach ( $product_data['categories'] as $category_name ) {
		$category_ids[] = ensure_term_exists( $category_name, 'product_cat' );
	}
	$product->set_category_ids( array_filter( $category_ids ) );

	$tag_ids = array();
	foreach ( $product_data['tags'] as $tag_name ) {
		$tag_ids[] = ensure_term_exists( $tag_name, 'product_tag' );
	}
	$product->set_tag_ids( array_filter( $tag_ids ) );

	$product_id = $product->save();

	$image_url      = sprintf( 'https://picsum.photos/seed/%s/1200/1200', rawurlencode( $product_data['image_seed'] ) );
	$attachment_id  = fetch_image_to_media( $image_url, $product_id );
	if ( $attachment_id ) {
		$product->set_image_id( $attachment_id );
		$product->save();
	}

	WP_CLI::success( sprintf( 'Created product %s (%s)', $product_data['name'], $product_data['sku'] ) );
}

WP_CLI::success( 'Product seeding completed.' );
