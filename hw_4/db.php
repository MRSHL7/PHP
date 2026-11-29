<?php

$conn = new mysqli("localhost","root","","db");

if(!$conn){
    echo "<script> alert('Connection Failed. Please Try Again.s') </script>";
}

?>