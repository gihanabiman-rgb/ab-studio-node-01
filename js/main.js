/**
 * AB Studio - Main JavaScript
 * 
 * This file contains the main JavaScript functionality for the AB Studio website.
 * Includes: navigation, page transitions, language switching, scroll animations, etc.
 * Enhanced version with Progressive Blur Header and Smooth Language Transitions
 */

// ==========================================
// GLOBAL VARIABLES
// ==========================================
let currentLang = 'si';
let currentReviewIndex = 0;
let reviewInterval;
let selectedOrderService = 'Custom Design';
let selectedOrderPrice = 1000;
let serviceSettingsByName = {};

const serviceBasePrices = {
    'Logo & Branding': 2500,
    'Social Media Posts': 1000,
    'Flyers & Brochures': 1500,
    'Cover Pages': 1000,
    'Web Design': 15000,
    'Business Cards': 800,
    'Banner Design': 1200,
    'Menu Design': 2000,
    'Custom Design': 1000
};

// ==========================================
// INITIALIZATION
// ==========================================
document.addEventListener('DOMContentLoaded', function() {
    // Initialize scroll animations
    initScrollAnimations();
    
    // Initialize header scroll effect with progressive blur
    initHeaderScroll();
    
    // Initialize mobile menu
    initMobileMenu();
    
    // Initialize modals
    initModals();
    
    // Initialize modal auth forms (customer login/register)
    initAuthModalForms();
    
    // Initialize review slider
    initReviewSlider();
    
    // Initialize language switcher
    initLanguageSwitcher();
    
    // Initialize portfolio filter
    initPortfolioFilter();
    
    // Initialize contact form
    initContactForm();
    
    // Initialize dynamic order pricing logic
    initOrderPricing();

    // Initialize high-quality preview interface for popular services
    initPortfolioPreview();

    // Initialize remote service settings (price/photo overrides from admin)
    loadServiceSettings();

    // Initialize lazy loading
    initLazyLoading();
    
    console.log('AB Studio initialized successfully');
});

// ==========================================
// SCROLL ANIMATIONS - ENHANCED
// ==========================================
function initScrollAnimations() {
    const revealElements = document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-scale');
    
    const revealObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('active');
                
                // Add stagger animation for child elements if it's a card container
                const cards = entry.target.querySelectorAll('.card, .pricing-card, .portfolio-item');
                cards.forEach((card, index) => {
                    card.style.transitionDelay = `${index * 0.1}s`;
                });
            }
        });
    }, {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    });
    
    revealElements.forEach(el => revealObserver.observe(el));
    
    // Also observe service cards and pricing cards individually
    const cards = document.querySelectorAll('.card, .pricing-card');
    cards.forEach(card => {
        if (!card.classList.contains('reveal') && 
            !card.classList.contains('reveal-left') && 
            !card.classList.contains('reveal-right') && 
            !card.classList.contains('reveal-scale')) {
            card.classList.add('reveal');
            revealObserver.observe(card);
        }
    });
}

// ==========================================
// HEADER SCROLL EFFECT - PROGRESSIVE BLUR
// ==========================================
function initHeaderScroll() {
    const header = document.getElementById('mainHeader');
    if (!header) return;
    
    let lastScrollY = 0;
    let ticking = false;
    
    window.addEventListener('scroll', () => {
        lastScrollY = window.scrollY;
        
        if (!ticking) {
            window.requestAnimationFrame(() => {
                updateHeaderState(header, lastScrollY);
                ticking = false;
            });
            ticking = true;
        }
    }, { passive: true });
}

function updateHeaderState(header, scrollY) {
    // Progressive blur based on scroll position
    if (scrollY > 100) {
        header.classList.add('scrolled-deep');
        header.classList.add('scrolled');
    } else if (scrollY > 50) {
        header.classList.remove('scrolled-deep');
        header.classList.add('scrolled');
    } else {
        header.classList.remove('scrolled');
        header.classList.remove('scrolled-deep');
    }
}

// ==========================================
// MOBILE MENU
// ==========================================
function initMobileMenu() {
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const mobileNav = document.getElementById('mobileNav');
    
    if (mobileMenuToggle && mobileNav) {
        mobileMenuToggle.addEventListener('click', toggleMobileMenu);
    }
}

function toggleMobileMenu() {
    const mobileMenuToggle = document.getElementById('mobileMenuToggle');
    const mobileNav = document.getElementById('mobileNav');
    
    mobileMenuToggle.classList.toggle('active');
    mobileNav.classList.toggle('active');
    
    // Prevent body scroll when menu is open
    document.body.style.overflow = mobileNav.classList.contains('active') ? 'hidden' : '';
}

// ==========================================
// MODALS
// ==========================================
function initModals() {
    // Login Modal
    const loginBtn = document.getElementById('loginBtn');
    const modalOverlay = document.getElementById('modalOverlay');
    const closeModal = document.getElementById('closeModal');
    const showSignup = document.getElementById('showSignup');
    const showLogin = document.getElementById('showLogin');
    
    if (loginBtn && modalOverlay) {
        loginBtn.addEventListener('click', () => {
            modalOverlay.classList.add('active');
        });
    }
    
    if (closeModal && modalOverlay) {
        closeModal.addEventListener('click', () => {
            modalOverlay.classList.remove('active');
        });
    }
    
    if (modalOverlay) {
        modalOverlay.addEventListener('click', (e) => {
            if (e.target === modalOverlay) {
                modalOverlay.classList.remove('active');
            }
        });
    }
    
    // Toggle between login and signup
    if (showSignup) {
        showSignup.addEventListener('click', () => {
            document.getElementById('loginSection').style.display = 'none';
            document.getElementById('signupSection').style.display = 'block';
        });
    }
    
    if (showLogin) {
        showLogin.addEventListener('click', () => {
            document.getElementById('signupSection').style.display = 'none';
            document.getElementById('loginSection').style.display = 'block';
        });
    }
    
    // Profile Modal
    const profileModal = document.getElementById('profileModal');
    const closeProfileModal = document.getElementById('closeProfileModal');
    
    if (closeProfileModal && profileModal) {
        closeProfileModal.addEventListener('click', () => {
            profileModal.classList.remove('active');
        });
    }
    
    if (profileModal) {
        profileModal.addEventListener('click', (e) => {
            if (e.target === profileModal) {
                profileModal.classList.remove('active');
            }
        });
    }
}

function initAuthModalForms() {
    const modalLoginForm = document.querySelector('#modalOverlay #loginForm');
    const modalSignupForm = document.querySelector('#modalOverlay #signupForm');

    if (modalLoginForm) {
        modalLoginForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const email = document.getElementById('loginEmail')?.value.trim() || '';
            const password = document.getElementById('loginPassword')?.value || '';

            if (!email || !password) {
                if (typeof Toast !== 'undefined') Toast.error('Please enter email and password', 'Error');
                return;
            }

            try {
                const response = await fetch('api/login.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email, password })
                });

                const data = await response.json();
                if (!data.success) {
                    if (typeof Toast !== 'undefined') Toast.error(data.message || 'Login failed', 'Error');
                    return;
                }

                if (typeof Toast !== 'undefined') Toast.success('Login successful', 'Success');
                window.location.href = data.redirect || 'index.php';
            } catch (error) {
                if (typeof Toast !== 'undefined') Toast.error('Login failed. Please try again.', 'Error');
            }
        });
    }

    if (modalSignupForm) {
        modalSignupForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const full_name = document.getElementById('userName')?.value.trim() || '';
            const phone = document.getElementById('userPhone')?.value.trim() || '';
            const email = document.getElementById('userEmail')?.value.trim() || '';
            const password = document.getElementById('signupPassword')?.value || '';

            if (!full_name || !email || !password) {
                if (typeof Toast !== 'undefined') Toast.error('Please fill required fields', 'Error');
                return;
            }

            try {
                const response = await fetch('api/register.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ full_name, phone, email, password })
                });

                const data = await response.json();
                if (!data.success) {
                    if (typeof Toast !== 'undefined') Toast.error(data.message || 'Registration failed', 'Error');
                    return;
                }

                if (typeof Toast !== 'undefined') Toast.success('Registration successful. Please login.', 'Success');
                document.getElementById('signupSection').style.display = 'none';
                document.getElementById('loginSection').style.display = 'block';
                const loginEmail = document.getElementById('loginEmail');
                if (loginEmail) loginEmail.value = email;
            } catch (error) {
                if (typeof Toast !== 'undefined') Toast.error('Registration failed. Please try again.', 'Error');
            }
        });
    }
}

// ==========================================
// PAGE NAVIGATION
// ==========================================
function hideAllSections() {
    const sections = [
        'homeHero', 'pricingSection', 'homeServices', 'fullServicesPage',
        'portfolioDetail', 'orderFormSection', 'aboutSection', 
        'portfolioSection', 'contactSection', 'trackingSection', 'reviewsSection'
    ];
    
    sections.forEach(id => {
        const el = document.getElementById(id);
        if (el) el.style.display = 'none';
    });
}

function showHomePage() {
    hideAllSections();
    const hero = document.getElementById('homeHero');
    const pricing = document.getElementById('pricingSection');
    const services = document.getElementById('homeServices');
    
    if (hero) hero.style.display = 'flex';
    if (pricing) pricing.style.display = 'block';
    if (services) services.style.display = 'block';
    
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function showServicesPage() {
    hideAllSections();
    const fullServices = document.getElementById('fullServicesPage');
    if (fullServices) {
        fullServices.style.display = 'block';
        renderServices();
    }
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function showPortfolioPage() {
    hideAllSections();
    const portfolio = document.getElementById('portfolioSection');
    if (portfolio) portfolio.style.display = 'block';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function showAboutPage() {
    hideAllSections();
    const about = document.getElementById('aboutSection');
    if (about) about.style.display = 'block';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function showContactPage() {
    hideAllSections();
    const contact = document.getElementById('contactSection');
    if (contact) contact.style.display = 'block';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function showTracking() {
    hideAllSections();
    const tracking = document.getElementById('trackingSection');
    if (tracking) tracking.style.display = 'block';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function showReviews() {
    hideAllSections();
    const reviews = document.getElementById('reviewsSection');
    if (reviews) reviews.style.display = 'block';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function showPortfolio(serviceName) {
    hideAllSections();
    const portfolioDetail = document.getElementById('portfolioDetail');
    const detailTitle = document.getElementById('detailTitle');
    const portfolioGrid = document.getElementById('portfolioGrid');
    
    if (portfolioDetail) portfolioDetail.style.display = 'block';
    if (detailTitle) detailTitle.textContent = serviceName;
    if (portfolioGrid) {
        portfolioGrid.innerHTML = generatePortfolioItems(serviceName);
    }
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function resolveServicePrice(serviceName) {
    const remotePrice = serviceSettingsByName[serviceName]?.basePrice;
    if (Number(remotePrice) > 0) return Number(remotePrice);
    return serviceBasePrices[serviceName] ?? serviceBasePrices['Custom Design'];
}

function formatLKR(amount) {
    return 'LKR ' + Number(amount || 0).toLocaleString();
}

function calculateDynamicPrice(designSize, fileFormat, defaultBasePrice = 750) {
    const normalizedSize = String(designSize || '').trim().toUpperCase();
    const normalizedFormat = String(fileFormat || '').trim().toUpperCase();

    const sizeBasePrice = normalizedSize === 'A3' ? 1000 : 750;
    let numericPrice = sizeBasePrice || defaultBasePrice;
    let displayPrice = formatLKR(numericPrice);

    if (normalizedFormat === 'PSD') {
        numericPrice = 1300;
        displayPrice = formatLKR(numericPrice);
    } else if (normalizedFormat === 'WEB') {
        numericPrice = 15000;
        displayPrice = 'LKR 15,000 Up';
    } else if (normalizedFormat === 'PDF' || normalizedFormat === 'PNG') {
        numericPrice = sizeBasePrice || defaultBasePrice;
        displayPrice = formatLKR(numericPrice);
    }

    return {
        numericPrice,
        displayPrice
    };
}

function updateOrderPriceUI() {
    const selectedPriceInput = document.getElementById('selectedPrice');
    const designSizeInput = document.getElementById('designSize');
    const fileFormatInput = document.getElementById('fileFormat');
    if (!selectedPriceInput || !designSizeInput || !fileFormatInput) return;

    const dynamicPrice = calculateDynamicPrice(designSizeInput.value, fileFormatInput.value, selectedOrderPrice);
    selectedOrderPrice = dynamicPrice.numericPrice;
    selectedPriceInput.value = dynamicPrice.displayPrice;
}

function initOrderPricing() {
    const designSizeInput = document.getElementById('designSize');
    const fileFormatInput = document.getElementById('fileFormat');
    if (!designSizeInput || !fileFormatInput) return;

    designSizeInput.addEventListener('input', updateOrderPriceUI);
    fileFormatInput.addEventListener('change', updateOrderPriceUI);
}

function showOrderForm(serviceName = 'Custom Design', price = null) {
    hideAllSections();
    const orderForm = document.getElementById('orderFormSection');
    const selectedServiceInput = document.getElementById('selectedService');
    const selectedPriceInput = document.getElementById('selectedPrice');

    selectedOrderService = (serviceName || 'Custom Design').trim();
    selectedOrderPrice = Number(price) > 0 ? Number(price) : resolveServicePrice(selectedOrderService);

    if (selectedServiceInput) {
        selectedServiceInput.value = selectedOrderService;
    }

    if (selectedPriceInput) {
        selectedPriceInput.value = formatLKR(selectedOrderPrice);
    }

    updateOrderPriceUI();

    if (orderForm) orderForm.style.display = 'block';
    window.scrollTo({ top: 0, behavior: 'smooth' });
}

function backToHome() {
    showHomePage();
}

function backToPortfolio() {
    showServicesPage();
}

// ==========================================
// SERVICES RENDERING
// ==========================================
const servicesData = [
    { id: 1, name: 'Logo & Branding', price: 'LKR 2500 Up', image: 'https://images.unsplash.com/photo-1626785774573-4b799315345d?w=500&format=webp' },
    { id: 2, name: 'Social Media Posts', price: 'LKR 1000 Up', image: 'https://images.unsplash.com/photo-1611162617474-5b21e879e113?w=500&format=webp' },
    { id: 3, name: 'Flyers & Brochures', price: 'LKR 1500 Up', image: 'https://images.unsplash.com/photo-1586717791821-3f44a563dc4c?w=500&format=webp' },
    { id: 4, name: 'Cover Pages', price: 'LKR 1000 Up', image: 'https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=500&format=webp' },
    { id: 5, name: 'Web Design', price: 'LKR 15,000 Up', image: 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?w=500&format=webp' },
    { id: 6, name: 'Business Cards', price: 'LKR 800 Up', image: 'https://images.unsplash.com/photo-1589829085413-56de8ae18c73?w=500&format=webp' },
    { id: 7, name: 'Banner Design', price: 'LKR 1200 Up', image: 'https://images.unsplash.com/photo-1563986768609-322da13575f3?w=500&format=webp' },
    { id: 8, name: 'Menu Design', price: 'LKR 2000 Up', image: 'https://images.unsplash.com/photo-1555396273-367ea4eb4db5?w=500&format=webp' }
];

function renderServices() {
    const grid = document.getElementById('mainServiceGrid');
    if (!grid) return;
    
    grid.innerHTML = servicesData.map(service => `
        <div class="card service-item reveal" data-name="${service.name.toLowerCase()}">
            <img src="${service.image}" alt="${service.name}" loading="lazy">
            <div class="card-body">
                <h3>${service.name}</h3>
                <span class="price">${service.price}</span>
                <button class="btn-new-design" onclick="showPortfolio('${service.name}')">
                    <i class="fa fa-eye"></i> View Portfolio
                </button>
            </div>
        </div>
    `).join('');
    
    // Re-initialize scroll animations for new elements
    initScrollAnimations();
}

function generatePortfolioItems(serviceName) {
    const items = [
        { img: 'https://images.unsplash.com/photo-1626785774573-4b799315345d?w=500&format=webp', title: 'Modern Design', desc: 'Creative Concept' },
        { img: 'https://images.unsplash.com/photo-1561070791-2526d30994b5?w=500&format=webp', title: 'Elegant Style', desc: 'Professional Look' },
        { img: 'https://images.unsplash.com/photo-1618005182384-a83a8bd57fbe?w=500&format=webp', title: 'Unique Concept', desc: 'Brand Identity' },
        { img: 'https://images.unsplash.com/photo-1558655146-d09347e92766?w=500&format=webp', title: 'Premium Quality', desc: 'High Resolution' }
    ];
    
    return items.map(item => `
        <div class="portfolio-item reveal">
            <img src="${item.img}" alt="${item.title}" loading="lazy">
            <div class="portfolio-overlay">
                <h3>${item.title}</h3>
                <p>${item.desc}</p>
            </div>
            <div class="portfolio-actions">
                <button type="button" class="portfolio-buy-btn" onclick="showOrderForm('${serviceName}', resolveServicePrice('${serviceName}'))">
                    Buy Now
                </button>
                <button type="button" class="portfolio-cart-btn" onclick="addToCart('${serviceName}', '${item.title}')">
                    <i class="fas fa-cart-plus"></i>
                </button>
            </div>
        </div>
    `).join('');
}

function initPortfolioPreview() {
    const modal = document.getElementById('portfolioPreviewModal');
    if (!modal) return;

    document.addEventListener('click', (event) => {
        const card = event.target.closest('.services .card');
        if (!card) return;

        event.preventDefault();
        event.stopPropagation();
        const title = card.querySelector('h3')?.textContent?.trim() || 'Design Preview';
        const image = card.querySelector('img')?.getAttribute('src') || '';
        const description = card.querySelector('p')?.textContent?.trim() || '';
        const price = resolveServicePrice(title);
        openPortfolioPreview({ title, image, description, price });
    });
}

function openPortfolioPreview(data) {
    const modal = document.getElementById('portfolioPreviewModal');
    if (!modal) return;

    const titleEl = document.getElementById('previewTitle');
    const descEl = document.getElementById('previewDescription');
    const imgEl = document.getElementById('previewImage');
    const priceEl = document.getElementById('previewPrice');
    const buyBtn = document.getElementById('previewBuyNow');
    const cartBtn = document.getElementById('previewCartBtn');

    if (titleEl) titleEl.textContent = data.title;
    if (descEl) descEl.textContent = data.description || 'Premium quality design preview';
    if (imgEl) imgEl.src = data.image;
    if (imgEl) imgEl.alt = data.title;
    if (priceEl) priceEl.textContent = formatLKR(data.price);

    if (buyBtn) {
        buyBtn.onclick = () => {
            closePortfolioPreview();
            window.location.href = `checkout.php?service=${encodeURIComponent(data.title)}&price=${encodeURIComponent(data.price)}`;
        };
    }
    if (cartBtn) {
        cartBtn.onclick = () => addToCart(data.title, data.title);
    }

    modal.classList.add('active');
    document.body.classList.add('modal-open');
    if (window.gsap) {
        gsap.fromTo('.preview-card', { y: 30, opacity: 0 }, { y: 0, opacity: 1, duration: 0.45, ease: 'power3.out' });
    }
}

function closePortfolioPreview() {
    const modal = document.getElementById('portfolioPreviewModal');
    if (!modal) return;
    modal.classList.remove('active');
    document.body.classList.remove('modal-open');
}

function addToCart(serviceName, itemTitle) {
    try {
        const cart = JSON.parse(localStorage.getItem('ab_cart') || '[]');
        cart.push({
            service: serviceName,
            item: itemTitle,
            price: resolveServicePrice(serviceName),
            addedAt: Date.now()
        });
        localStorage.setItem('ab_cart', JSON.stringify(cart));
        if (typeof Toast !== 'undefined') {
            Toast.success('Added to cart', 'Success');
        }
    } catch (error) {
        console.error('Cart error:', error);
    }
}

async function loadServiceSettings() {
    try {
        const response = await fetch('api/get-service-settings.php');
        const data = await response.json();
        if (!data.success || !Array.isArray(data.data)) return;

        serviceSettingsByName = {};
        data.data.forEach((item) => {
            if (!item?.name) return;
            serviceSettingsByName[item.name] = item;
            if (Number(item.base_price) > 0) {
                const amount = Number(item.base_price);
                serviceBasePrices[item.name] = amount;
                const cardPrice = document.querySelector(`.services .card[data-service="${item.name}"] .price`);
                if (cardPrice) {
                    cardPrice.textContent = item.name === 'Web Design' ? `LKR ${amount.toLocaleString()} Up` : `LKR ${amount.toLocaleString()} Up`;
                }
                const serviceItem = servicesData.find((service) => service.name === item.name);
                if (serviceItem) {
                    serviceItem.price = `LKR ${amount.toLocaleString()} Up`;
                }
            }
            if (item.image_url) {
                const serviceCardImage = document.querySelector(`.services .card[data-service="${item.name}"] img`);
                if (serviceCardImage) {
                    serviceCardImage.src = item.image_url;
                }
                const serviceItem = servicesData.find((service) => service.name === item.name);
                if (serviceItem) {
                    serviceItem.image = item.image_url;
                }
            }
        });
    } catch (error) {
        console.warn('Service settings unavailable:', error);
    }
}

function searchServices() {
    const searchTerm = document.getElementById('serviceSearch').value.toLowerCase();
    const items = document.querySelectorAll('.service-item');
    
    items.forEach(item => {
        const name = item.getAttribute('data-name');
        if (name.includes(searchTerm)) {
            item.style.display = 'block';
            item.classList.add('show');
        } else {
            item.style.display = 'none';
            item.classList.remove('show');
        }
    });
}

// ==========================================
// PORTFOLIO FILTER
// ==========================================
function initPortfolioFilter() {
    // Portfolio filter is initialized when the page loads
}

function filterPortfolio(category) {
    const items = document.querySelectorAll('.portfolio-item');
    const buttons = document.querySelectorAll('.filter-btn');
    
    // Update active button
    buttons.forEach(btn => btn.classList.remove('active'));
    event.target.classList.add('active');
    
    // Filter items
    items.forEach(item => {
        if (category === 'all' || item.classList.contains(category)) {
            item.style.display = 'block';
        } else {
            item.style.display = 'none';
        }
    });
}

// ==========================================
// REVIEW SLIDER
// ==========================================
function initReviewSlider() {
    const reviewSlider = document.getElementById('reviewSlider');
    if (!reviewSlider) return;
    
    startReviewSlider();
}

function startReviewSlider() {
    reviewInterval = setInterval(nextReview, 5000);
}

function stopReviewSlider() {
    clearInterval(reviewInterval);
}

function nextReview() {
    const reviewSlider = document.getElementById('reviewSlider');
    const cards = document.querySelectorAll('.review-card');
    if (!reviewSlider || cards.length === 0) return;
    
    currentReviewIndex = (currentReviewIndex + 1) % cards.length;
    reviewSlider.style.transform = `translateX(-${currentReviewIndex * 100}%)`;
}

function prevReview() {
    const reviewSlider = document.getElementById('reviewSlider');
    const cards = document.querySelectorAll('.review-card');
    if (!reviewSlider || cards.length === 0) return;
    
    currentReviewIndex = (currentReviewIndex - 1 + cards.length) % cards.length;
    reviewSlider.style.transform = `translateX(-${currentReviewIndex * 100}%)`;
}

// ==========================================
// LANGUAGE SWITCHER - ENHANCED WITH FADE
// ==========================================
function initLanguageSwitcher() {
    // Default language is Sinhala (si)
    changeLanguage('si');
}

/**
 * Change language with smooth fade animation
 * @param {string} lang - Language code ('si' or 'en')
 */
function changeLanguage(lang) {
    if (currentLang === lang) return;
    
    currentLang = lang;
    
    // Update button states
    const btnSi = document.getElementById('btn-si');
    const btnEn = document.getElementById('btn-en');
    
    if (btnSi) btnSi.classList.toggle('active', lang === 'si');
    if (btnEn) btnEn.classList.toggle('active', lang === 'en');
    
    // Get all elements that need translation
    const elements = document.querySelectorAll('[data-si][data-en]');
    const inputs = document.querySelectorAll('[data-si-placeholder][data-en-placeholder]');
    
    // Apply fade-out effect
    elements.forEach(el => el.classList.add('lang-fade'));
    
    // Change text after brief delay for fade effect
    setTimeout(() => {
        elements.forEach(el => {
            if (lang === 'si') {
                el.textContent = el.getAttribute('data-si');
            } else {
                el.textContent = el.getAttribute('data-en');
            }
            el.classList.remove('lang-fade');
        });
        
        // Update placeholders
        inputs.forEach(input => {
            if (lang === 'si') {
                input.placeholder = input.getAttribute('data-si-placeholder');
            } else {
                input.placeholder = input.getAttribute('data-en-placeholder');
            }
        });
    }, 150);
    
    // Store language preference
    localStorage.setItem('abStudioLang', lang);
}

// ==========================================
// CONTACT FORM
// ==========================================
function initContactForm() {
    const contactForm = document.getElementById('contactForm');
    if (!contactForm) return;
    
    contactForm.addEventListener('submit', handleContactSubmit);
}

function handleContactSubmit(e) {
    e.preventDefault();
    
    const name = document.getElementById('contactName').value.trim();
    const whatsapp = document.getElementById('contactWhatsApp').value.trim();
    const message = document.getElementById('contactMessage').value.trim();
    
    // Validation
    let isValid = true;
    
    if (!name) {
        showFieldError('contactName', 'contactNameError', true);
        isValid = false;
    } else {
        showFieldError('contactName', 'contactNameError', false);
    }
    
    if (!whatsapp || !validatePhone(whatsapp)) {
        showFieldError('contactWhatsApp', 'contactWhatsAppError', true);
        isValid = false;
    } else {
        showFieldError('contactWhatsApp', 'contactWhatsAppError', false);
    }
    
    if (!message) {
        showFieldError('contactMessage', 'contactMessageError', true);
        isValid = false;
    } else {
        showFieldError('contactMessage', 'contactMessageError', false);
    }
    
    if (!isValid) return;
    
    // Send to WhatsApp
    const whatsappMessage = `Name: ${name}%0APhone: ${whatsapp}%0AMessage: ${message}`;
    window.open(`https://wa.me/94704025586?text=${whatsappMessage}`, '_blank');
    
    if (typeof Toast !== 'undefined') {
        Toast.success('Message sent successfully!', 'Success');
    }
    contactForm.reset();
}

// ==========================================
// ORDER FORM - FIXED VERSION
// ==========================================
function processOrder(e) {
    e.preventDefault();
    
    const fullName = document.getElementById('fullName').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const email = document.getElementById('email').value.trim();
    const designSize = document.getElementById('designSize').value.trim();
    const coverDetails = document.getElementById('coverDetails')?.value.trim() || '';
    const printMood = document.getElementById('printMood')?.value || '';
    const fileFormat = document.getElementById('fileFormat').value;
    const deliveryMethod = document.getElementById('deliveryMethod').value;
    
    // Validation
    let isValid = true;
    
    if (!fullName) {
        showFieldError('fullName', 'fullNameError', true);
        isValid = false;
    } else {
        showFieldError('fullName', 'fullNameError', false);
    }
    
    if (!phone || !validatePhone(phone)) {
        showFieldError('phone', 'phoneError', true);
        isValid = false;
    } else {
        showFieldError('phone', 'phoneError', false);
    }
    
    if (!email || !validateEmail(email)) {
        showFieldError('email', 'emailError', true);
        isValid = false;
    } else {
        showFieldError('email', 'emailError', false);
    }
    
    if (!isValid) return;
    
    // Store order data in sessionStorage for payment page
    const selectedServiceInput = document.getElementById('selectedService');
    const selectedPriceInput = document.getElementById('selectedPrice');
    const serviceName = (selectedServiceInput?.value?.trim() || selectedOrderService || 'Custom Design').trim();
    const dynamicPrice = calculateDynamicPrice(designSize, fileFormat, selectedOrderPrice > 0 ? selectedOrderPrice : resolveServicePrice(serviceName));
    const resolvedPrice = dynamicPrice.numericPrice;

    if (selectedPriceInput) {
        selectedPriceInput.value = dynamicPrice.displayPrice;
    }

    const orderData = {
        fullName,
        phone,
        email,
        designSize,
        coverDetails,
        printMood,
        fileFormat,
        deliveryMethod,
        service: serviceName,
        price: resolvedPrice
    };
    
    // Store with error handling
    try {
        sessionStorage.setItem('orderData', JSON.stringify(orderData));
        console.log('Order data saved to sessionStorage:', orderData);
        
        // Show success toast before redirect
        if (typeof Toast !== 'undefined') {
            Toast.success('Order details saved. Redirecting to payment...', 'Success');
        }
        
        // FIXED: Redirect to payment page with proper path
        setTimeout(() => {
            window.location.href = 'payment.php';
        }, 1000);
    } catch (error) {
        console.error('Error saving order data:', error);
        if (typeof Toast !== 'undefined') {
            Toast.error('Error saving order data. Please try again.', 'Error');
        }
    }
}

// ==========================================
// TRACKING FUNCTION
// ==========================================
async function trackOrder() {
    const idInput = document.getElementById('orderIDInput');
    const id = idInput.value.trim().toUpperCase();
    const resultArea = document.getElementById('trackingResult');
    const msg = document.getElementById('trackMessage');
    const bar = document.getElementById('progressBar');
    const orderDetails = document.getElementById('orderDetails');

    msg.className = '';
    msg.style.color = '';

    if (!id) {
        msg.innerText = "කරුණාකර ඇණවුම් අංකයක් ඇතුළත් කරන්න.";
        msg.className = 'error';
        resultArea.style.display = 'none';
        orderDetails.style.display = 'none';
        idInput.focus();
        return;
    }

    msg.innerText = "සොයා බලමින්...";
    msg.style.color = "#6c5ce7";

    try {
        // Try to fetch from PHP backend first
        const response = await fetch(`api/get-orders.php?search=${encodeURIComponent(id)}`);
        const data = await response.json();
        
        if (data.success && data.data.length > 0) {
            const orderData = data.data[0];
            const statusSteps = {
                'Pending': 1,
                'Designing': 2,
                'Review': 3,
                'Completed': 4,
                'Delivered': 4
            };
            
            const stepNum = statusSteps[orderData.status] || 1;
            
            resultArea.style.display = 'flex';
            orderDetails.style.display = 'block';
            msg.className = 'success';
            msg.innerText = getStatusMessage(orderData.status);

            const progressWidth = ((stepNum - 1) / 3) * 100;
            setTimeout(() => {
                bar.style.width = progressWidth + '%';
            }, 100);

            for (let i = 1; i <= 4; i++) {
                const step = document.getElementById('step' + i);
                step.classList.remove('active', 'completed');
                if (i < stepNum) {
                    step.classList.add('completed');
                } else if (i === stepNum) {
                    step.classList.add('active');
                }
            }

            populateTrackedOrderDetails(orderData, false);
        } else {
            // Fallback to Firebase if PHP returns no results
            await trackOrderFirebase(id);
        }
    } catch (error) {
        console.error('Error tracking order:', error);
        // Fallback to Firebase
        await trackOrderFirebase(id);
    }
}

async function trackOrderFirebase(id) {
    const resultArea = document.getElementById('trackingResult');
    const msg = document.getElementById('trackMessage');
    const bar = document.getElementById('progressBar');
    const orderDetails = document.getElementById('orderDetails');
    
    try {
        const orderDoc = await db.collection('orders').doc(id).get();
        
        if (orderDoc.exists) {
            const orderData = orderDoc.data();
            const statusSteps = {
                'Pending': 1,
                'Designing': 2,
                'Review': 3,
                'Completed': 4,
                'Delivered': 4
            };
            
            const stepNum = statusSteps[orderData.status] || 1;
            
            resultArea.style.display = 'flex';
            orderDetails.style.display = 'block';
            msg.className = 'success';
            msg.innerText = getStatusMessage(orderData.status);

            const progressWidth = ((stepNum - 1) / 3) * 100;
            setTimeout(() => {
                bar.style.width = progressWidth + '%';
            }, 100);

            for (let i = 1; i <= 4; i++) {
                const step = document.getElementById('step' + i);
                step.classList.remove('active', 'completed');
                if (i < stepNum) {
                    step.classList.add('completed');
                } else if (i === stepNum) {
                    step.classList.add('active');
                }
            }

            populateTrackedOrderDetails(orderData, true);
        } else {
            msg.innerText = "ඇණවුම් අංකය නොමැත. කරුණාකර නැවත පරීක්ෂා කරන්න.";
            msg.className = 'error';
            resultArea.style.display = 'none';
            orderDetails.style.display = 'none';
        }
    } catch (error) {
        msg.innerText = "දත්ත ලබා ගැනීමේ දෝෂයකි. නැවත උත්සාහ කරන්න.";
        msg.className = 'error';
        resultArea.style.display = 'none';
        orderDetails.style.display = 'none';
        
        if (typeof Toast !== 'undefined') {
            Toast.error('Error tracking order. Please try again.', 'Error');
        }
    }
}

function setTrackField(id, value) {
    const el = document.getElementById(id);
    if (el) {
        el.innerText = value ?? 'N/A';
    }
}

function populateTrackedOrderDetails(orderData, isFirebase = false) {
    const customerName = isFirebase ? (orderData.customerName || orderData.customer_name) : orderData.customer_name;
    const createdDate = isFirebase ? (orderData.date || orderData.created_at) : orderData.created_at;

    setTrackField('trackOrderId', orderData.order_id || orderData.id || 'N/A');
    setTrackField('trackStatus', orderData.status || 'Pending');
    setTrackField('trackService', orderData.service || 'N/A');
    setTrackField('trackCustomer', customerName || 'N/A');
    setTrackField('trackEmail', orderData.email || 'N/A');
    setTrackField('trackPhone', orderData.phone || 'N/A');
    setTrackField('trackDesignSize', orderData.design_size || orderData.designSize || 'N/A');
    setTrackField('trackDeliveryMethod', orderData.delivery_method || orderData.deliveryMethod || 'N/A');
    setTrackField('trackPaymentMethod', orderData.payment_method || orderData.paymentMethod || 'N/A');
    setTrackField('trackDate', createdDate ? new Date(createdDate).toLocaleDateString() : 'N/A');
    setTrackField('trackAmount', 'LKR ' + (orderData.price || '0'));
    setTrackField('trackDesignDetails', orderData.design_details || orderData.designDetails || 'N/A');
}

function getStatusMessage(status) {
    const messages = {
        'Pending': 'ඔබේ ඇණවුම ලැබී ඇත. ඉක්මනින් ක්‍රියාත්මක වේ.',
        'Designing': 'ඔබේ ඩිසයිනය නිර්මාණය කරමින් පවතී.',
        'Review': 'ඔබේ ඩිසයිනය සමාලෝචනයට ඉදිරිපත් කර ඇත.',
        'Completed': 'ඔබේ ඩිසයිනය සම්පූර්ණයි!',
        'Delivered': 'ඔබේ ඇණවුම බාරදී ඇත.'
    };
    return messages[status] || 'ස්ථිතිය: ' + status;
}

// ==========================================
// LAZY LOADING
// ==========================================
function initLazyLoading() {
    // Check if browser supports native lazy loading
    if ('loading' in HTMLImageElement.prototype) {
        // Browser supports native lazy loading
        const lazyImages = document.querySelectorAll('img[loading="lazy"]');
        lazyImages.forEach(img => {
            img.addEventListener('load', () => {
                img.classList.add('loaded');
            });
        });
    } else {
        // Fallback for browsers that don't support native lazy loading
        const lazyImages = document.querySelectorAll('img[loading="lazy"]');
        
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src || img.src;
                    img.classList.add('loaded');
                    observer.unobserve(img);
                }
            });
        });
        
        lazyImages.forEach(img => imageObserver.observe(img));
    }
}

// ==========================================
// UTILITY FUNCTIONS
// ==========================================
// නිවැරදි කරන ලද Email Validation කේතය
function validateEmail(email) {
    // කලින් තිබුණ වැරදි කේතය: const re = /^[^\s@]+@[\s@]+\.[^\s@]+$/;
    const re = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return re.test(email);
}

function validatePhone(phone) {
    const re = /^(07|\+947)[0-9]{8}$/;
    return re.test(phone.replace(/\s/g, ''));
}

function showFieldError(fieldId, errorId, show) {
    const field = document.getElementById(fieldId);
    const error = document.getElementById(errorId);
    
    if (field && error) {
        if (show) {
            field.classList.add('error');
            error.classList.add('show');
        } else {
            field.classList.remove('error');
            error.classList.remove('show');
        }
    }
}

// ==========================================
// EXPORTS FOR OTHER SCRIPTS
// ==========================================
window.showHomePage = showHomePage;
window.showServicesPage = showServicesPage;
window.showPortfolioPage = showPortfolioPage;
window.showAboutPage = showAboutPage;
window.showContactPage = showContactPage;
window.showTracking = showTracking;
window.showReviews = showReviews;
window.showPortfolio = showPortfolio;
window.showOrderForm = showOrderForm;
window.backToHome = backToHome;
window.backToPortfolio = backToPortfolio;
window.changeLanguage = changeLanguage;
window.searchServices = searchServices;
window.filterPortfolio = filterPortfolio;
window.nextReview = nextReview;
window.prevReview = prevReview;
window.processOrder = processOrder;
window.toggleMobileMenu = toggleMobileMenu;
window.trackOrder = trackOrder;
window.closePortfolioPreview = closePortfolioPreview;
window.addToCart = addToCart;

