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

// Handle student addition
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_student'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $phone = trim($_POST['phone']);
    
    // Handle file upload
    $picture = '';
    if (isset($_FILES['picture']) && $_FILES['picture']['error'] == 0) {
        $target_dir = "uploads/";
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }
        $file_ext = strtolower(pathinfo($_FILES['picture']['name'], PATHINFO_EXTENSION));
        $allowed_ext = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($file_ext, $allowed_ext)) {
            $picture = $target_dir . uniqid() . '.' . $file_ext;
            if (!move_uploaded_file($_FILES['picture']['tmp_name'], $picture)) {
                $_SESSION['error_message'] = "Failed to upload image";
            }
        } else {
            $_SESSION['error_message'] = "Invalid file type. Only JPG, JPEG, PNG, GIF are allowed.";
        }
    }
    
    if (!isset($_SESSION['error_message'])) {
        $stmt = $conn->prepare("INSERT INTO students (name, email, address, phone, picture) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $address, $phone, $picture);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Student added successfully!";
        } else {
            $_SESSION['error_message'] = "Error adding student: " . $stmt->error;
        }
        
        $stmt->close();
    }
    
    header("Location: home.php");
    exit();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body {
            background-color:rgb(152, 201, 250);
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
        .add-student-form {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            padding: 20px;
            margin-bottom: 30px;
        }
        .logout-btn {
            margin-left: 10px;
        }
        .error-message {
            color: red;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>Add New Student</h2>
            <div>
                <?php if (isset($_SESSION['user_email'])): ?>
                    <span class="text-muted"><?php echo htmlspecialchars($_SESSION['user_email']); ?></span>
                <?php endif; ?>
                <a href="logout.php" class="btn btn-sm btn-danger logout-btn">Logout</a>
            </div>
        </div>

        <div class="mb-3">
            <a href="home.php" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Back to Student Records
            </a>
        </div>

        <?php if (isset($_SESSION['error_message'])): ?>
            <div class="alert alert-danger error-message">
                <?php 
                echo $_SESSION['error_message']; 
                unset($_SESSION['error_message']); 
                ?>
            </div>
        <?php endif; ?>

        <!-- Add Student Form -->
        <div class="add-student-form">
            <h4 class="mb-3">Student Information</h4>
            <form method="POST" enctype="multipart/form-data">
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Name</label>
                        <input type="text" class="form-control" id="name" name="name" required>
                    </div>
                    <div class="col-md-6">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required>
                    </div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="address" class="form-label">Address</label>
                        <input type="text" class="form-control" id="address" name="address">
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label">Phone</label>
                        <input type="tel" class="form-control" id="phone" name="phone">
                    </div>
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label for="picture" class="form-label">Profile Picture</label>
                        <input type="file" class="form-control" id="picture" name="picture" accept="image/*">
                        <small class="text-muted">Max 2MB (JPG, PNG, GIF)</small>
                    </div>
                </div>
                <div class="text-end">
                    <button type="submit" name="add_student" class="btn btn-primary">
                        <i class="fas fa-save"></i> Save Student
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
