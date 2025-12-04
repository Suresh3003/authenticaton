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
        }
        .btn:hover{
            background-color: rgb(20, 44, 122);
            color: #fafafa;
        }
        .btn_reg{
            background-color: rgb(20, 44, 122);
            color: #fafafa;
            display: block;
            margin: 20px auto;
            height:40px;
            width: 140px;
            border: 0px;
            border-radius: 8px;
        }
        .btn_reg:hover{
            background-color: rgb(228, 91, 0);
            color: #fafafa;
        }
        p{
            text-align: center;
            color:red;
            font-size: 14px;
        }
        .img{
            height: 105px;
            width: 290px;
            display:block;
            margin: 0px auto 20px;
        }
    </style>
</head>

<body>

    <div class="login-box">
        <img src="ADITYA LOGO2.png" class="img"/>

        <form method="post">
            <div class="mb-3">
                <label class="form-label">Usernmae</label>
                <input type="text" name="uname" class="form-control" placeholder="Enter Username" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter password" required>
            </div>

            <button type="submit" name="submit" class="btn  w-100 mt-2">Login</button>
        </form>
    </div>
        <p>Are you new user..? register here </p>
        <a href="index.php"><button type="submit" name="submit" class="btn_reg mt-2">Signup</button></a>
<?php
include 'connect.php';
session_start();
if(isset($_POST['submit'])){

$username = $_POST['uname'];
$password = $_POST['password'];

$sql = "SELECT * FROM logindata WHERE uname ='$username' AND pwd='$password'";

$result = $conn->query($sql);
if (!$result){
    echo "Error:".$conn-> error;
}
if ($result->num_rows == 0) {
    echo "<script>alert('Invalid Username or Password');</script>";
}else{
        $row = $result->fetch_assoc();
        $exsiting_role = $row['role'];
            if($exsiting_role == 'admin'){
                echo "<script>alert('Login Successfully');
                window.location.href='admin.php';</script>";
            exit();
            } else{
                echo "<script>alert('Login Successfully');
                window.location.href='user.php';
                </script>;";
                exit();
    }
   
}
}

?>
</body>
</html>
