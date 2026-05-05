<?php
$conn = new mysqli("localhost", "root", "", "student_db");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$result = $conn->query("SELECT * FROM Student");

echo "<h2 style='text-align:center;'>Student List</h2>";

echo "<table border='1' cellpadding='10' align='center' style='border-collapse: collapse;'>
<tr>
<th>ID</th>
<th>Roll No</th>
<th>Name</th>
<th>Dept</th>
<th>Year</th>
</tr>";

while($row = $result->fetch_assoc()) {
    echo "<tr>
    <td>".$row['student_id']."</td>
    <td>".$row['roll_no']."</td>
    <td>".$row['name']."</td>
    <td>".$row['dept']."</td>
    <td>".$row['year']."</td>
    </tr>";
}

echo "</table>";

echo "<br><div style='text-align:center;'>
<a href='index.html'>Add New Student</a>
</div>";

$conn->close();
?>