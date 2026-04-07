<?php

/**
 * AB Studio - Home Page
 * 
 * This is the main landing page for AB Studio.
 * Includes hero section, pricing, services, portfolio, about, contact, and reviews.
 * Enhanced with scroll animations and improved UX.
 */

define('AB_STUDIO', true);

// Set page-specific variables
$pageTitle = 'AB Studio - Sri Lanka\'s #1 Graphic Design Agency | Logo, Social Media & Web Design';
$pageDescription = 'Sri Lanka\'s #1 Creative Graphic Design Agency. Professional logo design, social media posts, flyers, web design and more. Premium quality designs at affordable prices. Contact Abhiman Gihan Bandara.';
$ogImage = 'https://' . ($_SERVER['HTTP_HOST'] ?? 'abstudio.lk') . 'images/ab-studio-og.jpg';

// Include header
include 'includes/header.php';
include 'includes/firebase-config.php';
?>

<!-- Hero Section -->
<section class="hero" id="homeHero">
    <div class="hero-content reveal-left">
        <!-- Typing Animation -->
        <div class="typing-container">
            <span class="typing-text">Abhiman Gihan Presents</span>
            <span class="typing-cursor"></span>
        </div>

        <h1>Master <span>Graphic Design</span> - Elevate Your Brand</h1>
        <p class="hero-subtitle" data-si="AB STUDIO - CREATIVE DESIGN AGENCY / EST. 2024" data-en="AB STUDIO - CREATIVE DESIGN AGENCY / EST. 2024">AB STUDIO - CREATIVE DESIGN AGENCY / EST. 2024</p>
        <p class="hero-description" data-si="ලංකාවේ අංක 1 නිර්මාණශීලී ග්‍රැෆික් නිර්මාණ ආයතනය. ඔබගේ ව්‍යාපාරයට අවශ්‍ය සියලුම නිර්මාණ උසස් ප්‍රමිතියෙන් යුතුව නිමවා ගැනීමට අප හා එක්වන්න." data-en="Sri Lanka's #1 Creative Graphic Design Agency. Join us to get all your business designs done with premium quality.">ලංකාවේ අංක 1 නිර්මාණශීලී ග්‍රැෆික් නිර්මාණ ආයතනය. ඔබගේ ව්‍යාපාරයට අවශ්‍ය සියලුම නිර්මාණ උසස් ප්‍රමිතියෙන් යුතුව නිමවා ගැනීමට අප හා එක්වන්න.</p>
        
        <a href="tel:0766885161" class="contact-float">
            <i class="fa fa-phone"></i> <span data-si="Call Us" data-en="Call Us - 0766885161">Call Us - 0766885161</span>
        </a>
    </div>
    
    <div class="hero-images reveal-right">
        <div class="slide-box box-large">
            <img src="images/image4.webp" alt="Design 1">
            <img src="images/image1.webp" alt="Design 2">
            <img src="images/image5.webp" alt="Design 3">
        </div>
        
        <div class="slide-box">
            <img src="images/image7.webp" alt="Design 4">
            <img src="images/image4.webp" alt="Design 5">
            <img src="images/image7.webp" alt="Design 6">
        </div>
        
        <div class="slide-box">
            <img src="images/image1.webp" alt="Design 7">
            <img src="images/image5.webp" alt="Design 8">
            <img src="images/image4.webp" alt="Design 9">
        </div>
    </div>
</section>

<!-- Mobile Contact Button Section -->

<!-- Pricing Section -->
<section class="pricing-section reveal" id="pricingSection">
    <div class="section-title">
        <h2 data-si="අපගේ මිල ගණන්" data-en="Our Pricing">අපගේ මිල ගණන්</h2>
        <p data-si="ඔබේ අවශ්‍යතාවයට ගැළපෙන පැකේජයක් තෝරන්න" data-en="Choose a package that fits your needs">ඔබේ අවශ්‍යතාවයට ගැළපෙන පැකේජයක් තෝරන්න</p>
    </div>
    
    <div class="pricing-grid">
        <!-- Logo & Branding -->
        <div class="pricing-card reveal-delay-1" data-color="blue">
            <div class="pricing-header">
                <div class="pricing-icon">L</div>
                <div class="pricing-title">
                    <h3 data-si="Logo & Branding" data-en="Logo & Branding">Logo & Branding</h3>
                    <p data-si="Professional Logo Design" data-en="Professional Logo Design">Professional Logo Design</p>
                </div>
            </div>
            <div class="pricing-body">
                <span class="payment-label" data-si="Starting from" data-en="Starting from">Starting from</span>
                <div class="pricing-amount">
                    <span class="currency">LKR</span>
                    <span class="price">2,500</span>
                </div>
                <ul class="pricing-features">
                    <li><i class="fas fa-check"></i> <span data-si="Unique Logo Concepts" data-en="Unique Logo Concepts">Unique Logo Concepts</span></li>
                    <li><i class="fas fa-check"></i> <span data-si="High Resolution Files" data-en="High Resolution Files">High Resolution Files</span></li>
                    <li><i class="fas fa-check"></i> <span data-si="Unlimited Revisions" data-en="Unlimited Revisions">Unlimited Revisions</span></li>
                    <li><i class="fas fa-check"></i> <span data-si="Source Files Included" data-en="Source Files Included">Source Files Included</span></li>
                </ul>
                <button class="pricing-btn" onclick="showOrderForm('Logo & Branding', 2500)" data-si="Order Now" data-en="Order Now">Order Now</button>
            </div>
        </div>
        
        <!-- Social Media Posts -->
        <div class="pricing-card reveal-delay-2" data-color="purple">
            <div class="pricing-header">
                <div class="pricing-icon">S</div>
                <div class="pricing-title">
                    <h3 data-si="Social Media Posts" data-en="Social Media Posts">Social Media Posts</h3>
                    <p data-si="Eye-catching Social Media Content" data-en="Eye-catching Social Media Content">Eye-catching Social Media Content</p>
                </div>
            </div>
            <div class="pricing-body">
                <span class="payment-label" data-si="Starting from" data-en="Starting from">Starting from</span>
                <div class="pricing-amount">
                    <span class="currency">LKR</span>
                    <span class="price">1,000</span>
                </div>
                <ul class="pricing-features">
                    <li><i class="fas fa-check"></i> <span data-si="Instagram/Facebook Posts" data-en="Instagram/Facebook Posts">Instagram/Facebook Posts</span></li>
                    <li><i class="fas fa-check"></i> <span data-si="Stories & Reels" data-en="Stories & Reels">Stories & Reels</span></li>
                    <li><i class="fas fa-check"></i> <span data-si="Cover Photos" data-en="Cover Photos">Cover Photos</span></li>
                    <li><i class="fas fa-check"></i> <span data-si="Quick Turnaround" data-en="Quick Turnaround">Quick Turnaround</span></li>
                </ul>
                <button class="pricing-btn" onclick="showOrderForm('Social Media Posts', 1000)" data-si="Order Now" data-en="Order Now">Order Now</button>
            </div>
        </div>
        
        <!-- Flyers & Brochures -->
        <div class="pricing-card reveal-delay-3" data-color="orange">
            <div class="pricing-header">
                <div class="pricing-icon">F</div>
                <div class="pricing-title">
                    <h3 data-si="Flyers & Brochures" data-en="Flyers & Brochures">Flyers & Brochures</h3>
                    <p data-si="Professional Print Designs" data-en="Professional Print Designs">Professional Print Designs</p>
                </div>
            </div>
            <div class="pricing-body">
                <span class="payment-label" data-si="Starting from" data-en="Starting from">Starting from</span>
                <div class="pricing-amount">
                    <span class="currency">LKR</span>
                    <span class="price">1,500</span>
                </div>
                <ul class="pricing-features">
                    <li><i class="fas fa-check"></i> <span data-si="A4/A5 Flyers" data-en="A4/A5 Flyers">A4/A5 Flyers</span></li>
                    <li><i class="fas fa-check"></i> <span data-si="Tri-fold Brochures" data-en="Tri-fold Brochures">Tri-fold Brochures</span></li>
                    <li><i class="fas fa-check"></i> <span data-si="Print-Ready Files" data-en="Print-Ready Files">Print-Ready Files</span></li>
                    <li><i class="fas fa-check"></i> <span data-si="Multiple Revisions" data-en="Multiple Revisions">Multiple Revisions</span></li>
                </ul>
                <button class="pricing-btn" onclick="showOrderForm('Flyers & Brochures', 1500)" data-si="Order Now" data-en="Order Now">Order Now</button>
            </div>
        </div>
        
        <!-- Web Design -->
        <div class="pricing-card reveal-delay-4" data-color="green">
            <div class="pricing-header">
                <div class="pricing-icon">W</div>
                <div class="pricing-title">
                    <h3 data-si="Web Design" data-en="Web Design">Web Design</h3>
                    <p data-si="Modern Website Design" data-en="Modern Website Design">Modern Website Design</p>
                </div>
            </div>
            <div class="pricing-body">
                <span class="payment-label" data-si="Starting from" data-en="Starting from">Starting from</span>
                <div class="pricing-amount">
                    <span class="currency">LKR</span>
                    <span class="price">15,000</span>
                </div>
                <ul class="pricing-features">
                    <li><i class="fas fa-check"></i> <span data-si="Responsive Design" data-en="Responsive Design">Responsive Design</span></li>
                    <li><i class="fas fa-check"></i> <span data-si="Modern UI/UX" data-en="Modern UI/UX">Modern UI/UX</span></li>
                    <li><i class="fas fa-check"></i> <span data-si="SEO Optimized" data-en="SEO Optimized">SEO Optimized</span></li>
                    <li><i class="fas fa-check"></i> <span data-si="Fast Loading" data-en="Fast Loading">Fast Loading</span></li>
                </ul>
                <button class="pricing-btn" onclick="showOrderForm('Web Design', 15000)" data-si="Order Now" data-en="Order Now">Order Now</button>
            </div>
        </div>
    </div>
</section>

<!-- Services Section (Home) -->
<section class="services" id="homeServices">
    <div class="section-title reveal">
        <h2 data-si="Our Popular Services" data-en="Our Popular Services">Our Popular Services</h2>
        <p data-si="ඔබගේ ව්‍යාපාරයට අවශ්‍ය සියලුම ග්‍රැෆික් නිර්මාණ සේවා එකම ස්ථානයකින්" data-en="All graphic design services your business needs in one place">ඔබගේ ව්‍යාපාරයට අවශ්‍ය සියලුම ග්‍රැෆික් නිර්මාණ සේවා එකම ස්ථානයකින්</p>
    </div>
    <div class="service-grid">
        <div class="card reveal reveal-delay-1" data-service="Logo & Branding">
            <img src="https://images.unsplash.com/photo-1626785774625-ddcddc3445e9?auto=format&fit=crop&w=500" alt="Logo">
            <div class="card-body">
                <h3 data-si="Logo & Branding" data-en="Logo & Branding">Logo & Branding</h3>
                <p data-si="ඔබේ ව්‍යාපාරයට අනන්‍ය වූ වෘත්තීය මට්ටමේ ලෝගෝ නිර්මාණ." data-en="Professional logo designs unique to your business.">ඔබේ ව්‍යාපාරයට අනන්‍ය වූ වෘත්තීය මට්ටමේ ලෝගෝ නිර්මාණ.</p>
                <span class="price">LKR 2500 Up</span>
            </div>
        </div>
        <div class="card reveal reveal-delay-2" data-service="Social Media Posts">
            <img src="https://images.unsplash.com/photo-1611162617474-5b21e879e113?auto=format&fit=crop&w=500" alt="Social Media">
            <div class="card-body">
                <h3 data-si="Social Media Posts" data-en="Social Media Posts">Social Media Posts</h3>
                <p data-si="Facebook/Instagram සඳහා ආකර්ෂණීය පෝස්ට් නිර්මාණ." data-en="Attractive post designs for Facebook/Instagram.">Facebook/Instagram සඳහා ආකර්ෂණීය පෝස්ට් නිර්මාණ.</p>
                <span class="price">LKR 1000 Up</span>
            </div>
        </div>
        <div class="card reveal reveal-delay-3" data-service="Flyers & Brochures">
            <img src="https://images.unsplash.com/photo-1586717791821-3f44a563dc4c?auto=format&fit=crop&w=500" alt="Flyers">
            <div class="card-body">
                <h3 data-si="Flyers & Brochures" data-en="Flyers & Brochures">Flyers & Brochures</h3>
                <p data-si="මුද්‍රණ කටයුතු සඳහා අවශ්‍ය සියලුම නිර්මාණ." data-en="All designs needed for printing purposes.">මුද්‍රණ කටයුතු සඳහා අවශ්‍ය සියලුම නිර්මාණ.</p>
                <span class="price">LKR 1500 Up</span>
            </div>
        </div>
        <div class="card reveal reveal-delay-4" data-service="Cover Pages">
            <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f?auto=format&fit=crop&w=500" alt="Cover Page">
            <div class="card-body">
                <h3 data-si="Cover Pages" data-en="Cover Pages">Cover Pages</h3>
                <p data-si="ඔබේ ටියුශන් ක්ලාස් එකේ ටුයිට් එක සදහා ලස්සන නිමාවක්." data-en="Beautiful finish for your tuition class notes.">ඔබේ ටියුශන් ක්ලාස් එකේ ටුයිට් එක සදහා ලස්සන නිමාවක්.</p>
                <span class="price">LKR 1000 Up</span>
            </div>
        </div>
        <div class="card reveal reveal-delay-5" data-service="Web Design">
            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=500" alt="Web Design">
            <div class="card-body">
                <h3 data-si="Web Design" data-en="Web Design">Web Design</h3>
                <p data-si="ඔබේ ව්‍යාපාරය සඳහා නවීන සහ ආකර්ෂණීය වෙබ් අඩවි නිර්මාණ." data-en="Modern and attractive website designs for your business.">ඔබේ ව්‍යාපාරය සඳහා නවීන සහ ආකර්ෂණීය වෙබ් අඩවි නිර්මාණ.</p>
                <span class="price">LKR 15,000 Up</span>
            </div>
        </div>
    </div>
    
    <div style="text-align: center; margin-top: 40px;">
        <button class="submit-btn" onclick="showServicesPage()" data-si="View All Services" data-en="View All Services">View All Services</button>
    </div>
</section>

<!-- Portfolio Preview Modal -->
<div id="portfolioPreviewModal" class="portfolio-preview-modal" aria-hidden="true">
    <div class="preview-backdrop" onclick="closePortfolioPreview()"></div>
    <div class="preview-card">
        <button class="preview-close" type="button" onclick="closePortfolioPreview()" aria-label="Close preview">
            <i class="fas fa-times"></i>
        </button>
        <div class="preview-image-wrap">
            <img id="previewImage" src="" alt="Preview Design" loading="lazy">
        </div>
        <div class="preview-content">
            <h3 id="previewTitle">Design Preview</h3>
            <p id="previewDescription">Premium quality design preview</p>
            <div class="preview-meta">
                <span id="previewPrice" class="preview-price">LKR 0</span>
            </div>
            <div class="preview-actions">
                <button id="previewBuyNow" type="button" class="preview-buy-btn">Buy Now</button>
                <button id="previewCartBtn" type="button" class="preview-cart-btn" aria-label="Add to cart">
                    <i class="fas fa-shopping-cart"></i>
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Portfolio Section -->
<section class="portfolio-section reveal" id="portfolioSection" style="display: none;">
    <div class="section-title">
        <h2 data-si="අපගේ පෝර්ට්ෆෝලියෝ" data-en="Our Portfolio">අපගේ පෝර්ට්ෆෝලියෝ</h2>
        <p data-si="අපගේ නිර්මාණකරුවන්ගේ හොඳම කෘති" data-en="The best works from our creators">අපගේ නිර්මාණකරුවන්ගේ හොඳම කෘති</p>
    </div>
    
    <div class="filter-buttons">
        <button class="filter-btn active" onclick="filterPortfolio('all')" data-si="All" data-en="All">All</button>
        <button class="filter-btn" onclick="filterPortfolio('logo')" data-si="Logo" data-en="Logo">Logo</button>
        <button class="filter-btn" onclick="filterPortfolio('social')" data-si="Social Media" data-en="Social Media">Social Media</button>
        <button class="filter-btn" onclick="filterPortfolio('print')" data-si="Print" data-en="Print">Print</button>
        <button class="filter-btn" onclick="filterPortfolio('web')" data-si="Web" data-en="Web">Web</button>
    </div>
    
    <div class="portfolio-grid">
        <div class="portfolio-item logo reveal-delay-1">
            <img src="https://images.unsplash.com/photo-1626785774573-4b799315345d?w=500&format=webp" alt="Logo Design 1" loading="lazy">
            <div class="portfolio-overlay">
                <h3>Modern Logo</h3>
                <p>Brand Identity</p>
            </div>
        </div>
        <div class="portfolio-item social reveal-delay-2">
            <img src="https://images.unsplash.com/photo-1611162617474-5b21e879e113?w=500&format=webp" alt="Social Media 1" loading="lazy">
            <div class="portfolio-overlay">
                <h3>Social Post</h3>
                <p>Instagram Design</p>
            </div>
        </div>
        <div class="portfolio-item print reveal-delay-3">
            <img src="https://images.unsplash.com/photo-1586717791821-3f44a563dc4c?w=500&format=webp" alt="Print 1" loading="lazy">
            <div class="portfolio-overlay">
                <h3>Flyer Design</h3>
                <p>Business Promotion</p>
            </div>
        </div>
        <div class="portfolio-item web reveal-delay-4">
            <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=500&format=webp" alt="Web 1" loading="lazy">
            <div class="portfolio-overlay">
                <h3>Website Design</h3>
                <p>Modern UI/UX</p>
            </div>
        </div>
        <div class="portfolio-item logo reveal-delay-1">
            <img src="image/image7.webp" alt="Logo Design 2" loading="lazy">
            <div class="portfolio-overlay">
                <h3>Creative Logo</h3>
                <p>Unique Branding</p>
            </div>
        </div>
        <div class="portfolio-item social reveal-delay-2">
            <img src="https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=500&format=webp" alt="Social Media 2" loading="lazy">
            <div class="portfolio-overlay">
                <h3>Story Design</h3>
                <p>Instagram Stories</p>
            </div>
        </div>
    </div>
</section>

<!-- Full Services Page (Hidden by default) -->
<section id="fullServicesPage" style="display: none; padding: 60px 8%;">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; margin-bottom: 30px; gap: 20px;">
        <button onclick="showOrderForm(document.getElementById('detailTitle') ? document.getElementById('detailTitle').textContent : 'Custom Design')" class="submit-btn" style="width: auto; padding: 14px 28px;">
            <i class="fa fa-plus"></i> <span data-si="New Design" data-en="New Design">New Design</span>
        </button>

        <div class="search-container">
            <input type="text" id="serviceSearch" onkeyup="searchServices()" placeholder="ඔබට අවශ්‍ය සේවාව මෙහි සොයන්න..." data-si-placeholder="ඔබට අවශ්‍ය සේවාව මෙහි සොයන්න..." data-en-placeholder="Search for services here...">
            <i class="fa fa-search"></i>
        </div>
    </div>

    </div>
    
    <div class="service-grid" id="mainServiceGrid">
        <!-- Services will be loaded dynamically via JavaScript -->
    </div>
    
    <div style="text-align: center; margin-top: 40px;">
        <button class="submit-btn" onclick="backToHome()" data-si="Back to Home" data-en="Back to Home">Back to Home</button>
    </div>
</section>

<!-- Portfolio Detail Page (Hidden by default) -->
<section id="portfolioDetail" style="display: none;">
    <div>
        <button onclick="backToPortfolio()" data-si="Back" data-en="Back">Back</button>
        <h2 id="detailTitle" style="margin-top: 20px;">Portfolio</h2>
    </div>
    <div class="portfolio-grid" id="portfolioGrid">
        <!-- Portfolio items will be loaded dynamically -->
    </div>
</section>

<!-- Order Form Section (Hidden by default) -->
<section id="orderFormSection" style="display: none; padding: 60px 8%;">
    <div style="max-width: 800px; margin: 0 auto;">
        <h2 style="text-align: center; margin-bottom: 40px;" data-si="නව ඩිසයිනයක් ඇණවුම් කරන්න" data-en="Order a New Design">නව ඩිසයිනයක් ඇණවුම් කරන්න</h2>
        
        <form id="orderForm" onsubmit="processOrder(event)">
            <div class="form-group">
                <label for="selectedService" data-si="තෝරාගත් සේවාව" data-en="Selected Service">තෝරාගත් සේවාව</label>
                <input type="text" id="selectedService" name="selectedService" value="Custom Design" readonly>
            </div>

            <div class="form-group">
                <label for="selectedPrice" data-si="ආරම්භක මිල" data-en="Starting Price">ආරම්භක මිල</label>
                <input type="text" id="selectedPrice" name="selectedPrice" value="LKR 1,000" readonly>
            </div>

            <div class="form-group">
                <label for="fullName" data-si="සම්පූර්ණ නම (Full Name) *" data-en="Full Name *">සම්පූර්ණ නම (Full Name) *</label>
                <input type="text" id="fullName" name="fullName" required>
                <span class="error-message" id="fullNameError" data-si="කරුණාකර ඔබේ සම්පූර්ණ නම ඇතුළත් කරන්න." data-en="Please enter your full name.">කරුණාකර ඔබේ සම්පූර්ණ නම ඇතුළත් කරන්න.</span>
            </div>
            
            <div class="form-group">
                <label for="phone" data-si="දුරකථන අංකය (Phone Number) *" data-en="Phone Number *">දුරකථන අංකය (Phone Number) *</label>
                <input type="tel" id="phone" name="phone" placeholder="07XXXXXXXX" required>
                <span class="error-message" id="phoneError" data-si="කරුණාකර වලංගු දුරකථන අංකයක් ඇතුළත් කරන්න." data-en="Please enter a valid phone number.">කරුණාකර වලංගු දුරකථන අංකයක් ඇතුළත් කරන්න.</span>
            </div>
            
            <div class="form-group">
                <label for="email" data-si="Email ලිපිනය (Email Address) *" data-en="Email Address *">Email ලිපිනය (Email Address) *</label>
                <input type="email" id="email" name="email" placeholder="your@email.com" required>
                <span class="error-message" id="emailError" data-si="කරුණාකර වලංගු email ලිපිනයක් ඇතුළත් කරන්න." data-en="Please enter a valid email address.">කරුණාකර වලංගු email ලිපිනයක් ඇතුළත් කරන්න.</span>
            </div>
            
            <div class="form-group">
                <label for="designSize" data-si="ඩිසයින් ප්‍රමාණය (Design Size) *" data-en="Design Size *">ඩිසයින් ප්‍රමාණය (Design Size) *</label>
                <input type="text" id="designSize" name="designSize" placeholder="උදා: A4, A5, Instagram Post, etc." data-si-placeholder="උදා: A4, A5, Instagram Post, etc." data-en-placeholder="e.g., A4, A5, Instagram Post, etc." required>
            </div>
            
            <div class="form-group">
                <label for="coverDetails" data-si="ඩිසයින් විස්තර (Design Details)" data-en="Design Details">ඩිසයින් විස්තර (Design Details)</label>
                <textarea id="coverDetails" name="coverDetails" rows="4" placeholder="ඔබට අවශ්‍ය ඩිසයිනය ගැන විස්තරාත්මකව පහත දක්වන්න..." data-si-placeholder="ඔබට අවශ්‍ය ඩිසයිනය ගැන විස්තරාත්මකව පහත දක්වන්න..." data-en-placeholder="Describe your design requirements in detail..."></textarea>
            </div>
            
             <div class="form-group">
            <label for="printMood"><i class="fas fa-print"></i> <span data-si="Print Moods" data-en="Print Moods">Print Moods</span> <span class="optional" data-si="(optional)" data-en="(optional)">(optional)</span></label>
            <select id="printMood" name="printMood">
                <option value="" disabled selected data-si="තෝරන්න (Select Mood)" data-en="Select Mood">තෝරන්න (Select Mood)</option>
                <option value="offset">OFFSET COLOR</option>
                <option value="digital">DIGITAL PRINT</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="fileFormat" data-si="ගොනු ආකෘතිය (File Format) *" data-en="File Format *">ගොනු ආකෘතිය (File Format) *</label>
                <select id="fileFormat" name="fileFormat" required>
                    <option value="PNG">PNG</option>
                    <option value="JPG">JPG</option>
                    <option value="PDF">PDF</option>
                    <option value="AI">AI (Source)</option>
                    <option value="PSD">PSD (Source)</option>
                    <option value="WEB">Web</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="deliveryMethod" data-si="බාරදීමේ ක්‍රමය (Delivery Method) *" data-en="Delivery Method *">බාරදීමේ ක්‍රමය (Delivery Method) *</label>
                <select id="deliveryMethod" name="deliveryMethod" required>
                    <option value="WhatsApp">WhatsApp</option>
                    <option value="Email">Email</option>
                    <option value="Google Drive">Google Drive</option>
                </select>
            </div>
            
            <button type="submit" class="submit-btn" data-si="ඊළඟ පියවරට යන්න" data-en="Proceed to Payment">
                <i class="fas fa-arrow-right"></i> ඊළඟ පියවරට යන්න
            </button>
        </form>
        
        <div style="text-align: center; margin-top: 30px;">
            <button class="submit-btn" onclick="showHomePage()" style="background: #636e72;" data-si="ආපසු යන්න" data-en="Go Back">ආපසු යන්න</button>
        </div>
    </div>
</section>

<!-- About Us Section -->
<section class="about-section reveal" id="aboutSection" style="display: none;">
    <div class="about-container">
        <div class="about-image reveal-left">
            <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?w=600&format=webp" alt="AB Studio Team" loading="lazy">
        </div>
        <div class="about-text reveal-right">
            <h3 data-si="අපි ගැන" data-en="About Us">අපි ගැන</h3>
            <h2 data-si="AB Studio - Creative Design Agency" data-en="AB Studio - Creative Design Agency">AB Studio - Creative Design Agency</h2>
            <p data-si="AB Studio යනු ශ්‍රී ලංකාවේ ප්‍රමුඛතම ක්‍රියේටිව් ග්‍රැෆික් ඩිසයින් ඒජන්සියයි. අපි ඔබේ ව්‍යාපාරයට අනන්‍යතාවයක් ලබා දීම සඳහා වෘත්තීය ඩිසයින් සේවාවන් ලබා දෙමු. Logo Design, Social Media Posts, Flyers, Brochures, Web Design සහ තවත් බොහෝ දේ." data-en="AB Studio is Sri Lanka's leading creative graphic design agency. We provide professional design services to give your business a unique identity. Logo Design, Social Media Posts, Flyers, Brochures, Web Design and more.">
                AB Studio යනු ශ්‍රී ලංකාවේ ප්‍රමුඛතම ක්‍රියේටිව් ග්‍රැෆික් ඩිසයින් ඒජන්සියයි. අපි ඔබේ ව්‍යාපාරයට අනන්‍යතාවයක් ලබා දීම සඳහා වෘත්තීය ඩිසයින් සේවාවන් ලබා දෙමු. Logo Design, Social Media Posts, Flyers, Brochures, Web Design සහ තවත් බොහෝ දේ.
            </p>
            
            <div class="stats-grid">
                <div class="stat-item reveal-delay-1">
                    <h3>500+</h3>
                    <p data-si="සතුටුදායක ගනුදෙනුකරුවන්" data-en="Happy Clients">සතුටුදායක ගනුදෙනුකරුවන්</p>
                </div>
                <div class="stat-item reveal-delay-2">
                    <h3>1000+</h3>
                    <p data-si="සම්පූර්ණ ව්‍යාපෘති" data-en="Projects Completed">සම්පූර්ණ ව්‍යාපෘති</p>
                </div>
                <div class="stat-item reveal-delay-3">
                    <h3>24/7</h3>
                    <p data-si="සේවාව" data-en="Service">සේවාව</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section class="contact-section reveal" id="contactSection" style="display: none;">
    <div class="contact-wrapper-new">
        <div class="contact-left reveal-left">
            <span class="contact-label" data-si="සම්බන්ධ වන්න" data-en="Get in Touch">සම්බන්ධ වන්න</span>
            <h3 class="contact-title-si" data-si="අප හා සම්බන්ධ වන්න" data-en="Contact Us">අප හා සම්බන්ධ වන්න</h3>
            <h2 class="contact-title-en" data-si="අපට Message එකක් යවන්න" data-en="Send Us a Message">අපට Message එකක් යවන්න</h2>
            <p class="contact-description" data-si="ඔබට අවශ්‍ය ඕනෑම ඩිසයින් සේවාවක් සඳහා අප හා සම්බන්ධ වන්න. අපි ඔබට හොඳම සේවාව ලබා දෙමු." data-en="Contact us for any design service you need. We provide you with the best service.">
                ඔබට අවශ්‍ය ඕනෑම ඩිසයින් සේවාවක් සඳහා අප හා සම්බන්ධ වන්න. අපි ඔබට හොඳම සේවාව ලබා දෙමු.
            </p>
            
            <div class="contact-cards">
                <div class="contact-card whatsapp" onclick="window.open('https://wa.me/94704025586', '_blank')">
                    <div class="contact-card-icon">
                        <i class="fab fa-whatsapp"></i>
                    </div>
                    <div class="contact-card-content">
                        <h4 data-si="WhatsApp" data-en="WhatsApp">WhatsApp</h4>
                        <p data-si="ඉක්මන් ප්‍රතිචාරයක් සඳහා" data-en="For quick response">ඉක්මන් ප්‍රතිචාරයක් සඳහා</p>
                        <span class="contact-card-link" data-si="Message Now" data-en="Message Now">Message Now <i class="fas fa-arrow-right"></i></span>
                    </div>
                </div>
                
                <div class="contact-card admin" onclick="window.open('https://wa.me/94766885161', '_blank')">
                    <div class="contact-card-icon">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div class="contact-card-content">
                        <h4 data-si="Admin Support" data-en="Admin Support">Admin Support</h4>
                        <p data-si="විශේෂ උදව්වක් අවශ්‍යද?" data-en="Need special assistance?">විශේෂ උදව්වක් අවශ්‍යද?</p>
                        <span class="contact-card-link" data-si="Contact Admin" data-en="Contact Admin">Contact Admin <i class="fas fa-arrow-right"></i></span>
                    </div>
                </div>
                
                <div class="contact-card email" onclick="window.location.href='mailto:hello@abstudio.lk'">
                    <div class="contact-card-icon">
                        <i class="fas fa-envelope"></i>
                    </div>
                    <div class="contact-card-content">
                        <h4 data-si="Email Us" data-en="Email Us">Email Us</h4>
                        <p data-si="විස්තරාත්මක විමසුම් සඳහා" data-en="For detailed inquiries">විස්තරාත්මක විමසුම් සඳහා</p>
                        <span class="contact-card-link" data-si="Send Email" data-en="Send Email">Send Email <i class="fas fa-arrow-right"></i></span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="contact-form-panel-new reveal-right">
            <h3 data-si="අපට Message එකක් යවන්න" data-en="Send Us a Message">අපට Message එකක් යවන්න</h3>
            <form id="contactForm">
                <div class="form-group">
                    <label for="contactName">
                        <i class="fas fa-user"></i> <span data-si="ඔබේ නම" data-en="Your Name">ඔබේ නම</span>
                    </label>
                    <input type="text" id="contactName" name="contactName" required>
                    <span class="error-message" id="contactNameError" data-si="කරුණාකර ඔබේ නම ඇතුළත් කරන්න." data-en="Please enter your name.">කරුණාකර ඔබේ නම ඇතුළත් කරන්න.</span>
                </div>
                
                <div class="form-group">
                    <label for="contactWhatsApp">
                        <i class="fab fa-whatsapp"></i> <span data-si="WhatsApp අංකය" data-en="WhatsApp Number">WhatsApp අංකය</span>
                    </label>
                    <input type="tel" id="contactWhatsApp" name="contactWhatsApp" placeholder="07XXXXXXXX" required>
                    <span class="error-message" id="contactWhatsAppError" data-si="කරුණාකර වලංගු WhatsApp අංකයක් ඇතුළත් කරන්න." data-en="Please enter a valid WhatsApp number.">කරුණාකර වලංගු WhatsApp අංකයක් ඇතුළත් කරන්න.</span>
                </div>
                
                <div class="form-group">
                    <label for="contactMessage">
                        <i class="fas fa-comment"></i> <span data-si="ඔබේ Message එක" data-en="Your Message">ඔබේ Message එක</span>
                    </label>
                    <textarea id="contactMessage" name="contactMessage" rows="4" placeholder="ඔබේ Message එක මෙතන ලියන්න..." data-si-placeholder="ඔබේ Message එක මෙතන ලියන්න..." data-en-placeholder="Type your message here..." required></textarea>
                    <span class="error-message" id="contactMessageError" data-si="කරුණාකර ඔබේ Message එක ඇතුළත් කරන්න." data-en="Please enter your message.">කරුණාකර ඔබේ Message එක ඇතුළත් කරන්න.</span>
                </div>
                
                <button type="submit" class="submit-btn" data-si="Message යවන්න" data-en="Send Message">
                    Message යවන්න <i class="fas fa-paper-plane"></i>
                </button>
            </form>
        </div>
    </div>
</section>

<!-- Tracking Section -->
<section class="tracking-section reveal" id="trackingSection" style="display: none;">
    <div class="tracking-card reveal-scale">
        <i class="fas fa-search-location"></i>
        <h2 data-si="ඔබේ ඇණවුම් සොයා බලන්න" data-en="Track Your Orders">ඔබේ ඇණවුම් සොයා බලන්න</h2>
        <p data-si="ඔබේ ඇණවුම් අංකය ඇතුළත් කර ඔබේ ඩිසයිනයේ ප්‍රගතිය පරීක්ෂා කරන්න." data-en="Enter your order number to check the progress of your design.">
            ඔබේ ඇණවුම් අංකය ඇතුළත් කර ඔබේ ඩිසයිනයේ ප්‍රගතිය පරීක්ෂා කරන්න.
        </p>
        
        <div class="search-box-tracking">
            <input type="text" id="orderIDInput" placeholder="ඇණවුම් අංකය (Order ID)" data-si-placeholder="ඇණවුම් අංකය (Order ID)" data-en-placeholder="Order ID (e.g., AB-123456)">
            <button class="submit-btn" onclick="trackOrder()" data-si="Track Now" data-en="Track Now">Track Now</button>
        </div>
        
        <div id="trackingResult" class="progress-container">
            <div class="progress-fill" id="progressBar"></div>
            <div class="step" id="step1">
                <div class="step-circle">1</div>
                <small data-si="ඇණවුම් ලැබුණා" data-en="Order Received">ඇණවුම් ලැබුණා</small>
            </div>
            <div class="step" id="step2">
                <div class="step-circle">2</div>
                <small data-si="නිර්මාණය කරමින්" data-en="Designing">නිර්මාණය කරමින්</small>
            </div>
            <div class="step" id="step3">
                <div class="step-circle">3</div>
                <small data-si="සමාලෝචනය" data-en="Review">සමාලෝචනය</small>
            </div>
            <div class="step" id="step4">
                <div class="step-circle">4</div>
                <small data-si="සම්පූර්ණයි" data-en="Completed">සම්පූර්ණයි</small>
            </div>
        </div>
        
        <div id="orderDetails">
            <h4 data-si="ඇණවුම් විස්තර" data-en="Order Details">ඇණවුම් විස්තර</h4>
            <p><strong data-si="Tracking ID:" data-en="Tracking ID:">Tracking ID:</strong> <span id="trackOrderId"></span></p>
            <p><strong data-si="තත්ත්වය:" data-en="Status:">තත්ත්වය:</strong> <span id="trackStatus"></span></p>
            <p><strong data-si="සේවාව:" data-en="Service:">සේවාව:</strong> <span id="trackService"></span></p>
            <p><strong data-si="ගනුදෙනුකරු:" data-en="Customer:">ගනුදෙනුකරු:</strong> <span id="trackCustomer"></span></p>
            <p><strong data-si="Email:" data-en="Email:">Email:</strong> <span id="trackEmail"></span></p>
            <p><strong data-si="දුරකථන:" data-en="Phone:">දුරකථන:</strong> <span id="trackPhone"></span></p>
            <p><strong data-si="ප්‍රමාණය:" data-en="Design Size:">ප්‍රමාණය:</strong> <span id="trackDesignSize"></span></p>
            <p><strong data-si="භාරදීමේ ක්‍රමය:" data-en="Delivery Method:">භාරදීමේ ක්‍රමය:</strong> <span id="trackDeliveryMethod"></span></p>
            <p><strong data-si="ගෙවීම් ක්‍රමය:" data-en="Payment Method:">ගෙවීම් ක්‍රමය:</strong> <span id="trackPaymentMethod"></span></p>
            <p><strong data-si="දිනය:" data-en="Date:">දිනය:</strong> <span id="trackDate"></span></p>
            <p><strong data-si="මුදල:" data-en="Amount:">මුදල:</strong> <span id="trackAmount"></span></p>
            <p><strong data-si="විස්තර:" data-en="Design Details:">විස්තර:</strong> <span id="trackDesignDetails"></span></p>
        </div>
        
        <p id="trackMessage"></p>
    </div>
</section>

<!-- Reviews Section -->
<section class="reviews-section reveal" id="reviewsSection" style="display: none;">
    <div class="section-title">
        <h2 data-si="අපගේ ගනුදෙනුකරුවන් කියන දේ" data-en="What Our Clients Say">අපගේ ගනුදෙනුකරුවන් කියන දේ</h2>
    </div>
    
    <div class="review-container">
        <button class="nav-btn prev-btn" onclick="prevReview()"><i class="fas fa-chevron-left"></i></button>
        
        <div class="review-wrapper" id="reviewSlider">
            <div class="review-card">
                <div class="review-content">
                    <i class="fas fa-quote-left quote-icon"></i>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p data-si="AB Studio එකේ සේවාව ඉතාමත් විශිෂ්ටයි. මගේ ව්‍යාපාරයට හොඳම ලෝගෝ එකක් ලබා දුන්නා." data-en="AB Studio's service is excellent. They provided the best logo for my business.">
                        "AB Studio එකේ සේවාව ඉතාමත් විශිෂ්ටයි. මගේ ව්‍යාපාරයට හොඳම ලෝගෝ එකක් ලබා දුන්නා."
                    </p>
                    <span class="reviewer-name">- Nimal Perera</span>
                </div>
            </div>
            
            <div class="review-card">
                <div class="review-content">
                    <i class="fas fa-quote-left quote-icon"></i>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p data-si="සමාජ මාධ්‍ය පෝස්ට් ඩිසයින් කරපු විදිහට මම ඉතාමත් සතුටුයි. නැවතත් ඇණවුම් කරනවා." data-en="I'm very happy with how they designed my social media posts. Will order again.">
                        "සමාජ මාධ්‍ය පෝස්ට් ඩිසයින් කරපු විදිහට මම ඉතාමත් සතුටුයි. නැවතත් ඇණවුම් කරනවා."
                    </p>
                    <span class="reviewer-name">- Sunil Fernando</span>
                </div>
            </div>
            
            <div class="review-card">
                <div class="review-content">
                    <i class="fas fa-quote-left quote-icon"></i>
                    <div class="stars">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <p data-si="වේගවත් සේවාවක් සහ හොඳම ගුණාත්මකභාවයක්. මම AB Studio එකට නිර්දේශ කරනවා." data-en="Fast service and best quality. I recommend AB Studio.">
                        "වේගවත් සේවාවක් සහ හොඳම ගුණාත්මකභාවයක්. මම AB Studio එකට නිර්දේශ කරනවා."
                    </p>
                    <span class="reviewer-name">- Kamal Silva</span>
                </div>
            </div>
        </div>
        
        <button class="nav-btn next-btn" onclick="nextReview()"><i class="fas fa-chevron-right"></i></button>
    </div>
</section>

<?php
// Include footer
include 'includes/footer.php';
?>
