<?php
/**
 * AB Studio - Admin Dashboard
 * 
 * This page provides the admin dashboard for managing orders, payments, users, and portfolio.
 * Enhanced with loading spinner and improved authentication.
 */

define('AB_STUDIO', true);

// Set page-specific variables
$pageTitle = 'Admin Dashboard - AB Studio';
$pageDescription = 'Admin Dashboard for AB Studio - Manage orders, payments, users, and portfolio.';
$pageStyles = ['admin'];
$pageScripts = ['admin'];
$hideSiteChrome = true;

// Include required files
require_once 'includes/auth.php';

// Include required files
require_once 'includes/header.php';
?>

<!-- Login Overlay -->
<div class="login-overlay" id="loginOverlay">
    <div class="login-box">
        <h2><i class="fas fa-lock" style="color: var(--primary-color);"></i> Admin Login</h2>
        <p data-si="කරුණාකර ඔබගේ admin විස්තර ඇතුළත් කරන්න" data-en="Please enter your admin credentials">Please enter your admin credentials</p>
        
        <form id="adminLoginForm" onsubmit="return false;">
            <div class="form-group">
                <input type="email" id="adminEmail" placeholder="Email Address" required>
            </div>
            <div class="form-group">
                <input type="password" id="adminPassword" placeholder="Password" required>
            </div>
            
            <div id="loginError" class="error-msg"></div>
            
            <button type="button" onclick="handleLogin(event)" data-si="Dashboard එකට Login වන්න" data-en="Login to Dashboard">Login to Dashboard</button>
        </form>
        
        <div class="info-box">
            <strong data-si="සටහන:" data-en="Note:">Note:</strong>
            <ul>
                <li data-si="Admin access සඳහා valid credentials අවශ්‍යයි." data-en="Valid credentials required for admin access.">Valid credentials required for admin access.</li>
                <li data-si="ඔබගේ ගිණුමක් නැති නම්, system administrator ට සම්බන්ධ වන්න." data-en="If you don't have an account, contact the system administrator.">If you don't have an account, contact the system administrator.</li>
            </ul>
        </div>
    </div>
</div>

<!-- Dashboard (Hidden until logged in) -->
<div class="dashboard" id="dashboard" style="display: none;">
    <!-- Dashboard Header -->
    <div class="dashboard-header">
        <h1><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h1>
        <div class="admin-info">
            <div class="admin-welcome">
                <strong id="adminName"><?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Admin'); ?></strong>
                <p id="adminEmailDisplay"><?php echo htmlspecialchars($_SESSION['user_email'] ?? 'admin@abstudio.lk'); ?></p>
            </div>
            <button class="logout-btn" onclick="handleLogout()" data-si="Logout" data-en="Logout">
                <i class="fas fa-sign-out-alt"></i> Logout
            </button>
        </div>
    </div>
    
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-logo">
            <h2>AB Studio</h2>
        </div>
        <ul class="sidebar-menu">
            <li>
                <a href="javascript:void(0)" class="menu-link active" data-section="dashboardHome" onclick="showSection('dashboardHome')">
                    <i class="fas fa-home"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="javascript:void(0)" class="menu-link" data-section="ordersSection" onclick="showSection('ordersSection')">
                    <i class="fas fa-shopping-cart"></i> Orders
                </a>
            </li>
            <li>
                <a href="javascript:void(0)" class="menu-link" data-section="paymentsSection" onclick="showSection('paymentsSection')">
                    <i class="fas fa-credit-card"></i> Payments
                </a>
            </li>
            <li>
                <a href="javascript:void(0)" class="menu-link" data-section="usersSection" onclick="showSection('usersSection')">
                    <i class="fas fa-users"></i> Users
                </a>
            </li>
            <li>
                <a href="javascript:void(0)" class="menu-link" data-section="portfolioSection" onclick="showSection('portfolioSection')">
                    <i class="fas fa-images"></i> Portfolio
                </a>
            </li>
            <li>
                <a href="javascript:void(0)" class="menu-link" data-section="servicesSection" onclick="showSection('servicesSection')">
                    <i class="fas fa-tags"></i> Services
                </a>
            </li>
            <li>
                <a href="/" target="_blank">
                    <i class="fas fa-external-link-alt"></i> View Site
                </a>
            </li>
        </ul>
    </div>
    
    <!-- Dashboard Content -->
    <div class="dashboard-content">
        <!-- Dashboard Home Section -->
        <div class="section active" id="dashboardHome">
            <h2 data-si="Dashboard Overview" data-en="Dashboard Overview">Dashboard Overview</h2>
            
            <!-- Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-shopping-cart fa-2x"></i>
                    <div class="stat-number" id="totalOrders">0</div>
                    <div class="stat-label" data-si="Total Orders" data-en="Total Orders">Total Orders</div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-money-bill-wave fa-2x"></i>
                    <div class="stat-number" id="totalRevenue">LKR 0</div>
                    <div class="stat-label" data-si="Total Revenue" data-en="Total Revenue">Total Revenue</div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-clock fa-2x"></i>
                    <div class="stat-number" id="pendingPayments">0</div>
                    <div class="stat-label" data-si="Pending Payments" data-en="Pending Payments">Pending Payments</div>
                </div>
                <div class="stat-card">
                    <i class="fas fa-users fa-2x"></i>
                    <div class="stat-number" id="totalUsers">0</div>
                    <div class="stat-label" data-si="Total Users" data-en="Total Users">Total Users</div>
                </div>
            </div>
            
            <!-- Recent Orders Card -->
            <div class="card">
                <h3 data-si="Recent Orders (Tracking IDs)" data-en="Recent Orders (Tracking IDs)">Recent Orders (Tracking IDs)</h3>
                <div id="recentOrdersContent">
                    <div class="loading">
                        <div class="spinner"></div>
                        <p data-si="Loading..." data-en="Loading...">Loading...</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Orders Section -->
        <div class="section" id="ordersSection">
            <h2 data-si="All Orders & Tracking IDs" data-en="All Orders & Tracking IDs">All Orders & Tracking IDs</h2>
            <div id="ordersContent">
                <div class="loading">
                    <div class="spinner"></div>
                    <p data-si="Loading orders..." data-en="Loading orders...">Loading orders...</p>
                </div>
            </div>
        </div>
        
        <!-- Payments Section -->
        <div class="section" id="paymentsSection">
            <h2 data-si="All Payments" data-en="All Payments">All Payments</h2>
            <div id="paymentsContent">
                <div class="loading">
                    <div class="spinner"></div>
                    <p data-si="Loading payments..." data-en="Loading payments...">Loading payments...</p>
                </div>
            </div>
        </div>
        
        <!-- Users Section -->
        <div class="section" id="usersSection">
            <h2 data-si="All Users" data-en="All Users">All Users</h2>
            <div id="usersContent">
                <div class="loading">
                    <div class="spinner"></div>
                    <p data-si="Loading users..." data-en="Loading users...">Loading users...</p>
                </div>
            </div>
        </div>
        
        <!-- Portfolio Section -->
        <div class="section" id="portfolioSection">
            <h2 data-si="Portfolio Management" data-en="Portfolio Management">Portfolio Management</h2>
            
            <!-- Upload Form -->
            <div class="portfolio-upload-form">
                <h3><i class="fas fa-upload"></i> Upload New Portfolio Item</h3>
                <form id="portfolioUploadForm" onsubmit="return handlePortfolioUpload(event)">
                    <div class="form-row">
                        <div class="form-group">
                            <label>Title *</label>
                            <input type="text" name="title" placeholder="Enter title" required>
                        </div>
                        <div class="form-group">
                            <label>Category *</label>
                            <select name="category" required>
                                <option value="logo">Logo</option>
                                <option value="social">Social Media</option>
                                <option value="print">Print</option>
                                <option value="web">Web</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Description</label>
                        <textarea name="description" rows="3" placeholder="Enter description"></textarea>
                    </div>
                    <div class="form-group">
                        <label>Image *</label>
                        <div class="file-upload-area" onclick="document.getElementById('portfolioImage').click()">
                            <i class="fas fa-cloud-upload-alt"></i>
                            <p>Click here or drag image</p>
                            <span>JPG, PNG, WebP (Max 10MB)</span>
                        </div>
                        <input type="file" id="portfolioImage" name="image" accept="image/*" style="display: none;" onchange="previewPortfolioImage(this)" required>
                        <div id="imagePreview" class="image-preview"></div>
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-upload"></i> Upload
                    </button>
                </form>
            </div>
            
            <!-- Portfolio Grid -->
            <div class="card">
                <h3>Portfolio Items</h3>
                <div id="portfolioContent">
                    <div class="loading">
                        <div class="spinner"></div>
                        <p>Loading portfolio...</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Services Settings Section -->
        <div class="section" id="servicesSection">
            <h2>Service Settings</h2>
            <div class="card">
                <h3><i class="fas fa-sliders-h"></i> Manage Service Pricing & Photos</h3>
                <p style="color:#636e72;margin-bottom:14px;">Update service base prices and image URLs used in the frontend preview and checkout flow.</p>
                <div id="serviceSettingsContent">
                    <div class="loading">
                        <div class="spinner"></div>
                        <p>Loading service settings...</p>
                    </div>
                </div>
                <button class="btn btn-primary" type="button" onclick="saveServiceSettings()" style="margin-top:18px;">
                    <i class="fas fa-save"></i> Save Service Settings
                </button>
            </div>
        </div>
    </div>
</div>

<script>
// Initialize dashboard - check if already logged in via PHP
document.addEventListener('DOMContentLoaded', function() {
    <?php if (isAdmin()): ?>
    // User is already logged in via PHP
    currentAdmin = {
        name: '<?php echo htmlspecialchars($_SESSION['user_name'] ?? 'Admin'); ?>',
        email: '<?php echo htmlspecialchars($_SESSION['user_email'] ?? ''); ?>',
        role: 'admin'
    };
    showDashboard();
    loadDashboardData();
    <?php else: ?>
    // Check Firebase auth
    checkPHPSession();
    <?php endif; ?>
});
</script>

<?php
// Include footer
include 'includes/footer.php';
?>

