<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login | Alpha Computer Accessories</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/adminlogin.css') }}">
</head>
<body>
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <h2>Alpha <span>Admin</span></h2>
                <p>Computer Accessories - Admin Portal</p>
            </div>
            
            <div class="login-body">
                <form method="POST"  class="login-form">
                    @csrf
                    
                    <div class="form-group">
                        <label for="email" class="form-label">
                            <i class="fas fa-user"></i> Email / Username
                        </label>
                        <input type="text" 
                               id="email" 
                               name="email" 
                               class="form-control @error('email') is-invalid @enderror" 
                               placeholder="Enter your email or username"
                               value="{{ old('email') }}"
                               required 
                               autofocus>
                        @error('email')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-group">
                        <label for="password" class="form-label">
                            <i class="fas fa-lock"></i> Password
                        </label>
                        <div class="password-input">
                            <input type="password" 
                                   id="password" 
                                   name="password" 
                                   class="form-control @error('password') is-invalid @enderror" 
                                   placeholder="Enter your password"
                                   required>
                            <button type="button" class="password-toggle" id="passwordToggle">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        @error('password')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>
                    
                    <div class="form-options">
                        <div class="remember-me">
                            <input type="checkbox" id="remember" name="remember">
                            <label for="remember">Remember Me</label>
                        </div>
                        <div class="forgot-password">
                            <a href="/forgot-password">Forgot Password?</a>
                        </div>
                    </div>
                    
                    <button type="submit" class="btn btn-login">
                        <i class="fas fa-sign-in-alt"></i>
                        <span>Login</span>
                    </button>
                    
                    @if(session('status'))
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle"></i>
                            {{ session('status') }}
                        </div>
                    @endif
                    
                    @if($errors->any())
                        <div class="alert alert-error">
                            <i class="fas fa-exclamation-circle"></i>
                            Invalid credentials. Please try again.
                        </div>
                    @endif
                </form>
            </div>
            
            <div class="login-footer">
                <p>© 2026 Alpha Computer Accessories. All rights reserved.</p>
                <p>Version 2.1.0</p>
            </div>
        </div>
        
        <div class="login-sidebar">
            <div class="sidebar-content">
                <div class="admin-avatar">
                    <i class="fas fa-user-shield"></i>
                </div>
                <h3>Admin Security</h3>
                <p>Secure login for authorized personnel only. Unauthorized access is prohibited.</p>
                
                <div class="security-tips">
                    <div class="tip">
                        <i class="fas fa-check-circle"></i>
                        <span>Use strong passwords</span>
                    </div>
                    <div class="tip">
                        <i class="fas fa-check-circle"></i>
                        <span>Don't share credentials</span>
                    </div>
                    <div class="tip">
                        <i class="fas fa-check-circle"></i>
                        <span>Logout after use</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
<script src="{{ asset('js/adminlogin.js') }}"></script>
</body>
</html>