
import { Link } from "react-router-dom"
function Footer(){
  return(<>
<>
  {/* Footer */}
  <footer>
    <div className="container">
      <div className="footer-content">
        <div className="footer-col">
          <h3>Alpha Accessories</h3>
          <p>
            Your one-stop shop for computer accessories, peripherals, and
            components. Quality products at affordable prices.
          </p>
          <div className="social-links">
         
            <Link to='#'><i className="fab fa-facebook-f" /></Link>
          
            <Link to='#'><i className="fab fa-twitter" /></Link>
         
            <Link to='#'><i className="fab fa-instagram" /></Link>
        
            <Link to='#'><i className="fab fa-youtube" /></Link>
          </div>
        </div>
        <div className="footer-col">
          <h3>Quick Links</h3>
          <ul className="footer-links">
            <li>
              <Link to='/home'>Home</Link>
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

            <li>
              <Link to='/home'>FAQ</Link>
            </li>

          </ul>
        </div>
        <div className="footer-col">
          <h3>Customer Service</h3>
          <ul className="footer-links">
            <li>
              <Link to='/home'>Shipping Policy</Link>
            </li>
            <li>
              <Link to='/home'>Return Policy</Link>
            </li>
            <li>
              <Link to='/home'>Privacy Policy</Link>
            </li>
            <li>
              <Link to='/home'>Terms &amp; Conditions</Link>
            </li>
            <li>
              <Link to='/home'>Support Center</Link>
            </li>
          </ul>
        </div>
      
      </div>
      <div className="footer-bottom">
        <p>© 2026 Alpha Computer Accessories. All rights reserved.</p>
      </div>
    </div>
  </footer>
</>

  </>)
}
export default Footer
