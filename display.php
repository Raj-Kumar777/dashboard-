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
    <title>Student Records</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f5f5f5;
        }
        h1 {
            color: #333;
            text-align: center;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background-color: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        th {
            background-color: #4CAF50;
            color: white;
        }
        tr:hover {
            background-color: #f5f5f5;
        }
        .btn {
            padding: 8px 16px;
            text-decoration: none;
            border-radius: 4px;
            color: white;
            font-weight: bold;
            margin: 2px;
        }
        .btn-update {
            background-color: #ff9800;
        }
        .btn-delete {
            background-color: #f44336;
        }
        .btn-add {
            background-color: #008CBA;
            padding: 10px 20px;
            margin-bottom: 20px;
            display: inline-block;
        }
        .no-records {
            text-align: center;
            padding: 20px;
            color: #666;
        }
    </style>
</head>
<body>
    <h1>Student Records</h1>
    <a href="insert.php" class="btn btn-add">Add New Student</a>
    <table>
        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Address</th>
            <th>Course</th>
            <th>Date Added</th>
            <th>Actions</th>
        </tr>
        <?php
        include 'db.php';
        $sql = "SELECT * FROM student ORDER BY id DESC";
        $result = $conn->query($sql);
        if ($result && $result->num_rows > 0) {
            while ($row = mysqli_fetch_assoc($result)) {
                $id = $row['id'];
                $fullname = $row['fullname'];
                $address = $row['address'];
                $course = $row['course'];
                $date_added = date('Y/m/d', strtotime($row['date_added']));
                echo"<tr>";
                echo"<td>$id</td>";
                echo"<td>$fullname</td>";
                echo"<td>$address</td>";
                echo"<td>$course</td>";
                echo"<td>$date_added</td>";
                echo"<td>";
                echo"<a href='update.php?id=$id' class='btn btn-update'>Update</a>";
                echo"<a href='delete.php?id=$id' class='btn btn-delete' onclick=\"return confirm('Are you sure you want to delete this record?')\">Delete</a>";
                echo"</td>";
                echo"</tr>";
            }
        } else {
            echo "<tr><td colspan='6' class='no-records'>No records found</td></tr>";
        }
        ?>     
    </table>
</body>
</html>