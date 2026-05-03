import Footer from "./Footer";
import Header from "./Header";
import { Link } from "react-router-dom";
import Top_bar from "./Top_bar";
import { useEffect, useState } from "react";

function Alpha() {
  const [featuredProducts, setFeaturedProducts] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");

  useEffect(() => {
    fetch("http://127.0.0.1:8000/api/products/best-selling-products", {
      headers: {
        "ngrok-skip-browser-warning": "true",
      },
    })
      .then(async (res) => {
        const text = await res.text();
        try {
          return JSON.parse(text);
        } catch {
          throw new Error("API did not return JSON");
        }
      })
      .then((res) => {
        let products = [];
        
        if (Array.isArray(res)) {
          products = res.slice(0, 10);
        } else if (res.data && Array.isArray(res.data)) {
          products = res.data.slice(0, 10);
        } else if (res.products && Array.isArray(res.products)) {
          products = res.products.slice(0, 10);
        } else if (res.items && Array.isArray(res.items)) {
          products = res.items.slice(0, 10);
        } else if (res.bestSelling && Array.isArray(res.bestSelling)) {
          products = res.bestSelling.slice(0, 10);
        }
        
        setFeaturedProducts(products);
        setLoading(false);
        setError("");
      })
      .catch((err) => {
        console.error("API Error:", err);
        setError("Failed to load products. Please try again.");
        setLoading(false);
        setFeaturedProducts([]);
      });
  }, []);

  return (
    <>
      <Top_bar />
      <Header />
      
      {/* Main Content */}
      <main>
        {/* Hero Section */}
        <section className="hero">
          <div className="container">
            <h1>Upgrade Your Computer Experience</h1>
            <p>
              Discover the latest computer accessories, peripherals, and components
              at unbeatable prices. From gaming gear to professional workstations,
              we have everything you need.
            </p>
          
            <Link to='/products' className="btn">Shop Now</Link>
          </div>
        </section>
       
        {/* Featured Products */}
        <section className="container">
          <div
            style={{
              display: "flex",
              justifyContent: "space-between",
              alignItems: "center",
              marginBottom: 30
            }}>
            <h2 className="section-title">Featured Products</h2>
          
            <Link to='/products' style={{ color: "var(--primary)", textDecoration: "none", fontWeight: 600}}>
              View All <i className="fas fa-arrow-right" />
            </Link>
          </div>
          
          {loading ? (
            <div style={{ 
              textAlign: "center", 
              padding: "60px 20px",
              display: "flex",
              flexDirection: "column",
              alignItems: "center",
              justifyContent: "center",
              minHeight: "300px"
            }}>
              <div style={{
                width: "50px",
                height: "50px",
                border: "3px solid #f3f3f3",
                borderTop: "3px solid #007bff",
                borderRadius: "50%",
                animation: "spin 1s linear infinite",
                marginBottom: "20px"
              }}></div>
              <h3 style={{ color: "#333", marginBottom: "10px" }}>Loading Featured Products...</h3>
              <p style={{ color: "#666" }}>Please wait while we fetch the best products for you</p>
            </div>
          ) : error ? (
            <div style={{ 
              textAlign: "center", 
              padding: "60px 20px",
              background: "#fff8f8",
              borderRadius: "8px",
              border: "1px solid #ffebee"
            }}>
              <div style={{ fontSize: "48px", color: "#ff6b6b", marginBottom: "20px" }}>⚠️</div>
              <h3 style={{ color: "#d32f2f", marginBottom: "10px" }}>Unable to Load Products</h3>
              <p style={{ color: "#666", marginBottom: "20px" }}>{error}</p>
              <button 
                onClick={() => window.location.reload()}
                style={{
                  padding: "10px 25px",
                  background: "#007bff",
                  color: "#fff",
                  border: "none",
                  borderRadius: "4px",
                  cursor: "pointer",
                  fontSize: "14px",
                  transition: "background 0.2s"
                }}
                onMouseEnter={(e) => e.target.style.background = "#0056b3"}
                onMouseLeave={(e) => e.target.style.background = "#007bff"}
              >
                Try Again
              </button>
            </div>
          ) : featuredProducts.length === 0 ? (
            <div style={{ 
              textAlign: "center", 
              padding: "60px 20px",
              background: "#f8f9fa",
              borderRadius: "8px"
            }}>
              <div style={{ fontSize: "48px", color: "#ddd", marginBottom: "20px" }}>📦</div>
              <h3 style={{ color: "#666", marginBottom: "10px" }}>No Featured Products Available</h3>
              <p style={{ color: "#888", marginBottom: "20px" }}>Check back later for featured products</p>
              <Link to='/products' style={{ textDecoration: "none" }}>
                <button
                  style={{
                    padding: "10px 25px",
                    background: "#007bff",
                    color: "#fff",
                    border: "none",
                    borderRadius: "4px",
                    cursor: "pointer",
                    fontSize: "14px",
                    transition: "background 0.2s"
                  }}
                  onMouseEnter={(e) => e.target.style.background = "#0056b3"}
                  onMouseLeave={(e) => e.target.style.background = "#007bff"}
                >
                  Browse All Products
                </button>
              </Link>
            </div>
          ) : (
            <>
              <div className="products-grid">
                {featuredProducts.slice(0, 10).map((product, index) => (
                  <div className="product-card" key={product.id || product._id || index}>
                    <div className="product-img" style={{ 
                      position: "relative", 
                      overflow: "hidden",
                      height: "250px",
                      backgroundColor: "#f8f9fa",
                      display: "flex",
                      alignItems: "center",
                      justifyContent: "center"
                    }}>
                      <img
                        src={product.image}
                        alt={product.name}
                        style={{
                          width: "100%",
                          height: "100%",
                          objectFit: "contain",
                          padding: "15px",
                          transition: "transform 0.3s ease"
                        }}
                        onError={(e) => {
                          
                          e.target.src = "https://images.unsplash.com/photo-1541140532154-b024d705b90a?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80";
                        }}
                      />
                    </div>
                    
                    <div className="product-content">
                      <div className="product-category">
                        {product.category?.name || product.category || "Category"}
                      </div>
                      <h3 className="product-title">
                        <Link to={`/product_detail/${product.id || product._id || index}`}>
                          {product.name || "Product Name"}
                        </Link>
                      </h3>
                  
                      <div className="product-price ">
                        <div className="price" style={{ marginLeft: "0px" }}>
                          ₹{(product.price || 0).toLocaleString('en-IN', {
                            minimumFractionDigits: 0,
                            maximumFractionDigits: 0
                          })}
                        </div>
                        
                      </div>
                    </div>
                  </div>
                ))}
              </div>
              
              <div style={{ 
                textAlign: "center", 
                marginTop: "20px", 
                color: "#666",
                fontSize: "14px"
              }}>
                Showing {Math.min(featuredProducts.length, 10)} featured products
              </div>
            </>
          )}
        </section>
        
        {/* Features Section */}
        <section className="container">
          <div className="features">
            <div className="feature">
              <div className="feature-icon">
                <i className="fas fa-shipping-fast" />
              </div>
              <h3>Free Shipping</h3>
              <p>
             100% Free Delivery on Every Order – No Hidden Charges!
              </p>
            </div>
            <div className="feature">
              <div className="feature-icon">
                <i className="fas fa-shield-alt" />
              </div>
              <h3>Secure Payment</h3>
              <p>
                100% secure payment with SSL encryption. Your data is protected.
              </p>
            </div>
            <div className="feature">
              <div className="feature-icon">
                <i className="fas fa-headset" />
              </div>
              <h3>24/7 Support</h3>
              <p>Round-the-clock customer support to assist you anytime.</p>
            </div>
          </div>
        </section>
      </main>

      <Footer />

      <style jsx>{`
        @keyframes spin {
          0% { transform: rotate(0deg); }
          100% { transform: rotate(360deg); }
        }
        
        .products-grid {
          display: grid;
          grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
          gap: 25px;
          margin-top: 20px;
        }
        
        .product-card {
          background: #fff;
          border-radius: 8px;
          overflow: hidden;
          box-shadow: 0 2px 10px rgba(0,0,0,0.05);
          transition: transform 0.3s, box-shadow 0.3s;
          height: 100%;
          display: flex;
          flex-direction: column;
        }
        
        .product-card:hover {
          transform: translateY(-5px);
          box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .product-content {
          padding: 15px;
          flex: 1;
          display: flex;
          flex-direction: column;
        }
        
        .product-category {
          font-size: 12px;
          color: #666;
          margin-bottom: 8px;
          text-transform: uppercase;
          letter-spacing: 0.5px;
        }
        
        .product-title {
          font-size: 16px;
          font-weight: 500;
          margin-bottom: 12px;
          line-height: 1.4;
          flex: 1;
        }
        
        .product-title a {
          color: #333;
          text-decoration: none;
          transition: color 0.2s;
        }
        
        .product-title a:hover {
          color: #007bff;
        }
        
        .product-price {
          display: flex;
          align-items: center;
          justify-content: space-between;
          margin-top: auto;
        }
        
        .price {
          font-size: 18px;
          font-weight: 600;
          color: #2ecc71;
        }
      `}</style>
    </>
  );
}

export default Alpha;