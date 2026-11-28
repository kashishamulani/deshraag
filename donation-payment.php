<?php include 'includes/header.php'; ?>
<?php include 'includes/navbar.php'; ?>

<!-- <?php $hero_title = "Together, We Can Create Lasting Change"; $hero_subtitle =
"At Deshraag Foundation, meaningful change begins when compassionate individuals and responsible institutions come
together with a shared purpose. Your support helps us empower women, strengthen livelihoods, educate children, improve
financial literacy, protect nature, and build stronger, self-reliant communities across India."; $hero_image =
"assets/images/bgbanner/supportbanner.png"; ?> -->


<main class="relative bg-cream pt-32 lg:pt-48 w-full flex justify-center overflow-hidden font-sans dono_detail_outer">
    <div class="relative w-full max-w-[1600px] px-4 md:px-8 mx-auto flex flex-col lg:flex-row gap-6 lg:gap-0">
     <div class="deshraag-donate-page">
        <div class="donate-shell">
            <div class="donate-top">
                <a href="index.html" class="back-link">&larr; Back to Fundraiser</a>
                <span class="org-pill">Deshraag Foundation</span>
                <h1>Complete Your Donation</h1>
                <p>Your contribution directly supports urgent care, relief, and community programs in Gwalior and beyond.</p>
            </div>

            <div class="donate-layout">

                <!-- Left Side: Donation & Payment Form -->
                <form class="donation-form-card" id="donationForm" novalidate>

                    <!-- Step 1: Select Amount -->
                    <div class="form-block">
                        <label class="block-title">1. Choose Donation Amount (INR)</label>
                        <div class="amount-chips">
                            <button type="button" class="amt-btn" data-amount="500">&#8377;500</button>
                            <button type="button" class="amt-btn is-active" data-amount="1500">&#8377;1,500</button>
                            <button type="button" class="amt-btn" data-amount="3000">&#8377;3,000</button>
                            <button type="button" class="amt-btn" data-amount="5000">&#8377;5,000</button>
                            <button type="button" class="amt-btn" data-amount="10000">&#8377;10,000</button>
                        </div>
                        <div class="custom-amt-wrap">
                            <span>&#8377;</span>
                            <input type="number" id="customAmount" min="100" step="1" value="1500" placeholder="Enter custom amount" required>
                        </div>
                    </div>

                    <!-- Step 2: Donor Details -->
                    <div class="form-block">
                        <label class="block-title">2. Your Details</label>
                        <div class="two-col">
                            <div class="field-group">
                                <label for="fullName">Full Name *</label>
                                <input type="text" id="fullName" placeholder="Enter your full name" required>
                            </div>
                            <div class="field-group">
                                <label for="phoneNumber">Mobile Number *</label>
                                <input type="tel" id="phoneNumber" inputmode="numeric" pattern="[6-9][0-9]{9}" maxlength="10" placeholder="98XXXXXXXX" required>
                            </div>
                        </div>

                        <div class="two-col">
                            <div class="field-group">
                                <label for="emailAddress">Email Address (for receipt) *</label>
                                <input type="email" id="emailAddress" placeholder="you@example.com" required>
                            </div>
                            <div class="field-group">
                                <label for="panNumber">PAN Number (optional, for tax benefit)</label>
                                <input type="text" id="panNumber" maxlength="10" placeholder="ABCDE1234F" style="text-transform: uppercase;">
                            </div>
                        </div>

                        <label class="check-row">
                            <input type="checkbox" id="anonymousCheck">
                            <span>Keep my name anonymous on the supporters list</span>
                        </label>
                    </div>

                    <!-- Step 3: Payment Method -->
                    <div class="form-block">
                        <label class="block-title">3. Select Payment Method</label>

                        <!-- <div class="method-tabs" role="tablist">
                            <button type="button" class="method-tab is-active" data-method="upi">UPI / QR</button>
                            <button type="button" class="method-tab" data-method="card">Card / Net Banking</button>
                            <button type="button" class="method-tab" data-method="bank">Bank Transfer</button>
                        </div> -->

                        <div class="method-tabs" role="tablist">
                            <button type="button" class="method-tab is-active" data-method="razorpay">Pay Online (Razorpay)</button>
                            <button type="button" class="method-tab" data-method="upi">UPI / QR</button>
                            <button type="button" class="method-tab" data-method="bank">Bank Transfer</button>
                        </div>

                        <!-- Razorpay Panel -->
                        <div class="method-panel is-visible" id="panel-razorpay">
                            <p class="helper-note">You will pay securely via Razorpay using UPI, cards, net banking or wallets.</p>
                        </div>

                        <!-- UPI Panel -->
                        <div class="method-panel" id="panel-upi" hidden>
                            <div class="field-group">
                                <label for="upiId">Enter UPI ID *</label>
                                <input type="text" id="upiId" placeholder="yourname@okaxis / @ybl / @paytm">
                            </div>
                            <p class="helper-note">Or scan the QR code on the right using Google Pay, PhonePe, or Paytm.</p>
                        </div>

                        <!-- Card / Net Banking Panel -->

                        <div class="method-panel" id="panel-card" hidden>
                            ... cardNumber, cardExpiry, cardCvv inputs ...
                        </div>
                        <!-- <div class="method-panel" id="panel-card" hidden>
                            <div class="field-group">
                                <label for="cardNumber">Card Number *</label>
                                <input type="text" id="cardNumber" inputmode="numeric" maxlength="19" placeholder="1234 5678 9012 3456">
                            </div>
                            <div class="two-col">
                                <div class="field-group">
                                    <label for="cardExpiry">Expiry (MM/YY) *</label>
                                    <input type="text" id="cardExpiry" inputmode="numeric" maxlength="5" placeholder="Month/Day">
                                </div>
                                <div class="field-group">
                                    <label for="cardCvv">CVV *</label>
                                    <input type="password" id="cardCvv" inputmode="numeric" maxlength="4" placeholder="123">
                                </div>
                            </div>
                        </div> -->

                        <!-- Bank Transfer Panel -->
                        <div class="method-panel" id="panel-bank" hidden>
                            <div class="bank-box">
                                <p><strong>Account Name:</strong> Deshraag Foundation</p>
                                <p><strong>Location:</strong> Gwalior, Madhya Pradesh</p>
                                <p><strong>Payment Reference:</strong> Add your mobile number in remarks</p>
                            </div>
                            <div class="field-group" style="margin-top: 12px;">
                                <label for="utrNumber">Transaction / UTR Reference Number *</label>
                                <input type="text" id="utrNumber" placeholder="Enter Transaction / UTR Reference ID">
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="submit-donate-btn" id="submitBtn">
                        Donate &#8377;1,500 Now
                    </button>

                    <div class="confirmation-box" id="confirmationBox" hidden></div>
                </form>

                <!-- Right Side: Summary & QR Card -->
                <aside class="summary-sidebar">
                    <div class="summary-card">
                        <h2>Donation Summary</h2>
                        <div class="summary-row">
                            <span>Organization</span>
                            <strong>Deshraag Foundation</strong>
                        </div>
                        <div class="summary-row">
                            <span>Selected Amount</span>
                            <strong id="summaryAmount">&#8377;1,500</strong>
                        </div>
                        <div class="summary-row">
                            <span>Payment Mode</span>
                            <strong id="summaryMethod">UPI / QR</strong>
                        </div>
                        <p class="trust-copy">Safe &amp; transparent contribution directly for Deshraag Foundation initiatives.</p>
                    </div>

                    <div class="qr-card">
                        <h3>Quick Scan &amp; Pay</h3>
                        <p>Paytm / Google Pay / PhonePe</p>
                        <div class="qr-placeholder">
                            <span>QR CODE</span>
                        </div>
                        <small>Reach us: reachus@deshraag.in</small>
                    </div>
                </aside>

            </div>
        </div>
    </div>
</div>
</main>


<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
const API_BASE = 'http://localhost:8000/api';

document.getElementById('donationForm').addEventListener('submit', async (e) => {
  e.preventDefault();

  const method = document.querySelector('.method-tab.is-active').dataset.method;
  const box = document.getElementById('confirmationBox');
  const btn = document.getElementById('submitBtn');

  const payload = {
    full_name: document.getElementById('fullName').value.trim(),
    phone: document.getElementById('phoneNumber').value.trim(),
    email: document.getElementById('emailAddress').value.trim(),
    pan_number: document.getElementById('panNumber').value.trim().toUpperCase() || null,
    amount: document.getElementById('customAmount').value,
    is_anonymous: document.getElementById('anonymousCheck').checked,
  };

  const showMsg = (text) => { box.hidden = false; box.textContent = text; };

  btn.disabled = true;
  try {
    if (method === 'razorpay') {
      await payWithRazorpay(payload, showMsg, e.target);
    } else {
      // existing UPI / bank flow
      payload.payment_method = method;
      payload.upi_id = method === 'upi' ? document.getElementById('upiId').value.trim() : null;
      payload.utr_number = method === 'bank' ? document.getElementById('utrNumber').value.trim() : null;

      const res = await fetch(API_BASE + '/donations', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify(payload),
      });
      const json = await res.json();
      if (res.ok) { showMsg('Thank you! Receipt no: ' + json.receipt_no); e.target.reset(); }
      else showMsg(Object.values(json.errors || {}).flat().join(' ') || json.message);
    }
  } catch (err) {
    showMsg(err.message || 'Network error. Please try again.');
  } finally {
    btn.disabled = false;
  }
});

async function payWithRazorpay(payload, showMsg, form) {
  // 1. Ask Laravel to create an order
  const res = await fetch(API_BASE + '/donations/razorpay/order', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
    body: JSON.stringify(payload),
  });
  const order = await res.json();
  if (!res.ok) {
    throw new Error(Object.values(order.errors || {}).flat().join(' ') || order.message);
  }

  // 2. Configure and open the Razorpay popup
  const options = {
    key: order.key,
    amount: order.amount,
    currency: 'INR',
    name: 'Deshraag Foundation',
    description: 'Donation',
    order_id: order.order_id,
    prefill: { name: payload.full_name, email: payload.email, contact: payload.phone },
    theme: { color: '#e87722' },

    // 3. Runs after a successful payment: verify on the server
    handler: async function (response) {
      const v = await fetch(API_BASE + '/donations/razorpay/verify', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
        body: JSON.stringify(response),
      });
      const vj = await v.json();
      if (v.ok && vj.success) {
        showMsg('Thank you! Payment successful. Receipt no: ' + vj.receipt_no);
        form.reset();
      } else {
        showMsg(vj.message || 'Payment could not be verified. Please contact us.');
      }
    },
    modal: { ondismiss: () => showMsg('Payment cancelled.') },
  };

  const rzp = new Razorpay(options);
  rzp.on('payment.failed', (r) => showMsg('Payment failed: ' + r.error.description));
  rzp.open();
}
</script>



<?php include 'includes/footer.php'; ?>
