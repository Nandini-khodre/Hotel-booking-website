<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NJ Hotel</title>

  <?php require('include/link.php'); ?>

  <!-- Custom CSS -->
  <style>
    * {
      font-family: 'Poppins', sans-serif;
    }
    .h-font {
      font-family: 'Merienda', cursive;
    }
    input::-webkit-outer-spin-button,
    input::-webkit-inner-spin-button {
      -webkit-appearance: none;
      margin: 0;
    }
    input[type=number] {
      -moz-appearance: textfield;
    }
    .custom-bg {
      background-color: #2ec1ac;
    }
    .custom-bg:hover {
      background-color: #279e8c;
    }
    .availability-form {
      margin-top: -50px;
      z-index: 2;
      position: relative;
    }
    @media screen and (max-width: 575px) {
      .availability-form {
        margin-top: 25px;
        padding: 0 35px;
      }
    }
  </style>
</head>

<body class="bg-light">
  <?php require('include/header.php'); ?>

  <!-- Swiper Carousel -->
  <div class="swiper mySwiper">
    <div class="swiper-wrapper">
      <div class="swiper-slide"><img src="Hotel_booking_website/images/carousel/1.png" class="w-100 d-block" alt="Hotel Image 1"></div>
      <div class="swiper-slide"><img src="Hotel_booking_website/images/carousel/2.png" class="w-100 d-block" alt="Hotel Image 2"></div>
      <div class="swiper-slide"><img src="Hotel_booking_website/images/carousel/3.png" class="w-100 d-block" alt="Hotel Image 3"></div>
      <div class="swiper-slide"><img src="Hotel_booking_website/images/carousel/4.png" class="w-100 d-block" alt="Hotel Image 4"></div>
      <div class="swiper-slide"><img src="Hotel_booking_website/images/carousel/5.png" class="w-100 d-block" alt="Hotel Image 5"></div>
      <div class="swiper-slide"><img src="Hotel_booking_website/images/carousel/7.png" class="w-100 d-block" alt="Hotel Image 6"></div>
    </div>
  </div>

  <!-- Availability Form -->
  <div class="container availability-form">
    <div class="row">
      <div class="col-lg-12 bg-white shadow p-4 rounded">
        <h5 class="mb-4">Check Booking Availability</h5>
        <form>
          <div class="row align-items-center">
            <div class="col-lg-3 mb-3">
              <label class="form-label fw-bold">Check-in</label>
              <input type="date" class="form-control shadow-none">
            </div>
            <div class="col-lg-3 mb-3">
              <label class="form-label fw-bold">Check-out</label>
              <input type="date" class="form-control shadow-none">
            </div>
            <div class="col-lg-3 mb-3">
              <label class="form-label fw-bold">Adults</label>
              <select class="form-select shadow-none">
                <option value="1">One</option>
                <option value="2">Two</option>
                <option value="3">Three</option>
              </select>
            </div>
            <div class="col-lg-2 mb-3">
              <label class="form-label fw-bold">Children</label>
              <select class="form-select shadow-none">
                <option value="0">None</option>
                <option value="1">One</option>
                <option value="2">Two</option>
                <option value="3">Three</option>
              </select>
            </div>
            <div class="col-lg-1 d-flex align-items-end">
              <button type="submit" class="btn text-white shadow-none custom-bg">Submit</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

 <!-- Rooms Section -->
<div class="container my-5">
  <div class="text-center mb-5">
    <h2 class="fw-bold h-font">Our Rooms</h2>
    <div class="h-line bg-dark"></div>
    <p class="text-muted">Experience comfort, luxury, and elegance at NJ Hotel.</p>
  </div>

  <div class="row justify-content-center">
    <!-- Room 1 -->
    <div class="col-lg-4 col-md-6 my-3">
      <div class="card border-0 shadow" style="max-width: 350px; margin:auto;">
        <img src="Hotel_booking_website/images/rooms/1.jpg" class="card-img-top" alt="Deluxe Room">
        <div class="card-body">
          <h5>Deluxe Room</h5>
          <p class="text-muted">A cozy deluxe room with modern interiors, suitable for 2 guests.</p>
          <h6 class="mb-4">₹1800 per night</h6>

          <div class="features mb-3">
            <h6 class="mb-1">Features</h6>
            <span class="badge bg-light text-dark text-wrap">1 Room</span>
            <span class="badge bg-light text-dark text-wrap">1 Bathroom</span>
            <span class="badge bg-light text-dark text-wrap">1 Balcony</span>
          </div>

          <div class="facilities mb-3">
            <h6 class="mb-1">Facilities</h6>
            <span class="badge bg-light text-dark text-wrap">Wifi</span>
            <span class="badge bg-light text-dark text-wrap">Television</span>
            <span class="badge bg-light text-dark text-wrap">AC</span>
            <span class="badge bg-light text-dark text-wrap">Room Heater</span>
          </div>

          <div class="guests mb-3">
            <h6 class="mb-1">Guests</h6>
            <span class="badge bg-light text-dark text-wrap">2 Adults</span>
            <span class="badge bg-light text-dark text-wrap">1 Child</span>
          </div>

          <div class="rating mb-3">
            <h6 class="mb-1">Rating</h6>
            <span class="badge bg-light">
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-half text-warning"></i>
            </span>
          </div>

          <div class="d-flex justify-content-evenly mb-2">
            <a href="#" class="btn btn-sm text-white custom-bg shadow-none">Book Now</a>
            <a href="#" class="btn btn-sm btn-outline-dark shadow-none">More Details</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Room 2 -->
    <div class="col-lg-4 col-md-6 my-3">
      <div class="card border-0 shadow" style="max-width: 350px; margin:auto;">
        <img src="Hotel_booking_website/images/rooms/IMG_11892.png" class="card-img-top" alt="Luxury Room">
        <div class="card-body">
          <h5>Luxury Room</h5>
          <p class="text-muted">Spacious luxury room with elegant decor and a stunning view.</p>
          <h6 class="mb-4">₹2800 per night</h6>

          <div class="features mb-3">
            <h6 class="mb-1">Features</h6>
            <span class="badge bg-light text-dark text-wrap">2 Rooms</span>
            <span class="badge bg-light text-dark text-wrap">2 Bathrooms</span>
            <span class="badge bg-light text-dark text-wrap">1 Balcony</span>
          </div>

          <div class="facilities mb-3">
            <h6 class="mb-1">Facilities</h6>
            <span class="badge bg-light text-dark text-wrap">Wifi</span>
            <span class="badge bg-light text-dark text-wrap">Smart TV</span>
            <span class="badge bg-light text-dark text-wrap">AC</span>
            <span class="badge bg-light text-dark text-wrap">Mini Bar</span>
          </div>

          <div class="guests mb-3">
            <h6 class="mb-1">Guests</h6>
            <span class="badge bg-light text-dark text-wrap">3 Adults</span>
            <span class="badge bg-light text-dark text-wrap">2 Children</span>
          </div>

          <div class="rating mb-3">
            <h6 class="mb-1">Rating</h6>
            <span class="badge bg-light">
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
            </span>
          </div>

          <div class="d-flex justify-content-evenly mb-2">
            <a href="#" class="btn btn-sm text-white custom-bg shadow-none">Book Now</a>
            <a href="#" class="btn btn-sm btn-outline-dark shadow-none">More Details</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Room 3 -->
    <div class="col-lg-4 col-md-6 my-3">
      <div class="card border-0 shadow" style="max-width: 350px; margin:auto;">
        <img src="Hotel_booking_website/images/rooms/IMG_65019.png" class="card-img-top" alt="Family Room">
        <div class="card-body">
          <h5>Family Room</h5>
          <p class="text-muted">Perfect for families, offering multiple beds and spacious comfort.</p>
          <h6 class="mb-4">₹3500 per night</h6>

          <div class="features mb-3">
            <h6 class="mb-1">Features</h6>
            <span class="badge bg-light text-dark text-wrap">3 Rooms</span>
            <span class="badge bg-light text-dark text-wrap">2 Bathrooms</span>
            <span class="badge bg-light text-dark text-wrap">2 Balconies</span>
          </div>

          <div class="facilities mb-3">
            <h6 class="mb-1">Facilities</h6>
            <span class="badge bg-light text-dark text-wrap">Wifi</span>
            <span class="badge bg-light text-dark text-wrap">Smart TV</span>
            <span class="badge bg-light text-dark text-wrap">AC</span>
            <span class="badge bg-light text-dark text-wrap">Mini Fridge</span>
          </div>

          <div class="guests mb-3">
            <h6 class="mb-1">Guests</h6>
            <span class="badge bg-light text-dark text-wrap">5 Adults</span>
            <span class="badge bg-light text-dark text-wrap">3 Children</span>
          </div>

          <div class="rating mb-3">
            <h6 class="mb-1">Rating</h6>
            <span class="badge bg-light">
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-half text-warning"></i>
            </span>
          </div>

          <div class="d-flex justify-content-evenly mb-2">
            <a href="#" class="btn btn-sm text-white custom-bg shadow-none">Book Now</a>
            <a href="#" class="btn btn-sm btn-outline-dark shadow-none">More Details</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Room 4 -->
    <div class="col-lg-4 col-md-6 my-3">
      <div class="card border-0 shadow" style="max-width: 350px; margin:auto;">
        <img src="Hotel_booking_website/images/rooms/IMG_39782.png" class="card-img-top" alt="Executive Suite">
        <div class="card-body">
          <h5>Executive Suite</h5>
          <p class="text-muted">A premium room for business travelers, featuring a work desk, lounge area, and high-speed WiFi.</p>
          <h6 class="mb-4">₹4200 per night</h6>

          <div class="features mb-3">
            <h6 class="mb-1">Features</h6>
            <span class="badge bg-light text-dark text-wrap">3 Rooms</span>
            <span class="badge bg-light text-dark text-wrap">2 Bathrooms</span>
            <span class="badge bg-light text-dark text-wrap">1 Balcony</span>
            <span class="badge bg-light text-dark text-wrap">Work Desk</span>
          </div>

          <div class="facilities mb-3">
            <h6 class="mb-1">Facilities</h6>
            <span class="badge bg-light text-dark text-wrap">High-Speed Wifi</span>
            <span class="badge bg-light text-dark text-wrap">Smart TV</span>
            <span class="badge bg-light text-dark text-wrap">AC</span>
            <span class="badge bg-light text-dark text-wrap">Mini Bar</span>
          </div>

          <div class="guests mb-3">
            <h6 class="mb-1">Guests</h6>
            <span class="badge bg-light text-dark text-wrap">4 Adults</span>
            <span class="badge bg-light text-dark text-wrap">2 Children</span>
          </div>

          <div class="rating mb-3">
            <h6 class="mb-1">Rating</h6>
            <span class="badge bg-light">
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-half text-warning"></i>
            </span>
          </div>

          <div class="d-flex justify-content-evenly mb-2">
            <a href="#" class="btn btn-sm text-white custom-bg shadow-none">Book Now</a>
            <a href="#" class="btn btn-sm btn-outline-dark shadow-none">More Details</a>
          </div>
        </div>
      </div>
    </div>

    <!-- Room 5 -->
    <div class="col-lg-4 col-md-6 my-3">
      <div class="card border-0 shadow" style="max-width: 350px; margin:auto;">
        <img src="Hotel_booking_website/images/rooms/IMG_42663.png" class="card-img-top" alt="Presidential Suite">
        <div class="card-body">
          <h5>Presidential Suite</h5>
          <p class="text-muted">The ultimate in luxury — featuring a private lounge, jacuzzi, panoramic view, and personalized service.</p>
          <h6 class="mb-4">₹7500 per night</h6>

          <div class="features mb-3">
            <h6 class="mb-1">Features</h6>
            <span class="badge bg-light text-dark text-wrap">4 Rooms</span>
            <span class="badge bg-light text-dark text-wrap">3 Bathrooms</span>
            <span class="badge bg-light text-dark text-wrap">2 Balconies</span>
            <span class="badge bg-light text-dark text-wrap">Private Lounge</span>
          </div>

          <div class="facilities mb-3">
            <h6 class="mb-1">Facilities</h6>
            <span class="badge bg-light text-dark text-wrap">Jacuzzi</span>
            <span class="badge bg-light text-dark text-wrap">Butler Service</span>
            <span class="badge bg-light text-dark text-wrap">Smart TV</span>
            <span class="badge bg-light text-dark text-wrap">Mini Bar</span>
          </div>

          <div class="guests mb-3">
            <h6 class="mb-1">Guests</h6>
            <span class="badge bg-light text-dark text-wrap">8 Adults</span>
            <span class="badge bg-light text-dark text-wrap">5 Children</span>
          </div>

          <div class="rating mb-3">
            <h6 class="mb-1">Rating</h6>
            <span class="badge bg-light">
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
              <i class="bi bi-star-fill text-warning"></i>
            </span>
          </div>

          <div class="d-flex justify-content-evenly mb-2">
            <a href="#" class="btn btn-sm text-white custom-bg shadow-none">Book Now</a>
            <a href="#" class="btn btn-sm btn-outline-dark shadow-none">More Details</a>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="text-center mt-4">
    <a href="rooms.php" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">More Rooms >>></a>
  </div>
</div>


  <!-- Facilities -->
  <h2 class="mt-5 pt-4 text-center fw-bold h-font">Our Facilities</h2>
  <p class="text-center text-muted mb-5">
    At NJ Hotel, we prioritize your comfort and convenience.<br>
    Enjoy top-notch facilities including free Wi-Fi, air-conditioned rooms, and cozy dining areas.
  </p>

  <div class="container">
    <div class="row justify-content-evenly px-5">
      <div class="col-lg-2 col-md-4 text-center bg-white rounded shadow py-4 my-3">
        <img src="Hotel_booking_website/images/facilities/IMG_43553.svg" width="80px" alt="Wifi">
        <h5 class="mt-3">Wifi</h5>
      </div>
      <div class="col-lg-2 col-md-4 text-center bg-white rounded shadow py-4 my-3">
        <img src="Hotel_booking_website/images/facilities/IMG_27079.svg" width="80px" alt="Room Service">
        <h5 class="mt-3">Room Service</h5>
      </div>
      <div class="col-lg-2 col-md-4 text-center bg-white rounded shadow py-4 my-3">
        <img src="Hotel_booking_website/images/facilities/IMG_41622.svg" width="80px" alt="Television">
        <h5 class="mt-3">Television</h5>
      </div>
      <div class="col-lg-2 col-md-4 text-center bg-white rounded shadow py-4 my-3">
        <img src="Hotel_booking_website/images/facilities/IMG_47816.svg" width="80px" alt="Parking">
        <h5 class="mt-3">Parking</h5>
      </div>
      <div class="col-lg-2 col-md-4 text-center bg-white rounded shadow py-4 my-3">
        <img src="Hotel_booking_website/images/facilities/IMG_49949.svg" width="80px" alt="AC">
        <h5 class="mt-3">AC</h5>
      </div>
      <div class="col-lg-12 text-center mb-5">
        <a href="#" class="btn btn-sm btn-outline-dark rounded-0 fw-bold shadow-none">More Facilities >>></a>
      </div>
    </div>
  </div>

  <!-- Testimonials -->
  <h2 class="mt-5 pt-4 text-center fw-bold h-font">Testimonials</h2>
  <p class="text-center text-muted mb-5">Our guests love staying at NJ Hotel! Here’s what they say:</p>

  <div class="container my-4">
    <div class="swiper testimonials-swiper">
      <div class="swiper-wrapper mb-5">
        <div class="swiper-slide bg-white rounded shadow p-4">
          <div class="profile d-flex align-items-center mb-3">
            <img src="Hotel_booking_website/images/facilities/IMG_41622.svg" width="30px" alt="User">
            <h6 class="m-0 ms-2">Random User 1</h6>
          </div>
          <p>Excellent stay! The rooms were neat and cozy, and the staff was extremely polite.</p>
          <div class="rating">
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
          </div>
        </div>

        <div class="swiper-slide bg-white rounded shadow p-4">
          <div class="profile d-flex align-items-center mb-3">
            <img src="Hotel_booking_website/images/facilities/IMG_41622.svg" width="30px" alt="User">
            <h6 class="m-0 ms-2">Random User 2</h6>
          </div>
          <p>The food was delicious and the service was quick. Loved the peaceful ambiance!</p>
          <div class="rating">
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star-fill text-warning"></i>
            <i class="bi bi-star text-warning"></i>
          </div>
        </div>
      </div>
      <div class="swiper-pagination"></div>
    </div>
  </div>

  <!-- Reach Us -->
  <h2 class="mt-5 pt-4 text-center fw-bold h-font">Reach Us</h2>
  <p class="text-center text-muted mb-5">
    Located in the heart of Prayagraj, NJ Hotel is easily accessible from all major landmarks.
  </p>

  <div class="container mb-5">
    <div class="row">
      <div class="col-lg-8 p-4 bg-white rounded mb-3">
        <iframe class="w-100 rounded" height="320"
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d230661.04484718898!2d81.6367710288954!3d25.40217189524063!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x398534c9b20bd49f%3A0xa2237856ad4041a!2sPrayagraj%2C%20Uttar%20Pradesh!5e0!3m2!1sen!2sin!4v1759466493120!5m2!1sen!2sin"
          loading="lazy"></iframe>
      </div>

      <div class="col-lg-4">
        <div class="bg-white p-4 rounded mb-4">
          <h5>Call Us</h5>
          <a href="tel:+919992765421" class="d-block text-decoration-none text-dark mb-2">
            <i class="bi bi-telephone-fill"></i> +91 99927 65421
          </a>
        </div>

        <div class="bg-white p-4 rounded">
          <h5>Follow Us</h5>
          <a href="#" class="badge bg-light text-dark fs-6 p-2 mb-2 d-block"><i class="bi bi-twitter me-1"></i> Twitter</a>
          <a href="#" class="badge bg-light text-dark fs-6 p-2 mb-2 d-block"><i class="bi bi-facebook me-1"></i> Facebook</a>
          <a href="#" class="badge bg-light text-dark fs-6 p-2 d-block"><i class="bi bi-instagram me-1"></i> Instagram</a>
        </div>
      </div>
    </div>
  </div>

  <?php require('include/footer.php'); ?>

  <!-- Swiper JS -->
  <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

  <script>
    var swiper = new Swiper(".mySwiper", {
      spaceBetween: 30,
      effect: "fade",
      loop: true,
      autoplay: {
        delay: 3500,
        disableOnInteraction: false,
      },
    });

    var testimonialSwiper = new Swiper(".testimonials-swiper", {
      effect: "coverflow",
      grabCursor: true,
      centeredSlides: true,
      slidesPerView: "auto",
      coverflowEffect: {
        rotate: 50,
        stretch: 0,
        depth: 100,
        modifier: 1,
        slideShadows: false,
      },
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
      autoplay: {
        delay: 2500,
        disableOnInteraction: false,
      },
    });
  </script>
</body>
</html>
