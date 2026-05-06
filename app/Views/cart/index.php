<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="cart-container">
  <h1 class="cart-title">YOUR CART</h1>

  <div id="cartItems">
    <!-- Cart items rendered by JS -->
  </div>

  <div id="cartEmpty" style="display:none;text-align:center;padding:60px 20px;">
    <i class="fa fa-shopping-bag" style="font-size:48px;color:var(--text-faint);margin-bottom:16px;"></i>
    <h3 style="font-family:var(--font-display);font-size:24px;color:var(--text-muted);margin-bottom:12px;">YOUR CART IS EMPTY</h3>
    <p style="color:var(--text-muted);font-size:13px;margin-bottom:24px;">Time to add some heat! Browse our collection and find your next pair.</p>
    <a href="<?= base_url('/') ?>" class="kck-btn-primary" style="text-decoration:none;">SHOP NOW</a>
  </div>

  <div id="cartSummary" class="cart-summary" style="display:none;">
    <div class="cart-summary-row">
      <span>Subtotal</span>
      <span id="cartSubtotal" style="font-family:var(--font-mono);">KSh 0</span>
    </div>
    <div class="cart-summary-row">
      <span>Delivery</span>
      <span style="color:var(--accent-green);font-size:12px;">Calculated at checkout</span>
    </div>
    <div class="cart-summary-row total">
      <span>TOTAL</span>
      <span id="cartTotal">KSh 0</span>
    </div>
    <a href="<?= base_url('checkout') ?>" class="kck-btn-primary w-100 mt-3 d-block text-center" style="text-decoration:none;">
      CHECKOUT — PAY WITH M-PESA
    </a>
    <a href="<?= base_url('/') ?>" class="kck-btn-secondary w-100 mt-2 d-block text-center" style="text-decoration:none;">
      CONTINUE SHOPPING
    </a>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  renderCart();
});

function renderCart() {
  const items = Cart.items;
  const container = document.getElementById('cartItems');
  const empty = document.getElementById('cartEmpty');
  const summary = document.getElementById('cartSummary');

  if (items.length === 0) {
    container.innerHTML = '';
    empty.style.display = 'block';
    summary.style.display = 'none';
    return;
  }

  empty.style.display = 'none';
  summary.style.display = 'block';

  let html = '';
  let subtotal = 0;

  items.forEach(function(item) {
    const itemTotal = item.price * item.qty;
    subtotal += itemTotal;
    html += '<div class="cart-item">' +
      '<div class="cart-item-img"><img src="' + (item.image || '') + '" alt="' + item.name + '" /></div>' +
      '<div class="cart-item-info">' +
        '<div class="cart-item-name">' + item.name + '</div>' +
        '<div class="cart-item-size">Size: US ' + item.size + ' &middot; Qty: ' + item.qty + '</div>' +
      '</div>' +
      '<div class="cart-item-price">KSh ' + itemTotal.toLocaleString() + '</div>' +
      '<button class="cart-remove-btn" onclick="removeCartItem(' + item.id + ', \'' + item.size + '\')">' +
        '<i class="fa fa-trash"></i>' +
      '</button>' +
    '</div>';
  });

  container.innerHTML = html;
  document.getElementById('cartSubtotal').textContent = 'KSh ' + subtotal.toLocaleString();
  document.getElementById('cartTotal').textContent = 'KSh ' + subtotal.toLocaleString();
}

function removeCartItem(id, size) {
  Cart.remove(id, size);
  renderCart();
}
</script>

<?= $this->endSection() ?>
