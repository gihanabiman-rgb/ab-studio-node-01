/**
 * AB Studio - Payment Page JavaScript
 * 
 * This file contains the JavaScript functionality for the payment page.
 * Includes: order data loading, payment method selection, receipt upload, and submission.
 * Enhanced version with robust error handling and data validation.
 */

// ==========================================
// GLOBAL VARIABLES
// ==========================================
let orderData = null;
let selectedFile = null;
const MAX_FILE_SIZE = 5 * 1024 * 1024; // 5MB in bytes

// ==========================================
// INITIALIZATION
// ==========================================
document.addEventListener('DOMContentLoaded', function() {
    // Load order data from sessionStorage immediately
    loadOrderData();
    
    // Initialize payment method selection
    initPaymentMethods();
    
    // Initialize form submission
    initFormSubmission();
    
    // Log initialization for debugging
    console.log('Payment page initialized');
});

// ==========================================
// ORDER DATA LOADING - ENHANCED
// ==========================================
function loadOrderData() {
    try {
        const storedData = sessionStorage.getItem('orderData');
        const urlParams = new URLSearchParams(window.location.search);
        const orderIdFromUrl = urlParams.get('order');
        
        if (storedData) {
            // Parse the stored data with error handling
            try {
                orderData = JSON.parse(storedData);
                console.log('Order data loaded from sessionStorage:', orderData);
                
                // Validate required fields
                if (!validateOrderData(orderData)) {
                    showError('Invalid order data. Please go back and complete the form again.');
                    disableForm();
                    return;
                }
                
                displayOrderSummary();
                updateSummaryField('summaryTrackingId', 'Generating...');
                ensureServerOrderId().catch((error) => {
                    console.error('Error generating tracking ID:', error);
                    updateSummaryField('summaryTrackingId', '-');
                    showError(error.message || 'Unable to generate tracking ID right now.');
                });
            } catch (parseError) {
                console.error('Error parsing order data:', parseError);
                showError('Error reading order data. Please go back and place your order again.');
                disableForm();
            }
        } else if (orderIdFromUrl) {
            // Try to load order from URL parameter
            loadOrderFromServer(orderIdFromUrl);
        } else {
            // No order data found
            console.warn('No order data found in sessionStorage or URL');
            showError('No order data found. Please go back and place an order first.');
            disableForm();
        }
    } catch (error) {
        console.error('Error accessing sessionStorage:', error);
        showError('Unable to access browser storage. Please enable cookies and try again.');
        disableForm();
    }
}

// Load order from server by ID
async function loadOrderFromServer(orderId) {
    try {
        const response = await fetch(`api/get-orders.php?search=${encodeURIComponent(orderId)}`);
        const data = await response.json();
        
        if (data.success && data.data.length > 0) {
            const order = data.data[0];
            orderData = {
                fullName: order.customer_name,
                phone: order.phone,
                email: order.email,
                designSize: order.design_size,
                coverDetails: order.design_details,
                printMood: order.print_mood,
                fileFormat: order.file_format,
                deliveryMethod: order.delivery_method,
                service: order.service,
                price: order.price,
                orderId: order.order_id,
                _serverSaved: true
            };
            
            displayOrderSummary();
        } else {
            showError('Order not found. Please go back and place an order first.');
            disableForm();
        }
    } catch (error) {
        console.error('Error loading order:', error);
        showError('Error loading order data. Please try again.');
        disableForm();
    }
}

// Validate order data structure
function validateOrderData(data) {
    if (!data || typeof data !== 'object') return false;
    
    // Check required fields
    const requiredFields = ['fullName', 'phone', 'email'];
    for (const field of requiredFields) {
        if (!data[field] || typeof data[field] !== 'string' || data[field].trim() === '') {
            console.warn(`Missing or invalid required field: ${field}`);
            return false;
        }
    }
    
    return true;
}

function displayOrderSummary() {
    if (!orderData) {
        console.warn('Cannot display order summary: orderData is null');
        return;
    }
    
    // Update service name
    const serviceNameEl = document.getElementById('serviceName');
    if (serviceNameEl) {
        serviceNameEl.textContent = orderData.service || 'Custom Design';
    }
    
    // Update price
    const priceValueEl = document.getElementById('priceValue');
    if (priceValueEl) {
        const price = parseFloat(orderData.price) || 1000;
        priceValueEl.textContent = 'LKR ' + price.toLocaleString();
    }
    
    // Update summary details
    updateSummaryField('summaryService', orderData.service || 'Custom Design');
    updateSummaryField('summaryName', orderData.fullName || 'N/A');
    updateSummaryField('summaryEmail', orderData.email || 'N/A');
    updateSummaryField('summaryPhone', orderData.phone || 'N/A');
    updateSummaryField('summaryDetails', orderData.designSize || 'Standard Size');
    updateSummaryField('summaryTrackingId', orderData.orderId || '-');
    
    const subtotal = parseFloat(orderData.price) || 1000;
    updateSummaryField('subtotal', 'LKR ' + subtotal.toLocaleString());
    
    console.log('Order summary displayed successfully');
}

function copyTrackingId() {
    const trackingId = orderData?.orderId || document.getElementById('summaryTrackingId')?.textContent;
    if (!trackingId || trackingId === '-') {
        showError('Tracking ID is being generated. Please wait a moment and try again.');
        return;
    }

    navigator.clipboard.writeText(trackingId)
        .then(() => {
            if (typeof Toast !== 'undefined') {
                Toast.success(`Tracking ID copied: ${trackingId}`, 'Copied');
            }
        })
        .catch(() => {
            showError('Unable to copy Tracking ID. Please copy manually.');
        });
}

function updateSummaryField(fieldId, value) {
    const field = document.getElementById(fieldId);
    if (field) {
        field.textContent = value;
    }
}

// ==========================================
// PAYMENT METHODS
// ==========================================
function initPaymentMethods() {
    const paymentOptions = document.querySelectorAll('input[name="paymentMethod"]');
    
    paymentOptions.forEach(option => {
        option.addEventListener('change', function() {
            showPaymentDetails(this.value);
        });
    });
    
    // Show default payment method
    showPaymentDetails('bank_transfer');
}

function showPaymentDetails(method) {
    // Hide all payment details
    document.querySelectorAll('.payment-details').forEach(el => {
        el.classList.remove('show');
    });
    
    // Show selected payment details
    const detailsMap = {
        'bank_transfer': 'bankDetails',
        'cash': 'cashDetails',
        'card': 'cardDetails'
    };
    
    const detailsId = detailsMap[method];
    if (detailsId) {
        const detailsEl = document.getElementById(detailsId);
        if (detailsEl) {
            detailsEl.classList.add('show');
        }
    }
    
    // Show/hide upload section based on payment method
    const uploadSection = document.getElementById('uploadSection');
    if (uploadSection) {
        uploadSection.style.display = method === 'bank_transfer' ? 'block' : 'none';
    }
}

// ==========================================
// FILE UPLOAD
// ==========================================
function validateAndPreviewFile(input) {
    const file = input.files[0];
    
    if (!file) return;
    
    // Check file size (5MB limit)
    if (file.size > MAX_FILE_SIZE) {
        showError('File size exceeds 5MB limit. Please choose a smaller file.');
        input.value = '';
        return;
    }
    
    // Check file type (images and PDF)
    const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp', 'application/pdf'];
    if (!allowedTypes.includes(file.type)) {
        showError('Invalid file type. Please upload JPG, PNG, WebP, or PDF files only.');
        input.value = '';
        return;
    }
    
    selectedFile = file;
    displayFileInfo(file);
    hideError();
    
    // Show success toast
    if (typeof Toast !== 'undefined') {
        Toast.success('Receipt selected successfully', 'Upload Complete');
    }
}

function displayFileInfo(file) {
    const fileList = document.getElementById('fileList');
    const fileName = document.getElementById('fileName');
    const fileSize = document.getElementById('fileSize');
    
    if (fileList && fileName && fileSize) {
        fileName.textContent = file.name;
        fileSize.textContent = formatFileSize(file.size);
        fileList.style.display = 'block';
    }
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

function removeFile() {
    selectedFile = null;
    
    const fileInput = document.getElementById('receiptFile');
    const fileList = document.getElementById('fileList');
    
    if (fileInput) fileInput.value = '';
    if (fileList) fileList.style.display = 'none';
}

// ==========================================
// FORM SUBMISSION - FIXED VERSION
// ==========================================
function initFormSubmission() {
    // Form submission is handled by the submitPayment function
}

async function submitPayment() {
    // Hide previous messages
    hideError();
    hideSuccess();
    
    // Validate order data exists
    if (!orderData) {
        showError('Order data not found. Please go back and complete the order form.');
        return;
    }
    
    // Get selected payment method
    const selectedMethod = document.querySelector('input[name="paymentMethod"]:checked');
    if (!selectedMethod) {
        showError('Please select a payment method.');
        return;
    }
    
    const paymentMethod = selectedMethod.value;
    
    // Validate based on payment method
    if (paymentMethod === 'bank_transfer' && !selectedFile) {
        showError('Please upload your payment receipt for bank transfer.');
        return;
    }
    
    // Disable submit button and show loading
    const submitBtn = document.querySelector('.submit-btn');
    if (submitBtn) {
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner"></span> Processing...';
    }
    
    try {
        // Step 1: Ensure order is created in DB and tracking ID is assigned
        const orderId = await ensureServerOrderId();
        if (!orderId) {
            throw new Error('Failed to create order tracking ID. Please try again.');
        }
        
        // Step 2: Upload receipt if bank transfer
        let receiptUrl = null;
        if (selectedFile && paymentMethod === 'bank_transfer') {
            const uploadResponse = await uploadReceipt(orderId, selectedFile);
            if (!uploadResponse.success) {
                throw new Error(uploadResponse.message || 'Failed to upload receipt');
            }
            receiptUrl = uploadResponse.receipt_url;
        }
        
        // Step 3: Create payment record
        const paymentResponse = await createPaymentRecord(orderId, orderData.price, paymentMethod, receiptUrl);
        if (!paymentResponse.success) {
            throw new Error(paymentResponse.message || 'Failed to create payment record');
        }
        
        // Show success message
        showSuccess('Order placed successfully! Your Order ID is: ' + orderId);
        
        if (typeof Toast !== 'undefined') {
            Toast.success('Order placed successfully! Your Order ID is: ' + orderId, 'Order Confirmed', 5000);
        }
        
        // Clear session storage
        sessionStorage.removeItem('orderData');
        
        // Re-enable button
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-check-circle"></i> Confirm Payment & Submit Order';
        }
        
        // Redirect to home after 3 seconds
        setTimeout(() => {
            window.location.href = 'index.php';
        }, 3000);
        
    } catch (error) {
        console.error('Error processing order:', error);
        
        const errorMessage = error.message || 'Error processing order. Please try again.';
        
        if (typeof Toast !== 'undefined') {
            Toast.error(errorMessage, 'Error');
        }
        showError(errorMessage);
        
        // Re-enable button
        if (submitBtn) {
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-check-circle"></i> Confirm Payment & Submit Order';
        }
    }
}

// Save order to server
async function saveOrderToServer() {
    const response = await fetch('api/save-order.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify(orderData)
    });

    const rawText = await response.text();
    let data = null;

    try {
        data = JSON.parse(rawText);
    } catch (parseError) {
        throw new Error('Order API returned invalid response. Check server logs for /api/save-order.php');
    }

    if (!response.ok) {
        throw new Error(data.message || `Order save failed (HTTP ${response.status})`);
    }

    return data;
}

async function ensureServerOrderId() {
    if (!orderData) return null;
    if (orderData._serverSaved && orderData.orderId) {
        return orderData.orderId;
    }

    const orderResponse = await saveOrderToServer();
    if (!orderResponse.success || !orderResponse.order_id) {
        throw new Error(orderResponse.message || 'Failed to save order');
    }

    orderData.orderId = orderResponse.order_id;
    orderData._serverSaved = true;
    sessionStorage.setItem('orderData', JSON.stringify(orderData));
    updateSummaryField('summaryTrackingId', orderData.orderId);

    return orderData.orderId;
}

// Upload receipt to server
async function uploadReceipt(orderId, file) {
    const formData = new FormData();
    formData.append('order_id', orderId);
    formData.append('receipt', file);
    
    const response = await fetch('api/upload-receipt.php', {
        method: 'POST',
        body: formData
    });
    
    return await response.json();
}

// Create payment record
async function createPaymentRecord(orderId, amount, method, receiptUrl) {
    const response = await fetch('api/save-payment.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({
            order_id: orderId,
            amount: amount,
            method: method,
            receipt_url: receiptUrl
        })
    });
    
    return await response.json();
}

// ==========================================
// MESSAGE DISPLAY
// ==========================================
function showError(message) {
    const errorEl = document.getElementById('errorMessage');
    if (errorEl) {
        errorEl.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + message;
        errorEl.classList.add('show');
    }
}

function hideError() {
    const errorEl = document.getElementById('errorMessage');
    if (errorEl) {
        errorEl.classList.remove('show');
    }
}

function showSuccess(message) {
    const successEl = document.getElementById('successMessage');
    if (successEl) {
        successEl.innerHTML = '<i class="fas fa-check-circle"></i> ' + message;
        successEl.classList.add('show');
    }
}

function hideSuccess() {
    const successEl = document.getElementById('successMessage');
    if (successEl) {
        successEl.classList.remove('show');
    }
}

// ==========================================
// UTILITY FUNCTIONS
// ==========================================
function disableForm() {
    const submitBtn = document.querySelector('.submit-btn');
    const inputs = document.querySelectorAll('input, select, button');
    
    inputs.forEach(input => {
        if (!input.classList.contains('back-btn')) {
            input.disabled = true;
        }
    });
    
    if (submitBtn) {
        submitBtn.textContent = 'Form Disabled - No Order Data';
        submitBtn.style.background = '#ccc';
    }
}

function goBack() {
    window.history.back();
}

// ==========================================
// EXPORTS
// ==========================================
window.validateAndPreviewFile = validateAndPreviewFile;
window.removeFile = removeFile;
window.submitPayment = submitPayment;
window.goBack = goBack;
window.copyTrackingId = copyTrackingId;

