<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup Form</title>
     <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            height: 100vh;
            background: #0dcaf0; /* Bootstrap info color */
        }
        .card-signup{
            border-radius: 12px;
            padding: 20px;
            height: 620px;
            width: 480px;
        }
        .form-control {
            height: 45px;
        }

    </style>
</head>
<body>
    <div class="d-flex h-100 align-items-center justify-content-center">
        <div class="card card-signup shadow">
            <h2 class="mb-2 text-center">Signup Form</h2>
            <form action="signup.php" method="post">
                  <!-- Full name -->
                <div class="mb-3">
                    <label class="form-label">Name</label>
                    <input 
                        type="text" 
                        placeholder="Fullname"
                        name="fullname" 
                        class="form-control" 
                        required>
                </div>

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
                <div class="mb-2">
                    <label class="form-label">Password</label>
                    <input 
                        type="password" 
                        placeholder="Password" 
                        name="password" 
                        class="form-control" 
                        required>
                </div>
                <!-- Confirm Password -->
                <!-- <div class="mb-2">
                    <label class="form-label">Password</label>
                    <input 
                        type="password" 
                        placeholder=" Confirm Password" 
                        name="cpassword" 
                        class="form-control" 
                        required>
                </div> -->
                <!-- Signup Button -->
                <button type="submit" class="btn btn-primary w-100" name="signup">Signup</button>
                <!-- Login link -->
                <div class="text-center mt-3">
                    <p class="mb-0">Already have an account?
                        <a href="login.php" class="text-decoration-none">Login</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</body>
</html>

<?php
$servername = "localhost";
$username='root';
$password='';
$dbname='demo2';
$conn = new mysqli($servername, $username, $password, $dbname);
if($conn->connect_error){
    die("Connection failed: " . mysqli_connect_error());
}else{

    if(isset($_POST['signup'])){
        $fname=$_POST['fullname'];
        $email=$_POST['email'];
        $password=md5($_POST['password']);
        $check_user="SELECT * FROM users WHERE email='$email'";
        $result=$conn->query($check_user);
        if($result->num_rows > 0){
            echo "<script>alert('User already exists');</script>";
        }
        $sql_query="INSERT INTO users(fullname,email,password)VALUES('$fname','$email','$password')";
        if ($conn->query($sql_query)) {
            echo "<script>alert('Registration Successful'); window.location.href='login.php';</script>";
        }else{
            echo "<script>alert('Registration Failed: " . $conn->error . "');</script>";
        }
    }
}
$conn->close();
?>