import Footer from "./Footer";
import Header from "./Header";
import { Link, useNavigate, useParams } from "react-router-dom";
import { useEffect, useRef, useState } from "react";

const API_BASE = "http://127.0.0.1:8000/api";

function Product_detail() {
  const [mydata, setData] = useState({});
  const [loading, setLoading] = useState(false); // For product detail loading
  const [addingToCart, setAddingToCart] = useState(false); // For cart operation loading
  const [addingToWishlist, setAddingToWishlist] = useState(false); // For wishlist operation loading
  const [feedback, setFeedback] = useState([]);
  const [feedbackLoading, setFeedbackLoading] = useState(true);
  const [stats, setStats] = useState({
    averageRating: 0,
    totalReviews: 0,
    ratingDistribution: { 5: 0, 4: 0, 3: 0, 2: 0, 1: 0 }
  });
  
  const { id } = useParams();
  const navigate = useNavigate();
  const token = localStorage.getItem("auth_token");
  const addToCartCalled = useRef(false);
  const addToWishlistCalled = useRef(false);

  /*  PRODUCT DETAIL */
  useEffect(() => {
    setLoading(true);
    fetch(`${API_BASE}/products/${id}`)
      .then((res) => res.json())
      .then((res) => {
        setData(res.product);
        setLoading(false);
        

      })
      .catch((err) => {
        console.error(err);
        setLoading(false);
      });
  }, [id]);

  useEffect(() => {
    if (!id) return;
    
    setFeedbackLoading(true);
    
    fetch(`${API_BASE}/reviews/product?product_id=${id}`, {
      headers: {
        "Content-Type": "application/json",
        Authorization: token ? `Bearer ${token}` : "",
      },
    })
      .then((res) => res.json())
      .then((response) => {
        console.log("Reviews API Response:", response);
        const productReviews = response.data || [];
        
        console.log("Reviews for product ID", id, ":", productReviews);
        
        const formattedReviews = productReviews.map((review) => ({
          id: review.review_id,
          user_name: review.user_name || review.reviewer_name || "Anonymous",
          rating: review.overall_rating || review.rating || 0,
          comment:
            review.review_text ||
            review.review_title ||
            review.comment ||
            "No comment",
          product_name: review.product_name || mydata.name,
          date: review.created_at || new Date().toISOString().split("T")[0],
          verified: true,
          helpful: Math.floor(Math.random() * 20),
        }));
        
        setFeedback(formattedReviews);
        
        // Calculate stats
        const total = formattedReviews.length;
        const average = total > 0 
          ? formattedReviews.reduce((sum, item) => sum + item.rating, 0) / total 
          : 0;
        
        const distribution = { 5: 0, 4: 0, 3: 0, 2: 0, 1: 0 };
        formattedReviews.forEach(item => {
          const rating = Math.floor(item.rating);
          if (rating >= 1 && rating <= 5) {
            distribution[rating]++;
          }
        });

        setStats({
          averageRating: average.toFixed(1),
          totalReviews: total,
          ratingDistribution: distribution
        });
        
        setFeedbackLoading(false);
      })
      .catch((err) => {
        console.error("Error fetching reviews:", err);
        setFeedback([]);
        setStats({
          averageRating: 0,
          totalReviews: 0,
          ratingDistribution: { 5: 0, 4: 0, 3: 0, 2: 0, 1: 0 }
        });
        setFeedbackLoading(false);
      });
  }, [id, mydata.name, token]);

  /*  ADD TO CART */
  const addToCart = async (productId) => {
    if (!token) {
      alert("Please login to add items to cart");
      navigate("/login");
      return;
    }

    if (addingToCart || addToCartCalled.current) return;
    addToCartCalled.current = true;
    setAddingToCart(true);

    try {
      const res = await fetch(`${API_BASE}/cart/add`, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Authorization: `Bearer ${token}`,
        },
        body: JSON.stringify({ product_id: productId }),
      });
      const data = await res.json();
      alert(data.message || "Added to cart");
    } catch (err) {
      console.error(err);
      alert("Failed to add to cart");
    } finally {
      setAddingToCart(false);
      setTimeout(() => {
        addToCartCalled.current = false;
      }, 500);
    }
  };

  /*  ADD TO WISHLIST */
  const addToWishlist = async (productId) => {
    if (!token) {
      alert("Please login to add items to wishlist");
      navigate("/login");
      return;
    }

    if (addingToWishlist || addToWishlistCalled.current) return;
    addToWishlistCalled.current = true;
    setAddingToWishlist(true);

    try {
      const res = await fetch(`${API_BASE}/wishlist/add`, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Authorization: `Bearer ${token}`,
        },
        body: JSON.stringify({ product_id: productId }),
      });
      const data = await res.json();
      alert(data.message || "Added to wishlist");
    } catch (err) {
      console.error(err);
      alert("Failed to add to wishlist");
    } finally {
      setAddingToWishlist(false);
      setTimeout(() => {
        addToWishlistCalled.current = false;
      }, 500);
    }
  };

  const renderStars = (rating, size = "medium") => {
    const starSize = {
      small: "16px",
      medium: "20px",
      large: "24px"
    }[size];

    return (
      <div className="stars-container" style={{ fontSize: starSize, display: "flex", alignItems: "center", gap: "2px" }}>
        {[1, 2, 3, 4, 5].map((star) => (
          <span
            key={star}
            style={{
              color: star <= rating ? "#ffc107" : "#e0e0e0"
            }}
          >
            {star <= rating ? "★" : "☆"}
          </span>
        ))}
        <span className="rating-number" style={{ marginLeft: "8px", color: "#666", fontWeight: "600" }}>{parseFloat(rating).toFixed(1)}</span>
      </div>
    );
  };

  const RatingProgressBar = ({ rating, count, total }) => {
    const percentage = total > 0 ? (count / total) * 100 : 0;
    
    return (
      <div className="rating-progress-row" style={{ display: "flex", alignItems: "center", gap: "16px", marginBottom: "12px" }}>
        <span className="rating-label" style={{ width: "60px", color: "#666", fontSize: "14px" }}>{rating} star</span>
        <div className="progress-bar-container" style={{ flex: 1, height: "8px", background: "#f0f2f5", borderRadius: "4px", overflow: "hidden" }}>
          <div 
            className="progress-bar-fill" 
            style={{ 
              width: `${percentage}%`, 
              height: "100%",
              background: "linear-gradient(90deg, #ffc107, #ff9800)",
              borderRadius: "4px",
              transition: "width 1s ease-in-out"
            }}
          ></div>
        </div>
        <span className="rating-count" style={{ width: "30px", textAlign: "right", color: "#666", fontSize: "14px" }}>{count}</span>
      </div>
    );
  };

  if (loading) {
    return (
      <>
        <Header />
        <main style={{ 
          minHeight: "70vh", 
          display: "flex", 
          flexDirection: "column", 
          justifyContent: "center", 
          alignItems: "center",
          backgroundColor: "#f8f9fa"
        }}>
          <div style={{ textAlign: "center" }}>
            <div style={{
              width: "60px",
              height: "60px",
              border: "4px solid #f3f3f3",
              borderTop: "4px solid #007bff",
              borderRadius: "50%",
              animation: "spin 1s linear infinite",
              margin: "0 auto 20px"
            }}></div>
            <h3 style={{ color: "#333", marginBottom: "10px" }}>Loading Product Details...</h3>
            <p style={{ color: "#666" }}>Please wait while we fetch the product information</p>
          </div>
        </main>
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
      <Header />

      <div style={{ maxWidth: "1200px", margin: "0 auto", padding: "20px" }}>
        <div className="product-detail-container">

          <div className="breadcrumb" style={{ fontSize: "14px", color: "#666", marginBottom: "20px" }}>
            <Link to="/home" style={{ color: "#666", textDecoration: "none" }}>Home</Link> /
            <Link to="/products" style={{ color: "#666", textDecoration: "none", margin: "0 5px" }}>Products</Link> /
            <span style={{ color: "#333", fontWeight: "500" }}>{mydata.name}</span>
          </div>

          {/* Product Detail */}
          <div className="product-detail" style={{ 
            display: "flex", 
            gap: "40px", 
            marginTop: "30px",
            flexWrap: window.innerWidth < 768 ? "wrap" : "nowrap"
          }}>
            {/* Product Images */}
            <div className="product-images" style={{ flex: "1", minWidth: window.innerWidth < 768 ? "100%" : "300px" }}>
              <div className="main-image" style={{ 
                height: "400px", 
                display: "flex", 
                alignItems: "center", 
                justifyContent: "center",
                overflow: "hidden", 
                borderRadius: "12px",
                backgroundColor: "#f8f9fa",
                padding: "20px",
                border: "1px solid #e9ecef"
              }}>
                <img 
                  src={mydata.image} 
                  alt={mydata.name} 
                  style={{
                    maxWidth: "100%",
                    maxHeight: "100%",
                    objectFit: "contain",
                    transition: "transform 0.3s ease"
                  }}
                  onMouseEnter={(e) => e.target.style.transform = "scale(1.05)"}
                  onMouseLeave={(e) => e.target.style.transform = "scale(1)"}
                />
              </div>
              
              {/* Product Specifications */}
              {mydata.specifications && (
                <div style={{ marginTop: "30px", background: "#f8f9fa", padding: "20px", borderRadius: "8px" }}>
                  <h3 style={{ marginBottom: "15px", fontSize: "18px", color: "#333" }}>Specifications</h3>
                  <div style={{ fontSize: "14px", color: "#555", lineHeight: "1.6" }}>
                    {Object.entries(mydata.specifications).map(([key, value]) => (
                      <div key={key} style={{ display: "flex", marginBottom: "8px" }}>
                        <span style={{ fontWeight: "500", minWidth: "150px" }}>{key}:</span>
                        <span>{value}</span>
                      </div>
                    ))}
                  </div>
                </div>
              )}
            </div>

            {/* Product Info */}
            <div className="product-info" style={{ flex: "1" }}>
              <h1 style={{ fontSize: "28px", marginBottom: "15px", color: "#333" }}>{mydata.name}</h1>
              
              {/* Category and Brand */}
              <div style={{ display: "flex", gap: "15px", marginBottom: "20px", alignItems: "center" }}>
                {mydata.category?.name && (
                  <span style={{ 
                    background: "#e7f3ff", 
                    color: "#007bff", 
                    padding: "5px 12px", 
                    borderRadius: "20px", 
                    fontSize: "14px",
                    fontWeight: "500"
                  }}>
                    {mydata.category.name}
                  </span>
                )}
                {mydata.brand && (
                  <span style={{ 
                    background: "#f0f0f0", 
                    color: "#666", 
                    padding: "5px 12px", 
                    borderRadius: "20px", 
                    fontSize: "14px"
                  }}>
                    {mydata.brand}
                  </span>
                )}
              </div>

              {/* Price and Rating */}
              <div style={{ 
                background: "#fff9e6", 
                padding: "20px", 
                borderRadius: "8px", 
                marginBottom: "25px",
                border: "1px solid #ffeaa7"
              }}>
                <div style={{ display: "flex", justifyContent: "space-between", alignItems: "center", marginBottom: "15px" }}>
                  <div>
                    <div style={{ fontSize: "32px", fontWeight: "700", color: "#2ecc71" }}>
                      ₹{mydata.price?.toLocaleString('en-IN')}
                    </div>
                    <div style={{ fontSize: "14px", color: "#666", marginTop: "5px" }}>
                      Inclusive of all taxes
                    </div>
                  </div>
                  
                  {stats.totalReviews > 0 && (
                    <div style={{ textAlign: "right" }}>
                      {renderStars(parseFloat(stats.averageRating))}
                      <div style={{ fontSize: "14px", color: "#666", marginTop: "5px" }}>
                        {stats.totalReviews} {stats.totalReviews === 1 ? 'review' : 'reviews'}
                      </div>
                    </div>
                  )}
                </div>
              </div>

              {/* Action Buttons */}
              <div style={{ display: "flex", gap: "15px", marginBottom: "30px" }}>
                <button
                  type="button"
                  className="add-to-cart-btn"
                  disabled={addingToCart}
                  onClick={() => addToCart(mydata.id)}
                  style={{
                    flex: "1",
                    background: addingToCart ? "#5a6268" : "#007bff",
                    color: "#fff",
                    border: "none",
                    padding: "15px",
                    borderRadius: "8px",
                    fontSize: "16px",
                    fontWeight: "600",
                    cursor: addingToCart ? "not-allowed" : "pointer",
                    transition: "all 0.3s ease",
                    display: "flex",
                    alignItems: "center",
                    justifyContent: "center",
                    gap: "10px",
                    position: "relative"
                  }}
                  onMouseEnter={(e) => {
                    if (!addingToCart) {
                      e.target.style.background = "#0056b3";
                    }
                  }}
                  onMouseLeave={(e) => {
                    if (!addingToCart) {
                      e.target.style.background = "#007bff";
                    }
                  }}
                >
                  {addingToCart ? (
                    <>
                      <div style={{
                        width: "20px",
                        height: "20px",
                        border: "2px solid rgba(255, 255, 255, 0.3)",
                        borderTop: "2px solid #fff",
                        borderRadius: "50%",
                        animation: "spin 0.8s linear infinite"
                      }}></div>
                      <span>Adding to Cart...</span>
                    </>
                  ) : (
                    <>
                      <i className="fas fa-cart-plus"></i>
                      Add to Cart
                    </>
                  )}
                </button>

                <button
                  className="add-to-wishlist-btn"
                  disabled={addingToWishlist}
                  onClick={() => addToWishlist(mydata.id)}
                  style={{
                    padding: "15px 25px",
                    background: addingToWishlist ? "#f8f9fa" : "#fff",
                    color: addingToWishlist ? "#999" : "#333",
                    border: addingToWishlist ? "2px solid #ddd" : "2px solid #ddd",
                    borderRadius: "8px",
                    fontSize: "16px",
                    fontWeight: "600",
                    cursor: addingToWishlist ? "not-allowed" : "pointer",
                    transition: "all 0.2s",
                    display: "flex",
                    alignItems: "center",
                    gap: "10px",
                    minWidth: "140px",
                    justifyContent: "center"
                  }}
                  onMouseEnter={(e) => {
                    if (!addingToWishlist) {
                      e.target.style.background = "#f8f9fa";
                      e.target.style.borderColor = "#007bff";
                      e.target.style.color = "#007bff";
                    }
                  }}
                  onMouseLeave={(e) => {
                    if (!addingToWishlist) {
                      e.target.style.background = "#fff";
                      e.target.style.borderColor = "#ddd";
                      e.target.style.color = "#333";
                    }
                  }}
                >
                  {addingToWishlist ? (
                    <div style={{
                      width: "16px",
                      height: "16px",
                      border: "2px solid rgba(220, 53, 69, 0.3)",
                      borderTop: "2px solid #dc3545",
                      borderRadius: "50%",
                      animation: "spin 0.8s linear infinite"
                    }}></div>
                  ) : (
                    <i className="fas fa-heart"></i>
                  )}
                  {addingToWishlist ? "Adding..." : "Wishlist"}
                </button>
              </div>

              {/* Product Description */}
              <div className="product-description" style={{ 
                background: "#f8f9fa", 
                padding: "25px", 
                borderRadius: "8px",
                marginBottom: "30px"
              }}>
                <h3 style={{ marginBottom: "15px", fontSize: "18px", color: "#333" }}>Description</h3>
                <p style={{ lineHeight: "1.6", color: "#555", fontSize: "15px" }}>{mydata.description}</p>
              </div>
            </div>
          </div>

          <div className="reviews-section" style={{ 
            marginTop: "60px", 
            padding: "30px", 
            background: "linear-gradient(135deg, #f8f9fa 0%, #ffffff 100%)",
            borderRadius: "20px", 
            boxShadow: "0 10px 30px rgba(0, 0, 0, 0.08)",
            border: "1px solid #e9ecef"
          }}>
            <div className="reviews-header" style={{ 
              display: "flex", 
              justifyContent: "space-between", 
              alignItems: "center", 
              marginBottom: "40px", 
              paddingBottom: "20px", 
              borderBottom: "2px solid #f0f2f5"
            }}>
              <h2 style={{ 
                display: "flex", 
                alignItems: "center", 
                gap: "12px", 
                fontSize: "28px", 
                color: "#2d3436", 
                margin: "0"
              }}>
                <span style={{ color: "#ffc107", fontSize: "24px" }}>★</span>
                Customer Reviews
                <span style={{ 
                  background: "#6c5ce7", 
                  color: "white", 
                  padding: "4px 12px", 
                  borderRadius: "20px", 
                  fontSize: "16px", 
                  fontWeight: "600"
                }}>
                  {stats.totalReviews}
                </span>
              </h2>
            </div>

            <div className="reviews-content">
              {/* Rating Summary Card*/}
              {stats.totalReviews > 0 && (
                <div className="rating-summary-card" style={{ 
                  display: "flex", 
                  gap: "60px", 
                  background: "white", 
                  padding: "30px", 
                  borderRadius: "16px", 
                  boxShadow: "0 4px 20px rgba(0, 0, 0, 0.05)",
                  marginBottom: "40px", 
                  border: "1px solid #e9ecef"
                }}>
                  <div className="overall-rating" style={{ 
                    display: "flex", 
                    alignItems: "center", 
                    gap: "24px", 
                    minWidth: "200px" 
                  }}>
                    <div className="rating-big" style={{ 
                      fontSize: "64px", 
                      fontWeight: "800", 
                      color: "#2d3436", 
                      lineHeight: "1" 
                    }}>
                      {stats.averageRating}
                    </div>
                    <div className="rating-details">
                      {renderStars(parseFloat(stats.averageRating), "large")}
                      <p className="rating-subtext" style={{ 
                        color: "#666", 
                        marginTop: "4px", 
                        fontSize: "14px" 
                      }}>
                        Based on {stats.totalReviews} {stats.totalReviews === 1 ? 'review' : 'reviews'}
                      </p>
                    </div>
                  </div>
                  
                  <div className="rating-distribution" style={{ flex: "1" }}>
                    <h4 style={{ margin: "0 0 20px 0", color: "#2d3436", fontSize: "18px" }}>Rating Breakdown</h4>
                    {[5, 4, 3, 2, 1].map(rating => (
                      <RatingProgressBar 
                        key={rating}
                        rating={rating}
                        count={stats.ratingDistribution[rating]}
                        total={stats.totalReviews}
                      />
                    ))}
                  </div>
                </div>
              )}

              {feedbackLoading ? (
                <div className="reviews-loading" style={{ textAlign: "center", padding: "60px 0" }}>
                  <div className="loading-spinner" style={{ 
                    width: "50px", 
                    height: "50px", 
                    border: "3px solid #f3f3f3", 
                    borderTop: "3px solid #6c5ce7", 
                    borderRadius: "50%", 
                    animation: "spin 1s linear infinite", 
                    margin: "0 auto 20px"
                  }}></div>
                  <p>Loading reviews...</p>
                </div>
              ) : feedback.length > 0 ? (
                <>
                  <div className="reviews-scroll-container" style={{ 
                    maxHeight: "600px", 
                    overflowY: "auto", 
                    borderRadius: "12px", 
                    paddingRight: "10px", 
                    marginTop: "20px"
                  }}>
                    <div className="reviews-grid" style={{ display: "flex", flexDirection: "column", gap: "24px" }}>
                      {feedback.map((review) => (
                        <div key={review.id} className="review-card" style={{ 
                          padding: "24px", 
                          borderRadius: "12px", 
                          background: "#fafafa", 
                          border: "1px solid #eee", 
                          transition: "all 0.3s ease" 
                        }}
                        onMouseEnter={(e) => {
                          e.currentTarget.style.transform = "translateY(-4px)";
                          e.currentTarget.style.boxShadow = "0 8px 25px rgba(0, 0, 0, 0.1)";
                          e.currentTarget.style.borderColor = "#e0e0e0";
                        }}
                        onMouseLeave={(e) => {
                          e.currentTarget.style.transform = "translateY(0)";
                          e.currentTarget.style.boxShadow = "none";
                          e.currentTarget.style.borderColor = "#eee";
                        }}
                        >
                          <div className="review-header" style={{ 
                            display: "flex", 
                            justifyContent: "space-between", 
                            alignItems: "flex-start", 
                            marginBottom: "16px" 
                          }}>
                            <div className="reviewer-info" style={{ display: "flex", alignItems: "center", gap: "16px" }}>
                              <div className="reviewer-avatar" style={{ 
                                width: "48px", 
                                height: "48px", 
                                background: "linear-gradient(135deg, #6c5ce7, #a29bfe)", 
                                color: "white", 
                                borderRadius: "50%", 
                                display: "flex", 
                                alignItems: "center", 
                                justifyContent: "center", 
                                fontWeight: "700", 
                                fontSize: "20px" 
                              }}>
                                {review.user_name?.charAt(0).toUpperCase() || 'U'}
                              </div>
                              <div className="reviewer-details">
                                <div className="reviewer-name" style={{ 
                                  fontWeight: "600", 
                                  color: "#2d3436", 
                                  display: "flex", 
                                  alignItems: "center", 
                                  gap: "8px", 
                                  marginBottom: "4px" 
                                }}>
                                  {review.user_name || 'Anonymous User'}
                                </div>
                                <div className="review-date" style={{ color: "#666", fontSize: "14px" }}>
                                  {review.date ? new Date(review.date).toLocaleDateString('en-IN', {
                                    day: 'numeric',
                                    month: 'long',
                                    year: 'numeric'
                                  }) : 'Recent'}
                                </div>
                              </div>
                            </div>
                            <div className="review-rating">
                              {renderStars(review.rating)}
                            </div>
                          </div>

                          <div className="review-body" style={{ marginBottom: "20px" }}>
                            <h4 className="review-title" style={{ 
                              color: "#2d3436", 
                              margin: "0 0 12px 0", 
                              fontSize: "18px" 
                            }}>
                              {review.rating >= 4 ? "Great product!" : 
                               review.rating >= 3 ? "Good product" : 
                               "Could be better"}
                            </h4>
                            <p className="review-comment" style={{ color: "#555", lineHeight: "1.6", margin: "0" }}>
                              {review.comment}
                            </p>
                          </div>
                        </div>
                      ))}
                    </div>
                  </div>
                </>
              ) : (
                <div className="no-reviews" style={{ textAlign: "center", padding: "60px 0" }}>
                  <div className="no-reviews-icon" style={{ fontSize: "64px", color: "#ddd", marginBottom: "20px" }}>
                    💬
                  </div>
                  <h3 style={{ color: "#666", marginBottom: "12px" }}>No reviews yet</h3>
                  <p style={{ color: "#888", marginBottom: "24px" }}>Be the first to review this product!</p>
                </div>
              )}
            </div>
          </div>
        </div>
      </div>
    
      <Footer />

      <style jsx>{`
        @keyframes spin {
          0% { transform: rotate(0deg); }
          100% { transform: rotate(360deg); }
        }
        
        /* Custom scrollbar styling */
        .reviews-scroll-container::-webkit-scrollbar {
          width: 6px;
        }
        
        .reviews-scroll-container::-webkit-scrollbar-track {
          background: #f1f1f1;
          border-radius: 10px;
        }
        
        .reviews-scroll-container::-webkit-scrollbar-thumb {
          background: #c1c1c1;
          border-radius: 10px;
        }
        
        .reviews-scroll-container::-webkit-scrollbar-thumb:hover {
          background: #a8a8a8;
        }
      `}</style>
    </>
  );
}

export default Product_detail;