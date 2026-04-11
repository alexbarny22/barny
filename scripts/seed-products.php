<?php
/**
 * Seed WooCommerce with fake products.
 *
 * This file is executed with:
 * wp eval-file /scripts/seed-products.php --path=/var/www/html
 */

if ( ! function_exists( 'wc_get_product' ) ) {
	WP_CLI::error( 'WooCommerce must be active before seeding products.' );
}

$target_count = (int) getenv( 'FAKE_PRODUCTS_COUNT' );
if ( $target_count <= 0 ) {
	$target_count = 24;
}

$existing_ids = get_posts(
	array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'meta_key'       => '_demo_seed',
		'meta_value'     => '1',
	)
);

$existing_count = is_array( $existing_ids ) ? count( $existing_ids ) : 0;
if ( $existing_count >= $target_count ) {
	WP_CLI::log( sprintf( 'Seeded products already exist (%d/%d).', $existing_count, $target_count ) );
	return;
}

$categories = array(
	'Apparel',
	'Accessories',
	'Home',
	'Electronics',
	'Wellness',
);

$adjectives = array(
	'Classic',
	'Premium',
	'Urban',
	'Minimal',
	'Smart',
	'Comfort',
	'Daily',
	'Signature',
	'Travel',
	'Eco',
);

$products = array(
	'T-Shirt',
	'Hoodie',
	'Backpack',
	'Mug',
	'Desk Lamp',
	'Wireless Speaker',
	'Yoga Mat',
	'Notebook Set',
	'Water Bottle',
	'Phone Stand',
	'Headphones',
	'Blanket',
	'Sneakers',
	'Cap',
	'Smart Plug',
);

$tag_pool = array(
	'new',
	'best-seller',
	'limited',
	'eco',
	'gift',
	'featured',
);

$category_ids = array();
foreach ( $categories as $category_name ) {
	$term = term_exists( $category_name, 'product_cat' );
	if ( ! $term ) {
		$term = wp_insert_term( $category_name, 'product_cat' );
	}

	if ( is_wp_error( $term ) ) {
		WP_CLI::warning( sprintf( 'Unable to create category "%s": %s', $category_name, $term->get_error_message() ) );
		continue;
	}

	$term_id                         = is_array( $term ) ? (int) $term['term_id'] : (int) $term;
	$category_ids[ $category_name ] = $term_id;
}

$create_total = $target_count - $existing_count;
for ( $i = 0; $i < $create_total; $i++ ) {
	$product_name = sprintf(
		'%s %s',
		$adjectives[ array_rand( $adjectives ) ],
		$products[ array_rand( $products ) ]
	);

	$long_description = sprintf(
		'%1$s is a fake demo item generated automatically for WooCommerce testing. It includes a complete description so catalog pages, filtering, and checkout flows can be reviewed immediately. Product batch: #%2$d.',
		$product_name,
		$i + 1 + $existing_count
	);
	$short_description = 'Demo product for storefront preview and checkout testing.';

	$regular_price = random_int( 19, 149 );
	$has_sale      = (bool) random_int( 0, 1 );
	$sale_price    = $has_sale ? max( 9, $regular_price - random_int( 5, 25 ) ) : '';

	$selected_category = $categories[ array_rand( $categories ) ];
	$selected_cat_id   = isset( $category_ids[ $selected_category ] ) ? $category_ids[ $selected_category ] : 0;

	$product = new WC_Product_Simple();
	$product->set_name( $product_name );
	$product->set_status( 'publish' );
	$product->set_catalog_visibility( 'visible' );
	$product->set_description( $long_description );
	$product->set_short_description( $short_description );
	$product->set_regular_price( (string) $regular_price );
	$product->set_sale_price( $sale_price ? (string) $sale_price : '' );
	$product->set_sku( 'DEMO-' . strtoupper( wp_generate_password( 8, false, false ) ) );
	$product->set_manage_stock( true );
	$product->set_stock_quantity( random_int( 5, 60 ) );
	$product->set_stock_status( 'instock' );
	$product->set_featured( (bool) random_int( 0, 5 ) );

	if ( $selected_cat_id > 0 ) {
		$product->set_category_ids( array( $selected_cat_id ) );
	}

	$created_id = $product->save();
	if ( ! $created_id ) {
		WP_CLI::warning( sprintf( 'Failed to create product "%s".', $product_name ) );
		continue;
	}

	$tag_name = $tag_pool[ array_rand( $tag_pool ) ];
	wp_set_object_terms( $created_id, array( $tag_name ), 'product_tag', true );

	update_post_meta( $created_id, '_demo_seed', '1' );
	update_post_meta( $created_id, '_demo_seed_batch', gmdate( 'Y-m-d H:i:s' ) );
}

$final_count = count(
	get_posts(
		array(
			'post_type'      => 'product',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'fields'         => 'ids',
			'meta_key'       => '_demo_seed',
			'meta_value'     => '1',
		)
	)
);

WP_CLI::success( sprintf( 'Seeding complete. Demo products: %d.', $final_count ) );
