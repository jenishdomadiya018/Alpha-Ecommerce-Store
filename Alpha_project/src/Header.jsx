import { Link } from "react-router-dom"

function Header(){
  return(<>
<>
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

          <div className="header-actions">
            
            <Link to='/account' className="header-action">
              <i className="fas fa-user-circle" />
                <span>Account</span>
            </Link>

            <Link to='/wishlist' className="header-action">
              <i className="fas fa-heart" />
              <span>Wishlist</span>
              
            </Link>

            
            <Link to='/cart' className="header-action">
              <i className="fas fa-shopping-cart" />
              <span>Cart</span>
              
            </Link>

                  
          </div>
        </div>
      </div>
    </div>
    {/* Navigation */}
    <nav>
      <div className="container">
        <ul className="nav-links">
          <li>
            <Link to='/' >Home</Link>
          </li>
          <li>
            <Link to='/products'>Products</Link>
          </li>
          
          <li>
            <Link to='/about'>About Us</Link>
          </li>
          <li>
            <Link to='/contact'>Contact Us</Link>
          </li>
        </ul>
      </div>
    </nav>
  </header>
</>

  </>)
}
export default Header
