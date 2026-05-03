
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('deliveryBoyForm');
            const submitBtn = document.getElementById('submitBtn');
            const nameInput = document.getElementById('name');
            const mobileInput = document.getElementById('mobile');
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            const addressInput = document.getElementById('address');
            const imageInput = document.getElementById('profile_image');
            const fileLabel = document.getElementById('fileLabel');
            const filePreview = document.getElementById('filePreview');
            const imagePreview = document.getElementById('imagePreview');
            
            // Image preview functionality
            if (imageInput) {
                imageInput.addEventListener('change', function() {
                    if (this.files && this.files[0]) {
                        const file = this.files[0];
                        const reader = new FileReader();
                        
                        reader.onload = function(e) {
                            imagePreview.src = e.target.result;
                            filePreview.style.display = 'block';
                            fileLabel.innerHTML = `
                                <i class="fas fa-check-circle"></i>
                                <span>${file.name}</span>
                                <span style="font-size: 0.8rem;">${(file.size / 1024 / 1024).toFixed(2)} MB</span>
                            `;
                        }
                        
                        reader.readAsDataURL(file);
                    }
                });
            }
            
            // Basic client-side validation
            function validateForm() {
                let isValid = true;
                
                // Check required fields
                const requiredFields = [nameInput, mobileInput, emailInput, passwordInput, addressInput];
                requiredFields.forEach(field => {
                    if (!field.value.trim()) {
                        field.classList.add('is-invalid');
                        isValid = false;
                    }
                });
                
                // Validate email format
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (emailInput.value && !emailRegex.test(emailInput.value)) {
                    emailInput.classList.add('is-invalid');
                    isValid = false;
                }
                
                // Validate mobile number (basic validation)
                const mobileRegex = /^[\d\s\-\+\(\)]+$/;
                if (mobileInput.value && !mobileRegex.test(mobileInput.value)) {
                    mobileInput.classList.add('is-invalid');
                    isValid = false;
                }
                
                // Validate password length
                if (passwordInput.value && passwordInput.value.length < 8) {
                    passwordInput.classList.add('is-invalid');
                    isValid = false;
                }
                
                return isValid;
            }
            
            // Form submission
            if (form && submitBtn) {
                form.addEventListener('submit', function(e) {
                    // Client-side validation
                    if (!validateForm()) {
                        e.preventDefault();
                        return;
                    }
                    
                    // Show loading state
                    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i><span>Adding Delivery Boy...</span>';
                    submitBtn.disabled = true;
                });
            }
            
            // Clear validation on input
            const formControls = form.querySelectorAll('.form-control');
            formControls.forEach(control => {
                control.addEventListener('input', function() {
                    this.classList.remove('is-invalid');
                });
            });
            
            // Auto focus on name field
            if (nameInput) {
                nameInput.focus();
                nameInput.select();
            }
            
            // Mobile number formatting (optional enhancement)
            if (mobileInput) {
                mobileInput.addEventListener('input', function() {
                    let value = this.value.replace(/\D/g, '');
                    if (value.length > 0) {
                        // Format as +1 (555) 123-4567
                        value = value.replace(/(\d{1})(\d{3})(\d{3})(\d{4})/, '+$1 ($2) $3-$4');
                        this.value = value;
                    }
                });
            }
            
            // Reset form functionality
            const resetBtn = form.querySelector('button[type="reset"]');
            if (resetBtn) {
                resetBtn.addEventListener('click', function() {
                    filePreview.style.display = 'none';
                    fileLabel.innerHTML = `
                        <i class="fas fa-cloud-upload-alt"></i>
                        <span>Click to upload profile photo</span>
                        <span style="font-size: 0.8rem;">Supports: JPG, PNG (Max 2MB)</span>
                    `;
                });
            }
        });