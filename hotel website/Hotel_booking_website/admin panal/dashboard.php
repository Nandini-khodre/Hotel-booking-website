<?php
require('include/essentials.php');
adminLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin panel - Dashboard</title>
</head>
<style>
#dashboard-menu {
    position: fixed;
   height: 100%;
}
@media screen and (max-width: 991px) {

    #dashboard-menu {
        height: auto;
        width: 100%;
    }

    #main-content {
        margin-top: 60px;
    }
}


</style>


<body class="bg-light">

<?php require('include/header.php'); ?>

<div class="container-fluid" id="main-content">
    <div class="row">
        
        <!-- MAIN CONTENT -->
        <div class="col-lg-10 ms-auto p-4 overflow-hidden">
            <h3 class="mb-4">Dashboard</h3>


            <!-- You can add dashboard cards, charts, tables etc. here -->

        </div>
    </div>
</div>

<?php require('include/scripts.php'); ?>
  <?php require('include/link.php'); ?>


</body>
</html>
