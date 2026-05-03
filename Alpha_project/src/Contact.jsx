import Footer from "./Footer";
import Header from "./Header";
import { Link } from "react-router-dom";
import Top_bar from "./Top_bar";
import { useState } from "react";

const API_BASE = "http://127.0.0.1:8000/api";

function Contact() {
  const [formData, setFormData] = useState({
    name: "",
    email: "",
    subject: "",
    message: "",
  });

  const [loading, setLoading] = useState(false);

  const handleChange = (e) => {
    setFormData({
      ...formData,
      [e.target.name]: e.target.value,
    });
  };

  const handleSubmit = async (e) => {
    e.preventDefault();

    setLoading(true);

    try {
      const res = await fetch(`${API_BASE}/contact-us`, {
        method: "POST",
        headers: {
          "Content-Type": "application/json",
        },
        body: JSON.stringify(formData),
      });
      await res.json();

      alert("Message sent successfully ");

      setFormData({
        name: "",
        email: "",
        subject: "",
        message: "",
      });
    } catch (err) {
      console.error(err);
      alert("Failed to send message ❌");
    } finally {
      setLoading(false);
    }
  };

  return (
    <>
      <Top_bar />
      <Header />

      <main>
        <div className="contact-container">
          <div className="contact-box">
        
            <div className="contact1-info">
              <h3>Contact Information</h3>
              <p>Have questions? We’re here to help you.</p>
              <div>📍 Rajkot, Gujarat, India</div>
              <div>📞 +91 98765 43210</div>
              <div>✉️ support@alpha.com</div>
            </div>

            <div className="contact-form">
              <h3>Send Us a Message</h3>

              <form onSubmit={handleSubmit}>
                <input
                  type="text"
                  name="name"
                  placeholder="Your Name"
                  value={formData.name}
                  onChange={handleChange}
                  required
                />

                <input
                  type="email"
                  name="email"
                  placeholder="Your Email"
                  value={formData.email}
                  onChange={handleChange}
                  required
                />

                <input
                  type="text"
                  name="subject"
                  placeholder="Subject"
                  value={formData.subject}
                  onChange={handleChange}
                />

                <textarea
                  name="message"
                  placeholder="Your Message"
                  value={formData.message}
                  onChange={handleChange}
                  required
                />

                <button type="submit" disabled={loading}>
                  {loading ? "Sending..." : "Send Message"}
                </button>
              </form>
            </div>
          </div>
        </div>

        {/* GOOGLE MAP */}
        <div className="map">
          <iframe
            src="https://www.google.com/maps?q=Rajkot,Gujarat&output=embed"
            width="100%"
            height={350}
            style={{ border: 0 }}
            loading="lazy"
            title="map"
          ></iframe>
        </div>

        {/* WHATSAPP BUTTON */}
        <Link
          to="https://wa.me/919876543210"
          className="whatsapp"
          target="_blank"
        >
          💬
        </Link>
      </main>

      <Footer />
    </>
  );
}

export default Contact;
