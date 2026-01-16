<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NJ Hotel - ABOUT</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />

  <?php require('include/link.php'); ?>
  <style>
    .box {
      border-top-color: var(--teal) !important;
    }
  </style>
</head>

<body class="bg-light">
  <?php require('include/header.php'); ?>

  <!-- About Section -->
  <div class="my-5 px-4">
    <h2 class="fw-bold h-font text-center">ABOUT US</h2>
    <div class="h-line bg-dark"></div>
    <p class="text-center mt-3">
      Welcome to <b>NJ Hotel</b>, your perfect destination for comfort, luxury, and relaxation.  
      Located in the heart of Prayagraj, we offer a world-class hospitality experience  
      where modern elegance meets traditional warmth. Whether you're here for business or leisure,  
      our goal is to make your stay memorable and stress-free.
    </p>
  </div>

  <!-- About Content -->
  <div class="container">
    <div class="row justify-content-between align-items-center">
      <div class="col-lg-6 col-md-5 mb-4 order-lg-1 order-md-1 order-2">
        <h3 class="mb-3">Experience the Best Hospitality</h3>
        <p>
          At NJ Hotel, we pride ourselves on offering premium accommodation and  
          personalized services tailored to meet the needs of every guest.  
          From elegant rooms and fine dining to modern amenities and seamless check-ins,  
          every detail is designed to provide the ultimate comfort.  
          Our professional team ensures a safe, peaceful, and enjoyable experience for all our guests.
        </p>
      </div>
      <div class="col-lg-5 col-md-5 mb-4 order-lg-2 order-md-2 order-1">
        <img src="Hotel_booking_website/images/about/about.jpg" class="w-100 rounded" alt="About NJ Hotel">
      </div>
    </div>
  </div>

  <!-- Stats Section -->
  <div class="container mt-5">
    <div class="row">
      <div class="col-lg-3 col-md-6 mb-4 px-4">
        <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
          <img src="Hotel_booking_website/images/about/hotel.svg" width="70" alt="Hotel Icon">
          <h4 class="mt-3">100+ ROOMS</h4>
          <p class="text-muted">Spacious and well-furnished rooms with all modern amenities.</p>
        </div>
      </div>

      <div class="col-lg-3 col-md-6 mb-4 px-4">
        <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
          <img src="Hotel_booking_website/images/about/customers.svg" width="70" alt="Customers Icon">
          <h4 class="mt-3">200+ CUSTOMERS</h4>
          <p class="text-muted">We’ve served hundreds of happy guests with top-notch hospitality.</p>
        </div>
      </div>

      <div class="col-lg-3 col-md-6 mb-4 px-4">
        <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
          <img src="Hotel_booking_website/images/about/rating.svg" width="70" alt="Rating Icon">
          <h4 class="mt-3">150+ REVIEWS</h4>
          <p class="text-muted">Highly rated for cleanliness, comfort, and customer service.</p>
        </div>
      </div>

      <div class="col-lg-3 col-md-6 mb-4 px-4">
        <div class="bg-white rounded shadow p-4 border-top border-4 text-center box">
          <img src="Hotel_booking_website/images/about/staff.svg" width="70" alt="Staff Icon">
          <h4 class="mt-3">200+ STAFF</h4>
          <p class="text-muted">A dedicated team ensuring your satisfaction around the clock.</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Team Section -->
  <h3 class="my-5 fw-bold h-font text-center">MANAGEMENT TEAM</h3>
  <p class="text-center text-muted mb-5 px-3">
    Meet the talented and dedicated professionals who lead NJ Hotel with a shared vision  
    of delivering excellence in hospitality and creating unforgettable guest experiences.
  </p>

  <div class="container px-4">
    <div class="swiper mySwiper">
      <div class="swiper-wrapper mb-5">

        <div class="swiper-slide bg-white text-center overflow-hidden rounded shadow">
          <img src="Hotel_booking_website/images/about/IMG_17352.jpg" class="w-100" alt="Team Member">
          <h5 class="mt-2">Nandini Khodre</h5>
          <p class="text-muted">General Manager</p>
        </div>

        <div class="swiper-slide bg-white text-center overflow-hidden rounded shadow">
          <img src="Hotel_booking_website/images/about/IMG_17352.jpg" class="w-100" alt="Team Member">
          <h5 class="mt-2">Dheeraj Prajapati</h5>
          <p class="text-muted">Operations Head</p>
        </div>

        <div class="swiper-slide bg-white text-center overflow-hidden rounded shadow">
          <img src="Hotel_booking_website/images/about/IMG_17352.jpg" class="w-100" alt="Team Member">
          <h5 class="mt-2">Prajakta Rathod</h5>
          <p class="text-muted">Customer Relations</p>
        </div>

        <div class="swiper-slide bg-white text-center overflow-hidden rounded shadow">
          <img src="Hotel_booking_website/images/about/IMG_17352.jpg" class="w-100" alt="Team Member">
          <h5 class="mt-2">Rahul Mehta</h5>
          <p class="text-muted">Front Office Manager</p>
        </div>

        <div class="swiper-slide bg-white text-center overflow-hidden rounded shadow">
          <img src="Hotel_booking_website/images/about/IMG_17352.jpg" class="w-100" alt="Team Member">
          <h5 class="mt-2">Sakshi Verma</h5>
          <p class="text-muted">Event Coordinator</p>
        </div>

        <div class="swiper-slide bg-white text-center overflow-hidden rounded shadow">
          <img src="Hotel_booking_website/images/about/IMG_17352.jpg" class="w-100" alt="Team Member">
          <h5 class="mt-2">Ravi Sharma</h5>
          <p class="text-muted">Housekeeping Lead</p>
        </div>

      </div>
      <div class="swiper-pagination"></div>
    </div>
  </div>

  <?php require('include/footer.php'); ?>

  <!-- Swiper JS -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

  <!-- Initialize Swiper -->
  <script>
    var swiper = new Swiper(".mySwiper", {
      slidesPerView: 3,
      spaceBetween: 40,
      pagination: {
        el: ".swiper-pagination",
      },
      breakpoints: {
        320: { slidesPerView: 1 },
        576: { slidesPerView: 2 },
        992: { slidesPerView: 3 },
      }
    });
  </script>
</body>
</html>
