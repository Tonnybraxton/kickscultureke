# KicksCultureKE

A full-stack sneaker marketplace built with CodeIgniter 4, designed specifically for the Kenyan market. Clones and adapts the Kixify.com UI/UX with Kenya-specific features including M-Pesa payments, county-based delivery, Kiswahili support, and local brand integration.

## Project status

This is a development marketplace with sample data and external-service integrations that require configuration. Live payments, SMS delivery, payouts, escrow, and fulfilment are not verified by the presence of their interface or integration code. The Sole Score assistant uses keyword matching and predefined replies; it does not call an AI model or fetch live prices.

## Features

### Core Marketplace
- **Dark Mode Design** — #0d0d0d background with neon green (#00ff87) and gold (#c9a227) accents
- **3D Flip Card Products** — CSS transform rotateY(180deg) on hover with front/back card views
- **Product Grid with Filters** — Brand, size, gender, county, price range, condition filtering
- **Full Product Detail Pages** — Gallery, size selection, size conversion chart, seller info
- **Shopping Cart** — LocalStorage-based cart with real-time badge updates
- **Search & Sort** — Top sellers, new arrivals, price ascending/descending

### Kenya-Specific
- **M-Pesa STK Push** — Safaricom Daraja API integration for instant mobile payments
- **County-Based Delivery** — All 47 Kenya counties with calculated delivery fees (KSh 0 - KSh 800)
- **Currency Toggle** — KES/USD conversion with fallback rates
- **Phone Format** — 254XXXXXXXXX format throughout
- **Africa's Talking SMS** — Order confirmations, shipping notifications, drop reminders
- **EAT Timezone** — All times displayed in UTC+3

### Authentication & Security
- **User Registration** — Buyer/Seller roles, county selection, M-Pesa number
- **Login System** — Email or username authentication
- **Buyer Protection** — M-Pesa escrow, 48h dispute window
- **Sneaker Authentication** — 5-point verification service (KSh 500/pair)

### Seller Dashboard
- **Sales Analytics** — Total sales, revenue, active listings
- **KickScore Reputation** — Fresh/Certified/Elite/Legend tiers
- **Order Management** — Status tracking with M-Pesa receipts
- **M-Pesa Payouts** — B2C payout to seller's registered number

### Drop Calendar & Raffles
- **Upcoming Releases** — Countdown timers for sneaker drops
- **Hype Level Badges** — Cool, Hot, Electric, Grail
- **Raffle System** — KSh 100 entry fee, automated drawing
- **SMS/WhatsApp Notifications** — 24h pre-drop reminders

### Sole Score Shopping Assistant
- **Bilingual Support** — English & Kiswahili responses
- **Price Queries** — Keyword-based replies with example prices in KES
- **Authentication Help** — Legit check guidance
- **Delivery Info** — County-specific delivery details

## Tech Stack

| Layer | Technology |
|-------|-----------|
| Framework | CodeIgniter 4.6.5 |
| Language | PHP 8.1+ |
| Frontend | Bootstrap 5.3.0, Custom CSS, Vanilla JS |
| Database | MySQL 8.0 |
| Payments | Safaricom M-Pesa Daraja API |
| SMS | Africa's Talking API |
| Fonts | Bebas Neue (display), Barlow (body), Space Mono (prices) |

## Setup

### Requirements
- PHP 8.1+ with extensions: intl, mbstring, curl, json, mysqlnd, gd, zip
- Composer 2.x
- MySQL 8.0+

### Installation

```bash
# Clone the repository
git clone https://github.com/Tonnybraxton/kickscultureke.git
cd kickscultureke

# Install dependencies
composer install

# Configure environment
cp .env.example .env
# Edit .env with your database credentials and API keys

# Run migrations
php spark migrate

# Seed sample data
php spark db:seed KicksCultureSeeder

# Start development server
php spark serve --port=8080
```

### Environment Variables

| Variable | Description |
|----------|-------------|
| `database.default.*` | MySQL connection details |
| `MPESA_CONSUMER_KEY` | Safaricom Daraja consumer key |
| `MPESA_CONSUMER_SECRET` | Safaricom Daraja consumer secret |
| `MPESA_PASSKEY` | Safaricom Daraja passkey |
| `MPESA_SHORTCODE` | M-Pesa business shortcode |
| `AT_USERNAME` | Africa's Talking username |
| `AT_API_KEY` | Africa's Talking API key |
| `EXCHANGE_RATE_API_KEY` | Exchange rate API key (optional) |

## File Structure

```
kickscultureke/
├── app/
│   ├── Config/Routes.php          # All route definitions
│   ├── Controllers/
│   │   ├── HomeController.php     # Home & shop pages
│   │   ├── ProductController.php  # Product detail
│   │   ├── CartController.php     # Shopping cart
│   │   ├── PaymentController.php  # Checkout & M-Pesa
│   │   ├── AuthController.php     # Login/Register/Logout
│   │   ├── DashboardController.php # Seller dashboard
│   │   ├── DropController.php     # Drop calendar
│   │   ├── RaffleController.php   # Raffle system
│   │   ├── VerifyController.php   # Authentication service
│   │   └── Api/SolescoreController.php  # Keyword-based shopping assistant API
│   ├── Models/
│   │   ├── UserModel.php
│   │   ├── ProductModel.php
│   │   ├── OrderModel.php
│   │   ├── DeliveryModel.php
│   │   ├── DropModel.php
│   │   └── TransactionModel.php
│   ├── Libraries/
│   │   ├── MpesaLib.php           # M-Pesa Daraja API
│   │   ├── AfricasTalkingLib.php  # SMS/WhatsApp
│   │   └── CurrencyConverter.php  # KES/USD conversion
│   ├── Database/
│   │   ├── Migrations/            # 8 migration files
│   │   └── Seeds/KicksCultureSeeder.php
│   └── Views/
│       ├── layouts/main.php       # Base layout
│       ├── home/index.php         # Homepage
│       ├── shop/index.php         # Shop with filters
│       ├── product/detail.php     # Product page
│       ├── cart/index.php         # Cart
│       ├── checkout/index.php     # M-Pesa checkout
│       ├── auth/login.php         # Login
│       ├── auth/register.php      # Registration
│       ├── dashboard/seller.php   # Seller dashboard
│       ├── drops/calendar.php     # Drop calendar
│       └── verify/index.php       # Authentication service
└── public/
    └── assets/
        ├── css/kicksculture.css   # Full dark-mode stylesheet
        ├── js/kicksculture.js     # Cart, filters, chatbot
        └── img/                   # SVG icons & placeholders
```

## Design System

- **Background**: #0d0d0d (dark)
- **Cards**: #1a1a1a
- **Accent Green**: #00ff87 (neon)
- **Accent Gold**: #c9a227
- **Display Font**: Bebas Neue (headings, nav, labels)
- **Body Font**: Barlow (paragraphs, descriptions)
- **Price Font**: Space Mono (all monetary values)

## Development checks

The Composer manifest defines `composer test` for PHPUnit. Review [tests/README.md](tests/README.md) for the bundled test setup. Hosted deployment and third-party integrations require separate verification.

## Contributing

Include reproduction steps, PHP/database versions, and the checks you ran. Use test-mode provider credentials when developing payment or messaging integrations.

## License

See [LICENSE](LICENSE).
