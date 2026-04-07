/**
 * 
 * AB Studio - Admin Dashboard JavaScript
 * 
 * This file contains the JavaScript functionality for the admin dashboard.
 * Includes: authentication, data loading, and dashboard management.
 * Enhanced version with loading spinner and improved error handling.
 */

// ==========================================
// GLOBAL VARIABLES
// ==========================================
let currentAdmin = null;
let ordersData = [];
let usersData = [];
let paymentsData = [];
let portfolioData = [];
let serviceSettingsData = [];

// ==========================================
// INITIALIZATION
// ==========================================
document.addEventListener('DOMContentLoaded', function() {
    // Check PHP session first, then Firebase
    checkPHPSession();
});

// ==========================================
// AUTHENTICATION - FIXED VERSION
// ==========================================

/**
 * Check PHP Session First
 * This prevents the login loop by checking if user is already logged in via PHP
 */
async function checkPHPSession() {
    try {
        // Check if user is already logged in via PHP session
        const response = await fetch('api/check-session.php');
        const data = await response.json();
        
        if (data.success && data.is_logged_in && data.is_admin) {
            // User is logged in via PHP
            currentAdmin = {
                name: data.user_name,
                email: data.user_email,
                role: data.user_role
            };
            showDashboard();
            loadDashboardData();
        } else {
            // Check Firebase auth state as fallback
            initFirebaseAuth();
        }
    } catch (error) {
        console.log('PHP session check failed, falling back to Firebase:', error);
        initFirebaseAuth();
    }
}

/**
 * Initialize Firebase Authentication
 */
function initFirebaseAuth() {
    if (typeof firebase === 'undefined' || !firebase.auth) {
        console.error('Firebase not initialized');
        showLoginOverlay();
        return;
    }
    
    firebase.auth().onAuthStateChanged((user) => {
        if (user) {
            // Check if user is admin
            checkAdminRole(user.uid);
        } else {
            showLoginOverlay();
        }
    });
}

function checkAdminRole(uid) {
    firebase.firestore().collection('users').doc(uid).get()
        .then((doc) => {
            if (doc.exists && doc.data().role === 'admin') {
                currentAdmin = doc.data();
                showDashboard();
                loadDashboardData();
            } else {
                // Not an admin, sign out
                firebase.auth().signOut();
                showLoginError('Access denied. Admin privileges required.');
            }
        })
        .catch((error) => {
            console.error('Error checking admin role:', error);
            showLoginError('Error verifying credentials. Please try again.');
        });
}

/**
 * Handle Admin Login - FIXED VERSION
 * Prevents default form submission and uses both Firebase and PHP Authentication
 * Shows loading spinner during authentication process
 * 
 * @param {Event} event - Form submit event
 */
function handleLogin(event) {
    // CRITICAL: Prevent default form submission
    if (event) {
        event.preventDefault();
        event.stopPropagation();
    }
    
    const emailInput = document.getElementById('adminEmail');
    const passwordInput = document.getElementById('adminPassword');
    const loginBtn = document.querySelector('#adminLoginForm button[type="button"]');
    const errorDiv = document.getElementById('loginError');
    
    // Get input values
    const email = emailInput ? emailInput.value.trim() : '';
    const password = passwordInput ? passwordInput.value : '';
    
    // Clear previous errors
    if (errorDiv) {
        errorDiv.textContent = '';
    }
    
    // Validate inputs
    if (!email || !password) {
        if (errorDiv) {
            errorDiv.textContent = 'Please enter both email and password.';
        }
        return false;
    }
    
    // Validate email format
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        if (errorDiv) {
            errorDiv.textContent = 'Please enter a valid email address.';
        }
        return false;
    }
    
    // Show loading state on button
    if (loginBtn) {
        setLoadingState(loginBtn, true);
    }
    
    // Try PHP login first
    loginWithPHP(email, password)
        .then((result) => {
            if (result.success) {
                // PHP login successful
                currentAdmin = result.user;
                showDashboard();
                loadDashboardData();
                
                // Also try Firebase login for sync
                if (typeof firebase !== 'undefined' && firebase.auth) {
                    firebase.auth().signInWithEmailAndPassword(email, password)
                        .catch((error) => {
                            console.log('Firebase login (optional) failed:', error);
                        });
                }
            } else {
                // PHP login failed, try Firebase
                return loginWithFirebase(email, password);
            }
        })
        .catch((error) => {
            console.error('Login error:', error);
            showLoginError('Login failed. Please try again.');
        })
        .finally(() => {
            // Always remove loading state
            if (loginBtn) {
                setLoadingState(loginBtn, false);
            }
        });
    
    return false;
}

/**
 * Login with PHP backend
 */
async function loginWithPHP(email, password) {
    try {
        const response = await fetch('api/php-login.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json'
            },
            body: JSON.stringify({ email, password })
        });
        
        return await response.json();
    } catch (error) {
        console.error('PHP login error:', error);
        return { success: false };
    }
}

/**
 * Login with Firebase
 */
function loginWithFirebase(email, password) {
    if (typeof firebase === 'undefined' || !firebase.auth) {
        showLoginError('Authentication service unavailable.');
        return Promise.resolve();
    }
    
    return firebase.auth().signInWithEmailAndPassword(email, password)
        .then((userCredential) => {
            // Login successful
            console.log('Admin login successful:', userCredential.user.email);
            
            // Clear form
            const emailInput = document.getElementById('adminEmail');
            const passwordInput = document.getElementById('adminPassword');
            if (emailInput) emailInput.value = '';
            if (passwordInput) passwordInput.value = '';
            
            // The auth state listener will handle the rest
        })
        .catch((error) => {
            console.error('Login error:', error);
            
            let errorMessage = 'Login failed: ';
            switch (error.code) {
                case 'auth/user-not-found':
                    errorMessage += 'User not found. Please check your email.';
                    break;
                case 'auth/wrong-password':
                    errorMessage += 'Incorrect password.';
                    break;
                case 'auth/invalid-email':
                    errorMessage += 'Invalid email format.';
                    break;
                case 'auth/too-many-requests':
                    errorMessage += 'Too many failed attempts. Please try again later.';
                    break;
                case 'auth/user-disabled':
                    errorMessage += 'This account has been disabled.';
                    break;
                case 'auth/invalid-credential':
                    errorMessage += 'Invalid email or password.';
                    break;
                default:
                    errorMessage += error.message;
            }
            
            showLoginError(errorMessage);
        });
}

/**
 * Set loading state on a button
 * Shows spinner and disables the button
 * 
 * @param {HTMLElement} button - The button element
 * @param {boolean} isLoading - Whether to show loading state
 */
function setLoadingState(button, isLoading) {
    if (isLoading) {
        button.disabled = true;
        button.dataset.originalText = button.innerHTML;
        button.innerHTML = '<span class="btn-spinner"></span> Logging in...';
        button.classList.add('loading');
    } else {
        button.disabled = false;
        button.innerHTML = button.dataset.originalText || 'Login to Dashboard';
        button.classList.remove('loading');
    }
}

function handleLogout() {
    // Logout from PHP
    fetch('logout.php')
        .then(() => {
            // Also logout from Firebase
            if (typeof firebase !== 'undefined' && firebase.auth) {
                return firebase.auth().signOut();
            }
        })
        .then(() => {
            currentAdmin = null;
            showLoginOverlay();
            if (typeof Toast !== 'undefined') {
                Toast.success('Logged out successfully', 'Success');
            }
        })
        .catch((error) => {
            console.error('Logout error:', error);
            if (typeof Toast !== 'undefined') {
                Toast.error('Logout failed. Please try again.', 'Error');
            }
        });
}

function showLoginOverlay() {
    const loginOverlay = document.getElementById('loginOverlay');
    const dashboard = document.getElementById('dashboard');
    
    if (loginOverlay) {
        loginOverlay.style.display = 'flex';
        // Add fade-in animation
        loginOverlay.style.opacity = '0';
        setTimeout(() => {
            loginOverlay.style.transition = 'opacity 0.3s ease';
            loginOverlay.style.opacity = '1';
        }, 10);
    }
    if (dashboard) {
        dashboard.style.display = 'none';
    }
}

function showLoginError(message) {
    const errorDiv = document.getElementById('loginError');
    if (errorDiv) {
        errorDiv.textContent = message;
        // Add shake animation
        errorDiv.style.animation = 'shake 0.5s ease';
        setTimeout(() => {
            errorDiv.style.animation = '';
        }, 500);
    }
}

function showDashboard() {
    const loginOverlay = document.getElementById('loginOverlay');
    const dashboard = document.getElementById('dashboard');
    
    if (loginOverlay) {
        loginOverlay.style.opacity = '0';
        setTimeout(() => {
            loginOverlay.style.display = 'none';
        }, 300);
    }
    if (dashboard) {
        dashboard.style.display = 'block';
        // Add fade-in animation
        dashboard.style.opacity = '0';
        setTimeout(() => {
            dashboard.style.transition = 'opacity 0.4s ease';
            dashboard.style.opacity = '1';
        }, 10);
    }
    
    // Update admin info
    if (currentAdmin) {
        const adminNameEl = document.getElementById('adminName');
        const adminEmailEl = document.getElementById('adminEmailDisplay');
        
        if (adminNameEl) {
            adminNameEl.textContent = currentAdmin.name || 'Admin';
        }
        if (adminEmailEl) {
            adminEmailEl.textContent = currentAdmin.email || '';
        }
    }
}

// ==========================================
// LOADING STATES
// ==========================================
function showSkeletonLoader(containerId, rows = 3) {
    const container = document.getElementById(containerId);
    if (!container) return;
    
    let skeletonHTML = '<div class="skeleton-loader">';
    for (let i = 0; i < rows; i++) {
        skeletonHTML += `
            <div class="skeleton-row">
                <div class="skeleton-cell" style="width: 20%;"></div>
                <div class="skeleton-cell" style="width: 25%;"></div>
                <div class="skeleton-cell" style="width: 20%;"></div>
                <div class="skeleton-cell" style="width: 15%;"></div>
                <div class="skeleton-cell" style="width: 20%;"></div>
            </div>
        `;
    }
    skeletonHTML += '</div>';
    
    container.innerHTML = skeletonHTML;
}

function showStatsSkeleton() {
    const statsGrid = document.querySelector('.stats-grid');
    if (!statsGrid) return;
    
    statsGrid.innerHTML = `
        <div class="stat-card skeleton-stat">
            <div class="skeleton-icon"></div>
            <div class="skeleton-number"></div>
            <div class="skeleton-label"></div>
        </div>
        <div class="stat-card skeleton-stat">
            <div class="skeleton-icon"></div>
            <div class="skeleton-number"></div>
            <div class="skeleton-label"></div>
        </div>
        <div class="stat-card skeleton-stat">
            <div class="skeleton-icon"></div>
            <div class="skeleton-number"></div>
            <div class="skeleton-label"></div>
        </div>
        <div class="stat-card skeleton-stat">
            <div class="skeleton-icon"></div>
            <div class="skeleton-number"></div>
            <div class="skeleton-label"></div>
        </div>
    `;
}

// ==========================================
// DASHBOARD DATA LOADING
// ==========================================
function loadDashboardData() {
    showStatsSkeleton();
    showSkeletonLoader('recentOrdersContent', 5);
    showSkeletonLoader('ordersContent', 5);
    showSkeletonLoader('paymentsContent', 5);
    showSkeletonLoader('usersContent', 5);
    showSkeletonLoader('portfolioContent', 4);
    showSkeletonLoader('serviceSettingsContent', 4);
    
    loadStats();
    loadRecentOrders();
    loadAllOrders();
    loadPayments();
    loadUsers();
    loadPortfolio();
    loadServiceSettings();
}

function loadStats() {
    // Try PHP backend first
    fetch('api/get-stats.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                updateStatsDisplay(data.data);
            } else {
                // Fallback to Firebase
                loadStatsFromFirebase();
            }
        })
        .catch(() => {
            // Fallback to Firebase
            loadStatsFromFirebase();
        });
}

function updateStatsDisplay(stats) {
    const totalOrdersEl = document.getElementById('totalOrders');
    const totalRevenueEl = document.getElementById('totalRevenue');
    const pendingPaymentsEl = document.getElementById('pendingPayments');
    const totalUsersEl = document.getElementById('totalUsers');
    
    if (totalOrdersEl) totalOrdersEl.textContent = stats.total_orders || 0;
    if (totalRevenueEl) totalRevenueEl.textContent = 'LKR ' + (stats.total_revenue || 0).toLocaleString();
    if (pendingPaymentsEl) pendingPaymentsEl.textContent = stats.pending_payments || 0;
    if (totalUsersEl) totalUsersEl.textContent = stats.total_users || 0;
}

function loadStatsFromFirebase() {
    if (typeof firebase === 'undefined' || !firebase.firestore) {
        console.error('Firebase not available');
        return;
    }
    
    // Load orders count
    firebase.firestore().collection('orders').get()
        .then((snapshot) => {
            const totalOrdersEl = document.getElementById('totalOrders');
            if (totalOrdersEl) {
                totalOrdersEl.textContent = snapshot.size;
            }
            
            // Calculate total revenue from completed orders only
            let totalRevenue = 0;
            snapshot.forEach((doc) => {
                const order = doc.data();
                if (order.status === 'Completed') {
                    totalRevenue += parseFloat(order.price) || 0;
                }
            });
            
            const totalRevenueEl = document.getElementById('totalRevenue');
            if (totalRevenueEl) {
                totalRevenueEl.textContent = 'LKR ' + totalRevenue.toLocaleString();
            }
        })
        .catch((error) => {
            console.error('Error loading orders stats:', error);
        });
    
    // Load pending payments
    firebase.firestore().collection('payments')
        .where('status', '==', 'pending')
        .get()
        .then((snapshot) => {
            const pendingPaymentsEl = document.getElementById('pendingPayments');
            if (pendingPaymentsEl) {
                pendingPaymentsEl.textContent = snapshot.size;
            }
        })
        .catch((error) => {
            console.error('Error loading pending payments:', error);
        });
    
    // Load users count
    firebase.firestore().collection('users').get()
        .then((snapshot) => {
            const totalUsersEl = document.getElementById('totalUsers');
            if (totalUsersEl) {
                totalUsersEl.textContent = snapshot.size;
            }
        })
        .catch((error) => {
            console.error('Error loading users stats:', error);
        });
}

function loadRecentOrders() {
    const container = document.getElementById('recentOrdersContent');
    
    // Try PHP backend first
    fetch('api/get-orders.php?limit=5')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderOrdersTable(container, data.data, false);
            } else {
                loadOrdersFromFirebase(container);
            }
        })
        .catch(() => {
            loadOrdersFromFirebase(container);
        });
}

function loadAllOrders() {
    const container = document.getElementById('ordersContent');
    
    // Try PHP backend first
    fetch('api/get-orders.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderOrdersTable(container, data.data, true);
            } else {
                loadAllOrdersFromFirebase(container);
            }
        })
        .catch(() => {
            loadAllOrdersFromFirebase(container);
        });
}

function renderOrdersTable(container, orders, showActions = true) {
    if (!container) return;
    
    if (orders.length === 0) {
        container.innerHTML = '<div class="empty-state"><i class="fas fa-inbox"></i><p>No orders yet</p></div>';
        return;
    }
    
    let html = '<table class="data-table"><thead><tr><th>Tracking ID</th><th>Order Ref</th><th>Customer</th><th>Service</th><th>Amount</th><th>Status</th>';
    if (showActions) {
        html += '<th>Date</th><th>Actions</th>';
    }
    html += '</tr></thead><tbody>';
    
    orders.forEach((order) => {
        const statusClass = getStatusClass(order.status);
        const date = order.created_at ? new Date(order.created_at).toLocaleDateString() : 'N/A';
        
        const trackingId = order.order_id || order.id || 'N/A';
        const orderRef = order.id || '-';

        html += `
            <tr>
                <td>${trackingId}</td>
                <td>${orderRef}</td>
                <td>${order.customer_name || order.customerName || 'N/A'}</td>
                <td>${order.service || 'N/A'}</td>
                <td>LKR ${order.price || 0}</td>
                <td><span class="status ${statusClass}">${order.status || 'Pending'}</span></td>
        `;
        
        if (showActions) {
            html += `
                <td>${date}</td>
                <td>
                    <button class="btn btn-primary" onclick="viewOrder('${trackingId}')">View</button>
                    <button class="btn btn-success" onclick="updateOrderStatus('${trackingId}', 'Completed')">Complete</button>
                </td>
            `;
        }
        
        html += '</tr>';
    });
    
    html += '</tbody></table>';
    container.innerHTML = html;
}

function loadOrdersFromFirebase(container) {
    if (typeof firebase === 'undefined' || !firebase.firestore) return;
    
    firebase.firestore().collection('orders')
        .orderBy('createdAt', 'desc')
        .limit(5)
        .get()
        .then((snapshot) => {
            const orders = [];
            snapshot.forEach((doc) => {
                orders.push({ id: doc.id, ...doc.data() });
            });
            renderOrdersTable(container, orders, false);
        })
        .catch((error) => {
            console.error('Error loading recent orders:', error);
            container.innerHTML = '<p class="error">Error loading orders</p>';
        });
}

function loadAllOrdersFromFirebase(container) {
    if (typeof firebase === 'undefined' || !firebase.firestore) return;
    
    firebase.firestore().collection('orders')
        .orderBy('createdAt', 'desc')
        .get()
        .then((snapshot) => {
            const orders = [];
            snapshot.forEach((doc) => {
                orders.push({ id: doc.id, ...doc.data() });
            });
            renderOrdersTable(container, orders, true);
        })
        .catch((error) => {
            console.error('Error loading orders:', error);
            container.innerHTML = '<p class="error">Error loading orders</p>';
        });
}

function loadPayments() {
    const container = document.getElementById('paymentsContent');
    
    // Try PHP backend first
    fetch('api/get-payments.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderPaymentsTable(container, data.data);
            } else {
                loadPaymentsFromFirebase(container);
            }
        })
        .catch(() => {
            loadPaymentsFromFirebase(container);
        });
}

function renderPaymentsTable(container, payments) {
    if (!container) return;
    
    if (payments.length === 0) {
        container.innerHTML = '<div class="empty-state"><i class="fas fa-inbox"></i><p>No payments yet</p></div>';
        return;
    }
    
    let html = '<table class="data-table"><thead><tr><th>Payment ID</th><th>Order ID</th><th>Amount</th><th>Method</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead><tbody>';
    
    payments.forEach((payment) => {
        const statusClass = getStatusClass(payment.status);
        const date = payment.created_at ? new Date(payment.created_at).toLocaleDateString() : 'N/A';
        
        html += `
            <tr>
                <td>${payment.payment_id || payment.id}</td>
                <td>${payment.order_id || 'N/A'}</td>
                <td>LKR ${payment.amount || 0}</td>
                <td>${payment.method || 'N/A'}</td>
                <td><span class="status ${statusClass}">${payment.status || 'Pending'}</span></td>
                <td>${date}</td>
                <td>
                    <button class="btn btn-success" onclick="approvePayment('${payment.payment_id || payment.id}')">Approve</button>
                    <button class="btn btn-danger" onclick="rejectPayment('${payment.payment_id || payment.id}')">Reject</button>
                </td>
            </tr>
        `;
    });
    
    html += '</tbody></table>';
    container.innerHTML = html;
}

function loadPaymentsFromFirebase(container) {
    if (typeof firebase === 'undefined' || !firebase.firestore) return;
    
    firebase.firestore().collection('payments')
        .orderBy('createdAt', 'desc')
        .get()
        .then((snapshot) => {
            const payments = [];
            snapshot.forEach((doc) => {
                payments.push({ id: doc.id, ...doc.data() });
            });
            renderPaymentsTable(container, payments);
        })
        .catch((error) => {
            console.error('Error loading payments:', error);
            container.innerHTML = '<p class="error">Error loading payments</p>';
        });
}

function loadUsers() {
    const container = document.getElementById('usersContent');
    
    // Try PHP backend first
    fetch('api/get-users.php')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderUsersTable(container, data.data);
            } else {
                loadUsersFromFirebase(container);
            }
        })
        .catch(() => {
            loadUsersFromFirebase(container);
        });
}

function renderUsersTable(container, users) {
    if (!container) return;
    
    if (users.length === 0) {
        container.innerHTML = '<div class="empty-state"><i class="fas fa-users"></i><p>No users yet</p></div>';
        return;
    }
    
    let html = '<table class="data-table"><thead><tr><th>Name</th><th>Email</th><th>Phone</th><th>Role</th><th>Joined</th></tr></thead><tbody>';
    
    users.forEach((user) => {
        const date = user.created_at ? new Date(user.created_at).toLocaleDateString() : 'N/A';
        
        html += `
            <tr>
                <td>${user.full_name || user.name || 'N/A'}</td>
                <td>${user.email || 'N/A'}</td>
                <td>${user.phone || 'N/A'}</td>
                <td><span class="status ${user.role === 'admin' ? 'completed' : 'pending'}">${user.role || 'customer'}</span></td>
                <td>${date}</td>
            </tr>
        `;
    });
    
    html += '</tbody></table>';
    container.innerHTML = html;
}

function loadUsersFromFirebase(container) {
    if (typeof firebase === 'undefined' || !firebase.firestore) return;
    
    firebase.firestore().collection('users')
        .orderBy('createdAt', 'desc')
        .get()
        .then((snapshot) => {
            const users = [];
            snapshot.forEach((doc) => {
                users.push({ id: doc.id, ...doc.data() });
            });
            renderUsersTable(container, users);
        })
        .catch((error) => {
            console.error('Error loading users:', error);
            container.innerHTML = '<p class="error">Error loading users</p>';
        });
}

// ==========================================
// PORTFOLIO MANAGEMENT
// ==========================================
function loadPortfolio() {
    const container = document.getElementById('portfolioContent');
    
    // Try PHP backend first
    fetch('api/get-portfolio.php?admin=1')
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                renderPortfolioGrid(container, data.data);
            } else {
                loadPortfolioFromFirebase(container);
            }
        })
        .catch(() => {
            loadPortfolioFromFirebase(container);
        });
}

function renderPortfolioGrid(container, items) {
    if (!container) return;
    
    if (items.length === 0) {
        container.innerHTML = '<div class="empty-state"><i class="fas fa-images"></i><p>No portfolio items yet</p></div>';
        return;
    }
    
    let html = '<div class="portfolio-grid-admin">';
    
    items.forEach((item) => {
        html += `
            <div class="portfolio-item-admin">
                <img src="${item.thumbnail_url || item.image_url}" alt="${item.title}">
                <div class="portfolio-item-info">
                    <span class="category">${item.category}</span>
                    <h4>${item.title}</h4>
                    <p>${item.description || ''}</p>
                    <div class="portfolio-item-actions">
                        <button class="btn btn-primary" onclick="viewPortfolioItem('${item.portfolio_id || item.id}')">
                            <i class="fas fa-eye"></i> View
                        </button>
                        <button class="btn btn-danger" onclick="deletePortfolioItem('${item.portfolio_id || item.id}')">
                            <i class="fas fa-trash"></i> Delete
                        </button>
                    </div>
                </div>
            </div>
        `;
    });
    
    html += '</div>';
    container.innerHTML = html;
}

function loadPortfolioFromFirebase(container) {
    if (typeof firebase === 'undefined' || !firebase.firestore) return;
    
    firebase.firestore().collection('portfolio')
        .orderBy('displayOrder', 'asc')
        .get()
        .then((snapshot) => {
            const items = [];
            snapshot.forEach((doc) => {
                items.push({ id: doc.id, ...doc.data() });
            });
            renderPortfolioGrid(container, items);
        })
        .catch((error) => {
            console.error('Error loading portfolio:', error);
            container.innerHTML = '<p class="error">Error loading portfolio</p>';
        });
}

function handlePortfolioUpload(event) {
    event.preventDefault();
    
    const form = document.getElementById('portfolioUploadForm');
    const formData = new FormData(form);
    
    const submitBtn = form.querySelector('button[type="submit"]');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner"></span> Uploading...';
    
    fetch('api/portfolio-upload.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Toast.success('Portfolio item uploaded successfully!', 'Success');
            form.reset();
            document.getElementById('imagePreview').innerHTML = '';
            loadPortfolio();
        } else {
            Toast.error(data.message || 'Upload failed', 'Error');
        }
    })
    .catch(error => {
        console.error('Upload error:', error);
        Toast.error('An error occurred during upload.', 'Error');
    })
    .finally(() => {
        submitBtn.disabled = false;
        submitBtn.innerHTML = '<i class="fas fa-upload"></i> Upload';
    });
}

function previewPortfolioImage(input) {
    const preview = document.getElementById('imagePreview');
    
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
        };
        
        reader.readAsDataURL(input.files[0]);
    }
}

function deletePortfolioItem(portfolioId) {
    if (!confirm('Are you sure you want to delete this portfolio item?')) {
        return;
    }
    
    fetch('api/delete-portfolio.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ portfolio_id: portfolioId })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Toast.success('Portfolio item deleted successfully!', 'Success');
            loadPortfolio();
        } else {
            Toast.error(data.message || 'Delete failed', 'Error');
        }
    })
    .catch(error => {
        console.error('Delete error:', error);
        Toast.error('An error occurred during deletion.', 'Error');
    });
}

function viewPortfolioItem(portfolioId) {
    // Open portfolio item in a modal or new window
    const item = portfolioData.find(p => p.portfolio_id === portfolioId || p.id === portfolioId);
    if (item) {
        window.open(item.image_url, '_blank');
    }
}

// ==========================================
// SERVICE SETTINGS MANAGEMENT
// ==========================================
function loadServiceSettings() {
    const container = document.getElementById('serviceSettingsContent');
    if (!container) return;

    fetch('api/get-service-settings.php')
        .then(response => response.json())
        .then(data => {
            if (!data.success || !Array.isArray(data.data)) {
                container.innerHTML = '<p class="error">Failed to load service settings.</p>';
                return;
            }

            serviceSettingsData = data.data;
            renderServiceSettings();
        })
        .catch((error) => {
            console.error('Error loading service settings:', error);
            container.innerHTML = '<p class="error">Error loading service settings.</p>';
        });
}

function renderServiceSettings() {
    const container = document.getElementById('serviceSettingsContent');
    if (!container) return;

    if (!serviceSettingsData.length) {
        container.innerHTML = '<p>No service settings found.</p>';
        return;
    }

    container.innerHTML = `
        <div class="service-settings-grid">
            ${serviceSettingsData.map((service, idx) => `
                <div class="service-setting-row">
                    <h4>${service.name || 'Service'}</h4>
                    <input type="number" min="0" step="1" data-key="base_price" data-index="${idx}" value="${Number(service.base_price || 0)}" placeholder="Base price">
                    <input type="text" data-key="image_url" data-index="${idx}" value="${service.image_url || ''}" placeholder="Image URL">
                </div>
            `).join('')}
        </div>
    `;
}

function collectServiceSettingsFromUI() {
    const rows = [...document.querySelectorAll('#serviceSettingsContent .service-setting-row')];
    return rows.map((row, index) => {
        const baseInput = row.querySelector('input[data-key="base_price"]');
        const imageInput = row.querySelector('input[data-key="image_url"]');
        return {
            ...serviceSettingsData[index],
            base_price: parseFloat(baseInput?.value || '0') || 0,
            image_url: (imageInput?.value || '').trim()
        };
    });
}

function saveServiceSettings() {
    const payload = collectServiceSettingsFromUI();
    fetch('api/update-service-settings.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ services: payload })
    })
        .then(response => response.json())
        .then(data => {
            if (!data.success) {
                Toast.error(data.message || 'Failed to save service settings', 'Error');
                return;
            }
            serviceSettingsData = data.data || payload;
            renderServiceSettings();
            Toast.success('Service settings saved successfully', 'Success');
        })
        .catch((error) => {
            console.error('Error saving service settings:', error);
            Toast.error('Error saving service settings', 'Error');
        });
}

// ==========================================
// UTILITY FUNCTIONS
// ==========================================
function getStatusClass(status) {
    switch (status?.toLowerCase()) {
        case 'completed':
        case 'approved':
            return 'completed';
        case 'pending':
            return 'pending';
        case 'processing':
        case 'designing':
            return 'processing';
        case 'cancelled':
        case 'rejected':
            return 'cancelled';
        default:
            return 'pending';
    }
}

// ==========================================
// SECTION NAVIGATION
// ==========================================
function showSection(sectionName) {
    // Hide all sections
    document.querySelectorAll('.section').forEach(section => {
        section.classList.remove('active');
    });
    
    // Show selected section
    const selectedSection = document.getElementById(sectionName);
    if (selectedSection) {
        selectedSection.classList.add('active');
    }
    
    // Update menu active state
    document.querySelectorAll('.menu-link').forEach(link => {
        link.classList.remove('active');
        if (link.getAttribute('data-section') === sectionName) {
            link.classList.add('active');
        }
    });
}

// ==========================================
// ORDER ACTIONS
// ==========================================
function viewOrder(orderId) {
    // Open order details in a modal
    showOrderModal(orderId);
}

function showOrderModal(orderId) {
    // Create modal if not exists
    let modal = document.getElementById('orderModal');
    if (!modal) {
        modal = document.createElement('div');
        modal.id = 'orderModal';
        modal.className = 'modal-overlay';
        document.body.appendChild(modal);
    }
    
    // Fetch order details
    fetch(`api/get-orders.php?search=${encodeURIComponent(orderId)}`)
        .then(response => response.json())
        .then(data => {
            if (data.success && data.data.length > 0) {
                const order = data.data[0];
                modal.innerHTML = `
                    <div class="modal-content">
                        <div class="modal-header">
                            <h3>Order Details - ${order.order_id}</h3>
                            <button class="modal-close" onclick="closeOrderModal()">&times;</button>
                        </div>
                        <div class="modal-body">
                            <p><strong>Tracking ID:</strong> ${order.order_id || 'N/A'}</p>
                            <p><strong>Customer:</strong> ${order.customer_name}</p>
                            <p><strong>Email:</strong> ${order.email}</p>
                            <p><strong>Phone:</strong> ${order.phone}</p>
                            <p><strong>Service:</strong> ${order.service}</p>
                            <p><strong>Design Size:</strong> ${order.design_size}</p>
                            <p><strong>Design Details:</strong> ${order.design_details || 'N/A'}</p>
                            <p><strong>Print Mood:</strong> ${order.print_mood || 'N/A'}</p>
                            <p><strong>File Format:</strong> ${order.file_format}</p>
                            <p><strong>Delivery Method:</strong> ${order.delivery_method}</p>
                            <p><strong>Price:</strong> LKR ${order.price}</p>
                            <p><strong>Status:</strong> ${order.status}</p>
                            <p><strong>Created:</strong> ${new Date(order.created_at).toLocaleString()}</p>
                            ${order.receipt_url ? `<p><strong>Receipt:</strong> <a href="${order.receipt_url}" target="_blank">View Receipt</a></p>` : ''}
                        </div>
                        <div class="modal-footer">
                            <button class="btn btn-secondary" onclick="closeOrderModal()">Close</button>
                            <button class="btn btn-success" onclick="updateOrderStatus('${order.order_id}', 'Designing')">Start Design</button>
                            <button class="btn btn-success" onclick="updateOrderStatus('${order.order_id}', 'Completed')">Complete</button>
                        </div>
                    </div>
                `;
                modal.classList.add('active');
            }
        });
}

function closeOrderModal() {
    const modal = document.getElementById('orderModal');
    if (modal) {
        modal.classList.remove('active');
    }
}

function updateOrderStatus(orderId, status) {
    fetch('api/update-order-status.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ order_id: orderId, status: status })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Toast.success(`Order status updated to: ${status}`, 'Success');
            loadAllOrders();
            loadRecentOrders();
            closeOrderModal();
        } else {
            Toast.error(data.message || 'Update failed', 'Error');
        }
    })
    .catch(error => {
        console.error('Error updating order:', error);
        Toast.error('Error updating order status', 'Error');
    });
}

// ==========================================
// PAYMENT ACTIONS
// ==========================================
function approvePayment(paymentId) {
    updatePaymentStatus(paymentId, 'approved');
}

function rejectPayment(paymentId) {
    updatePaymentStatus(paymentId, 'rejected');
}

function updatePaymentStatus(paymentId, status) {
    fetch('api/update-payment-status.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json'
        },
        body: JSON.stringify({ payment_id: paymentId, status: status })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Toast.success(`Payment ${status} successfully`, 'Success');
            loadPayments();
            loadStats();
        } else {
            Toast.error(data.message || 'Update failed', 'Error');
        }
    })
    .catch(error => {
        console.error('Error updating payment:', error);
        Toast.error('Error updating payment status', 'Error');
    });
}

// ==========================================
// EXPORTS
// ==========================================
window.handleLogin = handleLogin;
window.handleLogout = handleLogout;
window.showSection = showSection;
window.viewOrder = viewOrder;
window.updateOrderStatus = updateOrderStatus;
window.approvePayment = approvePayment;
window.rejectPayment = rejectPayment;
window.handlePortfolioUpload = handlePortfolioUpload;
window.previewPortfolioImage = previewPortfolioImage;
window.deletePortfolioItem = deletePortfolioItem;
window.viewPortfolioItem = viewPortfolioItem;
window.saveServiceSettings = saveServiceSettings;
window.closeOrderModal = closeOrderModal;

