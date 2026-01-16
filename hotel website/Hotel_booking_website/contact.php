<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NJ Hotel -- CONTACT</title>
  <?php require('include/link.php'); ?>
</head>

<body class="bg-light">

  <?php require('include/header.php'); ?>

  <div class="my-5 px-4">
    <h2 class="fw-bold h-font text-center">CONTACT US</h2>
    <div class="h-line bg-dark"></div>
    <p class="text-center mt-3 text-muted">
      Have questions or want to make a booking? We’d love to hear from you! 
      Get in touch with NJ Hotel through the form below or use the contact details provided. 
      Our team is available 24/7 to assist you with any inquiries.
    </p>
  </div>

  <div class="container">
    <div class="row">

      <!-- Left side: Contact info + map -->
      <div class="col-lg-6 col-md-6 mb-5 px-4">
        <div class="bg-white rounded shadow p-4">
          <iframe class="w-100 rounded mb-4" height="320px" 
            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d230661.04484718898!2d81.6367710288954!3d25.40217189524063!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x398534c9b20bd49f%3A0xa2237856ad4041a!2sPrayagraj%2C%20Uttar%20Pradesh!5e0!3m2!1sen!2sin!4v1759466493120!5m2!1sen!2sin" 
            loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>

          <h5>Address</h5>
          <a href="https://maps.app.goo.gl/jGC85Frk2mf9wGkP8" target="_blank" 
            class="d-inline-block text-decoration-none text-dark mb-2">
            <i class="bi bi-geo-alt"></i> Gandhi Nagar, Prayagraj, Uttar Pradesh
          </a>

          <h5 class="mt-4">Call Us</h5>
          <a href="tel:+919992765421" class="d-inline-block mb-2 text-decoration-none text-dark">
            <i class="bi bi-telephone-fill"></i> +91 99927 65421
          </a>
          <br>
          <a href="tel:+919876543210" class="d-inline-block mb-2 text-decoration-none text-dark">
            <i class="bi bi-telephone-fill"></i> +91 98765 43210
          </a>

          <h5 class="mt-4">Email</h5>
          <a href="mailto:nandinikhodre06@gmail.com" class="d-inline-block mb-2 text-decoration-none text-dark">
            <i class="bi bi-envelope"></i> nandinikhodre06@gmail.com
          </a>

          <h5 class="mt-4">Follow Us</h5>
          <a href="#" class="d-inline-block text-dark fs-5 me-2"><i class="bi bi-twitter me-1"></i></a>
          <a href="#" class="d-inline-block text-dark fs-5 me-2"><i class="bi bi-facebook me-1"></i></a>
          <a href="#" class="d-inline-block text-dark fs-5"><i class="bi bi-instagram me-1"></i></a>
        </div>
      </div>

      <!-- Right side: Contact form -->
      <div class="col-lg-6 col-md-6 px-4">
        <div class="bg-white rounded shadow p-4">
          <form>
            <h5>Send a Message</h5>

            <div class="col-md-12 p-0 mt-3">
              <label class="form-label" style="font-weight: 500;">Name</label>
              <input type="text" class="form-control shadow-none" placeholder="Enter your name">
            </div>

            <div class="col-md-12 p-0 mt-3">
              <label class="form-label" style="font-weight: 500;">Email</label>
              <input type="email" class="form-control shadow-none" placeholder="Enter your email">
            </div>

            <div class="col-md-12 p-0 mt-3">
              <label class="form-label" style="font-weight: 500;">Subject</label>
              <input type="text" class="form-control shadow-none" placeholder="Subject of your message">
            </div>

            <div class="col-md-12 p-0 mt-3">
              <label class="form-label" style="font-weight: 500;">Message</label>
              <textarea class="form-control shadow-none" rows="5" style="resize:none;" placeholder="Write your message here..."></textarea>
            </div>

            <button type="submit" class="btn text-white custom-bg mt-3">SEND</button>
          </form>
        </div>
      </div>

    </div>
  </div>

  <?php require('include/footer.php'); ?>

</body>
</html>
