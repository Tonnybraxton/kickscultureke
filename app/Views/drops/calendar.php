<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div style="padding:32px 24px;">
  <div style="text-align:center;margin-bottom:40px;">
    <h1 class="section-heading" style="display:inline-block;">DROP CALENDAR</h1>
    <p style="color:var(--text-muted);font-size:14px;margin-top:8px;">Upcoming sneaker releases in Kenya. All times in EAT (UTC+3).</p>
  </div>

  <!-- Filter Tabs -->
  <div class="sort-bar" style="justify-content:center;border:none;background:transparent;margin-bottom:24px;">
    <button class="sort-option active" onclick="filterDrops('all', this)">All Drops</button>
    <button class="sort-option" onclick="filterDrops('nike', this)">Nike</button>
    <button class="sort-option" onclick="filterDrops('jordan', this)">Jordan</button>
    <button class="sort-option" onclick="filterDrops('adidas', this)">Adidas</button>
    <button class="sort-option" onclick="filterDrops('new-balance', this)">New Balance</button>
    <button class="sort-option" onclick="filterDrops('raffle', this)">Raffle Only</button>
  </div>

  <div class="drops-grid" id="dropsGrid">
    <?php if (!empty($drops)): ?>
    <?php foreach ($drops as $drop): ?>
    <div class="drop-card" data-brand="<?= strtolower($drop['brand'] ?? '') ?>" data-raffle="<?= $drop['raffle_eligible'] ?? 0 ?>">
      <div class="drop-img">
        <img src="<?= base_url($drop['image'] ?? 'assets/img/placeholder.jpg') ?>" alt="<?= esc($drop['name']) ?>" loading="lazy" />
      </div>
      <div class="drop-info">
        <div class="drop-brand"><?= esc($drop['brand'] ?? 'Nike') ?></div>
        <div class="drop-name"><?= esc($drop['name']) ?></div>
        <div class="drop-date">
          <i class="fa fa-calendar"></i>
          <?= date('M d, Y \a\t h:i A', strtotime($drop['release_date'])) ?> EAT
        </div>
        <div class="drop-price">
          Retail: KSh <?= number_format($drop['retail_price_kes'] ?? 0) ?>
          <?php if (!empty($drop['resell_estimate_kes'])): ?>
          <span style="font-size:11px;color:var(--text-muted);display:block;">Est. Resell: KSh <?= number_format($drop['resell_estimate_kes']) ?></span>
          <?php endif; ?>
        </div>
        <div class="d-flex align-items-center gap-2 mb-2">
          <?php
          $hypeMap = [
            'cool' => ['class' => 'hype-cool', 'emoji' => ''],
            'hot' => ['class' => 'hype-hot', 'emoji' => ''],
            'electric' => ['class' => 'hype-electric', 'emoji' => ''],
            'grail' => ['class' => 'hype-grail', 'emoji' => ''],
          ];
          $hype = $hypeMap[$drop['hype_level'] ?? 'hot'] ?? $hypeMap['hot'];
          ?>
          <span class="hype-badge <?= $hype['class'] ?>"><?= strtoupper($drop['hype_level'] ?? 'HOT') ?></span>
          <?php if (!empty($drop['raffle_eligible'])): ?>
          <span class="hype-badge" style="background:var(--accent-gold);color:#000;">RAFFLE</span>
          <?php endif; ?>
        </div>
        <div class="drop-countdown" data-release="<?= $drop['release_date'] ?>">
          Loading countdown...
        </div>
        <div class="d-flex gap-2 mt-3">
          <button class="kck-btn-primary flex-grow-1" style="font-size:12px;padding:8px 12px;" onclick="alert('Notification set! We\'ll SMS/WhatsApp you 24h before this drop.')">
            NOTIFY ME
          </button>
          <?php if (!empty($drop['raffle_eligible'])): ?>
          <a href="<?= base_url('raffles/enter/' . ($drop['id'] ?? '')) ?>" class="kck-btn-secondary" style="font-size:12px;padding:8px 12px;text-decoration:none;">ENTER RAFFLE</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
    <?php else: ?>
    <!-- Sample drops when no DB data -->
    <?php
    $sampleDrops = [
      ['name' => 'Air Jordan 4 Retro "Military Black"', 'brand' => 'Air Jordan', 'release_date' => date('Y-m-d H:i:s', strtotime('+3 days')), 'retail_price_kes' => 24500, 'resell_estimate_kes' => 35000, 'hype_level' => 'hot', 'raffle_eligible' => 1],
      ['name' => 'Nike Dunk Low "Panda" 2025', 'brand' => 'Nike', 'release_date' => date('Y-m-d H:i:s', strtotime('+5 days')), 'retail_price_kes' => 14500, 'resell_estimate_kes' => 18000, 'hype_level' => 'cool', 'raffle_eligible' => 0],
      ['name' => 'Adidas Samba OG "Core Black"', 'brand' => 'Adidas', 'release_date' => date('Y-m-d H:i:s', strtotime('+7 days')), 'retail_price_kes' => 15000, 'resell_estimate_kes' => 20000, 'hype_level' => 'hot', 'raffle_eligible' => 0],
      ['name' => 'Air Jordan 1 Retro High OG "Chicago"', 'brand' => 'Air Jordan', 'release_date' => date('Y-m-d H:i:s', strtotime('+10 days')), 'retail_price_kes' => 22000, 'resell_estimate_kes' => 55000, 'hype_level' => 'grail', 'raffle_eligible' => 1],
      ['name' => 'New Balance 2002R "Protection Pack"', 'brand' => 'New Balance', 'release_date' => date('Y-m-d H:i:s', strtotime('+12 days')), 'retail_price_kes' => 19500, 'resell_estimate_kes' => 25000, 'hype_level' => 'electric', 'raffle_eligible' => 1],
      ['name' => 'Nike Air Max 1 "Safari"', 'brand' => 'Nike', 'release_date' => date('Y-m-d H:i:s', strtotime('+15 days')), 'retail_price_kes' => 18000, 'resell_estimate_kes' => 28000, 'hype_level' => 'electric', 'raffle_eligible' => 0],
    ];
    foreach ($sampleDrops as $drop):
      $hypeMap = [
        'cool' => 'hype-cool', 'hot' => 'hype-hot',
        'electric' => 'hype-electric', 'grail' => 'hype-grail',
      ];
    ?>
    <div class="drop-card" data-brand="<?= strtolower($drop['brand']) ?>" data-raffle="<?= $drop['raffle_eligible'] ?>">
      <div class="drop-img" style="display:flex;align-items:center;justify-content:center;font-family:var(--font-display);font-size:24px;color:var(--text-faint);">
        <?= strtoupper($drop['brand']) ?>
      </div>
      <div class="drop-info">
        <div class="drop-brand"><?= $drop['brand'] ?></div>
        <div class="drop-name"><?= $drop['name'] ?></div>
        <div class="drop-date"><i class="fa fa-calendar"></i> <?= date('M d, Y \a\t h:i A', strtotime($drop['release_date'])) ?> EAT</div>
        <div class="drop-price">
          Retail: KSh <?= number_format($drop['retail_price_kes']) ?>
          <span style="font-size:11px;color:var(--text-muted);display:block;">Est. Resell: KSh <?= number_format($drop['resell_estimate_kes']) ?></span>
        </div>
        <div class="d-flex align-items-center gap-2 mb-2">
          <span class="hype-badge <?= $hypeMap[$drop['hype_level']] ?>"><?= strtoupper($drop['hype_level']) ?></span>
          <?php if ($drop['raffle_eligible']): ?>
          <span class="hype-badge" style="background:var(--accent-gold);color:#000;">RAFFLE</span>
          <?php endif; ?>
        </div>
        <div class="drop-countdown" data-release="<?= $drop['release_date'] ?>">Loading countdown...</div>
        <div class="d-flex gap-2 mt-3">
          <button class="kck-btn-primary flex-grow-1" style="font-size:12px;padding:8px 12px;" onclick="alert('Notification set! We\'ll SMS/WhatsApp you 24h before this drop.')">NOTIFY ME</button>
          <?php if ($drop['raffle_eligible']): ?>
          <button class="kck-btn-secondary" style="font-size:12px;padding:8px 12px;">ENTER RAFFLE</button>
          <?php endif; ?>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
    <?php endif; ?>
  </div>
</div>

<script>
// Countdown timers
function updateCountdowns() {
  document.querySelectorAll('.drop-countdown').forEach(function(el) {
    var release = new Date(el.dataset.release).getTime();
    var now = Date.now();
    var diff = release - now;
    if (diff <= 0) {
      el.innerHTML = '<span style="color:var(--accent-green);font-weight:700;">LIVE NOW</span>';
      return;
    }
    var days = Math.floor(diff / 86400000);
    var hours = Math.floor((diff % 86400000) / 3600000);
    var mins = Math.floor((diff % 3600000) / 60000);
    var secs = Math.floor((diff % 60000) / 1000);
    el.textContent = days + 'd ' + hours + 'h ' + mins + 'm ' + secs + 's';
  });
}
updateCountdowns();
setInterval(updateCountdowns, 1000);

// Filter drops
function filterDrops(filter, btn) {
  document.querySelectorAll('.sort-option').forEach(function(b) { b.classList.remove('active'); });
  btn.classList.add('active');
  document.querySelectorAll('.drop-card').forEach(function(card) {
    if (filter === 'all') {
      card.style.display = '';
    } else if (filter === 'raffle') {
      card.style.display = card.dataset.raffle === '1' ? '' : 'none';
    } else if (filter === 'jordan') {
      card.style.display = card.dataset.brand.includes('jordan') ? '' : 'none';
    } else {
      card.style.display = card.dataset.brand.includes(filter) ? '' : 'none';
    }
  });
}
</script>

<?= $this->endSection() ?>
