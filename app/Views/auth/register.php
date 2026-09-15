<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="auth-container">
  <h1 class="auth-title">JOIN THE CULTURE</h1>
  <p class="auth-subtitle">Create your KicksCultureKE account — buy, sell & collect kicks</p>

  <?php if (session()->getFlashdata('error')): ?>
  <div class="kck-alert kck-alert-error"><?= session()->getFlashdata('error') ?></div>
  <?php endif; ?>

  <?php if (isset($validation)): ?>
  <div class="kck-alert kck-alert-error"><?= $validation->listErrors() ?></div>
  <?php endif; ?>

  <form action="<?= base_url('auth/register') ?>" method="POST">
    <?= csrf_field() ?>

    <div class="form-group">
      <label>USERNAME</label>
      <input type="text" name="username" class="kck-input" placeholder="e.g. sneakerhead254" required value="<?= old('username') ?>" />
    </div>

    <div class="form-group">
      <label>EMAIL</label>
      <input type="email" name="email" class="kck-input" placeholder="your@email.com" required value="<?= old('email') ?>" />
    </div>

    <div class="form-group">
      <label>PHONE (M-PESA NUMBER)</label>
      <div class="phone-input-group">
        <span class="phone-prefix">+254</span>
        <input type="tel" name="phone" class="kck-input" placeholder="7XXXXXXXX" required value="<?= old('phone') ?>" pattern="[0-9]{9}" maxlength="9" />
      </div>
    </div>

    <div class="form-group">
      <label>COUNTY</label>
      <select name="county_id" class="kck-select" required>
        <option value="">Select your county</option>
        <?php
        $kenya_counties = [
          1 => 'Nairobi', 2 => 'Mombasa', 3 => 'Kisumu', 4 => 'Nakuru', 5 => 'Uasin Gishu (Eldoret)',
          6 => 'Kiambu', 7 => 'Machakos', 8 => 'Kajiado', 9 => 'Nyeri', 10 => 'Meru',
          11 => 'Kilifi', 12 => 'Kwale', 13 => 'Laikipia', 14 => 'Nyandarua', 15 => 'Murang\'a',
          16 => 'Kirinyaga', 17 => 'Embu', 18 => 'Tharaka Nithi', 19 => 'Isiolo', 20 => 'Marsabit',
          21 => 'Samburu', 22 => 'Trans Nzoia', 23 => 'West Pokot', 24 => 'Baringo', 25 => 'Elgeyo Marakwet',
          26 => 'Nandi', 27 => 'Kericho', 28 => 'Bomet', 29 => 'Kakamega', 30 => 'Vihiga',
          31 => 'Bungoma', 32 => 'Busia', 33 => 'Siaya', 34 => 'Homa Bay', 35 => 'Migori',
          36 => 'Kisii', 37 => 'Nyamira', 38 => 'Narok', 39 => 'Turkana', 40 => 'Garissa',
          41 => 'Wajir', 42 => 'Mandera', 43 => 'Tana River', 44 => 'Lamu', 45 => 'Taita Taveta',
          46 => 'Kitui', 47 => 'Makueni'
        ];
        foreach ($kenya_counties as $id => $name): ?>
        <option value="<?= $id ?>" <?= old('county_id') == $id ? 'selected' : '' ?>><?= $name ?></option>
        <?php endforeach; ?>
      </select>
    </div>

    <div class="form-group">
      <label>I WANT TO</label>
      <select name="role" class="kck-select">
        <option value="buyer">Buy Sneakers</option>
        <option value="seller">Buy & Sell Sneakers</option>
      </select>
    </div>

    <div class="form-group">
      <label>PASSWORD</label>
      <input type="password" name="password" class="kck-input" placeholder="Min 8 characters" required minlength="8" />
    </div>

    <div class="form-group">
      <label>CONFIRM PASSWORD</label>
      <input type="password" name="password_confirm" class="kck-input" placeholder="Confirm your password" required />
    </div>

    <label class="filter-checkbox mb-4">
      <input type="checkbox" name="terms" required>
      <span class="custom-check"></span>
      <span class="filter-label">I agree to the <a href="<?= base_url('terms') ?>" class="auth-link">Terms of Use</a> and <a href="<?= base_url('privacy') ?>" class="auth-link">Privacy Policy</a></span>
    </label>

    <button type="submit" class="kck-btn-primary w-100">CREATE ACCOUNT</button>
  </form>

  <div class="auth-divider">ALREADY HAVE AN ACCOUNT?</div>

  <a href="<?= base_url('auth/login') ?>" class="kck-btn-secondary w-100 d-block text-center" style="text-decoration:none;">SIGN IN</a>
</div>

<?= $this->endSection() ?>
