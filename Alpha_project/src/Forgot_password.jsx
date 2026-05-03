import React from "react";
import { Link, useNavigate } from "react-router-dom";
import axios from "axios";
import Footer from "./Footer";

function Forgot_password() {
  const [email, setEmail] = React.useState("");
  const [loading, setLoading] = React.useState(false);
  const [error, setError] = React.useState("");
  const [success, setSuccess] = React.useState("");
  const navigate = useNavigate();

  const addData = () => {
    setError("");
    setSuccess("");

    if (!email) {
      setError("Email is required");
      return;
    }

    // Email validation
    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
      setError("Please enter a valid email address");
      return;
    }

    setLoading(true);

    const myformData = new FormData();
    myformData.append("email", email);

    axios
      .post(
        "http://127.0.0.1:8000/api/users/forgot-password/send-otp",
        myformData
      )
      .then((res) => {
        if (res.data.flag == 1) {
          setSuccess(res.data.message);
          setTimeout(() => {
            navigate("/otp_verify");
          }, 2000);
        } else {
          setError(res.data.message);
        }
      })
      .catch((err) => {
        console.log(err);
        setError("Email does not match our records.");
      })
      .finally(() => {
        setLoading(false);
      });
  };

  return (
    <>
      {/* Header */}
      <header>
        <div className="main-header">
          <div className="container">
            <div className="header-content">
              <Link to="/home" className="logo">
                <div className="logo-icon">
                  <i className="fas fa-desktop" />
                </div>
                <div className="logo-text">
                  Alpha<span>Accessories</span>
                </div>
              </Link>

              <div
                style={{
                  fontSize: "1.2rem",
                  fontWeight: 600,
                  color: "var(--primary)",
                }}
              >
                Log In
              </div>

              <Link
                to="/home"
                style={{ color: "var(--dark)", textDecoration: "none" }}
              >
                <i className="fas fa-home" /> Back to Home
              </Link>
            </div>
          </div>
        </div>
      </header>

      {/* Forgot Password Form */}
      <div className="auth-container">
        <div className="auth-card">
          <div className="auth-header">
            <h1>Forgot Password</h1>
            <p>Enter your registered email and we'll send you an OTP</p>
          </div>

          {/*Error Message */}
          {error && (
            <div 
              style={{ 
                padding: "12px 16px",
                backgroundColor: "#fee",
                border: "1px solid #f5c6cb",
                borderRadius: "4px",
                marginBottom: "16px",
                display: "flex",
                alignItems: "center",
                gap: "10px"
              }}
            >
              <i 
                className="fas fa-exclamation-circle" 
                style={{ 
                  color: "#721c24",
                  fontSize: "1.1rem"
                }} 
              />
              <span style={{ color: "#721c24", fontWeight: "500" }}>
                {error}
              </span>
            </div>
          )}

          {/*Success Message */}
          {success && (
            <div 
              style={{ 
                padding: "12px 16px",
                backgroundColor: "#d4edda",
                border: "1px solid #c3e6cb",
                borderRadius: "4px",
                marginBottom: "16px",
                display: "flex",
                alignItems: "center",
                gap: "10px"
              }}
            >
              <i 
                className="fas fa-check-circle" 
                style={{ 
                  color: "#155724",
                  fontSize: "1.1rem"
                }} 
              />
              <span style={{ color: "#155724", fontWeight: "500" }}>
                {success}
              </span>
            </div>
          )}

          <div className="form-group">
            <label>Email Address</label>
            <input
              type="email"
              placeholder="Enter your email"
              value={email}
              onChange={(e) => {
                setEmail(e.target.value);
                setError("");
                setSuccess("");
              }}
              disabled={loading || success}
              style={{
                opacity: loading || success ? 0.7 : 1,
                cursor: loading || success ? "not-allowed" : "text"
              }}
            />
          </div>

          <button
            type="button"
            className="btn"
            onClick={addData}
            disabled={loading || success}
            style={{
              opacity: loading || success ? 0.7 : 1,
              cursor: loading || success ? "not-allowed" : "pointer"
            }}
          >
            {loading ? (
              <>
                <i className="fas fa-spinner fa-spin" style={{ marginRight: "8px" }} />
                Sending OTP...
              </>
            ) : success ? (
              <>
                <i className="fas fa-check" style={{ marginRight: "8px" }} />
                OTP Sent Successfully
              </>
            ) : (
              "Send OTP"
            )}
          </button>

          {/* Progress bar for redirect */}
          {success && (
            <div style={{ 
              marginTop: "15px",
              textAlign: "center",
              fontSize: "0.9rem",
              color: "#666"
            }}>
              <div style={{
                width: "100%",
                backgroundColor: "#e0e0e0",
                borderRadius: "4px",
                marginBottom: "8px",
                overflow: "hidden"
              }}>
                <div 
                  style={{
                    width: "0%",
                    height: "4px",
                    backgroundColor: "#28a745",
                    animation: "progressBar 2s linear forwards"
                  }}
                ></div>
              </div>
              <style>
                {`
                  @keyframes progressBar {
                    from { width: 0%; }
                    to { width: 100%; }
                  }
                `}
              </style>
              <span>Redirecting to OTP verification...</span>
            </div>
          )}

          <div className="auth-footer">
            <p>
              Don't have an account?{" "}
              <Link to="/register">Create Account</Link>
            </p>
          </div>
        </div>
      </div>

      <Footer />
    </>
  );
}

export default Forgot_password;