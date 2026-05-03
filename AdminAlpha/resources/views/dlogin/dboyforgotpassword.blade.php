<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Alpha Delivery</title>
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

        /* ================== INSTRUCTIONS ================== */
        .instructions {
            background-color: rgba(67, 97, 238, 0.1);
            border: 1px solid rgba(67, 97, 238, 0.3);
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 25px;
            font-size: 0.85rem;
        }

        .instructions h4 {
            color: var(--primary);
            margin-bottom: 8px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .instructions p {
            color: var(--gray);
            margin-bottom: 5px;
            line-height: 1.5;
        }

        .instructions ul {
            margin-left: 20px;
            color: var(--gray);
        }

        .instructions li {
            margin-bottom: 5px;
        }

        /* ================== OTP COUNTDOWN ================== */
        .otp-countdown {
            text-align: center;
            margin-top: 15px;
            font-size: 0.9rem;
            color: var(--gray);
        }

        .otp-countdown .timer {
            color: var(--primary);
            font-weight: 600;
            font-size: 1rem;
        }

        .resend-otp {
            color: var(--primary);
            background: none;
            border: none;
            cursor: pointer;
            font-size: 0.9rem;
            margin-top: 10px;
            text-decoration: underline;
        }

        .resend-otp:disabled {
            color: var(--gray);
            cursor: not-allowed;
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
            
            .instructions {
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
                <h2>Forgot Password</h2>
                <p>Enter your email to reset your password</p>
            </div>
            
            <div class="auth-body">
                <!-- Instructions -->
                <div class="instructions">
                    <h4><i class="fas fa-info-circle"></i> Password Reset Instructions</h4>
                    <p>Enter your registered email address. We'll send a 6-digit OTP to your email to verify your identity.</p>
                    <ul>
                        <li>Check your inbox and spam folder</li>
                        <li>OTP will expire in 2 minutes</li>
                        <li>Don't share OTP with anyone</li>
                    </ul>
                </div>
                
                <form id="forgotPasswordForm">
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <div class="input-with-icon">
                            <i class="fas fa-envelope"></i>
                            <input type="email" class="form-control" id="email" placeholder="Enter your registered email" required>
                        </div>
                        <div class="error-message" id="emailError"></div>
                    </div>
                    
                    <!-- OTP section remains in markup (hidden by default) but is not used -->
                    <div id="otpSection" style="display: none;">
                        <div class="form-group">
                            <label class="form-label">Enter OTP</label>
                            <div class="otp-container">
                                <input type="text" class="otp-input" id="otp1" maxlength="1" pattern="\d">
                                <input type="text" class="otp-input" id="otp2" maxlength="1" pattern="\d">
                                <input type="text" class="otp-input" id="otp3" maxlength="1" pattern="\d">
                                <input type="text" class="otp-input" id="otp4" maxlength="1" pattern="\d">
                                <input type="text" class="otp-input" id="otp5" maxlength="1" pattern="\d">
                                <input type="text" class="otp-input" id="otp6" maxlength="1" pattern="\d">
                            </div>
                            <div class="error-message" id="otpError"></div>
                            
                            <div class="otp-countdown">
                                <p>OTP will expire in: <span class="timer" id="timer">10:00</span></p>
                                <button type="button" class="resend-otp" id="resendOtpBtn" disabled>
                                    Resend OTP in <span id="resendTimer">60</span>s
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-primary" id="submitBtn">
                        <i class="fas fa-paper-plane"></i>
                        <span id="submitText">Send OTP</span>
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
        // ================== OTP INPUT HANDLING (kept for design, not used) ==================
        const otpInputs = document.querySelectorAll('.otp-input');
        otpInputs.forEach((input, index) => {
            input.addEventListener('input', function(e) {
                if (this.value.length === 1 && index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                }
                if (e.inputType === 'insertFromPaste') {
                    const pastedData = e.clipboardData.getData('text');
                    if (pastedData.length === 6 && /^\d+$/.test(pastedData)) {
                        for (let i = 0; i < 6; i++) otpInputs[i].value = pastedData[i];
                        otpInputs[5].focus();
                    }
                }
            });
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Backspace' && !this.value && index > 0) {
                    otpInputs[index - 1].focus();
                }
            });
        });

        // ================== FORM & API INTEGRATION ==================
        const forgotPasswordForm = document.getElementById('forgotPasswordForm');
        const submitBtn = document.getElementById('submitBtn');
        const submitText = document.getElementById('submitText');
        const emailInput = document.getElementById('email');
        const emailError = document.getElementById('emailError');

        // Validate email format
        function validateEmail(email) {
            return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
        }

        // Show notification (same as original)
        function showNotification(title, message, type = "default") {
            const container = document.getElementById('notificationContainer');
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            let icon = 'fa-bell';
            if (type === 'success') icon = 'fa-check-circle';
            if (type === 'warning') icon = 'fa-exclamation-triangle';
            if (type === 'danger') icon = 'fa-times-circle';
            notification.innerHTML = `
                <div class="notification-icon"><i class="fas ${icon}"></i></div>
                <div class="notification-content"><h4>${title}</h4><p>${message}</p></div>
            `;
            container.appendChild(notification);
            setTimeout(() => notification.classList.add('show'), 10);
            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => notification.remove(), 500);
            }, 5000);
        }

        // Form submission handler
        forgotPasswordForm.addEventListener('submit', async function(e) {
            e.preventDefault();

            const email = emailInput.value.trim();
            emailError.textContent = '';

            // Basic validation
            if (!email) {
                emailError.textContent = 'Email is required';
                return;
            }
            if (!validateEmail(email)) {
                emailError.textContent = 'Please enter a valid email address';
                return;
            }

            // Disable button and show loading
            const originalHTML = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Sending...</span>';
            submitBtn.disabled = true;

            try {
                const response = await fetch('http://127.0.0.1:8000/api/deliveryboy/forgot-password', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ email })
                });

                const data = await response.json();

                if (!response.ok) {
                    // Show error message from API if available
                    throw new Error(data.message || 'Failed to send OTP. Please try again.');
                }

                // Success: redirect to OTP verification page without any parameters
                showNotification('OTP Sent', data.message || 'A 6-digit OTP has been sent to your email.', 'success');
                setTimeout(() => {
                    window.location.href = '/delivery-fg-otp'; // Adjust this path if needed
                }, 1500);

            } catch (error) {
                showNotification('Error', error.message, 'danger');
            } finally {
                // Restore button
                submitBtn.innerHTML = originalHTML;
                submitBtn.disabled = false;
            }
        });

    </script>
</body>
</html>