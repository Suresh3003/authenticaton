<?php
include 'connect.php';
if(isset($_GET['id'])){
$did=$_GET['id'];

$sql1= "DELETE FROM Students WHERE id='$did'";

$sql2="SELECT * FROM student WHERE id=$did";

    $result=$conn->query($sql2);

    $row=$result->fetch_assoc();

    $attachment_name=$row['attachment'];

    $file = "./photos/" .$attachment_name;


    unlink($file);

    if($conn->query($sql1)){
        echo "
            <script>
                alert('Row with ID $did has been deleted Successfully');
                window.location.href='admin.php';
            </script>
        ";
    } else {
        echo "Error deleting record: " . $conn->error;
    }
}
?>
