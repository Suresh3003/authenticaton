<?php
$id=$_GET['id'];


include 'connect.php';

$sql = "SELECT * FROM Students WHERE id=$id";
$result = $conn->query($sql);
$row= $result->fetch_assoc();

?>


<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet" />
        

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form in Card Design</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif !important;
            background-color: #f8f9fa;
        }

        .card {
            max-width: 500px;
            margin: 50px auto;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background-color: #001c46;
            color: white;
            font-weight: bold;
            text-align: center;
            border-top-left-radius: 10px;
            border-top-right-radius: 10px;
        }

        .btn {
            background-color: #001c46;
            color: #f8f9fa;
            width: 100%;
        }

        .btn:hover {
            background-color: #007e1f;
            color: #f8f9fa;
        }

        .alert {
            margin-top: 10px;
        }
    </style>
</head>

<body>

    <div class="card">
        <div class="card-header">
            <h1>Student update Information</h1>
        </div>
        <div class="card-body">

            <form method="POST" action="update_process.php">
    
        
                <input type="hidden" name="id" class="form-control" id="name" placeholder="Enter your full name" value="<?php echo $row['id']?>"
        
                <div class="mb-3">
                    <label for="name" class="form-label">Roll No</label>
                    <input type="number" name="rollno" class="form-control" id="name" placeholder="Enter Roll No" value="<?php echo $row['rollno']?>"
                </div>
                <div class="mb-3">
                    <label for="name" class="form-label">Student Name</label>
                    <input type="text" name="name" class="form-control" id="name" placeholder="Enter Student Name" value="<?php echo $row['name']?>"
                </div>
                <div class="mb-3">
                    <label for="dept" class="form-label">Department</label>
                    <input type="text" name="dept" class="form-control" id="email" placeholder="Enter Department" value="<?php echo $row['dept']?>"
                </div>
                <div class="mb-3">
                    <label for="file" class="form-label">File Upload</label>
                    <input type="file" name="attachment" class="form-control"  accept="image/*" id="file" placeholder="Upload your image">
                </div>
                 <button type="submit" class="btn">Update</button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js">

        
    </script>
</body>

</html>


