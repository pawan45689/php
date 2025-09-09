<?php 
$pageTitle = "Contact Us";
include "includes/header.php"; 
?>

<div class="py-5 bg-secondary mt-5">
    <div class="container">
        <h1 class="fw-bold text-white text-center ">Contact Us</h1>
    </div>
</div>
<!-- 🔹 Contact Page -->
<section class="py-5 bg-light">
  <div class="container">
    <!-- Heading -->
    <div class="text-center mb-5">
      <h1 class="fw-bold text-primary">Contact Us</h1>
      <p class="text-muted">We’d love to hear from you! Get in touch with us.</p>
    </div>

    <div class="row g-4">
      <!-- Contact Info -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body text-center">
            <i class="fa fa-map-marker-alt fa-2x text-primary mb-3"></i>
            <h5 class="fw-bold">Our Address</h5>
            <p class="text-muted mb-0">
              <?= $settings['address'] ?? '123 Main Street, New Delhi, India'; ?>
            </p>
          </div>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body text-center">
            <i class="fa fa-phone fa-2x text-primary mb-3"></i>
            <h5 class="fw-bold">Call Us</h5>
            <p class="text-muted mb-1"><?= $settings['contact1'] ?? '+91 98765 43210'; ?></p>
            <p class="text-muted"><?= $settings['contact2'] ?? '+91 91234 56789'; ?></p>
          </div>
        </div>
      </div>
      
      <div class="col-md-4">
        <div class="card h-100 shadow-sm border-0">
          <div class="card-body text-center">
            <i class="fa fa-envelope fa-2x text-primary mb-3"></i>
            <h5 class="fw-bold">Email Us</h5>
            <p class="text-muted mb-1"><?= $settings['email1'] ?? 'info@example.com'; ?></p>
            <p class="text-muted"><?= $settings['email2'] ?? 'support@example.com'; ?></p>
          </div>
        </div>
      </div>
    </div>

    <!-- Contact Form -->
    <div class="row mt-5">
      <div class="col-md-6">
        <h3 class="fw-bold mb-3">Send a Message</h3>
        <form action="send_message.php" method="POST" class="shadow p-4 rounded bg-white">
          <div class="mb-3">
            <label class="form-label">Your Name</label>
            <input type="text" name="name" class="form-control" placeholder="Enter your name" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Your Email</label>
            <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
          </div>
          <div class="mb-3">
            <label class="form-label">Subject</label>
            <input type="text" name="subject" class="form-control" placeholder="Message subject">
          </div>
          <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea name="message" rows="5" class="form-control" placeholder="Write your message..." required></textarea>
          </div>
          <button type="submit" class="btn btn-primary w-100">Send Message</button>
        </form>
      </div>

      <!-- Google Map -->
      <div class="col-md-6">
        <h3 class="fw-bold mb-3">Find Us</h3>
        <div class="shadow rounded overflow-hidden">
          <iframe 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d14016.325630038382!2d77.20902115!3d28.61393975!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x390cfd3fbbf2e2d9%3A0x8c8c08f3f8b3f3a9!2sNew%20Delhi%2C%20India!5e0!3m2!1sen!2sin!4v1639485932345!5m2!1sen!2sin" 
            width="100%" height="380" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include "includes/footer.php"; ?>
