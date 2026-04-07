<?php
/**
 * Footer Template
 * 
 * This file contains the common footer for all pages.
 * Include this at the bottom of every page using: include 'includes/footer.php';
 */

// Prevent direct access to this file
if (!defined('AB_STUDIO')) {
    header('HTTP/1.0 403 Forbidden');
    exit('Direct access to this file is not allowed.');
}
$hideSiteChrome = !empty($hideSiteChrome);

if (!function_exists('outputFirebaseScripts')) {
    function outputFirebaseScripts($defer = true) {
        $deferAttr = $defer ? ' defer' : '';
        echo '<script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-app-compat.js"' . $deferAttr . '></script>';
        echo '<script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-auth-compat.js"' . $deferAttr . '></script>';
        echo '<script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-firestore-compat.js"' . $deferAttr . '></script>';
        echo '<script src="https://www.gstatic.com/firebasejs/9.22.0/firebase-storage-compat.js"' . $deferAttr . '></script>';
    }
}

if (!function_exists('outputFirebaseInit')) {
    function outputFirebaseInit() {
        echo '<script>const firebaseConfig={apiKey:"AIzaSyDzX0h3qZ3v8xR9yK2mN4pQ5sT7uV9wX0y",authDomain:"ab-studio-2024.firebaseapp.com",projectId:"ab-studio-2024",storageBucket:"ab-studio-2024.appspot.com",messagingSenderId:"123456789012",appId:"1:123456789012:web:abcdef1234567890abcdef",measurementId:"G-XXXXXXXXXX"};</script>';
    }
}

if (!function_exists('assetUrl')) {
    function assetUrl(string $path): string {
        $normalizedPath = ltrim(str_replace('\\', '/', $path), '/');
        $fullPath = __DIR__ . '/../' . $normalizedPath;
        $version = file_exists($fullPath) ? filemtime($fullPath) : time();
        return $normalizedPath . '?v=' . $version;
    }
}
?>
    </main>

    <?php if (!$hideSiteChrome): ?>
    <footer>
        <div class="footer-content">
            <div>
                <img src="images/ab-studio-logo.png" alt="Ab Studio" height="60" loading="lazy" onerror="this.style.display='none'; this.nextElementSibling.style.display='block'">
                <h3 style="display: none; color: var(--primary-color);">AB Studio</h3>
                <p style="margin-top:15px">Abhiman Gihan Bandara<br>Founder of Ab Studio</p>
                <p style="color: #636e72; margin-top: 10px; font-size: 0.9rem;" data-si="Creative Design Agency Est. 2024" data-en="Creative Design Agency Est. 2024">Creative Design Agency<br>Est. 2024</p>
            </div>
            
            <div>
                <h4 data-si="Useful Links" data-en="Useful Links">Useful Links</h4>
                <p onclick="showServicesPage()" data-si="Services" data-en="Services">Services</p>
                <p onclick="showPortfolioPage()" data-si="Portfolio" data-en="Portfolio">Portfolio</p>
                <p onclick="showAboutPage()" data-si="About Us" data-en="About Us">About Us</p>
            </div>
            <div>
                <h4 data-si="Support" data-en="Support">Support</h4>
                <p onclick="showContactPage()" data-si="Contact" data-en="Contact">Contact</p>
                <p onclick="showTracking()" data-si="Track Order" data-en="Track Order">Track Order</p>
                <p data-si="Privacy Policy" data-en="Privacy Policy">Privacy Policy</p>
            </div>
            <div>
                <h4 data-si="Contact Info" data-en="Contact Info">Contact Info</h4>
                <p><i class="fas fa-phone" style="color: var(--primary-color); margin-right: 8px;"></i> 0766885161</p>
                <p><i class="fab fa-whatsapp" style="color: #25D366; margin-right: 8px;"></i> 0704025586</p>
                <p><i class="fas fa-envelope" style="color: var(--primary-color); margin-right: 8px;"></i> hello@abstudio.lk</p>
            </div>
        </div>
        <hr style="margin-top: 30px; border: none; height: 1px; background: #eee;">
        <p style="text-align: center; margin-top: 25px; font-size: 0.9rem; color: #636e72;">
            <i class="fas fa-heart" style="color: #e74c3c;"></i> Copyright &copy; <?php echo date('Y'); ?> Ab Studio. <span data-si="All Rights Reserved." data-en="All Rights Reserved.">All Rights Reserved.</span>
        </p>
    </footer>

    <!-- WhatsApp Float Button -->
    <a href="https://wa.me/94704025586" class="whatsapp-float" aria-label="Contact us on WhatsApp">
        <i class="fab fa-whatsapp"></i> <span data-si="Click to join with us!" data-en="Click to join with us!">Click to join with us!</span>
    </a>
    <?php endif; ?>

    <!-- Firebase SDK -->
    <?php outputFirebaseScripts(false); ?>
    
    <!-- Firebase Configuration -->
    <?php outputFirebaseInit(); ?>
    
    <!-- Initialize Firebase -->
    <script>
        // Initialize Firebase
        firebase.initializeApp(firebaseConfig);
        const auth = firebase.auth();
        const db = firebase.firestore();
        const storage = firebase.storage();
    </script>

    <?php if (!$hideSiteChrome): ?>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
    <!-- Main JavaScript -->
    <script src="<?php echo htmlspecialchars(assetUrl('js/main.js'), ENT_QUOTES, 'UTF-8'); ?>"></script>
    <?php endif; ?>
    
    <!-- Page-specific scripts -->
    <?php if (isset($pageScripts) && is_array($pageScripts)): ?>
        <?php foreach ($pageScripts as $script): ?>
            <script src="<?php echo htmlspecialchars(assetUrl('js/' . $script . '.js'), ENT_QUOTES, 'UTF-8'); ?>"></script>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
