<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | Alpha Computer Accessories</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Reusing your existing CSS variables and base styles */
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
            --border-radius: 12px;
            --shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            --transition: all 0.3s ease;
        }

        body {
            background-color: #f5f7fb;
            color: var(--dark);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        /* Auth Container */
        .auth-container {
            width: 100%;
            max-width: 480px;
            background: white;
            border-radius: var(--border-radius);
            box-shadow: var(--shadow);
            overflow: hidden;
            transition: var(--transition);
        }

        .auth-header {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            padding: 40px 30px;
            text-align: center;
            color: white;
        }

        .auth-header h1 {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .auth-header p {
            opacity: 0.9;
            font-size: 0.95rem;
        }

        .auth-logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .auth-logo h2 {
            color: white;
            font-size: 1.8rem;
        }

        .auth-logo span {
            color: var(--accent);
        }

        /* Form Styles */
        .auth-form {
            padding: 40px 30px;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: var(--dark);
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid var(--light-gray);
            border-radius: 8px;
            font-size: 1rem;
            transition: var(--transition);
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.2);
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 40px;
            background: none;
            border: none;
            color: var(--gray);
            cursor: pointer;
            font-size: 1rem;
            transition: var(--transition);
        }

        .password-toggle:hover {
            color: var(--primary);
        }

        /* Validation Messages */
        .validation-message {
            font-size: 0.85rem;
            margin-top: 5px;
            display: flex;
            align-items: center;
            gap: 5px;
            animation: fadeIn 0.3s ease;
        }

        .validation-message.valid {
            color: #27ae60;
        }

        .validation-message.invalid {
            color: #e74c3c;
        }

        .validation-message i {
            font-size: 0.9rem;
        }

        /* Password Strength Indicator */
        .password-strength {
            height: 4px;
            background-color: var(--light-gray);
            border-radius: 2px;
            margin-top: 8px;
            overflow: hidden;
        }

        .password-strength-bar {
            height: 100%;
            width: 0;
            transition: width 0.3s ease;
            border-radius: 2px;
        }

        .strength-weak {
            background-color: #e74c3c;
            width: 33%;
        }

        .strength-medium {
            background-color: #f39c12;
            width: 66%;
        }

        .strength-strong {
            background-color: #2ecc71;
            width: 100%;
        }

        /* Button Styles */
        .btn {
            padding: 14px 25px;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            font-size: 1rem;
        }

        .btn i {
            margin-right: 8px;
        }

        .btn-primary {
            background-color: var(--primary);
            color: white;
        }

        .btn-primary:hover:not(:disabled) {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
        }

        .btn-primary:disabled {
            opacity: 0.7;
            cursor: not-allowed;
        }

        /* Loading Spinner */
        .spinner {
            display: inline-block;
            width: 20px;
            height: 20px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            border-top-color: white;
            animation: spin 1s ease-in-out infinite;
            margin-right: 10px;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Message Styles */
        .message {
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .message.success {
            background-color: rgba(46, 204, 113, 0.2);
            color: #27ae60;
            border-left: 4px solid #2ecc71;
        }

        .message.error {
            background-color: rgba(231, 76, 60, 0.2);
            color: #c0392b;
            border-left: 4px solid #e74c3c;
        }

        .message.info {
            background-color: rgba(52, 152, 219, 0.2);
            color: #2980b9;
            border-left: 4px solid #3498db;
        }

        .message i {
            margin-right: 10px;
            font-size: 1.2rem;
        }

        /* Success State */
        .success-state {
            text-align: center;
            padding: 30px 0;
        }

        .success-icon {
            font-size: 4rem;
            color: #2ecc71;
            margin-bottom: 20px;
            animation: scaleIn 0.5s ease;
        }

        @keyframes scaleIn {
            from { transform: scale(0); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .success-state h3 {
            font-size: 1.5rem;
            margin-bottom: 10px;
            color: var(--dark);
        }

        .success-state p {
            color: var(--gray);
            margin-bottom: 25px;
        }

        /* Link Styles */
        .auth-links {
            text-align: center;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid var(--light-gray);
        }

        .auth-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .auth-link:hover {
            color: var(--primary-dark);
            text-decoration: underline;
        }

        /* Responsive Design */
        @media (max-width: 576px) {
            .auth-header {
                padding: 30px 20px;
            }
            
            .auth-form {
                padding: 30px 20px;
            }
            
            .auth-header h1 {
                font-size: 1.7rem;
            }
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-header">
            <div class="auth-logo">
                <h2>Alpha <span>Admin</span></h2>
            </div>
            <h1>Reset Password</h1>
            <p>Enter OTP and your new password</p>
        </div>
        
        <div class="auth-form">
            <div id="messageContainer" class="message info">
                <i class="fas fa-info-circle"></i>
                <span id="messageText">Check your email for the OTP</span>
            </div>
            
            <div id="resetFormContainer">
                <form id="resetPasswordForm">
                    <div class="form-group">
                        <label for="otp" class="form-label">OTP Code</label>
                        <input 
                            type="text" 
                            id="otp" 
                            class="form-control" 
                            placeholder="Enter 6-digit OTP" 
                            maxlength="6"
                            pattern="[0-9]{6}"
                            required>
                        <div id="otpValidation" class="validation-message"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="newPassword" class="form-label">New Password</label>
                        <input 
                            type="password" 
                            id="newPassword" 
                            class="form-control" 
                            placeholder="Enter new password" 
                            minlength="8"
                            required>
                        <button type="button" class="password-toggle" id="toggleNewPassword">
                            <i class="fas fa-eye"></i>
                        </button>
                        <div class="password-strength" id="passwordStrength">
                            <div class="password-strength-bar" id="passwordStrengthBar"></div>
                        </div>
                        <div id="passwordValidation" class="validation-message"></div>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirmPassword" class="form-label">Confirm Password</label>
                        <input 
                            type="password" 
                            id="confirmPassword" 
                            class="form-control" 
                            placeholder="Confirm new password" 
                            minlength="8"
                            required>
                        <button type="button" class="password-toggle" id="toggleConfirmPassword">
                            <i class="fas fa-eye"></i>
                        </button>
                        <div id="confirmValidation" class="validation-message"></div>
                    </div>
                    
                    <div class="form-group">
                        <button type="submit" class="btn btn-primary" id="resetBtn">
                            <i class="fas fa-key"></i>
                            <span>Reset Password</span>
                        </button>
                    </div>
                </form>
                
                <div class="auth-links">
                    <a href="admin-login" class="auth-link" id="resendOTPLink">
                        <i class="fas fa-redo"></i>
                        <span>Login</span>
                    </a>
                    <span style="margin: 0 10px; color: var(--gray);">|</span>
                    <a href="/forgot-password" class="auth-link" id="backToForgotLink">
                        <i class="fas fa-arrow-left"></i>
                        <span>Back to Forgot Password</span>
                    </a>
                </div>
            </div>
            
            <div id="successContainer" class="success-state" style="display: none;">
                <div class="success-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h3>Password Reset Successful!</h3>
                <p>Your password has been reset successfully. You can now login with your new password.</p>
                <div class="form-group">
                    <a href="login.html" class="btn btn-primary" id="loginBtn">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Go to Login</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

  <script>
    // ================================
    // API Configuration
    // ================================
    const API_CONFIG = {
        RESET_PASSWORD_API: 'http://127.0.0.1:8000/api/admin/forgot-password/reset'
    };

    // ================================
    // DOM Elements
    // ================================
    const otpInput = document.getElementById('otp');
    const newPasswordInput = document.getElementById('newPassword');
    const confirmPasswordInput = document.getElementById('confirmPassword');
    const resetPasswordForm = document.getElementById('resetPasswordForm');
    const resetBtn = document.getElementById('resetBtn');
    const messageContainer = document.getElementById('messageContainer');
    const backToForgotLink = document.getElementById('backToForgotLink');
    const loginBtn = document.getElementById('loginBtn');

    // ================================
    // State
    // ================================
    let isProcessing = false;
    const email = sessionStorage.getItem('resetEmail');

    // ================================
    // Security Check
    // ================================
    //if (!email) {
      //  window.location.href = 'forgot-password';
  //  }

    // ================================
    // Form Submit
    // ================================
    resetPasswordForm.addEventListener('submit', async function (e) {
        e.preventDefault();

        if (isProcessing) return;

        const otp = otpInput.value.trim();
        const newPassword = newPasswordInput.value;
        const confirmPassword = confirmPasswordInput.value;

        if (!otp || !newPassword || !confirmPassword) {
            showMessage('All fields are required', 'error');
            return;
        }

        if (newPassword !== confirmPassword) {
            showMessage('Passwords do not match', 'error');
            return;
        }

        isProcessing = true;
        resetBtn.disabled = true;
        resetBtn.innerText = 'Resetting...';

        try {
            const response = await fetch(API_CONFIG.RESET_PASSWORD_API, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    email: email,
                    otp: otp,
                    password: newPassword,
                    password_confirmation: confirmPassword
                })
            });

            const data = await response.json();

            if (data.success) {
                showMessage(data.message || 'Password reset successful', 'success');

                sessionStorage.removeItem('resetEmail');

                setTimeout(() => {
                    window.location.href = 'admin-login';
                }, 2000);

            } else {
                showMessage(data.message || 'Invalid OTP', 'error');
            }

        } catch (error) {
            console.error(error);
            showMessage('Server error. Please try again.', 'error');
        } finally {
            isProcessing = false;
            resetBtn.disabled = false;
            resetBtn.innerText = 'Reset Password';
        }
    });

    // ================================
    // Navigation
    // ================================
    backToForgotLink.addEventListener('click', function (e) {
        e.preventDefault();
        sessionStorage.removeItem('resetEmail');
        window.location.href = 'forgot-password';
    });

    loginBtn.addEventListener('click', function (e) {
        e.preventDefault();
        sessionStorage.clear();
        window.location.href = 'admin-login';
    });

    // ================================
    // Message Helper
    // ================================
    function showMessage(text, type) {
        messageContainer.innerText = text;
        messageContainer.className = 'message ' + type;
        messageContainer.style.display = 'block';
    }
</script>

</html>