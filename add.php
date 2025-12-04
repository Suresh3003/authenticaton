<!DOCTYPE html>
<html lang="en">

<head>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet" />

    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Information</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif !important;
            background-color: #a7d3ffff;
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
            color: #ffffff;
        }
        .btnn {
            height: 35px;
            border-radius: 6px;
            border: 0px;
            background-color: #001c46;
            color: #f8f9fa;
            width:240px;
            display: block;
            margin: 50px 10px auto;
        }
        .btnn:hover {
            background-color: #ffd104;
            color: #000000;
        }
        .buttons{
            display: flex;
            flex-direction: row;
            justify-content: center;
        }
        .alert {
            margin-top: 10px;
        }
    </style>
</head>

<body>

    <div class="card">
        <div class="card-header">
            <h1>Student Information</h1>
        </div>
        <div class="card-body">

            <form method="POST" action="add.php" enctype="multipart/form-data">
                  <div class="mb-3">
                    <label for="number" class="form-label">Roll No</label>
                    <input type="number" name="rollno" class="form-control" id="name" placeholder="Enter your Roll No">
                </div>
                <div class="mb-3">
                    <label for="name" class="form-label">Student Name</label>
                    <input type="text" name="name" class="form-control" id="email" placeholder="Enter Student Name">
                </div>
                <div class="mb-3">
                    <label for="text" class="form-label">Department</label>
                    <input type="text" name="dept" class="form-control" id="email" placeholder="Enter Department">
                </div>
                <div class="mb-3">
                    <label for="file" class="form-label">File Upload</label>
                    <input type="file" name="attachment" class="form-control"  accept="image/*" id="doc" placeholder="Upload your image">
                </div>
                    <a href="add.php"></a><button type="submit" class="btn">Submit</button></a>
            </form>
        </div>

    </div>
</body>
<script> 

</script>
</html>


<?php
include 'connect.php';
if($_SERVER['REQUEST_METHOD'] == 'POST') {
  $rno=$_POST['rollno'];
  $student_name=$_POST['name'];
  $dept=$_POST['dept'];
  $name=$_FILES['attachment']['name'];
  $tmp=$_FILES['attachment']['tmp_name'];
  $size=$_FILES['attachment']['size'];

  if (isset($_FILES['attachment'])) {

    $maxSize = 1 * 1024 * 1024;
    $fileSize = $_FILES['attachment']['size'];

    if ($fileSize > $maxSize) {
        echo "File is bigger then 1 MB";
        exit;
    }
}
    move_uploaded_file($tmp,"photos/".$name);


    $sql = "INSERT INTO Students (rollno,name,dept,attachment) values ('$rno','$student_name','$dept','$name')";

  $op=$conn->query($sql);
  if($op){
    echo "<script>
    alert ('Record Created Successfully');
    window.location.href='admin.php';
    </script>";
    
  }else {
    echo "Error: " . $sql . "<br>" . $conn->error;
  }
}
  $conn->close();

?>