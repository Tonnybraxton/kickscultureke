<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="verify-container">
  <div class="verify-hero">
    <h1 class="section-heading" style="display:inline-block;font-size:36px;">AUTHENTICATION SERVICE</h1>
    <p style="color:var(--text-muted);font-size:14px;margin-top:8px;max-width:600px;margin-left:auto;margin-right:auto;">
      Every pair verified by our expert team. Get the KicksCultureKE Verified badge and buy with confidence.
    </p>
  </div>

  <!-- Steps -->
  <div class="verify-steps">
    <div class="verify-step">
      <div class="verify-step-number">01</div>
      <div class="verify-step-title">SUBMIT</div>
      <div class="verify-step-desc">Upload clear photos of your sneakers — top, bottom, sides, box label, and inside tag.</div>
    </div>
    <div class="verify-step">
      <div class="verify-step-number">02</div>
      <div class="verify-step-title">INSPECT</div>
      <div class="verify-step-desc">Our experts run a 5-point authentication check: stitching, materials, sole pattern, labels, and UV test.</div>
    </div>
    <div class="verify-step">
      <div class="verify-step-number">03</div>
      <div class="verify-step-title">CERTIFY</div>
      <div class="verify-step-desc">Authentic pairs get the "KicksCultureKE Verified" badge. Failed pairs are flagged with detailed notes.</div>
    </div>
  </div>

  <!-- Pricing -->
  <div style="text-align:center;margin:40px 0;">
    <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:32px;max-width:400px;margin:0 auto;">
      <h3 style="font-family:var(--font-display);font-size:20px;margin-bottom:8px;">VERIFICATION FEE</h3>
      <div style="font-family:var(--font-mono);font-size:36px;color:var(--accent-green);margin-bottom:8px;">KSh 500</div>
      <p style="font-size:12px;color:var(--text-muted);margin-bottom:20px;">per pair &middot; Results within 24-48 hours</p>
      <button class="kck-btn-primary w-100" onclick="startVerification()">SUBMIT FOR VERIFICATION</button>
    </div>
  </div>

  <!-- Authentication Checklist -->
  <div style="margin:40px 0;">
    <h2 style="font-family:var(--font-display);font-size:20px;text-align:center;margin-bottom:24px;">5-POINT AUTHENTICATION CHECKLIST</h2>
    <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:16px;">
      <?php
      $checks = [
        ['icon' => 'fa-tag', 'title' => 'Box Label Check', 'desc' => 'SKU, size, colorway match against official database'],
        ['icon' => 'fa-cut', 'title' => 'Stitching Quality', 'desc' => 'Thread count, pattern consistency, glue application'],
        ['icon' => 'fa-shoe-prints', 'title' => 'Sole Pattern', 'desc' => 'Tread pattern, midsole construction, outsole texture'],
        ['icon' => 'fa-hand-sparkles', 'title' => 'Material Test', 'desc' => 'Leather quality, mesh weave, foam density comparison'],
        ['icon' => 'fa-sun', 'title' => 'UV Light Test', 'desc' => 'Glue marks, hidden stamps, fluorescence patterns'],
      ];
      foreach ($checks as $check):
      ?>
      <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);padding:20px;text-align:center;">
        <i class="fa <?= $check['icon'] ?>" style="font-size:24px;color:var(--accent-green);margin-bottom:12px;"></i>
        <div style="font-family:var(--font-display);font-size:14px;margin-bottom:6px;"><?= $check['title'] ?></div>
        <div style="font-size:11px;color:var(--text-muted);line-height:1.5;"><?= $check['desc'] ?></div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>

  <!-- Submit Form -->
  <div id="verifyForm" style="display:none;margin:40px 0;">
    <div class="checkout-section">
      <h2 class="checkout-section-title">SUBMIT SNEAKERS FOR VERIFICATION</h2>
      <form action="<?= base_url('verify/submit') ?>" method="POST" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="form-group">
          <label>SNEAKER NAME / MODEL</label>
          <input type="text" name="sneaker_name" class="kck-input" placeholder="e.g. Air Jordan 4 Military Black" required />
        </div>
        <div class="form-group">
          <label>BRAND</label>
          <select name="brand" class="kck-select" required>
            <option value="">Select brand</option>
            <option value="nike">Nike</option>
            <option value="jordan">Air Jordan</option>
            <option value="adidas">Adidas</option>
            <option value="new-balance">New Balance</option>
            <option value="asics">ASICS</option>
            <option value="converse">Converse</option>
            <option value="puma">Puma</option>
            <option value="other">Other</option>
          </select>
        </div>
        <div class="form-group">
          <label>SIZE (US)</label>
          <input type="text" name="size" class="kck-input" placeholder="e.g. 10" required />
        </div>
        <div class="form-group">
          <label>UPLOAD PHOTOS (Min 4 angles)</label>
          <input type="file" name="photos[]" class="kck-input" multiple accept="image/*" required style="padding:10px;" />
          <p style="font-size:10px;color:var(--text-muted);margin-top:4px;">Top view, bottom/sole, both sides, box label, inside tag</p>
        </div>
        <div class="form-group">
          <label>ADDITIONAL NOTES</label>
          <textarea name="notes" class="kck-input" placeholder="Any concerns or specific areas to check" rows="3" style="resize:vertical;"></textarea>
        </div>
        <button type="submit" class="kck-btn-primary w-100">PAY KSh 500 & SUBMIT</button>
      </form>
    </div>
  </div>

  <!-- Trust Section -->
  <div style="text-align:center;padding:40px 0;border-top:1px solid var(--border);margin-top:40px;">
    <h3 style="font-family:var(--font-display);font-size:18px;margin-bottom:12px;">TRUSTED BY THE CULTURE</h3>
    <p style="font-size:13px;color:var(--text-muted);max-width:500px;margin:0 auto;">
      Over 2,000 pairs verified. 99.8% accuracy rate. Our team includes certified authenticators trained on Nike, Jordan, Adidas, and luxury sneaker brands.
    </p>
  </div>
</div>

<script>
function startVerification() {
  var form = document.getElementById('verifyForm');
  form.style.display = 'block';
  form.scrollIntoView({ behavior: 'smooth' });
}
</script>

<?= $this->endSection() ?>
