<?php
$db_SERVER = "localhost";
$db_user = "root";
$db_pass = "";
$db_name = "survey_system";

$conn = mysqli_connect($db_SERVER, $db_user, $db_pass, $db_name);

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $age = $_POST['age_group'];
    $gender = $_POST['gender'];
    $satisfaction = $_POST['satisfaction'];

    $sql = "INSERT INTO responses (name, age_group, gender, satisfaction)
            VALUES ('$name', '$age', '$gender', '$satisfaction')";

    if (mysqli_query($conn, $sql)) {
        $message = "✅ Thank you! Your response has been recorded.";
    } else {
        $message = "❌ Error: " . mysqli_error($conn);
    }
}

mysqli_close($conn);
