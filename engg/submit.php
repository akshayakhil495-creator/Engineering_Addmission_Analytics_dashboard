<?php
include 'db.php';

$full_name = $_POST['full_name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$gender = $_POST['gender'];
$dob = $_POST['dob'];
$address = $_POST['address'];
$course = $_POST['course'];
$qualification = $_POST['qualification'];
$percentage = $_POST['percentage'];

$sql = "INSERT INTO applications
(full_name,email,phone,gender,dob,address,course,qualification,percentage)
VALUES
('$full_name','$email','$phone','$gender','$dob','$address','$course','$qualification','$percentage')";

if ($conn->query($sql) === TRUE) {
    echo "
    <h2>Application Submitted Successfully!</h2>
    <a href='index.php'>Back to Form</a>
    ";
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>