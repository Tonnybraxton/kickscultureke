<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="shop-layout">

  <!-- SIDEBAR FILTERS -->
  <aside class="kck-sidebar" id="kckSidebar">
    <div class="sidebar-header">
      <span class="sidebar-title">FILTERS <span class="filter-count" id="filterCount">0</span></span>
      <button class="reset-btn" onclick="resetFilters()">Reset</button>
    </div>

    <!-- Sort (mobile in sidebar, desktop in sort-bar) -->
    <div class="filter-section d-lg-none">
      <div class="filter-section-title">SORT BY</div>
      <?php foreach(['Top Sellers','New Arrivals','Price: Low to High','Price: High to Low','Upcoming Drops'] as $sort): ?>
      <label class="filter-checkbox">
        <input type="radio" name="sort" value="<?= strtolower(str_replace([' ',':'],['_',''],$sort)) ?>">
        <span class="custom-check" style="border-radius:50%"></span>
        <span class="filter-label"><?= $sort ?></span>
      </label>
      <?php endforeach; ?>
    </div>

    <!-- Brands -->
    <div class="filter-section">
      <div class="filter-section-title">
        BRANDS
        <span class="clear-link" onclick="clearFilter('brand')">Clear</span>
      </div>
      <?php
      $brands = ['ADIDAS','AIR JORDAN','ALEXANDER MCQUEEN','ASICS','BALENCIAGA','BAPE','CONVERSE','DIOR','GUCCI','NEW BALANCE','NIKE','PUMA','REEBOK','SAFARI KENYA','SAUCONY','TIMBERLAND','UNDER ARMOUR','VANS'];
      foreach($brands as $brand): ?>
      <label class="filter-checkbox">
        <input type="checkbox" name="brand[]" value="<?= strtolower(str_replace(' ','-',$brand)) ?>" class="filter-input" data-group="brand">
        <span class="custom-check"></span>
        <span class="filter-label"><?= $brand ?></span>
      </label>
      <?php endforeach; ?>
    </div>

    <!-- Size -->
    <div class="filter-section">
      <div class="filter-section-title">
        SIZE (US)
        <span class="clear-link" onclick="clearFilter('size')">Clear</span>
      </div>
      <div class="size-grid">
        <?php
        $sizes = ['4','4.5','5','5.5','6','6.5','7','7.5','8','8.5','9','9.5','10','10.5','11','11.5','12','12.5','13','14'];
        foreach($sizes as $size): ?>
        <button class="size-btn" data-size="<?= $size ?>" onclick="toggleSize(this)"><?= $size ?></button>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Gender -->
    <div class="filter-section">
      <div class="filter-section-title">
        GENDER / AGE
        <span class="clear-link" onclick="clearFilter('gender')">Clear</span>
      </div>
      <?php foreach(['MEN','WOMEN','YOUTH','UNISEX'] as $g): ?>
      <label class="filter-checkbox">
        <input type="checkbox" name="gender[]" value="<?= strtolower($g) ?>" class="filter-input" data-group="gender">
        <span class="custom-check"></span>
        <span class="filter-label"><?= $g ?></span>
      </label>
      <?php endforeach; ?>
    </div>

    <!-- Delivery County -->
    <div class="filter-section">
      <div class="filter-section-title">
        DELIVER TO
        <span class="clear-link" onclick="clearFilter('county')">Clear</span>
      </div>
      <?php
      $counties = ['Nairobi','Mombasa','Kisumu','Nakuru','Eldoret','Thika','Nyeri','Machakos','Meru','All Counties'];
      foreach($counties as $county): ?>
      <label class="filter-checkbox">
        <input type="checkbox" name="county[]" value="<?= strtolower($county) ?>" class="filter-input" data-group="county">
        <span class="custom-check"></span>
        <span class="filter-label"><?= $county ?></span>
      </label>
      <?php endforeach; ?>
    </div>

    <!-- Price Range -->
    <div class="filter-section">
      <div class="filter-section-title">PRICE RANGE (KSh)</div>
      <div class="d-flex gap-2 mb-2">
        <input type="number" id="priceMin" placeholder="Min" class="footer-input" style="width:50%" min="0">
        <input type="number" id="priceMax" placeholder="Max" class="footer-input" style="width:50%" max="500000">
      </div>
      <input type="range" id="priceSlider" min="0" max="150000" step="500" value="150000" class="w-100" style="accent-color:var(--accent-green)">
    </div>

    <!-- Condition -->
    <div class="filter-section">
      <div class="filter-section-title">CONDITION</div>
      <?php foreach(['Brand New (DS)','Near New (VNDS)','Used - Good','Grail / Vintage'] as $cond): ?>
      <label class="filter-checkbox">
        <input type="checkbox" name="condition[]" value="<?= strtolower(str_replace([' ','/','-','(',')',' '],['_','_','_','','','_'],$cond)) ?>" class="filter-input" data-group="condition">
        <span class="custom-check"></span>
        <span class="filter-label"><?= $cond ?></span>
      </label>
      <?php endforeach; ?>
    </div>

    <!-- Apply Filters (mobile) -->
    <div class="d-lg-none px-4 pb-4 pt-2 d-flex gap-2">
      <button class="kck-btn-primary flex-grow-1" onclick="applyFilters()">APPLY</button>
      <button class="wishlist-btn" style="width:auto;padding:8px 16px" onclick="resetFilters()">RESET</button>
    </div>
  </aside>

  <!-- MAIN CONTENT -->
  <div class="product-grid-wrap">

    <!-- Mobile filter toggle -->
    <button class="mobile-filter-toggle" onclick="toggleSidebar()">
      <span>FILTERS (<span id="filterCountMobile">0</span>)</span>
      <span id="filterToggleArrow">&#9660;</span>
    </button>

    <!-- Sort bar (desktop) -->
    <div class="sort-bar d-none d-lg-flex">
      <span class="sort-label">SORT BY:</span>
      <button class="sort-option active" data-sort="top_sellers">Top Sellers</button>
      <button class="sort-option" data-sort="new_arrivals">New Arrivals</button>
      <button class="sort-option" data-sort="upcoming">Upcoming Drops</button>
      <button class="sort-option" data-sort="price_asc">Price (Low to High)</button>
      <button class="sort-option" data-sort="price_desc">Price (High to Low)</button>
      <span class="results-count"><?= count($products ?? []) ?> pairs found</span>
    </div>

    <!-- Product Grid -->
    <div class="product-grid" id="productGrid">
      <?php if(!empty($products)): ?>
      <?php foreach($products as $p): ?>
      <div class="product-card" data-id="<?= $p['id'] ?>" data-price="<?= $p['price_kes'] ?>">
        <div class="card-inner">

          <!-- FRONT -->
          <div class="card-front">
            <div class="product-img-wrap">
              <?php if(!empty($p['discount'])): ?>
              <span class="discount-badge"><?= $p['discount'] ?>% OFF</span>
              <?php endif; ?>
              <?php if(!empty($p['verified']) && $p['verified']): ?>
              <span class="verified-badge">AUTH</span>
              <?php endif; ?>
              <img src="<?= base_url($p['image'] ?? 'assets/img/placeholder.jpg') ?>" alt="<?= esc($p['name']) ?>" class="product-img" loading="lazy" />
            </div>
            <div class="card-info">
              <div class="product-name"><?= esc($p['name']) ?></div>
              <div class="product-price">
                KSh <?= number_format($p['price_kes']) ?>
                <span class="usd-price">&asymp; $<?= number_format($p['price_usd'] ?? 0, 0) ?></span>
              </div>
            </div>
          </div>

          <!-- BACK (quick buy) -->
          <div class="card-back">
            <div class="product-name-back"><?= esc($p['name']) ?></div>
            <div class="price-back">KSh <?= number_format($p['price_kes']) ?></div>
            <div class="quick-sizes">
              <?php foreach(explode(',', $p['sizes_available'] ?? '8,9,10,11') as $s): ?>
              <button class="quick-size" data-size="<?= trim($s) ?>"><?= trim($s) ?></button>
              <?php endforeach; ?>
            </div>
            <button class="quick-buy-btn" onclick="quickAddToCart(<?= $p['id'] ?>)">
              + ADD TO CART
            </button>
            <button class="wishlist-btn" onclick="toggleWishlist(<?= $p['id'] ?>)">
              &#9825; SAVE TO WISHLIST
            </button>
            <a href="<?= base_url('product/'.($p['slug'] ?? $p['id'])) ?>" class="reset-btn" style="font-size:11px">View Full Details &rarr;</a>
          </div>

        </div>
      </div>
      <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <!-- Pagination -->
    <div class="kck-pagination">
      <?php for($pg = 1; $pg <= ($totalPages ?? 1); $pg++): ?>
      <a href="?page=<?= $pg ?>" class="page-btn <?= ($currentPage ?? 1) == $pg ? 'active' : '' ?>"><?= $pg ?></a>
      <?php endfor; ?>
    </div>

  </div>
</div>

<?= $this->endSection() ?>
