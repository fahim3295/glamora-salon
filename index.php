<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Glamora Beauty Salon</title>
  <link rel="stylesheet" href="css/style.css"/>
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400&family=Jost:wght@300;400;500&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
</head>
<body>

  <!-- NAV -->
  <nav class="navbar" id="navbar">
    <div class="nav-logo">Glamora</div>
    <ul class="nav-links">
      <li><a href="#home">Home</a></li>
      <li><a href="#services">Services</a></li>
      <li><a href="#gallery">Gallery</a></li>
      <li><a href="#contact">Book Now</a></li>
    </ul>
    <div class="hamburger" id="hamburger">
      <span></span><span></span><span></span>
    </div>
  </nav>

  <!-- HERO -->
  <section class="hero" id="home">
    <div class="hero-bg"></div>
    <div class="hero-content">
      <p class="hero-sub">Rawalpindi's Premier Beauty Studio</p>
      <h1 class="hero-title">Where Beauty<br/><em>Meets Art</em></h1>
      <p class="hero-desc">Luxury hair, skin & nail treatments crafted just for you.</p>
      <a href="#contact" class="btn-primary">Book Appointment</a>
    </div>
    <div class="hero-scroll">
      <span>Scroll</span>
      <div class="scroll-line"></div>
    </div>
  </section>

  <!-- SERVICES -->
  <section class="services" id="services">
    <div class="section-header">
      <p class="section-tag">What We Offer</p>
      <h2>Our <em>Services</em></h2>
    </div>
    <div class="services-grid">
      <div class="service-card">
        <div class="service-icon"><i class="fas fa-scissors"></i></div>
        <h3>Hair Styling</h3>
        <p>Cut, color, highlights, balayage & blowouts by expert stylists.</p>
        <span class="service-price">From PKR 1,500</span>
      </div>
      <div class="service-card featured">
        <div class="service-icon"><i class="fas fa-spa"></i></div>
        <h3>Facial & Skin</h3>
        <p>Deep cleansing, brightening & anti-aging facials for glowing skin.</p>
        <span class="service-price">From PKR 2,000</span>
      </div>
      <div class="service-card">
        <div class="service-icon"><i class="fas fa-hand-sparkles"></i></div>
        <h3>Nail Art</h3>
        <p>Manicure, pedicure, gel nails & custom nail art designs.</p>
        <span class="service-price">From PKR 800</span>
      </div>
      <div class="service-card">
        <div class="service-icon"><i class="fas fa-star"></i></div>
        <h3>Bridal Package</h3>
        <p>Complete bridal makeover including makeup, hair & skincare.</p>
        <span class="service-price">From PKR 15,000</span>
      </div>
      <div class="service-card">
        <div class="service-icon"><i class="fas fa-leaf"></i></div>
        <h3>Threading & Waxing</h3>
        <p>Smooth skin with gentle threading and waxing treatments.</p>
        <span class="service-price">From PKR 300</span>
      </div>
      <div class="service-card">
        <div class="service-icon"><i class="fas fa-magic"></i></div>
        <h3>Makeup</h3>
        <p>Party, bridal & everyday makeup by certified artists.</p>
        <span class="service-price">From PKR 3,000</span>
      </div>
    </div>
  </section>

  <!-- WHY US -->
  <section class="whyus">
    <div class="whyus-text">
      <p class="section-tag">Why Choose Us</p>
      <h2>Beauty is our <em>Passion</em></h2>
      <p>At Glamora, we believe every woman deserves to feel extraordinary. Our team of certified professionals use premium products and the latest techniques to bring out your best look.</p>
      <ul class="whyus-list">
        <li><i class="fas fa-check-circle"></i> 10+ Years of Experience</li>
        <li><i class="fas fa-check-circle"></i> 100% Premium Products</li>
        <li><i class="fas fa-check-circle"></i> Certified Beauty Experts</li>
        <li><i class="fas fa-check-circle"></i> Hygienic & Relaxing Environment</li>
      </ul>
      <a href="#contact" class="btn-outline">Get In Touch</a>
    </div>
    <div class="whyus-visual">
      <div class="stat-box">
        <span class="stat-num">500+</span>
        <span class="stat-label">Happy Clients</span>
      </div>
      <div class="stat-box">
        <span class="stat-num">10+</span>
        <span class="stat-label">Years Experience</span>
      </div>
      <div class="stat-box">
        <span class="stat-num">15+</span>
        <span class="stat-label">Expert Staff</span>
      </div>
      <div class="stat-box">
        <span class="stat-num">30+</span>
        <span class="stat-label">Services</span>
      </div>
    </div>
  </section>

  <!-- GALLERY -->
  <section class="gallery" id="gallery">
    <div class="section-header">
      <p class="section-tag">Our Work</p>
      <h2>The <em>Gallery</em></h2>
    </div>
    <div class="gallery-grid">
      <div class="gallery-item g1"><div class="gallery-overlay"><span>Hair Color</span></div></div>
      <div class="gallery-item g2"><div class="gallery-overlay"><span>Bridal</span></div></div>
      <div class="gallery-item g3"><div class="gallery-overlay"><span>Nail Art</span></div></div>
      <div class="gallery-item g4"><div class="gallery-overlay"><span>Facial</span></div></div>
      <div class="gallery-item g5"><div class="gallery-overlay"><span>Makeup</span></div></div>
    </div>
  </section>

  <!-- TESTIMONIALS -->
  <section class="testimonials">
    <div class="section-header">
      <p class="section-tag">Reviews</p>
      <h2>What Clients <em>Say</em></h2>
    </div>
    <div class="testimonials-grid">
      <div class="testimonial-card">
        <div class="stars">★★★★★</div>
        <p>"Best salon in Rawalpindi! My bridal makeup was absolutely perfect. Everyone kept complimenting me all night."</p>
        <div class="client-name">— Ayesha K.</div>
      </div>
      <div class="testimonial-card">
        <div class="stars">★★★★★</div>
        <p>"The hair color turned out exactly as I wanted. The staff is so professional and the place is very clean."</p>
        <div class="client-name">— Sana M.</div>
      </div>
      <div class="testimonial-card">
        <div class="stars">★★★★★</div>
        <p>"Amazing facial treatment! My skin looks so fresh and glowing. Will definitely come back every month."</p>
        <div class="client-name">— Fatima R.</div>
      </div>
    </div>
  </section>

  <!-- CONTACT / BOOKING -->
  <section class="contact" id="contact">
    <div class="contact-info">
      <p class="section-tag">Get In Touch</p>
      <h2>Book Your <em>Appointment</em></h2>
      <p>Ready for a transformation? Fill the form and we'll confirm your appointment within 1 hour.</p>
      <div class="contact-details">
        <div class="contact-item">
          <i class="fas fa-map-marker-alt"></i>
          <span>Main Murree Road, Rawalpindi</span>
        </div>
        <div class="contact-item">
          <i class="fas fa-phone"></i>
          <span>+92 300 1234567</span>
        </div>
        <div class="contact-item">
          <i class="fas fa-clock"></i>
          <span>Mon–Sat: 10am – 8pm</span>
        </div>
        <div class="contact-item">
          <i class="fab fa-whatsapp"></i>
          <span>WhatsApp Available</span>
        </div>
      </div>
    </div>

    <div class="contact-form-wrap">
      <?php if(isset($_GET['success'])): ?>
        <div class="form-success">
          <i class="fas fa-check-circle"></i>
          <h3>Booking Received!</h3>
          <p>We'll confirm your appointment via WhatsApp within 1 hour.</p>
        </div>
      <?php else: ?>
      <form action="php/contact.php" method="POST" class="booking-form">
        <div class="form-row">
          <div class="form-group">
            <label>Your Name</label>
            <input type="text" name="name" placeholder="e.g. Ayesha Khan" required/>
          </div>
          <div class="form-group">
            <label>Phone / WhatsApp</label>
            <input type="tel" name="phone" placeholder="+92 300 0000000" required/>
          </div>
        </div>
        <div class="form-group">
          <label>Select Service</label>
          <select name="service" required>
            <option value="">-- Choose a Service --</option>
            <option>Hair Styling</option>
            <option>Facial & Skin</option>
            <option>Nail Art</option>
            <option>Bridal Package</option>
            <option>Threading & Waxing</option>
            <option>Makeup</option>
          </select>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label>Preferred Date</label>
            <input type="date" name="date" required/>
          </div>
          <div class="form-group">
            <label>Preferred Time</label>
            <select name="time" required>
              <option value="">-- Select Time --</option>
              <option>10:00 AM</option>
              <option>11:00 AM</option>
              <option>12:00 PM</option>
              <option>2:00 PM</option>
              <option>3:00 PM</option>
              <option>4:00 PM</option>
              <option>5:00 PM</option>
              <option>6:00 PM</option>
            </select>
          </div>
        </div>
        <div class="form-group">
          <label>Message (Optional)</label>
          <textarea name="message" rows="3" placeholder="Any special requests?"></textarea>
        </div>
        <button type="submit" class="btn-primary full-width">
          <i class="fas fa-calendar-check"></i> Confirm Booking
        </button>
      </form>
      <?php endif; ?>
    </div>
  </section>

  <!-- FOOTER -->
  <footer class="footer">
    <div class="footer-content">
      <div class="footer-brand">
        <div class="nav-logo">Glamora</div>
        <p>Beauty is not in the face; beauty is a light in the heart.</p>
      </div>
      <div class="footer-links">
        <h4>Quick Links</h4>
        <a href="#home">Home</a>
        <a href="#services">Services</a>
        <a href="#gallery">Gallery</a>
        <a href="#contact">Book Now</a>
      </div>
      <div class="footer-social">
        <h4>Follow Us</h4>
        <div class="social-icons">
          <a href="#"><i class="fab fa-instagram"></i></a>
          <a href="#"><i class="fab fa-facebook"></i></a>
          <a href="#"><i class="fab fa-whatsapp"></i></a>
          <a href="#"><i class="fab fa-tiktok"></i></a>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <p>© 2026 Glamora Beauty Salon. All rights reserved. | Rawalpindi, Pakistan</p>
    </div>
  </footer>

  <script src="js/main.js"></script>
</body>
</html>
