import Footer from "./Footer";
import Top_bar from "./Top_bar";
import { Link, useLocation, useNavigate } from "react-router-dom";
import { useEffect, useState } from "react";

function Order_confirm() {
  const [order, setOrder] = useState(null);
  const [loading, setLoading] = useState(true);
  const location = useLocation();
  const navigate = useNavigate();

  const token = localStorage.getItem("auth_token");
  const orderId = location.state?.order_id;

  useEffect(() => {
    if (!orderId) {
      alert("Invalid order access");
      navigate("/home");
      return;
    }
    
    if (!token) {
      alert("Please login to view order details");
      navigate("/login");
      return;
    }
  }, [orderId, navigate, token]);

  // Fetch Order Details from two APIs
  useEffect(() => {
    if (!orderId || !token) return;

    const fetchOrder = async () => {
      try {
        setLoading(true);
        
        // First API: Get order details
        let orderData = null;
        let confirmationData = null;
        
        try {
          // API 1: Order details
          const orderRes = await fetch(`http://127.0.0.1:8000/api/orders/${orderId}`, {
            headers: {
              "Content-Type": "application/json",
              "Authorization": `Bearer ${token}`,
            },
          });

          console.log(`Order API Status: ${orderRes.status}`);

          if (!orderRes.ok) {
            throw new Error(`Order API error! status: ${orderRes.status}`);
          }

          orderData = await orderRes.json();
          console.log("Order API Response:", orderData);
        } catch (err) {
          console.error("Error fetching order:", err);
          throw new Error("Failed to fetch order details");
        }
        
        try {
          // API 2: Confirmation details (email and estimated delivery)
          const confirmationRes = await fetch(`http://127.0.0.1:8000/api/order-confirmation`, {
            headers: {
              "Content-Type": "application/json",
              "Authorization": `Bearer ${token}`,
            },
          });

          console.log(`Confirmation API Status: ${confirmationRes.status}`);

          if (!confirmationRes.ok) {
            console.log("Confirmation API failed, using default values");
          } else {
            confirmationData = await confirmationRes.json();
            console.log("Confirmation API Response:", confirmationData);
          }
        } catch (err) {
          console.error("Error fetching confirmation:", err);
  
        }

        
        let processedOrder = {};
        
        if (orderData.flag === 1) {
    
          const api = orderData.data;
          console.log("Processing order data with flag=1 format");
          
          let totalAmount = 0;
          let items = api.items || api.order_items || [];
          
          if (items.length > 0) {
            totalAmount = items.reduce((total, item) => {
              const price = parseFloat(item.price || item.unit_price || 0);
              const quantity = parseInt(item.quantity || 1);
              return total + (price * quantity);
            }, 0);
          } else if (api.total_amount) {
            totalAmount = parseFloat(api.total_amount);
          } else if (api.total) {
            totalAmount = parseFloat(api.total);
          }
          
          // Get email and estimated delivery from confirmation API
          let email = api.email || api.user_email || "customer@example.com";
          let estimatedDelivery = api.estimated_delivery || "October 30 - November 1, 2023";
          
          if (confirmationData && confirmationData.status === true && confirmationData.data) {
            if (confirmationData.data.email) {
              email = confirmationData.data.email;
            }
            if (confirmationData.data.estimated_delivery) {
              estimatedDelivery = confirmationData.data.estimated_delivery;
            }
          }
          
          processedOrder = {
            order_number: api.order_number || `ORD-${api.id}`,
            order_date: api.created_at ? new Date(api.created_at).toLocaleDateString() : new Date().toLocaleDateString(),
            order_status: api.order_status || api.status || "Processing",
            payment_method: api.payment_method || "Credit Card",
            payment_status: api.payment_status || "Paid",
            shipping_method: "Standard Shipping",
            tracking_number: `TRK-${orderId}`,
            estimated_delivery: estimatedDelivery,
            customer: {
              name: api.name || api.user_name || "Customer",
              email: email,
              phone: api.phone_number || api.phone || "(000) 000-0000",
              address: api.shipping_address || api.address || "123 Main Street, New York, NY 10001",
            },
            items: items,
            total_amount: totalAmount,
          };
        } else if (orderData.order) {
        
          const api = orderData.order;
          console.log("Processing order data with order format");
          
          let totalAmount = 0;
          let items = api.items || api.order_items || [];
          
          if (items.length > 0) {
            totalAmount = items.reduce((total, item) => {
              const price = parseFloat(item.price || item.unit_price || 0);
              const quantity = parseInt(item.quantity || 1);
              return total + (price * quantity);
            }, 0);
          } else if (api.total_amount) {
            totalAmount = parseFloat(api.total_amount);
          } else if (api.total) {
            totalAmount = parseFloat(api.total);
          }
          
          // Get email and estimated delivery from confirmation API
          let email = api.customer_email || api.email || "customer@example.com";
          let estimatedDelivery = api.estimated_delivery || "October 30 - November 1, 2023";
          
          if (confirmationData && confirmationData.status === true && confirmationData.data) {
            if (confirmationData.data.email) {
              email = confirmationData.data.email;
            }
            if (confirmationData.data.estimated_delivery) {
              estimatedDelivery = confirmationData.data.estimated_delivery;
            }
          }
          
          processedOrder = {
            order_number: api.order_number || `ORD-${api.id}`,
            order_date: api.created_at ? new Date(api.created_at).toLocaleDateString() : new Date().toLocaleDateString(),
            order_status: api.status || "Processing",
            payment_method: api.payment_method || "Credit Card",
            payment_status: api.payment_status || "Paid",
            shipping_method: "Standard Shipping",
            tracking_number: `TRK-${orderId}`,
            estimated_delivery: estimatedDelivery,
            customer: {
              name: api.customer_name || api.name || "Customer",
              email: email,
              phone: api.customer_phone || api.phone || "(000) 000-0000",
              address: api.shipping_address || api.address || "123 Main Street, New York, NY 10001",
            },
            items: items,
            total_amount: totalAmount,
          };
        } else {
          console.log("Processing direct order data format");
          
          let totalAmount = 0;
          let items = orderData.items || [];
          
          if (items.length > 0) {
            totalAmount = items.reduce((total, item) => {
              const price = parseFloat(item.price || item.unit_price || 0);
              const quantity = parseInt(item.quantity || 1);
              return total + (price * quantity);
            }, 0);
          } else if (orderData.total_amount) {
            totalAmount = parseFloat(orderData.total_amount);
          } else if (orderData.total) {
            totalAmount = parseFloat(orderData.total);
          }
          
          // Get email and estimated delivery from confirmation API
          let email = orderData.email || orderData.customer_email || "customer@example.com";
          let estimatedDelivery = orderData.estimated_delivery || "October 30 - November 1, 2023";
          
          if (confirmationData && confirmationData.status === true && confirmationData.data) {
            if (confirmationData.data.email) {
              email = confirmationData.data.email;
            }
            if (confirmationData.data.estimated_delivery) {
              estimatedDelivery = confirmationData.data.estimated_delivery;
            }
          }
          
          processedOrder = {
            order_number: orderData.order_number || `ORD-${orderData.id}`,
            order_date: orderData.created_at ? new Date(orderData.created_at).toLocaleDateString() : new Date().toLocaleDateString(),
            order_status: orderData.order_status || orderData.status || "Processing",
            payment_method: orderData.payment_method || "Credit Card",
            payment_status: orderData.payment_status || "Paid",
            shipping_method: "Standard Shipping",
            tracking_number: `TRK-${orderId}`,
            estimated_delivery: estimatedDelivery,
            customer: {
              name: orderData.name || orderData.customer_name || "Customer",
              email: email,
              phone: orderData.phone_number || orderData.phone || "(000) 000-0000",
              address: orderData.shipping_address || orderData.address || "123 Main Street, New York, NY 10001",
            },
            items: items,
            total_amount: totalAmount,
          };
        }

        console.log("Final Processed Order:", processedOrder);
        setOrder(processedOrder);
      } catch (err) {
        console.error("Fetch error:", err);
        alert("Something went wrong while fetching order. Please check console for details.");
      } finally {
        setLoading(false);
      }
    };

    fetchOrder();
  }, [orderId, token, navigate]);

  if (loading) {
    return (
      <>
        <Top_bar />
        <header>
          <div className="main-header">
            <div className="container">
              <div className="header-content">
                <Link to='/products' className="logo">
                  <div className="logo-icon">
                    <i className="fas fa-desktop" />
                  </div>
                  <div className="logo-text">
                    Alpha<span>Accessories</span>
                  </div>
                </Link>

                <div style={{fontSize: "1.2rem", fontWeight: 600, color: "var(--primary)"}}>
                  Order Confirmation
                </div>
                
                <Link to='/home' style={{ color: "var(--dark)", textDecoration: "none" }}>
                  <i className="fas fa-home" /> Back to Home
                </Link>
              </div>
            </div>
          </div>
        </header>
        <div className="container" style={{ textAlign: "center", marginTop: "50px", minHeight: "60vh" }}>
          <h3>Loading order details...</h3>
          <p>Please wait while we fetch your order information</p>
        </div>
        <Footer />
      </>
    );
  }

  if (!order) {
    return (
      <>
        <Top_bar />
        <header>
          <div className="main-header">
            <div className="container">
              <div className="header-content">
                <Link to='/products' className="logo">
                  <div className="logo-icon">
                    <i className="fas fa-desktop" />
                  </div>
                  <div className="logo-text">
                    Alpha<span>Accessories</span>
                  </div>
                </Link>

                <div style={{fontSize: "1.2rem", fontWeight: 600, color: "var(--primary)"}}>
                  Order Confirmation
                </div>
                
                <Link to='/home' style={{ color: "var(--dark)", textDecoration: "none" }}>
                  <i className="fas fa-home" /> Back to Home
                </Link>
              </div>
            </div>
          </div>
        </header>
        <div className="container" style={{ textAlign: "center", marginTop: "50px", minHeight: "60vh" }}>
          <h3>Unable to load order details</h3>
          <p>The order information could not be retrieved.</p>
          <div className="action-buttons" style={{ marginTop: "20px", justifyContent: "center" }}>
            <Link to="/order_history" className="btn">View Order History</Link>
            <Link to="/products" className="btn btn-outline">Continue Shopping</Link>
          </div>
        </div>
        <Footer />
      </>
    );
  }

  let displayTotal = order.total_amount || 0;
  
  if (typeof displayTotal !== 'number') {
    displayTotal = parseFloat(displayTotal) || 0;
  }
  
  if (displayTotal === 0 && order.items && order.items.length > 0) {
    displayTotal = order.items.reduce((total, item) => {
      const price = parseFloat(item.price || item.unit_price || 0);
      const quantity = parseInt(item.quantity || 1);
      return total + (price * quantity);
    }, 0);
  }

  return (
    <>
      <Top_bar />
      <header>
        <div className="main-header">
          <div className="container">
            <div className="header-content">
              <Link to='/products' className="logo">
                <div className="logo-icon">
                  <i className="fas fa-desktop" />
                </div>
                <div className="logo-text">
                  Alpha<span>Accessories</span>
                </div>
              </Link>

              <div style={{fontSize: "1.2rem", fontWeight: 600, color: "var(--primary)"}}>
                Order Confirmation
              </div>
              
              <Link to='/home' style={{ color: "var(--dark)", textDecoration: "none" }}>
                <i className="fas fa-home" /> Back to Home
              </Link>
            </div>
          </div>
        </div>
      </header>

      {/* Order Confirmation Content */}
      <div className="container">
        <div className="confirmation-container">
          <div className="confirmation-card">
            <div className="confirmation-icon">
              <i className="fas fa-check" />
            </div>
            <h1 className="confirmation-title">Thank You For Your Order!</h1>
            <p className="confirmation-subtitle">
              Your order has been successfully placed. We've sent a confirmation
              email with your order details and tracking information.
            </p>
            <div className="order-number" id="orderNumberDisplay">
              Order #{order.order_number}
            </div>
            <div className="confirmation-details">
              <div className="detail-card">
                <h3>
                  <i className="fas fa-info-circle" /> Order Details
                </h3>
                <p>
                  <strong>Order Date:</strong>{" "}
                  <span id="orderDate">{order.order_date}</span>
                </p>
                <p>
                  <strong>Order Status:</strong>{" "}
                  <span style={{ color: "var(--accent)", fontWeight: 600 }}>
                    {order.order_status}
                  </span>
                </p>
                <p>
                  <strong>Payment Method:</strong>{" "}
                  <span id="paymentMethod">{order.payment_method}</span>
                </p>
                <p>
                  <strong>Payment Status:</strong>{" "}
                  <span style={{ color: "var(--accent)", fontWeight: 600 }}>
                    {order.payment_status}
                  </span>
                </p>
              </div>
              <div className="detail-card">
                <h3>
                  <i className="fas fa-shipping-fast" /> Shipping Details
                </h3>
                <p>
                  <strong>Estimated Delivery:</strong>{" "}
                  <span id="estimatedDelivery">{order.estimated_delivery}</span>
                </p>
                <p>
                  <strong>Address:</strong>{" "}
                  <span id="address">{order.customer.address}</span>
                </p>
              </div>
              <div className="detail-card">
                <h3>
                  <i className="fas fa-user" /> Customer Details
                </h3>
                <p id="customerName">{order.customer.name}</p>
                <p id="customerEmail">{order.customer.email}</p>
                <p id="customerPhone">{order.customer.phone}</p> 
              </div>
            </div>
            <div className="order-items">
              <h3>Order Items</h3>
              <table className="items-table">
                <thead>
                  <tr>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Price</th>
                    <th>Total</th>
                  </tr>
                </thead>
                <tbody>
                  {order.items && order.items.length > 0 ? (
                    order.items.map((item, index) => {
                      const price = parseFloat(item.price || item.unit_price || 0);
                      const quantity = parseInt(item.quantity || 1);
                      const itemTotal = price * quantity;
                      
                      return (
                        <tr key={index}>
                          <td>{item.product_name || item.name || "Product"}</td>
                          <td>{quantity}</td>
                          <td>₹{price.toFixed(2)}</td>
                          <td>₹{itemTotal.toFixed(2)}</td>
                        </tr>
                      );
                    })
                  ) : (
                    <tr>
                      <td colSpan={4} style={{ textAlign: "center" }}>
                        No items found in this order
                      </td>
                    </tr>
                  )}
                  <tr className="total-row">
                    <td colSpan={3} style={{ textAlign: "right" }}>
                      Total:
                    </td>
                    <td>₹{displayTotal.toFixed(2)}</td>
                  </tr>
                </tbody>
              </table>
            </div>
            <div className="action-buttons">
              <Link to='/order_history' className="btn">View Order History</Link>
              <Link to='/products' className="btn btn-outline">Continue Shopping</Link>
            </div>
            <div className="whats-next">
              <h3>What happens next?</h3>
              <div className="next-steps">
                <div className="next-step">
                  <div className="step-number">1</div>
                  <div>
                    <div style={{ fontWeight: 600 }}>Order Processing</div>
                    <div style={{ fontSize: "0.9rem", color: "var(--gray)" }}>
                      We'll prepare your items for shipping within 24 hours.
                    </div>
                  </div>
                </div>
                <div className="next-step">
                  <div className="step-number">2</div>
                  <div>
                    <div style={{ fontWeight: 600 }}>Shipping</div>
                    <div style={{ fontSize: "0.9rem", color: "var(--gray)" }}>
                      Your order will be shipped and you'll receive tracking
                      details.
                    </div>
                  </div>
                </div>
                <div className="next-step">
                  <div className="step-number">3</div>
                  <div>
                    <div style={{ fontWeight: 600 }}>Delivery</div>
                    <div style={{ fontSize: "0.9rem", color: "var(--gray)" }}>
                      Your order will arrive at your doorstep within 3-5 business
                      days.
                    </div>
                  </div>
                </div>
                <div className="next-step">
                  <div className="step-number">4</div>
                  <div>
                    <div style={{ fontWeight: 600 }}>Feedback</div>
                    <div style={{ fontSize: "0.9rem", color: "var(--gray)" }}>
                      We'd love to hear about your experience after you receive your
                      order.
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <Footer/>
    </>
  );
}

export default Order_confirm;