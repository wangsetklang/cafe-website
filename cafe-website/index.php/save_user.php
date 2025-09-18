<?php

$conn = new mysqli("localhost", "root", "", "mydb");

if ($conn->connect_error) {
    die("เชื่อมต่อฐานข้อมูลล้มเหลว: " . $conn->connect_error);
}

$username = $_POST['username'];
$password = $_POST['password'];


$sql = "INSERT INTO users (username, password) VALUES ('$username', '$password')";

if ($conn->query($sql) === TRUE) {
    echo "สมัครสมาชิกเรียบร้อย!";
} else {
    echo "เกิดข้อผิดพลาด: " . $conn->error;
}

$conn->close();
?>
