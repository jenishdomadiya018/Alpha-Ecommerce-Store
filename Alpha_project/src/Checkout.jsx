import Footer from "./Footer";
import Top_bar from "./Top_bar";
import { Link, useNavigate } from "react-router-dom";
import { useState, useEffect } from "react";
import "./checkout.css";

function Checkout() {
  const [paymentMethod, setPaymentMethod] = useState("");
  const [termsAccepted, setTermsAccepted] = useState(false);
  const [name, setName] = useState("");
  const [phone, setPhone] = useState("");
  const [address, setAddress] = useState("");
  const [cartData, setCartData] = useState({ data: [] });
  const [loading, setLoading] = useState(false);
  const navigate = useNavigate();

  const token = localStorage.getItem("auth_token");

  // Fetch cart items
  useEffect(() => {
    if (!token) return;

    const fetchCartData = async () => {
      try {
        setLoading(true);
        const res = await fetch("http://127.0.0.1:8000/api/cart", {
          headers: {
            "Content-Type": "application/json",
            Authorization: `Bearer ${token}`,
          },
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
        setLoading(false);
      }
    };

    fetchCartData();
  }, [token]);

  const calculateSubtotal = () => {
    if (!cartData.data || cartData.data.length === 0) return 0;
    return cartData.data.reduce(
      (sum, item) => sum + Number(item.price) * Number(item.quantity),
      0
    );
  };

  const subtotal = calculateSubtotal();
  const shippingFee = cartData.shipping_fee || 0;
  const taxAmount = cartData.tax_amount || 0;
  const total = cartData.total_amount || (subtotal + shippingFee + taxAmount);

  // Format currency
  const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'INR'
    }).format(amount || 0);
  };

  const calculateTotalItems = () => {
    if (!cartData.data || cartData.data.length === 0) return 0;
    return cartData.data.reduce((total, item) => total + item.quantity, 0);
  };

  const handleProceed = async () => {
    if (!paymentMethod) return alert("Please select a payment method");
    if (!termsAccepted) return alert("Please accept Terms & Conditions");
    if (!name || !phone || !address) return alert("Please fill all shipping fields");
    if (!cartData.data || cartData.data.length === 0) return alert("Your cart is empty");
    if (!token) return alert("Please login first");

    const payload = {
      name,
      phone_number: phone,
      address,
      payment_method: paymentMethod === "online" ? "card" : "cod",
      subtotal: subtotal,
      shipping_fee: shippingFee,
      tax_amount: taxAmount,
      total_amount: total,
      items: cartData.data.map(item => ({
        product_id: item.product_id,
        quantity: item.quantity,
        price: item.price,
      })),
    };

    try {
      const res = await fetch("http://127.0.0.1:8000/api/order/place", {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Authorization: `Bearer ${token}`,
        },
        body: JSON.stringify(payload),
      });

      const data = await res.json();

      if (data.flag !== 1) {
        alert(data.message || "Order failed");
        return;
      }

      if (data.payment_method === "card") {
        navigate("/payment", {
          state: {
            order_id: data.order_id,
            amount: data.total_amount,
          },
        });
      } else {
        navigate("/order_confirm", {
          state: {
            order_id: data.order_id,
          },
        });
      }

    } catch (err) {
      console.error(err);
      alert("Something went wrong");
    }
  };

  return (
    <>
      <Top_bar />

      {/* Header */}
      <header>
        <div className="main-header">
          <div className="container">
            <div className="header-content">
              <Link to="/home" className="logo">
                <div className="logo-icon"><i className="fas fa-desktop" /></div>
                <div className="logo-text">Alpha<span>Accessories</span></div>
              </Link>

              <div style={{ fontSize: "1.2rem", fontWeight: 600, color: "var(--primary)" }}>
                Checkout
              </div>

              <Link to="/cart" style={{ color: "var(--dark)", textDecoration: "none" }}>
                <i className="fas fa-arrow-left" /> Back to Cart
              </Link>
            </div>
          </div>
        </div>
      </header>

      {/* Checkout */}
      <div className="checkout-page">
        <div className="container">
          <div className="checkout-container">

            <div className="checkout-steps">
              <div className="step completed">
                <div className="step-circle"><i className="fas fa-check" /><span>1</span></div>
                <div className="step-label">Cart</div>
              </div>
              <div className="step active">
                <div className="step-circle"><span>2</span></div>
                <div className="step-label">Checkout</div>
              </div>
              <div className="step">
                <div className="step-circle"><span>3</span></div>
                <div className="step-label">Payment</div>
              </div>
              <div className="step">
                <div className="step-circle"><span>4</span></div>
                <div className="step-label">Confirmation</div>
              </div>
            </div>

            <div className="checkout-content">

              <div className="checkout-form-container">
                <h2 className="section-title">Shipping Information</h2>

                <div className="form-section">
                  <div className="form-group">
                    <label>Your Name</label>
                    <input value={name} onChange={e => setName(e.target.value)} />
                  </div>

                  <div className="form-group">
                    <label>Phone Number</label>
                    <input value={phone} onChange={e => setPhone(e.target.value)} />
                  </div>

                  <div className="form-group">
                    <label>Address</label>
                    <input value={address} onChange={e => setAddress(e.target.value)} />
                  </div>
                </div>

                {/* Payment Method */}
                <h2 className="section-title">Payment Method</h2>
                <div className="form-section">
                  <div className="payment-methods">
                    <div
                      className={`payment-method-btn ${paymentMethod === "online" ? "selected" : ""}`}
                      onClick={() => setPaymentMethod("online")}
                    >
                      <div className="payment-icon"><i className="fas fa-credit-card" /></div>
                      <div>Online Payment</div>
                    </div>

                    <div
                      className={`payment-method-btn ${paymentMethod === "cod" ? "selected" : ""}`}
                      onClick={() => setPaymentMethod("cod")}
                    >
                      <div className="payment-icon"><i className="fas fa-money-bill-wave" /></div>
                      <div>Cash on Delivery</div>
                    </div>
                  </div>
                </div>

                {/* Terms */}
                <div className="checkbox-group">
                  <input type="checkbox" onChange={e => setTermsAccepted(e.target.checked)} />
                  <label>I agree to the Terms & Conditions</label>
                </div>

                <button className="btn" onClick={handleProceed}>Proceed</button>
              </div>

              {/* Order Summary */}
              <div className="order-summary">
                <h2 className="section-title">Order Summary</h2>
                
                {loading ? (
                  <div style={{ textAlign: "center", padding: "20px" }}>
                    <div className="spinner"></div>
                    <p>Loading cart items...</p>
                  </div>
                ) : cartData.data && cartData.data.length > 0 ? (
                  <>
                    {/* Cart Items List */}
                    <div className="cart-items-list-mini">
                      {cartData.data.map((item, index) => (
                        <div className="cart-item-mini" key={index}>
                          <div className="cart-item-info">
                            <div className="cart-item-name">{item.product?.name || "Product"}</div>
                            {item.product_variant && (
                              <div className="cart-item-variant">{item.product_variant}</div>
                            )}
                            <div className="cart-item-price-qty">
                              {formatCurrency(item.price)} × {item.quantity}
                            </div>
                          </div>
                          <div className="cart-item-total">
                            {formatCurrency(item.price * item.quantity)}
                          </div>
                        </div>
                      ))}
                    </div>
                    
                    {/* Order Totals */}
                    <div className="order-totals">
                      <div className="summary-row">
                        <span>Subtotal ({calculateTotalItems()} items)</span>
                        <span>{formatCurrency(subtotal)}</span>
                      </div>
                      
                      {shippingFee > 0 && (
                        <div className="summary-row">
                          <span>Shipping Fee</span>
                          <span>{formatCurrency(shippingFee)}</span>
                        </div>
                      )}
                      
                      {taxAmount > 0 && (
                        <div className="summary-row">
                          <span>Tax</span>
                          <span>{formatCurrency(taxAmount)}</span>
                        </div>
                      )}
                      
                      <div className="summary-row total-row">
                        <span>Total</span>
                        <span>{formatCurrency(total)}</span>
                      </div>
                    </div>
                    
                    <Link to="/cart" className="btn btn-outline" style={{ marginTop: "15px", width: "100%" }}>
                      <i className="fas fa-edit" style={{ marginRight: "8px" }} /> Edit Cart
                    </Link>
                  </>
                ) : (
                  <div style={{ textAlign: "center", padding: "20px", color: "var(--gray)" }}>
                    <i className="fas fa-shopping-cart" style={{ fontSize: "2rem", marginBottom: "10px" }} />
                    <p>Your cart is empty</p>
                    <Link to="/products" className="btn btn-outline" style={{ marginTop: "15px" }}>
                      <i className="fas fa-shopping-bag" style={{ marginRight: "8px" }} /> Shop Now
                    </Link>
                  </div>
                )}
              </div>

            </div>
          </div>
        </div>
      </div>

      <Footer />
      
      {/* Inline CSS */}
      <style>{`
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
        
        /* Mini cart items list */
        .cart-items-list-mini {
          max-height: 250px;
          overflow-y: auto;
          margin-bottom: 15px;
          border: 1px solid #eee;
          border-radius: 6px;
          padding: 10px;
        }
        
        .cart-item-mini {
          display: flex;
          justify-content: space-between;
          align-items: flex-start;
          padding: 10px 0;
          border-bottom: 1px solid #f5f5f5;
        }
        
        .cart-item-mini:last-child {
          border-bottom: none;
        }
        
        .cart-item-info {
          flex: 1;
        }
        
        .cart-item-name {
          font-weight: 500;
          margin-bottom: 3px;
          color: var(--dark);
        }
        
        .cart-item-variant {
          font-size: 0.85rem;
          color: var(--gray);
          margin-bottom: 5px;
        }
        
        .cart-item-price-qty {
          font-size: 0.9rem;
          color: var(--gray);
        }
        
        .cart-item-total {
          font-weight: 600;
          color: var(--primary);
          min-width: 80px;
          text-align: right;
        }
        
        /* Order totals */
        .order-totals {
          margin: 20px 0;
        }
        
        .summary-row {
          display: flex;
          justify-content: space-between;
          margin-bottom: 10px;
          padding: 8px 0;
        }
        
        .total-row {
          font-weight: 700;
          font-size: 1.1rem;
          color: var(--dark);
          border-top: 2px solid #eee;
          padding-top: 15px;
          margin-top: 10px;
        }
        
        /* Scrollbar styling */
        .cart-items-list-mini::-webkit-scrollbar {
          width: 6px;
        }
        
        .cart-items-list-mini::-webkit-scrollbar-track {
          background: #f1f1f1;
          border-radius: 10px;
        }
        
        .cart-items-list-mini::-webkit-scrollbar-thumb {
          background: #c1c1c1;
          border-radius: 10px;
        }
        
        .cart-items-list-mini::-webkit-scrollbar-thumb:hover {
          background: #a8a8a8;
        }
      `}</style>
    </>
  );
}

export default Checkout;