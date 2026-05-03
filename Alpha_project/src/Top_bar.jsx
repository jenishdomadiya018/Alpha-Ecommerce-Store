import { Link } from "react-router-dom"
function Top_bar(){
  return(<>
    {/* Top Bar */}
  <div className="top-bar">
    <div className="container">
      <div className="contact-info">
        <span>
          <i className="fas fa-phone-alt" /> +1 (555) 123-4567
        </span>
        <span style={{ marginLeft: 20 }}>
          <i className="fas fa-envelope" /> support@alphaaccessories.com
        </span>
      </div>
      <div className="top-bar-links">
        <Link to='/register'><i className="fas fa-user-plus" /> Register</Link>

        <Link to='/login'><i className="fas fa-sign-in-alt" /> Login</Link>

      </div>
    </div>
  </div>
  </>)
}
export default Top_bar
