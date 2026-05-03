// Login Page JavaScript
document.addEventListener('DOMContentLoaded', function () {

    /* =============================
       Password toggle functionality
    ============================== */
    const passwordToggle = document.getElementById('passwordToggle');
    const passwordInput = document.getElementById('password');

    if (passwordToggle && passwordInput) {
        passwordToggle.addEventListener('click', function () {
            const type = passwordInput.type === 'password' ? 'text' : 'password';
            passwordInput.type = type;

            const icon = this.querySelector('i');
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        });
    }

    /* =============================
       Remove validation errors on input
    ============================== */
    const emailInput = document.getElementById('email');

    if (emailInput) {
        emailInput.addEventListener('input', () => {
            emailInput.classList.remove('is-invalid');
        });
    }

    if (passwordInput) {
        passwordInput.addEventListener('input', () => {
            passwordInput.classList.remove('is-invalid');
        });
    }

    /* =============================
       Login API Integration
    ============================== */
    const loginForm = document.querySelector('.login-form');

    if (loginForm) {
        loginForm.addEventListener('submit', function (e) {
            e.preventDefault();

            const submitBtn = this.querySelector('.btn-login');
            const email = emailInput.value.trim();
            const password = passwordInput.value.trim();

            if (!email || !password) {
                alert("Email and password are required");
                return;
            }

            // Loader
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> <span>Logging in...</span>';
            submitBtn.disabled = true;

            fetch('http://127.0.0.1:8000/api/admin/login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    email: email,
                    password: password
                })
            })
                .then(res => res.json())
                .then(data => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-sign-in-alt"></i><span>Login</span>';

                    if (data.status === true) {
                        // Token save
                        if (data.token) {
                            localStorage.setItem('admin_token', data.token);
                        }

                        
                        window.location.href = '/';
                    } else {
                        alert(data.message || 'Invalid credentials');
                        passwordInput.classList.add('is-invalid');
                    }
                })
                .catch(error => {
                    console.error(error);
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = '<i class="fas fa-sign-in-alt"></i><span>Login</span>';
                    alert('Server error. Please try again.');
                });
        });
    }
});
