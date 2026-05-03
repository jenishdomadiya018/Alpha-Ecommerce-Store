import Footer from "./Footer"
import Top_bar from "./Top_bar"
import { Link, useNavigate } from "react-router-dom"
import { useEffect, useState } from "react"
import Header from "./Header";

const API = "http://127.0.0.1:8000/api"

function Cart() {
  const [cart, setCart] = useState([])
  const [subtotal, setSubtotal] = useState(0)
  const [total, setTotal] = useState(0)
  const [loading, setLoading] = useState(true)

  const navigate = useNavigate()
  const token = localStorage.getItem("auth_token")

  // ================= AUTH + FETCH =================
  useEffect(() => {
    if (!token) {
      alert("Please login first")
      navigate("/login")
      return
    }
    fetchCart()
  // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [token, navigate])

  // ================= CALCULATE TOTALS =================
  const calculateTotals = (cartItems) => {
    let sub = 0
    cartItems.forEach(item => {
      const price = Number(item.price) || 0
      sub += price * (item.quantity || 0)
    })
    setSubtotal(sub)
    setTotal(sub)
  }

  // ================= FETCH CART =================
  const fetchCart = async () => {
    try {
      const res = await fetch(`${API}/cart`, {
        headers: {
          Authorization: `Bearer ${token}`,
        },
      })

      if (res.status === 401) {
        alert("Session expired, login again")
        localStorage.removeItem("auth_token")
        navigate("/login")
        return
      }

      const data = await res.json()

      if (data.flag !== 1) {
        alert(data.message || "Failed to load cart")
        setCart([])
        return
      }

      const cartData = data.data || []
      setCart(cartData)
      calculateTotals(cartData)
      setLoading(false)

    } catch (err) {
      console.log(err)
      alert("Something went wrong")
      setLoading(false)
    }
  }

  const updateQuantity = async (cartId, qty) => {
    if (qty < 1) return


    const updatedCart = cart.map(item => {
      if (item.id === cartId) {
        return { ...item, quantity: qty }
      }
      return item
    })
    
    setCart(updatedCart)
    calculateTotals(updatedCart)

    try {
      await fetch(`${API}/cart/update`, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Authorization: `Bearer ${token}`,
        },
        body: JSON.stringify({
          cart_id: cartId,
          quantity: qty,
        }),
      })
    } catch (err) {
      console.log(err)
 
      fetchCart()
    }
  }

  const removeItem = async (cartId) => {
    if (!window.confirm("Remove item from cart?")) return

    const updatedCart = cart.filter(item => item.id !== cartId)
    setCart(updatedCart)
    calculateTotals(updatedCart)

    try {
      await fetch(`${API}/cart/remove`, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Authorization: `Bearer ${token}`,
        },
        body: JSON.stringify({ cart_id: cartId }),
      })
    } catch (err) {
      console.log(err)
      fetchCart()
    }
  }

  const getTotalItems = () =>
    cart.reduce((sum, item) => sum + item.quantity, 0)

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
          <h3 style={{ color: "#333", marginBottom: "10px" }}>Loading Your Cart...</h3>
          <p style={{ color: "#666" }}>Please wait while we fetch your cart items</p>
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

      {/* CART CONTENT */}
      <div className="container">
        <div className="cart-container">
          <h1 className="page-title">
            <i className="fas fa-shopping-cart" /> Shopping Cart
          </h1>

          {cart.length === 0 ? (
            <div className="cart-empty">
              <i className="fas fa-shopping-cart" />
              <h2>Your cart is empty</h2>
              <Link to="/products" className="btn">
                Start Shopping
              </Link>
            </div>
          ) : (
            <div className="cart-content">
              {/* ITEMS */}
              <div className="cart-items">
                {cart.map(item => {
                  const price = Number(item.price)

                  return (
                    <div className="cart-item" key={item.id}>
                      
                      <div className="cart-item-image">
                        <img
                          src={
                            item.product?.image ||
                            "https://images.unsplash.com/photo-1541140532154-b024d705b90a"
                          }
                          alt={item.product?.name || "Product"}
                          style={{ 
                            width: "100%",
                            height: "100%",
                            objectFit: "contain",
                            padding: "10px"
                          }}
                        />
                      </div>

                      {/* DETAILS */}
                      <div className="cart-item-details">
                        <h3>{item.product?.name}</h3>

                        <div className="cart-item-actions">
                          <div className="quantity-selector">
                            <button
                              className="quantity-btn"
                              onClick={() =>
                                updateQuantity(item.id, item.quantity - 1)
                              }
                              disabled={item.quantity <= 1}
                            >
                              -
                            </button>

                            <input
                              type="text"
                              className="quantity-input"
                              value={item.quantity}
                              readOnly
                            />

                            <button
                              className="quantity-btn"
                              onClick={() =>
                                updateQuantity(item.id, item.quantity + 1)
                              }
                            >
                              +
                            </button>
                          </div>

                          <button
                            className="remove-item"
                            onClick={() => removeItem(item.id)}
                          >
                            <i className="fas fa-trash-alt" />
                          </button>
                        </div>
                      </div>

                      {/* PRICE */}
                      <div className="cart-item-price">
                        <div className="item-price">
                          ₹{price.toFixed(2)}
                        </div>
                        <div className="item-total">
                          ₹{(price * item.quantity).toFixed(2)}
                        </div>
                      </div>
                    </div>
                  )
                })}
              </div>

              {/* SUMMARY */}
              <div className="cart-summary">
                <h2 className="summary-title">Order Summary</h2>

                <div className="summary-row">
                  <span>Subtotal ({getTotalItems()} items)</span>
                  <span>₹{subtotal.toFixed(2)}</span>
                </div>

                <div className="summary-row">
                  <span>Delivery Charges</span>
                  <span style={{ color: "#2ecc71", fontWeight: "500" }}>FREE</span>
                </div>

                <div className="summary-row summary-total">
                  <span>Total</span>
                  <span>₹{total.toFixed(2)}</span>
                </div>

                <Link to="/checkout" className="btn">
                  Proceed to Checkout
                </Link>

                <Link to="/products" className="btn btn-outline">
                  Continue Shopping
                </Link>

                <div style={{ 
                  marginTop: "15px", 
                  textAlign: "center", 
                  fontSize: "12px", 
                  color: "#666",
                  paddingTop: "15px",
                  borderTop: "1px solid #eee"
                }}>
                  <i className="fas fa-lock" style={{ marginRight: "5px", color: "#00b894" }}></i>
                  100% Secure Checkout • Your payment information is encrypted and secure
                </div>
              </div>
            </div>
          )}
        </div>
      </div>

      <Footer />
    </>
  )
}

export default Cart