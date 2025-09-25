<?php
$host = "localhost";
$username = "root";
$password = "";
$db = "userdb";
$conn = new mysqli($host, $username, $password, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
else {
    // echo "Connected successfully";
}
$sql = "INSERT INTO students (name, rollno, class) VALUES ('Vansh Raj', '159', '12th')";
if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
}
else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}
$sql = "SELECT id, name, rollno, class FROM students";
$result = $conn->query($sql);
if ($result->num_rows > 0) {
    while($rows = $result->fetch_assoc()) {
        echo "id: " . $rows["id"]. " - Name: " . $rows["name"]. " - Roll No: " . $rows["rollno"]. " - Class: " . $rows["class"]. "<br>";
    }
}
$sql ="UPDATE students SET name='Vansh' WHERE id=1";
if($conn->query($sql)) === TRUE {
    echo "Record updated successfully";
}
else {
    echo "Error updating record: " . $conn->error;
}
$sql = "DELETE FROM students WHERE id=1";
if ($conn->query($sql) === TRUE){
    echo "Record deleted successfully";
}
else {
    echo "ERROR IN DELETING ". $conn->error;
}
?>
