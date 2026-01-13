<?php
include_once('../db_connect.php');
// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $feedback = $_POST['feedback'];
    $submitted_at = date('Y-m-d H:i:s');

    $stmt = "INSERT INTO feedbacks (name, email, feedback,submitted_at) VALUES ('$name', '$email', '$feedback','$submitted_at')";
    if (mysql_query($stmt)) {
        $message = "Feedback submitted successfully!";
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
