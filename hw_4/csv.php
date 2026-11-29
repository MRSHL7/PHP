<?php
include "db.php";
header("Content-type:text/csv");
header("Content-disposition:attachment ; filename=empdetails.csv");
$output = fopen("php://output","w");
fputcsv($output,array("ID","NAME","EMAIL","DEPARTMENT","DESIGNATION","SALARY","DATE"));
$result = $conn -> query("Select * from Employee");
while ($row = $result ->fetch_assoc()){
    fputcsv($output,$row);
}
?>