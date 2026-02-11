<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check if email exists
    $stmt = $conn->prepare("SELECT id FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    
    if($stmt->num_rows > 0){
        echo "Email already registered!";
    } else {
        $stmt = $conn->prepare("INSERT INTO users (full_name,email,phone,password) VALUES (?,?,?,?)");
        $stmt->bind_param("ssss", $name, $email, $phone, $password);
        if($stmt->execute()){
            echo "Registration successful! You can login now.";
        } else {
            echo "Error: " . $stmt->error;
        }
    }
}
?>
