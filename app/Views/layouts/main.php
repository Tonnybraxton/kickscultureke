<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <meta name="description" content="Kenya's #1 Sneaker Marketplace. Buy & Sell Authentic Kicks. M-Pesa Accepted." />
  <meta name="keywords" content="sneakers kenya, jordan nairobi, nike kenya, buy sneakers kenya, kickscultureke, mpesa sneakers" />
  <title><?= $title ?? 'KicksCultureKE | Buy &amp; Sell Sneakers in Kenya' ?></title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=Barlow:wght@300;400;500;600;700&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link rel="stylesheet" href="<?= base_url('assets/css/kicksculture.css') ?>" />
</head>
<body>

<!-- ANNOUNCEMENT BAR -->
<div class="announcement-bar">
  <div class="announcement-track">
    <span>🛵 FREE Delivery within Nairobi CBD</span>
    <span class="sep">|</span>
    <span>🇰🇪 Countrywide Delivery via G4S & Wells Fargo Courier</span>
    <span class="sep">|</span>
    <span>📱 Pay with M-Pesa · Card · Bank Transfer</span>
    <span class="sep">|</span>
    <span>✅ 100% Authenticity Guaranteed — Every pair verified</span>
    <span class="sep">|</span>
    <span>🔥 New Drops Every Friday — Check the Drop Calendar</span>
    <span class="sep">|</span>
    <span>🛵 FREE Delivery within Nairobi CBD</span>
    <span class="sep">|</span>
    <span>🇰🇪 Countrywide Delivery via G4S & Wells Fargo Courier</span>
    <span class="sep">|</span>
    <span>📱 Pay with M-Pesa · Card · Bank Transfer</span>
    <span class="sep">|</span>
    <span>✅ 100% Authenticity Guaranteed — Every pair verified</span>
    <span class="sep">|</span>
    <span>🔥 New Drops Every Friday — Check the Drop Calendar</span>
  </div>
</div>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg kck-navbar sticky-top">
  <div class="container-fluid px-4">

    <!-- Logo -->
    <a class="navbar-brand kck-logo" href="<?= base_url('/') ?>">
      KICKS<span class="logo-accent">CULTURE</span><span class="logo-ke">KE</span>
    </a>

    <!-- Mobile: Cart + Hamburger -->
    <div class="d-flex d-lg-none align-items-center gap-3">
      <a href="<?= base_url('cart') ?>" class="nav-icon-btn">
        <i class="fa fa-shopping-bag"></i>
        <span class="cart-badge" id="cartCount">0</span>
      </a>
      <button class="navbar-toggler kck-toggler" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileMenu">
        <span class="toggler-line"></span>
        <span class="toggler-line"></span>
        <span class="toggler-line"></span>
      </button>
    </div>

    <!-- Desktop Nav -->
    <div class="collapse navbar-collapse" id="navbarMain">
      <ul class="navbar-nav me-auto gap-1">
        <li class="nav-item dropdown">
          <a class="nav-link kck-nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">Shop</a>
          <ul class="dropdown-menu kck-mega-menu">
            <li class="mega-col">
              <span class="mega-heading">Air Jordan</span>
              <?php for($i = 1; $i <= 14; $i++): ?>
              <a class="dropdown-item" href="<?= base_url("category/air-jordan-{$i}") ?>">Air Jordan <?= $i ?></a>
              <?php endfor; ?>
            </li>
            <li class="mega-col">
              <span class="mega-heading">Nike</span>
              <a class="dropdown-item" href="<?= base_url('category/nike-basketball') ?>">Nike Basketball</a>
              <a class="dropdown-item" href="<?= base_url('category/nike-sb') ?>">Nike SB</a>
              <a class="dropdown-item" href="<?= base_url('category/nike-running') ?>">Nike Running</a>
              <a class="dropdown-item" href="<?= base_url('category/air-max') ?>">Air Max</a>
              <a class="dropdown-item" href="<?= base_url('category/nike-foamposite') ?>">Foamposite</a>
              <span class="mega-heading mt-3">Adidas</span>
              <a class="dropdown-item" href="<?= base_url('category/adidas-samba') ?>">Samba</a>
              <a class="dropdown-item" href="<?= base_url('category/yeezy') ?>">Yeezy</a>
              <a class="dropdown-item" href="<?= base_url('category/ultraboost') ?>">Ultraboost</a>
            </li>
            <li class="mega-col">
              <span class="mega-heading">Other Brands</span>
              <a class="dropdown-item" href="<?= base_url('category/new-balance') ?>">New Balance</a>
              <a class="dropdown-item" href="<?= base_url('category/asics') ?>">ASICS</a>
              <a class="dropdown-item" href="<?= base_url('category/converse') ?>">Converse</a>
              <a class="dropdown-item" href="<?= base_url('category/vans') ?>">Vans</a>
              <a class="dropdown-item" href="<?= base_url('category/puma') ?>">Puma</a>
              <a class="dropdown-item" href="<?= base_url('category/reebok') ?>">Reebok</a>
              <span class="mega-heading mt-3">🇰🇪 Local</span>
              <a class="dropdown-item" href="<?= base_url('category/safari-kenya') ?>">Safari Kenya</a>
              <a class="dropdown-item" href="<?= base_url('category/bata') ?>">Bata</a>
            </li>
            <li class="mega-col">
              <span class="mega-heading">Collections</span>
              <a class="dropdown-item" href="<?= base_url('drops') ?>">🔥 Drop Calendar</a>
              <a class="dropdown-item" href="<?= base_url('raffles') ?>">🎟 Raffle Entries</a>
              <a class="dropdown-item" href="<?= base_url('verified') ?>">✅ Verified Only</a>
              <a class="dropdown-item" href="<?= base_url('deals') ?>">💰 Under KSh 5,000</a>
              <a class="dropdown-item" href="<?= base_url('grails') ?>">💎 Grail Room</a>
            </li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link kck-nav-link" href="<?= base_url('drops') ?>">Drop Calendar</a>
        </li>
        <li class="nav-item">
          <a class="nav-link kck-nav-link" href="<?= base_url('sell') ?>">Sell</a>
        </li>
        <li class="nav-item">
          <a class="nav-link kck-nav-link" href="<?= base_url('verify') ?>">Verify</a>
        </li>
        <li class="nav-item">
          <a class="nav-link kck-nav-link" href="<?= base_url('blog') ?>">Culture</a>
        </li>
      </ul>

      <!-- Search Bar -->
      <form class="kck-search-form me-3" action="<?= base_url('search') ?>" method="GET">
        <div class="search-wrap">
          <input type="text" name="q" placeholder="Search kicks... e.g. Jordan 4, Yeezy, AM 1" class="kck-search-input" autocomplete="off" />
          <button type="submit" class="search-btn"><i class="fa fa-search"></i></button>
        </div>
      </form>

      <!-- Auth + Cart -->
      <div class="d-flex align-items-center gap-3">
        <?php if(session()->get('user_id')): ?>
          <a href="<?= base_url('dashboard') ?>" class="nav-icon-btn"><i class="fa fa-user"></i></a>
          <a href="<?= base_url('dashboard/listings') ?>" class="kck-btn-sell">+ SELL</a>
        <?php else: ?>
          <a href="<?= base_url('auth/login') ?>" class="nav-link kck-nav-link">Login</a>
          <a href="<?= base_url('auth/register') ?>" class="kck-btn-sell">JOIN FREE</a>
        <?php endif; ?>
        <a href="<?= base_url('cart') ?>" class="nav-icon-btn position-relative">
          <i class="fa fa-shopping-bag"></i>
          <span class="cart-badge" id="cartCountDesktop">0</span>
        </a>
        <!-- Currency Toggle: KSh / USD -->
        <div class="currency-toggle">
          <button class="currency-btn active" data-currency="KES">KSh</button>
          <button class="currency-btn" data-currency="USD">$</button>
        </div>
      </div>
    </div>
  </div>
</nav>

<!-- Mobile Offcanvas Menu -->
<div class="offcanvas offcanvas-end kck-offcanvas" tabindex="-1" id="mobileMenu">
  <div class="offcanvas-header">
    <span class="kck-logo">KICKS<span class="logo-accent">CULTURE</span><span class="logo-ke">KE</span></span>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
  </div>
  <div class="offcanvas-body">
    <ul class="list-unstyled mobile-nav-links">
      <li><a href="<?= base_url('/') ?>">Shop All</a></li>
      <li><a href="<?= base_url('drops') ?>">Drop Calendar</a></li>
      <li><a href="<?= base_url('sell') ?>">Sell</a></li>
      <li><a href="<?= base_url('verify') ?>">Verify</a></li>
      <li><a href="<?= base_url('blog') ?>">Culture</a></li>
      <li><a href="<?= base_url('raffles') ?>">Raffles</a></li>
      <li><a href="<?= base_url('deals') ?>">Under KSh 5,000</a></li>
      <?php if(session()->get('user_id')): ?>
        <li><a href="<?= base_url('dashboard') ?>">My Dashboard</a></li>
        <li><a href="<?= base_url('auth/logout') ?>">Logout</a></li>
      <?php else: ?>
        <li><a href="<?= base_url('auth/login') ?>">Login</a></li>
        <li><a href="<?= base_url('auth/register') ?>" class="kck-btn-primary d-block text-center mt-3">JOIN FREE</a></li>
      <?php endif; ?>
    </ul>
  </div>
</div>

<!-- Main content slot -->
<main id="kck-main">
  <?= $this->renderSection('content') ?>
</main>

<!-- FOOTER -->
<footer class="kck-footer">
  <div class="container-fluid px-4">
    <div class="row footer-top">
      <div class="col-lg-3 col-md-6">
        <div class="kck-logo footer-logo mb-3">KICKS<span class="logo-accent">CULTURE</span><span class="logo-ke">KE</span></div>
        <p class="footer-tagline">Kenya's #1 Authentic Sneaker Marketplace.<br/>Kulipa na M-Pesa. Kupata Haraka.</p>
        <div class="social-links mt-3">
          <a href="#" class="social-btn"><i class="fab fa-instagram"></i></a>
          <a href="#" class="social-btn"><i class="fab fa-tiktok"></i></a>
          <a href="#" class="social-btn"><i class="fab fa-twitter"></i></a>
          <a href="#" class="social-btn"><i class="fab fa-whatsapp"></i></a>
        </div>
      </div>
      <div class="col-lg-2 col-md-6">
        <h6 class="footer-heading">Marketplace</h6>
        <ul class="footer-links">
          <li><a href="<?= base_url('about') ?>">About Us</a></li>
          <li><a href="<?= base_url('faq') ?>">FAQ</a></li>
          <li><a href="<?= base_url('sell') ?>">Sell Sneakers</a></li>
          <li><a href="<?= base_url('verify') ?>">Authentication</a></li>
          <li><a href="<?= base_url('buyer-protection') ?>">Buyer Protection</a></li>
          <li><a href="<?= base_url('reviews') ?>">Reviews</a></li>
        </ul>
      </div>
      <div class="col-lg-2 col-md-6">
        <h6 class="footer-heading">Top Brands</h6>
        <ul class="footer-links">
          <li><a href="<?= base_url('category/air-jordan') ?>">Air Jordan</a></li>
          <li><a href="<?= base_url('category/nike') ?>">Nike</a></li>
          <li><a href="<?= base_url('category/adidas') ?>">Adidas</a></li>
          <li><a href="<?= base_url('category/new-balance') ?>">New Balance</a></li>
          <li><a href="<?= base_url('category/asics') ?>">ASICS</a></li>
          <li><a href="<?= base_url('category/safari-kenya') ?>">Safari Kenya 🇰🇪</a></li>
        </ul>
      </div>
      <div class="col-lg-2 col-md-6">
        <h6 class="footer-heading">Legal</h6>
        <ul class="footer-links">
          <li><a href="<?= base_url('terms') ?>">Terms of Use</a></li>
          <li><a href="<?= base_url('privacy') ?>">Privacy Policy</a></li>
          <li><a href="<?= base_url('contact') ?>">Contact Us</a></li>
          <li><a href="<?= base_url('shipping') ?>">Shipping Policy</a></li>
        </ul>
      </div>
      <div class="col-lg-3 col-md-6">
        <h6 class="footer-heading">Stay in the Loop</h6>
        <p class="footer-desc">Get drop alerts, exclusive deals & resell insights direct to your inbox or WhatsApp.</p>
        <form class="footer-subscribe" action="<?= base_url('subscribe') ?>" method="POST">
          <?= csrf_field() ?>
          <input type="email" name="email" placeholder="your@email.com" class="footer-input" />
          <button type="submit" class="kck-btn-primary w-100 mt-2">NOTIFY ME</button>
        </form>
        <div class="payment-icons mt-3">
          <img src="<?= base_url('assets/img/mpesa.svg') ?>" alt="M-Pesa" height="28" />
          <img src="<?= base_url('assets/img/visa.svg') ?>" alt="Visa" height="28" />
          <img src="<?= base_url('assets/img/mastercard.svg') ?>" alt="Mastercard" height="28" />
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; <?= date('Y') ?> KicksCultureKE. All rights reserved.</span>
      <span class="footer-made">Made with 🔥 in Nairobi, Kenya</span>
    </div>
  </div>
</footer>

<!-- Sole Score Chatbot FAB -->
<div class="solescore-fab" id="solescoreFab" title="Ask Sole Score AI">
  <span class="fab-label">SOLE<br/>SCORE</span>
  <div class="fab-pulse"></div>
</div>

<!-- Sole Score Chat Modal -->
<div class="solescore-modal" id="solescoreModal">
  <div class="solescore-header">
    <span>Sole Score AI 🤖</span>
    <button class="solescore-close" id="solescoreClose">✕</button>
  </div>
  <div class="solescore-messages" id="solescoreMessages">
    <div class="bot-msg">Sema! 👋 I'm Sole Score. Ask me anything — resell prices, authentication tips, best deals in Kenya.</div>
  </div>
  <form class="solescore-form" id="solescoreForm">
    <input type="text" id="solescoreInput" placeholder="e.g. Jordan 4 price in Kenya..." />
    <button type="submit"><i class="fa fa-paper-plane"></i></button>
  </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= base_url('assets/js/kicksculture.js') ?>"></script>
</body>
</html>
