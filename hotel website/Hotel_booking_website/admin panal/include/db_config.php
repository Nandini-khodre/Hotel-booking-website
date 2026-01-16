<?php
$hname = 'localhost';
$uname = 'root';
$pass  = '';
$db    = 'ndwebsite';

$con = mysqli_connect($hname, $uname, $pass, $db);

if(!$con){
    die("Cannot connect to Database: " . mysqli_connect_error());
}

// FILTERATION FUNCTION
if(!function_exists('filteration')){
    function filteration($data){
        foreach($data as $key => $value){
            $value = trim($value);
            $value = stripslashes($value);
            $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
            $data[$key] = $value;
        }
        return $data;
    }
}

// SAFE SELECT FUNCTION
if(!function_exists('select')){
    function select($sql, $values = [], $datatypes = ""){
        $con = $GLOBALS['con'];

        $stmt = mysqli_prepare($con, $sql);
        if(!$stmt){
            return false;
        }

        if(!empty($values)){
            mysqli_stmt_bind_param($stmt, $datatypes, ...$values);
        }

        if(mysqli_stmt_execute($stmt)){
            $res = mysqli_stmt_get_result($stmt);
            mysqli_stmt_close($stmt);
            return $res;
        }
        else{
            mysqli_stmt_close($stmt);
            return false;
        }
    }
}

// SAFE UPDATE FUNCTION
if(!function_exists('update')){
    function update($sql, $values = [], $datatypes = ""){
        $con = $GLOBALS['con'];

        $stmt = mysqli_prepare($con, $sql);
        if(!$stmt){
            return false;
        }

        if(!empty($values)){
            mysqli_stmt_bind_param($stmt, $datatypes, ...$values);
        }

        if(mysqli_stmt_execute($stmt)){
            $res = mysqli_stmt_affected_rows($stmt);
            mysqli_stmt_close($stmt);
            return $res;
        }
        else{
            mysqli_stmt_close($stmt);
            return false;
        }
    }
}

?>
