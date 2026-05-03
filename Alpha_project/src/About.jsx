import Footer from "./Footer"
import Header from "./Header"
import Top_bar from "./Top_bar"

function About(){
  return(<>
  <Top_bar/>
<Header/>
<>
  {/* Hero */}
  <main>
    <section className="about-hero">
      <div className="container">
        <h1>About Us</h1>
        <p>Your trusted destination for quality products &amp; great value</p>
      </div>
    </section>
    {/* About */}
    <section className="about-content">
      <div className="container">
        <h2>Who We Are</h2>
        <p>
          We are a customer-centric e-commerce platform committed to delivering
          high-quality products at affordable prices. Our goal is to provide a
          seamless online shopping experience with reliable service, fast
          delivery, and trusted support.
        </p>
      </div>
    </section>
    {/* Vision & Mission */}
    <section className="vision-mission">
      <div className="container">
        <div className="vm-grid">
          <div className="vm-card">
            <h3>Our Vision</h3>
            <p>
              To become a leading e-commerce brand that inspires trust,
              innovation, and sustainability while making online shopping simple
              and enjoyable for everyone.
            </p>
          </div>
          <div className="vm-card">
            <h3>Our Mission</h3>
            <p>
              Our mission is to offer a wide range of quality products,
              exceptional customer service, and secure transactions while
              continuously improving our platform and embracing innovation.
            </p>
          </div>
        </div>
      </div>
    </section>
    {/* Why Choose Us */}
    <section className="why-us">
      <div className="container">
        <h2>Why Choose Us</h2>
        <div className="why-grid">
          <div className="why-box">
            <h4>Quality Products</h4>
            <p>Carefully selected products from trusted suppliers.</p>
          </div>
          <div className="why-box">
            <h4>Secure Payments</h4>
            <p>100% safe and encrypted transactions.</p>
          </div>
          <div className="why-box">
            <h4>Fast Delivery</h4>
            <p>Quick and reliable shipping services.</p>
          </div>
          <div className="why-box">
            <h4>Customer Support</h4>
            <p>Dedicated support to assist you anytime.</p>
          </div>
        </div>
      </div>
    </section>
  </main>
</>
<Footer/>
  </>)
}
export default About
