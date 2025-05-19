<?php
session_start();
$servername = "localhost";
$username = "root";
$password = "";
$database = "david";

// Connect to MySQL
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $phone = trim($_POST["phone"]);
    $password = password_hash(trim($_POST["password"]), PASSWORD_DEFAULT); // Fixed this line

    // Insert into elephant table
    $stmt = $conn->prepare("INSERT INTO elephant (name, email, phone, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $email, $phone, $password);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Registration successful! Please login.";
        header("Location: login.php");
        exit();
    } else {
        $error_message = "Error: " . $stmt->error;
    }
    
    $stmt->close();
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js" integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous"></script>
    <style>
        body { 
            font-family: Arial, sans-serif; 
            text-align: center; 
            padding: 50px; 
            background-color: #f5f5f5;
        }
        .container {
            max-width: 500px;
            margin: 0 auto;
        }
        form { 
            display: inline-block; 
            text-align: left; 
            padding: 30px; 
            border: 1px solid #ddd; 
            border-radius: 5px; 
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            width: 100%;
            box-sizing: border-box;
        }
        h2 {
            color: #333;
            margin-bottom: 20px;
        }
        label { 
            display: block; 
            margin-top: 15px;
            color: #555;
        }
        input { 
            display: block; 
            width: 100%; 
            margin: 8px 0 15px; 
            padding: 10px; 
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }
        button { 
            background-color: #28a745; 
            color: white; 
            padding: 12px 15px; 
            border: none; 
            cursor: pointer;
            width: 100%;
            font-size: 16px;
            border-radius: 4px;
            margin-top: 10px;
        }
        button:hover { 
            background-color: #218838; 
        }
        .login-link {
            margin-top: 20px;
            text-align: center;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 4px;
            border: 1px solid #eee;
        }
        .login-link a {
            color: #0066cc;
            text-decoration: none;
        }
        .login-link a:hover {
            text-decoration: underline;
        }
        .success {
            color: green;
            background: #e8f5e9;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            border: 1px solid #c8e6c9;
        }
        .error {
            color: #d32f2f;
            background: #ffebee;
            padding: 15px;
            border-radius: 4px;
            margin-bottom: 20px;
            border: 1px solid #ffcdd2;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>User Registration</h2>
        
        <?php
        if (isset($_SESSION['success_message'])) {
            echo '<div class="success">' . $_SESSION['success_message'] . '</div>';
            unset($_SESSION['success_message']);
        }
        if (isset($error_message)) {
            echo '<div class="error">' . $error_message . '</div>';
        }
        ?>
        
        <form method="post">
            <label for="name">Full Name:</label>
            <input type="text" name="name" id="name" required>
            
            <label for="email">Email:</label>
            <input type="email" name="email" id="email" required>
            
            <label for="phone">Phone Number:</label>
            <input type="text" name="phone" id="phone" required>
            
            <label for="password">Password:</label>
            <input type="password" name="password" id="password" required>
            
            <button type="submit">Register</button>
        </form>
        
        <div class="login-link">
            Already have an account? <a href="login.php">Login here</a>
        </div>
        <div class="card" style="width: 18rem;">
       <img src="https://www.j-14.com/wp-content/uploads/2025/05/jennie-kim-met-gala-2025-5.jpg?fit=2100%2C3150&quality=86&strip=allhttps://www.j-14.com/wp-content/uploads/2025/05/jennie-kim-met-gala-2025-5.jpg?fit=2100%2C3150&quality=86&strip=all" class="card-img-top" alt="...">
       <div class="card-body">
       <h5 class="card-title">JENNIE KIM</h5>
       <p class="card-text">Jennie Kim is a South Korean singer, rapper, dancer, songwriter, model, fashion icon, global brand ambassador, and actress, best known as a member of the record-breaking K-pop group BLACKPINK."Human Gucci" Jennie is known for her high-fashion influence and was one of the earliest BLACKPINK members to become a global ambassador for Chanel.  
        Solo Success Her debut solo single, "SOLO" (2018), broke records as the most-viewed music video by a female K-pop solo artist at the time.</p>
       <a href="#" class="btn btn-primary">FACTS CORNER</a>
  </div>

    </div>
</body>
</html>
<style>
  .card{
 
 text-align: center;
 display: grid;
    place-items: center;
    margin: auto;
    margin-top: 3%;
}
</style>  