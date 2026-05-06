<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<div class="checkout-layout">
  <!-- Checkout Form -->
  <div>
    <h1 class="cart-title">CHECKOUT</h1>

    <?php if (session()->getFlashdata('error')): ?>
    <div class="kck-alert kck-alert-error"><?= session()->getFlashdata('error') ?></div>
    <?php endif; ?>

    <form action="<?= base_url('checkout/process') ?>" method="POST" id="checkoutForm">
      <?= csrf_field() ?>

      <!-- Delivery Info -->
      <div class="checkout-section">
        <h2 class="checkout-section-title">DELIVERY INFORMATION</h2>

        <div class="form-group">
          <label>FULL NAME</label>
          <input type="text" name="full_name" class="kck-input" placeholder="John Kamau" required />
        </div>

        <div class="form-group">
          <label>PHONE NUMBER (M-PESA)</label>
          <div class="phone-input-group">
            <span class="phone-prefix">+254</span>
            <input type="tel" name="phone" class="kck-input" placeholder="7XXXXXXXX" required pattern="[0-9]{9}" maxlength="9" />
          </div>
        </div>

        <div class="form-group">
          <label>DELIVERY COUNTY</label>
          <select name="delivery_county" class="kck-select" required id="deliveryCounty" onchange="updateDeliveryFee()">
            <option value="">Select county</option>
            <option value="1" data-fee="0">Nairobi CBD (FREE)</option>
            <option value="2" data-fee="200">Nairobi — Zone 1-4 (KSh 200)</option>
            <option value="3" data-fee="300">Mombasa (KSh 300)</option>
            <option value="4" data-fee="350">Kisumu (KSh 350)</option>
            <option value="5" data-fee="300">Nakuru (KSh 300)</option>
            <option value="6" data-fee="350">Eldoret (KSh 350)</option>
            <option value="7" data-fee="200">Kiambu (KSh 200)</option>
            <option value="8" data-fee="250">Machakos (KSh 250)</option>
            <option value="9" data-fee="400">Nyeri (KSh 400)</option>
            <option value="10" data-fee="450">Meru (KSh 450)</option>
            <option value="11" data-fee="500">Kilifi (KSh 500)</option>
            <option value="12" data-fee="600">Other Upcountry (KSh 600)</option>
          </select>
        </div>

        <div class="form-group">
          <label>DELIVERY ADDRESS</label>
          <textarea name="delivery_address" class="kck-input" placeholder="Building, Street, Area/Estate" rows="3" required style="resize:vertical;"></textarea>
        </div>

        <div class="form-group">
          <label>DELIVERY NOTES (OPTIONAL)</label>
          <input type="text" name="notes" class="kck-input" placeholder="e.g. Call before delivery, gate code 1234" />
        </div>
      </div>

      <!-- Payment -->
      <div class="checkout-section">
        <h2 class="checkout-section-title">PAYMENT METHOD</h2>

        <div class="mpesa-payment-box">
          <div class="mpesa-logo">M-PESA</div>
          <p class="mpesa-prompt">Enter your M-Pesa registered number. You will receive an STK push notification to confirm payment.</p>
          <div class="phone-input-group" style="max-width:300px;margin:0 auto;">
            <span class="phone-prefix">+254</span>
            <input type="tel" name="mpesa_phone" class="kck-input" placeholder="7XXXXXXXX" required pattern="[0-9]{9}" maxlength="9" />
          </div>
          <p style="font-size:10px;color:var(--text-faint);margin-top:12px;">
            Secured by Safaricom Daraja API. Your payment is held in escrow until delivery is confirmed.
          </p>
        </div>

        <div style="margin-top:16px;text-align:center;">
          <p style="font-size:11px;color:var(--text-muted);">
            Other payment methods: <strong>Visa</strong> &middot; <strong>Mastercard</strong> &middot; <strong>Bank Transfer</strong>
          </p>
        </div>
      </div>

      <input type="hidden" name="cart_data" id="cartDataInput" />
      <button type="submit" class="kck-btn-primary w-100" style="font-size:18px;padding:16px;" id="payBtn">
        PAY WITH M-PESA — KSh <span id="payTotal">0</span>
      </button>
    </form>
  </div>

  <!-- Order Summary -->
  <div>
    <div class="checkout-section" style="position:sticky;top:80px;">
      <h2 class="checkout-section-title">ORDER SUMMARY</h2>
      <div id="checkoutItems"></div>
      <div style="border-top:1px solid var(--border);margin-top:16px;padding-top:16px;">
        <div class="cart-summary-row">
          <span>Subtotal</span>
          <span id="checkoutSubtotal" style="font-family:var(--font-mono);">KSh 0</span>
        </div>
        <div class="cart-summary-row">
          <span>Delivery Fee</span>
          <span id="checkoutDelivery" style="font-family:var(--font-mono);">KSh 0</span>
        </div>
        <div class="cart-summary-row total">
          <span>TOTAL</span>
          <span id="checkoutTotal">KSh 0</span>
        </div>
      </div>
      <div style="margin-top:16px;padding:12px;background:rgba(0,255,135,0.05);border:1px solid var(--accent-green);border-radius:var(--radius);font-size:11px;color:var(--accent-green);">
        <i class="fa fa-shield-check"></i> Buyer Protection: Money held in escrow until you confirm receipt. 48h dispute window.
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
  renderCheckout();
});

function renderCheckout() {
  const items = Cart.items;
  const container = document.getElementById('checkoutItems');
  let html = '';
  let subtotal = 0;

  items.forEach(function(item) {
    const itemTotal = item.price * item.qty;
    subtotal += itemTotal;
    html += '<div style="display:flex;gap:12px;margin-bottom:12px;padding-bottom:12px;border-bottom:1px solid var(--border);">' +
      '<div style="width:60px;height:60px;background:var(--bg-elevated);border-radius:var(--radius);overflow:hidden;flex-shrink:0;">' +
        '<img src="' + (item.image || '') + '" style="width:100%;height:100%;object-fit:cover;" />' +
      '</div>' +
      '<div style="flex:1;">' +
        '<div style="font-size:12px;font-weight:600;color:var(--text-primary);">' + item.name + '</div>' +
        '<div style="font-size:11px;color:var(--text-muted);">Size: US ' + item.size + ' x ' + item.qty + '</div>' +
      '</div>' +
      '<div style="font-family:var(--font-mono);font-size:13px;color:var(--accent-green);">KSh ' + itemTotal.toLocaleString() + '</div>' +
    '</div>';
  });

  container.innerHTML = html;
  document.getElementById('checkoutSubtotal').textContent = 'KSh ' + subtotal.toLocaleString();
  document.getElementById('cartDataInput').value = JSON.stringify(items);
  updateTotals(subtotal);
}

function updateDeliveryFee() {
  const select = document.getElementById('deliveryCounty');
  const option = select.options[select.selectedIndex];
  const fee = parseInt(option.dataset.fee || 0);
  document.getElementById('checkoutDelivery').textContent = fee === 0 ? 'FREE' : 'KSh ' + fee.toLocaleString();
  const subtotal = Cart.total;
  updateTotals(subtotal);
}

function updateTotals(subtotal) {
  const select = document.getElementById('deliveryCounty');
  const option = select.options[select.selectedIndex];
  const fee = parseInt(option?.dataset?.fee || 0);
  const total = subtotal + fee;
  document.getElementById('checkoutTotal').textContent = 'KSh ' + total.toLocaleString();
  document.getElementById('payTotal').textContent = total.toLocaleString();
}
</script>

<?= $this->endSection() ?>
