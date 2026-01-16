<?php 
require('include/essentials.php');  // <-- MOST IMPORTANT (redirect(), alert())
require('include/db_config.php');
require('include/link.php');
require('include/scripts.php');


// Start session only if not started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// If already logged in → go to settings
if(isset($_SESSION['adminLogin']) && $_SESSION['adminLogin'] === true){
    redirect('dashboard.php');
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="description" content="Admin Login">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login Panel</title>

    <style>
        div.login-form {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 400px;
        }
        .custom-bg {
            background-color: #00ccff;
        }
    </style>
</head>

<body class="bg-light">

    <div class="login-form text-center bg-white shadow rounded">
        <form method="POST">

            <h4 class="bg-dark text-white py-3">Admin Login Panel</h4>
            <div class="p-4">

                <input type="text" name="admin_name" required placeholder="Admin Name"
                       class="form-control text-center mb-3">

                <input type="password" name="admin_pass" required placeholder="Password"
                       class="form-control text-center mb-4">

                <button name="login" type="submit" class="btn text-white custom-bg">
                    LOGIN
                </button>

            </div>
        </form>
    </div>

<?php 

if(isset($_POST['login']))
{
    // Filter input
    $frm = filteration($_POST);

    $query = "SELECT * FROM admin_cred WHERE admin_name=? AND admin_pass=?";
    $values = [$frm['admin_name'], $frm['admin_pass']];

    // SELECT query
    $res = select($query, $values, "ss");

    if($res && $res->num_rows == 1){
        
        $row = $res->fetch_assoc();

        $_SESSION['adminLogin'] = true;
        $_SESSION['adminID'] = $row['sr_no'];

        redirect('dashboard.php');
    } 
    else {
        alert('error', 'Login failed - Invalid Credentials!');
    }
}
?>

</body>
</html>
