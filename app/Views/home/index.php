<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<!-- Hero Section -->
<section class="kck-hero">
  <h1 class="hero-title">KENYA'S <span class="accent">#1</span> SNEAKER<br/>MARKETPLACE</h1>
  <p class="hero-subtitle">Buy & sell authentic kicks. M-Pesa accepted. Delivery countrywide.</p>
  <div class="hero-cta">
    <a href="<?= base_url('shop') ?>" class="kck-btn-primary" style="text-decoration:none;font-size:18px;padding:14px 36px;">SHOP NOW</a>
    <a href="<?= base_url('sell') ?>" class="kck-btn-secondary" style="text-decoration:none;font-size:18px;padding:14px 36px;">SELL YOUR KICKS</a>
  </div>
</section>

<!-- Featured Products -->
<section class="featured-section">
  <h2 class="section-heading">TRENDING NOW</h2>
  <div class="featured-grid">
    <?php
    $featured = !empty($featured) ? $featured : [
      ['id' => 1, 'name' => 'Air Jordan 4 Retro "Military Black"', 'brand' => 'Air Jordan', 'price_kes' => 24500, 'price_usd' => 189, 'image' => '', 'slug' => 'air-jordan-4-military-black', 'verified' => 1, 'discount' => 0, 'sizes_available' => '8,8.5,9,9.5,10,10.5,11,12'],
      ['id' => 2, 'name' => 'Nike Dunk Low "Panda"', 'brand' => 'Nike', 'price_kes' => 14500, 'price_usd' => 112, 'image' => '', 'slug' => 'nike-dunk-low-panda', 'verified' => 1, 'discount' => 10, 'sizes_available' => '7,8,9,10,11'],
      ['id' => 3, 'name' => 'Adidas Yeezy Boost 350 V2 "Zebra"', 'brand' => 'Adidas', 'price_kes' => 28000, 'price_usd' => 216, 'image' => '', 'slug' => 'yeezy-350-v2-zebra', 'verified' => 1, 'discount' => 0, 'sizes_available' => '8,9,10,11,12'],
      ['id' => 4, 'name' => 'New Balance 2002R "Protection Pack"', 'brand' => 'New Balance', 'price_kes' => 19500, 'price_usd' => 150, 'image' => '', 'slug' => 'nb-2002r-protection-pack', 'verified' => 0, 'discount' => 0, 'sizes_available' => '7.5,8,9,10,11'],
      ['id' => 5, 'name' => 'Air Jordan 1 Retro High OG "Chicago"', 'brand' => 'Air Jordan', 'price_kes' => 45000, 'price_usd' => 347, 'image' => '', 'slug' => 'aj1-chicago', 'verified' => 1, 'discount' => 0, 'sizes_available' => '8,9,10,11'],
      ['id' => 6, 'name' => 'Nike Air Max 1 "Safari"', 'brand' => 'Nike', 'price_kes' => 18000, 'price_usd' => 139, 'image' => '', 'slug' => 'am1-safari', 'verified' => 1, 'discount' => 15, 'sizes_available' => '8,8.5,9,9.5,10'],
      ['id' => 7, 'name' => 'Adidas Samba OG "Core Black"', 'brand' => 'Adidas', 'price_kes' => 15000, 'price_usd' => 116, 'image' => '', 'slug' => 'samba-og-black', 'verified' => 0, 'discount' => 0, 'sizes_available' => '7,8,9,10,11,12'],
      ['id' => 8, 'name' => 'ASICS Gel-Kayano 14 "Silver"', 'brand' => 'ASICS', 'price_kes' => 22000, 'price_usd' => 170, 'image' => '', 'slug' => 'gel-kayano-14-silver', 'verified' => 1, 'discount' => 0, 'sizes_available' => '8,9,10,11'],
    ];
    foreach ($featured as $p):
    ?>
    <div class="product-card" data-id="<?= $p['id'] ?>" data-price="<?= $p['price_kes'] ?>">
      <div class="card-inner">
        <div class="card-front">
          <div class="product-img-wrap">
            <?php if (!empty($p['discount'])): ?>
            <span class="discount-badge"><?= $p['discount'] ?>% OFF</span>
            <?php endif; ?>
            <?php if (!empty($p['verified'])): ?>
            <span class="verified-badge">AUTH</span>
            <?php endif; ?>
            <div style="width:100%;height:100%;display:flex;align-items:center;justify-content:center;font-family:var(--font-display);font-size:18px;color:var(--text-faint);text-align:center;padding:20px;">
              <?= strtoupper($p['brand']) ?>
            </div>
          </div>
          <div class="card-info">
            <div class="product-name"><?= esc($p['name']) ?></div>
            <div class="product-price">
              KSh <?= number_format($p['price_kes']) ?>
              <span class="usd-price">&asymp; $<?= number_format($p['price_usd']) ?></span>
            </div>
          </div>
        </div>
        <div class="card-back">
          <div class="product-name-back"><?= esc($p['name']) ?></div>
          <div class="price-back">KSh <?= number_format($p['price_kes']) ?></div>
          <div class="quick-sizes">
            <?php foreach (explode(',', $p['sizes_available']) as $s): ?>
            <button class="quick-size" data-size="<?= trim($s) ?>"><?= trim($s) ?></button>
            <?php endforeach; ?>
          </div>
          <button class="quick-buy-btn" onclick="quickAddToCart(<?= $p['id'] ?>)">+ ADD TO CART</button>
          <button class="wishlist-btn" onclick="toggleWishlist(<?= $p['id'] ?>)">&#9825; SAVE TO WISHLIST</button>
          <a href="<?= base_url('product/' . $p['slug']) ?>" class="reset-btn" style="font-size:11px">View Full Details &rarr;</a>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <div style="text-align:center;margin-top:32px;">
    <a href="<?= base_url('shop') ?>" class="kck-btn-secondary" style="text-decoration:none;">VIEW ALL SNEAKERS &rarr;</a>
  </div>
</section>

<!-- Categories Strip -->
<section style="padding:32px 24px;background:var(--bg-secondary);border-top:1px solid var(--border);border-bottom:1px solid var(--border);">
  <div style="display:flex;gap:16px;overflow-x:auto;padding-bottom:8px;">
    <?php
    $categories = [
      ['name' => 'Air Jordan', 'slug' => 'air-jordan', 'count' => 245],
      ['name' => 'Nike', 'slug' => 'nike', 'count' => 312],
      ['name' => 'Adidas', 'slug' => 'adidas', 'count' => 189],
      ['name' => 'New Balance', 'slug' => 'new-balance', 'count' => 87],
      ['name' => 'ASICS', 'slug' => 'asics', 'count' => 45],
      ['name' => 'Converse', 'slug' => 'converse', 'count' => 63],
      ['name' => 'Puma', 'slug' => 'puma', 'count' => 34],
      ['name' => 'Yeezy', 'slug' => 'yeezy', 'count' => 78],
      ['name' => 'Safari Kenya', 'slug' => 'safari-kenya', 'count' => 12],
    ];
    foreach ($categories as $cat):
    ?>
    <a href="<?= base_url('category/' . $cat['slug']) ?>" style="flex-shrink:0;background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:20px 28px;text-align:center;text-decoration:none;transition:all 0.2s ease;min-width:140px;">
      <div style="font-family:var(--font-display);font-size:16px;color:var(--text-primary);letter-spacing:1px;"><?= $cat['name'] ?></div>
      <div style="font-family:var(--font-mono);font-size:11px;color:var(--accent-green);margin-top:4px;"><?= $cat['count'] ?> pairs</div>
    </a>
    <?php endforeach; ?>
  </div>
</section>

<!-- Why KicksCultureKE -->
<section style="padding:48px 24px;">
  <h2 class="section-heading" style="text-align:center;display:block;">WHY KICKSCULTUREKE?</h2>
  <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:24px;max-width:1000px;margin:0 auto;">
    <?php
    $features = [
      ['icon' => 'fa-shield-check', 'title' => '100% AUTHENTIC', 'desc' => 'Every pair verified by our expert team. Buy with confidence.'],
      ['icon' => 'fa-mobile-alt', 'title' => 'M-PESA CHECKOUT', 'desc' => 'Pay instantly with M-Pesa STK Push. No card needed.'],
      ['icon' => 'fa-truck', 'title' => 'COUNTRYWIDE DELIVERY', 'desc' => 'Free in Nairobi CBD. All 47 counties via G4S & Sendy.'],
      ['icon' => 'fa-lock', 'title' => 'BUYER PROTECTION', 'desc' => 'Escrow payments. 48h dispute window. Free returns on fakes.'],
    ];
    foreach ($features as $f):
    ?>
    <div style="text-align:center;padding:24px;">
      <i class="fa <?= $f['icon'] ?>" style="font-size:32px;color:var(--accent-green);margin-bottom:16px;"></i>
      <h3 style="font-family:var(--font-display);font-size:16px;margin-bottom:8px;"><?= $f['title'] ?></h3>
      <p style="font-size:12px;color:var(--text-muted);line-height:1.6;"><?= $f['desc'] ?></p>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<!-- Upcoming Drops Preview -->
<section style="padding:48px 24px;background:var(--bg-secondary);border-top:1px solid var(--border);">
  <div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="section-heading" style="margin-bottom:0;">UPCOMING DROPS</h2>
    <a href="<?= base_url('drops') ?>" class="kck-btn-secondary" style="text-decoration:none;font-size:12px;padding:8px 16px;">VIEW ALL &rarr;</a>
  </div>
  <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:20px;">
    <?php
    $upcomingDrops = [
      ['name' => 'Air Jordan 4 "Military Black"', 'brand' => 'Air Jordan', 'date' => date('M d', strtotime('+3 days')), 'price' => 24500, 'hype' => 'HOT'],
      ['name' => 'Nike Dunk Low "Panda" 2025', 'brand' => 'Nike', 'date' => date('M d', strtotime('+5 days')), 'price' => 14500, 'hype' => 'COOL'],
      ['name' => 'AJ1 Retro High OG "Chicago"', 'brand' => 'Air Jordan', 'date' => date('M d', strtotime('+10 days')), 'price' => 22000, 'hype' => 'GRAIL'],
    ];
    foreach ($upcomingDrops as $d):
    ?>
    <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:20px;display:flex;justify-content:space-between;align-items:center;">
      <div>
        <div style="font-size:10px;color:var(--accent-green);font-weight:700;letter-spacing:0.1em;"><?= $d['brand'] ?></div>
        <div style="font-family:var(--font-display);font-size:16px;margin:4px 0;"><?= $d['name'] ?></div>
        <div style="font-family:var(--font-mono);font-size:12px;color:var(--text-muted);"><?= $d['date'] ?> &middot; KSh <?= number_format($d['price']) ?></div>
      </div>
      <span class="hype-badge hype-<?= strtolower($d['hype']) ?>"><?= $d['hype'] ?></span>
    </div>
    <?php endforeach; ?>
  </div>
</section>

<?= $this->endSection() ?>
