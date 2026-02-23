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
    <title>View Student Details</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .student-card {
            max-width: 600px;
            margin: 30px auto;
            border-radius: 10px;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        .detail-row {
            padding: 10px 0;
            border-bottom: 1px solid #eee;
        }
        .detail-label {
            font-weight: bold;
            color: #495057;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <h1 class="text-center my-4">Student Details</h1>
                
                <div class="card student-card">
                    <div class="card-header bg-primary text-white">
                        <h3 class="mb-0">Student Information</h3>
                    </div>
                    <div class="card-body">
                        <?php
                        include 'db.php';
                        
                        if (isset($_GET['id'])) {
                            $id = $_GET['id'];
                            $sql = "SELECT * FROM student WHERE id = $id";
                            $result = $conn->query($sql);
                            
                            if ($result && $result->num_rows > 0) {
                                $row = mysqli_fetch_assoc($result);
                                $id = $row['id'];
                                $fullname = $row['fullname'];
                                $address = $row['address'];
                                $course = $row['course'];
                                $date_added = date('Y/m/d', strtotime($row['date_added']));
                                
                                echo "<div class='detail-row'>";
                                echo "<div class='detail-label'>ID:</div>";
                                echo "<div>$id</div>";
                                echo "</div>";
                                
                                echo "<div class='detail-row'>";
                                echo "<div class='detail-label'>Date Added:</div>";
                                echo "<div>$date_added</div>";
                                echo "</div>";
                                
                                echo "<div class='detail-row'>";
                                echo "<div class='detail-label'>Full Name:</div>";
                                echo "<div>$fullname</div>";
                                echo "</div>";
                                
                                echo "<div class='detail-row'>";
                                echo "<div class='detail-label'>Address:</div>";
                                echo "<div>$address</div>";
                                echo "</div>";
                                
                                echo "<div class='detail-row'>";
                                echo "<div class='detail-label'>Course:</div>";
                                echo "<div>$course</div>";
                                echo "</div>";
                            } else {
                                echo "<div class='alert alert-danger'>Student record not found.</div>";
                            }
                        } else {
                            echo "<div class='alert alert-warning'>No student selected.</div>";
                        }
                        ?>
                    </div>
                    <div class="card-footer text-center">
                        <a href="dashboard.php" class="btn btn-primary">Back to Dashboard</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>