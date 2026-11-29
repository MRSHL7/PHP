<?php
include 'db.php';
require 'vendor/autoload.php' ;

$result = $conn->query('Select   * from HospitalDetails');
$pdf = new TCPDF();
$pdf -> AddPage();
$pdf -> SetFont('helvetica','I','12');
$html = '<table>
        <tr>
        <td>Appointment ID</td>
        <td>Patient Name</td>
        <td>Doctor Name</td>
        <td>Department</td>
        <td>Appointment Date</td>
        <td>Appointment Time</td>
        <td>Status</td>
        </tr>';
while($row = $result->fetch_assoc()){
    $html .= '<tr>
    <td> '.$row["appointmentId"].'</td>
    <td> '.$row["Patient_Name"].'</td>
    <td> '.$row["Doctor_Name"].'</td>
    <td> '.$row["Department"].'</td>
    <td> '.$row["Appointment_Date"].'</td>
    <td> '.$row["Time"].'</td>
    <td> '.$row["Status"].'</td>
    </tr>';
}
$html .= '</table>';
$pdf ->writeHtml($html,true,false,true,false,"");
$pdf ->Output('hospital.pdf', "D");

?>