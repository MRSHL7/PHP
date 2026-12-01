<?php
session_start();

$conn = new mysqli("localhost","root","","project_management_system");

if(!$conn){
    echo "<script>alert('Connection Failed.')</script>";
}

?>