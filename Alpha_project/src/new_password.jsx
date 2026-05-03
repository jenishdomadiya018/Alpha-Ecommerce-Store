import Footer from "./Footer"
import { Link, useNavigate } from "react-router-dom"
import axios from 'axios'
import React, { useState } from 'react'

function New_Password(){
  const navigate = useNavigate()

  const [password, setPassword] = useState("")
  const [confirmPassword, setConfirmPassword] = useState("")
  const [error, setError] = useState("")
  const [success, setSuccess] = useState("")
  const [loading, setLoading] = useState(false)
  const [showPassword, setShowPassword] = useState(false)
  const [showConfirmPassword, setShowConfirmPassword] = useState(false)

  const addData = ()=>{
    setError("")
    setSuccess("")

    // Validation
    if(!password || !confirmPassword){
      setError("Both password fields are required")
      return
    }

    if(password.length < 6){
      setError("Password must be at least 6 characters")
      return
    }

    if(password !== confirmPassword){
      setError("Passwords do not match")
      return
    }

    setLoading(true)

    const myformData = new FormData()
    myformData.append('password', password)
    myformData.append('password_confirmation', confirmPassword)

    axios.post(
      'http://127.0.0.1:8000/api/users/forgot-password/reset-password',
      myformData
    )
    .then(res=>{
      if(res.data.flag == '1'){
        setSuccess(res.data.message)
        
        setTimeout(() => {
          navigate('/login')
        }, 2000)
      } else {
        setError(res.data.message)
      }
    })
    .catch(err=>{
      console.log(err)
      setError("Something went wrong. Please try again.")
    })
    .finally(()=>{
      setLoading(false)
    })
  }

  const handleFormSubmit = (e) => {
    if (e.key === "Enter") {
      addData()
    }
  }

  return(<>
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
            Log In
          </div>

          <Link to='/home' style={{ color: "var(--dark)", textDecoration: "none" }}>
            <i className="fas fa-home" /> Back to Home
          </Link>

        </div>
      </div>
    </div>
  </header>

  <div className="auth-container">
    <div className="auth-card">
      <div className="auth-header">
        <h1>Set New Password</h1>
        <p>Create a strong password for your account</p>
      </div>

      {/*  Error Message */}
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

      {/*  Success Message */}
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

      <form onKeyDown={handleFormSubmit}>
        <div className="form-group">
          <label>New Password</label>
          <div style={{ position: "relative" }}>
            <input
              type={showPassword ? "text" : "password"}
              required
              value={password}
              onChange={(e)=>setPassword(e.target.value)}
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
                cursor: "pointer"
              }}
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
              value={confirmPassword}
              onChange={(e)=>setConfirmPassword(e.target.value)}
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
                cursor: "pointer"
              }}
            >
              <i className={`fas fa-${showConfirmPassword ? "eye-slash" : "eye"}`}></i>
            </button>
          </div>
          {confirmPassword.length > 0 && password !== confirmPassword && (
            <small style={{ color: "#dc3545", marginTop: "5px", display: "block" }}>
              <i className="fas fa-times-circle"></i> Passwords do not match
            </small>
          )}
          {confirmPassword.length > 0 && password === confirmPassword && (
            <small style={{ color: "#28a745", marginTop: "5px", display: "block" }}>
              <i className="fas fa-check-circle"></i> Passwords match
            </small>
          )}
        </div>

        <button
          type="button"
          className="btn"
          onClick={addData}
          disabled={loading || success}
          style={{
            opacity: loading || success ? 0.7 : 1,
            cursor: loading || success ? "not-allowed" : "pointer",
            width: "100%",
            display: "flex",
            justifyContent: "center",
            alignItems: "center",
            gap: "8px"
          }}
        >
          {loading ? (
            <>
              <i className="fas fa-spinner fa-spin"></i>
              Updating Password...
            </>
          ) : success ? (
            <>
              <i className="fas fa-check"></i>
              Password Updated Successfully
            </>
          ) : (
            "Update Password"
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
            <span>Redirecting to login page...</span>
          </div>
        )}

        <div className="auth-footer" style={{ marginTop: "20px" }}>
          <p>
            Remember your password?{" "}
            <Link 
              to="/login" 
              style={{
                color: "var(--primary)",
                fontWeight: "600",
                textDecoration: "none"
              }}
            >
              Login here
            </Link>
          </p>
          <p style={{ marginTop: "8px", fontSize: "0.9rem" }}>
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
  </>)
}

export default New_Password