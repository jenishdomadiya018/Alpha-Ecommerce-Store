import Footer from "./Footer";
import Header from "./Header";
import { Link, useLocation } from "react-router-dom";
import Top_bar from "./Top_bar";
import { useEffect, useState, useMemo } from "react";

function Products() {
  const [data, setData] = useState([]);
  const [filteredData, setFilteredData] = useState([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState("");
  const [selectedCategory, setSelectedCategory] = useState("All");
  const [priceRange, setPriceRange] = useState([0, 500000]);
  const [categories, setCategories] = useState([]);
  const [isDropdownOpen, setIsDropdownOpen] = useState(false);
  const [maxPrice, setMaxPrice] = useState(500000);
  const [searchQuery, setSearchQuery] = useState("");
  const [liveSearchInput, setLiveSearchInput] = useState("");

  const location = useLocation();

  useEffect(() => {
    const params = new URLSearchParams(location.search);
    const search = params.get("search");
    if (search) {
      setSearchQuery(search);
      setLiveSearchInput(search);
    }
  }, [location]);

  useEffect(() => {
    fetch("http://127.0.0.1:8000/api/products", {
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
        const products = Array.isArray(res.data) ? res.data : [];
        setData(products);
        
        const categorySet = new Set();
        let highestPrice = 0;
        
        products.forEach(product => {
          if (product.category?.name) {
            categorySet.add(product.category.name);
          }
          if (product.price > highestPrice) {
            highestPrice = product.price;
          }
        });
        
        const uniqueCategories = ["All", ...Array.from(categorySet)];
        setCategories(uniqueCategories);
        
        setMaxPrice(Math.max(500000, highestPrice + 10000));
        setPriceRange([0, Math.max(500000, highestPrice + 10000)]);
        
        setLoading(false);
      })
      .catch((err) => {
        setError(err.message);
        setLoading(false);
      });
  }, []);

  useEffect(() => {
    const timer = setTimeout(() => {
      setSearchQuery(liveSearchInput);
    
      if (liveSearchInput.trim()) {
        window.history.replaceState({}, "", `/products?search=${encodeURIComponent(liveSearchInput)}`);
      } else {
        window.history.replaceState({}, "", "/products");
      }
    }, 300); 

    return () => clearTimeout(timer);
  }, [liveSearchInput]);

  const filteredProducts = useMemo(() => {
    if (!data.length) return [];

    let filtered = [...data];

    if (searchQuery.trim()) {
      const query = searchQuery.toLowerCase().trim();
      filtered = filtered.filter(product => {
     
        if (product.name?.toLowerCase().includes(query)) return true;
        
   
        if (product.category?.name?.toLowerCase().includes(query)) return true;
        
       
        if (product.description?.toLowerCase().includes(query)) return true;
        
     
        if (product.brand?.toLowerCase().includes(query)) return true;
        
        return false;
      });
    }

    if (selectedCategory !== "All") {
      filtered = filtered.filter(product => 
        product.category?.name === selectedCategory
      );
    }

    filtered = filtered.filter(product => 
      product.price >= priceRange[0] && product.price <= priceRange[1]
    );

    return filtered;
  }, [data, searchQuery, selectedCategory, priceRange]);

  useEffect(() => {
    setFilteredData(filteredProducts);
  }, [filteredProducts]);

  const resetFilters = () => {
    setSelectedCategory("All");
    setPriceRange([0, maxPrice]);
    setSearchQuery("");
    setLiveSearchInput("");
    window.history.replaceState({}, "", "/products");
    setIsDropdownOpen(false);
  };

  const handleCategorySelect = (category) => {
    setSelectedCategory(category);
    setIsDropdownOpen(false);
  };

  const handlePriceInputChange = (index, value) => {
    const newPriceRange = [...priceRange];
    newPriceRange[index] = parseInt(value) || 0;
    
    if (index === 0 && newPriceRange[0] > newPriceRange[1]) {
      newPriceRange[1] = newPriceRange[0];
    } else if (index === 1 && newPriceRange[1] < newPriceRange[0]) {
      newPriceRange[0] = newPriceRange[1];
    }
    
    setPriceRange(newPriceRange);
  };

  const clearSearch = () => {
    setSearchQuery("");
    setLiveSearchInput("");
    window.history.replaceState({}, "", "/products");
  };

  const handleLiveSearchChange = (e) => {
    setLiveSearchInput(e.target.value);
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
            <h3 style={{ color: "#333", marginBottom: "10px" }}>Loading Products...</h3>
            <p style={{ color: "#666" }}>Please wait while we fetch the products</p>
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

  if (error) {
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
          <div style={{ 
            textAlign: "center", 
            padding: "40px", 
            maxWidth: "500px" 
          }}>
            <div style={{ fontSize: "48px", color: "#dc3545", marginBottom: "20px" }}>⚠️</div>
            <h2 style={{ color: "#dc3545", marginBottom: "15px" }}>Error Loading Products</h2>
            <p style={{ color: "#666", marginBottom: "20px" }}>{error}</p>
            <button 
              onClick={() => window.location.reload()}
              style={{
                padding: "10px 25px",
                background: "#dc3545",
                color: "#fff",
                border: "none",
                borderRadius: "4px",
                cursor: "pointer",
                fontSize: "14px",
                transition: "background 0.2s"
              }}
              onMouseEnter={(e) => e.target.style.background = "#c82333"}
              onMouseLeave={(e) => e.target.style.background = "#dc3545"}
            >
              Try Again
            </button>
          </div>
        </main>
        <Footer />
      </>
    );
  }

  return (
    <>
      <Top_bar />
      <Header />

      {/* Main Content */}
      <main style={{ backgroundColor: "#f8f9fa", minHeight: "80vh" }}>
        <section className="container" style={{ padding: "30px 20px" }}>
          <div
            style={{
              display: "flex",
              justifyContent: "space-between",
              alignItems: "center",
              marginBottom: 30,
              flexWrap: "wrap",
              gap: "15px"
            }}
          >
            <h2 className="section-title" style={{ margin: 0, color: "#333", fontSize: "28px" }}>Products</h2>
            
      
            <div style={{ 
              position: "relative", 
              minWidth: "300px",
              flex: 1,
              maxWidth: "500px"
            }}>
              <div className="search-bar" style={{ margin: 0 }}>
                <input
                  type="text"
                  placeholder="Search products by name, category, description..."
                  value={liveSearchInput}
                  onChange={handleLiveSearchChange}
                  style={{
                    width: "100%",
                    padding: "12px 45px 12px 15px",
                    borderRadius: "25px",
                    border: "1px solid #ddd",
                    fontSize: "14px",
                    transition: "all 0.3s ease",
                    backgroundColor: "#fff"
                  }}
                  onFocus={(e) => e.target.style.borderColor = "#007bff"}
                  onBlur={(e) => e.target.style.borderColor = "#ddd"}
                />
                <button 
                  type="button"
                  style={{
                    position: "absolute",
                    right: "10px",
                    top: "50%",
                    transform: "translateY(-50%)",
                    background: "none",
                    border: "none",
                    cursor: "pointer",
                    color: "#666",
                    fontSize: "16px"
                  }}
                >
                  <i className="fas fa-search" />
                </button>
                
                {liveSearchInput && (
                  <button
                    onClick={clearSearch}
                    style={{
                      position: "absolute",
                      right: "40px",
                      top: "50%",
                      transform: "translateY(-50%)",
                      background: "none",
                      border: "none",
                      cursor: "pointer",
                      color: "#999",
                      fontSize: "18px",
                      padding: "0 5px"
                    }}
                    onMouseEnter={(e) => e.target.style.color = "#333"}
                    onMouseLeave={(e) => e.target.style.color = "#999"}
                    title="Clear search"
                  >
                    ✕
                  </button>
                )}
              </div>
              
              {liveSearchInput.trim() && filteredData.length > 0 && (
                <div style={{
                  position: "absolute",
                  top: "100%",
                  left: 0,
                  right: 0,
                  background: "#fff",
                  border: "1px solid #ddd",
                  borderRadius: "0 0 8px 8px",
                  boxShadow: "0 4px 12px rgba(0,0,0,0.1)",
                  zIndex: 1000,
                  marginTop: "5px",
                  maxHeight: "300px",
                  overflowY: "auto"
                }}>
                  <div style={{
                    padding: "10px 15px",
                    fontSize: "12px",
                    color: "#666",
                    borderBottom: "1px solid #f0f0f0",
                    background: "#f8f9fa"
                  }}>
                    Found {filteredData.length} products
                  </div>
                  {filteredData.slice(0, 5).map((product) => (
                    <div
                      key={product.id}
                      style={{
                        padding: "10px 15px",
                        borderBottom: "1px solid #f0f0f0",
                        cursor: "pointer",
                        transition: "background 0.2s"
                      }}
                      onMouseEnter={(e) => e.target.style.background = "#f5f5f5"}
                      onMouseLeave={(e) => e.target.style.background = "#fff"}
                      onClick={() => window.location.href = `/product_detail/${product.id}`}
                    >
                      <div style={{ 
                        display: "flex", 
                        alignItems: "center", 
                        gap: "10px" 
                      }}>
                        <div style={{
                          width: "40px",
                          height: "40px",
                          overflow: "hidden",
                          display: "flex",
                          alignItems: "center",
                          justifyContent: "center",
                          backgroundColor: "#f8f9fa",
                          borderRadius: "4px"
                        }}>
                          <img 
                            src={product.image} 
                            alt={product.name}
                            style={{
                              width: "100%",
                              height: "100%",
                              objectFit: "contain",
                              padding: "2px"
                            }}
                          />
                        </div>
                        <div>
                          <div style={{ 
                            fontSize: "14px", 
                            fontWeight: "500",
                            color: "#333"
                          }}>
                            {product.name}
                          </div>
                          <div style={{ 
                            fontSize: "12px", 
                            color: "#666",
                            marginTop: "2px"
                          }}>
                            {product.category?.name} • ₹{product.price.toLocaleString('en-IN')}
                          </div>
                        </div>
                      </div>
                    </div>
                  ))}
                  {filteredData.length > 5 && (
                    <div style={{
                      padding: "10px 15px",
                      textAlign: "center",
                      fontSize: "12px",
                      color: "#007bff",
                      background: "#f8f9fa"
                    }}>
                      + {filteredData.length - 5} more products
                    </div>
                  )}
                </div>
              )}
            </div>
            
            <div style={{ display: "flex", alignItems: "center", gap: "10px" }}>
              <span style={{ fontSize: "14px", color: "#666" }}>
                {searchQuery ? 'Search results:' : 'Showing'} {filteredData.length} products
              </span>
            </div>
          </div>

          {searchQuery && (
            <div style={{
              padding: "10px 15px",
              background: "#e7f3ff",
              borderRadius: "6px",
              marginBottom: "20px",
              borderLeft: "4px solid #007bff",
              display: "flex",
              justifyContent: "space-between",
              alignItems: "center"
            }}>
              <div>
                <span style={{ fontSize: "14px", color: "#333" }}>
                  <i className="fas fa-search" style={{ marginRight: "8px" }} />
                  Showing results for: <strong>"{searchQuery}"</strong>
                </span>
                {filteredData.length > 0 && (
                  <span style={{ 
                    fontSize: "12px", 
                    color: "#666",
                    marginLeft: "15px"
                  }}>
                    Found {filteredData.length} matching products
                  </span>
                )}
              </div>
              <button 
                onClick={clearSearch}
                style={{
                  background: "none",
                  border: "none",
                  color: "#666",
                  cursor: "pointer",
                  fontSize: "14px",
                  padding: "5px 10px",
                  borderRadius: "4px",
                  transition: "all 0.2s"
                }}
                onMouseEnter={(e) => {
                  e.target.style.background = "#ffebee";
                  e.target.style.color = "#d32f2f";
                }}
                onMouseLeave={(e) => {
                  e.target.style.background = "none";
                  e.target.style.color = "#666";
                }}
              >
                <i className="fas fa-times" style={{ marginRight: "5px" }} />
                Clear Search
              </button>
            </div>
          )}

          <div style={{ display: "flex", gap: "20px" }}>
          
            <aside style={{ 
              width: "250px", 
              flexShrink: 0,
              background: "#fff",
              padding: "20px",
              borderRadius: "8px",
              boxShadow: "0 2px 10px rgba(0,0,0,0.05)",
              height: "fit-content"
            }}>
              <div style={{ 
                display: "flex", 
                justifyContent: "space-between", 
                alignItems: "center",
                marginBottom: "30px" 
              }}>
                <h3 style={{ margin: 0, fontSize: "18px", color: "#333" }}>Filters</h3>
                <button 
                  onClick={resetFilters}
                  style={{
                    background: "none",
                    border: "none",
                    color: "#666",
                    cursor: "pointer",
                    fontSize: "14px",
                    textDecoration: "underline",
                    padding: "5px"
                  }}
                  onMouseEnter={(e) => e.target.style.color = "#007bff"}
                  onMouseLeave={(e) => e.target.style.color = "#666"}
                >
                  Reset All
                </button>
              </div>

              <div style={{ marginBottom: "25px" }}>
                <h4 style={{ marginBottom: "10px", fontSize: "16px", color: "#333" }}>Category</h4>
                <div style={{ position: "relative" }}>
                  <div
                    onClick={() => setIsDropdownOpen(!isDropdownOpen)}
                    style={{
                      padding: "10px 15px",
                      border: "1px solid #ddd",
                      borderRadius: "4px",
                      cursor: "pointer",
                      display: "flex",
                      justifyContent: "space-between",
                      alignItems: "center",
                      background: "#f9f9f9"
                    }}
                  >
                    <span>{selectedCategory}</span>
                    <i 
                      className={`fas fa-chevron-${isDropdownOpen ? "up" : "down"}`} 
                      style={{ fontSize: "12px", color: "#666" }}
                    />
                  </div>
                  
                  {isDropdownOpen && (
                    <div style={{
                      position: "absolute",
                      top: "100%",
                      left: 0,
                      right: 0,
                      background: "#fff",
                      border: "1px solid #ddd",
                      borderRadius: "4px",
                      boxShadow: "0 4px 12px rgba(0,0,0,0.1)",
                      zIndex: 100,
                      maxHeight: "200px",
                      overflowY: "auto",
                      marginTop: "5px"
                    }}>
                      {categories.map((category, index) => (
                        <div
                          key={index}
                          onClick={() => handleCategorySelect(category)}
                          style={{
                            padding: "10px 15px",
                            cursor: "pointer",
                            borderBottom: "1px solid #f0f0f0",
                            background: selectedCategory === category ? "#f0f0f0" : "#fff",
                            transition: "background 0.2s"
                          }}
                          onMouseEnter={(e) => e.target.style.background = "#f5f5f5"}
                          onMouseLeave={(e) => e.target.style.background = selectedCategory === category ? "#f0f0f0" : "#fff"}
                        >
                          {category}
                        </div>
                      ))}
                    </div>
                  )}
                </div>
              </div>

              <div>
                <h4 style={{ marginBottom: "10px", fontSize: "16px", color: "#333" }}>
                  Price Range
                </h4>
                
                <div style={{ 
                  display: "flex", 
                  gap: "10px",
                  marginBottom: "15px"
                }}>
                  <div style={{ flex: 1 }}>
                    <label style={{ fontSize: "12px", color: "#666", marginBottom: "5px", display: "block" }}>
                      Min Price
                    </label>
                    <input
                      type="number"
                      min="0"
                      max={maxPrice}
                      value={priceRange[0]}
                      onChange={(e) => handlePriceInputChange(0, e.target.value)}
                      style={{
                        width: "100%",
                        padding: "8px",
                        border: "1px solid #ddd",
                        borderRadius: "4px",
                        fontSize: "14px"
                      }}
                    />
                  </div>
                  <div style={{ flex: 1 }}>
                    <label style={{ fontSize: "12px", color: "#666", marginBottom: "5px", display: "block" }}>
                      Max Price
                    </label>
                    <input
                      type="number"
                      min="0"
                      max={maxPrice}
                      value={priceRange[1]}
                      onChange={(e) => handlePriceInputChange(1, e.target.value)}
                      style={{
                        width: "100%",
                        padding: "8px",
                        border: "1px solid #ddd",
                        borderRadius: "4px",
                        fontSize: "14px"
                      }}
                    />
                  </div>
                </div>
                
                <div style={{ padding: "0 5px" }}>
                  <input
                    type="range"
                    min="0"
                    max={maxPrice}
                    step="1000"
                    value={priceRange[1]}
                    onChange={(e) => setPriceRange([priceRange[0], parseInt(e.target.value)])}
                    style={{ width: "100%" }}
                  />
                  <div style={{ 
                    display: "flex", 
                    justifyContent: "space-between",
                    marginTop: "5px",
                    fontSize: "12px",
                    color: "#666"
                  }}>
                    <span>₹0</span>
                    <span>₹{maxPrice.toLocaleString('en-IN')}</span>
                  </div>
                  <div style={{ 
                    textAlign: "center",
                    marginTop: "10px",
                    fontSize: "14px",
                    fontWeight: "500",
                    color: "#333"
                  }}>
                    Current Range: ₹{priceRange[0].toLocaleString('en-IN')} - ₹{priceRange[1].toLocaleString('en-IN')}
                  </div>
                </div>
              </div>

              {searchQuery && (
                <div style={{
                  marginTop: "20px",
                  padding: "10px",
                  background: "#f8f9fa",
                  borderRadius: "4px",
                  fontSize: "13px",
                  color: "#666",
                  borderLeft: "3px solid #007bff"
                }}>
                  <div style={{ display: "flex", alignItems: "center", gap: "5px" }}>
                    <i className="fas fa-search" style={{ fontSize: "11px" }} />
                    <strong>Live Search Active</strong>
                  </div>
                  <div style={{ marginTop: "5px" }}>
                    Filtering by: "{searchQuery}"
                  </div>
                  <button 
                    onClick={clearSearch}
                    style={{
                      marginTop: "8px",
                      width: "100%",
                      background: "none",
                      border: "1px solid #ddd",
                      color: "#666",
                      cursor: "pointer",
                      fontSize: "12px",
                      padding: "5px",
                      borderRadius: "3px",
                      transition: "all 0.2s"
                    }}
                    onMouseEnter={(e) => {
                      e.target.style.background = "#f0f0f0";
                      e.target.style.borderColor = "#ccc";
                    }}
                    onMouseLeave={(e) => {
                      e.target.style.background = "none";
                      e.target.style.borderColor = "#ddd";
                    }}
                  >
                    Clear Live Search
                  </button>
                </div>
              )}
            </aside>

            <div style={{ flex: 1 }}>
              {searchQuery && filteredData.length === 0 ? (
                <div style={{ 
                  textAlign: "center", 
                  padding: "60px 20px",
                  background: "#fff",
                  borderRadius: "8px",
                  boxShadow: "0 2px 10px rgba(0,0,0,0.05)"
                }}>
                  <div style={{ fontSize: "48px", color: "#ddd", marginBottom: "20px" }}>
                    🔍
                  </div>
                  <h3 style={{ marginBottom: "10px", color: "#333" }}>
                    No products found for "{searchQuery}"
                  </h3>
                  <p style={{ color: "#666", marginBottom: "20px" }}>
                    Try different keywords or remove search filters
                  </p>
                  <div style={{ display: "flex", gap: "10px", justifyContent: "center" }}>
                    <button 
                      onClick={() => setLiveSearchInput("")}
                      style={{
                        padding: "10px 20px",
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
                      Clear Search
                    </button>
                    <button 
                      onClick={resetFilters}
                      style={{
                        padding: "10px 20px",
                        background: "#f8f9fa",
                        color: "#333",
                        border: "1px solid #ddd",
                        borderRadius: "4px",
                        cursor: "pointer",
                        fontSize: "14px",
                        transition: "background 0.2s"
                      }}
                      onMouseEnter={(e) => e.target.style.background = "#e9ecef"}
                      onMouseLeave={(e) => e.target.style.background = "#f8f9fa"}
                    >
                      Reset All Filters
                    </button>
                  </div>
                </div>
              ) : (
                <div className="products-grid" style={{
                  display: "grid",
                  gridTemplateColumns: "repeat(auto-fill, minmax(250px, 1fr))",
                  gap: "25px",
                  marginTop: "20px"
                }}>
                  {filteredData.length === 0 ? (
                    <div style={{ 
                      textAlign: "center", 
                      padding: "40px",
                      width: "100%",
                      background: "#fff",
                      borderRadius: "8px",
                      boxShadow: "0 2px 10px rgba(0,0,0,0.05)"
                    }}>
                      <div style={{ fontSize: "48px", color: "#ddd", marginBottom: "20px" }}>
                        📦
                      </div>
                      <h3 style={{ marginBottom: "10px", color: "#333" }}>No products found</h3>
                      <p style={{ color: "#666", marginBottom: "20px" }}>Try changing your filters</p>
                      <button 
                        onClick={resetFilters}
                        style={{
                          padding: "10px 20px",
                          background: "#007bff",
                          color: "#fff",
                          border: "none",
                          borderRadius: "4px",
                          cursor: "pointer",
                          transition: "background 0.2s"
                        }}
                        onMouseEnter={(e) => e.target.style.background = "#0056b3"}
                        onMouseLeave={(e) => e.target.style.background = "#007bff"}
                      >
                        Reset Filters
                      </button>
                    </div>
                  ) : (
                    filteredData.map((product) => (
                      <div className="product-card" key={product.id} style={{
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
                          height: "220px",
                          overflow: "hidden",
                          display: "flex",
                          alignItems: "center",
                          justifyContent: "center",
                          backgroundColor: "#f8f9fa",
                          borderRadius: "8px",
                          margin: "15px",
                          marginBottom: "10px"
                        }}>
                          <img 
                            src={product.image} 
                            alt={product.name} 
                            style={{
                              width: "100%",
                              height: "100%",
                              objectFit: "contain",
                              padding: "10px",
                              transition: "transform 0.3s ease"
                            }}
                            onMouseEnter={(e) => e.target.style.transform = "scale(1.05)"}
                            onMouseLeave={(e) => e.target.style.transform = "scale(1)"}
                          />
                        </div>

                        <div className="product-content" style={{
                          padding: "0 15px 15px 15px",
                          flex: 1,
                          display: "flex",
                          flexDirection: "column"
                        }}>
                          <div className="product-category" style={{
                            fontSize: "12px",
                            color: "#666",
                            marginBottom: "8px",
                            textTransform: "uppercase",
                            letterSpacing: "0.5px"
                          }}>
                            {product.category?.name}
                          </div>
                          <h3 className="product-title" style={{
                            fontSize: "16px",
                            fontWeight: "500",
                            marginBottom: "12px",
                            lineHeight: "1.4",
                            flex: 1,
                            overflow: "hidden",
                            color: "#333"
                          }}>
                            <Link to={`/product_detail/${product.id}`} style={{
                              color: "#333",
                              textDecoration: "none",
                              transition: "color 0.2s",
                              display: "block",
                              height: "100%"
                            }}
                            onMouseEnter={(e) => e.target.style.color = "#007bff"}
                            onMouseLeave={(e) => e.target.style.color = "#333"}
                            >
                              {product.name}
                            </Link>
                          </h3>
                          <div className="product-price" style={{
                            display: "flex",
                            alignItems: "center",
                            justifyContent: "space-between",
                            marginTop: "auto",
                            minHeight: "40px"  
                          }}>
                            <div className="price" style={{
                              fontSize: "18px",
                              fontWeight: "600",
                              color: "#2ecc71"
                            }}>
                              ₹{product.price.toLocaleString('en-IN')}
                            </div>
                            <Link to={`/product_detail/${product.id}`} style={{ textDecoration: "none" }}>
                              <button style={{
                                background: "#007bff",
                                color: "#fff",
                                border: "none",
                                padding: "8px 16px",  
                                borderRadius: "4px",
                                cursor: "pointer",
                                fontSize: "14px",
                                transition: "background 0.2s",
                                whiteSpace: "nowrap",  
                                minWidth: "110px", 
                                textAlign: "center"
                              }}
                              onMouseEnter={(e) => e.target.style.background = "#0056b3"}
                              onMouseLeave={(e) => e.target.style.background = "#007bff"}
                              >
                                View Details
                              </button>
                            </Link>
                          </div>
                        </div>
                      </div>
                    ))
                  )}
                </div>
              )}
            </div>
          </div>
        </section>
      </main>

      <Footer />
    </>
  );
}

export default Products;