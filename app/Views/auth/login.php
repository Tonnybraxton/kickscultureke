<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="auth-container">
  <h1 class="auth-title">WELCOME BACK</h1>
  <p class="auth-subtitle">Sign in to your KicksCultureKE account</p>

  <?php if (session()->getFlashdata('error')): ?>
  <div class="kck-alert kck-alert-error"><?= session()->getFlashdata('error') ?></div>
  <?php endif; ?>

  <?php if (session()->getFlashdata('success')): ?>
  <div class="kck-alert kck-alert-success"><?= session()->getFlashdata('success') ?></div>
  <?php endif; ?>

  <form action="<?= base_url('auth/login') ?>" method="POST">
    <?= csrf_field() ?>

    <div class="form-group">
      <label>EMAIL OR USERNAME</label>
      <input type="text" name="login" class="kck-input" placeholder="your@email.com or username" required />
    </div>

    <div class="form-group">
      <label>PASSWORD</label>
      <input type="password" name="password" class="kck-input" placeholder="Enter your password" required />
    </div>

    <div class="d-flex justify-content-between align-items-center mb-4">
      <label class="filter-checkbox" style="margin-bottom:0;">
        <input type="checkbox" name="remember">
        <span class="custom-check"></span>
        <span class="filter-label">Remember me</span>
      </label>
      <a href="<?= base_url('auth/forgot') ?>" class="auth-link" style="font-size:12px;">Forgot password?</a>
    </div>

    <button type="submit" class="kck-btn-primary w-100">SIGN IN</button>
  </form>

  <div class="auth-divider">OR</div>

  <a href="<?= base_url('auth/register') ?>" class="kck-btn-secondary w-100 d-block text-center" style="text-decoration:none;">CREATE ACCOUNT — IT'S FREE</a>

  <p style="text-align:center;margin-top:20px;font-size:12px;color:var(--text-muted);">
    By signing in, you agree to our <a href="<?= base_url('terms') ?>" class="auth-link">Terms</a>
    and <a href="<?= base_url('privacy') ?>" class="auth-link">Privacy Policy</a>.
  </p>
</div>

<?= $this->endSection() ?>
