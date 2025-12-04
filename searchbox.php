<?php
include 'connect.php';

if($conn->connect_error) {
    echo "connection failed" .$conn->connect_error;
}
$finding =$_GET['query'];

$sql= "SELECT * FROM Students WHERE name LIKE '$finding'";

$result = $conn->query($sql);
if($result->num_rows > 0) {
    echo "<h3> Your Search Result : $finding</h3>";
    while($row = $result->fetch_assoc()) {
        echo "<p>" . $row['name'] ."</p>";
    }

} else {
    echo "No results found.";
}

$conn->close();
?>