import Footer from "./Footer";
import Top_bar from "./Top_bar";
import { Link, useNavigate, useLocation } from "react-router-dom";
import { useState, useEffect } from "react";

function Payment() {
  const navigate = useNavigate();
  const location = useLocation();

  // ✅ Directly get order_id and amount from location.state
  const orderId = location.state?.order_id;

  const token = localStorage.getItem("auth_token");

  const [cardNumber, setCardNumber] = useState("");
  const [expiryDate, setExpiryDate] = useState("");
  const [cvv, setCvv] = useState("");
  const [nameOnCard, setNameOnCard] = useState("");
  const [loading, setLoading] = useState(false);
  const [cartData, setCartData] = useState(null);
  const [loadingCart, setLoadingCart] = useState(true);

  // ✅ Fetch cart data for order summary
  useEffect(() => {
    const fetchCartData = async () => {
      if (!token) return;

      try {
        setLoadingCart(true);
        const res = await fetch("http://127.0.0.1:8000/api/cart", {
          headers: {
            "Authorization": `Bearer ${token}`
          }
        });

        if (res.ok) {
          const data = await res.json();
          setCartData(data);
        } else {
          console.error("Failed to fetch cart data");
        }
      } catch (err) {
        console.error(err);
      } finally {
        setLoadingCart(false);
      }
    };

    fetchCartData();
  }, [token]);

  // ✅ API call
  const handlePayment = async (e) => {
    e.preventDefault();

    if (!orderId) {
      alert("Order ID missing");
      return;
    }

    // expiry date MM/YY
    const [monthStr, yearStr] = expiryDate.split("/");
    if (!monthStr || !yearStr) {
      alert("Invalid expiry date");
      return;
    }
    const month = parseInt(monthStr);
    const year = 2000 + parseInt(yearStr);

    const payload = {
      order_id: orderId,
      card_number: cardNumber.replace(/\s/g, ""),
      expiry_month: month,
      expiry_year: year,
      cvv: cvv,
      name_on_card: nameOnCard
    };

    try {
      setLoading(true);
      const res = await fetch("http://127.0.0.1:8000/api/payment/process", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          "Authorization": `Bearer ${token}`
        },
        body: JSON.stringify(payload)
      });

      const data = await res.json();

      if (data.flag === 1) {
        alert(data.message);
        navigate("/order_confirm", {
          state: {
            order_id: orderId,
            transaction_id: data.transaction_id
          }
        });
      } else {
        alert(data.message || "Payment failed");
      }
    } catch (err) {
      console.error(err);
      alert("Payment failed");
    } finally {
      setLoading(false);
    }
  };

  // Format currency
  const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'INR'
    }).format(amount || 0);
  };

  //  Calculate total items in cart
  const calculateTotalItems = () => {
    if (!cartData || !cartData.data) return 0;
    return cartData.data.reduce((total, item) => total + item.quantity, 0);
  };

  //  Calculate subtotal
  const calculateSubtotal = () => {
    if (!cartData || !cartData.data) return 0;
    return cartData.data.reduce((total, item) => {
      const price = item.product?.price || 0;
      return total + (price * item.quantity);
    }, 0);
  };

  return (
    <>
      <Top_bar />

      {/* Main Header */}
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
              <div style={{ fontSize: "1.2rem", fontWeight: 600, color: "var(--primary)" }}>
                Payment
              </div>
              <Link to='/checkout' style={{ color: "var(--dark)", textDecoration: "none" }}>
                <i className="fas fa-arrow-left" /> Back to Checkout
              </Link>
            </div>
          </div>
        </div>
      </header>

      {/* Payment Content */}
      <div className="container">
        <div className="payment-container">
   
          <div className="payment-steps">
            <div className="step completed"><div className="step-circle"><i className="fas fa-check" /><span>1</span></div><div className="step-label">Cart</div></div>
            <div className="step completed"><div className="step-circle"><i className="fas fa-check" /><span>2</span></div><div className="step-label">Checkout</div></div>
            <div className="step active"><div className="step-circle"><span>3</span></div><div className="step-label">Payment</div></div>
            <div className="step"><div className="step-circle"><span>4</span></div><div className="step-label">Confirmation</div></div>
          </div>

          <div className="payment-content">
           
            <div className="payment-form-container">
              <h2 className="section-title">Payment Details</h2>

              <form id="paymentForm" onSubmit={handlePayment}>
                <div className="form-section">
                  <div className="card-icons">
                    <div className="card-icon active"><i className="fab fa-cc-amex" /></div>
                    <div className="card-icon"><i className="fab fa-cc-discover" /></div>
                  </div>
                  <div className="form-group">
                    <label htmlFor="cardNumber">Card Number</label>
                    <input type="text" id="cardNumber" placeholder="1234 5678 9012 3456" required value={cardNumber} onChange={e => setCardNumber(e.target.value)} />
                  </div>
                  <div className="form-row">
                    <div className="form-group">
                      <label htmlFor="expiryDate">Expiry Date</label>
                      <input type="text" id="expiryDate" placeholder="MM/YY" required value={expiryDate} onChange={e => setExpiryDate(e.target.value)} />
                    </div>
                    <div className="form-group">
                      <label htmlFor="cvv">CVV</label>
                      <input type="text" id="cvv" placeholder="123" required value={cvv} onChange={e => setCvv(e.target.value)} />
                    </div>
                  </div>
                  <div className="form-group">
                    <label htmlFor="cardName">Name on Card</label>
                    <input type="text" id="cardName" required value={nameOnCard} onChange={e => setNameOnCard(e.target.value)} />
                  </div>
                </div>

                
                <div className="fake-payment-note">
                  <div className="note-icon"><i className="fas fa-info-circle" /></div>
                  <div>
                    <div style={{ fontWeight: 600, color: "var(--secondary)" }}>Demo Payment System</div>
                    <div style={{ fontSize: "0.85rem", color: "var(--gray)" }}>
                      This is a fake payment system for demonstration purposes only. No real money will be charged.
                      You can use any test card details (e.g., 4242 4242 4242 4242, 12/34, 123).
                    </div>
                  </div>
                </div>

                <div className="security-info">
                  <div className="security-icon"><i className="fas fa-shield-alt" /></div>
                  <div><div style={{ fontWeight: 600 }}>Secure Payment</div>
                    <div style={{ fontSize: "0.9rem", color: "var(--gray)" }}>Your payment information is encrypted and secure.</div>
                  </div>
                </div>

                <button type="submit" className="btn">{loading ? "Processing..." : "Complete Payment"}</button>
              </form>
            </div>

            {/* Order Summary */}
            <div className="payment-summary">
              {loadingCart ? (
                <div className="summary-loading">
                  <div className="spinner"></div>
                  <p>Loading order summary...</p>
                </div>
              ) : cartData && cartData.data && cartData.data.length > 0 ? (
                <>
                  <h2 className="section-title">Order Summary</h2>
                  
                  {/* Cart Items List */}
                  <div className="cart-items-list">
                    <div className="cart-items-header">
                      <span>Product</span>
                      <span>Qty</span>
                      <span>Price</span>
                    </div>
                    {cartData.data.map((item, index) => (
                      <div key={index} className="cart-item-row">
                        <div className="cart-item-name">
                          {item.product?.name || "Product"} 
                          {item.product_variant && (
                            <span className="variant-text"> ({item.product_variant})</span>
                          )}
                        </div>
                        <div className="cart-item-qty">{item.quantity}</div>
                        <div className="cart-item-price">
                          {formatCurrency(item.product?.price || 0)}
                        </div>
                      </div>
                    ))}
                  </div>
                  
                  {/* Summary Totals */}
                  <div className="summary-totals">
                    <div className="summary-row">
                      <span>Subtotal ({calculateTotalItems()} items)</span>
                      <span>{formatCurrency(calculateSubtotal())}</span>
                    </div>
                    {cartData.shipping_fee > 0 && (
                      <div className="summary-row">
                        <span>Shipping Fee</span>
                        <span>{formatCurrency(cartData.shipping_fee)}</span>
                      </div>
                    )}
                    {cartData.tax_amount > 0 && (
                      <div className="summary-row">
                        <span>Tax</span>
                        <span>{formatCurrency(cartData.tax_amount)}</span>
                      </div>
                    )}
                    <div className="summary-row summary-total">
                      <span>Total</span>
                      <span>{formatCurrency(cartData.total_amount || calculateSubtotal())}</span>
                    </div>
                  </div>
                  
                
                 
                  
                  <Link to='/checkout' className="btn btn-outline" style={{ marginTop: "15px", width: "100%" }}>
                    <i className="fas fa-edit" style={{ marginRight: "8px" }} /> Edit Order
                  </Link>
                </>
              ) : (
                <div className="empty-cart-message">
                  <i className="fas fa-shopping-cart" style={{ fontSize: "2rem", marginBottom: "10px", color: "var(--gray)" }} />
                  <p>Your cart is empty</p>
                  <Link to='/products' className="btn btn-outline" style={{ marginTop: "15px" }}>
                    <i className="fas fa-shopping-bag" style={{ marginRight: "8px" }} /> Shop Now
                  </Link>
                </div>
              )}
            </div>
          </div>
        </div>
      </div>

      <Footer/>
      
      {/* Inline CSS */}
      <style>{`
        /* Fake Payment Note Styling */
        .fake-payment-note {
          background-color: #fff8e1;
          border-left: 4px solid #ffb300;
          padding: 12px 15px;
          margin: 20px 0;
          border-radius: 4px;
          display: flex;
          align-items: flex-start;
          gap: 12px;
        }
        
        .fake-payment-note .note-icon {
          color: #ffb300;
          font-size: 1.2rem;
          margin-top: 2px;
        }
        
        /* Spinner for loading */
        .spinner {
          width: 40px;
          height: 40px;
          border: 3px solid #f3f3f3;
          border-top: 3px solid #007bff;
          border-radius: 50%;
          animation: spin 1s linear infinite;
          margin: 0 auto 15px;
        }
        
        @keyframes spin {
          0% { transform: rotate(0deg); }
          100% { transform: rotate(360deg); }
        }
        
        /* Summary loading */
        .summary-loading {
          text-align: center;
          padding: 30px 20px;
        }
        
        .summary-loading p {
          color: var(--gray);
          margin-top: 10px;
        }
        
        /* Cart items list */
        .cart-items-list {
          margin-bottom: 20px;
          max-height: 200px;
          overflow-y: auto;
          border: 1px solid #eee;
          border-radius: 6px;
          padding: 10px;
        }
        
        .cart-items-header {
          display: grid;
          grid-template-columns: 2fr 1fr 1fr;
          padding: 10px 0;
          border-bottom: 1px solid #eee;
          font-weight: 600;
          color: var(--dark);
          margin-bottom: 10px;
        }
        
        .cart-item-row {
          display: grid;
          grid-template-columns: 2fr 1fr 1fr;
          padding: 8px 0;
          border-bottom: 1px solid #f5f5f5;
          font-size: 0.9rem;
        }
        
        .cart-item-row:last-child {
          border-bottom: none;
        }
        
        .cart-item-name {
          overflow: hidden;
          text-overflow: ellipsis;
          white-space: nowrap;
        }
        
        .variant-text {
          color: var(--gray);
          font-size: 0.85rem;
          font-style: italic;
        }
        
        .cart-item-qty, .cart-item-price {
          text-align: center;
        }
        
        .cart-item-price {
          color: var(--primary);
          font-weight: 500;
        }
        
        /* Summary totals */
        .summary-totals {
          margin: 20px 0;
          padding-top: 15px;
          border-top: 1px solid #eee;
        }
        
        .summary-row {
          display: flex;
          justify-content: space-between;
          margin-bottom: 10px;
          padding: 5px 0;
        }
        
        .summary-total {
          font-weight: 700;
          font-size: 1.1rem;
          color: var(--dark);
          border-top: 2px solid #eee;
          padding-top: 10px;
          margin-top: 10px;
        }
        
        /* Order ID display */
        .order-id-display {
          background-color: #f8f9fa;
          padding: 10px 15px;
          border-radius: 6px;
          margin: 15px 0;
          font-size: 0.9rem;
          display: flex;
          align-items: center;
        }
        
        .order-id-value {
          font-weight: 600;
          color: var(--primary);
          margin-left: 5px;
        }
        
        /* Empty cart message */
        .empty-cart-message {
          text-align: center;
          padding: 30px 20px;
          color: var(--gray);
        }
        
        .empty-cart-message p {
          margin-bottom: 15px;
        }
      `}</style>
    </>
  )
}

export default Payment;