<?php
require_once('db_config.php');

define('UPLOAD_IMAGE_PATH',$_SERVER['DOCUMENT_ROOT'].'/Hotel_booking_website/images/');
define('ABOUT_FOLDER','about/');
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ADMIN LOGIN CHECK
function adminLogin(){
    if(!isset($_SESSION['adminLogin']) || $_SESSION['adminLogin'] != true){
        echo "<script>
            window.location.href='login.php';
        </script>";
        exit;
    }
}

// REDIRECT FUNCTION
function redirect($url){
    echo "<script>
        window.location.href='$url';
    </script>";
    exit;
}

// ALERT FUNCTION
function alert($type, $msg){
    $bs_class = ($type == 'success') ? 'alert-success' : 'alert-danger';
    echo "<div class='alert $bs_class alert-dismissible fade show' role='alert'>
            $msg
            <button type='button' class='btn-close' data-bs-dismiss='alert'></button>
          </div>";
}
function uploadImage($image,$folder)
{
  $valid_mime=['image/jpeg','image/png','image/webp'];
  $img_mime =$image['type'];

  if(!in_array($img_mime,$valid_mime)){
    return 'inv_img';
  }

  else if(($image['size']/(1024*1024)>2)){
    return 'inv_sixe';
  }
  else{
    $ext = pathinfo($image['name'],PATHINFO_EXTENSION);
    $rname = 'IMG_' .random_int(11111,99999).".$ext";

    $img_path =  UPLOAD_IMAGE_PATH.$folder.$rname;
    if(move_uploaded_file($image['tmp_name'],$img_path)){
        return $rname;
    }
    else{
        return 'upd_failed';
    }

    }


  }
}
?>
