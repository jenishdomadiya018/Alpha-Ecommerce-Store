import React, { useState } from 'react'
import Footer from "./Footer"
import { Link, useNavigate } from "react-router-dom"
import axios from 'axios'

function Register() {
  const navigate = useNavigate()
  
  const [fname, setFName] = useState('')
  const [lname, setLName] = useState('')
  const [email, setEmail] = useState('')
  const [phone, setPhone] = useState('')
  const [password, setPassword] = useState('')
  const [confirm_password, setConfirmPassword] = useState('')
  const [agreeTerms, setAgreeTerms] = useState(false)
  
  const [error, setError] = useState('')
  const [success, setSuccess] = useState('')
  const [loading, setLoading] = useState(false)
  const [showPassword, setShowPassword] = useState(false)
  const [showConfirmPassword, setShowConfirmPassword] = useState(false)

  const validateForm = () => {
    setError('')

    if (!fname.trim()) {
      setError("First name is required")
      return false
    }

    if (!lname.trim()) {
      setError("Last name is required")
      return false
    }

    if (!email.trim()) {
      setError("Email is required")
      return false
    }

    const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
    if (!emailPattern.test(email)) {
      setError("Please enter a valid email address")
      return false
    }

    if (!phone.trim()) {
      setError("Phone number is required")
      return false
    }

    const phonePattern = /^[0-9]{10}$/
    if (!phonePattern.test(phone)) {
      setError("Please enter a valid 10-digit phone number")
      return false
    }

    if (!password) {
      setError("Password is required")
      return false
    }

    if (password.length < 6) {
      setError("Password must be at least 6 characters")
      return false
    }

    if (password !== confirm_password) {
      setError("Passwords do not match")
      return false
    }

    if (!agreeTerms) {
      setError("You must agree to the Terms & Conditions and Privacy Policy")
      return false
    }

    return true
  }

  const addData = () => {
    if (!validateForm()) return

    setLoading(true)
    setError('')
    setSuccess('')

    const myformData = new FormData()
    myformData.append('first_name', fname)
    myformData.append('last_name', lname)
    myformData.append('email', email)
    myformData.append('phone', phone)
    myformData.append('password', password)
    myformData.append('password_confirmation', confirm_password)

    axios.post('http://127.0.0.1:8000/api/register', myformData)
    .then(res => {
      console.log(res)
      if (res.data.flag == '1') {
        setSuccess(res.data.message || "Registration successful!")
        
        setFName('')
        setLName('')
        setEmail('')
        setPhone('')
        setPassword('')
        setConfirmPassword('')
        setAgreeTerms(false)
        
        setTimeout(() => {
          navigate('/login')
        }, 3000)
      } else {
        setError(res.data.message || "Registration failed. Please try again.")
      }
    })
    .catch(err => {
      console.log(err)
      if (err.response) {
        if (err.response.status === 422) {
         
          const errors = err.response.data.errors
          const firstError = Object.values(errors)[0][0]
          setError(firstError)
        } else if (err.response.status === 409) {
          setError("Email already exists. Please use a different email or login.")
        } else {
          setError(err.response.data?.message || "An error occurred during registration.")
        }
      } else if (err.request) {
        setError("Network error. Please check your connection.")
      } else {
        setError("An unexpected error occurred. Please try again.")
      }
    })
    .finally(() => {
      setLoading(false)
    })
  }

  const handleKeyPress = (e) => {
    if (e.key === 'Enter') {
      addData()
    }
  }

  return (
    <>
      {/* Header */}
      <header>
        <div className="main-header">
          <div className="container">
            <div className="header-content">
              <Link to='/home' className="logo">
                <div className="logo-icon">
                  <i className="fas fa-desktop" />
                </div>
                <div className="logo-text">
                  Alpha<span>Accessories</span>
                </div>
              </Link>

              <div style={{fontSize: "1.2rem", fontWeight: 600, color: "var(--primary)"}}>
                Create Account
              </div>
              
              <Link to='/home' style={{ color: "var(--dark)", textDecoration: "none" }}>
                <i className="fas fa-home" /> Back to Home
              </Link>
            </div>
          </div>
        </div>
      </header>

      {/* Registration Form */}
      <div className="auth-container">
        <div className="auth-card">
          <div className="auth-header">
            <h1>Create Account</h1>
            <p>Join Alpha Accessories for a better shopping experience</p>
          </div>

          {/*  Error Message */}
          {error && (
            <div style={{ 
              padding: "12px 16px",
              backgroundColor: "#fee",
              border: "1px solid #f5c6cb",
              borderRadius: "4px",
              marginBottom: "16px",
              display: "flex",
              alignItems: "center",
              gap: "10px"
            }}>
              <i className="fas fa-exclamation-circle" style={{ color: "#721c24", fontSize: "1.1rem" }} />
              <span style={{ color: "#721c24", fontWeight: "500" }}>
                {error}
              </span>
            </div>
          )}

          {/*  Success Message */}
          {success && (
            <div style={{ 
              padding: "12px 16px",
              backgroundColor: "#d4edda",
              border: "1px solid #c3e6cb",
              borderRadius: "4px",
              marginBottom: "16px",
              display: "flex",
              alignItems: "center",
              gap: "10px"
            }}>
              <i className="fas fa-check-circle" style={{ color: "#155724", fontSize: "1.1rem" }} />
              <span style={{ color: "#155724", fontWeight: "500" }}>
                {success}
              </span>
            </div>
          )}

          <form className="auth-form" onKeyDown={handleKeyPress}>
            <div className="form-row">
              <div className="form-group">
                <label>First Name</label>
                <input 
                  type="text" 
                  required 
                  value={fname}
                  onChange={(e) => {
                    setFName(e.target.value)
                    setError('')
                  }}
                  disabled={loading || success}
                  style={{
                    opacity: loading || success ? 0.7 : 1,
                    cursor: loading || success ? "not-allowed" : "text"
                  }}
                />
              </div>
              <div className="form-group">
                <label>Last Name</label>
                <input 
                  type="text" 
                  required 
                  value={lname}
                  onChange={(e) => {
                    setLName(e.target.value)
                    setError('')
                  }}
                  disabled={loading || success}
                  style={{
                    opacity: loading || success ? 0.7 : 1,
                    cursor: loading || success ? "not-allowed" : "text"
                  }}
                />
              </div>
            </div>

            <div className="form-group">
              <label>Email Address</label>
              <input 
                type="email" 
                required 
                value={email}
                onChange={(e) => {
                  setEmail(e.target.value)
                  setError('')
                }}
                disabled={loading || success}
                style={{
                  opacity: loading || success ? 0.7 : 1,
                  cursor: loading || success ? "not-allowed" : "text"
                }}
              />
              {email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email) && (
                <small style={{ color: "#dc3545", marginTop: "5px", display: "block" }}>
                  <i className="fas fa-exclamation-triangle"></i> Please enter a valid email
                </small>
              )}
            </div>

            <div className="form-group">
              <label>Phone Number</label>
              <input 
                type="tel" 
                required 
                value={phone}
                onChange={(e) => {
             
                  const value = e.target.value.replace(/\D/g, '')
                  setPhone(value)
                  setError('')
                }}
                maxLength="10"
                disabled={loading || success}
                style={{
                  opacity: loading || success ? 0.7 : 1,
                  cursor: loading || success ? "not-allowed" : "text"
                }}
              />
              {phone && !/^[0-9]{10}$/.test(phone) && (
                <small style={{ color: "#dc3545", marginTop: "5px", display: "block" }}>
                  <i className="fas fa-exclamation-triangle"></i> Must be 10 digits
                </small>
              )}
            </div>

            <div className="form-group">
              <label>Password</label>
              <div style={{ position: "relative" }}>
                <input 
                  type={showPassword ? "text" : "password"} 
                  required 
                  value={password}
                  onChange={(e) => {
                    setPassword(e.target.value)
                    setError('')
                  }}
                  disabled={loading || success}
                  style={{
                    width: "100%",
                    opacity: loading || success ? 0.7 : 1,
                    cursor: loading || success ? "not-allowed" : "text"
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
                    fontSize: "1rem"
                  }}
                  disabled={loading || success}
                >
                  <i className={`fas fa-${showPassword ? "eye-slash" : "eye"}`}></i>
                </button>
              </div>
              {password.length > 0 && password.length < 6 && (
                <small style={{ color: "#dc3545", marginTop: "5px", display: "block" }}>
                  <i className="fas fa-exclamation-triangle"></i> Password must be at least 6 characters
                </small>
              )}
              {password.length >= 6 && (
                <small style={{ color: "#28a745", marginTop: "5px", display: "block" }}>
                  <i className="fas fa-check"></i> Password strength: Good
                </small>
              )}
            </div>

            <div className="form-group">
              <label>Confirm Password</label>
              <div style={{ position: "relative" }}>
                <input 
                  type={showConfirmPassword ? "text" : "password"} 
                  required 
                  value={confirm_password}
                  onChange={(e) => {
                    setConfirmPassword(e.target.value)
                    setError('')
                  }}
                  disabled={loading || success}
                  style={{
                    width: "100%",
                    opacity: loading || success ? 0.7 : 1,
                    cursor: loading || success ? "not-allowed" : "text"
                  }}
                />
                <button
                  type="button"
                  onClick={() => setShowConfirmPassword(!showConfirmPassword)}
                  style={{
                    position: "absolute",
                    right: "10px",
                    top: "50%",
                    transform: "translateY(-50%)",
                    background: "none",
                    border: "none",
                    color: "#666",
                    cursor: "pointer",
                    fontSize: "1rem"
                  }}
                  disabled={loading || success}
                >
                  <i className={`fas fa-${showConfirmPassword ? "eye-slash" : "eye"}`}></i>
                </button>
              </div>
              {confirm_password && password !== confirm_password && (
                <small style={{ color: "#dc3545", marginTop: "5px", display: "block" }}>
                  <i className="fas fa-times-circle"></i> Passwords do not match
                </small>
              )}
              {confirm_password && password === confirm_password && (
                <small style={{ color: "#28a745", marginTop: "5px", display: "block" }}>
                  <i className="fas fa-check-circle"></i> Passwords match
                </small>
              )}
            </div>

            <div className="checkbox-group">
              <input 
                type="checkbox" 
                id="terms" 
                checked={agreeTerms}
                onChange={(e) => setAgreeTerms(e.target.checked)}
                disabled={loading || success}
                style={{
                  opacity: loading || success ? 0.7 : 1,
                  cursor: loading || success ? "not-allowed" : "pointer"
                }}
              />
              <label 
                htmlFor="terms"
                style={{
                  cursor: loading || success ? "not-allowed" : "pointer"
                }}
              >
                I agree to the {" "}
                <Link to='/terms'>Terms &amp; Conditions</Link>
                {" "} and{" "}
                <Link to='/privacy'>Privacy Policy</Link>
              </label>
            </div>

            <button 
              type="button" 
              className="btn" 
              onClick={addData}
              disabled={loading || success}
              style={{
                opacity: loading || success ? 0.7 : 1,
                cursor: loading || success ? "not-allowed" : "pointer",
                display: "flex",
                justifyContent: "center",
                alignItems: "center",
                gap: "8px"
              }}
            >
              {loading ? (
                <>
                  <i className="fas fa-spinner fa-spin"></i>
                  Creating Account...
                </>
              ) : success ? (
                <>
                  <i className="fas fa-check"></i>
                  Registration Successful!
                </>
              ) : (
                "Create Account"
              )}
            </button>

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
                      animation: "progressBar 3s linear forwards"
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
                <span>Redirecting to login page...</span>
              </div>
            )}

            <div className="auth-footer">
              <p>
                Already have an account? {" "}
                <Link 
                  to='/login'
                  style={{
                    pointerEvents: loading || success ? "none" : "auto",
                    opacity: loading || success ? 0.7 : 1
                  }}
                >
                  Sign In
                </Link>
              </p>
              <p style={{ marginTop: "10px", fontSize: "0.9rem" }}>
                <Link 
                  to='/home'
                  style={{
                    color: "#666",
                    textDecoration: "none",
                    display: "inline-flex",
                    alignItems: "center",
                    gap: "5px"
                  }}
                >
                  <i className="fas fa-arrow-left"></i>
                  Back to Home
                </Link>
              </p>
            </div>
          </form>
        </div>
      </div>

      <Footer/>
    </>
  )
}

export default Register