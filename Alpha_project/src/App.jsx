import { BrowserRouter as Router, Routes, Route } from "react-router-dom"
import Products from "./Products"
import Category from "./Category"
import About from "./About"
import Contact from "./Contact"
import Alpha from "./Alpha"
import Account from "./Account"
import Wishlist from "./Wishlist"
import Register from "./Register"
import Login from "./Login"
import Cart from "./Cart"
import Checkout from "./Checkout"
import Feedback from "./Feedback"
import Order_confirm from "./Order_confirm"
import Order_history from "./Order_history"
import Payment from "./Payment"
import Product_detail from "./Product_detail"
import Change_password from "./Change_password"
import Forgot_password from "./Forgot_password"
import OTP_verify from "./OTP_verify"
import New_Password from "./New_Password"

function App() {

  return (
    <>
     <Router>
        <Routes>
          <Route path='/' element={<Alpha/>} />
          <Route path='/home' element={<Alpha/>} />
          <Route path='/products' element={<Products/>} />
          <Route path='/category' element={<Category/>} />
          <Route path='/about' element={<About/>} />
          <Route path='/contact' element={<Contact/>} />
          <Route path='/account' element={<Account/>} />
          <Route path='/wishlist' element={<Wishlist/>} />
          <Route path='/register' element={<Register/>} />
          <Route path='/login' element={<Login/>} />
          <Route path='/cart' element={<Cart/>} />
          <Route path='/checkout' element={<Checkout/>} />
          <Route path='/feedback' element={<Feedback/>} />
          <Route path='/order_confirm' element={<Order_confirm/>} />
          <Route path='/order_history' element={<Order_history/>} />
          <Route path='/payment' element={<Payment/>} />
          <Route path='/product_detail/:id' element={<Product_detail/>} />
          <Route path='/change_password' element={<Change_password/>} />
          <Route path='/forgot_password' element={<Forgot_password/>} />
          <Route path='/otp_verify' element={<OTP_verify/>} />
          <Route path='/new_pass' element={<New_Password/>} />
        </Routes>
      </Router>
    </>
  )
}

export default App
