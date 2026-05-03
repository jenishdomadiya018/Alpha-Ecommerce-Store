<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Alpha Delivery</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* ================== THEME VARIABLES ================== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        :root {
            --primary: #4361ee;
            --primary-dark: #3a56d4;
            --secondary: #7209b7;
            --accent: #f72585;
            --light: #f8f9fa;
            --dark: #212529;
            --gray: #6c757d;
            --light-gray: #e9ecef;
            --success: #2ecc71;
            --warning: #f39c12;
            --danger: #e74c3c;
            --border-radius: 12px;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        body {
            background-color: #f5f7fb;
            color: var(--dark);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* ================== HEADER ================== */
        .header {
            background: white;
            box-shadow: var(--shadow);
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .logo h1 {
            color: var(--primary);
            font-size: 1.8rem;
        }

        .logo span {
            color: var(--accent);
        }

        .logo p {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .demo-login {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            padding: 8px 15px;
            border-radius: 8px;
            transition: var(--transition);
            border: 1px solid var(--primary);
        }

        .demo-login:hover {
            background-color: rgba(67, 97, 238, 0.1);
        }

        /* ================== AUTH CONTAINER ================== */
        .auth-container {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 20px;
        }

        .auth-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            width: 100%;
            max-width: 450px;
            overflow: hidden;
        }

        .auth-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            padding: 30px;
            text-align: center;
        }

        .auth-header h2 {
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .auth-header p {
            opacity: 0.9;
            font-size: 0.95rem;
        }

        .auth-body {
            padding: 30px;
        }

        /* ================== FORM STYLES ================== */
        .form-group {
            margin-bottom: 20px;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
            font-size: 0.9rem;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--light-gray);
            border-radius: 8px;
            font-size: 0.95rem;
            transition: var(--transition);
            background-color: white;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        .form-control.error {
            border-color: var(--danger);
        }

        .form-control.success {
            border-color: var(--success);
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
        }

        .input-with-icon input {
            padding-left: 45px;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--gray);
            cursor: pointer;
            background: none;
            border: none;
            font-size: 1rem;
        }

        /* ================== BUTTONS ================== */
        .btn {
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-size: 0.95rem;
            width: 100%;
        }

        .btn i {
            font-size: 0.9rem;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: var(--light-gray);
            color: var(--dark);
        }

        .btn-secondary:hover {
            background-color: #dde1e7;
            transform: translateY(-2px);
        }

        /* ================== FOOTER ================== */
        .auth-footer {
            text-align: center;
            padding: 20px;
            border-top: 1px solid var(--light-gray);
            background-color: var(--light);
        }

        .auth-footer p {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .auth-footer a {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
        }

        .auth-footer a:hover {
            text-decoration: underline;
        }

        /* ================== LINKS ================== */
        .form-links {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            flex-wrap: wrap;
            gap: 10px;
        }

        .form-links a {
            color: var(--primary);
            text-decoration: none;
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .form-links a:hover {
            text-decoration: underline;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .remember-me input {
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        .remember-me label {
            font-size: 0.9rem;
            color: var(--gray);
            cursor: pointer;
        }

        /* ================== ERROR MESSAGES ================== */
        .error-message {
            color: var(--danger);
            font-size: 0.85rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* ================== DEMO CREDENTIALS ================== */
        .demo-credentials {
            background-color: rgba(67, 97, 238, 0.1);
            border: 1px solid rgba(67, 97, 238, 0.3);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
            font-size: 0.85rem;
        }

        .demo-credentials h4 {
            color: var(--primary);
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .demo-credentials p {
            color: var(--gray);
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .demo-credentials i {
            color: var(--primary);
            width: 16px;
        }

        /* ================== API TEST CREDENTIALS ================== */
        .api-test-credentials {
            background-color: rgba(46, 204, 113, 0.1);
            border: 1px solid rgba(46, 204, 113, 0.3);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
            font-size: 0.85rem;
        }

        .api-test-credentials h4 {
            color: var(--success);
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .api-test-credentials p {
            color: var(--gray);
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .api-test-credentials i {
            color: var(--success);
            width: 16px;
        }

        /* ================== NOTIFICATION ================== */
        .notification-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1000;
            max-width: 350px;
        }

        .notification {
            background: white;
            border-radius: var(--border-radius);
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
            transform: translateX(400px);
            transition: transform 0.5s ease;
            border-left: 4px solid var(--primary);
        }

        .notification.show {
            transform: translateX(0);
        }

        .notification.success {
            border-left-color: var(--success);
        }

        .notification.warning {
            border-left-color: var(--warning);
        }

        .notification.danger {
            border-left-color: var(--danger);
        }

        .notification-icon {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1rem;
        }

        .notification.success .notification-icon {
            background: linear-gradient(135deg, var(--success), #27ae60);
        }

        .notification.warning .notification-icon {
            background: linear-gradient(135deg, var(--warning), #e67e22);
        }

        .notification.danger .notification-icon {
            background: linear-gradient(135deg, var(--danger), #c0392b);
        }

        .notification.default .notification-icon {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
        }

        .notification-content {
            flex: 1;
        }

        .notification-content h4 {
            font-size: 1rem;
            margin-bottom: 5px;
            color: var(--dark);
        }

        .notification-content p {
            font-size: 0.85rem;
            color: var(--gray);
        }

        /* ================== RESPONSIVE ================== */
        @media (max-width: 768px) {
            .auth-container {
                padding: 20px;
            }
            
            .auth-card {
                max-width: 100%;
            }
            
            .auth-header {
                padding: 25px 20px;
            }
            
            .auth-body {
                padding: 25px 20px;
            }
            
            .header {
                padding: 15px;
            }
            
            .form-links {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
        }

        @media (max-width: 480px) {
            .auth-header h2 {
                font-size: 1.5rem;
            }
            
            .auth-header p {
                font-size: 0.85rem;
            }
            
            .demo-credentials, .api-test-credentials {
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
   
    <!-- Main Content -->
    <main class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h2>Welcome Back!</h2>
                <p>Login to your delivery dashboard</p>
            </div>
            
            <div class="auth-body">
                
                <!-- Demo Credentials -->
                <div class="demo-credentials">
                    <h4><i class="fas fa-info-circle"></i> Demo Credentials</h4>
                    <p><i class="fas fa-envelope"></i> Email: demo@alpha.com</p>
                    <p><i class="fas fa-lock"></i> Password: password123</p>
                </div>
                
                <form id="loginForm">
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <div class="input-with-icon">
                            <i class="fas fa-envelope"></i>
                            <input type="email" class="form-control" id="email" placeholder="Enter your email" required>
                        </div>
                        <div class="error-message" id="emailError"></div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" class="form-control" id="password" placeholder="Enter your password" required>
                            <button type="button" class="password-toggle" id="togglePassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="error-message" id="passwordError"></div>
                    </div>
                    
                    <div class="form-links">
                        <div class="remember-me">
                            <input type="checkbox" id="rememberMe">
                            <label for="rememberMe">Remember me</label>
                        </div>
                        <a href="/delivery-boy-fp">Forgot Password?</a>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" id="loginBtn">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Login to Dashboard</span>
                    </button>
                </form>
            </div>
        </div>
    </main>
    
    <!-- Notification Container -->
    <div class="notification-container" id="notificationContainer">
        <!-- Notifications will be added here dynamically -->
    </div>

    <script>
        // ================== PASSWORD VISIBILITY TOGGLE ==================
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const eyeIcon = togglePassword.querySelector('i');
        
        togglePassword.addEventListener('click', function() {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            eyeIcon.classList.toggle('fa-eye');
            eyeIcon.classList.toggle('fa-eye-slash');
        });
        
        // ================== FORM VALIDATION ==================
        const loginForm = document.getElementById('loginForm');
        const loginBtn = document.getElementById('loginBtn');
        
        // Validation rules
        const validationRules = {
            email: {
                required: true,
                pattern: /^[^\s@]+@[^\s@]+\.[^\s@]+$/
            },
            password: {
                required: true,
                minLength: 6
            }
        };
        
        // Error messages
        const errorMessages = {
            email: {
                required: 'Email is required',
                pattern: 'Please enter a valid email address'
            },
            password: {
                required: 'Password is required',
                minLength: 'Password must be at least 6 characters'
            }
        };
        
        // Validate a single field
        function validateField(fieldId, value) {
            const rules = validationRules[fieldId];
            const errors = errorMessages[fieldId];
            const errorElement = document.getElementById(`${fieldId}Error`);
            const inputElement = document.getElementById(fieldId);
            
            // Clear previous error
            errorElement.textContent = '';
            inputElement.classList.remove('error', 'success');
            
            // Check if field is required
            if (rules.required && !value.trim()) {
                errorElement.textContent = errors.required;
                inputElement.classList.add('error');
                return false;
            }
            
            // Check min length
            if (rules.minLength && value.length < rules.minLength) {
                errorElement.textContent = errors.minLength;
                inputElement.classList.add('error');
                return false;
            }
            
            // Check pattern
            if (rules.pattern && !rules.pattern.test(value)) {
                errorElement.textContent = errors.pattern;
                inputElement.classList.add('error');
                return false;
            }
            
            // If all validations pass
            inputElement.classList.add('success');
            return true;
        }
        
        // Validate entire form
        function validateForm() {
            let isValid = true;
            
            // Validate email
            const email = document.getElementById('email').value;
            if (!validateField('email', email)) {
                isValid = false;
            }
            
            // Validate password
            const password = document.getElementById('password').value;
            if (!validateField('password', password)) {
                isValid = false;
            }
            
            return isValid;
        }
        
        // Real-time validation on input change
        document.querySelectorAll('#email, #password').forEach(element => {
            element.addEventListener('input', function() {
                validateField(this.id, this.value);
            });
        });
        
        // Show notification function
        function showNotification(title, message, type = "default") {
            const container = document.getElementById('notificationContainer');
            
            // Create notification element
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            
            // Set icon based on type
            let icon = 'fa-bell';
            if (type === 'success') icon = 'fa-check-circle';
            if (type === 'warning') icon = 'fa-exclamation-triangle';
            if (type === 'danger') icon = 'fa-times-circle';
            
            notification.innerHTML = `
                <div class="notification-icon">
                    <i class="fas ${icon}"></i>
                </div>
                <div class="notification-content">
                    <h4>${title}</h4>
                    <p>${message}</p>
                </div>
            `;
            
            // Add to container
            container.appendChild(notification);
            
            // Show with animation
            setTimeout(() => {
                notification.classList.add('show');
            }, 10);
            
            // Auto-remove after 5 seconds
            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 500);
            }, 5000);
        }
        
        // Form submission handler - UPDATED FOR API INTEGRATION
        loginForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Validate form
            if (!validateForm()) {
                showNotification('Validation Error', 'Please fix all errors before submitting.', 'danger');
                return;
            }
            
            // Disable button and show loading
            const originalText = loginBtn.innerHTML;
            loginBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Authenticating...</span>';
            loginBtn.disabled = true;
            
            // Get form data
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const rememberMe = document.getElementById('rememberMe').checked;
            
            // Prepare request data
            const requestData = {
                email: email,
                password: password
            };
            
            // API endpoint
            const apiUrl = 'http://127.0.0.1:8000/api/delivery-boy/login';
            
            try {
                // Make API call
                const response = await fetch(apiUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(requestData)
                });
                
                // Parse response
                const data = await response.json();
                
                // Check if login was successful
                if (data.status && data.flag === 1) {
                    // Login successful
                    showNotification('Login Successful!', data.message, 'success');
                    
                    // Save token and user data to localStorage
                    localStorage.setItem('deliveryAuthToken', data.token);
                   
                    
                    // Remember me functionality
                    if (rememberMe) {
                        localStorage.setItem('rememberedEmail', email);
                    } else {
                        localStorage.removeItem('rememberedEmail');
                    }
                    
                    // Redirect to dashboard after 2 seconds
                    setTimeout(() => {
                        window.location.href = '/delivery-boy';
                    }, 2000);
                    
                } else {
                    // Login failed
                    throw new Error(data.message || 'Invalid email or password. Please try again.');
                }
                
            } catch (error) {
                // Handle errors
                console.error('Login error:', error);
                
                // Check if it's a network error
                if (error.name === 'TypeError' && error.message.includes('fetch')) {
                    showNotification('Network Error', 'Unable to connect to the server. Please check your connection or try again later.', 'danger');
                } else {
                    showNotification('Login Failed', error.message, 'danger');
                }
            } finally {
                // Re-enable button
                loginBtn.innerHTML = originalText;
                loginBtn.disabled = false;
            }
        });
        
        // Initialize form on page load
        document.addEventListener('DOMContentLoaded', function() {
            // Check for remembered email
            const rememberedEmail = localStorage.getItem('rememberedEmail');
            if (rememberedEmail) {
                document.getElementById('email').value = rememberedEmail;
                document.getElementById('rememberMe').checked = true;
            }
            
            // Check if redirected from registration
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.get('registered') === 'true') {
                showNotification('Registration Successful!', 'Your account has been created. Please login with your credentials.', 'success');
            }
            
            // Check for logout
            if (urlParams.get('logout') === 'true') {
                showNotification('Logged Out', 'You have been successfully logged out.', 'info');
            }
            
            
        });
    </script>
</body>
</html>