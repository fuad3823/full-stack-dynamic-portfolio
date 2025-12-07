<link rel="stylesheet" href="assets/css/contact.css">

<section id="contact" class="contact-section">
  <div class="container">

    <!-- Decorative Background Shape -->
    <div class="background-shape"></div>

    <!-- Header -->
    <div class="contact-header">
      <span class="sub-headline">Contact Me</span>
      <h2>Let's <span class="highlight">create something</span> awesome</h2>
      <p>I’m a Frontend Developer in Dhaka. Drop a message, and let’s build interactive web experiences together!</p>
    </div>

    <!-- Main Contact Area -->
    <div class="contact-main">

      <!-- Floating Info Card -->
      <div class="contact-info-card">
        <h3>Reach Me</h3>
        <div class="info-item">
          <div class="icon-circle">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
            </svg>
          </div>
          <div>
            <h4>Email</h4>
            <a href="mailto:fuyad22205101002@diu.edu.bd">fuyad22205101002@diu.edu.bd</a>
          </div>
        </div>

        <div class="info-item">
          <div class="icon-circle">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
            </svg>
          </div>
          <div>
            <h4>Location</h4>
            <p>Dhaka, Bangladesh</p>
          </div>
        </div>
      </div>

      <!-- Form Card -->
      <div class="contact-form-card">
        <form action="#" method="POST">
          <div class="form-group">
            <label for="name">Your Name</label>
            <input type="text" id="name" name="name" placeholder="Md Al Fuad" required>
          </div>

          <div class="form-group">
            <label for="email">Your Email</label>
            <input type="email" id="email" name="email" placeholder="fuad@example.com" required>
          </div>

          <div class="form-group">
            <label for="message">Message</label>
            <textarea id="message" name="message" rows="5" placeholder="Tell me about your project..." required></textarea>
          </div>

          <button type="submit" class="btn-submit">Send Message</button>
        </form>
      </div>

    </div>

  </div>
</section>
