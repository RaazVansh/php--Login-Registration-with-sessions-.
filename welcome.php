<?php
session_start();
IF (!isset($_SESSION['username']){
    header("Location: login.php");
    exit();
}
echo "Welcome, " . htmlspecialchars($_SESSION['username']) . "!";
echo "<br><a href='logout.php'>Logout</a>";
?>
