<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="product-detail">
  <!-- Gallery -->
  <div class="product-gallery">
    <div class="gallery-main">
      <img src="<?= base_url($product['image'] ?? 'assets/img/placeholder.jpg') ?>" alt="<?= esc($product['name']) ?>" id="mainImage" />
    </div>
    <div class="gallery-thumbs">
      <?php
      $images = json_decode($product['images'] ?? '[]', true);
      if (empty($images)) $images = [$product['image'] ?? 'assets/img/placeholder.jpg'];
      foreach ($images as $idx => $img):
      ?>
      <div class="gallery-thumb <?= $idx === 0 ? 'active' : '' ?>" onclick="changeImage(this, '<?= base_url($img) ?>')">
        <img src="<?= base_url($img) ?>" alt="View <?= $idx + 1 ?>" />
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Product Info -->
  <div class="product-info-section">
    <div class="product-detail-brand"><?= esc($product['brand'] ?? 'Nike') ?></div>
    <h1 class="product-detail-name"><?= esc($product['name']) ?></h1>
    <div class="product-detail-sku">SKU: <?= esc($product['sku'] ?? 'N/A') ?> &middot; <?= esc($product['colorway'] ?? '') ?></div>

    <?php if (!empty($product['verified'])): ?>
    <div style="margin-bottom:16px;">
      <span class="verified-badge" style="position:static;display:inline-block;">AUTH VERIFIED</span>
    </div>
    <?php endif; ?>

    <div class="product-detail-price" data-kes="<?= $product['price_kes'] ?>">KSh <?= number_format($product['price_kes']) ?></div>
    <div class="product-detail-usd">&asymp; $<?= number_format($product['price_usd'] ?? ($product['price_kes'] * 0.0077), 0) ?></div>

    <?php if (!empty($product['discount_pct']) && $product['discount_pct'] > 0): ?>
    <div style="margin-bottom:16px;">
      <span class="discount-badge" style="position:static;display:inline-block;"><?= $product['discount_pct'] ?>% OFF</span>
      <span style="text-decoration:line-through;color:var(--text-muted);font-family:var(--font-mono);font-size:14px;margin-left:8px;">
        KSh <?= number_format($product['price_kes'] / (1 - $product['discount_pct'] / 100)) ?>
      </span>
    </div>
    <?php endif; ?>

    <!-- Size Selection -->
    <div class="size-selection-title">SELECT SIZE (US)</div>
    <div class="detail-size-grid" id="sizeGrid">
      <?php
      $sizes = explode(',', $product['sizes_available'] ?? '7,7.5,8,8.5,9,9.5,10,10.5,11,11.5,12,13');
      foreach ($sizes as $s):
        $s = trim($s);
      ?>
      <button class="detail-size-btn" data-size="<?= $s ?>" onclick="selectSize(this)"><?= $s ?></button>
      <?php endforeach; ?>
    </div>

    <!-- Size Conversion Chart -->
    <div style="margin-bottom:20px;">
      <button class="reset-btn" onclick="document.getElementById('sizeChart').style.display = document.getElementById('sizeChart').style.display === 'none' ? 'block' : 'none'">
        Size Conversion Chart &darr;
      </button>
      <div id="sizeChart" style="display:none;margin-top:12px;">
        <table style="width:100%;font-size:11px;color:var(--text-muted);border-collapse:collapse;">
          <thead>
            <tr style="border-bottom:1px solid var(--border);">
              <th style="padding:6px;text-align:left;color:var(--accent-green);">US</th>
              <th style="padding:6px;text-align:left;color:var(--accent-green);">UK</th>
              <th style="padding:6px;text-align:left;color:var(--accent-green);">EU</th>
              <th style="padding:6px;text-align:left;color:var(--accent-green);">CM</th>
            </tr>
          </thead>
          <tbody>
            <tr><td style="padding:4px 6px;">7</td><td style="padding:4px 6px;">6</td><td style="padding:4px 6px;">40</td><td style="padding:4px 6px;">25</td></tr>
            <tr><td style="padding:4px 6px;">8</td><td style="padding:4px 6px;">7</td><td style="padding:4px 6px;">41</td><td style="padding:4px 6px;">26</td></tr>
            <tr><td style="padding:4px 6px;">9</td><td style="padding:4px 6px;">8</td><td style="padding:4px 6px;">42.5</td><td style="padding:4px 6px;">27</td></tr>
            <tr><td style="padding:4px 6px;">10</td><td style="padding:4px 6px;">9</td><td style="padding:4px 6px;">44</td><td style="padding:4px 6px;">28</td></tr>
            <tr><td style="padding:4px 6px;">11</td><td style="padding:4px 6px;">10</td><td style="padding:4px 6px;">45</td><td style="padding:4px 6px;">29</td></tr>
            <tr><td style="padding:4px 6px;">12</td><td style="padding:4px 6px;">11</td><td style="padding:4px 6px;">46</td><td style="padding:4px 6px;">30</td></tr>
            <tr><td style="padding:4px 6px;">13</td><td style="padding:4px 6px;">12</td><td style="padding:4px 6px;">47.5</td><td style="padding:4px 6px;">31</td></tr>
          </tbody>
        </table>
        <p style="font-size:10px;color:var(--text-faint);margin-top:6px;">Most sellers list in US sizing</p>
      </div>
    </div>

    <!-- Actions -->
    <div class="detail-actions">
      <button class="kck-btn-primary flex-grow-1" id="addToCartBtn" onclick="addProductToCart()">ADD TO CART</button>
      <button class="kck-btn-secondary" onclick="toggleWishlist(<?= $product['id'] ?>)" style="min-width:140px;">&#9825; WISHLIST</button>
    </div>

    <!-- Condition & Meta -->
    <div class="detail-meta">
      <div class="meta-item">
        <i class="fa fa-tag"></i>
        <span>Condition: <strong><?= esc(ucfirst(str_replace('_', ' ', $product['condition_rating'] ?? 'ds'))) ?></strong></span>
      </div>
      <div class="meta-item">
        <i class="fa fa-shield-check"></i>
        <span><?= !empty($product['verified']) ? 'Verified Authentic by KicksCultureKE' : 'Seller listed — request verification (KSh 500)' ?></span>
      </div>
      <div class="meta-item">
        <i class="fa fa-truck"></i>
        <span>Free delivery within Nairobi CBD &middot; Countrywide from KSh 200</span>
      </div>
      <div class="meta-item">
        <i class="fa fa-lock"></i>
        <span>Buyer Protection &middot; M-Pesa Escrow &middot; 48h dispute window</span>
      </div>
      <div class="meta-item">
        <i class="fa fa-eye"></i>
        <span><?= number_format($product['views'] ?? 0) ?> views</span>
      </div>
    </div>

    <!-- Seller Info -->
    <div class="seller-info">
      <div class="d-flex align-items-center gap-3 mb-3">
        <div class="seller-avatar">
          <img src="<?= base_url($seller['avatar'] ?? 'assets/img/default-avatar.jpg') ?>" alt="Seller" />
        </div>
        <div>
          <div class="seller-name"><?= esc($seller['username'] ?? 'Seller') ?></div>
          <span class="seller-badge badge-<?= $seller['seller_tier'] ?? 'fresh' ?>">
            <?= ucfirst($seller['seller_tier'] ?? 'Fresh') ?>
          </span>
        </div>
      </div>
      <div class="d-flex gap-2">
        <a href="<?= base_url('seller/' . ($seller['username'] ?? '')) ?>" class="kck-btn-secondary" style="font-size:12px;padding:8px 16px;flex:1;text-align:center;text-decoration:none;">View Profile</a>
        <button class="wishlist-btn" style="flex:1;font-size:12px;" onclick="alert('Message feature coming soon!')">Message Seller</button>
      </div>
    </div>

    <!-- Description -->
    <?php if (!empty($product['description'])): ?>
    <div style="margin-top:24px;padding-top:24px;border-top:1px solid var(--border);">
      <h3 style="font-family:var(--font-display);font-size:16px;letter-spacing:1px;margin-bottom:12px;">DESCRIPTION</h3>
      <p style="font-size:13px;color:var(--text-muted);line-height:1.7;"><?= nl2br(esc($product['description'])) ?></p>
    </div>
    <?php endif; ?>
  </div>
</div>

<script>
function changeImage(thumb, url) {
  document.getElementById('mainImage').src = url;
  document.querySelectorAll('.gallery-thumb').forEach(t => t.classList.remove('active'));
  thumb.classList.add('active');
}

function selectSize(btn) {
  document.querySelectorAll('.detail-size-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');
}

function addProductToCart() {
  const selectedSize = document.querySelector('.detail-size-btn.active');
  if (!selectedSize) {
    alert('Please select a size first');
    return;
  }
  Cart.add(
    <?= $product['id'] ?>,
    '<?= addslashes($product['name']) ?>',
    <?= $product['price_kes'] ?>,
    selectedSize.dataset.size,
    '<?= base_url($product['image'] ?? 'assets/img/placeholder.jpg') ?>'
  );
}
</script>

<?= $this->endSection() ?>
