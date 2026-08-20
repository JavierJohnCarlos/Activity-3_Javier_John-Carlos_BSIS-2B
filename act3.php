<?php
$javier_rlw = 79;
$javier_dsa = 92;
$javier_sts = 89;
$javier_pe = 93;
$javier_mad = 90;


$javier_total = $javier_rlw + $javier_dsa + $javier_sts + $javier_pe + $javier_mad;
$javier_average = $javier_total / 5;


if ($javier_average >= 90 && $javier_average <= 100) {
    $javier_letterGrade = "A";
} elseif ($javier_average >= 80 && $javier_average < 90) {
    $javier_letterGrade = "B";
} elseif ($javier_average >= 70 && $javier_average < 80) {
    $javier_letterGrade = "C";
} elseif ($javier_average >= 60 && $javier_average < 70) {
    $javier_letterGrade = "D";
} else {
    $javier_letterGrade = "F";
}


$javier_remarks = ($javier_average >= 74.5) ? "Passed" : "Failed";

echo "<h2> Grade Evaluation Result</h2>";
echo "<strong>Student:</strong> Javier John Carlos G.<br>";
echo "<strong>Average Grade:</strong> " . number_format($javier_average, 2) . "<br>";
echo "<strong>Letter Grade:</strong> " . $javier_letterGrade . "<br>";
echo "<strong>Remarks:</strong> " . $javier_remarks . "<br>";
?>
?>
?>