# Barny Store

A ready-to-run WordPress + WooCommerce online store with a custom theme and 30 pre-loaded fake products across 6 categories.

## Stack

| Service      | Port  | Description                     |
|-------------|-------|---------------------------------|
| WordPress   | 8080  | Store frontend & admin          |
| MySQL 8.0   | 3306  | Database                        |
| phpMyAdmin  | 8081  | Database management UI          |
| WP-CLI      | —     | Command-line WordPress tools    |

## Quick Start

### Prerequisites

- [Docker](https://docs.docker.com/get-docker/) and [Docker Compose](https://docs.docker.com/compose/install/)

### 1. Clone and configure

```bash
git clone <repo-url> barny-store
cd barny-store
cp .env.example .env
# Edit .env if needed (defaults work out of the box)
```

### 2. Start services

```bash
docker compose up -d
```

Wait ~30 seconds for WordPress and MySQL to initialize.

### 3. Install WordPress + WooCommerce

```bash
docker compose run --rm --no-deps wpcli sh /scripts/setup.sh
```

This script will:
- Install WordPress core
- Install and activate the **Storefront** parent theme
- Activate the **Barny Store** child theme
- Install and configure **WooCommerce** (currency: RUB, country: Russia)
- Create 6 product categories
- Set the shop page as the homepage

### 4. Seed products

```bash
docker compose run --rm --no-deps wpcli sh /scripts/seed-products.sh
```

Creates 30 products with:
- Realistic names, descriptions, and prices (in RUB)
- SKUs and stock quantities
- Placeholder images from [picsum.photos](https://picsum.photos)
- Sale prices on selected items

### 5. Visit your store

| URL | Description |
|-----|-------------|
| http://localhost:8080 | Store frontend |
| http://localhost:8080/wp-admin | Admin dashboard |
| http://localhost:8081 | phpMyAdmin |

**Admin credentials:** `admin` / `admin123`

## Product Catalog

| Category | Products | Price Range |
|----------|----------|-------------|
| Electronics | 5 | 1 990 – 12 990 ₽ |
| Clothing | 5 | 990 – 7 990 ₽ |
| Home & Garden | 5 | 1 290 – 4 990 ₽ |
| Sports & Outdoors | 5 | 990 – 8 990 ₽ |
| Books | 5 | 590 – 1 290 ₽ |
| Toys & Games | 5 | 890 – 2 990 ₽ |

## Custom Theme: Barny Store

A child theme of [Storefront](https://woocommerce.com/storefront/) with:

- Modern card-based product grid with hover effects
- Custom color scheme (navy + red accent)
- Google Fonts (Inter)
- Styled cart, checkout, breadcrumbs, and notices
- Responsive design
- Custom footer branding

## Project Structure

```
barny-store/
├── docker-compose.yml          # Docker services configuration
├── .env.example                # Environment variables template
├── .env                        # Local environment variables (git-ignored)
├── .gitignore
├── README.md
├── scripts/
│   ├── setup.sh                # WordPress + WooCommerce installation
│   └── seed-products.sh        # Fake product data seeder
└── wp-content/
    └── themes/
        └── barny-store/        # Custom child theme
            ├── style.css       # Theme styles
            └── functions.php   # Theme functions
```

## Useful Commands

```bash
# Stop all services
docker compose down

# Stop and remove all data (fresh start)
docker compose down -v

# View logs
docker compose logs -f wordpress

# Run WP-CLI commands
docker compose run --rm wpcli wp plugin list
docker compose run --rm wpcli wp user list

# Export database
docker compose exec db mysqldump -u wordpress -pwordpress wordpress > backup.sql
```

## Configuration

All settings are in `.env`. Key options:

| Variable | Default | Description |
|----------|---------|-------------|
| `WP_PORT` | `8080` | WordPress port |
| `WP_ADMIN_USER` | `admin` | Admin username |
| `WP_ADMIN_PASSWORD` | `admin123` | Admin password |
| `MYSQL_PASSWORD` | `wordpress` | MySQL password |
| `PMA_PORT` | `8081` | phpMyAdmin port |

## License

GPL-2.0-or-later
