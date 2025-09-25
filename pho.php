<?php
$host = 'localhost';
$db = 'userdb';
$user = 'root';
$pass = '';
try{
    $conn = new PDO("mysql:host=$host;dbname=$db");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Connected successfully";
}
catch{
    if(PDOException $e){
        echo "Connection failed: " . $e->getMessage();
    }
}
$stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (:username, :password)")
$stmt->bindParam(':username', $username);
$stmt->bindParam(':password', $password);
$username = "testuser";
$password = "testpass";
$stmt->execute();
