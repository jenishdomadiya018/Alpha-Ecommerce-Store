import Footer from "./Footer"
import Header from "./Header"
import { Link, useLocation } from "react-router-dom"
import { useState, useEffect } from "react"

function Feedback() {
  const location = useLocation();
  const searchParams = new URLSearchParams(location.search);
  const orderId = searchParams.get('order_id');

  const [orderProducts, setOrderProducts] = useState([]);
  const [selectedProduct, setSelectedProduct] = useState("");
  const [rating, setRating] = useState(0);
  const [hoverRating, setHoverRating] = useState(0);
  const [reviewTitle, setReviewTitle] = useState("");
  const [reviewText, setReviewText] = useState("");
  const [reviewerName, setReviewerName] = useState("");
  const [recentFeedbacks, setRecentFeedbacks] = useState([]);
  const [filteredFeedbacks, setFilteredFeedbacks] = useState([]);
  const [loading, setLoading] = useState(true);
  const [submitting, setSubmitting] = useState(false);
  const [showSuccess, setShowSuccess] = useState(false);
  const [error, setError] = useState("");

  useEffect(() => {
    if (orderId) {
      fetchOrderProducts();
    }
  // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [orderId]);

  useEffect(() => {
    if (orderId && orderProducts.length > 0) {
      fetchRecentFeedbacks();
    }
  }, [orderId, orderProducts]);

  useEffect(() => {
    if (orderProducts.length > 0 && recentFeedbacks.length > 0) {
      filterFeedbacks();
    }
  // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [orderProducts, recentFeedbacks]);

  const fetchOrderProducts = async () => {
    try {
      const token = localStorage.getItem('auth_token');
      
      if (!token) {
        throw new Error("No authentication token found. Please login again.");
      }
      
      const response = await fetch(`http://127.0.0.1:8000/api/orders/${orderId}`, {
        headers: {
          'Authorization': `Bearer ${token}`,
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        }
      });
      
      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }
      
      const data = await response.json();
      console.log("Order details API Response:", data);
      
      if (data.flag === 1 && data.data) {
        const order = data.data;
        
        if (order.order_items && Array.isArray(order.order_items)) {
          const products = order.order_items.map(item => ({
            product_id: item.product_id,
            name: item.product_name,
            image: item.product_image,
            qty: item.quantity,
            price: item.price
          }));
          
          setOrderProducts(products);
          
          if (products.length === 1) {
            setSelectedProduct(products[0].product_id.toString());
          }
        } else {
          setError("No products found in this order");
        }
      } else {
        setError("Order not found or invalid order ID");
      }
    } catch (error) {
      console.error("Error fetching order products:", error);
      setError("Failed to load order details. Please try again.");
    } finally {
      setLoading(false);
    }
  };

  const fetchRecentFeedbacks = async () => {
    try {
      const token = localStorage.getItem('auth_token');
      
      if (!token) {
        throw new Error("No authentication token found. Please login again.");
      }
      
      const url = `http://127.0.0.1:8000/api/reviews/recent`;
      
      const response = await fetch(url, {
        headers: {
          'Authorization': `Bearer ${token}`,
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        }
      });
      
      if (!response.ok) {
        throw new Error(`HTTP error! status: ${response.status}`);
      }
      
      const data = await response.json();
      console.log("Recent feedbacks response:", data);
      
      if (data.flag === 1 && data.data) {
        setRecentFeedbacks(data.data);
      }
    } catch (error) {
      console.error("Error fetching recent feedbacks:", error);
    }
  };

  const filterFeedbacks = () => {
    if (orderProducts.length > 0 && recentFeedbacks.length > 0) {
      const orderProductIds = orderProducts.map(product => product.product_id);
      
      const filtered = recentFeedbacks.filter(feedback => 
        orderProductIds.includes(feedback.product_id)
      );
      
      setFilteredFeedbacks(filtered);
    } else {
      setFilteredFeedbacks([]);
    }
  };

  const handleStarClick = (value) => {
    if (!submitting && !showSuccess) {
      setRating(value);
    }
  };

  const handleStarHover = (value) => {
    if (!submitting && !showSuccess) {
      setHoverRating(value);
    }
  };

  const handleStarLeave = () => {
    if (!submitting && !showSuccess) {
      setHoverRating(0);
    }
  };

  const handleSubmit = async (e) => {
    e.preventDefault();
    
    if (submitting || showSuccess) return;
    
    if (!selectedProduct) {
      setError("Please select a product");
      return;
    }
    
    if (rating === 0) {
      setError("Please select a rating");
      return;
    }
    
    if (!reviewTitle.trim()) {
      setError("Please enter a review title");
      return;
    }
    
    if (!reviewText.trim()) {
      setError("Please enter your review");
      return;
    }
    
    if (!reviewerName.trim()) {
      setError("Please enter your name");
      return;
    }
    
    try {
      setSubmitting(true);
      setError("");
      
      const token = localStorage.getItem('auth_token');
      
      if (!token) {
        throw new Error("No authentication token found. Please login again.");
      }
      
      const formData = {
        order_id: parseInt(orderId),
        product_id: parseInt(selectedProduct),
        overall_rating: rating,
        review_title: reviewTitle,
        review_text: reviewText,
        reviewer_name: reviewerName
      };
      
      console.log("Submitting review:", formData);
      
      const response = await fetch(`http://127.0.0.1:8000/api/reviews`, {
        method: 'POST',
        headers: {
          'Authorization': `Bearer ${token}`,
          'Content-Type': 'application/json',
          'Accept': 'application/json'
        },
        body: JSON.stringify(formData)
      });
      
      const data = await response.json();
      console.log("Review submission response:", data);
      
      if (!response.ok) {
        throw new Error(data.message || `HTTP error! status: ${response.status}`);
      }
      
      if (data.flag === 1) {
        setShowSuccess(true);
        
        setTimeout(() => {
          window.location.href = `/feedback?order_id=${orderId}`;
        }, 2000);
        
      } else {
        throw new Error(data.message || "Failed to submit feedback");
      }
    } catch (error) {
      console.error("Error submitting feedback:", error);
      setError(error.message || "Failed to submit feedback. Please try again.");
      setSubmitting(false);
    }
  };

  const renderStars = (ratingValue) => {
    const stars = [];
    for (let i = 1; i <= 5; i++) {
      if (i <= ratingValue) {
        stars.push(<i key={i} className="fas fa-star" />);
      } else {
        stars.push(<i key={i} className="far fa-star" />);
      }
    }
    return stars;
  };

  const getProductNameById = (productId) => {
    const product = orderProducts.find(p => p.product_id == productId);
    return product ? product.name : "Product";
  };

  return (
    <>
      <Header/>
      <div className="container">
        <div className="feedback-container">
          <div className="page-header">
            <h1>Share Your Experience</h1>
            <p>
              Your feedback helps us improve our products and services. Let us know
              what you think about your recent purchase.
            </p>
            {orderId && (
              <p style={{ fontSize: "14px", color: "#666", marginTop: "5px" }}>
                {/* Order ID: {orderId} */}
              </p>
            )}
          </div>
          
          {/* Feedback Form */}
          <div id="feedbackFormContainer">
            <div className="feedback-content">
              <div className="feedback-form-container">
                <h2 className="section-title">Submit Feedback</h2>
                
                {error && (
                  <div className="error-message" style={{ 
                    background: "#f8d7da", 
                    color: "#721c24", 
                    padding: "10px", 
                    borderRadius: "4px",
                    marginBottom: "20px"
                  }}>
                    {error}
                  </div>
                )}
                
                <form id="feedbackForm" onSubmit={handleSubmit}>
                  <div className="form-group">
                    <label htmlFor="product">Select Product</label>
                    {loading ? (
                      <div style={{ display: "flex", alignItems: "center", gap: "10px" }}>
                        <div className="spinner" style={{
                          width: "20px",
                          height: "20px",
                          border: "2px solid #f3f3f3",
                          borderTop: "2px solid #007bff",
                          borderRadius: "50%",
                          animation: "spin 1s linear infinite"
                        }}></div>
                        <span>Loading products...</span>
                      </div>
                    ) : orderProducts.length === 0 ? (
                      <div style={{ color: "#dc3545" }}>No products found for this order</div>
                    ) : (
                      <select 
                        id="product" 
                        name="product" 
                        required
                        value={selectedProduct}
                        onChange={(e) => setSelectedProduct(e.target.value)}
                        disabled={submitting || showSuccess}
                      >
                        <option value="">Select a product</option>
                        {orderProducts.map((product) => (
                          <option key={product.product_id} value={product.product_id}>
                            {product.name} (Qty: {product.qty})
                          </option>
                        ))}
                      </select>
                    )}
                  </div>
                  
                  <div className="rating-container">
                    <div className="rating-label">Overall Rating</div>
                    <div 
                      className="star-rating" 
                      id="starRating"
                      onMouseLeave={handleStarLeave}
                      style={submitting || showSuccess ? { opacity: 0.6, pointerEvents: 'none' } : {}}
                    >
                      {[1, 2, 3, 4, 5].map((value) => (
                        <span 
                          key={value}
                          className="star" 
                          data-value={value}
                          onClick={() => handleStarClick(value)}
                          onMouseEnter={() => handleStarHover(value)}
                          style={{ 
                            cursor: (submitting || showSuccess) ? 'not-allowed' : 'pointer', 
                            fontSize: "24px",
                            opacity: (submitting || showSuccess) ? 0.6 : 1
                          }}
                        >
                          <i 
                            className={
                              (hoverRating || rating) >= value 
                                ? "fas fa-star" 
                                : "far fa-star"
                            }
                            style={{
                              color: (hoverRating || rating) >= value ? "#ffc107" : "#ddd"
                            }}
                          />
                        </span>
                      ))}
                    </div>
                    <div className="rating-text" id="ratingText">
                      {rating === 0 ? "Click to rate" : `You rated: ${rating} star${rating > 1 ? 's' : ''}`}
                    </div>
                    <input
                      type="hidden"
                      id="rating"
                      name="rating"
                      value={rating}
                      required
                    />
                  </div>
                  
                  <div className="form-group">
                    <label htmlFor="reviewTitle">Review Title</label>
                    <input
                      type="text"
                      id="reviewTitle"
                      name="reviewTitle"
                      placeholder="Summarize your experience"
                      required
                      value={reviewTitle}
                      onChange={(e) => setReviewTitle(e.target.value)}
                      disabled={submitting || showSuccess}
                    />
                  </div>
                  
                  <div className="form-group">
                    <label htmlFor="reviewText">Your Review</label>
                    <textarea
                      id="reviewText"
                      name="reviewText"
                      placeholder="Tell us about your experience with the product. What did you like or dislike?"
                      required
                      value={reviewText}
                      onChange={(e) => setReviewText(e.target.value)}
                      rows="5"
                      disabled={submitting || showSuccess}
                    />
                  </div>
                  
                  <div className="form-group">
                    <label htmlFor="reviewerName">
                      Your Name (Displayed on review)
                    </label>
                    <input
                      type="text"
                      id="reviewerName"
                      name="reviewerName"
                      placeholder="e.g., John S."
                      required
                      value={reviewerName}
                      onChange={(e) => setReviewerName(e.target.value)}
                      disabled={submitting || showSuccess}
                    />
                  </div>
                  
                  <button 
                    type="submit" 
                    className="btn"
                    disabled={submitting || showSuccess || loading}
                    style={{ 
                      position: "relative",
                      opacity: (submitting || showSuccess) ? 0.7 : 1
                    }}
                  >
                    {submitting ? (
                      <div style={{ display: "flex", alignItems: "center", justifyContent: "center", gap: "8px" }}>
                        <div className="spinner" style={{
                          width: "16px",
                          height: "16px",
                          border: "2px solid rgba(255,255,255,0.3)",
                          borderTop: "2px solid white",
                          borderRadius: "50%",
                          animation: "spin 1s linear infinite"
                        }}></div>
                        Submitting...
                      </div>
                    ) : showSuccess ? (
                      "Submitted Successfully!"
                    ) : "Submit Feedback"}
                  </button>
                  
                  <div style={{ marginTop: "20px", display: "flex", gap: "10px" }}>
                    <Link 
                      to={`/order_history`}
                      className="btn btn-outline"
                      style={{ width: "auto", padding: "10px 20px" }}
                    >
                      Back to Order History
                    </Link>
                    <Link 
                      to={`/home`}
                      className="btn btn-outline"
                      style={{ width: "auto", padding: "10px 20px" }}
                    >
                      Continue Shopping
                    </Link>
                  </div>
                </form>
                
                {/* Success Overlay */}
                {showSuccess && (
                  <div style={{
                    position: "absolute",
                    top: 0,
                    left: 0,
                    right: 0,
                    bottom: 0,
                    backgroundColor: "rgba(255, 255, 255, 0.95)",
                    display: "flex",
                    justifyContent: "center",
                    alignItems: "center",
                    borderRadius: "8px",
                    zIndex: 10
                  }}>
                    <div style={{ textAlign: "center", padding: "20px" }}>
                      <div style={{
                        width: "60px",
                        height: "60px",
                        background: "#28a745",
                        borderRadius: "50%",
                        display: "flex",
                        alignItems: "center",
                        justifyContent: "center",
                        margin: "0 auto 20px",
                        fontSize: "30px",
                        color: "white"
                      }}>
                        <i className="fas fa-check"></i>
                      </div>
                      <h3 style={{ color: "#28a745", marginBottom: "10px" }}>
                        Feedback Submitted Successfully!
                      </h3>
                      <p style={{ color: "#666", marginBottom: "5px" }}>
                        Thank you for your valuable feedback.
                      </p>
                      <p style={{ color: "#888", fontSize: "14px" }}>
                        Page will refresh in 2 seconds...
                      </p>
                      <div style={{ marginTop: "20px" }}>
                        <button 
                          onClick={() => window.location.href = `/feedback?order_id=${orderId}`}
                          className="btn"
                          style={{ 
                            backgroundColor: "#007bff",
                            color: "white",
                            padding: "8px 16px"
                          }}
                        >
                          Refresh Now
                        </button>
                      </div>
                    </div>
                  </div>
                )}
              </div>
              
              {/* Recent Feedback*/}
              <div className="recent-feedback">
                <div style={{ display: "flex", justifyContent: "space-between", alignItems: "center", marginBottom: "20px" }}>
                  <h2 className="section-title" style={{ margin: 0 }}>
                    Recent Feedback for Your Order Products
                    {filteredFeedbacks.length > 0 && (
                      <span style={{ fontSize: "14px", color: "#666", marginLeft: "10px" }}>
                        (Showing {filteredFeedbacks.length} feedbacks)
                      </span>
                    )}
                  </h2>
                </div>
                
                <div 
                  className="feedback-list" 
                  style={{ 
                    maxHeight: "500px", 
                    overflowY: "auto", 
                    paddingRight: "10px" 
                  }}
                >
                  {filteredFeedbacks.length === 0 ? (
                    <div style={{ textAlign: "center", padding: "20px", color: "#666" }}>
                      {recentFeedbacks.length === 0 ? (
                        <div style={{ display: "flex", alignItems: "center", justifyContent: "center", gap: "10px" }}>
                          <div className="spinner" style={{
                            width: "20px",
                            height: "20px",
                            border: "2px solid #f3f3f3",
                            borderTop: "2px solid #007bff",
                            borderRadius: "50%",
                            animation: "spin 1s linear infinite"
                          }}></div>
                          Loading recent feedbacks...
                        </div>
                      ) : orderProducts.length === 0 ? (
                        "No products found in this order."
                      ) : (
                        <div>
                          <p>No feedback available for products in this order yet.</p>
                          <p style={{ fontSize: "14px", marginTop: "10px" }}>
                            Be the first to review these products!
                          </p>
                        </div>
                      )}
                    </div>
                  ) : (
                    filteredFeedbacks.map((feedback, index) => (
                      <div key={feedback.review_id || index} className="feedback-item">
                        <div className="feedback-header">
                          <div className="feedback-user">
                            <div className="user-avatar">
                              {feedback.reviewer_name ? feedback.reviewer_name.charAt(0).toUpperCase() : 
                               feedback.user_name ? feedback.user_name.charAt(0).toUpperCase() : "U"}
                            </div>
                            <div className="user-info">
                              <h4>{feedback.reviewer_name || feedback.user_name || "Anonymous"}</h4>
                              <div className="product-name">
                                {feedback.product_name || getProductNameById(feedback.product_id)}
                              </div>
                            </div>
                          </div>
                          <div className="feedback-rating">
                            {renderStars(feedback.overall_rating || 0)}
                          </div>
                        </div>
                        <div className="feedback-content">
                          <strong>{feedback.review_title || "No title"}</strong>
                          <p>{feedback.review_text || "No comment provided."}</p>
                        </div>
                        <div className="feedback-date">
                          {feedback.created_at || "Date not available"}
                        </div>
                      </div>
                    ))
                  )}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <Footer/>
      
      {/* CSS for spinner animation */}
      <style>{`
        @keyframes spin {
          0% { transform: rotate(0deg); }
          100% { transform: rotate(360deg); }
        }
        .spinner {
          animation: spin 1s linear infinite;
        }
        .feedback-form-container {
          position: relative;
        }
        select:disabled, input:disabled, textarea:disabled {
          background-color: #f8f9fa;
          cursor: not-allowed;
        }
        
        /* Custom Scrollbar Styles */
        .feedback-list::-webkit-scrollbar {
          width: 8px;
        }
        
        .feedback-list::-webkit-scrollbar-track {
          background: #f1f1f1;
          border-radius: 4px;
        }
        
        .feedback-list::-webkit-scrollbar-thumb {
          background: #c1c1c1;
          border-radius: 4px;
        }
        
        .feedback-list::-webkit-scrollbar-thumb:hover {
          background: #a8a8a8;
        }
      `}</style>
    </>
  );
}

export default Feedback;