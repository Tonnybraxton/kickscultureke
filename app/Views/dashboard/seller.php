<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="dashboard-layout">
  <!-- Sidebar -->
  <aside class="dashboard-sidebar">
    <div style="padding:0 24px 24px;border-bottom:1px solid var(--border);">
      <div class="d-flex align-items-center gap-3">
        <div class="seller-avatar">
          <img src="<?= base_url($user['avatar'] ?? 'assets/img/default-avatar.jpg') ?>" alt="Avatar" />
        </div>
        <div>
          <div class="seller-name"><?= esc($user['username'] ?? 'User') ?></div>
          <span class="seller-badge badge-<?= $user['seller_tier'] ?? 'fresh' ?>"><?= ucfirst($user['seller_tier'] ?? 'Fresh') ?></span>
        </div>
      </div>
    </div>
    <nav style="padding-top:16px;">
      <a href="<?= base_url('dashboard') ?>" class="dashboard-nav-link active"><i class="fa fa-chart-line"></i> Overview</a>
      <a href="<?= base_url('dashboard/listings') ?>" class="dashboard-nav-link"><i class="fa fa-shoe-prints"></i> My Listings</a>
      <a href="<?= base_url('dashboard/orders') ?>" class="dashboard-nav-link"><i class="fa fa-box"></i> Orders</a>
      <a href="<?= base_url('dashboard/earnings') ?>" class="dashboard-nav-link"><i class="fa fa-wallet"></i> Earnings</a>
      <a href="<?= base_url('dashboard/analytics') ?>" class="dashboard-nav-link"><i class="fa fa-chart-bar"></i> Analytics</a>
      <a href="<?= base_url('dashboard/wishlist') ?>" class="dashboard-nav-link"><i class="fa fa-heart"></i> Wishlist</a>
      <a href="<?= base_url('dashboard/settings') ?>" class="dashboard-nav-link"><i class="fa fa-cog"></i> Settings</a>
      <a href="<?= base_url('auth/logout') ?>" class="dashboard-nav-link" style="color:var(--accent-red);"><i class="fa fa-sign-out-alt"></i> Logout</a>
    </nav>
  </aside>

  <!-- Main Content -->
  <div class="dashboard-content">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h1 class="dashboard-title" style="margin-bottom:0;">DASHBOARD</h1>
      <a href="<?= base_url('dashboard/listings/create') ?>" class="kck-btn-sell" style="text-decoration:none;">+ LIST NEW SNEAKER</a>
    </div>

    <!-- Stats -->
    <div class="stat-cards">
      <div class="stat-card">
        <div class="stat-label">Total Sales</div>
        <div class="stat-value"><?= $stats['total_sales'] ?? 0 ?></div>
        <div class="stat-change up">+<?= $stats['sales_change'] ?? 0 ?>% this month</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Revenue</div>
        <div class="stat-value">KSh <?= number_format($stats['revenue'] ?? 0) ?></div>
        <div class="stat-change up">+<?= $stats['revenue_change'] ?? 0 ?>% this month</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Active Listings</div>
        <div class="stat-value"><?= $stats['active_listings'] ?? 0 ?></div>
      </div>
      <div class="stat-card">
        <div class="stat-label">KickScore</div>
        <div class="stat-value" style="color:var(--accent-gold);"><?= $user['kickscore'] ?? 0 ?></div>
        <div class="stat-change"><?= ucfirst($user['seller_tier'] ?? 'fresh') ?> Seller</div>
      </div>
      <div class="stat-card">
        <div class="stat-label">Pending Payout</div>
        <div class="stat-value">KSh <?= number_format($stats['pending_payout'] ?? 0) ?></div>
        <button class="kck-btn-primary mt-2" style="font-size:11px;padding:6px 14px;" onclick="requestPayout()">WITHDRAW VIA M-PESA</button>
      </div>
    </div>

    <!-- Recent Orders -->
    <h2 style="font-family:var(--font-display);font-size:20px;letter-spacing:1px;margin-bottom:16px;">RECENT ORDERS</h2>
    <div style="background:var(--bg-card);border:1px solid var(--border);border-radius:var(--radius-lg);overflow-x:auto;">
      <table style="width:100%;font-size:12px;border-collapse:collapse;">
        <thead>
          <tr style="border-bottom:1px solid var(--border);">
            <th style="padding:12px 16px;text-align:left;color:var(--text-muted);font-family:var(--font-display);letter-spacing:0.5px;">Order Ref</th>
            <th style="padding:12px 16px;text-align:left;color:var(--text-muted);font-family:var(--font-display);letter-spacing:0.5px;">Product</th>
            <th style="padding:12px 16px;text-align:left;color:var(--text-muted);font-family:var(--font-display);letter-spacing:0.5px;">Buyer</th>
            <th style="padding:12px 16px;text-align:left;color:var(--text-muted);font-family:var(--font-display);letter-spacing:0.5px;">Amount</th>
            <th style="padding:12px 16px;text-align:left;color:var(--text-muted);font-family:var(--font-display);letter-spacing:0.5px;">Status</th>
          </tr>
        </thead>
        <tbody>
          <?php if (!empty($orders)): ?>
          <?php foreach ($orders as $order): ?>
          <tr style="border-bottom:1px solid var(--border);">
            <td style="padding:12px 16px;font-family:var(--font-mono);color:var(--accent-green);"><?= esc($order['order_ref']) ?></td>
            <td style="padding:12px 16px;color:var(--text-primary);"><?= esc($order['product_name'] ?? 'Sneaker') ?></td>
            <td style="padding:12px 16px;color:var(--text-muted);"><?= esc($order['buyer_name'] ?? 'Buyer') ?></td>
            <td style="padding:12px 16px;font-family:var(--font-mono);">KSh <?= number_format($order['total_kes'] ?? 0) ?></td>
            <td style="padding:12px 16px;">
              <span style="font-size:10px;padding:3px 8px;border-radius:2px;font-weight:700;
                <?php
                $statusColors = [
                  'pending_payment' => 'background:var(--accent-gold);color:#000;',
                  'paid' => 'background:var(--accent-green);color:#000;',
                  'processing' => 'background:#00d4ff;color:#000;',
                  'shipped' => 'background:#9b59b6;color:#fff;',
                  'delivered' => 'background:var(--accent-green);color:#000;',
                  'disputed' => 'background:var(--accent-red);color:#fff;',
                ];
                echo $statusColors[$order['status'] ?? 'pending_payment'] ?? 'background:var(--bg-elevated);color:var(--text-muted);';
                ?>
              "><?= strtoupper(str_replace('_', ' ', $order['status'] ?? 'pending')) ?></span>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php else: ?>
          <tr>
            <td colspan="5" style="padding:32px;text-align:center;color:var(--text-muted);">No orders yet. List your first sneaker to get started!</td>
          </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
function requestPayout() {
  alert('M-Pesa B2C payout feature coming soon! Your earnings will be sent to your registered M-Pesa number.');
}
</script>

<?= $this->endSection() ?>
