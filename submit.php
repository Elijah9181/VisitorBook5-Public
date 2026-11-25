<?php
include 'conn.php';

$first_name = $_POST['first_name'];
$second_name = $_POST['second_name'];
$nationality = $_POST['nationality'];
$gender = $_POST['gender'];
$dob = $_POST['dob'];
$occupation = $_POST['occupation'];
$arrival = $_POST['arrival'];
$host_phone = $_POST['host_phone'];

$sql = "INSERT INTO visitors (first_name, second_name, nationality, gender, dob, occupation, arrival, host_phone) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssssss", $first_name, $second_name, $nationality, $gender, $dob, $occupation, $arrival, $host_phone);

if ($stmt->execute()) {
    // --- SMS WITHOUT CURL ---
    $message = "Hello, Registerer " . $first_name . " " . $second_name . " Registration Successful.";
    $data = json_encode(["sender" => "CAMPUS", "message" => $message, "recipients" => [$host_phone]]);
    $options = ["http" => ["method" => "POST", "header" => "Content-Type: application/json\r\napi-key: cFlEaFpwdm1oV0dVanBPeUFuR0g\r\n", "content" => $data, "ignore_errors" => true]];
    @file_get_contents("https://sms.arkesel.com/api/v2/sms/send", false, stream_context_create($options));
    // --- END SMS ---

    header("Location: login.php");
    exit();
} else {
    echo "Error: " . $stmt->error;
}
?>