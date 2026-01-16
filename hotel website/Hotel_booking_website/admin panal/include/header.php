<!-- TOP NAVBAR -->
<div class="container-fluid bg-dark text-light p-3 d-flex align-items-center justify-content-between sticky-top">
    <h3 class="mb-0 h-font">NDP WEBSITE</h3>
    <a href="logout.php" class="btn btn-light btn-sm">LOG OUT</a>
</div>

<!-- MAIN LAYOUT -->
<div class="container-fluid">
    <div class="row">

        <!-- SIDEBAR -->
        <div class="col-lg-2 bg-dark border-top border-3 border-secondary" id="dashboard-menu">
            <nav class="navbar navbar-expand-lg navbar-dark flex-lg-column align-items-stretch p-3">
                
                <h4 class="mt-2 text-light">Admin Panel</h4>

                <button class="navbar-toggler shadow-none mt-2" type="button" 
                        data-bs-toggle="collapse" data-bs-target="#adminDropdown">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse flex-column mt-3" id="adminDropdown">
                    <ul class="nav nav-pills flex-column w-100">

                        <li class="nav-item">
                            <a class="nav-link text-white" href="dashboard.php">Dashboard</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link text-white" href="#">Rooms</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link text-white" href="#">Users</a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link text-white" href="settings.php">Settings</a>
                        </li>

                    </ul>
                </div>

            </nav>
        </div>


    </div>
</div>
