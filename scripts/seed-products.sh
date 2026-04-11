#!/bin/bash
set -euo pipefail

# ============================================
# Barny Store — Product Seeder
# ============================================
# Populates the store with 30 fake products across 6 categories
# with realistic descriptions, prices, and placeholder images.
#
# Run inside wpcli container:
#   docker compose run --rm wpcli sh /scripts/seed-products.sh

WP_ADMIN_USER="${WP_ADMIN_USER:-admin}"

echo "========================================"
echo "  Barny Store — Product Seeder"
echo "========================================"
echo ""

# Placeholder image base URL (picsum.photos provides random images)
IMG_BASE="https://picsum.photos/seed"

download_image() {
    local seed="$1"
    local title="$2"
    local width="${3:-800}"
    local height="${4:-800}"
    local url="${IMG_BASE}/${seed}/${width}/${height}"

    local media_id
    media_id=$(wp media import "$url" --title="$title" --porcelain 2>/dev/null || echo "")

    if [ -z "$media_id" ]; then
        echo "0"
    else
        echo "$media_id"
    fi
}

create_product() {
    local name="$1"
    local regular_price="$2"
    local sale_price="$3"
    local description="$4"
    local short_description="$5"
    local category_slug="$6"
    local sku="$7"
    local stock="$8"
    local image_seed="$9"

    echo "  Creating: $name..."

    # Download product image
    local img_id
    img_id=$(download_image "$image_seed" "$name")

    # Build the wp wc product create command
    local cmd="wp wc product create"
    cmd="$cmd --name=\"$name\""
    cmd="$cmd --type=simple"
    cmd="$cmd --regular_price=\"$regular_price\""
    cmd="$cmd --description=\"$description\""
    cmd="$cmd --short_description=\"$short_description\""
    cmd="$cmd --sku=\"$sku\""
    cmd="$cmd --manage_stock=true"
    cmd="$cmd --stock_quantity=\"$stock\""
    cmd="$cmd --stock_status=instock"
    cmd="$cmd --catalog_visibility=visible"
    cmd="$cmd --status=publish"
    cmd="$cmd --user=\"$WP_ADMIN_USER\""

    if [ "$sale_price" != "0" ]; then
        cmd="$cmd --sale_price=\"$sale_price\""
    fi

    if [ "$img_id" != "0" ] && [ -n "$img_id" ]; then
        cmd="$cmd --images='[{\"id\":$img_id}]'"
    fi

    # Get category ID
    local cat_id
    cat_id=$(wp wc product_cat list --slug="$category_slug" --field=id --user="$WP_ADMIN_USER" 2>/dev/null | head -1)
    if [ -n "$cat_id" ]; then
        cmd="$cmd --categories='[{\"id\":$cat_id}]'"
    fi

    eval "$cmd" 2>/dev/null || echo "    Warning: Could not create $name"
}

echo "[1/6] Seeding Electronics..."
create_product \
    "Wireless Bluetooth Headphones Pro" \
    "4990" "3490" \
    "Premium wireless headphones with active noise cancellation, 30-hour battery life, and crystal-clear audio. Features Bluetooth 5.3 connectivity, comfortable memory foam ear cushions, and a foldable design for easy storage. Includes USB-C fast charging cable and carrying case." \
    "Premium wireless headphones with ANC and 30hr battery" \
    "electronics" "ELEC-001" "45" "headphones1"

create_product \
    "Smart Watch Ultra 2024" \
    "12990" "9990" \
    "Advanced smartwatch with AMOLED display, heart rate monitor, SpO2 sensor, GPS, and water resistance up to 50m. Track your workouts, sleep quality, and daily activity with precision. Compatible with iOS and Android." \
    "Advanced smartwatch with AMOLED display and health tracking" \
    "electronics" "ELEC-002" "30" "smartwatch2"

create_product \
    "Portable Bluetooth Speaker" \
    "2490" "0" \
    "Compact yet powerful Bluetooth speaker with 360-degree sound, IPX7 waterproof rating, and 12-hour playtime. Perfect for outdoor adventures, pool parties, or just enjoying music at home. Built-in microphone for hands-free calls." \
    "Compact waterproof Bluetooth speaker with 360° sound" \
    "electronics" "ELEC-003" "80" "speaker3"

create_product \
    "USB-C Hub 7-in-1" \
    "1990" "1490" \
    "Versatile USB-C hub with HDMI 4K@60Hz, 2x USB-A 3.0, SD/microSD card reader, USB-C PD 100W passthrough charging, and Ethernet port. Compact aluminium body with braided cable. Compatible with MacBook, Dell, HP and more." \
    "7-in-1 USB-C hub with HDMI 4K, Ethernet, and PD charging" \
    "electronics" "ELEC-004" "120" "usbhub4"

create_product \
    "Mechanical Gaming Keyboard RGB" \
    "5490" "4490" \
    "Full-size mechanical keyboard with Cherry MX Blue switches, per-key RGB backlighting, programmable macros, and durable PBT double-shot keycaps. Features USB passthrough, magnetic wrist rest, and dedicated media controls." \
    "Mechanical keyboard with Cherry MX Blue and RGB lighting" \
    "electronics" "ELEC-005" "60" "keyboard5"

echo ""
echo "[2/6] Seeding Clothing..."
create_product \
    "Classic Cotton T-Shirt" \
    "990" "790" \
    "Premium 100% organic cotton t-shirt with a relaxed fit. Pre-shrunk fabric, reinforced stitching, and tagless comfort. Available in multiple colors. Machine washable, tumble dry low." \
    "Premium organic cotton t-shirt, relaxed fit" \
    "clothing" "CLTH-001" "200" "tshirt1"

create_product \
    "Slim Fit Denim Jeans" \
    "3490" "0" \
    "Classic slim fit jeans made from premium stretch denim. Features a comfortable mid-rise waist, five-pocket styling, and a modern tapered leg. The perfect everyday jeans that combine style with comfort." \
    "Classic slim fit stretch denim jeans" \
    "clothing" "CLTH-002" "150" "jeans2"

create_product \
    "Waterproof Winter Jacket" \
    "7990" "5990" \
    "Insulated waterproof jacket designed for harsh winter conditions. Features synthetic down insulation rated to -25°C, sealed seams, adjustable hood, and multiple pockets. Breathable membrane keeps you dry while staying active." \
    "Insulated waterproof jacket rated to -25°C" \
    "clothing" "CLTH-003" "40" "jacket3"

create_product \
    "Casual Linen Shirt" \
    "2490" "0" \
    "Breathable linen shirt perfect for warm weather. Features a relaxed regular fit, button-down collar, and single chest pocket. The natural linen fabric provides excellent air circulation and gets softer with each wash." \
    "Breathable linen shirt for warm weather" \
    "clothing" "CLTH-004" "90" "shirt4"

create_product \
    "Running Sneakers Air Max" \
    "6990" "5490" \
    "High-performance running shoes with responsive cushioning, breathable mesh upper, and durable rubber outsole. Engineered for both road running and gym workouts. Reflective elements for low-light visibility." \
    "High-performance running shoes with responsive cushioning" \
    "clothing" "CLTH-005" "70" "sneakers5"

echo ""
echo "[3/6] Seeding Home & Garden..."
create_product \
    "Ceramic Plant Pot Set (3 pcs)" \
    "1790" "1290" \
    "Set of 3 minimalist ceramic plant pots in varying sizes (small, medium, large). Features drainage holes and matching saucers. Matte finish in neutral tones. Perfect for succulents, herbs, or small houseplants." \
    "Set of 3 minimalist ceramic pots with drainage" \
    "home-garden" "HOME-001" "55" "pots1"

create_product \
    "LED Desk Lamp with Wireless Charger" \
    "2990" "0" \
    "Modern LED desk lamp with adjustable brightness (5 levels), 3 color temperatures, and built-in 15W wireless charging pad. Flexible gooseneck design, touch controls, and automatic timer. Energy-efficient LEDs last 50,000 hours." \
    "LED desk lamp with wireless charging and adjustable brightness" \
    "home-garden" "HOME-002" "65" "lamp2"

create_product \
    "Bamboo Cutting Board Set" \
    "1490" "990" \
    "Set of 3 premium bamboo cutting boards in different sizes. Naturally antimicrobial, knife-friendly, and eco-sustainable. Features juice grooves and easy-grip handles. Hand wash recommended for longevity." \
    "Premium bamboo cutting board set, 3 sizes" \
    "home-garden" "HOME-003" "100" "cutting3"

create_product \
    "Scented Soy Candle Collection" \
    "1290" "0" \
    "Luxury hand-poured soy candle set with 4 fragrances: Vanilla Bean, French Lavender, Cedar & Sage, and Ocean Breeze. Each candle burns for 45+ hours. Made with 100% natural soy wax and cotton wicks." \
    "4 luxury hand-poured scented soy candles" \
    "home-garden" "HOME-004" "130" "candle4"

create_product \
    "Smart Indoor Garden Kit" \
    "4990" "3990" \
    "Automated indoor garden with LED grow lights, self-watering system, and companion app. Grow up to 6 herbs or vegetables at a time. Includes starter seed pods (basil, parsley, dill, mint, cherry tomato, lettuce)." \
    "Automated indoor garden with LED lights and app control" \
    "home-garden" "HOME-005" "35" "garden5"

echo ""
echo "[4/6] Seeding Sports & Outdoors..."
create_product \
    "Yoga Mat Premium 6mm" \
    "1990" "1490" \
    "Professional-grade yoga mat with 6mm cushioning for joint protection. Non-slip textured surface on both sides, eco-friendly TPE material, and alignment guidelines. Includes carrying strap. Size: 183 x 61 cm." \
    "Professional 6mm yoga mat with alignment guidelines" \
    "sports-outdoors" "SPRT-001" "85" "yoga1"

create_product \
    "Adjustable Dumbbell Set 2-24kg" \
    "8990" "7490" \
    "Space-saving adjustable dumbbell pair, each adjustable from 2 to 24 kg in 2 kg increments. Replaces 12 pairs of traditional dumbbells. Quick-change mechanism, comfortable ergonomic grip, and durable steel construction." \
    "Adjustable dumbbells 2-24kg, replaces 12 pairs" \
    "sports-outdoors" "SPRT-002" "25" "dumbbell2"

create_product \
    "Camping Tent 4-Person" \
    "6990" "0" \
    "Spacious 4-person dome tent with quick setup (under 5 minutes). Features waterproof flysheet (3000mm rating), mesh ventilation panels, gear loft, and 2 doors. Packed size: 55 x 18 cm. Weight: 3.2 kg." \
    "4-person dome tent with quick setup and waterproof flysheet" \
    "sports-outdoors" "SPRT-003" "20" "tent3"

create_product \
    "Insulated Water Bottle 750ml" \
    "1490" "0" \
    "Double-wall vacuum insulated stainless steel water bottle. Keeps drinks cold for 24h or hot for 12h. BPA-free, leak-proof lid, wide mouth for easy cleaning and ice cubes. Available in 8 colors." \
    "Vacuum insulated bottle — cold 24h, hot 12h" \
    "sports-outdoors" "SPRT-004" "200" "bottle4"

create_product \
    "Resistance Bands Set (5 pcs)" \
    "990" "790" \
    "Set of 5 resistance bands with varying resistance levels (2-15 kg). Made from natural latex, includes door anchor, ankle straps, and carrying bag. Perfect for home workouts, physical therapy, and stretching." \
    "5-piece resistance band set with accessories" \
    "sports-outdoors" "SPRT-005" "150" "bands5"

echo ""
echo "[5/6] Seeding Books..."
create_product \
    "The Art of Clean Code" \
    "890" "690" \
    "A comprehensive guide to writing maintainable, readable, and efficient code. Covers SOLID principles, design patterns, refactoring techniques, and test-driven development. With practical examples in multiple languages. 420 pages." \
    "Comprehensive guide to writing clean, maintainable code" \
    "books" "BOOK-001" "300" "book1"

create_product \
    "Mastering Personal Finance" \
    "790" "0" \
    "Learn to manage your money like a pro. Covers budgeting, investing, retirement planning, tax optimization, and building passive income. Includes worksheets and actionable plans for every chapter. 350 pages." \
    "Complete personal finance guide with actionable plans" \
    "books" "BOOK-002" "250" "book2"

create_product \
    "The Midnight Garden — Novel" \
    "590" "0" \
    "A captivating literary fiction novel about a botanist who discovers a mysterious garden that only blooms at midnight. A story of love, loss, and the magic hidden in nature. Winner of the National Book Award." \
    "Award-winning literary fiction about a mysterious garden" \
    "books" "BOOK-003" "180" "book3"

create_product \
    "Cookbook: World Street Food" \
    "1290" "990" \
    "Over 200 authentic street food recipes from 40 countries. From Mexican tacos and Thai pad thai to Indian chaat and Turkish kebabs. Full-color photography, ingredient sourcing tips, and difficulty ratings for each recipe." \
    "200+ street food recipes from 40 countries" \
    "books" "BOOK-004" "120" "book4"

create_product \
    "Mindful Living: A Practical Guide" \
    "690" "490" \
    "A practical handbook for incorporating mindfulness into everyday life. Includes meditation techniques, breathing exercises, journaling prompts, and strategies for reducing stress and anxiety. Backed by scientific research. 280 pages." \
    "Practical mindfulness handbook with meditation techniques" \
    "books" "BOOK-005" "400" "book5"

echo ""
echo "[6/6] Seeding Toys & Games..."
create_product \
    "Wooden Building Blocks (100 pcs)" \
    "1990" "1490" \
    "Set of 100 natural wooden building blocks in various shapes: cubes, cylinders, triangles, arches, and planks. Made from FSC-certified beech wood with non-toxic water-based paint. Smooth edges, safe for children 3+." \
    "100-piece natural wooden building blocks set" \
    "toys-games" "TOYS-001" "75" "blocks1"

create_product \
    "Strategy Board Game: Kingdoms" \
    "2490" "0" \
    "Epic strategy board game for 2-5 players. Build your kingdom, manage resources, form alliances, and conquer territories. Average game time: 60-90 minutes. Includes 300+ game pieces, illustrated game board, and rule book." \
    "Strategy board game for 2-5 players, 60-90 min" \
    "toys-games" "TOYS-002" "50" "game2"

create_product \
    "Remote Control Racing Car" \
    "2990" "2490" \
    "High-speed RC car with 2.4GHz remote control, reaching speeds up to 35 km/h. 4WD drive, rechargeable battery (30 min runtime), shock absorbers, and LED headlights. Works on road, grass, and gravel. Ages 8+." \
    "High-speed RC car, 35 km/h, 4WD, rechargeable" \
    "toys-games" "TOYS-003" "40" "rccar3"

create_product \
    "1000-Piece Puzzle: Northern Lights" \
    "890" "0" \
    "Beautiful 1000-piece jigsaw puzzle featuring a stunning Northern Lights landscape over a Norwegian fjord. Premium quality pieces with anti-glare finish. Completed size: 70 x 50 cm. Includes reference poster." \
    "1000-piece jigsaw puzzle with Northern Lights landscape" \
    "toys-games" "TOYS-004" "90" "puzzle4"

create_product \
    "Science Experiment Kit for Kids" \
    "1790" "1290" \
    "Educational science kit with 30 exciting experiments covering chemistry, physics, and biology. Includes all materials, safety goggles, and illustrated step-by-step instructions. Develops STEM skills. For ages 8-14." \
    "30-experiment science kit for ages 8-14" \
    "toys-games" "TOYS-005" "60" "science5"

echo ""
echo "========================================"
echo "  Seeding complete!"
echo "========================================"
echo "  30 products created across 6 categories."
echo "  Visit your store: ${WP_URL:-http://localhost:8080}"
echo ""
