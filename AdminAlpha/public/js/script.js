// Page Navigation (Simplified for separate pages)
document.addEventListener('DOMContentLoaded', function() {
    const menuToggle = document.getElementById('menuToggle');
    const overlay = document.getElementById('overlay');
    const sidebar = document.querySelector('.sidebar');
    const logoutBtn = document.getElementById('logoutBtn');
    const token = localStorage.getItem('admin_token');
    
    // Mobile menu toggle
    if (menuToggle) {
        menuToggle.addEventListener('click', function() {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
        });
    }
    
    // Close sidebar when clicking overlay
    if (overlay) {
        overlay.addEventListener('click', function() {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
        });
    }
    
    // ✅ REAL LOGOUT
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function () {

            if (!token) {
                // already logged out
                window.location.href = '/admin-login';
                return;
            }

            fetch('http://127.0.0.1:8000/api/admin/logout', {
                method: 'POST',
                headers: {
                    'Authorization': 'Bearer ' + token, // ⭐ MOST IMPORTANT
                    'Accept': 'application/json'
                }
            })
            .then(res => res.json())
            .then(data => {
                console.log(data);

                // remove token
                localStorage.removeItem('admin_token');

                // redirect to login
                window.location.href = '/admin-login';
            })
            .catch(err => {
                console.error(err);

                // force logout (even if API fails)
                localStorage.removeItem('admin_token');
                window.location.href = '/admin-login';
            });
        });
    }

    // बाकी buttons unchanged
    const verifyCategoryBtn = document.getElementById('verifyCategoryBtn');
    if (verifyCategoryBtn) {
        verifyCategoryBtn.addEventListener('click', function() {
            alert('Category verification process would start here.');
        });
    }
    
    const addUserBtn = document.getElementById('addUserBtn');
    if (addUserBtn) {
        addUserBtn.addEventListener('click', function() {
            alert('Add User form would open here.');
        });
    }
    
    const verifyUserBtn = document.getElementById('verifyUserBtn');
    if (verifyUserBtn) {
        verifyUserBtn.addEventListener('click', function() {
            alert('User verification process would start here.');
        });
    }
    
    const addDeliveryBoyBtn = document.getElementById('addDeliveryBoyBtn');
    if (addDeliveryBoyBtn) {
        addDeliveryBoyBtn.addEventListener('click', function() {
            alert('Add Delivery Boy form would open here.');
        });
    }
    
    const assignOrdersBtn = document.getElementById('assignOrdersBtn');
    if (assignOrdersBtn) {
        assignOrdersBtn.addEventListener('click', function() {
            alert('Order assignment interface would open here.');
        });
    }
    
    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth >= 992) {
            if (sidebar) sidebar.classList.remove('active');
            if (overlay) overlay.classList.remove('active');
        }
    });
});
