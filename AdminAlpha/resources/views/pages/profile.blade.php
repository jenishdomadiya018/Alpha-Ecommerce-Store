  @extends('layouts.master')

  @section('title', 'View Profile')

@section('top-bar')
<div class="top-bar">
    <div class="menu-toggle" id="menuToggle">
        <i class="fas fa-bars"></i>
    </div>
    
    <div class="page-title">
        <h1>View Profile</h1>
        <p>View customer Profile and Update your email address or change your password.</p>
    </div>
    
    <div class="user-info">
        <div class="user-avatar">A</div>
        <div>
            <h4>Admin User</h4>
            <p>Super Administrator</p>
        </div>
    </div>
</div>
@endsection

@section('content')


  <!-- NEW: Profile Settings Page -->
        <div id="profile-settings" class="page">
            <div class="page-content">
                <h2>Profile Settings</h2>
                <p class="page-description">Update your email address or change your password.</p>
                
                <!-- Change Email Section -->
                <div class="profile-section">
                    <h3><i class="fas fa-envelope"></i> Change Email Address</h3>
                    <form id="changeEmailForm">
                        <div class="form-group">
    <label class="form-label" for="currentEmail">Current Email</label>
    <input type="email" 
           name="email" 
           class="form-control" 
           id="currentEmail" 
           value="{{ $email->email }}" 
           readonly>
</div>
                        <div class="form-group">
                            <label class="form-label" for="newEmail">New Email Address</label>
                            <input type="email" class="form-control" id="newEmail" placeholder="Enter new email" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="emailPassword">Current Password <span style="color: var(--gray); font-weight: 400;">(required to change email)</span></label>
                            <input type="password" class="form-control" id="emailPassword" placeholder="Enter current password" required>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Update Email
                        </button>
                    </form>
                </div>
                
                <!-- Change Password Section -->
                <div class="profile-section">
                    <h3><i class="fas fa-lock"></i> Change Password</h3>
                    <form id="changePasswordForm">
                        <div class="form-group">
                            <label class="form-label" for="currentPassword">Current Password</label>
                            <input type="password" class="form-control" id="currentPassword" placeholder="Enter current password" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="newPassword">New Password</label>
                            <input type="password" class="form-control" id="newPassword" placeholder="Enter new password" required>
                        </div>
                        <div class="form-group">
                            <label class="form-label" for="confirmPassword">Confirm New Password</label>
                            <input type="password" class="form-control" id="confirmPassword" placeholder="Confirm new password" required>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-key"></i> Update Password
                        </button>
                    </form>
                </div>
                
            </div>
        </div>
        
    </div>

    @endsection

    <script>
document.addEventListener("DOMContentLoaded", function () {

    const token = localStorage.getItem("admin_token"); // Make sure login ke time save kiya ho

    // =========================
    // CHANGE EMAIL API
    // =========================
    document.getElementById("changeEmailForm").addEventListener("submit", function (e) {
        e.preventDefault();

        const newEmail = document.getElementById("newEmail").value;
        const currentPassword = document.getElementById("emailPassword").value;

        fetch("http://127.0.0.1:8000/api/admin/change-email", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "Authorization": "Bearer " + token
            },
            body: JSON.stringify({
                new_email: newEmail,
                current_password: currentPassword
            })
        })
        .then(response => response.json())
        .then(data => {
            alert(data.message);

            if (data.status) {
                document.getElementById("currentEmail").value = data.admin.email;
                document.getElementById("changeEmailForm").reset();
            }
        })
        .catch(error => {
            console.error("Error:", error);
            alert("Something went wrong");
        });
    });


    // =========================
    // CHANGE PASSWORD API
    // =========================
    document.getElementById("changePasswordForm").addEventListener("submit", function (e) {
        e.preventDefault();

        const oldPassword = document.getElementById("currentPassword").value;
        const newPassword = document.getElementById("newPassword").value;
        const confirmPassword = document.getElementById("confirmPassword").value;

        fetch("http://127.0.0.1:8000/api/admin/change-password", {
            method: "POST",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "Authorization": "Bearer " + token
            },
            body: JSON.stringify({
                old_password: oldPassword,
                new_password: newPassword,
                new_password_confirmation: confirmPassword
            })
        })
        .then(response => response.json())
        .then(data => {
            alert(data.message);

            if (data.status) {
                document.getElementById("changePasswordForm").reset();
                localStorage.removeItem("admin_token"); // logout after password change
                window.location.href = "/admin-login"; // adjust if needed
            }
        })
        .catch(error => {
            console.error("Error:", error);
            alert("Something went wrong");
        });
    });

});
</script>
