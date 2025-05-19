<?php
session_start();

// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$servername = "localhost";
$username = "root";
$password = "";
$database = "david";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle student deletion
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    
    $_SESSION['success_message'] = "Student deleted successfully!";
    header("Location: home.php");
    exit();
}

// Fetch all students
$students = [];
$result = $conn->query("SELECT id, name, email, address, phone, picture FROM students");
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $students[] = $row;
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color: rgb(173, 208, 243);
            padding-top: 20px;
        }
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }
        .student-table {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            padding: 20px;
        }
        .student-img {
            width: 50px;
            height: 50px;
            object-fit: cover;
            border-radius: 50%;
        }
        .action-btns {
            white-space: nowrap;
        }
        .action-btns a {
            margin: 0 3px;
        }
        .logout-btn {
            margin-left: 10px;
        }
        .success-message {
            animation: fadeOut 3s forwards;
            animation-delay: 2s;
        }
        @keyframes fadeOut {
            to {
                opacity: 0;
                height: 0;
                padding: 0;
                margin: 0;
                overflow: hidden;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Student Records</h2>
            <div>
                <span class="text-muted"><?php echo htmlspecialchars($_SESSION['user_email']); ?></span>
                <a href="logout.php" class="btn btn-sm btn-danger logout-btn">Logout</a>
            </div>
        </div>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="alert alert-success success-message">
                <?php echo $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
            </div>
        <?php endif; ?>

        <!-- Add Student Button -->
        <div class="mb-4 text-end">
            <a href="add_student.php" class="btn btn-primary">
                <i class="fas fa-plus"></i> Add New Student
            </a>
            <a href="export.php" class="btn btn-success ms-2">
            <i class="fas fa-file-excel"></i> Export to Excel
           </a>
        </div>
        

        <!-- Students Table -->
        <div class="student-table">
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Photo</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Address</th>
                            <th>Phone</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (empty($students)): ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">No students found. Add some students to get started.</td>
                            </tr>
                        <?php else: ?>
                            <?php foreach ($students as $student): ?>
                                <tr>
                                    <td>
                                        <?php if (!empty($student['picture'])): ?>
                                            <img src="<?php echo htmlspecialchars($student['picture']); ?>" class="student-img" alt="Student Photo">
                                        <?php else: ?>
                                            <div class="student-img bg-secondary text-white d-flex align-items-center justify-content-center">
                                                <i class="fas fa-user"></i>
                                            </div>
                                        <?php endif; ?>
                                    </td>
                                    <td><?php echo htmlspecialchars($student['name']); ?></td>
                                    <td><?php echo htmlspecialchars($student['email']); ?></td>
                                    <td><?php echo htmlspecialchars($student['address']); ?></td>
                                    <td><?php echo htmlspecialchars($student['phone']); ?></td>
                                    <td class="action-btns">
                                        <a href="edit.php?id=<?php echo $student['id']; ?>" class="btn btn-sm btn-warning" onclick="return confirmEdit();" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="home.php?delete=<?php echo $student['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirmDelete();" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function confirmDelete() {
            return confirm('Are you sure you want to delete this student?');
        }
        
        function confirmEdit() {
            return confirm('Are you sure you want to edit this student?');
        }
    </script>
</body>
</html>