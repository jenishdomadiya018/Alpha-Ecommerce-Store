import { Link, useNavigate } from "react-router-dom"
import Footer from "./Footer"
import axios from 'axios'
import React, { useRef, useState } from 'react'

function OTP_verify(){
  const navigate = useNavigate()
  
  const [otp, setOTP] = useState(["", "", "", "", "", ""])
  const [error, setError] = useState("")
  const [success, setSuccess] = useState("")
  const [loading, setLoading] = useState(false)
  const inputRefs = useRef([])

  const handleChange = (value, index) => {
    if (!/^\d?$/.test(value)) return

    const newOtp = [...otp]
    newOtp[index] = value
    setOTP(newOtp)
    setError("") 

    if (value && index < 5) {
      inputRefs.current[index + 1].focus()
    }
  }

  const handleKeyDown = (e, index) => {
    if (e.key === "Backspace" && !otp[index] && index > 0) {
      inputRefs.current[index - 1].focus()
    }
  }

  const addOTP = ()=>{
    const finalOtp = otp.join("")

    if (finalOtp.length !== 6) {
      setError("Please enter 6 digit OTP")
      return
    }

    setError("")
    setSuccess("")
    setLoading(true)

    const myformData = new FormData()
    myformData.append('otp', finalOtp)

    axios.post(
      'http://127.0.0.1:8000/api/users/forgot-password/verify-otp',
      myformData
    )
    .then(res=>{
      if(res.data.flag == '1'){
        setSuccess(res.data.message)
        
        setTimeout(() => {
          navigate('/new_pass')
        }, 2000)
      } else {
        setError(res.data.message)
        
        setOTP(["", "", "", "", "", ""])
        inputRefs.current[0]?.focus()
      }
    })
    .catch(err=>{
      console.log(err)
      setError("Invalid or expired OTP.")
    })
    .finally(()=>{
      setLoading(false)
    })
  }

  const handleFormSubmit = (e) => {
    if (e.key === "Enter") {
      addOTP()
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
        <h1>Verify OTP</h1>
        <p>Enter the 6-digit code sent to your email</p>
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
        <div className="otp-box">
          {otp.map((digit, index) => (
            <input
              key={index}
              type="text"
              maxLength={1}
              value={digit}
              ref={(el) => inputRefs.current[index] = el}
              onChange={(e) => handleChange(e.target.value, index)}
              onKeyDown={(e) => handleKeyDown(e, index)}
              disabled={loading || success}
              style={{
                opacity: loading || success ? 0.7 : 1,
                cursor: loading || success ? "not-allowed" : "text",
                textAlign: "center",
                fontSize: "1.2rem",
                fontWeight: "600"
              }}
            />
          ))}
        </div>

        <input
          type="button"
          className="btn"
          value={loading ? "Verifying..." : success ? "OTP Verified ✓" : "Verify OTP"}
          onClick={addOTP}
          disabled={loading || success}
          style={{
            opacity: loading || success ? 0.7 : 1,
            cursor: loading || success ? "not-allowed" : "pointer",
            marginTop: "10px"
          }}
        />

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
            <span>Redirecting to password reset...</span>
          </div>
        )}

        <div className="auth-footer">
          <p>
            Didn't receive OTP?{" "}
            <Link 
              to='/forgot_password' 
              style={{
                color: "var(--primary)",
                fontWeight: "600",
                textDecoration: "none"
              }}
            >
              Resend OTP
            </Link>
          </p>
          <p style={{ marginTop: "8px", fontSize: "0.9rem" }}>
            <Link 
              to='/forgot_password' 
              style={{
                color: "#666",
                textDecoration: "none",
                display: "inline-flex",
                alignItems: "center",
                gap: "5px"
              }}
            >
              <i className="fas fa-arrow-left"></i>
              Back to email entry
            </Link>
          </p>
        </div>
      </form>
    </div>
  </div>

  <Footer/>
  </>)
}

export default OTP_verify