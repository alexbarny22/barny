<?php
if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	exit( 1 );
}

if ( ! class_exists( 'WooCommerce' ) ) {
	WP_CLI::error( 'WooCommerce is not active.' );
}

$categories = array(
	'Electronics',
	'Home',
	'Clothing',
	'Sports',
);

foreach ( $categories as $category_name ) {
	if ( ! term_exists( $category_name, 'product_cat' ) ) {
		wp_insert_term( $category_name, 'product_cat' );
	}
}

$products = array(
	array(
		'name'        => 'Aurora Wireless Headphones',
		'sku'         => 'DEMO-001',
		'price'       => '4990',
		'description' => 'Comfortable over-ear wireless headphones with deep bass.',
		'category'    => 'Electronics',
	),
	array(
		'name'        => 'Nimbus Smart Lamp',
		'sku'         => 'DEMO-002',
		'price'       => '3590',
		'description' => 'Smart desk lamp with adaptive brightness and warm light.',
		'category'    => 'Home',
	),
	array(
		'name'        => 'Atlas Travel Backpack',
		'sku'         => 'DEMO-003',
		'price'       => '4290',
		'description' => 'Durable backpack with 24L capacity and hidden laptop sleeve.',
		'category'    => 'Sports',
	),
	array(
		'name'        => 'Pulse Running Sneakers',
		'sku'         => 'DEMO-004',
		'price'       => '6190',
		'description' => 'Lightweight running sneakers for daily training.',
		'category'    => 'Sports',
	),
	array(
		'name'        => 'Luna Cotton Hoodie',
		'sku'         => 'DEMO-005',
		'price'       => '2890',
		'description' => 'Soft cotton hoodie with modern fit and kangaroo pocket.',
		'category'    => 'Clothing',
	),
	array(
		'name'        => 'Vertex Mechanical Keyboard',
		'sku'         => 'DEMO-006',
		'price'       => '7490',
		'description' => 'Compact mechanical keyboard with tactile switches.',
		'category'    => 'Electronics',
	),
	array(
		'name'        => 'Terra Ceramic Mug Set',
		'sku'         => 'DEMO-007',
		'price'       => '1490',
		'description' => 'Set of 4 handmade-style ceramic mugs.',
		'category'    => 'Home',
	),
	array(
		'name'        => 'Nova Everyday T-Shirt',
		'sku'         => 'DEMO-008',
		'price'       => '1190',
		'description' => 'Breathable t-shirt designed for all-day comfort.',
		'category'    => 'Clothing',
	),
	array(
		'name'        => 'Orbit Fitness Mat',
		'sku'         => 'DEMO-009',
		'price'       => '1990',
		'description' => 'Non-slip fitness mat suitable for yoga and home workouts.',
		'category'    => 'Sports',
	),
	array(
		'name'        => 'Echo Portable Speaker',
		'sku'         => 'DEMO-010',
		'price'       => '3290',
		'description' => 'Water-resistant Bluetooth speaker with 12-hour battery life.',
		'category'    => 'Electronics',
	),
	array(
		'name'        => 'Mira Linen Bed Set',
		'sku'         => 'DEMO-011',
		'price'       => '8990',
		'description' => 'Premium linen bed set for queen-size beds.',
		'category'    => 'Home',
	),
	array(
		'name'        => 'Apex Training Shorts',
		'sku'         => 'DEMO-012',
		'price'       => '1690',
		'description' => 'Flexible quick-dry shorts for gym and running sessions.',
		'category'    => 'Clothing',
	),
);

foreach ( $products as $data ) {
	$product_id = wc_get_product_id_by_sku( $data['sku'] );

	if ( $product_id ) {
		$product = wc_get_product( $product_id );
		WP_CLI::log( 'Updating product ' . $data['sku'] );
	} else {
		$product = new WC_Product_Simple();
		$product->set_sku( $data['sku'] );
		WP_CLI::log( 'Creating product ' . $data['sku'] );
	}

	$product->set_name( $data['name'] );
	$product->set_status( 'publish' );
	$product->set_regular_price( $data['price'] );
	$product->set_description( $data['description'] );
	$product->set_short_description( $data['description'] );
	$product->set_manage_stock( true );
	$product->set_stock_quantity( 100 );
	$product->set_stock_status( 'instock' );
	$product->set_catalog_visibility( 'visible' );

	$term = get_term_by( 'name', $data['category'], 'product_cat' );
	if ( $term && ! is_wp_error( $term ) ) {
		$product->set_category_ids( array( (int) $term->term_id ) );
	}

	$product->save();
}

WP_CLI::success( 'Seeded demo products.' );
