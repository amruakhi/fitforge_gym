<?php
include_once('../db_connect.php');
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    

    // Set parameters from the form data
    $reporter_name = $_SESSION['name'];
    $reporter_email = $_SESSION['username'];
    $description = $_POST['description'];
    $steps_to_reproduce = $_POST['steps_to_reproduce'];
    $expected_behavior = $_POST['expected_behavior'];
    $actual_behavior = $_POST['actual_behavior'];
    $browser = $_POST['browser'];
    $device = $_POST['device'];
    $operating_system = $_POST['operating_system'];
    $severity = $_POST['severity'];
    $reported_at = date('Y-m-d H:i:s');

$stmt="INSERT INTO bug_reports (reporter_name, reporter_email, description, steps_to_reproduce, expected_behavior, actual_behavior, browser, device, operating_system, severity,reported_at) VALUES('$reporter_name', '$reporter_email', '$description', '$steps_to_reproduce', '$expected_behavior', '$actual_behavior', '$browser', '$device', '$operating_system', '$severity','$reported_at');";

echo $stmt;
$Result = mysql_query($stmt);

    // Execute the prepared statement
    if ($Result) {
        $message = "Bug report submitted successfully! The Website Developers will soon work to fix it";
        echo "<script>alert('$message');</script>";
        echo $message;
        echo "<script>location.href='index.php'</script>";

    } else {
        $message = "Internal Error!! Contact Developer";
        echo "<script>alert('$message');</script>";
        echo $message;
        echo "<script>location.href='index.php'</script>";
    }


}
?>
