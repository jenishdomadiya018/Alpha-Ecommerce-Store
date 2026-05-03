import Footer from "./Footer";
import Header from "./Header";
import { Link, useNavigate } from "react-router-dom";
import Top_bar from "./Top_bar";
import { useEffect, useState } from "react";

const API_BASE = "http://127.0.0.1:8000/api";

function Wishlist() {
  const navigate = useNavigate();
  const token = localStorage.getItem("auth_token");

  const [data, setData] = useState([]);
  const [loading, setLoading] = useState(!!token);
  const [error, setError] = useState(!token ? "Please login to view your wishlist" : "");

  /*  GET wishlist products */
  useEffect(() => {
    if (!token) {
      return;
    }

    fetch(`${API_BASE}/wishlist`, {
      method: "GET",
      headers: {
        Authorization: `Bearer ${token}`,
        "ngrok-skip-browser-warning": "true",
      },
    })
      .then((res) => {
        if (res.status === 401) {
        
          localStorage.removeItem("auth_token");
          setError("Your session has expired. Please login again.");
          setLoading(false);
          return Promise.reject("Unauthorized");
        }
        return res.json();
      })
      .then((res) => {
        const products = Array.isArray(res)
          ? res
          : Array.isArray(res.data)
          ? res.data
          : [];

        setData(products);
        setLoading(false);
        setError("");
      })
      .catch((err) => {
        console.error(err);
        if (err !== "Unauthorized") {
          setError("Failed to load wishlist");
        }
        setLoading(false);
      });
  }, [token]);

  /*  ADD to cart from wishlist */
  const addToCart = async (productId) => {
    if (!token) {
      alert("Please login to add items to cart");
      navigate("/login");
      return;
    }

    try {
      const res = await fetch(`${API_BASE}/cart/add`, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
          Authorization: `Bearer ${token}`,
          "ngrok-skip-browser-warning": "true",
        },
        body: JSON.stringify({
          product_id: productId,
        }),
      });

      const data = await res.json();
      alert(data.message || "Added to cart");
    } catch (err) {
      console.error(err);
      alert("Failed to add to cart");
    }
  };

  /*  REMOVE from wishlist */
  const removeFromWishlist = async (productId) => {
    if (!token) {
      alert("Please login to manage your wishlist");
      navigate("/login");
      return;
    }

    try {
      const res = await fetch(`${API_BASE}/wishlist/remove/${productId}`, {
        method: "DELETE",
        headers: {
          Authorization: `Bearer ${token}`,
        },
      });

      if (res.ok) {
        setData(prevData => prevData.filter((item) => item.product.id !== productId));
      } else {
        alert("Failed to remove item");
      }
    } catch (err) {
      console.error(err);
      alert("Failed to remove item");
    }
  };

  /*  CLEAR entire wishlist */
  const clearWishlist = async () => {
    if (!token) {
      alert("Please login to manage your wishlist");
      navigate("/login");
      return;
    }

    if (!window.confirm("Are you sure you want to clear your entire wishlist?")) {
      return;
    }

    try {
      const res = await fetch(`${API_BASE}/wishlist/clear`, {
        method: "DELETE",
        headers: {
          Authorization: `Bearer ${token}`,
        },
      });

      if (res.ok) {
        setData([]);
        alert("Wishlist cleared successfully");
      } else {
        alert("Failed to clear wishlist");
      }
    } catch (err) {
      console.error(err);
      alert("Failed to clear wishlist");
    }
  };

  if (loading) {
    return (
      <>
        <Top_bar />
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
            <h3 style={{ color: "#333", marginBottom: "10px" }}>Loading Your Wishlist...</h3>
            <p style={{ color: "#666" }}>Please wait while we fetch your saved items</p>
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
      <Top_bar />
      <Header />

      {/* Wishlist Content */}
      <div className="container">
        <div className="wishlist-container">
          {/* Sidebar */}
          <div className="account-sidebar">
            <h3>My Account</h3>
            <ul className="account-nav">
              <li><Link to="/account"><i className="fas fa-user-circle" /> Account Overview</Link></li>
              <li><Link to="/order_history"><i className="fas fa-history" /> Order History</Link></li>
              <li className="active"><Link to="/wishlist"><i className="fas fa-heart" /> Wishlist</Link></li>
              <li><Link to="/change_password"><i className="fas fa-key" /> Change Password</Link></li>
              <li>
                {token ? (
                  <Link to='/home' 
                    onClick={() => {
                      localStorage.clear();
                      navigate("/login");
                    }}
                    style={{ color: "#dc3545" }}
                  >
                    <i className="fas fa-sign-out-alt" /> Logout
                  </Link>
                ) : (
                  <Link to="/login" style={{ color: "var(--secondary)" }}>
                    <i className="fas fa-sign-in-alt" />
                    Login
                  </Link>
                )}
              </li>
            </ul>
          </div>

          {/* Wishlist Items */}
          <div className="wishlist-content">
            <div className="wishlist-header" style={{ 
              display: "flex", 
              justifyContent: "space-between", 
              alignItems: "center",
              marginBottom: "20px"
            }}>
              <h1 style={{ display: "flex", alignItems: "center", gap: "10px" }}>
                <i className="fas fa-heart" style={{ color: "#dc3545" }} /> 
                My Wishlist
                {data.length > 0 && (
                  <span style={{ 
                    background: "#e9ecef", 
                    color: "#666", 
                    padding: "2px 10px", 
                    borderRadius: "20px", 
                    fontSize: "14px", 
                    marginLeft: "10px" 
                  }}>
                    {data.length} {data.length === 1 ? 'item' : 'items'}
                  </span>
                )}
              </h1>
              
              {data.length > 0 && (
                <button 
                  onClick={clearWishlist}
                  style={{
                    background: "none",
                    border: "1px solid #dc3545",
                    color: "#dc3545",
                    padding: "8px 16px",
                    borderRadius: "4px",
                    cursor: "pointer",
                    fontSize: "14px",
                    display: "flex",
                    alignItems: "center",
                    gap: "8px",
                    transition: "all 0.2s"
                  }}
                  onMouseEnter={(e) => {
                    e.target.style.background = "#dc3545";
                    e.target.style.color = "#fff";
                  }}
                  onMouseLeave={(e) => {
                    e.target.style.background = "none";
                    e.target.style.color = "#dc3545";
                  }}
                >
                  <i className="fas fa-trash" />
                  Clear All
                </button>
              )}
            </div>

            {error ? (
              <div className="empty-wishlist">
                <i
                  className="fas fa-exclamation-circle"
                  style={{ fontSize: "4rem", color: "#ff6b6b", marginBottom: "20px" }}
                />
                <h2>{error}</h2>
                <p style={{ marginBottom: "20px", color: "#666" }}>
                  Login to save items you love and access them anytime
                </p>
                <Link
                  to="/login"
                  className="btn"
                  style={{
                    marginRight: "10px",
                    padding: "12px 24px",
                    fontSize: "16px"
                  }}
                >
                  <i className="fas fa-sign-in-alt" style={{ marginRight: "8px" }} />
                  Login
                </Link>
                <Link
                  to="/products"
                  className="btn"
                  style={{
                    background: "#666",
                    padding: "12px 24px",
                    fontSize: "16px"
                  }}
                >
                  <i className="fas fa-shopping-bag" style={{ marginRight: "8px" }} />
                  Continue Shopping
                </Link>
              </div>
            ) : data.length === 0 ? (
              <div className="empty-wishlist" style={{ 
                textAlign: "center", 
                padding: "60px 20px",
                background: "#fff",
                borderRadius: "8px",
                boxShadow: "0 2px 10px rgba(0,0,0,0.05)"
              }}>
                <i className="fas fa-heart" style={{ fontSize: "4rem", color: "#ddd", marginBottom: "20px" }} />
                <h2 style={{ color: "#333", marginBottom: "15px" }}>Your wishlist is empty</h2>
                <p style={{ color: "#666", marginBottom: "20px" }}>Save your favorite products here for easy access later</p>
              </div>
            ) : (
              <>
                <div className="wishlist-items" style={{
                  display: "grid",
                  gridTemplateColumns: "repeat(auto-fill, minmax(250px, 1fr))",
                  gap: "25px",
                  marginTop: "20px"
                }}>
                  {data.map((pdata) => (
                    <div className="product-card" key={pdata.product.id} style={{
                      background: "#fff",
                      borderRadius: "8px",
                      overflow: "hidden",
                      boxShadow: "0 2px 10px rgba(0,0,0,0.05)",
                      transition: "transform 0.3s, box-shadow 0.3s",
                      height: "100%",
                      display: "flex",
                      flexDirection: "column"
                    }}
                    onMouseEnter={(e) => {
                      e.currentTarget.style.transform = "translateY(-5px)";
                      e.currentTarget.style.boxShadow = "0 5px 20px rgba(0,0,0,0.1)";
                    }}
                    onMouseLeave={(e) => {
                      e.currentTarget.style.transform = "translateY(0)";
                      e.currentTarget.style.boxShadow = "0 2px 10px rgba(0,0,0,0.05)";
                    }}
                    >
                      <div className="product-img" style={{
                        height: "200px",
                        overflow: "hidden",
                        display: "flex",
                        alignItems: "center",
                        justifyContent: "center",
                        backgroundColor: "#f8f9fa",
                        position: "relative"
                      }}>
                        <img 
                          src={pdata.product.image} 
                          alt={pdata.product.name} 
                          style={{
                            width: "100%",
                            height: "100%",
                            objectFit: "contain",
                            padding: "15px",
                            transition: "transform 0.3s ease"
                          }}
                          onMouseEnter={(e) => e.target.style.transform = "scale(1.05)"}
                          onMouseLeave={(e) => e.target.style.transform = "scale(1)"}
                        />
                        <div className="product-actions" style={{
                          position: "absolute",
                          top: "10px",
                          right: "10px",
                          display: "flex",
                          gap: "5px"
                        }}>
                          <button 
                            className="product-action" 
                            onClick={() => removeFromWishlist(pdata.product.id)}
                            style={{
                              background: "rgba(255, 255, 255, 0.9)",
                              border: "none",
                              width: "36px",
                              height: "36px",
                              borderRadius: "50%",
                              display: "flex",
                              alignItems: "center",
                              justifyContent: "center",
                              cursor: "pointer",
                              fontSize: "14px",
                              color: "#dc3545",
                              transition: "all 0.2s",
                              boxShadow: "0 2px 5px rgba(0,0,0,0.1)"
                            }}
                            onMouseEnter={(e) => {
                              e.target.style.background = "#dc3545";
                              e.target.style.color = "#fff";
                            }}
                            onMouseLeave={(e) => {
                              e.target.style.background = "rgba(255, 255, 255, 0.9)";
                              e.target.style.color = "#dc3545";
                            }}
                          >
                            <i className="fas fa-trash" />
                          </button>
                        </div>
                      </div>

                      <div className="product-content" style={{
                        padding: "20px",
                        flex: 1,
                        display: "flex",
                        flexDirection: "column"
                      }}>
                        <h3 className="product-title" style={{
                          fontSize: "16px",
                          fontWeight: "500",
                          marginBottom: "10px",
                          lineHeight: "1.4",
                          color: "#333"
                        }}>
                          {pdata.product.name}
                        </h3>
                        
                        <div className="product-price" style={{
                          fontSize: "18px",
                          fontWeight: "600",
                          color: "#2ecc71",
                          marginBottom: "15px"
                        }}>
                          ₹{pdata.product.price?.toLocaleString('en-IN')}
                        </div>

                        <div style={{ marginTop: "auto", display: "flex", flexDirection: "column", gap: "10px" }}>
                          <button 
                            className="add-to-cart-btn" 
                            onClick={() => addToCart(pdata.product.id)}
                            style={{
                              width: "100%",
                              background: "#007bff",
                              color: "#fff",
                              border: "none",
                              padding: "12px",
                              borderRadius: "4px",
                              cursor: "pointer",
                              fontSize: "14px",
                              fontWeight: "600",
                              display: "flex",
                              alignItems: "center",
                              justifyContent: "center",
                              gap: "8px",
                              transition: "background 0.2s"
                            }}
                            onMouseEnter={(e) => e.target.style.background = "#0056b3"}
                            onMouseLeave={(e) => e.target.style.background = "#007bff"}
                          >
                            <i className="fas fa-cart-plus" /> 
                            Add To Cart
                          </button>
                          
                          <Link 
                            to={`/product_detail/${pdata.product.id}`}
                            style={{
                              width: "100%",
                              background: "#f8f9fa",
                              color: "#333",
                              border: "1px solid #ddd",
                              padding: "12px",
                              borderRadius: "4px",
                              cursor: "pointer",
                              fontSize: "14px",
                              fontWeight: "600",
                              display: "flex",
                              alignItems: "center",
                              justifyContent: "center",
                              gap: "8px",
                              textDecoration: "none",
                              transition: "all 0.2s"
                            }}
                            onMouseEnter={(e) => {
                              e.target.style.background = "#e9ecef";
                              e.target.style.borderColor = "#007bff";
                              e.target.style.color = "#007bff";
                            }}
                            onMouseLeave={(e) => {
                              e.target.style.background = "#f8f9fa";
                              e.target.style.borderColor = "#ddd";
                              e.target.style.color = "#333";
                            }}
                          >
                            <i className="fas fa-eye" /> 
                            View Details
                          </Link>
                        </div>
                      </div>
                    </div>
                  ))}
                </div>
                
                <div style={{ 
                  marginTop: "30px", 
                  textAlign: "center", 
                  color: "#666",
                  fontSize: "14px"
                }}>
                  You have {data.length} {data.length === 1 ? 'item' : 'items'} in your wishlist
                </div>
              </>
            )}
          </div>
        </div>
      </div>

      <Footer/>
    </>
  );
}
export default Wishlist;