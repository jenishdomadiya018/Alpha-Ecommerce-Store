<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify OTP - Alpha Delivery</title>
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

        /* ================== OTP INPUT ================== */
        .otp-container {
            display: flex;
            gap: 10px;
            justify-content: center;
            margin: 15px 0;
        }

        .otp-input {
            width: 50px;
            height: 60px;
            text-align: center;
            font-size: 1.5rem;
            font-weight: 600;
            border: 2px solid var(--light-gray);
            border-radius: 8px;
            background: white;
            transition: var(--transition);
        }

        .otp-input:focus {
            border-color: var(--primary);
            outline: none;
            box-shadow: 0 0 0 3px rgba(67, 97, 238, 0.1);
        }

        .otp-input.filled {
            border-color: var(--primary);
            background-color: rgba(67, 97, 238, 0.05);
        }

        /* ================== OTP TIMER ================== */
        .otp-timer {
            text-align: center;
            margin: 15px 0;
            font-size: 0.9rem;
            color: var(--gray);
        }

        .otp-timer .timer {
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
            margin-top: 5px;
            text-decoration: underline;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .resend-otp:disabled {
            color: var(--gray);
            cursor: not-allowed;
            text-decoration: none;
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
            
            .otp-input {
                width: 45px;
                height: 55px;
                font-size: 1.3rem;
            }
        }

        @media (max-width: 480px) {
            .auth-header h2 {
                font-size: 1.5rem;
            }
            
            .auth-header p {
                font-size: 0.85rem;
            }
            
            .otp-input {
                width: 40px;
                height: 50px;
                font-size: 1.2rem;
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
                <h2>Verify OTP</h2>
                <p>Enter the 6-digit code sent to your registered email</p>
            </div>
            
            <div class="auth-body">
                <form id="verifyOtpForm">
                    <!-- OTP Input Section -->
                    <div class="form-group">
                        <label class="form-label">Enter OTP (6-digit)</label>
                        <div class="otp-container">
                            <input type="text" class="otp-input" id="otp1" maxlength="1" pattern="\d" autocomplete="off">
                            <input type="text" class="otp-input" id="otp2" maxlength="1" pattern="\d" autocomplete="off">
                            <input type="text" class="otp-input" id="otp3" maxlength="1" pattern="\d" autocomplete="off">
                            <input type="text" class="otp-input" id="otp4" maxlength="1" pattern="\d" autocomplete="off">
                            <input type="text" class="otp-input" id="otp5" maxlength="1" pattern="\d" autocomplete="off">
                            <input type="text" class="otp-input" id="otp6" maxlength="1" pattern="\d" autocomplete="off">
                        </div>
                        <div class="error-message" id="otpError"></div>
                        
                        <div class="otp-timer">
                            <p>OTP will expire in: <span class="timer" id="timer">02:00</span></p>
                            <button type="button" class="resend-otp" id="resendOtpBtn" disabled>
                                <i class="fas fa-redo"></i> <span id="resendTimer">60</span>s
                            </button>
                        </div>
                    </div>
                    
                    <!-- Verify Button -->
                    <button type="submit" class="btn btn-primary" id="verifyBtn">
                        <i class="fas fa-check-circle"></i>
                        <span>Verify OTP</span>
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
        // ================== GLOBAL VARIABLES ==================
        let otpTimer;
        let resendTimer;
        
        // ================== OTP INPUT HANDLING ==================
        const otpInputs = document.querySelectorAll('.otp-input');
        
        // Auto-focus next input on typing
        otpInputs.forEach((input, index) => {
            input.addEventListener('input', function(e) {
                // Validate input is numeric
                this.value = this.value.replace(/\D/g, '');
                
                if (this.value.length === 1) {
                    this.classList.add('filled');
                    if (index < otpInputs.length - 1) {
                        otpInputs[index + 1].focus();
                    }
                } else {
                    this.classList.remove('filled');
                }
                
                // Handle paste for OTP
                if (e.inputType === 'insertFromPaste') {
                    const pastedData = e.clipboardData?.getData('text') || '';
                    if (pastedData.length === 6 && /^\d+$/.test(pastedData)) {
                        for (let i = 0; i < 6; i++) {
                            otpInputs[i].value = pastedData[i];
                            otpInputs[i].classList.add('filled');
                        }
                        otpInputs[5].focus();
                    }
                }
            });
            
            // Handle backspace
            input.addEventListener('keydown', function(e) {
                if (e.key === 'Backspace') {
                    if (!this.value && index > 0) {
                        otpInputs[index - 1].focus();
                        otpInputs[index - 1].classList.remove('filled');
                    } else if (this.value) {
                        this.value = '';
                        this.classList.remove('filled');
                    }
                }
            });
            
            // Handle arrow keys
            input.addEventListener('keyup', function(e) {
                if (e.key === 'ArrowLeft' && index > 0) {
                    otpInputs[index - 1].focus();
                } else if (e.key === 'ArrowRight' && index < otpInputs.length - 1) {
                    otpInputs[index + 1].focus();
                }
            });
        });
        
        // ================== OTP TIMER FUNCTIONS ==================
        function startOTPTimer() {
            let timeLeft = 120; // 2 minutes in seconds
            
            clearInterval(otpTimer);
            otpTimer = setInterval(() => {
                timeLeft--;
                
                const minutes = Math.floor(timeLeft / 60);
                const seconds = timeLeft % 60;
                document.getElementById('timer').textContent = 
                    `${minutes.toString().padStart(2, '0')}:${seconds.toString().padStart(2, '0')}`;
                
                if (timeLeft <= 0) {
                    clearInterval(otpTimer);
                    document.getElementById('timer').textContent = '00:00';
                    showNotification('OTP Expired', 'The OTP has expired. Please request a new one.', 'warning');
                }
            }, 1000);
        }
        
        function startResendTimer() {
            let timeLeft = 60; // 60 seconds
            
            const resendOtpBtn = document.getElementById('resendOtpBtn');
            const resendTimerElement = document.getElementById('resendTimer');
            
            resendOtpBtn.disabled = true;
            
            clearInterval(resendTimer);
            resendTimer = setInterval(() => {
                timeLeft--;
                resendTimerElement.textContent = timeLeft;
                
                if (timeLeft <= 0) {
                    clearInterval(resendTimer);
                    resendOtpBtn.disabled = false;
                    resendOtpBtn.innerHTML = '<i class="fas fa-redo"></i><span>Resend OTP</span>';
                }
            }, 1000);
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
        
        // ================== RESEND OTP FUNCTION ==================
        document.getElementById('resendOtpBtn').addEventListener('click', async function() {
            if (this.disabled) return;
            
            // Disable button
            const originalText = this.innerHTML;
            this.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Sending OTP...</span>';
            this.disabled = true;
            
            try {
                // Simulate API call to resend OTP
                await new Promise(resolve => setTimeout(resolve, 1500));
                
                // Restart timers
                startOTPTimer();
                startResendTimer();
                
                // Show success message
                showNotification('New OTP Sent', 'A new OTP has been sent to your email.', 'success');
                
            } catch (error) {
                showNotification('Error', 'Failed to resend OTP. Please try again.', 'danger');
                this.innerHTML = originalText;
                this.disabled = false;
            }
        });
        
        // ================== VALIDATE OTP ==================
        function validateOTP() {
            let otp = '';
            otpInputs.forEach(input => {
                otp += input.value;
            });
            
            const errorElement = document.getElementById('otpError');
            errorElement.textContent = '';
            
            if (otp.length !== 6) {
                errorElement.textContent = 'OTP must be 6 digits';
                return false;
            }
            
            if (!/^\d{6}$/.test(otp)) {
                errorElement.textContent = 'Please enter a valid 6-digit OTP';
                return false;
            }
            
            return otp;
        }
        
        // ================== FORM SUBMISSION ==================
        const verifyOtpForm = document.getElementById('verifyOtpForm');
        const verifyBtn = document.getElementById('verifyBtn');
        
        verifyOtpForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const otp = validateOTP();
            if (!otp) return;
            
            // Disable button and show loading
            const originalText = verifyBtn.innerHTML;
            verifyBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Verifying...</span>';
            verifyBtn.disabled = true;
            
            try {
                // Real API call to verify OTP
                const response = await fetch('http://127.0.0.1:8000/api/deliveryboy/verify-otp', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ otp: otp })
                });
                
                if (!response.ok) {
                    let errorMsg = 'Invalid OTP. Please try again.';
                    try {
                        const errorData = await response.json();
                        errorMsg = errorData.message || errorMsg;
                    } catch (e) {
                        // ignore
                    }
                    throw new Error(errorMsg);
                }
                
                // Success
                showNotification('OTP Verified', 'Redirecting to reset password...', 'success');
                
                // Redirect to the reset password page
                setTimeout(() => {
                    window.location.href = '/delivery-reset-pass';
                }, 1500);
                
            } catch (error) {
                document.getElementById('otpError').textContent = error.message;
                showNotification('Verification Failed', error.message, 'danger');
                verifyBtn.innerHTML = originalText;
                verifyBtn.disabled = false;
            }
        });
        
        // ================== INITIALIZATION ==================
        document.addEventListener('DOMContentLoaded', function() {
            // Start timers
            startOTPTimer();
            startResendTimer();
            
            // Focus on first OTP input
            otpInputs[0].focus();
            
            // Show instructional notification
            setTimeout(() => {
                showNotification('Enter OTP', 'Please enter the 6-digit OTP sent to your email.', 'default');
            }, 500);
        });
    </script>
</body>
</html>