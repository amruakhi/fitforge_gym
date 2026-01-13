<?php
$database = "2024_gym"; /* Database name */
$host = "localhost";    /* Host name */
$user = "root";         /* User */
$password = "";         /* Password */

$connection = mysqli_connect($host, $user, $password, $database);

if (!$connection) {
    die("Database connection failed! >> " . mysqli_connect_error());
} else {
    session_start();
}

function int_validator($tableName, $Field, $Value, $errorMessage) {
    global $connection;
    $sql = "SELECT 1 FROM $tableName WHERE $Field = '$Value'";
    $result = mysqli_query($connection, $sql);

    if (!$result) {
        return "Error1: SQL query execution failed.";
    }

    $rowCount = mysqli_num_rows($result);
    mysqli_free_result($result);

    if ($rowCount > 0) {
        return $errorMessage;
    }
    return "OK";
}

function char_validator($tableName, $Field, $Value, $errorMessage) {
    global $connection;
    $sql = "SELECT 1 FROM $tableName WHERE $Field = '$Value'";
    $result = mysqli_query($connection, $sql);

    if (!$result) {
        return "Error2: SQL query execution failed.";
    }

    $rowCount = mysqli_num_rows($result);
    mysqli_free_result($result);

    if ($rowCount > 0) {
        return $errorMessage;
    }
    return "OK";
}

function getAge($dateOfBirth) {
    $today = new DateTime('today');
    $birthDate = new DateTime($dateOfBirth);
    $interval = $today->diff($birthDate);
    return $interval->y;
}
?>
