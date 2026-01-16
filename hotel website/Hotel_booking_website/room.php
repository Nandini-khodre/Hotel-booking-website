<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NJ Hotel -- ROOMS</title>
  <?php require('include/link.php'); ?>
</head>

<body class="bg-light">

  <?php require('include/header.php'); ?>

  <!-- Heading -->
  <div class="my-5 px-4">
    <h2 class="fw-bold h-font text-center">OUR ROOMS</h2>
    <div class="h-line bg-dark"></div>
    <p class="text-center mt-3 text-muted">
      Welcome to NJ Hotel, where comfort meets luxury. Choose from our range of 
      beautifully designed rooms offering modern amenities, cozy interiors, and 
      an unforgettable stay experience. Whether traveling for business or leisure, 
      we have the perfect room for you.
    </p>
  </div>

  <!-- Main Container -->
  <div class="container">
    <div class="row">

      <!-- Filter Sidebar -->
      <div class="col-lg-3 col-md-12 mb-lg-0 mb-4 px-lg-0">
        <nav class="navbar navbar-expand-lg navbar-light bg-white rounded shadow">
          <div class="container-fluid flex-lg-column align-items-stretch">
            <h4 class="mt-2">FILTERS</h4>

            <button class="navbar-toggler shadow-none" type="button" data-bs-toggle="collapse"
              data-bs-target="#filterDropdown" aria-controls="filterDropdown" aria-expanded="false"
              aria-label="Toggle navigation">
              <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse align-items-stretch flex-column mt-2" id="filterDropdown">

              <!-- Check Availability -->
              <div class="border bg-light p-3 rounded mb-3">
                <h5 class="mb-3" style="font-size: 18px;">CHECK AVAILABILITY</h5>
                <label class="form-label">Check-in</label>
                <input type="date" class="form-control shadow-none mb-3">
                <label class="form-label">Check-out</label>
                <input type="date" class="form-control shadow-none">
              </div>

              <!-- Facilities -->
              <div class="border bg-light p-3 rounded mb-3">
                <h5 class="mb-3" style="font-size: 18px;">FACILITIES</h5>
                <div class="mb-2">
                  <input type="checkbox" id="f1" class="form-check-input shadow-none me-1">
                  <label class="form-label" for="f1">WiFi</label>
                </div>
                <div class="mb-2">
                  <input type="checkbox" id="f2" class="form-check-input shadow-none me-1">
                  <label class="form-label" for="f2">Air Conditioning</label>
                </div>
                <div class="mb-2">
                  <input type="checkbox" id="f3" class="form-check-input shadow-none me-1">
                  <label class="form-label" for="f3">Television</label>
                </div>
                <div class="mb-2">
                  <input type="checkbox" id="f4" class="form-check-input shadow-none me-1">
                  <label class="form-label" for="f4">Heater</label>
                </div>
              </div>

              <!-- Guests -->
              <div class="border bg-light p-3 rounded mb-3">
                <h5 class="mb-3" style="font-size: 18px;">GUESTS</h5>
                <div class="d-flex">
                  <div class="me-3">
                    <label class="form-label">Adults</label>
                    <input type="number" class="form-control shadow-none mb-3">
                  </div>
                  <div>
                    <label class="form-label">Children</label>
                    <input type="number" class="form-control shadow-none mb-3">
                  </div>
                </div>
              </div>

            </div>
          </div>
        </nav>
      </div>

      <!-- Room Cards Section -->
      <div class="col-lg-9 col-md-12 px-4">

        <!-- Room Card Template -->
        <?php for ($i = 0; $i < 3; $i++) { ?>
          <div class="card mb-4 border-0 shadow">
            <div class="row g-0 p-3 align-items-center">

              <!-- Room Image -->
              <div class="col-md-5 mb-3 mb-md-0">
                <img src="Hotel_booking_website/images/rooms/1.jpg" class="img-fluid rounded" alt="Deluxe Room">
              </div>

              <!-- Room Details -->
              <div class="col-md-5 px-lg-3 px-md-3 px-0">
                <h5 class="mb-3">Deluxe Room</h5>

                <p class="text-muted mb-3" style="font-size: 14px;">
                  A spacious and elegant room designed for maximum comfort. 
                  Enjoy cozy interiors, a soft queen-sized bed, and all the modern 
                  amenities to make your stay truly memorable.
                </p>

                <!-- Features -->
                <div class="features mb-3">
                  <h6 class="mb-1">Features</h6>
                  <span class="badge rounded bg-light text-dark text-wrap">2 Rooms</span>
                  <span class="badge rounded bg-light text-dark text-wrap">1 Bathroom</span>
                  <span class="badge rounded bg-light text-dark text-wrap">1 Balcony</span>
                  <span class="badge rounded bg-light text-dark text-wrap">3 Sofas</span>
                </div>

                <!-- Facilities -->
                <div class="facilities mb-3">
                  <h6 class="mb-1">Facilities</h6>
                  <span class="badge rounded-pill bg-light text-dark text-wrap">WiFi</span>
                  <span class="badge rounded-pill bg-light text-dark text-wrap">Television</span>
                  <span class="badge rounded-pill bg-light text-dark text-wrap">AC</span>
                  <span class="badge rounded-pill bg-light text-dark text-wrap">Room Heater</span>
                </div>

                <!-- Guests -->
                <div class="guests">
                  <h6 class="mb-1">Guests</h6>
                  <span class="badge rounded bg-light text-dark text-wrap">5 Adults</span>
                  <span class="badge rounded bg-light text-dark text-wrap">4 Children</span>
                </div>
              </div>

              <!-- Price and Actions -->
              <div class="col-md-2 text-center mt-lg-0 mt-md-0 mt-4">
                <h6 class="mb-3">₹2000 per night</h6>
                <a href="#" class="btn btn-sm w-100 text-white custom-bg shadow-none mb-2">Book Now</a>
                <a href="#" class="btn btn-sm w-100 btn-outline-dark shadow-none">More Details</a>
              </div>

            </div>
          </div>
        <?php } ?>

      </div>
    </div>
  </div>

  <?php require('include/footer.php'); ?>

</body>
</html>
