<?php
$host = "localhost";      
$username = "root";           
$password = "";           
$dbname = "crud_demo";    

$conn = mysqli_connect($host, $username, $password, $dbname);

if($conn){
    // echo "Database Connected Successfully";
}else{
    echo "Connection Failed";
}
?>


