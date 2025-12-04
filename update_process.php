<?php
include 'connect.php';

$uid=$_POST['id'];
$urno=$_POST['rollno'];
$uname=$_POST['name'];
$udept=$_POST['dept'];
$ufile=$_FILES['attachment'];

$sql= "UPDATE students SET rollno='$urno', name='$uname',dept='$udept',attachment='$ufile' WHERE id='$uid'";
$result=$conn->query($sql);
if($conn->query($sql)){
    echo "<script>
    alert ('record update Successfully');
    window.location.href='admin.php';
    </script>"; 
}else{
    echo "Error updating record:" .$conn->error;
}
$conn->close();
?>
