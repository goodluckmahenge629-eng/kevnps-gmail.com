<?php
session_start();
require 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, full_name, password FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    
    if($stmt->num_rows > 0){
        $stmt->bind_result($id, $name, $hashedPassword);
        $stmt->fetch();
        if(password_verify($password, $hashedPassword)){
            $_SESSION['user_id'] = $id;
            $_SESSION['user_name'] = $name;
            echo "Login successful! Welcome, $name";
        } else {
            echo "Invalid password!";
        }
    } else {
        echo "Email not registered!";
    }
}
?>
