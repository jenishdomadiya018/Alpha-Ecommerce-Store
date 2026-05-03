<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password | Alpha Computer Accessories</title>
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

        .form-control:read-only {
            background-color: var(--light);
            cursor: not-allowed;
            color: var(--gray);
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

        /* Back to Login */
        .back-to-login {
            margin-top: 20px;
            text-align: center;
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

        /* Status Styles */
        .status {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
            display: inline-block;
        }

        .status.success {
            background-color: rgba(46, 204, 113, 0.2);
            color: #27ae60;
        }

        .status.error {
            background-color: rgba(231, 76, 60, 0.2);
            color: #c0392b;
        }
    </style>
</head>
<body>
    <div class="auth-container">
        <div class="auth-header">
            <div class="auth-logo">
                <h2>Alpha <span>Admin</span></h2>
            </div>
            <h1>Forgot Password</h1>
            <p>We'll send an OTP to your registered email address</p>
        </div>

        <div class="auth-form">

            <!-- Message Box -->
            <div id="messageContainer" class="message info">
                <i class="fas fa-info-circle"></i>
                <span>Please verify your email and click Send OTP</span>
            </div>

            <!-- Forgot Password Form -->
            <form id="forgotPasswordForm">
                <div class="form-group">
                    <label for="email" class="form-label">Registered Email Address</label>
                    <input 
                        type="email"
                        id="email"
                        class="form-control"
                        value="{{ $email }}"
                        readonly
                        required>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary" id="sendOTPBtn">
                        <i class="fas fa-paper-plane"></i>
                        <span>Send OTP</span>
                    </button>
                </div>
            </form>

            <!-- 🔁 Reset Password Link (Hidden, shown after OTP sent) -->
            <div class="auth-links" style="margin-top: 10px;">
                <a href="/admin/reset-password"
                   class="auth-link"
                   id="resetPasswordLink"
                   style="display:none;">
                    <i class="fas fa-key"></i>
                    <span>Go to Reset Password</span>
                </a>
            </div>

            <!--  Back -->
            <div class="auth-links">
               
                <span style="margin: 0 10px; color: var(--gray);"></span>
                <a href="reset-password" class="auth-link" id="backLink">
                    <i class="fas fa-arrow-left"></i>
                    <span>Back</span>
                </a>
            </div>

            <!-- Login Link -->
            <div class="back-to-login">
                <p style="color: var(--gray); font-size: 0.9rem;">
                    Remember your password?
                    <a href="admin-login" class="auth-link">Login here</a>
                </p>
            </div>

        </div>
    </div>


   <script>
    // API Configuration
    const API_CONFIG = {
        FORGOT_PASSWORD_API: 'http://127.0.0.1:8000/api/admin/forgot-password/send-otp'
    };

    // DOM Elements
    const emailInput = document.getElementById('email');
    const sendOTPBtn = document.getElementById('sendOTPBtn');
    const forgotPasswordForm = document.getElementById('forgotPasswordForm');
    const messageContainer = document.getElementById('messageContainer');
    const resendOTPLink = document.getElementById('resendOTPLink');
    const backLink = document.getElementById('backLink');
    const resetPasswordLink = document.getElementById('resetPasswordLink');

    // State
    let isProcessing = false;
    let email = emailInput.value; // ✅ Laravel se aaya hua real email

    // ================================
    // Form Submit
    // ================================
    forgotPasswordForm.addEventListener('submit', async function (e) {
        e.preventDefault();

        if (isProcessing) return;

        if (!email) {
            showMessage('Email not found. Please login again.', 'error');
            return;
        }

        isProcessing = true;
        sendOTPBtn.disabled = true;
        sendOTPBtn.innerHTML = 'Sending OTP...';

        try {
            const response = await fetch(API_CONFIG.FORGOT_PASSWORD_API, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({ email: email })
            });

            const data = await response.json();

            if (data.success) {

                // ✅ REQUIRED LOGIC (as you asked)
                showMessage('OTP sent. Redirecting to reset page...', 'success');

                //sessionStorage.setItem('resetEmail', email);

                // Show backup link
                resetPasswordLink.style.display = 'inline-block';

                // Auto redirect
                setTimeout(() => {
                    window.location.href = '/admin/reset-password';
                }, 2000);

            } else {
                showMessage(data.message || 'Unable to send OTP', 'error');
            }

        } catch (error) {
            console.error(error);
            showMessage('Server error. Please try again later.', 'error');
        } finally {
            isProcessing = false;
            sendOTPBtn.disabled = false;
            sendOTPBtn.innerHTML = 'Send OTP';
        }
    });

    // ================================
    // Resend OTP
    // ================================
    resendOTPLink.addEventListener('click', function (e) {
        e.preventDefault();
        forgotPasswordForm.dispatchEvent(new Event('submit'));
    });

    // ================================
    // Back Link
    // ================================
    backLink.addEventListener('click', function (e) {
        e.preventDefault();
        window.history.back();
    });

    // ================================
    // Message Handler
    // ================================
    function showMessage(message, type) {
        messageContainer.innerText = message;
        messageContainer.className = 'message ' + type;
    }
</script>


</body>
</html>