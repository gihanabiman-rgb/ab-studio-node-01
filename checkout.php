<?php
define('AB_STUDIO', true);

$pageTitle = 'Checkout - AB Studio';
$pageDescription = 'Complete your design checkout and proceed to payment.';
$pageStyles = ['main', 'checkout'];
$pageScripts = ['checkout'];

require_once 'includes/header.php';
?>

<section class="checkout-page">
    <div class="checkout-wrapper reveal">
        <h1>Design Checkout</h1>
        <p class="checkout-sub">Fill in your details and proceed directly to payment.</p>

        <form id="checkoutForm" class="checkout-form" onsubmit="handleCheckoutSubmit(event)">
            <div class="form-group">
                <label for="checkoutService">Selected Service</label>
                <input type="text" id="checkoutService" readonly>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="checkoutDesignSize">Design Size *</label>
                    <select id="checkoutDesignSize" required>
                        <option value="A4">A4</option>
                        <option value="A3">A3</option>
                        <option value="Custom">Custom</option>
                    </select>
                </div>
                <div class="form-group">
                    <label for="checkoutFileFormat">File Format *</label>
                    <select id="checkoutFileFormat" required>
                        <option value="PNG">PNG</option>
                        <option value="PDF">PDF</option>
                        <option value="PSD">PSD</option>
                        <option value="WEB">WEB</option>
                    </select>
                </div>
            </div>

            <div class="form-group">
                <label for="checkoutPrice">Total Price</label>
                <input type="text" id="checkoutPrice" readonly value="LKR 750">
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="checkoutName">Full Name *</label>
                    <input type="text" id="checkoutName" required>
                </div>
                <div class="form-group">
                    <label for="checkoutPhone">Phone *</label>
                    <input type="tel" id="checkoutPhone" required placeholder="07XXXXXXXX">
                </div>
            </div>

            <div class="form-group">
                <label for="checkoutEmail">Email *</label>
                <input type="email" id="checkoutEmail" required>
            </div>

            <div class="form-group">
                <label for="checkoutDetails">Design Details</label>
                <textarea id="checkoutDetails" rows="4" placeholder="Describe your requirements..."></textarea>
            </div>

            <button type="submit" class="submit-btn checkout-submit">Proceed to Payment</button>
        </form>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>
