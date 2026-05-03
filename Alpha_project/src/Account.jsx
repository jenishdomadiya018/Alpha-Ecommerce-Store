import { Link, useNavigate } from "react-router-dom";
import Footer from "./Footer";
import Header from "./Header";
import Top_bar from "./Top_bar";
import { useState, useEffect } from "react";
import "./account.css";

const API_BASE = "http://127.0.0.1:8000/api";

function Account() {
  const navigate = useNavigate();
  const token = localStorage.getItem("auth_token");

  const [formData, setFormData] = useState({
    first_name: "",
    last_name: "",
    email: "",
    phone: "",
    member_since: "",
  });

  const [userData, setUserData] = useState({
    first_name: "",
    last_name: "",
    email: "",
    phone: "",
    member_since: "",
  });

  const [loading, setLoading] = useState(false);
  const [saving, setSaving] = useState(false);

  useEffect(() => {
    if (!token) {
      navigate("/login");
    } else {
      fetchProfile();
    }
  // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [token, navigate]);

  /*  GET USER PROFILE */
  const fetchProfile = async () => {
    try {
      setLoading(true);
      const res = await fetch(`${API_BASE}/user/profile`, {
        headers: {
          Authorization: `Bearer ${token}`,
          Accept: "application/json",
        },
      });

      const result = await res.json();
      const user = result.data;

      const userProfile = {
        first_name: user.first_name || "",
        last_name: user.last_name || "",
        email: user.email || "",
        phone: user.phone || "",
        member_since: user.member_since || "",
      };


      setFormData(userProfile);
      setUserData(userProfile);
      
    } catch (err) {
      console.error("Profile fetch error", err);
      alert("Failed to load profile");
    } finally {
      setLoading(false);
    }
  };

  const handleChange = (e) => {
    setFormData({
      ...formData,
      [e.target.name]: e.target.value,
    });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    
    if (saving) return;
    
    setSaving(true);

    try {
      const res = await fetch(`${API_BASE}/user/profile-update`, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Authorization: `Bearer ${token}`,
          Accept: "application/json",
        },
        body: JSON.stringify(formData),
      });

      if (!res.ok) {
        throw new Error("Update failed");
      }

      const result = await res.json();
      
      if (result.flag === 1) {
        alert("Profile updated successfully ✅");
    
        setUserData({...formData});
      } else {
        throw new Error(result.message || "Update failed");
      }
      
    } catch (err) {
      console.error("Update failed", err);
      alert("Update failed ❌");
     
      setFormData({...userData});
    } finally {
      setSaving(false);
    }
  };

  /*  LOGOUT */
  const handleLogout = async (e) => {
    e.preventDefault();

    try {
      await fetch(`${API_BASE}/logout`, {
        method: "POST",
        headers: {
          Authorization: `Bearer ${token}`,
          Accept: "application/json",
        },
      });
    } catch (err) {
      console.error("Logout API failed", err);
    } finally {
      localStorage.removeItem("auth_token");
      localStorage.removeItem("user");
      navigate("/login");
    }
  };

  const getInitials = () => {
    const firstName = userData.first_name || "";
    const lastName = userData.last_name || "";
    
    if (firstName && lastName) {
      return `${firstName.charAt(0)}${lastName.charAt(0)}`.toUpperCase();
    } else if (firstName) {
      return firstName.charAt(0).toUpperCase();
    } else if (userData.email) {
      return userData.email.charAt(0).toUpperCase();
    }
    return "U";
  };

  if (loading) {
    return (
      <>
        <Top_bar />
        <Header />
        <div className="container" style={{ 
          textAlign: "center", 
          padding: "100px 20px",
          display: "flex",
          flexDirection: "column",
          alignItems: "center",
          justifyContent: "center",
          minHeight: "60vh"
        }}>
          <div style={{
            width: "50px",
            height: "50px",
            border: "4px solid #f3f3f3",
            borderTop: "4px solid #007bff",
            borderRadius: "50%",
            animation: "spin 1s linear infinite",
            marginBottom: "20px"
          }}></div>
          <h3 style={{ color: "#333", marginBottom: "10px" }}>Loading Your Profile...</h3>
          <p style={{ color: "#666" }}>Please wait while we fetch your account information</p>
        </div>
        <Footer />
        <style jsx>{`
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

      {/* Account Content */}
      <div className="container">
        <div className="account-container">
          {/* Sidebar */}
          <div className="account-sidebar">
            <h3>My Account</h3>
            <ul className="account-nav">
              <li>
                <Link to="/account" className="active">
                  <i className="fas fa-user-circle" /> Account Overview
                </Link>
              </li>
              <li>
                <Link to="/order_history">
                  <i className="fas fa-history" /> Order History
                </Link>
              </li>
              <li>
                <Link to="/wishlist">
                  <i className="fas fa-heart" /> Wishlist
                </Link>
              </li>
              <li>
                <Link to="/change_password">
                  <i className="fas fa-key" /> Change Password
                </Link>
              </li>
              <li>
                <Link
                  to="#"
                  onClick={handleLogout}
                  style={{ color: "var(--secondary)" }}
                >
                  <i className="fas fa-sign-out-alt" /> Logout
                </Link>
              </li>
            </ul>
          </div>

          {/* Account Details */}
          <div className="account-content">
            <h1 className="page-title">
              Account Overview
              <span>Manage your personal information</span>
            </h1>

            <div className="user-profile-header">

              <div className="user-avatar">
                <div className="user-avatar-placeholder" style={{
                  background: "linear-gradient(135deg)",
                  color: "#fff",
                  display: "flex",
                  alignItems: "center",
                  justifyContent: "center",
                  fontSize: "24px",
                  fontWeight: "600"
                }}>
                  {getInitials()}
                </div>
              </div>

              {/* User Info */}
              <div className="user-info-summary">
                <h2>{userData.first_name} {userData.last_name}</h2>
                <p>
                  <i className="fas fa-envelope" /> {userData.email}
                </p>
                <p>
                  <i className="fas fa-phone" /> {userData.phone || "Not provided"}
                </p>
                <div className="member-since">
                  <i className="fas fa-calendar-alt"></i>
                  <span>Member since {userData.member_since || "recently"}</span>
                </div>
              </div>
            </div>

            <form onSubmit={handleSubmit}>
              <div className="form-section">
                <h3>Personal Information</h3>

                <div className="form-row">
                  <div className="form-group">
                    <label>First Name *</label>
                    <input 
                      type="text" 
                      name="first_name" 
                      value={formData.first_name} 
                      onChange={handleChange} 
                      required
                    />
                  </div>

                  <div className="form-group">
                    <label>Last Name *</label>
                    <input 
                      type="text" 
                      name="last_name" 
                      value={formData.last_name} 
                      onChange={handleChange} 
                      required
                    />
                  </div>
                </div>

                <div className="form-row">
                  <div className="form-group">
                    <label htmlFor="email">
                      Email Address <span style={{ color: "var(--secondary)" }}>*</span>
                    </label>
                    <input 
                      type="email" 
                      name="email" 
                      id="email" 
                      value={formData.email} 
                      onChange={handleChange} 
                      required
                    />
                  </div>
                  <div className="form-group">
                    <label htmlFor="phone">Phone Number</label>
                    <input 
                      type="tel" 
                      id="phone" 
                      name="phone" 
                      value={formData.phone} 
                      onChange={handleChange} 
                    />
                  </div>
                </div>

                <div className="form-actions">
                  <button 
                    type="submit" 
                    disabled={saving} 
                    className="btn btn-primary"
                    style={{
                      position: "relative",
                      minWidth: "140px"
                    }}
                  >
                    {saving ? (
                      <>
                        <div style={{
                          width: "20px",
                          height: "20px",
                          border: "2px solid rgba(255, 255, 255, 0.3)",
                          borderTop: "2px solid #fff",
                          borderRadius: "50%",
                          animation: "spin 0.8s linear infinite",
                          display: "inline-block",
                          marginRight: "10px"
                        }}></div>
                        Saving...
                      </>
                    ) : "Save Changes"}
                  </button>
                  
                  <button 
                    type="button" 
                    className="btn btn-outline"
                    onClick={() => setFormData({...userData})}
                    style={{ marginLeft: "10px" }}
                  >
                    Cancel
                  </button>
                </div>
                
                <div style={{ 
                  marginTop: "15px", 
                  fontSize: "13px", 
                  color: "#666",
                  fontStyle: "italic"
                }}>
                  Note: Changes in the form will only reflect above after clicking "Save Changes"
                </div>
              </div>
            </form>
          </div>
        </div>
      </div>

      <Footer />
      <style jsx>{`
        @keyframes spin {
          0% { transform: rotate(0deg); }
          100% { transform: rotate(360deg); }
        }
      `}</style>
    </>
  );
}

export default Account;