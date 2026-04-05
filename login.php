<?php
/**
 * AB Studio - Login Page
 *
 * User login page with email/password authentication.
 */

define('AB_STUDIO', true);

require_once 'db-config.php';
require_once 'includes/auth.php';


// Set page-specific variables
$pageTitle = 'Login - AB Studio';
$pageDescription = 'Login to your AB Studio account to manage your orders and profile.';
$pageStyles = ['auth'];

// Redirect if already logged in
if (isLoggedIn()) {
    $redirect = !empty($_GET['redirect']) ? $_GET['redirect'] : 'index.php';
    if (preg_match('#^https?://#i', $redirect)) {
        $redirect = 'index.php';
    }
    if (isAdmin()) {
        $redirect = 'admin.php';
    }
    header('Location: ' . $redirect);
    exit;
}

// Handle login form submission
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Verify CSRF token
    if (!verifyCsrfToken($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } else {
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
        $password = $_POST['password'] ?? '';
        $remember = isset($_POST['remember']);
        
        if (empty($email) || empty($password)) {
            $error = 'Please enter both email and password.';
        } else {
            $result = loginUser($email, $password);
            
            if ($result['success']) {
                $redirect = !empty($_POST['redirect']) ? trim($_POST['redirect']) : 'index.php';
                if (preg_match('#^https?://#i', $redirect)) {
                    $redirect = 'index.php';
                }
                
                // If admin, redirect to admin dashboard
                if ($result['user']['role'] === 'admin') {
                    $redirect = 'admin.php';
                }
                
                header('Location: ' . $redirect);
                exit;
            } else {
                $error = $result['message'];
            }
        }
    }
}

$csrfToken = generateCsrfToken();
$redirect = !empty($_GET['redirect']) ? $_GET['redirect'] : 'index.php';
if (preg_match('#^https?://#i', $redirect)) {
    $redirect = 'index.php';
}

// Include required files
require_once 'includes/header.php';
?>

<!-- Login Section -->
<section class="auth-section">
    <div class="auth-container">
        <div class="auth-card">
            <!-- Auth Header -->
            <div class="auth-header">
                <a href="index.php" class="auth-logo">
                    <span class="logo-text">AB<span class="logo-highlight">Studio</span></span>
                </a>
                <h1 data-si="???? ?????? Login ????" data-en="Login to Your Account">Login to Your Account</h1>
                <p data-si="???? ?????? ????????? ?????? ?? ?? ?????? ?????? login ????" data-en="Login to manage your orders or place new orders">Login to manage your orders or place new orders</p>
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
            </div>
            <?php endif; ?>
            
            <!-- Login Form -->
            <form id="loginPageForm" method="POST" action="login.php" class="auth-form">
                <input type="hidden" name="csrf_token" value="<?php echo $csrfToken; ?>">
                <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($redirect); ?>">
                
                <div class="form-group">
                    <label for="email" data-si="Email ??????" data-en="Email Address">Email Address</label>
                    <div class="input-group">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" placeholder="your@email.com" required 
                               value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password" data-si="??????" data-en="Password">Password</label>
                    <div class="input-group">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                        <button type="button" class="toggle-password" onclick="togglePassword('password')">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <div class="form-options">
                    <label class="checkbox-label">
                        <input type="checkbox" name="remember" value="1">
                        <span data-si="??? ??? ??? ????" data-en="Remember me">Remember me</span>
                    </label>
                    <a href="forgot-password.php" class="forgot-link" data-si="?????? ???? ??????" data-en="Forgot password?">Forgot password?</a>
                </div>
                
                <button type="submit" class="btn-auth" data-si="Login ????" data-en="Login">
                    <i class="fas fa-sign-in-alt"></i> Login
                </button>
            </form>
            
            <!-- Social Login -->
            <div class="social-login">
                <div class="divider">
                    <span data-si="??" data-en="OR">OR</span>
                </div>
                <button type="button" class="btn-social btn-google" onclick="loginWithGoogle()">
                    <i class="fab fa-google"></i>
                    <span data-si="Google ??? Login ????" data-en="Login with Google">Login with Google</span>
                </button>
            </div>
            
            <!-- Auth Footer -->
            <div class="auth-footer">
                <p data-si="??????? ??????" data-en="Don't have an account?">Don't have an account?</p>
                <a href="register.php" class="btn-link" data-si="Register ????" data-en="Register">Register</a>
            </div>
        </div>
        
        <!-- Auth Image -->
        <div class="auth-image">
            <img src="https://images.unsplash.com/photo-1551434678-e076c223a692?w=800" alt="AB Studio">
            <div class="auth-image-overlay">
                <h3 data-si="AB Studio ??? ???????? ?????????" data-en="Welcome to AB Studio">Welcome to AB Studio</h3>
                <p data-si="????? ?????? ??? 1 ??????????? ????????? ??????? ?????" data-en="Sri Lanka's #1 Creative Graphic Design Agency">Sri Lanka's #1 Creative Graphic Design Agency</p>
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

// Google login
function loginWithGoogle() {
    const provider = new firebase.auth.GoogleAuthProvider();
    
    firebase.auth().signInWithPopup(provider)
        .then((result) => {
            // Send token to backend
            return result.user.getIdToken();
        })
        .then((idToken) => {
            // Send to PHP backend for verification and session creation
            return fetch('api/social-login.php', {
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
                window.location.href = data.redirect || 'index.php';
            } else {
                Toast.error(data.message || 'Login failed', 'Error');
            }
        })
        .catch((error) => {
            console.error('Google login error:', error);
            Toast.error('Google login failed. Please try again.', 'Error');
        });
}

// Form validation
document.getElementById('loginPageForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    
    if (!email || !password) {
        Toast.error('Please fill in all fields', 'Error');
        return false;
    }
    
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<span class="spinner"></span> Logging in...';

    try {
        const response = await fetch('api/login.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ email, password })
        });

        const data = await response.json();
        if (!data.success) {
            Toast.error(data.message || 'Login failed', 'Error');
            return false;
        }

        window.location.href = data.redirect || 'index.php';
    } catch (error) {
        Toast.error('Login failed. Please try again.', 'Error');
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



