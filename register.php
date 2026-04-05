<?php
/**
 * AB Studio - Registration Page
 * 
 * User registration page with email/password.
 */

define('AB_STUDIO', true);

// Set page-specific variables
$pageTitle = 'Register - AB Studio';
$pageDescription = 'Create an AB Studio account to manage your orders and get exclusive benefits.';
$pageStyles = ['auth'];

// Include required files
require_once 'db-config.php';
require_once 'includes/auth.php';

// Redirect if already logged in
if (isLoggedIn()) {
    header('Location: index.php');
    exit;
}

// Handle registration form submission
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $fullName = trim($_POST['full_name'] ?? '');
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $phone = trim($_POST['phone'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';
        
        // Validation
        if (empty($fullName) || empty($email) || empty($password)) {
            $error = 'Please fill in all required fields.';
        } elseif (strlen($password) < 6) {
            $error = 'Password must be at least 6 characters long.';
        } elseif ($password !== $confirmPassword) {
            $error = 'Passwords do not match.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $error = 'Please enter a valid email address.';
        } else {
            // Register user
            $result = registerUser($fullName, $email, $password, $phone);
            
            if ($result['success']) {
                $success = $result['message'];
                // Optionally auto-login
                // loginUser($email, $password);
                // header('Location: index.php');
                // exit;
            } else {
                $error = $result['message'];
            }
        }
    }
}

$csrfToken = generateCsrfToken();

// Include required files
require_once 'includes/header.php';
?>

<!-- Registration Section -->
<section class="auth-section">
    <div class="auth-container">
        <div class="auth-card">
            <!-- Auth Header -->
            <div class="auth-header">
                <a href="index.php" class="auth-logo">
                    <span class="logo-text">AB<span class="logo-highlight">Studio</span></span>
                </a>
                <h1 data-si="නව ගිණුමක් සාදන්න" data-en="Create New Account">Create New Account</h1>
                <p data-si="ඔබගේ ඇණවුම් කළමනාකරණය කිරීමට හා විශේෂ ප්‍රතිලාභ ලබා ගැනීමට register වන්න" data-en="Register to manage your orders and get exclusive benefits">Register to manage your orders and get exclusive benefits</p>
            </div>
            
            <!-- Error Message -->
            <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-circle"></i>
                <span><?php echo htmlspecialchars($error); ?></span>
            </div>
            <?php endif; ?>
            
            <!-- Success Message -->
            <?php if ($success): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i>
                <span><?php echo htmlspecialchars($success); ?></span>
                <p class="mt-2">
                    <a href="login.php" class="btn btn-primary btn-sm">
                        <i class="fas fa-sign-in-alt"></i> Proceed to Login
                    </a>
                </p>
            </div>
            <?php else: ?>
            
            <!-- Registration Form -->
            <form id="registerForm" method="POST" action="register.php" class="auth-form">
                <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                
                <div class="form-group">
                    <label for="full_name" data-si="සම්පූර්ණ නම *" data-en="Full Name *">Full Name *</label>
                    <div class="input-group">
                        <i class="fas fa-user"></i>
                        <input type="text" id="full_name" name="full_name" placeholder="John Doe" required 
                               value="<?php echo htmlspecialchars($_POST['full_name'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email" data-si="Email ලිපිනය *" data-en="Email Address *">Email Address *</label>
                    <div class="input-group">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" placeholder="your@email.com" required 
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="phone" data-si="දුරකථන අංකය" data-en="Phone Number">Phone Number</label>
                    <div class="input-group">
                        <i class="fas fa-phone"></i>
                        <input type="tel" id="phone" name="phone" placeholder="07XXXXXXXX" 
                               value="<?php echo htmlspecialchars($_POST['phone'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="form-row">
                    <div class="form-group">
                        <label for="password" data-si="මුරපදය *" data-en="Password *">Password *</label>
                        <div class="input-group">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="password" name="password" placeholder="Min 6 characters" required>
                            <button type="button" class="toggle-password" onclick="togglePassword('password')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password" data-si="මුරපදය තහවුරු කරන්න *" data-en="Confirm Password *">Confirm Password *</label>
                        <div class="input-group">
                            <i class="fas fa-lock"></i>
                            <input type="password" id="confirm_password" name="confirm_password" placeholder="Re-enter password" required>
                            <button type="button" class="toggle-password" onclick="togglePassword('confirm_password')">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="form-group">
                    <label class="checkbox-label terms-label">
                        <input type="checkbox" name="agree_terms" required>
                        <span data-si="මම <a href='terms.php'>සේවා කොන්දේසි</a> හා <a href='privacy.php'>පෞද්ගලිකත්ව ප්‍රතිපත්තිය</a> එකඟ වෙමි" data-en="I agree to the Terms of Service and Privacy Policy">I agree to the <a href='terms.php'>Terms of Service</a> and <a href='privacy.php'>Privacy Policy</a></span>
                    </label>
                </div>
                
                <button type="submit" class="btn-auth" data-si="Register වන්න" data-en="Register">
                    <i class="fas fa-user-plus"></i> Register
                </button>
            </form>
            
            <!-- Social Login -->
            <div class="social-login">
                <div class="divider">
                    <span data-si="හෝ" data-en="OR">OR</span>
                </div>
                <button type="button" class="btn-social btn-google" onclick="registerWithGoogle()">
                    <i class="fab fa-google"></i>
                    <span data-si="Google සමඟ Register වන්න" data-en="Register with Google">Register with Google</span>
                </button>
            </div>
            
            <?php endif; ?>
            
            <!-- Auth Footer -->
            <div class="auth-footer">
                <p data-si="දැනටමත් ගිණුමක් තිබේද?" data-en="Already have an account?">Already have an account?</p>
                <a href="login.php" class="btn-link" data-si="Login වන්න" data-en="Login">Login</a>
            </div>
        </div>
        
        <!-- Auth Image -->
        <div class="auth-image">
            <img src="https://images.unsplash.com/photo-1558655146-d09347e92766?w=800" alt="AB Studio">
            <div class="auth-image-overlay">
                <h3 data-si="AB Studio සමඟ එක්වන්න" data-en="Join AB Studio">Join AB Studio</h3>
                <p data-si="විශිෂ්ට ඩිසයින් සේවාවන් ලබා ගැනීමට අදම register වන්න" data-en="Register today to get amazing design services">Register today to get amazing design services</p>
            </div>
        </div>
    </div>
</section>

<script>
// Toggle password visibility
function togglePassword(fieldId) {
    const field = document.getElementById(fieldId);
    const button = field.nextElementSibling;
    const icon = button.querySelector('i');
    
    if (field.type === 'password') {
        field.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        field.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Google registration
function registerWithGoogle() {
    const provider = new firebase.auth.GoogleAuthProvider();
    
    firebase.auth().signInWithPopup(provider)
        .then((result) => {
            return result.user.getIdToken();
        })
        .then((idToken) => {
            return fetch('api/social-register.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    token: idToken,
                    provider: 'google'
                })
            });
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                Toast.success('Registration successful! Redirecting...', 'Success');
                setTimeout(() => {
                    window.location.href = data.redirect || 'login.php';
                }, 1500);
            } else {
                Toast.error(data.message || 'Registration failed', 'Error');
            }
        })
        .catch((error) => {
            console.error('Google registration error:', error);
            Toast.error('Google registration failed. Please try again.', 'Error');
        });
}

// Form validation
document.getElementById('registerForm')?.addEventListener('submit', async function(e) {
    e.preventDefault();

    const fullName = document.getElementById('full_name').value.trim();
    const email = document.getElementById('email').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    const agreeTerms = document.querySelector('input[name="agree_terms"]').checked;
    
    if (!fullName || !email || !password || !confirmPassword) {
        Toast.error('Please fill in all required fields', 'Error');
        return false;
    }
    
    if (password.length < 6) {
        Toast.error('Password must be at least 6 characters long', 'Error');
        return false;
    }
    
    if (password !== confirmPassword) {
        Toast.error('Passwords do not match', 'Error');
        return false;
    }
    
    if (!agreeTerms) {
        Toast.error('Please agree to the Terms of Service and Privacy Policy', 'Error');
        return false;
    }
    
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner"></span> Registering...';

    try {
        const response = await fetch('api/register.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                full_name: fullName,
                phone,
                email,
                password
            })
        });

        const data = await response.json();
        if (!data.success) {
            Toast.error(data.message || 'Registration failed', 'Error');
            return false;
        }

        Toast.success('Registration successful! Redirecting to login...', 'Success');
        setTimeout(() => {
            window.location.href = data.redirect || 'login.php';
        }, 800);
    } catch (error) {
        Toast.error('Registration failed. Please try again.', 'Error');
    } finally {
        submitBtn.disabled = false;
        submitBtn.innerHTML = originalText;
    }
});
</script>

<?php
// Include footer
include 'includes/footer.php';
?>



