# PetVerse

Premium technology‑driven pet‑care ecosystem & WooCommerce platform for Bangladesh.

## Features
- Glassmorphic, premium UI built on Elementor
- Custom post types: Pet Profiles, Subscriptions, Rewards
- Advanced WooCommerce integration (HPOS, subscriptions, wishlist, compare)
- SEO, performance, and security hardening out of the box
- Docker development environment with PHP 8.3, MySQL 8
- CI/CD pipeline (GitHub Actions) with PHPCS, PHPStan and PHPUnit

## Development
```bash
# Clone the repo
git clone https://github.com/your-org/petverse.git
cd petverse

# Install PHP dependencies
composer install

# Install Node dependencies (for assets)
npm install && npm run build

# Spin up Docker containers
docker compose up -d

# Access the site
http://localhost:8000
```

## Deployment
See **DEPLOYMENT_CHECKLIST.md** for production rollout steps.
