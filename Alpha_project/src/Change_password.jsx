import Footer from "./Footer";
import { Link, useNavigate } from "react-router-dom";
import React, { useEffect,useState } from "react";
import Top_bar from "./Top_bar";
import Header from "./Header";

const API_URL = "http://127.0.0.1:8000/api/change-password";

function Change_password() {
  const navigate = useNavigate();
  const token = localStorage.getItem("auth_token");

  const [oldPassword, setOldPassword] = useState("");
  const [newPassword, setNewPassword] = useState("");
  const [confirmPassword, setConfirmPassword] = useState("");
  const [loading, setLoading] = useState(false);

  useEffect(() => {
    if (!token) {
      navigate("/login");
    }
  }, [token, navigate]);

  const changeData = async () => {
    if (!oldPassword || !newPassword || !confirmPassword) {
      alert("All fields are required ❌");
      return;
    }

    if (newPassword !== confirmPassword) {
      alert("New password & confirm password do not match ❌");
      return;
    }

    setLoading(true);

    try {
      const res = await fetch(API_URL, {
        method: "POST",
        headers: {
          Accept: "application/json",
          "Content-Type": "application/json",
          Authorization: `Bearer ${token}`,
        },
        body: JSON.stringify({
          old_password: oldPassword,
          password: newPassword,
          password_confirmation: confirmPassword,
        }),
      });

      const data = await res.json();

      if (res.status === 401) {
        alert("Session expired. Please login again.");
        localStorage.clear();
        navigate("/login");
        return;
      }

      if (data.flag === 1) {
        alert(data.message);
        localStorage.clear(); 
        navigate("/login");
      } else {
        alert(data.message || "Password change failed ❌");
      }
    } catch (err) {
      console.error(err);
      alert("Server error ❌");
    } finally {
      setLoading(false);
    }
  };

  if (loading) {
    return (
      <>
        <Top_bar />
        <main style={{ 
          minHeight: "70vh", 
          display: "flex", 
          flexDirection: "column", 
          justifyContent: "center", 
          alignItems: "center",
          backgroundColor: "#f8f9fa"
        }}>
          <div style={{ textAlign: "center" }}>
            <div style={{
              width: "60px",
              height: "60px",
              border: "4px solid #f3f3f3",
              borderTop: "4px solid #007bff",
              borderRadius: "50%",
              animation: "spin 1s linear infinite",
              margin: "0 auto 20px"
            }}></div>
            <h3 style={{ color: "#333", marginBottom: "10px" }}>Changing Password...</h3>
            <p style={{ color: "#666" }}>Please wait while we update your password</p>
          </div>
        </main>
        <Footer />
        <style>{`
          @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
          }
        `}</style>
      </>
    );
  }

  return (
    <>
      <Top_bar />
      <Header />  

      <div className="container">
        <div className="account-container">
          {/* Sidebar */}
          <div className="account-sidebar">
            <h3>My Account</h3>
            <ul className="account-nav">
              <li><Link to="/account"><i className="fas fa-user-circle" /> Account Overview</Link></li>
              <li><Link to="/order_history"><i className="fas fa-history" /> Order History</Link></li>
              <li><Link to="/wishlist"><i className="fas fa-heart" /> Wishlist</Link></li>
              <li><Link to="/change_password" className="active"><i className="fas fa-key" /> Change Password</Link></li>
            </ul>
          </div>

          <div className="account-content">
            <h1 className="page-title">Change Password</h1>

            <div className="password-form">
              <div className="form-group">
                <label>Current Password</label>
                <input
                  type="password"
                  onChange={(e) => setOldPassword(e.target.value)}
                />
              </div>

              <div className="form-group">
                <label>New Password</label>
                <input
                  type="password"
                  onChange={(e) => setNewPassword(e.target.value)}
                />
              </div>

              <div className="form-group">
                <label>Confirm New Password</label>
                <input
                  type="password"
                  onChange={(e) => setConfirmPassword(e.target.value)}
                />
              </div>

              <div style={{ display: "flex", gap: 15, marginTop: 30 }}>
                <button className="btn" onClick={changeData}>
                  Change Password
                </button>
                <Link to="/account" className="btn btn-outline">Cancel</Link>
              </div>
            </div>
          </div>
        </div>
      </div>

      <Footer />
    </>
  );
}   

export default Change_password;