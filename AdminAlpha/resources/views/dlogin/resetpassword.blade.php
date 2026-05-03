<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - Alpha Delivery</title>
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

        .back-to-login {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            padding: 8px 15px;
            border-radius: 8px;
            transition: var(--transition);
        }

        .back-to-login:hover {
            background-color: var(--light-gray);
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

        /* ================== ERROR MESSAGES ================== */
        .error-message {
            color: var(--danger);
            font-size: 0.85rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .success-message {
            color: var(--success);
            font-size: 0.85rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* ================== PASSWORD STRENGTH ================== */
        .password-strength {
            margin-top: 8px;
            font-size: 0.85rem;
        }

        .strength-meter {
            height: 4px;
            background-color: var(--light-gray);
            border-radius: 2px;
            margin-top: 5px;
            overflow: hidden;
        }

        .strength-fill {
            height: 100%;
            width: 0%;
            transition: var(--transition);
            border-radius: 2px;
        }

        .strength-weak {
            background-color: var(--danger);
            width: 33%;
        }

        .strength-medium {
            background-color: var(--warning);
            width: 66%;
        }

        .strength-strong {
            background-color: var(--success);
            width: 100%;
        }

        /* ================== PASSWORD REQUIREMENTS ================== */
        .password-requirements {
            background-color: rgba(67, 97, 238, 0.1);
            border: 1px solid rgba(67, 97, 238, 0.3);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
            font-size: 0.85rem;
        }

        .password-requirements h4 {
            color: var(--primary);
            margin-bottom: 8px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .password-requirements ul {
            margin-left: 20px;
            color: var(--gray);
        }

        .password-requirements li {
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .requirement-met {
            color: var(--success);
        }

        .requirement-not-met {
            color: var(--gray);
        }

        .requirement-met i {
            color: var(--success);
        }

        .requirement-not-met i {
            color: var(--gray);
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
        }

        @media (max-width: 480px) {
            .auth-header h2 {
                font-size: 1.5rem;
            }
            
            .auth-header p {
                font-size: 0.85rem;
            }
            
            .password-requirements {
                font-size: 0.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Header -->
    <header class="header">
        <a href="login.html" class="logo">
            <div>
                <h1>Alpha <span>Delivery</span></h1>
                <p>Computer Accessories</p>
            </div>
        </a>
        
        <a href="login.html" class="back-to-login">
            <i class="fas fa-arrow-left"></i>
            <span>Back to Login</span>
        </a>
    </header>
    
    <!-- Main Content -->
    <main class="auth-container">
        <div class="auth-card">
            <div class="auth-header">
                <h2>Reset Password</h2>
                <p>Set your new password below</p>
            </div>
            
            <div class="auth-body">
                <!-- Password Requirements -->
                <div class="password-requirements">
                    <h4><i class="fas fa-shield-alt"></i> Password Requirements</h4>
                    <ul id="requirementsList">
                        <li class="requirement-not-met" id="reqLength">
                            <i class="fas fa-circle"></i>
                            <span>At least 8 characters</span>
                        </li>
                        <li class="requirement-not-met" id="reqUppercase">
                            <i class="fas fa-circle"></i>
                            <span>One uppercase letter</span>
                        </li>
                        <li class="requirement-not-met" id="reqLowercase">
                            <i class="fas fa-circle"></i>
                            <span>One lowercase letter</span>
                        </li>
                        <li class="requirement-not-met" id="reqNumber">
                            <i class="fas fa-circle"></i>
                            <span>One number</span>
                        </li>
                        <li class="requirement-not-met" id="reqSpecial">
                            <i class="fas fa-circle"></i>
                            <span>One special character</span>
                        </li>
                    </ul>
                </div>
                
                <form id="resetPasswordForm">
                    <!-- New Password -->
                    <div class="form-group">
                        <label class="form-label">New Password</label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" class="form-control" id="newPassword" placeholder="Enter new password" required>
                            <button type="button" class="password-toggle" id="toggleNewPassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="password-strength">
                            <span id="strengthText">Password strength: None</span>
                            <div class="strength-meter">
                                <div class="strength-fill" id="strengthFill"></div>
                            </div>
                        </div>
                        <div class="error-message" id="newPasswordError"></div>
                    </div>
                    
                    <!-- Confirm Password -->
                    <div class="form-group">
                        <label class="form-label">Confirm New Password</label>
                        <div class="input-with-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" class="form-control" id="confirmPassword" placeholder="Confirm new password" required>
                            <button type="button" class="password-toggle" id="toggleConfirmPassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="error-message" id="confirmPasswordError"></div>
                    </div>
                    
                    <!-- Submit Button -->
                    <button type="submit" class="btn btn-primary" id="resetBtn">
                        <i class="fas fa-key"></i>
                        <span>Reset Password</span>
                    </button>
                </form>
            </div>
            
            <div class="auth-footer">
                <p>Remember your password? <a href="login.html">Login here</a></p>
            </div>
        </div>
    </main>
    
    <!-- Notification Container -->
    <div class="notification-container" id="notificationContainer">
        <!-- Notifications will be added here dynamically -->
    </div>

    <script>
        // ================== PASSWORD VISIBILITY TOGGLE ==================
        const toggleNewPassword = document.getElementById('toggleNewPassword');
        const toggleConfirmPassword = document.getElementById('toggleConfirmPassword');
        const newPasswordInput = document.getElementById('newPassword');
        const confirmPasswordInput = document.getElementById('confirmPassword');
        
        toggleNewPassword.addEventListener('click', function() {
            const type = newPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            newPasswordInput.setAttribute('type', type);
            const icon = this.querySelector('i');
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        });
        
        toggleConfirmPassword.addEventListener('click', function() {
            const type = confirmPasswordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            confirmPasswordInput.setAttribute('type', type);
            const icon = this.querySelector('i');
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        });
        
        // ================== PASSWORD STRENGTH CHECKER ==================
        function checkPasswordStrength(password) {
            let strength = 0;
            const requirements = {
                length: false,
                uppercase: false,
                lowercase: false,
                number: false,
                special: false
            };
            
            // Check length
            if (password.length >= 8) {
                strength += 20;
                requirements.length = true;
                document.getElementById('reqLength').className = 'requirement-met';
            } else {
                document.getElementById('reqLength').className = 'requirement-not-met';
            }
            
            // Check uppercase
            if (/[A-Z]/.test(password)) {
                strength += 20;
                requirements.uppercase = true;
                document.getElementById('reqUppercase').className = 'requirement-met';
            } else {
                document.getElementById('reqUppercase').className = 'requirement-not-met';
            }
            
            // Check lowercase
            if (/[a-z]/.test(password)) {
                strength += 20;
                requirements.lowercase = true;
                document.getElementById('reqLowercase').className = 'requirement-met';
            } else {
                document.getElementById('reqLowercase').className = 'requirement-not-met';
            }
            
            // Check number
            if (/[0-9]/.test(password)) {
                strength += 20;
                requirements.number = true;
                document.getElementById('reqNumber').className = 'requirement-met';
            } else {
                document.getElementById('reqNumber').className = 'requirement-not-met';
            }
            
            // Check special character
            if (/[^A-Za-z0-9]/.test(password)) {
                strength += 20;
                requirements.special = true;
                document.getElementById('reqSpecial').className = 'requirement-met';
            } else {
                document.getElementById('reqSpecial').className = 'requirement-not-met';
            }
            
            return {
                strength: strength,
                requirements: requirements
            };
        }
        
        // Update password strength meter
        function updatePasswordStrength() {
            const password = newPasswordInput.value;
            const result = checkPasswordStrength(password);
            
            const strengthFill = document.getElementById('strengthFill');
            const strengthText = document.getElementById('strengthText');
            
            strengthFill.className = 'strength-fill';
            
            if (result.strength === 0) {
                strengthText.textContent = 'Password strength: None';
                strengthFill.style.width = '0%';
            } else if (result.strength <= 40) {
                strengthText.textContent = 'Password strength: Weak';
                strengthFill.className += ' strength-weak';
            } else if (result.strength <= 80) {
                strengthText.textContent = 'Password strength: Medium';
                strengthFill.className += ' strength-medium';
            } else {
                strengthText.textContent = 'Password strength: Strong';
                strengthFill.className += ' strength-strong';
            }
        }
        
        // ================== NOTIFICATION FUNCTION ==================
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
        
        // ================== FORM VALIDATION ==================
        const resetPasswordForm = document.getElementById('resetPasswordForm');
        const resetBtn = document.getElementById('resetBtn');
        
        // Validation rules
        const validationRules = {
            newPassword: {
                required: true,
                minLength: 8,
                pattern: /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[@$!%*?&])[A-Za-z\d@$!%*?&]{8,}$/
            },
            confirmPassword: {
                required: true,
                match: 'newPassword'
            }
        };
        
        // Error messages
        const errorMessages = {
            newPassword: {
                required: 'New password is required',
                minLength: 'Password must be at least 8 characters',
                pattern: 'Password must contain uppercase, lowercase, number and special character'
            },
            confirmPassword: {
                required: 'Please confirm your password',
                match: 'Passwords do not match'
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
            if (inputElement) {
                inputElement.classList.remove('error', 'success');
            }
            
            // Check if field is required
            if (rules.required && !value.trim()) {
                errorElement.textContent = errors.required;
                if (inputElement) inputElement.classList.add('error');
                return false;
            }
            
            // Check min length
            if (rules.minLength && value.length < rules.minLength) {
                errorElement.textContent = errors.minLength;
                if (inputElement) inputElement.classList.add('error');
                return false;
            }
            
            // Check pattern
            if (rules.pattern && !rules.pattern.test(value)) {
                errorElement.textContent = errors.pattern;
                if (inputElement) inputElement.classList.add('error');
                return false;
            }
            
            // Check for password match
            if (fieldId === 'confirmPassword') {
                const newPassword = document.getElementById('newPassword').value;
                if (value !== newPassword) {
                    errorElement.textContent = errors.match;
                    if (inputElement) inputElement.classList.add('error');
                    return false;
                }
            }
            
            // If all validations pass
            if (inputElement) inputElement.classList.add('success');
            return true;
        }
        
        // Validate entire form
        function validateForm() {
            let isValid = true;
            
            // Validate new password
            const newPassword = document.getElementById('newPassword').value;
            if (!validateField('newPassword', newPassword)) {
                isValid = false;
            }
            
            // Validate confirm password
            const confirmPassword = document.getElementById('confirmPassword').value;
            if (!validateField('confirmPassword', confirmPassword)) {
                isValid = false;
            }
            
            return isValid;
        }
        
        // Real-time validation on input change
        newPasswordInput.addEventListener('input', function() {
            validateField('newPassword', this.value);
            updatePasswordStrength();
        });
        
        confirmPasswordInput.addEventListener('input', function() {
            validateField('confirmPassword', this.value);
        });
        
        // ================== FORM SUBMISSION ==================
        resetPasswordForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Validate form
            if (!validateForm()) {
                showNotification('Validation Error', 'Please fix all errors before submitting.', 'danger');
                return;
            }
            
            // Disable button and show loading
            const originalText = resetBtn.innerHTML;
            resetBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Resetting Password...</span>';
            resetBtn.disabled = true;
            
            // Get form data
            const newPassword = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            try {
                // Real API call to reset password
                const response = await fetch('http://127.0.0.1:8000/api/deliveryboy/reset-password', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    credentials: 'include', // Include cookies if the backend uses sessions
                    body: JSON.stringify({
                        password: newPassword,
                        password_confirmation: confirmPassword
                    })
                });
                
                if (!response.ok) {
                    let errorMsg = 'Failed to reset password. Please try again.';
                    try {
                        const errorData = await response.json();
                        errorMsg = errorData.message || errorMsg;
                    } catch (e) {
                        // ignore
                    }
                    throw new Error(errorMsg);
                }
                
                // Show success message
                showNotification('Password Reset Successful!', 'Your password has been updated successfully.', 'success');
                
                // Redirect to delivery boy login page
                setTimeout(() => {
                    window.location.href = '/delivery-boy-login';
                }, 2000);
                
            } catch (error) {
                showNotification('Reset Failed', error.message, 'danger');
                
                // Re-enable button
                resetBtn.innerHTML = originalText;
                resetBtn.disabled = false;
            }
        });
        
        // ================== INITIALIZATION ==================
        document.addEventListener('DOMContentLoaded', function() {
            // Focus on first input
            newPasswordInput.focus();
            
            // Show instructional notification
            setTimeout(() => {
                showNotification('New Password', 'Enter a strong password that meets all requirements.', 'default');
            }, 500);
        });
    </script>
</body>
</html>