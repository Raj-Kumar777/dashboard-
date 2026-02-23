<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Form</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            background: #0dcaf0; /* Bootstrap info color */
        }
        .card-login{
            border-radius: 12px;
            padding: 20px;
            height: 450px;
            width: 400px;
        }
        .form-control {
            height: 45px;
        }

    </style>
</head>
<body>
    <div class="d-flex h-100 align-items-center justify-content-center">
        <div class="card card-login shadow">
            <h2 class="mb-4 text-center">Login Form</h2>
            <form action="login.php" method="post">
                <!-- Email -->
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input 
                        type="email" 
                        placeholder="Email"
                        name="email" 
                        class="form-control" 
                        required>
                </div>

                <!-- Password -->
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input 
                        type="password" 
                        placeholder="Password" 
                        name="password" 
                        class="form-control" 
                        required>
                </div>
                
                <!-- Login Button -->
                <button type="submit" class="btn btn-primary w-100" name="login">Login</button>
                
                <!-- Signup link -->
                <div class="text-center mt-3">
                    <p class="mb-0">Don't have an account?
                        <a href="signup.php" class="text-decoration-none">Signup</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

<?php
session_start(); // Start session
include 'db.php';

if($conn->connect_error){
    die("Connection failed: " . mysqli_connect_error());
}

if(isset($_POST['login'])){
    $email=$_POST['email'];
    $password=$_POST['password'];
    $password=md5($password);
    $check_user="SELECTp*FROM users WHERE email='$email' AND password='$password'";
    $result=$conn->query($check_user);
    if($result->num_rows > 0){
        $user = $result->fetch_assoc();
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_email'] = $user['email'];
        $_SESSION['loggedin'] = true;
        echo "<script>alert('Login Successful'); window.location.href='dashboard.php';</script>";
    }else{
        echo "<script>alert('Invalid Credentials');</script>";
    }
}
$conn->close();
?>