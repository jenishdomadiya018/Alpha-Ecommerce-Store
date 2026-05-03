import Footer from "./Footer"
import Header from "./Header"
import { Link } from "react-router-dom"
import { useState, useEffect } from "react"

function Order_history(){
  const [orders, setOrders] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState(null);
  const [pagination, setPagination] = useState({
    current_page: 1,
    per_page: 10,
    total: 0,
    last_page: 1
  });
  
  const [isModalOpen, setIsModalOpen] = useState(false);
  const [orderDetails, setOrderDetails] = useState(null);
  const [loadingDetails, setLoadingDetails] = useState(false);

  useEffect(() => {
    fetchOrders(1);
  }, []);

  const fetchOrders = async (page = 1) => {
    try {
      setLoading(true);
      
      const token = localStorage.getItem('auth_token');
      
      if (!token) {
        throw new Error("Please login to view your orders");
      }
      
      const response = await fetch(`http://127.0.0.1:8000/api/order-history?page=${page}`, {
        headers: {
          'Authorization': `Bearer ${token}`,
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        }
      });
      
      if (!response.ok) {
        if (response.status === 401) {
          throw new Error("Session expired. Please login again.");
        }
        throw new Error(`HTTP error! status: ${response.status}`);
      }
      
      const data = await response.json();
      
      if (data.flag === 1 && data.data) {
        setOrders(data.data);
        if (data.pagination) {
          setPagination(data.pagination);
        } else {
          setPagination({
            current_page: 1,
            per_page: 10,
            total: data.data.length,
            last_page: 1
          });
        }
      } else {
        setOrders([]);
      }
      setError(null);
    } catch (error) {
      console.error("Error fetching orders:", error);
      setError(error.message || "Failed to load orders. Please try again later.");
    } finally {
      setLoading(false);
    }
  };

  const fetchOrderDetails = async (orderId) => {
    try {
      setLoadingDetails(true);
      setError(null);
      const token = localStorage.getItem('auth_token');
      
      const response = await fetch(`http://127.0.0.1:8000/api/orders/${orderId}`, {
        headers: {
          'Authorization': `Bearer ${token}`,
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        }
      });
      
      if (!response.ok) {
        if (response.status === 404) {
          throw new Error("Order not found.");
        }
        throw new Error(`Failed to fetch order details: ${response.status}`);
      }
      
      const data = await response.json();
      
      if (data.flag === 1) {
        setOrderDetails(data.data);
      } else {
        throw new Error(data.message || "Failed to load order details");
      }
    } catch (error) {
      console.error("Error fetching order details:", error);
      setError(error.message);
    } finally {
      setLoadingDetails(false);
    }
  };

  const openOrderModal = async (order) => {
    setIsModalOpen(true);
    await fetchOrderDetails(order.id);
  };

  const closeOrderModal = () => {
    setIsModalOpen(false);
    setOrderDetails(null);
    setError(null);
  };

  const getStatusBadgeStyle = (status) => {
    if (!status) return { background: "#e2e3e5", color: "#383d41" };
    
    const statusLower = status.toLowerCase();
    
    switch(statusLower) {
      case 'delivered':
      case 'completed':
        return {
          background: "#d4edda",
          color: "#155724"
        };
      case 'confirmed':
      case 'payment_pending':
        return {
          background: "#8ac0f6",
          color: "#004085"
        };
      case 'processing':
        return {
          background: "#fff3cd",
          color: "#856404"
        };
      case 'shipped':
        return {
          background: "#d1ecf1",
          color: "#0c5460"
        };
      case 'pending':
        return {
          background: "#e2e3e5",
          color: "#383d41"
        };
      default:
        return {
          background: "#e2e3e5",
          color: "#383d41"
        };
    }
  };

  const getPaymentStatusBadgeStyle = (status) => {
    if (!status) return { background: "#e2e3e5", color: "#383d41" };
    
    const statusLower = status.toLowerCase();
    
    switch(statusLower) {
      case 'paid':
      case 'completed':
        return {
          background: "#d4edda",
          color: "#155724"
        };
      case 'pending':
        return {
          background: "#fff3cd",
          color: "#856404"
        };
      case 'failed':
        return {
          background: "#f8d7da",
          color: "#721c24"
        };
      case 'refunded':
        return {
          background: "#d1ecf1",
          color: "#0c5460"
        };
      default:
        return {
          background: "#e2e3e5",
          color: "#383d41"
        };
    }
  };

  const formatDate = (dateString) => {
    if (!dateString) return 'N/A';
    
    try {
      const date = new Date(dateString);
      return date.toLocaleDateString('en-IN', {
        day: '2-digit',
        month: 'short',
        year: 'numeric'
      }) + ' ' + date.toLocaleTimeString('en-IN', {
        hour: '2-digit',
        minute: '2-digit'
      });
    } catch {
      return dateString;
    }
  };

  const renderProductDisplay = (products) => {
    if (!products || !Array.isArray(products) || products.length === 0) {
      return (
        <div style={{ display: "flex", alignItems: "center", gap: "10px" }}>
          <div style={{ 
            width: "50px", 
            height: "50px", 
            background: "#f5f5f5",
            borderRadius: "4px",
            display: "flex",
            alignItems: "center",
            justifyContent: "center"
          }}>
            <i className="fas fa-box" style={{ color: "#999" }}></i>
          </div>
          <div>
            <div style={{ fontWeight: "500", color: "#333" }}>No product details</div>
            <div style={{ fontSize: "12px", color: "#666" }}>Qty: 0</div>
          </div>
        </div>
      );
    }
    
    if (products.length === 1) {
      const product = products[0];
      return (
        <div style={{ display: "flex", alignItems: "center", gap: "10px" }}>
          <img 
            src={product.image || "https://via.placeholder.com/50"}
            alt={product.name}
            style={{
              width: "50px",
              height: "50px",
              objectFit: "contain", 
              borderRadius: "4px",
              padding: "5px",
              backgroundColor: "#f5f5f5"
            }}
            onError={(e) => {
              e.target.onerror = null;
              e.target.style.display = "none";
              e.target.parentElement.innerHTML = '<div style="width:50px;height:50px;background:#f5f5f5;border-radius:4px;display:flex;align-items:center;justify-content:center"><i className="fas fa-box" style="color:#999;font-size:20px"></i></div>';
            }}
          />
          <div>
            <div style={{ fontWeight: "500", color: "#333", fontSize: "14px" }}>{product.name}</div>
            <div style={{ fontSize: "12px", color: "#666" }}>Qty: {product.qty || 1}</div>
            <div style={{ fontSize: "12px", color: "#888" }}>₹{product.price || "0.00"}</div>
          </div>
        </div>
      );
    } else {
      return (
        <div style={{ display: "flex", flexDirection: "column", gap: "10px" }}>
          {products.slice(0, 2).map((product, index) => (
            <div key={index} style={{ display: "flex", alignItems: "center", gap: "10px" }}>
              <img 
                src={product.image || "https://via.placeholder.com/50"}
                alt={product.name}
                style={{
                  width: "50px",
                  height: "50px",
                  objectFit: "contain",
                  borderRadius: "4px",
                  padding: "5px", 
                  backgroundColor: "#f5f5f5"
                }}
                onError={(e) => {
                  e.target.onerror = null;
                  e.target.style.display = "none";
                  e.target.parentElement.innerHTML = '<div style="width:50px;height:50px;background:#f5f5f5;border-radius:4px;display:flex;align-items:center;justify-content:center"><i className="fas fa-box" style="color:#999;font-size:20px"></i></div>';
                }}
              />
              <div>
                <div style={{ fontWeight: "500", color: "#333", fontSize: "14px" }}>{product.name}</div>
                <div style={{ fontSize: "12px", color: "#666" }}>Qty: {product.qty || 1}</div>
              </div>
            </div>
          ))}
          {products.length > 2 && (
            <div style={{ fontSize: "12px", color: "#666", marginLeft: "60px" }}>
              and {products.length - 2} more
            </div>
          )}
        </div>
      );
    }
  };

  const renderActions = (order) => {
    const statusLower = order.status?.toLowerCase();
    
    const viewButton = (
      <button 
        onClick={() => openOrderModal(order)}
        style={{
          padding: "6px 12px",
          fontSize: "12px",
          background: "#f8f9fa",
          border: "1px solid #ddd",
          borderRadius: "4px",
          textDecoration: "none",
          color: "#333",
          cursor: "pointer",
          transition: "all 0.2s",
          display: "inline-flex",
          alignItems: "center",
          gap: "4px"
        }} 
        onMouseEnter={(e) => {
          e.target.style.background = "#e9ecef";
          e.target.style.borderColor = "#ccc";
        }} 
        onMouseLeave={(e) => {
          e.target.style.background = "#f8f9fa";
          e.target.style.borderColor = "#ddd";
        }}
      >
        <i className="fas fa-eye" style={{ fontSize: "10px" }}></i>
        View
      </button>
    );

    const feedbackButton = statusLower === 'delivered' || statusLower === 'completed' ? (
      <Link 
        to={`/feedback?order_id=${order.id}`}
        style={{
          padding: "6px 12px",
          fontSize: "12px",
          background: "#f8f9fa",
          border: "1px solid #ddd",
          borderRadius: "4px",
          textDecoration: "none",
          color: "#333",
          transition: "all 0.2s",
          display: "inline-flex",
          alignItems: "center",
          gap: "4px"
        }}
        onMouseEnter={(e) => {
          e.target.style.background = "#e9ecef";
          e.target.style.borderColor = "#ccc";
        }}
        onMouseLeave={(e) => {
          e.target.style.background = "#f8f9fa";
          e.target.style.borderColor = "#ddd";
        }}
      >
        <i className="fas fa-star" style={{ fontSize: "10px" }}></i>
        Feedback
      </Link>
    ) : null;

    return (
      <div style={{ display: "flex", gap: "8px", flexWrap: "wrap" }}>
        {viewButton}
        {feedbackButton}
      </div>
    );
  };

  const capitalizeFirstLetter = (string) => {
    if (!string) return '';
    return string.split('_').map(word => 
      word.charAt(0).toUpperCase() + word.slice(1)
    ).join(' ');
  };

  const handlePageChange = (page) => {
    if (page >= 1 && page <= pagination.last_page) {
      fetchOrders(page);
    }
  };

  const getPageNumbers = () => {
    const pages = [];
    const current = pagination.current_page;
    const last = pagination.last_page;
    
    if (last <= 5) {
     
      for (let i = 1; i <= last; i++) {
        pages.push(i);
      }
    } else {
      if (current <= 3) {
        pages.push(1, 2, 3, 4, '...', last);
      } else if (current >= last - 2) {
        pages.push(1, '...', last - 3, last - 2, last - 1, last);
      } else {
        pages.push(1, '...', current - 1, current, current + 1, '...', last);
      }
    }
    
    return pages;
  };

  const renderOrderModal = () => {
    if (!isModalOpen) return null;

    const statusStyle = orderDetails ? getStatusBadgeStyle(orderDetails.order_status) : {};
    const paymentStatusStyle = orderDetails ? getPaymentStatusBadgeStyle(orderDetails.payment_status) : {};

    return (
      <div style={{
        position: "fixed",
        top: 0,
        left: 0,
        right: 0,
        bottom: 0,
        backgroundColor: "rgba(0, 0, 0, 0.5)",
        display: "flex",
        justifyContent: "center",
        alignItems: "center",
        zIndex: 1000,
        padding: "20px"
      }}>
        <div style={{
          backgroundColor: "white",
          borderRadius: "12px",
          width: "100%",
          maxWidth: "900px",
          maxHeight: "90vh",
          overflowY: "auto",
          boxShadow: "0 10px 30px rgba(0, 0, 0, 0.2)"
        }}>
          {/* Modal Header */}
          <div style={{
            padding: "20px 24px",
            borderBottom: "1px solid #eee",
            display: "flex",
            justifyContent: "space-between",
            alignItems: "center",
            position: "sticky",
            top: 0,
            backgroundColor: "white",
            zIndex: 10,
            borderRadius: "12px 12px 0 0"
          }}>
            <div>
              <h2 style={{ margin: 0, fontSize: "20px", fontWeight: "600", color: "#333" }}>
                Order Details
              </h2>
              {orderDetails && (
                <div style={{ display: "flex", alignItems: "center", gap: "12px", marginTop: "4px" }}>
                  <span style={{ fontSize: "14px", color: "#666" }}>
                    Order No: <strong>{orderDetails.order_number}</strong>
                  </span>
                  <span style={{
                    padding: "4px 12px",
                    borderRadius: "20px",
                    fontSize: "12px",
                    fontWeight: "500",
                    background: statusStyle.background,
                    color: statusStyle.color,
                    textTransform: "capitalize"
                  }}>
                    {capitalizeFirstLetter(orderDetails.order_status)}
                  </span>
                </div>
              )}
            </div>
            <button
              onClick={closeOrderModal}
              style={{
                background: "none",
                border: "none",
                fontSize: "20px",
                cursor: "pointer",
                color: "#666",
                width: "36px",
                height: "36px",
                display: "flex",
                alignItems: "center",
                justifyContent: "center",
                borderRadius: "50%",
                transition: "background 0.2s"
              }}
              onMouseEnter={(e) => e.target.style.backgroundColor = "#f5f5f5"}
              onMouseLeave={(e) => e.target.style.backgroundColor = "transparent"}
            >
              <i className="fas fa-times"></i>
            </button>
          </div>

          {/* Modal Body */}
          <div style={{ padding: "24px" }}>
            {loadingDetails ? (
              <div style={{ 
                display: "flex", 
                flexDirection: "column",
                justifyContent: "center", 
                alignItems: "center", 
                height: "200px" 
              }}>
                <div style={{
                  width: "40px",
                  height: "40px",
                  border: "3px solid #f3f3f3",
                  borderTop: "3px solid #007bff",
                  borderRadius: "50%",
                  animation: "spin 1s linear infinite",
                  marginBottom: "15px"
                }}></div>
                <div>Loading order details...</div>
              </div>
            ) : error ? (
              <div style={{ 
                display: "flex", 
                justifyContent: "center", 
                alignItems: "center", 
                height: "200px",
                color: "#dc3545"
              }}>
                <div>{error}</div>
              </div>
            ) : orderDetails ? (
              <>
                {/* Order & Customer Info */}
                <div style={{
                  display: "grid",
                  gridTemplateColumns: "repeat(auto-fit, minmax(250px, 1fr))",
                  gap: "20px",
                  marginBottom: "24px"
                }}>
                  {/* Order Information */}
                  <div style={{
                    padding: "16px",
                    backgroundColor: "#f8f9fa",
                    borderRadius: "8px"
                  }}>
                    <h3 style={{ 
                      fontSize: "14px", 
                      fontWeight: "600", 
                      marginBottom: "12px",
                      color: "#333",
                      textTransform: "uppercase",
                      letterSpacing: "0.5px"
                    }}>
                      Order Information
                    </h3>
                    <div style={{ display: "flex", flexDirection: "column", gap: "8px" }}>
                      <div>
                        <div style={{ fontSize: "12px", color: "#666", marginBottom: "2px" }}>Order Number</div>
                        <div style={{ fontWeight: "500", color: "#333" }}>{orderDetails.order_number}</div>
                      </div>
                      <div>
                        <div style={{ fontSize: "12px", color: "#666", marginBottom: "2px" }}>Order Date</div>
                        <div style={{ fontWeight: "500", color: "#333" }}>{formatDate(orderDetails.created_at)}</div>
                      </div>
                      <div>
                        <div style={{ fontSize: "12px", color: "#666", marginBottom: "2px" }}>Order Status</div>
                        <span style={{
                          padding: "4px 8px",
                          borderRadius: "12px",
                          fontSize: "11px",
                          fontWeight: "500",
                          background: statusStyle.background,
                          color: statusStyle.color,
                          textTransform: "capitalize"
                        }}>
                          {capitalizeFirstLetter(orderDetails.order_status)}
                        </span>
                      </div>
                    </div>
                  </div>

                  {/* Customer Information */}
                  <div style={{
                    padding: "16px",
                    backgroundColor: "#f8f9fa",
                    borderRadius: "8px"
                  }}>
                    <h3 style={{ 
                      fontSize: "14px", 
                      fontWeight: "600", 
                      marginBottom: "12px",
                      color: "#333",
                      textTransform: "uppercase",
                      letterSpacing: "0.5px"
                    }}>
                      Customer Information
                    </h3>
                    <div style={{ display: "flex", flexDirection: "column", gap: "8px" }}>
                      <div>
                        <div style={{ fontSize: "12px", color: "#666", marginBottom: "2px" }}>Customer Name</div>
                        <div style={{ fontWeight: "500", color: "#333" }}>{orderDetails.name}</div>
                      </div>
                      <div>
                        <div style={{ fontSize: "12px", color: "#666", marginBottom: "2px" }}>Phone Number</div>
                        <div style={{ fontWeight: "500", color: "#333" }}>{orderDetails.phone_number}</div>
                      </div>
                      <div>
                        <div style={{ fontSize: "12px", color: "#666", marginBottom: "2px" }}>Shipping Address</div>
                        <div style={{ fontWeight: "500", color: "#333" }}>{orderDetails.address}</div>
                      </div>
                    </div>
                  </div>

                  {/* Payment Information */}
                  <div style={{
                    padding: "16px",
                    backgroundColor: "#f8f9fa",
                    borderRadius: "8px"
                  }}>
                    <h3 style={{ 
                      fontSize: "14px", 
                      fontWeight: "600", 
                      marginBottom: "12px",
                      color: "#333",
                      textTransform: "uppercase",
                      letterSpacing: "0.5px"
                    }}>
                      Payment Information
                    </h3>
                    <div style={{ display: "flex", flexDirection: "column", gap: "8px" }}>
                      <div>
                        <div style={{ fontSize: "12px", color: "#666", marginBottom: "2px" }}>Payment Method</div>
                        <div style={{ fontWeight: "500", color: "#333" }}>
                          {capitalizeFirstLetter(orderDetails.payment_method)}
                        </div>
                      </div>
                      <div>
                        <div style={{ fontSize: "12px", color: "#666", marginBottom: "2px" }}>Payment Status</div>
                        <span style={{
                          padding: "4px 8px",
                          borderRadius: "12px",
                          fontSize: "11px",
                          fontWeight: "500",
                          background: paymentStatusStyle.background,
                          color: paymentStatusStyle.color,
                          textTransform: "capitalize"
                        }}>
                          {capitalizeFirstLetter(orderDetails.payment_status)}
                        </span>
                      </div>
                    </div>
                  </div>
                </div>

                {/* Products List */}
                <div style={{ marginBottom: "24px" }}>
                  <h3 style={{ 
                    fontSize: "16px", 
                    fontWeight: "600", 
                    marginBottom: "16px",
                    color: "#333"
                  }}>
                    Order Items ({orderDetails.order_items?.length || 0})
                  </h3>
                  <div style={{
                    border: "1px solid #eee",
                    borderRadius: "8px",
                    overflow: "hidden"
                  }}>
                    {orderDetails.order_items && orderDetails.order_items.length > 0 ? (
                      <div>
                        {orderDetails.order_items.map((item, index) => (
                          <div key={item.id} style={{
                            display: "flex",
                            alignItems: "center",
                            padding: "16px",
                            borderBottom: index < orderDetails.order_items.length - 1 ? "1px solid #eee" : "none",
                            backgroundColor: index % 2 === 0 ? "#fff" : "#f9f9f9"
                          }}>
                            <div style={{
                              width: "60px",
                              height: "60px",
                              background: "#f5f5f5",
                              borderRadius: "6px",
                              marginRight: "16px",
                              display: "flex",
                              alignItems: "center",
                              justifyContent: "center"
                            }}>
                              {item.product_image ? (
                                <img 
                                  src={item.product_image}
                                  alt={item.product_name}
                                  style={{
                                    width: "100%",
                                    height: "100%",
                                    objectFit: "contain", 
                                    borderRadius: "6px",
                                    padding: "8px"
                                  }}
                                  onError={(e) => {
                                    e.target.onerror = null;
                                    e.target.style.display = "none";
                                    e.target.parentElement.innerHTML = '<i className="fas fa-box" style="color: #999; font-size: 20px"></i>';
                                  }}
                                />
                              ) : (
                                <i className="fas fa-box" style={{ color: "#999", fontSize: "20px" }}></i>
                              )}
                            </div>
                            <div style={{ flex: 1 }}>
                              <div style={{ 
                                fontWeight: "500", 
                                color: "#333",
                                marginBottom: "4px"
                              }}>
                                {item.product_name}
                              </div>
                              <div style={{ 
                                display: "flex", 
                                justifyContent: "space-between",
                                alignItems: "center"
                              }}>
                                <div style={{ fontSize: "14px", color: "#888" }}>
                                  Quantity: {item.quantity} × ₹{item.price}
                                </div>
                                <div style={{ 
                                  fontSize: "16px", 
                                  fontWeight: "600",
                                  color: "#333"
                                }}>
                                  ₹{item.total}
                                </div>
                              </div>
                            </div>
                          </div>
                        ))}
                      </div>
                    ) : (
                      <div style={{ 
                        display: "flex", 
                        justifyContent: "center", 
                        alignItems: "center", 
                        height: "100px",
                        color: "#666"
                      }}>
                        No items found in this order
                      </div>
                    )}
                  </div>
                </div>

                {/* Order Summary */}
                <div style={{
                  backgroundColor: "#f8f9fa",
                  padding: "20px",
                  borderRadius: "8px"
                }}>
                  <h4 style={{ 
                    fontSize: "16px", 
                    fontWeight: "600", 
                    marginBottom: "16px",
                    color: "#333"
                  }}>
                    Order Summary
                  </h4>
                  <div style={{ display: "flex", flexDirection: "column", gap: "12px" }}>
                    <div style={{ display: "flex", justifyContent: "space-between" }}>
                      <span style={{ color: "#666" }}>Subtotal</span>
                      <span style={{ fontWeight: "500" }}>₹{orderDetails.subtotal}</span>
                    </div>
                   
                    <div style={{ 
                      display: "flex", 
                      justifyContent: "space-between",
                      borderTop: "1px solid #ddd",
                      paddingTop: "12px",
                      marginTop: "4px"
                    }}>
                      <span style={{ fontWeight: "600", fontSize: "16px" }}>Total Amount</span>
                      <span style={{ fontWeight: "700", fontSize: "20px", color: "#333" }}>
                        ₹{orderDetails.total_amount}
                      </span>
                    </div>
                  </div>
                </div>
              </>
            ) : (
              <div style={{ 
                display: "flex", 
                justifyContent: "center", 
                alignItems: "center", 
                height: "200px",
                color: "#666"
              }}>
                No order details available
              </div>
            )}
          </div>

          {/* Modal Footer */}
          <div style={{
            padding: "16px 24px",
            borderTop: "1px solid #eee",
            display: "flex",
            justifyContent: "space-between",
            alignItems: "center"
          }}>
            <div style={{ fontSize: "12px", color: "#666" }}>
              Order ID: {orderDetails?.id || 'N/A'}
            </div>
            <div style={{ display: "flex", gap: "12px" }}>
              <button
                onClick={closeOrderModal}
                style={{
                  padding: "10px 20px",
                  fontSize: "14px",
                  background: "#6c757d",
                  color: "white",
                  border: "none",
                  borderRadius: "6px",
                  cursor: "pointer",
                  transition: "background 0.2s",
                  fontWeight: "500"
                }}
                onMouseEnter={(e) => e.target.style.background = "#5a6268"}
                onMouseLeave={(e) => e.target.style.background = "#6c757d"}
              >
                Close
              </button>
              <button
                style={{
                  padding: "10px 20px",
                  fontSize: "14px",
                  background: "var(--primary)",
                  color: "white",
                  border: "none",
                  borderRadius: "6px",
                  cursor: "pointer",
                  transition: "background 0.2s",
                  fontWeight: "500",
                  display: "flex",
                  alignItems: "center",
                  gap: "8px"
                }}
                onMouseEnter={(e) => e.target.style.background = "#0056b3"}
                onMouseLeave={(e) => e.target.style.background = "var(--primary)"}
              >
                <i className="fas fa-print"></i>
                Print Invoice
              </button>
            </div>
          </div>
        </div>
      </div>
    );
  };

  const formatTableStatus = (status) => {
    if (!status) return '';
    return status.split('_').map(word => 
      word.charAt(0).toUpperCase() + word.slice(1)
    ).join(' ');
  };

  if (loading) {
    return (
      <>
        <Header/>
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
          <h3 style={{ color: "#333", marginBottom: "10px" }}>Loading Your Orders...</h3>
          <p style={{ color: "#666" }}>Please wait while we fetch your order history</p>
        </div>
        <Footer/>
        <style jsx>{`
          @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
          }
        `}</style>
      </>
    );
  }

  return(
    <>
      <Header/>
      <div className="container">
        <div className="account-container">
          {/* Account Sidebar */}
          <div className="account-sidebar">
            <h3>My Account</h3>
            <ul className="account-nav">
              <li>
                <Link to='/account'><i className="fas fa-user-circle" /> Account Overview</Link>
              </li>
              <li>
                <Link to='/order_history' className="active"><i className="fas fa-history" /> Order History</Link>
              </li>
              <li>
                <Link to='/wishlist'><i className="fas fa-heart" /> Wishlist</Link>
              </li>
              <li>
                <Link to='/change_password'><i className="fas fa-key" /> Change Password</Link>
              </li>
            </ul>
          </div>
          
          {/* Order History Content */}
          <div className="account-content">
            <h1 className="page-title">
              Order History
              <span>{loading ? "Loading..." : `${pagination.total} orders placed`}</span>
            </h1>
            
            <div className="order-filters" style={{ marginBottom: "20px" }}>
             
            </div>
            
            {/* Orders Table */}
            <div className="orders-table-container" style={{
              background: "#fff",
              borderRadius: "8px",
              boxShadow: "0 2px 10px rgba(0,0,0,0.05)",
              overflow: "hidden"
            }}>
              {error ? (
                <div style={{ 
                  display: "flex", 
                  flexDirection: "column",
                  justifyContent: "center", 
                  alignItems: "center", 
                  height: "300px",
                  color: "#dc3545"
                }}>
                  <i className="fas fa-exclamation-circle" style={{ fontSize: "48px", marginBottom: "20px" }}></i>
                  <div style={{ fontSize: "16px", marginBottom: "10px" }}>{error}</div>
                  <button 
                    onClick={() => fetchOrders(1)}
                    style={{
                      padding: "10px 20px",
                      background: "#007bff",
                      color: "#fff",
                      border: "none",
                      borderRadius: "4px",
                      cursor: "pointer",
                      fontSize: "14px"
                    }}
                  >
                    Try Again
                  </button>
                </div>
              ) : orders.length === 0 ? (
                <div style={{ 
                  display: "flex", 
                  flexDirection: "column",
                  justifyContent: "center", 
                  alignItems: "center", 
                  height: "300px",
                  color: "#666"
                }}>
                  <i className="fas fa-shopping-bag" style={{ fontSize: "48px", marginBottom: "20px", color: "#ddd" }}></i>
                  <div style={{ fontSize: "16px", marginBottom: "10px" }}>No orders found</div>
                  <p style={{ color: "#888", marginBottom: "20px" }}>You haven't placed any orders yet</p>
                  <Link 
                    to="/products" 
                    style={{
                      padding: "10px 20px",
                      background: "#007bff",
                      color: "#fff",
                      textDecoration: "none",
                      borderRadius: "4px",
                      fontSize: "14px"
                    }}
                  >
                    <i className="fas fa-shopping-bag" style={{ marginRight: "8px" }}></i>
                    Start Shopping
                  </Link>
                </div>
              ) : (
                <table className="orders-table" style={{
                  width: "100%",
                  borderCollapse: "collapse"
                }}>
                  <thead>
                    <tr style={{
                      background: "#f8f9fa",
                      borderBottom: "2px solid #eee"
                    }}>
                      <th style={{
                        padding: "16px",
                        textAlign: "left",
                        fontWeight: "600",
                        color: "#333",
                        fontSize: "14px"
                      }}>Order ID</th>
                      <th style={{
                        padding: "16px",
                        textAlign: "left",
                        fontWeight: "600",
                        color: "#333",
                        fontSize: "14px"
                      }}>Date</th>
                      <th style={{
                        padding: "16px",
                        textAlign: "left",
                        fontWeight: "600",
                        color: "#333",
                        fontSize: "14px"
                      }}>Products</th>
                      <th style={{
                        padding: "16px",
                        textAlign: "left",
                        fontWeight: "600",
                        color: "#333",
                        fontSize: "14px"
                      }}>Total</th>
                      <th style={{
                        padding: "16px",
                        textAlign: "left",
                        fontWeight: "600",
                        color: "#333",
                        fontSize: "14px"
                      }}>Status</th>
                      <th style={{
                        padding: "16px",
                        textAlign: "left",
                        fontWeight: "600",
                        color: "#333",
                        fontSize: "14px"
                      }}>Actions</th>
                    </tr>
                  </thead>
                  <tbody>
                    {orders.map((order) => {
                      const statusStyle = getStatusBadgeStyle(order.status);
                      
                      return (
                        <tr key={order.id} style={{
                          borderBottom: "1px solid #eee",
                          transition: "background 0.2s"
                        }} onMouseEnter={(e) => e.currentTarget.style.background = "#f9f9f9"}
                           onMouseLeave={(e) => e.currentTarget.style.background = "#fff"}>
                          <td style={{
                            padding: "16px",
                            fontSize: "14px",
                            color: "#333",
                            fontWeight: "500"
                          }}>{order.order_id}</td>
                          <td style={{
                            padding: "16px",
                            fontSize: "14px",
                            color: "#666"
                          }}>{order.date}</td>
                          <td style={{
                            padding: "16px",
                            fontSize: "14px"
                          }}>
                            {renderProductDisplay(order.products)}
                          </td>
                          <td style={{
                            padding: "16px",
                            fontSize: "16px",
                            fontWeight: "600",
                            color: "#333"
                          }}>₹{order.total}</td>
                          <td style={{ padding: "16px" }}>
                            <span style={{
                              padding: "6px 12px",
                              borderRadius: "20px",
                              fontSize: "12px",
                              fontWeight: "500",
                              background: statusStyle.background,
                              color: statusStyle.color,
                              textTransform: "capitalize"
                            }}>{formatTableStatus(order.status)}</span>
                          </td>
                          <td style={{ padding: "16px" }}>
                            {renderActions(order)}
                          </td>
                        </tr>
                      );
                    })}
                  </tbody>
                </table>
              )}
            </div>
            
            {/* Pagination */}
            {!loading && !error && orders.length > 0 && pagination.last_page > 1 && (
              <div style={{ display: "flex", justifyContent: "center", marginTop: 40 }}>
                <div style={{ display: "flex", gap: 10, alignItems: "center" }}>
                  
                  <button 
                    className="btn btn-outline"
                    onClick={() => handlePageChange(pagination.current_page - 1)}
                    disabled={pagination.current_page === 1}
                    style={{
                      padding: "8px 12px",
                      border: "1px solid #ddd",
                      borderRadius: "4px",
                      background: pagination.current_page === 1 ? "#f8f9fa" : "#fff",
                      color: pagination.current_page === 1 ? "#999" : "#333",
                      cursor: pagination.current_page === 1 ? "not-allowed" : "pointer"
                    }}
                  >
                    <i className="fas fa-chevron-left" />
                  </button>
                  
                  {getPageNumbers().map((page, index) => {
                    if (page === '...') {
                      return (
                        <span key={`dots-${index}`} style={{ padding: "8px", color: "#666" }}>
                          ...
                        </span>
                      );
                    }
                    
                    return (
                      <button
                        key={page}
                        className={`btn ${pagination.current_page === page ? '' : 'btn-outline'}`}
                        onClick={() => handlePageChange(page)}
                        style={{
                          padding: "8px 12px",
                          border: pagination.current_page === page ? "none" : "1px solid #ddd",
                          borderRadius: "4px",
                          backgroundColor: pagination.current_page === page ? "var(--primary)" : "#fff",
                          color: pagination.current_page === page ? "white" : "#333",
                          cursor: "pointer",
                          minWidth: "36px"
                        }}
                      >
                        {page}
                      </button>
                    );
                  })}
                  
                  <button 
                    className="btn btn-outline"
                    onClick={() => handlePageChange(pagination.current_page + 1)}
                    disabled={pagination.current_page === pagination.last_page}
                    style={{
                      padding: "8px 12px",
                      border: "1px solid #ddd",
                      borderRadius: "4px",
                      background: pagination.current_page === pagination.last_page ? "#f8f9fa" : "#fff",
                      color: pagination.current_page === pagination.last_page ? "#999" : "#333",
                      cursor: pagination.current_page === pagination.last_page ? "not-allowed" : "pointer"
                    }}
                  >
                    <i className="fas fa-chevron-right" />
                  </button>
                </div>
              </div>
            )}
            
            {!loading && !error && orders.length > 0 && (
              <div style={{ 
                textAlign: "center", 
                marginTop: 20, 
                color: "#666", 
                fontSize: "14px" 
              }}>
                Showing page {pagination.current_page} of {pagination.last_page} 
                (Total {pagination.total} orders)
              </div>
            )}
          </div>
        </div>
      </div>

      {renderOrderModal()}

      <Footer/>
      <style jsx>{`
        @keyframes spin {
          0% { transform: rotate(0deg); }
          100% { transform: rotate(360deg); }
        }
      `}</style>
    </>
  )
}

export default Order_history