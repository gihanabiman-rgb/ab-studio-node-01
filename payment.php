<?php
/**
 * AB Studio - Payment Page
 * 
 * This page handles payment processing for orders.
 * Enhanced with robust order data retrieval and improved UX.
 */

define('AB_STUDIO', true);

// Set page-specific variables
$pageTitle = 'Payment - AB Studio | Complete Your Order';
$pageDescription = 'Complete your order payment securely. Multiple payment options available including Bank Transfer, Cash, and Card.';
$ogImage = 'https://' . ($_SERVER['HTTP_HOST'] ?? 'abstudio.lk') . '/assets/images/ab-studio-og.jpg';
$pageStyles = ['payment'];
$pageScripts = ['payment'];

// Include header
include 'includes/header.php';
?>

<section class="payment-section reveal">
    <div class="payment-container">
        <div class="payment-header reveal-scale">
            <h2 data-si="ගෙවීම සම්පූර්ණ කරන්න" data-en="Complete Your Payment">ගෙවීම සම්පූර්ණ කරන්න</h2>
            <p data-si="ඔබේ ඇණවුම සම්පූර්ණ කිරීමට ගෙවීම් විස්තර ඇතුළත් කරන්න" data-en="Enter payment details to complete your order">ඔබේ ඇණවුම සම්පූර්ණ කිරීමට ගෙවීම් විස්තර ඇතුළත් කරන්න</p>
        </div>
        
        <div class="payment-grid">
            <!-- Order Summary Card -->
            <div class="order-summary-card reveal-left">
                <h3 data-si="ඇණවුම් සාරාංශය" data-en="Order Summary">ඇණවුම් සාරාංශය</h3>
                
                <div class="order-item">
                    <span class="order-label" data-si="සේවාව:" data-en="Service:">සේවාව:</span>
                    <span class="order-value" id="serviceName">Loading...</span>
                </div>
                
                <div class="order-item">
                    <span class="order-label" data-si="මුදල:" data-en="Amount:">මුදල:</span>
                    <span class="order-value price" id="priceValue">LKR 0</span>
                </div>
                
                <div class="order-item">
                    <span class="order-label" data-si="නම:" data-en="Name:">නම:</span>
                    <span class="order-value" id="summaryName">-</span>
                </div>
                
                <div class="order-item">
                    <span class="order-label" data-si="Email:" data-en="Email:">Email:</span>
                    <span class="order-value" id="summaryEmail">-</span>
                </div>
                
                <div class="order-item">
                    <span class="order-label" data-si="දුරකථන:" data-en="Phone:">දුරකථන:</span>
                    <span class="order-value" id="summaryPhone">-</span>
                </div>
                
                <div class="order-item">
                    <span class="order-label" data-si="විස්තර:" data-en="Details:">විස්තර:</span>
                    <span class="order-value" id="summaryDetails">-</span>
                </div>
                
                <div class="order-item tracking-item">
                    <span class="order-label" data-si="Tracking ID:" data-en="Tracking ID:">Tracking ID:</span>
                    <span class="order-value tracking-code" id="summaryTrackingId">-</span>
                </div>
                <div class="tracking-actions">
                    <button type="button" class="track-btn copy" onclick="copyTrackingId()">
                        <i class="fas fa-copy"></i> <span data-si="Copy" data-en="Copy">Copy</span>
                    </button>
                </div>
                <div class="order-total">
                    <span class="order-label" data-si="මුළු මුදල:" data-en="Total Amount:">මුළු මුදල:</span>
                    <span class="order-value total-price" id="subtotal">LKR 0</span>
                </div>
            </div>
            
            <!-- Payment Form -->
            <div class="payment-form-card reveal-right">
                <h3 data-si="ගෙවීමේ ක්‍රමය තෝරන්න" data-en="Select Payment Method">ගෙවීමේ ක්‍රමය තෝරන්න</h3>
                
                <!-- Error Message -->
                <div id="errorMessage" class="error-message-box"></div>
                
                <!-- Success Message -->
                <div id="successMessage" class="success-message-box"></div>
                
                <div class="payment-methods">
                    <label class="payment-option">
                        <input type="radio" name="paymentMethod" value="bank_transfer" checked>
                        <div class="payment-option-content">
                            <i class="fas fa-university"></i>
                            <div>
                                <strong data-si="බැංකු හුවමාරුව" data-en="Bank Transfer">බැංකු හුවමාරුව</strong>
                                <span data-si="Direct bank transfer" data-en="Direct bank transfer">Direct bank transfer</span>
                            </div>
                        </div>
                    </label>
                    
                    <label class="payment-option">
                        <input type="radio" name="paymentMethod" value="cash">
                        <div class="payment-option-content">
                            <i class="fas fa-money-bill-wave"></i>
                            <div>
                                <strong data-si="මුදල් ගෙවීම" data-en="Cash Payment">මුදල් ගෙවීම</strong>
                                <span data-si="Pay on delivery" data-en="Pay on delivery">Pay on delivery</span>
                            </div>
                        </div>
                    </label>
                    
                    <label class="payment-option">
                        <input type="radio" name="paymentMethod" value="card">
                        <div class="payment-option-content">
                            <i class="fas fa-credit-card"></i>
                            <div>
                                <strong data-si="Card Payment" data-en="Card Payment">Card Payment</strong>
                                <span data-si="Credit/Debit card" data-en="Credit/Debit card">Credit/Debit card</span>
                            </div>
                        </div>
                    </label>
                </div>
                
                <!-- Bank Transfer Details -->
                <div id="bankDetails" class="payment-details show">
                    <h4 data-si="බැංකු විස්තර" data-en="Bank Details">බැංකු විස්තර</h4>
                    <div class="bank-info">
                        <p><strong data-si="බැංකුව:" data-en="Bank:">බැංකුව:</strong> Commercial Bank</p>
                        <p><strong data-si="ගිණුම් අංකය:" data-en="Account Number:">ගිණුම් අංකය:</strong> 1234567890</p>
                        <p><strong data-si="ගිණුම් හිමිකරු:" data-en="Account Holder:">ගිණුම් හිමිකරු:</strong> AB Studio</p>
                        <p><strong data-si="ශාඛාව:" data-en="Branch:">ශාඛාව:</strong> Colombo Main</p>
                    </div>
                    
                    <!-- Upload Receipt -->
                    <div id="uploadSection" class="upload-section">
                        <h4 data-si="ගෙවීම් සාක්ෂිය උඩුගත කරන්න" data-en="Upload Payment Receipt">ගෙවීම් සාක්ෂිය උඩුගත කරන්න</h4>
                        <div class="file-upload-area" onclick="document.getElementById('receiptFile').click()">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p data-si="මෙතන click කරන්න හෝ file එකක් drag කරන්න" data-en="Click here or drag file">මෙතන click කරන්න හෝ file එකක් drag කරන්න</p>
                            <span data-si="JPG, PNG, PDF (Max 5MB)" data-en="JPG, PNG, PDF (Max 5MB)">JPG, PNG, PDF (Max 5MB)</span>
                        </div>
                        <input type="file" id="receiptFile" accept=".jpg,.jpeg,.png,.pdf" onchange="validateAndPreviewFile(this)" style="display: none;">
                        
                        <div id="fileList" class="file-list" style="display: none;">
                            <div class="file-item">
                                <i class="fas fa-file-image"></i>
                                <div class="file-info">
                                    <span id="fileName">filename.jpg</span>
                                    <span id="fileSize">0 KB</span>
                                </div>
                                <button type="button" class="remove-file" onclick="removeFile()">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Cash Payment Details -->
                <div id="cashDetails" class="payment-details">
                    <h4 data-si="මුදල් ගෙවීම" data-en="Cash Payment">මුදල් ගෙවීම</h4>
                    <p data-si="ඔබේ ඩිසයිනය සම්පූර්ණ වූ පසු මුදල් ගෙවීම සිදු කරන්න." data-en="Pay cash after your design is completed.">
                        ඔබේ ඩිසයිනය සම්පූර්ණ වූ පසු මුදල් ගෙවීම සිදු කරන්න.
                    </p>
                </div>
                
                <!-- Card Payment Details -->
                <div id="cardDetails" class="payment-details">
                    <h4 data-si="Card Payment" data-en="Card Payment">Card Payment</h4>
                    <p data-si="Card payment gateway එකක් ඉදිරියේදී එකතු කරනු ලැබේ." data-en="Card payment gateway will be added soon.">
                        Card payment gateway එකක් ඉදිරියේදී එකතු කරනු ලැබේ.
                    </p>
                </div>
                
                <!-- Action Buttons -->
                <div class="payment-actions">
                    <button type="button" class="back-btn" onclick="goBack()" data-si="ආපසු යන්න" data-en="Go Back">
                        <i class="fas fa-arrow-left"></i> ආපසු යන්න
                    </button>
                    <button type="button" class="submit-btn" onclick="submitPayment()" data-si="ගෙවීම සහ ඇණවුම තහවුරු කරන්න" data-en="Confirm Payment & Submit Order">
                        <i class="fas fa-check-circle"></i> ගෙවීම සහ ඇණවුම තහවුරු කරන්න
                    </button>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
// Include footer
include 'includes/footer.php';
?>

