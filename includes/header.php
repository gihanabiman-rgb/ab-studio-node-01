<?php
/**
 * Header Template - Enhanced with SEO Meta Tags and Critical CSS
 * 
 * This file contains the common header and navigation for all pages.
 * Include this at the top of every page using: include 'includes/header.php';
 */

// Prevent direct access to this file
if (!defined('AB_STUDIO')) {
    header('HTTP/1.0 403 Forbidden');
    exit('Direct access to this file is not allowed.');
}

// Page title fallback
if (!isset($pageTitle)) {
    $pageTitle = 'AB Studio - Graphic Design Experts | Sri Lanka';
}

// Page description fallback
if (!isset($pageDescription)) {
    $pageDescription = 'Sri Lanka\'s #1 Creative Graphic Design Agency. Professional logo design, social media posts, flyers, web design and more. Premium quality designs at affordable prices.';
}

// Open Graph image fallback
if (!isset($ogImage)) {
    $ogImage = 'https://' . ($_SERVER['HTTP_HOST'] ?? 'abstudio.lk') . '/assets/images/ab-studio-og.jpg';
}

// Current page for active navigation
$currentPage = basename($_SERVER['PHP_SELF'], '.php');

// Ensure session is available for nav state
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isUserLoggedIn = !empty($_SESSION['user_id']);
$userRole = $_SESSION['user_role'] ?? 'customer';
$accountUrl = $userRole === 'admin' ? 'admin.php' : 'customer.php';

if (!function_exists('assetUrl')) {
    function assetUrl(string $path): string {
        $normalizedPath = ltrim(str_replace('\\', '/', $path), '/');
        $fullPath = __DIR__ . '/../' . $normalizedPath;
        $version = file_exists($fullPath) ? filemtime($fullPath) : time();
        return $normalizedPath . '?v=' . $version;
    }
}

// Get current URL for Open Graph
$currentUrl = 'https://' . ($_SERVER['HTTP_HOST'] ?? 'abstudio.lk') . $_SERVER['REQUEST_URI'];

// Canonical URL
$canonicalUrl = 'https://' . ($_SERVER['HTTP_HOST'] ?? 'abstudio.lk') . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
?>
<!DOCTYPE html>
<html lang="si">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=5.0">
    <meta name="description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="keywords" content="graphic design, logo design, Sri Lanka, AB Studio, social media design, flyers, web design, branding, creative design agency, Abhiman Gihan Bandara">
    <meta name="author" content="AB Studio - Abhiman Gihan Bandara">
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1">
    <meta name="theme-color" content="#6c5ce7">
    <meta name="msapplication-TileColor" content="#6c5ce7">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="AB Studio">
    <meta name="application-name" content="AB Studio">
    <meta name="format-detection" content="telephone=yes">
    
    <!-- Open Graph Meta Tags for Social Media Sharing -->
    <meta property="og:title" content="<?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="<?php echo htmlspecialchars($currentUrl, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:image" content="<?php echo htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8'); ?>">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="AB Studio - Sri Lanka's #1 Graphic Design Agency">
    <meta property="og:site_name" content="AB Studio">
    <meta property="og:locale" content="si_LK">
    <meta property="og:locale:alternate" content="en_US">
    
    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="<?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="twitter:description" content="<?php echo htmlspecialchars($pageDescription, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="twitter:image" content="<?php echo htmlspecialchars($ogImage, ENT_QUOTES, 'UTF-8'); ?>">
    <meta name="twitter:image:alt" content="AB Studio - Sri Lanka's #1 Graphic Design Agency">
    <meta name="twitter:site" content="@abstudio">
    <meta name="twitter:creator" content="@abhimagihan">
    
    <!-- Canonical URL -->
    <link rel="canonical" href="<?php echo htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8'); ?>">
    
    <!-- Alternate Languages -->
    <link rel="alternate" hreflang="si" href="<?php echo htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8'); ?>">
    <link rel="alternate" hreflang="en" href="<?php echo htmlspecialchars($canonicalUrl . '?lang=en', ENT_QUOTES, 'UTF-8'); ?>">
    <link rel="alternate" hreflang="x-default" href="<?php echo htmlspecialchars($canonicalUrl, ENT_QUOTES, 'UTF-8'); ?>">
    
    <title><?php echo htmlspecialchars($pageTitle, ENT_QUOTES, 'UTF-8'); ?></title>
    
    <!-- Favicon -->
    <link rel="icon" type="image/png" sizes="32x32" href="assets/images/favicon-32x32.png">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon-16x16.png">
    <link rel="apple-touch-icon" sizes="180x180" href="assets/images/apple-touch-icon.png">
    <link rel="manifest" href="assets/images/site.webmanifest">
    
    <!-- Preconnect to external domains for performance -->
    <link rel="preconnect" href="https://cdnjs.cloudflare.com" crossorigin>
    <link rel="preconnect" href="https://www.gstatic.com" crossorigin>
    <link rel="preconnect" href="https://images.unsplash.com" crossorigin>
    <link rel="dns-prefetch" href="https://fonts.googleapis.com">
    
    <!-- Preload critical resources -->
    <link rel="preload" href="<?php echo htmlspecialchars(assetUrl('css/main.css'), ENT_QUOTES, 'UTF-8'); ?>" as="style">
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" as="style" crossorigin>
    
    <!-- Critical CSS - Inline for faster rendering -->
    <style>
        /* Critical CSS for Above-the-Fold Content */
        :root {
            --primary-color: #6c5ce7;
            --secondary-color: #a29bfe;
            --dark-color: #2d3436;
            --light-bg: #f9f9f9;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html {
            scroll-behavior: smooth;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--light-bg);
            color: var(--dark-color);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }
        
        /* Critical Header Styles */
        header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 8%;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
            position: sticky;
            top: 0;
            z-index: 1000;
        }
        
        .logo img {
            height: 50px;
        }
        
        /* Critical Hero Styles */
        .hero {
            display: flex;
            align-items: center;
            padding: 80px 8%;
            gap: 50px;
            background: linear-gradient(135deg, #fff 60%, #f3f0ff 100%);
            min-height: 80vh;
        }
        
        .hero-content h1 {
            font-size: 3.5rem;
            line-height: 1.2;
            margin-bottom: 20px;
            background: linear-gradient(135deg, var(--dark-color) 0%, var(--primary-color) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        
        /* Critical Language Switcher */
        .lang-switcher {
            display: flex;
            gap: 4px;
            padding: 4px;
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(108, 92, 231, 0.15);
        }
        
        .lang-switcher button {
            background: transparent;
            border: none;
            padding: 10px 18px;
            cursor: pointer;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.85rem;
            color: #666;
            transition: all 0.3s ease;
        }
        
        .lang-switcher button.active {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            box-shadow: 0 4px 15px rgba(108, 92, 231, 0.4);
        }
        
        /* Critical Loading Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        section {
            animation: fadeIn 0.6s ease-out;
        }
        
        /* Hide content until fonts load */
        .fonts-loading body {
            opacity: 0.9;
        }
    </style>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" integrity="sha512-9usAa10IRO0HhonpyAIVpjrylPvoDwiPUiKdWk5t3PyolY1cOd4DSE0Ga+ri4AuTroPR5aQvXU9xC6qOPnzFeg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    
    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="<?php echo htmlspecialchars(assetUrl('css/main.css'), ENT_QUOTES, 'UTF-8'); ?>">
    
    <!-- Page-specific styles -->
    <?php if (isset($pageStyles) && is_array($pageStyles)): ?>
        <?php foreach ($pageStyles as $style): ?>
            <link rel="stylesheet" href="<?php echo htmlspecialchars(assetUrl('css/' . $style . '.css'), ENT_QUOTES, 'UTF-8'); ?>">
        <?php endforeach; ?>
    <?php endif; ?>
    
    <!-- Structured Data (JSON-LD) for SEO -->
    <script type="application/ld+json">
    {
        "@context": "https://schema.org",
        "@type": "ProfessionalService",
        "name": "AB Studio",
        "description": "Sri Lanka's #1 Creative Graphic Design Agency. Professional logo design, social media posts, flyers, web design and more.",
        "url": "https://abstudio.lk",
        "logo": "https://abstudio.lk/assets/images/ab-studio-logo.png",
        "image": "https://abstudio.lk/assets/images/ab-studio-og.jpg",
        "telephone": "+94766885161",
        "email": "hello@abstudio.lk",
        "address": {
            "@type": "PostalAddress",
            "addressCountry": "LK",
            "addressLocality": "Sri Lanka"
        },
        "geo": {
            "@type": "GeoCoordinates",
            "latitude": "7.8731",
            "longitude": "80.7718"
        },
        "openingHoursSpecification": {
            "@type": "OpeningHoursSpecification",
            "dayOfWeek": ["Monday", "Tuesday", "Wednesday", "Thursday", "Friday", "Saturday", "Sunday"],
            "opens": "00:00",
            "closes": "23:59"
        },
        "priceRange": "LKR 800 - LR 15,000",
        "sameAs": [
            "https://www.facebook.com/abstudio",
            "https://www.instagram.com/abstudio",
            "https://wa.me/94704025586"
        ],
        "founder": {
            "@type": "Person",
            "name": "Abhiman Gihan Bandara"
        },
        "foundingDate": "2024",
        "areaServed": "Sri Lanka"
    }
    </script>
    
    <!-- Toast Notification Styles -->
    <style>
        /* Toast Notification System */
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 10000;
            display: flex;
            flex-direction: column;
            gap: 10px;
            pointer-events: none;
        }
        
        .toast {
            background: #2d3436;
            color: #fff;
            padding: 16px 24px;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.3);
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 300px;
            max-width: 450px;
            animation: toastSlideIn 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            pointer-events: auto;
            border-left: 4px solid #6c5ce7;
        }
        
        .toast.toast-success {
            border-left-color: #00b894;
        }
        
        .toast.toast-error {
            border-left-color: #d63031;
        }
        
        .toast.toast-warning {
            border-left-color: #fdcb6e;
        }
        
        .toast.toast-info {
            border-left-color: #6c5ce7;
        }
        
        .toast-icon {
            font-size: 1.3rem;
            flex-shrink: 0;
        }
        
        .toast-success .toast-icon { color: #00b894; }
        .toast-error .toast-icon { color: #d63031; }
        .toast-warning .toast-icon { color: #fdcb6e; }
        .toast-info .toast-icon { color: #6c5ce7; }
        
        .toast-content {
            flex: 1;
        }
        
        .toast-title {
            font-weight: 600;
            font-size: 0.95rem;
            margin-bottom: 2px;
        }
        
        .toast-message {
            font-size: 0.85rem;
            opacity: 0.9;
        }
        
        .toast-close {
            background: none;
            border: none;
            color: rgba(255,255,255,0.6);
            cursor: pointer;
            padding: 4px;
            font-size: 1rem;
            transition: color 0.3s ease;
        }
        
        .toast-close:hover {
            color: #fff;
        }
        
        .toast.hiding {
            animation: toastSlideOut 0.3s ease forwards;
        }
        
        @keyframes toastSlideIn {
            from {
                opacity: 0;
                transform: translateX(120%) scale(0.9);
            }
            to {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
        }
        
        @keyframes toastSlideOut {
            from {
                opacity: 1;
                transform: translateX(0) scale(1);
            }
            to {
                opacity: 0;
                transform: translateX(120%) scale(0.9);
            }
        }
        
        /* Progress bar for toast */
        .toast-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            background: rgba(108, 92, 231, 0.5);
            border-radius: 0 0 0 12px;
            animation: toastProgress 5s linear forwards;
        }
        
        .toast-success .toast-progress { background: rgba(0, 184, 148, 0.5); }
        .toast-error .toast-progress { background: rgba(214, 48, 49, 0.5); }
        .toast-warning .toast-progress { background: rgba(253, 203, 110, 0.5); }
        
        @keyframes toastProgress {
            from { width: 100%; }
            to { width: 0%; }
        }
    </style>
</head>
<body>
    <!-- Toast Notification Container -->
    <div class="toast-container" id="toastContainer"></div>
    
    <!-- Toast Notification JavaScript -->
    <script>
        /**
         * Toast Notification System
         * Replaces native alert() with sleek, theme-matching notifications
         */
        const Toast = {
            container: null,
            
            init() {
                this.container = document.getElementById('toastContainer');
                if (!this.container) {
                    this.container = document.createElement('div');
                    this.container.id = 'toastContainer';
                    this.container.className = 'toast-container';
                    document.body.appendChild(this.container);
                }
            },
            
            show(message, type = 'info', title = '', duration = 5000) {
                this.init();
                
                const icons = {
                    success: 'fa-check-circle',
                    error: 'fa-exclamation-circle',
                    warning: 'fa-exclamation-triangle',
                    info: 'fa-info-circle'
                };
                
                const titles = {
                    success: title || 'Success',
                    error: title || 'Error',
                    warning: title || 'Warning',
                    info: title || 'Information'
                };
                
                const toast = document.createElement('div');
                toast.className = `toast toast-${type}`;
                toast.innerHTML = `
                    <i class="fas ${icons[type]} toast-icon"></i>
                    <div class="toast-content">
                        <div class="toast-title">${titles[type]}</div>
                        <div class="toast-message">${message}</div>
                    </div>
                    <button class="toast-close" onclick="Toast.dismiss(this.parentElement)">
                        <i class="fas fa-times"></i>
                    </button>
                    <div class="toast-progress"></div>
                `;
                
                this.container.appendChild(toast);
                
                // Auto dismiss
                if (duration > 0) {
                    setTimeout(() => {
                        this.dismiss(toast);
                    }, duration);
                }
                
                return toast;
            },
            
            success(message, title = '', duration = 5000) {
                return this.show(message, 'success', title, duration);
            },
            
            error(message, title = '', duration = 5000) {
                return this.show(message, 'error', title, duration);
            },
            
            warning(message, title = '', duration = 5000) {
                return this.show(message, 'warning', title, duration);
            },
            
            info(message, title = '', duration = 5000) {
                return this.show(message, 'info', title, duration);
            },
            
            dismiss(toast) {
                if (!toast || toast.classList.contains('hiding')) return;
                
                toast.classList.add('hiding');
                setTimeout(() => {
                    if (toast.parentElement) {
                        toast.parentElement.removeChild(toast);
                    }
                }, 300);
            }
        };
        
        // Override native alert for better UX (optional)
        window.nativeAlert = window.alert;
        window.alert = function(message) {
            Toast.info(message, 'Notice', 3000);
        };
    </script>

    <?php if (empty($hideSiteChrome)): ?>
    <!-- Login/Signup Modal -->
    <div class="modal-overlay" id="modalOverlay">
        <div class="login-modal">
            <span class="close-modal" id="closeModal">&times;</span>
            
            <!-- Login Section -->
            <div id="loginSection">
                <h2>Ab Studio Login</h2>
                <form id="loginForm">
                    <div class="form-group">
                        <label data-si="Email ලිපිනය (Email)" data-en="Email Address">Email ලිපිනය (Email)</label>
                        <input type="email" id="loginEmail" placeholder="your@email.com" required>
                        <span class="error-message" id="loginEmailError" data-si="කරුණාකර වලංගු email ලිපිනයක් ඇතුළත් කරන්න." data-en="Please enter a valid email address.">කරුණාකර වලංගු email ලිපිනයක් ඇතුළත් කරන්න.</span>
                    </div>
                    <div class="form-group">
                        <label data-si="මුරපදය (Password)" data-en="Password">මුරපදය (Password)</label>
                        <input type="password" id="loginPassword" placeholder="Enter your password" required>
                        <span class="error-message" id="loginPasswordError" data-si="මුරපදය අවම වශයෙන් අකුරු 6ක් විය යුතුය." data-en="Password must be at least 6 characters.">මුරපදය අවම වශයෙන් අකුරු 6ක් විය යුතුය.</span>
                    </div>
                    <button type="submit" class="submit-btn" data-si="Login" data-en="Login">Login</button>
                </form>
                <p style="text-align: center; margin-top: 15px; font-size: 0.9rem; color: #636e72;">
                    <span data-si="ගිණුමක් නොමැතිද?" data-en="Don't have an account?">ගිණුමක් නොමැතිද?</span> 
                    <a href="javascript:void(0)" id="showSignup" style="color: var(--primary-color); font-weight: 600;">Sign Up</a>
                </p>
            </div>

            <!-- Signup Section -->
            <div id="signupSection" style="display: none;">
                <h2>Create Account</h2>
                <form id="signupForm">
                    <div class="form-group">
                        <label data-si="සම්පූර්ණ නම (Full Name)" data-en="Full Name">සම්පූර්ණ නම (Full Name)</label>
                        <input type="text" id="userName" placeholder="ඔබේ සම්පූර්ණ නම" required>
                        <span class="error-message" id="userNameError" data-si="කරුණාකර ඔබේ නම ඇතුළත් කරන්න." data-en="Please enter your name.">කරුණාකර ඔබේ නම ඇතුළත් කරන්න.</span>
                    </div>
                    <div class="form-group">
                        <label data-si="දුරකථන අංකය (Phone Number)" data-en="Phone Number">දුරකථන අංකය (Phone Number)</label>
                        <input type="tel" id="userPhone" placeholder="07XXXXXXXX" required>
                        <span class="error-message" id="userPhoneError" data-si="කරුණාකර වලංගු දුරකථන අංකයක් ඇතුළත් කරන්න." data-en="Please enter a valid phone number.">කරුණාකර වලංගු දුරකථන අංකයක් ඇතුළත් කරන්න.</span>
                    </div>
                    <div class="form-group">
                        <label data-si="Email ලිපිනය" data-en="Email Address">Email ලිපිනය</label>
                        <input type="email" id="userEmail" placeholder="your@email.com" required>
                        <span class="error-message" id="userEmailError" data-si="කරුණාකර වලංගු email ලිපිනයක් ඇතුළත් කරන්න." data-en="Please enter a valid email.">කරුණාකර වලංගු email ලිපිනයක් ඇතුළත් කරන්න.</span>
                    </div>
                    <div class="form-group">
                        <label data-si="මුරපදය (Password)" data-en="Password">මුරපදය (Password)</label>
                        <input type="password" id="signupPassword" placeholder="Create password (min 6 chars)" required>
                        <span class="error-message" id="signupPasswordError" data-si="මුරපදය අවම වශයෙන් අකුරු 6ක් විය යුතුය." data-en="Password must be at least 6 characters.">මුරපදය අවම වශයෙන් අකුරු 6ක් විය යුතුය.</span>
                    </div>
                    <button type="submit" class="submit-btn" data-si="Register" data-en="Register">Register</button>
                </form>
                <p style="text-align: center; margin-top: 15px; font-size: 0.9rem; color: #636e72;">
                    <span data-si="දැනටමත් ගිණුමක් තිබේද?" data-en="Already have an account?">දැනටමත් ගිණුමක් තිබේද?</span> 
                    <a href="javascript:void(0)" id="showLogin" style="color: var(--primary-color); font-weight: 600;">Login</a>
                </p>
            </div>

            <!-- OTP Section (for future SMS OTP integration) -->
            <div id="otpSection" style="display: none;">
                <h2>Verify OTP</h2>
                <p id="otpMsg" style="font-size: 0.9rem; text-align: center; margin-bottom: 15px; color: #636e72;"></p>
                <form id="otpForm">
                    <div class="form-group">
                        <label data-si="OTP කේතය ඇතුළත් කරන්න" data-en="Enter OTP Code">OTP කේතය ඇතුළත් කරන්න</label>
                        <input type="text" id="otpInput" maxlength="6" placeholder="XXXXXX" required>
                    </div>
                    <button type="submit" class="submit-btn" data-si="Verify & Continue" data-en="Verify & Continue">Verify & Continue</button>
                </form>
            </div>
        </div>
    </div>

    <!-- User Profile Modal -->
    <div class="modal-overlay" id="profileModal">
        <div class="login-modal" style="max-width: 500px;">
            <span class="close-modal" id="closeProfileModal">&times;</span>
            <h2><i class="fas fa-user-circle" style="color: var(--primary-color);"></i> My Profile</h2>
            <div id="profileContent">
                <div class="form-group">
                    <label><i class="fas fa-user"></i> <span data-si="සම්පූර්ණ නම" data-en="Full Name">සම්පූර්ණ නම</span></label>
                    <input type="text" id="profileName" readonly>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-phone"></i> <span data-si="දුරකථන අංකය" data-en="Phone Number">දුරකථන අංකය</span></label>
                    <input type="text" id="profilePhone" readonly>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-envelope"></i> Email</label>
                    <input type="email" id="profileEmail" readonly>
                </div>
                <div class="form-group">
                    <label><i class="fas fa-calendar"></i> <span data-si="ගිණුම සෑදු දිනය" data-en="Account Created">ගිණුම සෑදු දිනය</span></label>
                    <input type="text" id="profileCreated" readonly>
                </div>
                <button type="button" class="submit-btn" id="logoutBtn" style="background: linear-gradient(135deg, #d63031, #ff4757);">
                    <i class="fas fa-sign-out-alt"></i> <span data-si="Logout" data-en="Logout">Logout</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Main Header -->
    <header id="mainHeader">
        <div class="logo">
            <a href="<?php echo $currentPage === 'index' ? 'javascript:void(0)' : '/'; ?>" onclick="<?php echo $currentPage === 'index' ? 'showHomePage()' : ''; ?>">
                <img src="assets/images/ab-studio-logo.png" alt="Ab Studio Logo" onerror="this.style.display='none'; this.parentElement.innerHTML='<span style=\'font-size:1.5rem;font-weight:bold;color:var(--primary-color);\'>AB Studio</span>'">
            </a>
        </div>
        
        <div style="display: flex; align-items: center; gap: 15px;">
            <!-- Language Switcher - Glassmorphism Style -->
            <div class="lang-switcher" id="langSwitcher">
                <button onclick="changeLanguage('si')" id="btn-si" class="active" aria-label="Switch to Sinhala">SI</button>
                <button onclick="changeLanguage('en')" id="btn-en" aria-label="Switch to English">EN</button>
            </div>
            
            <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
        
        <nav>
            <ul>
                <li><a href="<?php echo $currentPage === 'index' ? 'javascript:void(0)' : '/'; ?>" <?php echo $currentPage === 'index' ? 'onclick="showHomePage()"' : ''; ?> data-si="Home" data-en="Home" class="<?php echo $currentPage === 'index' ? 'active' : ''; ?>">Home</a></li>
                <li><a href="<?php echo $currentPage === 'index' ? 'javascript:void(0)' : '/'; ?>" <?php echo $currentPage === 'index' ? 'onclick="showServicesPage()"' : ''; ?> data-si="Services" data-en="Services">Services</a></li>
                <li><a href="<?php echo $currentPage === 'index' ? 'javascript:void(0)' : '/'; ?>" <?php echo $currentPage === 'index' ? 'onclick="showPortfolioPage()"' : ''; ?> data-si="Portfolio" data-en="Portfolio">Portfolio</a></li>
                <li><a href="<?php echo $currentPage === 'index' ? 'javascript:void(0)' : '/'; ?>" <?php echo $currentPage === 'index' ? 'onclick="showReviews()"' : ''; ?> data-si="Reviews" data-en="Reviews">Reviews</a></li>
                <li><a href="<?php echo $currentPage === 'index' ? 'javascript:void(0)' : '/'; ?>" <?php echo $currentPage === 'index' ? 'onclick="showTracking()"' : ''; ?> data-si="Design Tracking" data-en="Design Tracking">Design Tracking</a></li>
                <li><a href="<?php echo $currentPage === 'index' ? 'javascript:void(0)' : '/'; ?>" <?php echo $currentPage === 'index' ? 'onclick="showContactPage()"' : ''; ?> data-si="Contact" data-en="Contact">Contact</a></li>
                <li><a href="<?php echo $currentPage === 'index' ? 'javascript:void(0)' : '/'; ?>" <?php echo $currentPage === 'index' ? 'onclick="showAboutPage()"' : ''; ?> data-si="About Us" data-en="About Us">About Us</a></li>
            </ul>
        </nav>
        <?php if ($isUserLoggedIn): ?>
            <div style="display:flex; gap:10px; align-items:center;">
                <a href="<?php echo htmlspecialchars($accountUrl, ENT_QUOTES, 'UTF-8'); ?>" class="login-btn" style="text-decoration:none;">
                    <i class="fas fa-user"></i> <span data-si="My Account" data-en="My Account">My Account</span>
                </a>
                <a href="logout.php" class="login-btn" style="text-decoration:none; background: linear-gradient(135deg, #d63031, #ff4757);">
                    <i class="fas fa-sign-out-alt"></i> <span data-si="Logout" data-en="Logout">Logout</span>
                </a>
            </div>
        <?php else: ?>
            <button class="login-btn" id="loginBtn">
                <i class="fas fa-sign-in-alt"></i> <span data-si="Login Now" data-en="Login Now">Login Now</span>
            </button>
        <?php endif; ?>
    </header>
    
    <!-- Mobile Navigation -->
    <div class="mobile-nav" id="mobileNav">
        <a href="<?php echo $currentPage === 'index' ? 'javascript:void(0)' : '/'; ?>" <?php echo $currentPage === 'index' ? 'onclick="showHomePage(); toggleMobileMenu();"' : ''; ?> data-si="Home" data-en="Home">Home</a>
        <a href="<?php echo $currentPage === 'index' ? 'javascript:void(0)' : '/'; ?>" <?php echo $currentPage === 'index' ? 'onclick="showServicesPage(); toggleMobileMenu();"' : ''; ?> data-si="Services" data-en="Services">Services</a>
        <a href="<?php echo $currentPage === 'index' ? 'javascript:void(0)' : '/'; ?>" <?php echo $currentPage === 'index' ? 'onclick="showPortfolioPage(); toggleMobileMenu();"' : ''; ?> data-si="Portfolio" data-en="Portfolio">Portfolio</a>
        <a href="<?php echo $currentPage === 'index' ? 'javascript:void(0)' : '/'; ?>" <?php echo $currentPage === 'index' ? 'onclick="showReviews(); toggleMobileMenu();"' : ''; ?> data-si="Reviews" data-en="Reviews">Reviews</a>
        <a href="<?php echo $currentPage === 'index' ? 'javascript:void(0)' : '/'; ?>" <?php echo $currentPage === 'index' ? 'onclick="showTracking(); toggleMobileMenu();"' : ''; ?> data-si="Design Tracking" data-en="Design Tracking">Design Tracking</a>
        <a href="<?php echo $currentPage === 'index' ? 'javascript:void(0)' : '/'; ?>" <?php echo $currentPage === 'index' ? 'onclick="showContactPage(); toggleMobileMenu();"' : ''; ?> data-si="Contact" data-en="Contact">Contact</a>
        <a href="<?php echo $currentPage === 'index' ? 'javascript:void(0)' : '/'; ?>" <?php echo $currentPage === 'index' ? 'onclick="showAboutPage(); toggleMobileMenu();"' : ''; ?> data-si="About Us" data-en="About Us">About Us</a>
        <?php if ($isUserLoggedIn): ?>
            <a href="<?php echo htmlspecialchars($accountUrl, ENT_QUOTES, 'UTF-8'); ?>" onclick="toggleMobileMenu();" class="mobile-login-btn" data-si="My Account" data-en="My Account">My Account</a>
            <a href="logout.php" onclick="toggleMobileMenu();" class="mobile-login-btn" data-si="Logout" data-en="Logout">Logout</a>
        <?php else: ?>
            <!-- Login Button in Mobile Menu -->
            <a href="javascript:void(0)" onclick="toggleMobileMenu(); document.getElementById('modalOverlay').classList.add('active');" class="mobile-login-btn" data-si="Login" data-en="Login">Login</a>
        <?php endif; ?>
    </div>

    <?php endif; ?>
    <main>
