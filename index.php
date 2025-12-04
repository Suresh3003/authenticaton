<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <style>
        body {
            background: #fafafa;
            font-family: 'Poppins'!important;
            font-size: 14px !important;
        }
        .login-box {
            width: 100%;
            max-width: 380px;
            margin: 80px auto;
            padding: 30px;
            border-radius: 12px;
            background: #fff;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }
        .login-box h3 {
            font-weight: 600;
        }
        .btn{
            background-color: rgb(228, 91, 0);
            color: #fafafa;
            margin-bottom: 50px;
        }
        .btn:hover{
            background-color: rgb(20, 44, 122);
            color: #fafafa;
        }
        .btnn{
            background-color: rgb(20, 44, 122);
            color: #fafafa;
            height: 35px;
            width: 100px;
            border: 0px;
            border-radius: 6px;
            display:block;
            margin: auto;

            

        }
        .btnn:hover{
            background-color: rgba(0, 173, 43, 1);
            color: #fafafa;
        }
        .img{
            height: 105px;
            width: 290px;
            display:block;
            margin: 0px auto 20px;
        }
        h5{
            color: #094c8f;
        }
        p{
            font-size: 13px;
            color: #999999ff;
            line-height: 0px;
            text-align: center;
            text-decoration: none !important;
        }
    </style>
</head>

<body>

    <div class="login-box">
        <img src="ADITYA LOGO2.png" class="img"/>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" class="form-control" placeholder="Enter Name" required>
            </div>

            <div class="mb-3">
                <label class="form-label">E-Mail</label>
                <input type="email" name="email" class="form-control" placeholder="Enter Mail" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Usernmae</label>
                <input type="text" name="uname" class="form-control" placeholder="Enter Username" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="pwd" class="form-control" placeholder="Enter password" required>
            </div>

            <div class="d-flex flex-direction-row">
                <button type="submit" name="submit" class="btn w-100 mt-2">Register</button>
            </div>
            <p>Already have an accouunt?</p>
            <p>or</p>
            <p>Exsiting User</p>
        </form>
    </div>
    <a href="login.php"><button type="submit" name="submit" class="btnn mt-2">Login</button></a>


<?php
include 'connect.php';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $student_name=$_POST['name'];
  $email=$_POST['email'];
  $uname=$_POST['uname'];
  $pwd=$_POST['pwd'];
  $role="user";
  


$sql = "INSERT INTO logindata (name,email,uname,pwd,role) values ('$student_name','$email','$uname','$pwd','$role')";

  $op=$conn->query($sql);
  if($op){
    echo "<script>
    alert ('Registration Successfully you can login now'); window.loaction.href='index.php';</script>";
    
  }else {
    echo "Error: " . $sql . "<br>" . $conn->error;
  }
}
  $conn->close();

?>

</body>
</html>
