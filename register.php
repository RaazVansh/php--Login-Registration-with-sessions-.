 <?php

//try{
    $conn =new PDO("mysql:host=localhost;dbname=blog_db");
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
//}catch(PDOException $e){
  //  echo "Connection failed: " . $e->getMessage();
//}
sension_start();
if($_SESSION["REQUEST_METHOD"]=="POST"){
    $username = $_POST['username'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $data = $username . "," . $password . "\n";
    file_put_contents('users.txt', $data, FILE_APPEND);
    echo "User registered successfully!";
    echo "<a href='login.php'>Login here</a>";



}
?>
<!DOCTYPE html>
<html>
    <head>
        <title>Register</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
        <h2>Register</h2>
        <form method="POST" action="">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required><br><br>
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required><br><br>
            <input type="submit" value="Register">
        </form>
        <p>Already have an account? <a href="login.php">Login here</a></p>
    </body>
</html>