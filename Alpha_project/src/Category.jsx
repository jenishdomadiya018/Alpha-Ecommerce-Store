import Footer from "./Footer"
import Header from "./Header"
import { Link } from "react-router-dom"
import Top_bar from "./Top_bar"


function Category(){
  return(<>
  <Top_bar/>
<Header/>
<>
  {/* Main Content */}
  <main>
    {/* Featured Products */}
    <section className="container">
      <div
        style={{
          display: "flex",
          justifyContent: "space-between",
          alignItems: "center",
          marginBottom: 30
        }}
      >
        <h2 className="section-title">Products</h2>
      </div>
      <div className="products-grid">
   
        <div className="product-card">
          <div className="product-badge">Hot Deal</div>
          <div className="product-img">
            <img
              src="https://images.unsplash.com/photo-1541140532154-b024d705b90a?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80"
              alt="Mechanical Keyboard"
            />
            <div className="product-actions">
              <button className="product-action" title="Add to Wishlist">
                <i className="far fa-heart" />
              </button>
              <button className="product-action" title="Quick View">
                <i className="far fa-eye" />
              </button>
              <button className="product-action" title="Compare">
                <i className="fas fa-exchange-alt" />
              </button>
            </div>
          </div>
          <div className="product-content">
            <div className="product-category">Keyboards</div>
            <h3 className="product-title">
              <Link to='/product_detail'>Mechanical Gaming Keyboard RGB</Link>
            </h3>
            <div className="product-rating">
              <div className="rating-stars">
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="far fa-star" />
              </div>
              <div className="rating-count">(128)</div>
            </div>
            <div className="product-price">
              <div className="price">
                ₹79.99
              </div>
              <button className="add-to-cart-btn">
                <i className="fas fa-cart-plus" /> Add
              </button>
            </div>
          </div>
        </div>
   
        <div className="product-card">
          <div
            className="product-badge"
            style={{ background: "var(--accent)" }}
          >
            New
          </div>
          <div className="product-img">
            <img
              src="https://images.unsplash.com/photo-1527814050087-3793815479db?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80"
              alt="Wireless Mouse"
            />
            <div className="product-actions">
              <button className="product-action" title="Add to Wishlist">
                <i className="far fa-heart" />
              </button>
              <button className="product-action" title="Quick View">
                <i className="far fa-eye" />
              </button>
              <button className="product-action" title="Compare">
                <i className="fas fa-exchange-alt" />
              </button>
            </div>
          </div>
          <div className="product-content">
            <div className="product-category">Mice &amp; Pointing</div>
            <h3 className="product-title">
              <Link to='/product_detail'>Wireless Gaming Mouse RGB</Link>
            </h3>
            <div className="product-rating">
              <div className="rating-stars">
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="fas fa-star-half-alt" />
              </div>
              <div className="rating-count">(94)</div>
            </div>
            <div className="product-price">
              <div className="price">₹49.99</div>
              <button className="add-to-cart-btn">
                <i className="fas fa-cart-plus" /> Add
              </button>
            </div>
          </div>
        </div>
    
        <div className="product-card">
          <div className="product-img">
            <img
              src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80"
              alt="Headphones"
            />
            <div className="product-actions">
              <button className="product-action" title="Add to Wishlist">
                <i className="far fa-heart" />
              </button>
              <button className="product-action" title="Quick View">
                <i className="far fa-eye" />
              </button>
              <button className="product-action" title="Compare">
                <i className="fas fa-exchange-alt" />
              </button>
            </div>
          </div>
          <div className="product-content">
            <div className="product-category">Audio</div>
            <h3 className="product-title">
              <Link to='/product_detail'>Wireless Bluetooth Headphones</Link>
            </h3>
            <div className="product-rating">
              <div className="rating-stars">
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="far fa-star" />
              </div>
              <div className="rating-count">(203)</div>
            </div>
            <div className="product-price">
              <div className="price">
                ₹69.99
              </div>
              <button className="add-to-cart-btn">
                <i className="fas fa-cart-plus" /> Add
              </button>
            </div>
          </div>
        </div>
      
        <div className="product-card">
          <div className="product-badge" style={{ background: "#dc3545" }}>
            Sale
          </div>
          <div className="product-img">
            <img
              src="https://images.unsplash.com/photo-1593640408182-31c70c8268f5?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80"
              alt="Monitor"
            />
            <div className="product-actions">
              <button className="product-action" title="Add to Wishlist">
                <i className="far fa-heart" />
              </button>
              <button className="product-action" title="Quick View">
                <i className="far fa-eye" />
              </button>
              <button className="product-action" title="Compare">
                <i className="fas fa-exchange-alt" />
              </button>
            </div>
          </div>
          <div className="product-content">
            <div className="product-category">Monitors</div>
            <h3 className="product-title">
              <Link to='/product_detail'>27" 4K Ultra HD Monitor</Link>
            </h3>
            <div className="product-rating">
              <div className="rating-stars">
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="fas fa-star" />
              </div>
              <div className="rating-count">(56)</div>
            </div>
            <div className="product-price">
              <div className="price">
                ₹329.99
              </div>
              <button className="add-to-cart-btn">
                <i className="fas fa-cart-plus" /> Add
              </button>
            </div>
          </div>
        </div>
       
        <div className="product-card">
          <div className="product-img">
            <img
              src="https://cdn.mos.cms.futurecdn.net/QsNmR2uBBRhKcweBbzD4CN.jpg"
              alt="Webcam"
            />
            <div className="product-actions">
              <button className="product-action" title="Add to Wishlist">
                <i className="far fa-heart" />
              </button>
              <button className="product-action" title="Quick View">
                <i className="far fa-eye" />
              </button>
              <button className="product-action" title="Compare">
                <i className="fas fa-exchange-alt" />
              </button>
            </div>
          </div>
          <div className="product-content">
            <div className="product-category">Processor</div>
            <h3 className="product-title">
              <Link to='/product_detail'>AMD Ryzen Chip</Link>
            </h3>
            <div className="product-rating">
              <div className="rating-stars">
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="far fa-star" />
              </div>
              <div className="rating-count">(128)</div>
            </div>
            <div className="product-price">
              <div className="price">
                ₹59.99
              </div>
              <button className="add-to-cart-btn">
                <i className="fas fa-cart-plus" /> Add
              </button>
            </div>
          </div>
        </div>
        <div className="product-card">
          <div className="product-img">
            <img
              src="data:image/jpeg;base64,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"
              alt="Mechanical Keyboard"
            />
            <div className="product-actions">
              <button className="product-action" title="Add to Wishlist">
                <i className="far fa-heart" />
              </button>
              <button className="product-action" title="Quick View">
                <i className="far fa-eye" />
              </button>
              <button className="product-action" title="Compare">
                <i className="fas fa-exchange-alt" />
              </button>
            </div>
          </div>
          <div className="product-content">
            <div className="product-category">Cooler</div>
            <h3 className="product-title">
              <Link to='/product_detail'>Ant Esports ICE-C400</Link>
            </h3>
            <div className="product-rating">
              <div className="rating-stars">
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="far fa-star" />
              </div>
              <div className="rating-count">(128)</div>
            </div>
            <div className="product-price">
              <div className="price">₹99.99</div>
              <button className="add-to-cart-btn">
                <i className="fas fa-cart-plus" /> Add
              </button>
            </div>
          </div>
        </div>
        <div className="product-card">
          <div
            className="product-badge"
            style={{ background: "var(--accent)" }}
          >
            New
          </div>
          <div className="product-img">
            <img
              src="https://images.unsplash.com/photo-1527814050087-3793815479db?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80"
              alt="Wireless Mouse"
            />
            <div className="product-actions">
              <button className="product-action" title="Add to Wishlist">
                <i className="far fa-heart" />
              </button>
              <button className="product-action" title="Quick View">
                <i className="far fa-eye" />
              </button>
              <button className="product-action" title="Compare">
                <i className="fas fa-exchange-alt" />
              </button>
            </div>
          </div>
          <div className="product-content">
            <div className="product-category">Mice &amp; Pointing</div>
            <h3 className="product-title">
              <Link to='/product_detail'>Wireless Gaming Mouse RGB</Link>
            </h3>
            <div className="product-rating">
              <div className="rating-stars">
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="fas fa-star-half-alt" />
              </div>
              <div className="rating-count">(94)</div>
            </div>
            <div className="product-price">
              <div className="price">₹49.99</div>
              <button className="add-to-cart-btn">
                <i className="fas fa-cart-plus" /> Add
              </button>
            </div>
          </div>
        </div>
        <div className="product-card">
          <div className="product-img">
            <img
              src="https://images.unsplash.com/photo-1546435770-a3e426bf472b?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=400&q=80"
              alt="Mouse Pad"
            />
            <div className="product-actions">
              <button className="product-action" title="Add to Wishlist">
                <i className="far fa-heart" />
              </button>
              <button className="product-action" title="Quick View">
                <i className="far fa-eye" />
              </button>
              <button className="product-action" title="Compare">
                <i className="fas fa-exchange-alt" />
              </button>
            </div>
          </div>
          <div className="product-content">
            <div className="product-category">Audio</div>
            <h3 className="product-title">
              <Link to='/product_detail'>RGB Gaming Mouse Pad</Link>
            </h3>
            <div className="product-rating">
              <div className="rating-stars">
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="far fa-star" />
              </div>
              <div className="rating-count">(203)</div>
            </div>
            <div className="product-price">
              <div className="price">
                ₹69.99
              </div>
              <button className="add-to-cart-btn">
                <i className="fas fa-cart-plus" /> Add
              </button>
            </div>
          </div>
        </div>
        <div className="product-card">
          <div className="product-badge" style={{ background: "#dc3545" }}>
            Sale
          </div>
          <div className="product-img">
            <img
              src="https://images.unsplash.com/photo-1593640408182-31c70c8268f5?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=600&q=80"
              alt="Monitor"
            />
            <div className="product-actions">
              <button className="product-action" title="Add to Wishlist">
                <i className="far fa-heart" />
              </button>
              <button className="product-action" title="Quick View">
                <i className="far fa-eye" />
              </button>
              <button className="product-action" title="Compare">
                <i className="fas fa-exchange-alt" />
              </button>
            </div>
          </div>
          <div className="product-content">
            <div className="product-category">Monitors</div>
            <h3 className="product-title">
              <Link to='/product_detail'>27" 4K Ultra HD Monitor</Link>
            </h3>
            <div className="product-rating">
              <div className="rating-stars">
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="fas fa-star" />
              </div>
              <div className="rating-count">(56)</div>
            </div>
            <div className="product-price">
              <div className="price">
                ₹329.99
              </div>
              <button className="add-to-cart-btn">
                <i className="fas fa-cart-plus" /> Add
              </button>
            </div>
          </div>
        </div>
        <div className="product-card">
          <div className="product-img">
            <img
              src="data:image/jpeg;base64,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"
              alt="Webcam"
            />
            <div className="product-actions">
              <button className="product-action" title="Add to Wishlist">
                <i className="far fa-heart" />
              </button>
              <button className="product-action" title="Quick View">
                <i className="far fa-eye" />
              </button>
              <button className="product-action" title="Compare">
                <i className="fas fa-exchange-alt" />
              </button>
            </div>
          </div>
          <div className="product-content">
            <div className="product-category">Processor</div>
            <h3 className="product-title">
              <Link to='/product_detail'>Intel Core I7 Processor</Link>
            </h3>
            <div className="product-rating">
              <div className="rating-stars">
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="fas fa-star" />
                <i className="far fa-star" />
              </div>
              <div className="rating-count">(128)</div>
            </div>
            <div className="product-price">
              <div className="price">
                ₹59.99
              </div>
              <button className="add-to-cart-btn">
                <i className="fas fa-cart-plus" /> Add
              </button>
            </div>
          </div>
        </div>
      </div>
     
    </section>
  </main>
</>
<Footer/>
  </>)
}
export default Category
