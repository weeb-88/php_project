<?php
session_start();

// Check authentication
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

// Database connection
$conn = new mysqli("localhost", "root", "", "david");
if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

// Fetch students data
$result = $conn->query("SELECT id, name, email, address, phone, picture FROM students");
if (!$result) die("Query failed: " . $conn->error);

// Set headers for Excel download
header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=students_export_".date('Y-m-d').".xls");
header("Pragma: no-cache");
header("Expires: 0");

// Start Excel data
echo "<table border='1'>";
echo "<tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Address</th>
        <th>Phone</th>
        <th>Photo Path</th>
      </tr>";

while ($student = $result->fetch_assoc()) {
    echo "<tr>
            <td>".$student['id']."</td>
            <td>".$student['name']."</td>
            <td>".$student['email']."</td>
            <td>".$student['address']."</td>
            <td>".$student['phone']."</td>
            <td>".$student['picture']."</td>
          </tr>";
}

echo "</table>";
$conn->close();
exit;
?>