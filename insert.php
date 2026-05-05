<?php
$conn = new mysqli("localhost", "root", "", "student_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$roll = $_POST['roll'];
$name = $_POST['name'];
$dept = $_POST['dept'];
$year = $_POST['year'];

// Insert into Student
$sql1 = "INSERT INTO Student (roll_no, name, dept, year)
         VALUES ('$roll', '$name', '$dept', $year)";

if ($conn->query($sql1) === TRUE) {

    // Get last inserted student_id
    $student_id = $conn->insert_id;

    // Insert into Fees (foreign key table)
    $sql2 = "INSERT INTO Fees (student_id, amount, payment_date, status)
             VALUES ($student_id, 0, CURDATE(), 'Pending')";

    $conn->query($sql2);

    echo "Student added and linked successfully <br><br>";
    echo "<a href='index.html'>Go Back</a>";

} else {
    echo "Error: " . $conn->error;
}

$conn->close();
?>