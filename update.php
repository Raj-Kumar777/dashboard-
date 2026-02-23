<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    // Redirect to login page if not logged in
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Student</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        h1 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
            color: #555;
        }
        input[type="text"] {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 16px;
            box-sizing: border-box;
        }
        .btn {
            background-color: #ff9800;
            color: white;
            padding: 12px 24px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            margin-right: 10px;
        }
        .btn:hover {
            background-color: #e68900;
        }
        .btn-cancel {
            background-color: #f44336;
        }
        .btn-cancel:hover {
            background-color: #da190b;
        }
        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 4px;
        }
        .success {
            background-color: #dff0d8;
            color: #3c763d;
            border: 1px solid #d6e9c6;
        }
        .error {
            background-color: #f2dede;
            color: #a94442;
            border: 1px solid #ebccd1;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Update Student</h1>
        
        <?php
        include 'db.php';
        $message = '';
        $messageClass = '';
        
        $id = $_GET['id'];
        $sql = "SELECT * FROM student WHERE id=$id";
        $result = $conn->query($sql);
        $row = mysqli_fetch_assoc($result);
        
        if (!$row) {
            $message = "Student record not found";
            $messageClass = "error";
        } else {
            $id = $row['id'];
            $fullname = $row['fullname'];
            $address = $row['address'];
            $course = $row['course'];
        }
        
        if(isset($_POST['submit'])){
            $id = $_POST['id'];
            $fullname = $_POST['fullname'];
            $address = $_POST['address'];
            $course = $_POST['course'];
            
            $sql = "UPDATE student SET fullname='$fullname', address='$address', course='$course' WHERE id=$id";
            $result = $conn->query($sql);
            
            if($result){
                header("Location: dashboard.php");
            } else {
                $message = "Error updating data: " . $conn->error;
                $messageClass = "error";
            }
        }
        
        if($message != ''){
            echo "<div class='message $messageClass'>$message</div>";
        }
        ?>
        
        <?php if ($row): ?>
        <form action="update.php?id=<?php echo $id; ?>" method="POST">
            <div class="form-group">
                <label for="id">ID:</label>
                <input type="text" id="id" name="id" value="<?php echo $row['id']; ?>" readonly>
            </div>
            
            <div class="form-group">
                <label for="fullname">Full Name:</label>
                <input type="text" id="fullname" name="fullname" value="<?php echo $row['fullname']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="address">Address:</label>
                <input type="text" id="address" name="address" value="<?php echo $row['address']; ?>" required>
            </div>
            
            <div class="form-group">
                <label for="course">Course:</label>
                <input type="text" id="course" name="course" value="<?php echo $row['course']; ?>" required>
            </div>
            
            <div class="form-group">
                <input type="submit" name="submit" value="Update Student" class="btn">
                <a href="dashboard.php" class="btn btn-cancel">Cancel</a>
            </div>
        </form>
        <?php endif; ?>
    </div>
</body>
</html>