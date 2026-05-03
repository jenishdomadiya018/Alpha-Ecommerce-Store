import Footer from "./Footer";
import { Link, useNavigate } from "react-router-dom";
import axios from "axios";
import React, { useState } from "react";

function Login() {
  const [email, setEmail] = useState("");
  const [password, setPassword] = useState("");
  const [error, setError] = useState("");
  const [success, setSuccess] = useState("");
  const [loading, setLoading] = useState(false);
  const [rememberMe, setRememberMe] = useState(false);
  const [showPassword, setShowPassword] = useState(false);
  const navigate = useNavigate();

  const loginData = async () => {
    setError("");
    setSuccess("");

    // Validation
    if (!email || !password) {
      setError("Both email and password are required");
      return;
    }

    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailPattern.test(email)) {
      setError("Please enter a valid email address");
      return;
    }

    if (password.length < 6) {
      setError("Password must be at least 6 characters");
      return;
    }

    setLoading(true);

    try {
      const formData = new FormData();
      formData.append("email", email);
      formData.append("password", password);

      const res = await axios.post("http://127.0.0.1:8000/api/login", formData);

      console.log(res.data);

      // IF TOKEN EXISTS → LOGIN SUCCESS
      if (res.data.token) {
        localStorage.setItem("auth_token", res.data.token);
        localStorage.setItem("user", JSON.stringify(res.data.user));

        if (rememberMe) {
          localStorage.setItem("remembered_email", email);
        } else {
          localStorage.removeItem("remembered_email");
        }

        setSuccess("Login successful! Redirecting...");

        setTimeout(() => {
          navigate("/home");
        }, 1500);
      } else {
        setError(res.data.message || "Login failed. Please check your credentials.");
      }
    } catch (err) {
      console.error(err);
      
      if (err.response) {
        if (err.response.status === 401) {
          setError("Invalid email or password");
        } else if (err.response.status === 422) {
          setError("Validation error. Please check your input.");
        } else if (err.response.status === 500) {
          setError("Server error. Please try again later.");
        } else {
          setError(err.response.data?.message || "An error occurred");
        }
      } else if (err.request) {
        setError("Network error. Please check your connection.");
      } else {
        setError("An unexpected error occurred");
      }
    } finally {
      setLoading(false);
    }
  };

  React.useEffect(() => {
    const rememberedEmail = localStorage.getItem("remembered_email");
    if (rememberedEmail) {
      setEmail(rememberedEmail);
      setRememberMe(true);
    }
  }, []);

  const handleKeyPress = (e) => {
    if (e.key === "Enter") {
      loginData();
    }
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

      {/* Login Form */}
      <div className="auth-container">
        <div className="auth-card">
          <div className="auth-header">
            <h1>Welcome Back</h1>
            <p>Sign in to your Alpha Accessories account</p>
          </div>

          {/* Error Message */}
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
                gap: "10px",
              }}
            >
              <i
                className="fas fa-exclamation-circle"
                style={{
                  color: "#721c24",
                  fontSize: "1.1rem",
                }}
              />
              <span style={{ color: "#721c24", fontWeight: "500" }}>
                {error}
              </span>
            </div>
          )}

          {/* Success Message */}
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
                gap: "10px",
              }}
            >
              <i
                className="fas fa-check-circle"
                style={{
                  color: "#155724",
                  fontSize: "1.1rem",
                }}
              />
              <span style={{ color: "#155724", fontWeight: "500" }}>
                {success}
              </span>
            </div>
          )}

          <div className="auth-form" onKeyDown={handleKeyPress}>
            <div className="form-group">
              <label>Email Address</label>
              <input
                type="email"
                value={email}
                onChange={(e) => {
                  setEmail(e.target.value);
                  setError("");
                }}
                placeholder="Enter your email"
                required
                disabled={loading || success}
                style={{
                  opacity: loading || success ? 0.7 : 1,
                  cursor: loading || success ? "not-allowed" : "text",
                }}
              />
            </div>

            <div className="form-group">
              <label>Password</label>
              <div style={{ position: "relative" }}>
                <input
                  type={showPassword ? "text" : "password"}
                  value={password}
                  onChange={(e) => {
                    setPassword(e.target.value);
                    setError("");
                  }}
                  placeholder="Enter your password"
                  required
                  disabled={loading || success}
                  style={{
                    width: "100%",
                    opacity: loading || success ? 0.7 : 1,
                    cursor: loading || success ? "not-allowed" : "text",
                  }}
                />
                <button
                  type="button"
                  onClick={() => setShowPassword(!showPassword)}
                  style={{
                    position: "absolute",
                    right: "10px",
                    top: "50%",
                    transform: "translateY(-50%)",
                    background: "none",
                    border: "none",
                    color: "#666",
                    cursor: "pointer",
                    fontSize: "1rem",
                  }}
                  disabled={loading || success}
                >
                  <i
                    className={`fas fa-${showPassword ? "eye-slash" : "eye"}`}
                  ></i>
                </button>
              </div>
              {password.length > 0 && password.length < 6 && (
                <small
                  style={{
                    color: "#dc3545",
                    marginTop: "5px",
                    display: "block",
                  }}
                >
                  <i className="fas fa-exclamation-triangle"></i> Password must
                  be at least 6 characters
                </small>
              )}
            </div>

            <div className="form-options">
              <div className="remember-me">
                <input
                  type="checkbox"
                  checked={rememberMe}
                  onChange={(e) => setRememberMe(e.target.checked)}
                  id="rememberMe"
                  disabled={loading || success}
                  style={{
                    opacity: loading || success ? 0.7 : 1,
                    cursor: loading || success ? "not-allowed" : "pointer",
                  }}
                />
                <label htmlFor="rememberMe">Remember me</label>
              </div>
              <Link
                to="/forgot_password"
                className="forgot-password"
                style={{
                  pointerEvents: loading || success ? "none" : "auto",
                  opacity: loading || success ? 0.7 : 1,
                }}
              >
                Forgot Password?
              </Link>
            </div>

            <button
              type="button"
              className="btn"
              onClick={loginData}
              disabled={loading || success}
              style={{
                opacity: loading || success ? 0.7 : 1,
                cursor: loading || success ? "not-allowed" : "pointer",
                display: "flex",
                justifyContent: "center",
                alignItems: "center",
                gap: "8px",
              }}
            >
              {loading ? (
                <>
                  <i className="fas fa-spinner fa-spin"></i>
                  Signing In...
                </>
              ) : success ? (
                <>
                  <i className="fas fa-check"></i>
                  Login Successful
                </>
              ) : (
                "Sign In"
              )}
            </button>

            {/* Progress bar for redirect */}
            {success && (
              <div
                style={{
                  marginTop: "15px",
                  textAlign: "center",
                  fontSize: "0.9rem",
                  color: "#666",
                }}
              >
                <div
                  style={{
                    width: "100%",
                    backgroundColor: "#e0e0e0",
                    borderRadius: "4px",
                    marginBottom: "8px",
                    overflow: "hidden",
                  }}
                >
                  <div
                    style={{
                      width: "0%",
                      height: "4px",
                      backgroundColor: "#28a745",
                      animation: "progressBar 1.5s linear forwards",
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
                <span>Redirecting to dashboard...</span>
              </div>
            )}

            <div className="auth-footer">
              <p>
                Don't have an account?{" "}
                <Link
                  to="/register"
                  style={{
                    pointerEvents: loading || success ? "none" : "auto",
                    opacity: loading || success ? 0.7 : 1,
                  }}
                >
                  Create Account
                </Link>
              </p>
              <p style={{ marginTop: "10px", fontSize: "0.9rem" }}>
                <Link
                  to="/home"
                  style={{
                    color: "#666",
                    textDecoration: "none",
                    display: "inline-flex",
                    alignItems: "center",
                    gap: "5px",
                  }}
                >
                  <i className="fas fa-arrow-left"></i>
                  Back to Home
                </Link>
              </p>
            </div>
          </div>
        </div>
      </div>
      <Footer />
    </>
  );
}
export default Login;